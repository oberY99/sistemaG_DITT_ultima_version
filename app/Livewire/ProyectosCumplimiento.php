<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ProyectoCumplimiento;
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

    // Campos adicionales (opcionales, eliminados si no se usan)
    // Nota: $id_proyecto, $porcentaje_cumplimiento, $fecha_entrega no parecen necesarios y se eliminan por ahora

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
        // Inicialización opcional, por ahora vacío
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

        // Lista simple de proyectos (sin modelo)
        $proyectosDisponibles = collect([
            (object)['id_proyecto' => 1, 'titulo' => 'Proyecto 1'],
            (object)['id_proyecto' => 2, 'titulo' => 'Proyecto 2'],
            (object)['id_proyecto' => 42, 'titulo' => 'BOYA INTELIGENTE'],
        ]);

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
        // Validación
        $this->validate([
            'id_proyecto_subvencionado' => 'required|numeric',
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
                'riesgos_identificados' => null, // Dejado como null
                'acciones_correctivas' => null, // Dejado como null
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

        // Asignar campos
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
            'id_proyecto_subvencionado' => 'required|numeric',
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
                'riesgos_identificados' => null, // Mantenido como null
                'acciones_correctivas' => null, // Mantenido como null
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

    // Métodos para cerrar modales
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