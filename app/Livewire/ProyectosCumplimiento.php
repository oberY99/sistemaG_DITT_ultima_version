<?php

namespace App\Livewire; 

use Livewire\Component;
use App\Models\ProyectoCumplimiento;
use App\Models\Proyecto;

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

    // ✅ CORREGIDO: Campos según tu tabla Y vista
    public $id_proyecto_subvencionado, $titulo, $descripcion, $estado, $prioridad, $fecha_inicio, $fecha_vencimiento, $fecha_completado, $porcentaje_avance, $observaciones, $riesgos_identificados, $acciones_correctivas;
    
    // ✅ AGREGADO: Campos que usa la vista
    public $id_proyecto, $porcentaje_cumplimiento, $fecha_entrega;

    protected $rules = [
        'id_proyecto_subvencionado' => 'required|exists:proyectos,id_proyecto',
        'titulo' => 'nullable|string|max:255',
        'descripcion' => 'nullable|string',
        'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
        'prioridad' => 'nullable|in:Baja,Media,Alta,Crítica',
        'fecha_inicio' => 'nullable|date',
        'fecha_vencimiento' => 'nullable|date|after_or_equal:fecha_inicio',
        'fecha_completado' => 'nullable|date|after_or_equal:fecha_inicio',
        'porcentaje_avance' => 'required|numeric|min:0|max:100',
        'observaciones' => 'nullable|string',
        'riesgos_identificados' => 'nullable|string',
        'acciones_correctivas' => 'nullable|string',
    ];

    public function mount()
    {
        // Valores por defecto
    }

    public function render()
    {
        $cumplimientos = ProyectoCumplimiento::query()
            ->with('proyecto')
            ->when($this->search, function ($query) {
                $query->where('id', 'like', "%{$this->search}%")
                      ->orWhere('titulo', 'like', "%{$this->search}%")
                      ->orWhereHas('proyecto', function ($q) {
                          $q->where('titulo', 'like', "%{$this->search}%");
                      })
                      ->orWhere('estado', 'like', "%{$this->search}%");
            })
            ->when($this->filtroEstado, function ($query) {
                $query->where('estado', $this->filtroEstado);
            })
            ->when($this->filtroProyecto, function ($query) {
                $query->whereHas('proyecto', function ($q) {
                    $q->where('titulo', 'like', "%{$this->filtroProyecto}%");
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        $proyectosDisponibles = Proyecto::all();
        
        // ✅ AGREGADO: Estadísticas para la vista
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
            'fecha_completado', 'porcentaje_avance', 'observaciones', 'riesgos_identificados', 'acciones_correctivas',
            'id_proyecto', 'porcentaje_cumplimiento', 'fecha_entrega'
        ]);
        $this->showCreateModal = true;
    }

    public function guardarCumplimiento()
    {
        $this->validate([
            'id_proyecto_subvencionado' => 'required|exists:proyectos,id_proyecto',
            'porcentaje_avance' => 'required|numeric|min:0|max:100',
            'fecha_vencimiento' => 'required|date',
            'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
            'observaciones' => 'nullable|string',
        ]);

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
            'riesgos_identificados' => $this->riesgos_identificados,
            'acciones_correctivas' => $this->acciones_correctivas,
        ]);
        
        $this->showCreateModal = false;
        session()->flash('message', 'Cumplimiento creado exitosamente.');
    }

    public function abrirModalEditar($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::findOrFail($id);
        
        // Asignar campos según tu tabla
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
        $this->riesgos_identificados = $this->selectedCumplimiento->riesgos_identificados;
        $this->acciones_correctivas = $this->selectedCumplimiento->acciones_correctivas;
        
        $this->showEditModal = true;
    }

    public function actualizarCumplimiento()
    {
        $this->validate([
            'id_proyecto_subvencionado' => 'required|exists:proyectos,id_proyecto',
            'porcentaje_avance' => 'required|numeric|min:0|max:100',
            'fecha_vencimiento' => 'required|date',
            'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
            'observaciones' => 'nullable|string',
        ]);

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
            'riesgos_identificados' => $this->riesgos_identificados,
            'acciones_correctivas' => $this->acciones_correctivas,
        ]);
        
        $this->showEditModal = false;
        session()->flash('message', 'Cumplimiento actualizado exitosamente.');
    }

    public function abrirModalVer($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::with('proyecto')->findOrFail($id);
        $this->showViewModal = true;
    }

    public function abrirModalEliminar($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::findOrFail($id);
        $this->showDeleteModal = true;
    }

    public function eliminarCumplimiento()
    {
        $this->selectedCumplimiento->delete();
        $this->showDeleteModal = false;
        session()->flash('message', 'Cumplimiento eliminado exitosamente.');
    }

    public function limpiarBusqueda()
    {
        $this->reset(['search', 'filtroEstado', 'filtroProyecto']);
    }

    public function limpiarFiltros()
    {
        $this->reset(['search', 'filtroEstado', 'filtroProyecto']);
    }

    // ✅ MÉTODOS QUE USA LA VISTA
    public function verCumplimiento($id)
    {
        $this->abrirModalVer($id);
    }

    public function editarCumplimiento($id)
    {
        $this->abrirModalEditar($id);
    }

    public function confirmarEliminar($id, $titulo = null)
    {
        $this->abrirModalEliminar($id);
    }

    // Métodos para cerrar modales
    public function cerrarModalCrear() { 
        $this->showCreateModal = false; 
        $this->reset([
            'id_proyecto_subvencionado', 'titulo', 'descripcion', 'estado', 'prioridad', 'fecha_inicio', 'fecha_vencimiento',
            'fecha_completado', 'porcentaje_avance', 'observaciones', 'riesgos_identificados', 'acciones_correctivas'
        ]);
    }
    
    public function cerrarModalEditar() { 
        $this->showEditModal = false; 
        $this->selectedCumplimiento = null;
    }
    
    public function cerrarModalVer() { 
        $this->showViewModal = false; 
        $this->selectedCumplimiento = null;
    }
    
    public function cerrarModalEliminar() { 
        $this->showDeleteModal = false; 
        $this->selectedCumplimiento = null;
    }
}