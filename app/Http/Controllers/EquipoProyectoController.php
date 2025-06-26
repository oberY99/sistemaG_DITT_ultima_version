<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

class EquipoProyectoController extends Controller
{
    /**
     * Muestra el listado de equipos/participantes agrupados por proyecto.
     */
    public function index(Request $request)
    {
        // Obtener todos los integrantes con su proyecto asociado
        $integrantes = \App\Models\Integrante::with('proyecto')
            ->orderByDesc('id_integrante')
            ->get();
        return view('components.equipos-tabla', compact('integrantes'));
    }

    public function verIntegrantes($id_integrante)
    {
        try {
            $this->selectedIntegrantesProyecto = Proyecto::with([
                'escuela',
                'estadoProyecto',
                'tipoProyecto',
                'integrantesActivos'
            ])->find($id_integrante);

            if ($this->selectedIntegrantesProyecto->count() == 0) {
                $this->showViewModal = true;
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedProyecto = null;
    }
}
