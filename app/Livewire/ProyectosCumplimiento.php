<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ProyectoCumplimiento;
use App\Models\Proyecto; // Importar el modelo Proyecto
use Illuminate\Support\Facades\Log;

class ProyectosCumplimiento extends Component
{
    public $search = '';
    public $filtroEstado = '';
    public $filtroProyecto = '';
    public $sortField = 'id';
    public $sortDirection = 'asc';
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $selectedCumplimiento = null;

    // Campos del formulario
    public $id_proyecto_subvencionado, $titulo, $descripcion, $estado, $prioridad, $fecha_inicio, $fecha_vencimiento, $fecha_completado, $porcentaje_avance, $observaciones;

    protected $messages = [
        'id_proyecto_subvencionado.required' => 'Debe ingresar un ID de proyecto.',
        'porcentaje_avance.required' => 'El porcentaje de cumplimiento es obligatorio.',
        'porcentaje_avance.numeric' => 'El porcentaje debe ser un número.',
        'porcentaje_avance.min' => 'El porcentaje no puede ser menor a 0.',
        'porcentaje_avance.max' => 'El porcentaje no puede ser mayor a 100.',
        'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
        'fecha_vencimiento.date' => 'La fecha de vencimiento debe ser una fecha válida.',
        'estado.required' => 'Debe seleccionar un estado.',
        'estado.in' => 'El estado seleccionado no es válido.',
        'titulo.max' => 'El título no puede exceder los 255 caracteres.',
        'descripcion.string' => 'La descripción debe ser un texto válido.',
        'observaciones.string' => 'Las observaciones deben ser un texto válido.',
    ];

    public function mount()
    {
        $this->reset([
            'id_proyecto_subvencionado', 'titulo', 'descripcion', 'estado', 'prioridad', 'fecha_inicio', 'fecha_vencimiento',
            'fecha_completado', 'porcentaje_avance', 'observaciones'
        ]);
    }

    public function render()
    {
        $cumplimientos = ProyectoCumplimiento::query()
            ->when($this->search, function ($query) {
                $query->where('id', 'like', "%{$this->search}%")
                      ->orWhere('titulo', 'like', "%{$this->search}%")
                      ->orWhere('id_proyecto_subvencionado', 'like', "%{$this->search}%")
                      ->orWhere('estado', 'like', "%{$this->search}%");
            })
            ->when($this->filtroEstado, function ($query) {
                $query->where('estado', $this->filtroEstado);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        // Filtrar proyectos disponibles con id_fase = 1
        $proyectosDisponibles = Proyecto::where('id_fase', 1)
            ->get()
            ->map(function ($proyecto) {
                return (object)[
                    'id_proyecto' => $proyecto->id_proyecto,
                    'titulo' => $proyecto->titulo ?? 'Sin título',
                ];
            });

        $estadisticas = [
            'total' => $cumplimientos->total()
        ];

        return view('livewire.proyectos-cumplimiento', [
            'cumplimientos' => $cumplimientos,
            'proyectosDisponibles' => $proyectosDisponibles,
            'estadisticas' => $estadisticas,
        ]);
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function abrirModalCrear()
    {
        $this->reset([
            'id_proyecto_subvencionado', 'titulo', 'descripcion', 'estado', 'prioridad', 'fecha_inicio', 'fecha_vencimiento',
            'fecha_completado', 'porcentaje_avance', 'observaciones'
        ]);
        $this->resetErrorBag();
        $this->showCreateModal = true;
    }

    public function guardarCumplimiento()
    {
        $this->validate([
            'id_proyecto_subvencionado' => 'required|numeric|exists:proyecto,id_proyecto', // Cambiar de 'proyectos' a 'proyecto'
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
            'prioridad' => 'nullable|in:Baja,Media,Alta,Crítica',
            'fecha_inicio' => 'nullable|date',
            'fecha_vencimiento' => 'required|date',
            'fecha_completado' => 'nullable|date',
            'porcentaje_avance' => 'required|numeric|min:0|max:100',
            'observaciones' => 'nullable|string',
        ], $this->messages);

        try {
            ProyectoCumplimiento::create([
                'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                'titulo' => $this->titulo,
                'descripcion' => $this->descripcion,
                'estado' => $this->estado,
                'prioridad' => $this->prioridad,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_vencimiento' => $this->fecha_vencimiento,
                'fecha_completado' => $this->fecha_completado,
                'porcentaje_avance' => $this->porcentaje_avance,
                'observaciones' => $this->observaciones,
                'riesgos_identificados' => null,
                'acciones_correctivas' => null,
            ]);

            Log::info('Cumplimiento creado:', [
                'data' => [
                    'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                    'titulo' => $this->titulo,
                    'estado' => $this->estado,
                    'porcentaje_avance' => $this->porcentaje_avance,
                    'fecha_vencimiento' => $this->fecha_vencimiento,
                ]
            ]);

            $this->cerrarModalCrear();
            session()->flash('message', 'Cumplimiento creado exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear cumplimiento: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'Error al crear el cumplimiento: ' . $e->getMessage());
        }
    }

    public function editarCumplimiento($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::findOrFail($id);

        $this->id_proyecto_subvencionado = $this->selectedCumplimiento->id_proyecto_subvencionado;
        $this->titulo = $this->selectedCumplimiento->titulo;
        $this->descripcion = $this->selectedCumplimiento->descripcion;
        $this->estado = $this->selectedCumplimiento->estado;
        $this->prioridad = $this->selectedCumplimiento->prioridad;
        $this->fecha_inicio = $this->selectedCumplimiento->fecha_inicio;
        $this->fecha_vencimiento = $this->selectedCumplimiento->fecha_vencimiento;
        $this->fecha_completado = $this->selectedCumplimiento->fecha_completado;
        $this->porcentaje_avance = $this->selectedCumplimiento->porcentaje_avance;
        $this->observaciones = $this->selectedCumplimiento->observaciones;

        $this->resetErrorBag();
        $this->showEditModal = true;
    }

    public function actualizarCumplimiento()
    {
        $this->validate([
            'id_proyecto_subvencionado' => 'required|numeric|exists:proyecto,id_proyecto', // Cambiar de 'proyectos' a 'proyecto'
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
            'prioridad' => 'nullable|in:Baja,Media,Alta,Crítica',
            'fecha_inicio' => 'nullable|date',
            'fecha_vencimiento' => 'required|date',
            'fecha_completado' => 'nullable|date',
            'porcentaje_avance' => 'required|numeric|min:0|max:100',
            'observaciones' => 'nullable|string',
        ], $this->messages);

        try {
            $this->selectedCumplimiento->update([
                'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                'titulo' => $this->titulo,
                'descripcion' => $this->descripcion,
                'estado' => $this->estado,
                'prioridad' => $this->prioridad,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_vencimiento' => $this->fecha_vencimiento,
                'fecha_completado' => $this->fecha_completado,
                'porcentaje_avance' => $this->porcentaje_avance,
                'observaciones' => $this->observaciones,
                'riesgos_identificados' => null,
                'acciones_correctivas' => null,
            ]);

            Log::info('Cumplimiento actualizado:', [
                'id' => $this->selectedCumplimiento->id,
                'data' => [
                    'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                    'titulo' => $this->titulo,
                    'estado' => $this->estado,
                    'porcentaje_avance' => $this->porcentaje_avance,
                    'fecha_vencimiento' => $this->fecha_vencimiento,
                ]
            ]);

            $this->cerrarModalEditar();
            session()->flash('message', 'Cumplimiento actualizado exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar cumplimiento: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'Error al actualizar el cumplimiento: ' . $e->getMessage());
        }
    }

    public function verCumplimiento($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::findOrFail($id);
        $this->showViewModal = true;
    }

    public function confirmarEliminar($id, $titulo = null)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::findOrFail($id);
        $this->showDeleteModal = true;
    }

    public function eliminarCumplimiento()
    {
        try {
            $this->selectedCumplimiento->delete();
            $this->cerrarModalEliminar();
            session()->flash('message', 'Cumplimiento eliminado exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar cumplimiento: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'Error al eliminar el cumplimiento: ' . $e->getMessage());
        }
    }

    public function limpiarBusqueda()
    {
        $this->reset(['search', 'filtroEstado', 'filtroProyecto']);
    }

    public function limpiarFiltros()
    {
        $this->reset(['search', 'filtroEstado', 'filtroProyecto']);
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->reset([
            'id_proyecto_subvencionado', 'titulo', 'descripcion', 'estado', 'prioridad', 'fecha_inicio', 'fecha_vencimiento',
            'fecha_completado', 'porcentaje_avance', 'observaciones'
        ]);
        $this->resetErrorBag();
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedCumplimiento = null;
        $this->resetErrorBag();
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedCumplimiento = null;
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedCumplimiento = null;
    }
}