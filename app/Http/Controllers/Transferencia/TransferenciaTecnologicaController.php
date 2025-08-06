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

        return [
            'proyectos' => Proyecto::where('activo', true)->orderBy('titulo')->get(),
            'tiposTransferencia' => TipoTransferencia::where('activo', true)->orderBy('nombre')->get(),
            'sectoresAplicacion' => SectorAplicacion::where('activo', true)->orderBy('nombre')->get(),
            'investigadores' => $investigadores,
        ];
    }

    public function create()
    {
        $data = $this->getFormData();
        return view('transferencia.tecnologica.create', $data);
    }

    // --- API Endpoint para obtener integrantes por proyecto ---
        public function getIntegrantesPorProyecto($proyectoId)
    {
        Log::info('API: Solicitud para integrantes del proyecto ID: ' . $proyectoId);
        try {
            // Paso 1: Encontrar el proyecto o fallar
            $proyecto = Proyecto::with(['integrantes.persona'])->findOrFail($proyectoId);

            // Paso 2: Mapear los integrantes a la estructura deseada
            $integrantesData = $proyecto->integrantes->map(function ($integrante) {
                return [
                    'id' => $integrante->id_integrante,
                    'nombre' => $integrante->persona ? $integrante->persona->nombre_completo : 'Nombre no disponible',
                ];
            });

            Log::info('API: Integrantes encontrados.', $integrantesData->toArray());
            return response()->json($integrantesData);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('API: Proyecto no encontrado con ID: ' . $proyectoId);
            return response()->json(['error' => 'Proyecto no encontrado.'], 404);
        } catch (\Exception $e) {
            Log::error('API: Error crítico al obtener integrantes. ' . $e->getMessage());
            return response()->json(['error' => 'No se pudieron cargar los integrantes.'], 500);
        }
    }

    public function store(StoreTransferenciaRequest $request)
    {
        $validatedData = $request->validated();

        DB::beginTransaction();
        try {
            $transferencia = TransferenciaTecnologica::create($validatedData);

            DB::commit();

            return redirect()->route('transferencia.tecnologica.index')
                ->with('success', 'Transferencia tecnológica creada exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear transferencia: ' . $e->getMessage());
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
        $data = $this->getFormData();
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
