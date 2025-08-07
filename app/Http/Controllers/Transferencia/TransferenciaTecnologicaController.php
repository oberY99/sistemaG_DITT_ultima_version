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

        return view('transferencia.tecnologica.index', compact('transferencias'));
    }

    public function create()
    {
        $data = $this->getFormData();
        return view('transferencia.tecnologica.create', $data);
    }

    private function getFormData($transferencia = null)
    {
        $modalidadesPorTipo = [
            '1' => ['Licencia', 'Consultoría', 'Asesoramiento'], // ID 1 -> Comercial
            '2' => ['Acuerdos de colaboración', 'Capacitación y formación', 'Publicaciones y divulgación'], // ID 2 -> No Comercial
            '3' => ['Spin-off', 'Startups'], // ID 3 -> Generación de Empresa
        ];
        
        return [
            'proyectos' => Proyecto::where('activo', true)->orderBy('titulo')->get(),
            'tipos' => TipoTransferencia::where('activo', 1)->orderBy('nombre')->get(),
            'sectores' => SectorAplicacion::where('activo', true)->orderBy('nombre')->get(),
            'solicitudesPi' => SolicitudPi::where('activo', 1)->get(),
            'estadosDesarrollo' => EstadoDesarrollo::all(),
            'tiposPropiedad' => TipoPropiedadIntelectual::all(),
            'estadosTransferencia' => EstadoTransferencia::all(),
            'modalidadesPorTipo' => $modalidadesPorTipo,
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
                    'resumen' => $proyecto->resumen_ejecutivo, // Asegúrate que 'resumen_ejecutivo' exista en tu modelo Proyecto
                    'nivel_trl' => $proyecto->trl->id ?? null, // Asegúrate que la relación 'trl' exista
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
        $validatedData['creado_por'] = auth()->id();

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
        $transferencia->delete();
        return redirect()->route('transferencia.tecnologica.index')
            ->with('success', 'Transferencia tecnológica eliminada exitosamente.');
    }
}
