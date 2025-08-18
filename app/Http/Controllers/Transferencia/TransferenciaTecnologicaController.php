<?php

namespace App\Http\Controllers\Transferencia;

use App\Http\Controllers\Controller;
use App\Models\TransferenciaTecnologica;
use App\Models\Proyecto;
use App\Http\Requests\Transferencia\StoreTransferenciaRequest;
use App\Models\Persona;
use App\Models\SectorAplicacion;
use App\Models\TipoTransferencia;
use App\Models\SolicitudPi;
use App\Models\EstadoDesarrollo;
use App\Models\TipoPropiedadIntelectual;
use App\Models\EstadoTransferencia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Integrante;

class TransferenciaTecnologicaController extends Controller
{
    public function index()
    {
        $transferencias = TransferenciaTecnologica::with(['proyecto', 'tipoTransferencia', 'sectorAplicacion', 'investigadorPrincipal', 'estado'])
            ->latest()
            ->paginate(15);

        // Calculate KPIs
        $kpiTotal = TransferenciaTecnologica::count();
        $kpiActivos = TransferenciaTecnologica::where('activo', true)->count();
        $kpiInactivos = TransferenciaTecnologica::where('activo', false)->count();
        $kpiConProyecto = TransferenciaTecnologica::whereNotNull('id_proyecto')->count();
        $kpiSinProyecto = TransferenciaTecnologica::whereNull('id_proyecto')->count();

        // Get data for filters
        $sectores = \App\Models\SectorAplicacion::where('activo', true)->orderBy('nombre')->get();
        $tiposTransferencia = \App\Models\TipoTransferencia::where('activo', true)->orderBy('nombre')->get();
        $estados = ['Borrador', 'En Proceso', 'Completado', 'Cancelado'];
        $modalidades = ['Comercial', 'No Comercial', 'Mixta'];
        
        // Niveles TRL (Technology Readiness Level) como objetos con id y nombre
        $nivelesTrl = collect(range(1, 9))->map(function($nivel) {
            $nombres = [
                1 => 'Nivel 1 - Principios básicos observados',
                2 => 'Nivel 2 - Concepto tecnológico formulado',
                3 => 'Nivel 3 - Validación experimental de concepto',
                4 => 'Nivel 4 - Validación en laboratorio',
                5 => 'Nivel 5 - Validación en entorno relevante',
                6 => 'Nivel 6 - Demostración en entorno relevante',
                7 => 'Nivel 7 - Demostración en entorno operacional',
                8 => 'Nivel 8 - Sistema completo y calificado',
                9 => 'Nivel 9 - Sistema probado en operación real'
            ];
            return (object)['id' => $nivel, 'nombre' => $nombres[$nivel]];
        });

        return view('transferencia.tecnologica.index', compact(
            'transferencias',
            'kpiTotal',
            'kpiActivos',
            'kpiInactivos',
            'kpiConProyecto',
            'kpiSinProyecto',
            'sectores',
            'tiposTransferencia',
            'estados',
            'modalidades',
            'nivelesTrl'
        ));
    }

    public function create()
    {
        $data = $this->getFormData();
        return view('transferencia.tecnologica.create', $data);
    }

    private function getFormData($transferencia = null)
    {
        // 1. Obtener los tipos de la base de datos PRIMERO.
        $tiposFromDB = TipoTransferencia::where('activo', 1)->orderBy('nombre')->get();

        // 2. Definir el mapa base de modalidades.
        $modalidadesPorTipo = [
            '1' => ['Licencias', 'Consultoría', 'Asesoramiento'],
            '2' => ['Acuerdos de colaboración', 'Capacitación y formación', 'Publicaciones y divulgación'],
            '3' => ['Spin-off', 'Startups'],
        ];
        
        // 3. Preparar el mapa para JavaScript, asegurando que todas las claves sean strings.
        $modalidadesPorTipoJs = [];
        foreach ($tiposFromDB as $tipo) {
            $modalidadesPorTipoJs[(string)$tipo->id] = $modalidadesPorTipo[$tipo->id] ?? [];
        }

        // 4. Retornar todos los datos a la vista.
        return [
            'proyectos' => Proyecto::where('activo', true)->orderBy('titulo')->get(),
            'tipos' => $tiposFromDB,
            'sectores' => SectorAplicacion::where('activo', true)->orderBy('nombre')->get(),
            'solicitudesPi' => SolicitudPi::where('activo', 1)->get(),
            'estadosDesarrollo' => EstadoDesarrollo::all(),
            'tiposPropiedad' => TipoPropiedadIntelectual::all(),
            'estadosTransferencia' => EstadoTransferencia::all(),
            'modalidadesPorTipo' => $modalidadesPorTipoJs,
        ];
    }
    
    public function getSolicitudPiDetails(SolicitudPi $solicitudPi)
    {
        try {
            return response()->json([
                'success' => true,
                'solicitud' => [
                    'fecha_solicitud' => $solicitudPi->fecha_solicitud,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('API: Error al obtener detalles de Solicitud PI: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'No se pudieron cargar los detalles.'], 500);
        }
    }

    public function getProjectDetails($proyectoId)
    {
        try {
            $proyecto = Proyecto::with(['integrantes.persona', 'trl'])->find($proyectoId);

            if (!$proyecto) {
                return response()->json(['success' => false, 'error' => 'Proyecto no encontrado.'], 404);
            }

            $investigadores = $proyecto->integrantes->map(function ($integrante) {
                if ($integrante->persona) {
                    return [
                        'id_persona' => $integrante->persona->id_persona,
                        'nombre_completo' => $integrante->persona->nombres . ' ' . $integrante->persona->apellidos,
                    ];
                }
                return null;
            })->filter();

            $responseData = [
                'success' => true,
                'proyecto' => [
                    'id_proyecto' => $proyecto->id_proyecto,
                    'titulo_tecnologia' => $proyecto->titulo,
                    'resumen' => $proyecto->resumen_ejecutivo,
                    'problema_soluciona' => $proyecto->problema_a_solucionar, // Asegúrate que estos campos existan
                    'descripcion_tecnologia' => $proyecto->descripcion_propuesta,
                    'antecedentes' => $proyecto->antecedentes,
                    'nivel_trl' => $proyecto->trl->id_nivel_trl ?? null,
                    'investigadores' => $investigadores,
                ]
            ];

            return response()->json($responseData);

        } catch (\Exception $e) {
            Log::error('API: Error crítico al obtener detalles del proyecto. ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'No se pudieron cargar los detalles del proyecto.'], 500);
        }
    }

    public function store(StoreTransferenciaRequest $request)
    {
        $validatedData = $request->validated();
        // Asignar el ID numérico del usuario autenticado. auth()->id() puede devolver el username si está configurado así.
        $validatedData['creado_por'] = auth()->user()->id;

        TransferenciaTecnologica::create($validatedData);

        return redirect()->route('transferencia.tecnologica.index')
            ->with('success', 'Transferencia tecnológica creada exitosamente.');
    }

    public function show(TransferenciaTecnologica $transferencia)
    {
        $transferencia->load(['proyecto', 'tipoTransferencia', 'sectorAplicacion', 'investigadorPrincipal', 'estadoDesarrollo', 'propiedadIntelectual', 'estado', 'solicitudPi']);
        return view('transferencia.tecnologica.show', compact('transferencia'));
    }

    public function edit(TransferenciaTecnologica $transferencia)
    {
        $data = $this->getFormData($transferencia);
        $data['transferencia'] = $transferencia;
        
        return view('transferencia.tecnologica.edit', $data);
    }

    public function update(StoreTransferenciaRequest $request, TransferenciaTecnologica $transferencia)
    {
        $validatedData = $request->validated();
        $transferencia->update($validatedData);

        return redirect()->route('transferencia.tecnologica.show', $transferencia->id)
            ->with('success', 'Transferencia tecnológica actualizada exitosamente.');
    }

    public function destroy(TransferenciaTecnologica $transferencia)
    {
        // Cargar relaciones para verificar dependencias
        $transferencia->load(['spinOffs', 'contratos']);

        // Verificar si existen dependencias que impidan el borrado
        if ($transferencia->spinOffs->isNotEmpty() || $transferencia->contratos->isNotEmpty()) {
            $errors = [];
            if ($transferencia->spinOffs->isNotEmpty()) {
                $errors[] = 'tiene ' . $transferencia->spinOffs->count() . ' Spin-Offs/Startups asociados';
            }
            if ($transferencia->contratos->isNotEmpty()) {
                $errors[] = 'tiene ' . $transferencia->contratos->count() . ' contratos asociados';
            }
            $errorMessage = 'No se puede eliminar la transferencia porque ' . implode(' y ', $errors) . '.';
            
            return redirect()->route('transferencia.tecnologica.show', $transferencia->id)
                ->with('error', $errorMessage);
        }

        try {
            $transferencia->delete();
            return redirect()->route('transferencia.tecnologica.index')
                ->with('success', 'Transferencia tecnológica eliminada exitosamente.');
        } catch (\Exception $e) {
            Log::error("Error al eliminar transferencia: " . $e->getMessage());
            return redirect()->route('transferencia.tecnologica.show', $transferencia->id)
                ->with('error', 'Ocurrió un error inesperado al intentar eliminar la transferencia.');
        }
    }
}
