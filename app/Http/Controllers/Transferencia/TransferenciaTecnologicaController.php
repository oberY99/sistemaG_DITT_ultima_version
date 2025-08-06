<?php

namespace App\Http\Controllers\Transferencia;

use App\Http\Controllers\Controller;
use App\Models\TransferenciaTecnologica;
use App\Models\Proyecto;
use App\Models\TipoTransferencia;
use App\Models\SectorAplicacion;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransferenciaTecnologicaController extends Controller
{
    public function index()
    {
        $transferencias = TransferenciaTecnologica::with(['proyecto', 'tipoTransferencia', 'sectorAplicacion', 'investigadorPrincipal'])
            ->latest()
            ->paginate(15);

        return view('transferencia.tecnologica.index', compact('transferencias'));
    }

    public function create()
    {
        $proyectos = Proyecto::where('activo', true)->orderBy('titulo')->get();
        $tiposTransferencia = TipoTransferencia::where('activo', true)->orderBy('nombre')->get();
        $sectoresAplicacion = SectorAplicacion::where('activo', true)->orderBy('nombre')->get();
        $investigadores = Persona::where('activo', true)->orderBy('nombres')->get();

        return view('transferencia.tecnologica.create', compact('proyectos', 'tiposTransferencia', 'sectoresAplicacion', 'investigadores'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_proyecto' => 'nullable|exists:proyectos,id',
            'id_investigador_principal' => 'required|exists:personas,id',
            'id_tipo_transferencia' => 'required|exists:tipos_transferencia,id',
            'id_sector_aplicacion' => 'required|exists:sectores_aplicacion,id',
            'titulo' => 'required|string|max:255',
            'resumen' => 'required|string',
        ]);

        try {
            $transferencia = TransferenciaTecnologica::create($validatedData);
            return redirect()->route('transferencia-tecnologica.show', $transferencia->id)
                ->with('success', 'Transferencia tecnológica creada exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear transferencia: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al crear la transferencia tecnológica.');
        }
    }

    public function show(TransferenciaTecnologica $transferenciaTecnologica)
    {
        $transferenciaTecnologica->load(['proyecto', 'tipoTransferencia', 'sectorAplicacion', 'investigadorPrincipal', 'contratos', 'spinOffs']);
        return view('transferencia.tecnologica.show', ['transferencia' => $transferenciaTecnologica]);
    }

    public function edit(TransferenciaTecnologica $transferenciaTecnologica)
    {
        $proyectos = Proyecto::where('activo', true)->orderBy('titulo')->get();
        $tiposTransferencia = TipoTransferencia::where('activo', true)->orderBy('nombre')->get();
        $sectoresAplicacion = SectorAplicacion::where('activo', true)->orderBy('nombre')->get();
        $investigadores = Persona::where('activo', true)->orderBy('nombres')->get();

        return view('transferencia.tecnologica.edit', [
            'transferencia' => $transferenciaTecnologica,
            'proyectos' => $proyectos,
            'tiposTransferencia' => $tiposTransferencia,
            'sectoresAplicacion' => $sectoresAplicacion,
            'investigadores' => $investigadores
        ]);
    }

    public function update(Request $request, TransferenciaTecnologica $transferenciaTecnologica)
    {
        $validatedData = $request->validate([
            'id_proyecto' => 'nullable|exists:proyectos,id',
            'id_investigador_principal' => 'required|exists:personas,id',
            'id_tipo_transferencia' => 'required|exists:tipos_transferencia,id',
            'id_sector_aplicacion' => 'required|exists:sectores_aplicacion,id',
            'titulo' => 'required|string|max:255',
            'resumen' => 'required|string',
        ]);

        try {
            $transferenciaTecnologica->update($validatedData);
            return redirect()->route('transferencia-tecnologica.show', $transferenciaTecnologica->id)
                ->with('success', 'Transferencia tecnológica actualizada exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar transferencia: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al actualizar la transferencia tecnológica.');
        }
    }

    public function destroy(TransferenciaTecnologica $transferenciaTecnologica)
    {
        try {
            $transferenciaTecnologica->delete();
            return redirect()->route('transferencia-tecnologica.index')
                ->with('success', 'Transferencia tecnológica eliminada exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar transferencia: ' . $e->getMessage());
            return back()->with('error', 'Error al eliminar la transferencia tecnológica.');
        }
    }
}
