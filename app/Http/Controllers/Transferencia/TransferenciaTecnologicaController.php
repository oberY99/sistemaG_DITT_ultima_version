<?php

namespace App\Http\Controllers\Transferencia;

use App\Http\Controllers\Controller;
use App\Models\TransferenciaTecnologica;
use App\Models\Proyecto;
use App\Http\Requests\Transferencia\StoreTransferenciaRequest;
use App\Models\Persona;
use App\Models\SectorAplicacion;
use App\Models\TipoTransferencia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Integrante;

class TransferenciaTecnologicaController extends Controller
{


    public function index()
    {
        $transferencias = TransferenciaTecnologica::with(['proyecto', 'tipoTransferencia', 'sectorAplicacion', 'investigadorPrincipal'])
            ->latest()
            ->paginate(15);

        return view('transferencia.tecnologica.index', compact('transferencias'));
    }

    private function getFormData($transferencia = null)
    {
        $proyectoId = $transferencia ? $transferencia->proyecto_id : null;
        $investigadores = collect(); // Por defecto, la colección está vacía

        // Si hay un proyecto seleccionado (en modo edición), cargamos sus integrantes
        if ($proyectoId) {
            $investigadores = Integrante::where('proyecto_id', $proyectoId)
                ->where('activo', true)
                ->with('persona') // Carga la relación con persona para obtener el nombre
                ->get();
        }

        $tipos = TipoTransferencia::where('activo', 1)->orderBy('nombre')->get();
        $sectores = SectorAplicacion::where('activo', true)->orderBy('nombre')->get();
        $investigadores = Persona::whereHas('docenteEscuela')->orderBy('nombres')->get();

        $modalidades = [
            'Licencia de Patente',
            'Licencia de Software',
            'Licencia de Marca',
            'Consultoría Especializada',
            'Asesoramiento Técnico',
            'Acuerdo de Colaboración',
            'Capacitación y Formación',
            'Publicaciones y Divulgación',
            'Creación de Spin-off',
            'Creación de Startup',
        ];

        return [
            'proyectos' => Proyecto::where('activo', true)->orderBy('titulo')->get(),
            'tipos' => $tipos,
            'sectores' => $sectores,
            'investigadores' => $investigadores,
            'modalidades' => $modalidades,
        ];
    }

    public function create()
    {
        $data = $this->getFormData();
        return view('transferencia.tecnologica.create', $data);
    }

    // --- API Endpoint para obtener detalles completos del proyecto ---
    public function getProjectDetails($proyectoId)
    {

        try {
            $proyecto = Proyecto::with(['integrantes.persona', 'trl'])->find($proyectoId);

            if (!$proyecto) {
                Log::warning('API: Proyecto con ID ' . $proyectoId . ' no encontrado en la base de datos.');
                return response()->json(['success' => false, 'error' => 'Proyecto no encontrado.'], 404);
            }

            $investigadores = $proyecto->integrantes->map(function ($integrante) {
                if ($integrante->persona) {
                    return [
                        'id' => $integrante->id_integrante,
                        'nombre_completo' => $integrante->persona->nombre_completo ?? 'Nombre no disponible',
                    ];
                } else {
                    Log::warning('API: Integrante ID: ' . $integrante->id_integrante . ' no tiene persona asociada (persona es null).');
                }
                return null;
            })->filter();

            $responseData = [
                'success' => true,
                'proyecto' => [
                    'id_proyecto' => $proyecto->id_proyecto,
                    'titulo_tecnologia' => $proyecto->titulo, // Clave actualizada
                    'presupuesto' => $proyecto->presupuesto,
                    'fecha_inicio' => $proyecto->fecha_inicio,
                    'fecha_finalizacion' => $proyecto->fecha_fin, // Clave actualizada
                    'nivel_trl_inicial' => $proyecto->trl->nivel ?? null, // Clave actualizada
                    'investigadores' => $investigadores,
                ]
            ];

            return response()->json($responseData);

        } catch (\Exception $e) {
            Log::error('API: Error crítico al obtener detalles del proyecto. ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'error' => 'No se pudieron cargar los detalles del proyecto.'], 500);
        }
    }

    public function store(StoreTransferenciaRequest $request)
    {
        Log::info('--- INICIANDO PROCESO DE CREACIÓN DE TRANSFERENCIA ---');
        Log::info('Datos recibidos del formulario:', $request->all());

        $validatedData = $request->validated();
        Log::info('Datos validados:', $validatedData);

        // Los datos validados ya coinciden con la estructura de la BD.
        // Simplemente agregamos el 'creado_por' y 'activo' antes de guardar.
        $dataToSave = $validatedData;



        $dataToSave['creado_por'] = auth()->user()->id;
        $dataToSave['activo'] = 1;

        Log::info('Datos listos para la base de datos: ', $dataToSave);

        DB::beginTransaction();
        try {
            Log::info('Intentando crear el registro en la base de datos...');
            $transferencia = TransferenciaTecnologica::create($dataToSave);
            Log::info('Registro creado exitosamente con ID: ' . $transferencia->id_transferencia);

            DB::commit();
            Log::info('Transacción confirmada (commit). Redirigiendo con mensaje de éxito.');

            return redirect()->route('transferencia.tecnologica.index')
                ->with('success', 'Transferencia tecnológica creada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('--- ERROR CRÍTICO AL CREAR TRANSFERENCIA ---');
            Log::error('Mensaje de error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());
            Log::info('--- FIN DEL REPORTE DE ERROR ---');

            return back()->withInput()->with('error', 'Error al crear la transferencia tecnológica.');
        }
    }

    public function show(TransferenciaTecnologica $transferenciaTecnologica)
    {
        $transferenciaTecnologica->load(['proyecto', 'tipoTransferencia', 'sectorAplicacion', 'investigadorPrincipal', 'contratos', 'spinOffs', 'evaluacionesTrl']);
        return view('transferencia.tecnologica.show', ['transferencia' => $transferenciaTecnologica]);
    }

    public function edit(TransferenciaTecnologica $transferenciaTecnologica)
    {
        $tiposTransferencia = TipoTransferencia::where('activo', 1)->orderBy('nombre')->get();
        $sectoresAplicacion = SectorAplicacion::where('activo', '1')->orderBy('nombre')->get();
        $investigadores = Persona::whereHas('docente')->orderBy('nombres')->get();
        $proyectos = Proyecto::where('activo', '1')->get();
        $data['transferencia'] = $transferenciaTecnologica;

        return view('transferencia.tecnologica.edit', $data);
    }

    public function update(StoreTransferenciaRequest $request, TransferenciaTecnologica $transferenciaTecnologica)
    {
        $validatedData = $request->validated();

        DB::beginTransaction();
        try {
            $transferenciaTecnologica->update($validatedData);
            DB::commit();

            return redirect()->route('transferencia.tecnologica.show', $transferenciaTecnologica->id_transferencia)
                ->with('success', 'Transferencia tecnológica actualizada exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar transferencia: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al actualizar la transferencia tecnológica.');
        }
    }

    public function destroy(TransferenciaTecnologica $transferenciaTecnologica)
    {
        DB::beginTransaction();
        try {
            $transferenciaTecnologica->delete();
            DB::commit();

            return redirect()->route('transferencia.tecnologica.index')
                ->with('success', 'Transferencia tecnológica eliminada exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al eliminar transferencia: ' . $e->getMessage());
            return back()->with('error', 'Error al eliminar la transferencia tecnológica.');
        }
    }
}
