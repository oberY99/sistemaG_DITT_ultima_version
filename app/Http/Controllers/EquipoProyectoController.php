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
        // Puedes agregar filtros si lo deseas
        $proyectos = Proyecto::with(['integrantes'])
            ->where('activo', true)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('components.equipos-tabla', compact('proyectos'));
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
