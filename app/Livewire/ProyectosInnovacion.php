<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Proyecto;
use App\Models\Escuela;
use App\Models\EstadoProyecto;
use App\Models\TipoProyecto; // ✅ AGREGAR MODELO TIPO PROYECTO
use Illuminate\Database\Eloquent\Builder;

class ProyectosInnovacion extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    
    // Variables para filtros
    public $filtroEstado = '';
    public $filtroEscuela = '';
    
    // Propiedades para modales
    public $showViewModal = false;
    public $showEditModal = false;
    public $showCreateModal = false;
    public $showDeleteModal = false;
    public $selectedProyecto = null;
    
    // ✅ PROPIEDADES PARA FORMULARIO (AGREGAR id_tipo_proyecto)
    public $codigo = '';
    public $titulo = '';
    public $nombre_comercial = '';
    public $descripcion = '';
    public $resumen_ejecutivo = '';
    public $fecha_inicio = '';
    public $fecha_fin = '';
    public $presupuesto = '';
    public $id_estado_proyecto = '';
    public $id_tipo_proyecto = ''; // ✅ CAMPO FALTANTE
    public $id_escuela = '';
    
    // ✅ ARRAYS PARA DROPDOWNS (AGREGAR TIPOS)
    public $escuelasDisponibles = [];
    public $estadosDisponibles = [];
    public $tiposDisponibles = []; // ✅ NUEVO ARRAY

    protected $paginationTheme = 'bootstrap';

    // ✅ REGLAS DE VALIDACIÓN MEJORADAS (EVITAR CÓDIGOS DUPLICADOS)
    protected function rules()
    {
        $proyectoId = $this->selectedProyecto ? $this->selectedProyecto->id_proyecto : null;
        
        return [
            'codigo' => [
                'required',
                'string',
                'max:50',
                // Validar que el código sea único, excepto para el proyecto actual (en edición)
                $proyectoId ? 
                    'unique:proyecto,codigo,' . $proyectoId . ',id_proyecto' : 
                    'unique:proyecto,codigo'
            ],
            'titulo' => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'descripcion' => 'required|string',
            'resumen_ejecutivo' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'presupuesto' => 'nullable|numeric|min:0',
            'id_estado_proyecto' => 'required',
            'id_tipo_proyecto' => 'required',
            'id_escuela' => 'required'
        ];
    }

    protected $messages = [
        'codigo.required' => 'El código es obligatorio',
        'codigo.unique' => 'Este código ya existe, por favor elija otro', // ✅ MENSAJE PARA DUPLICADOS
        'titulo.required' => 'El título es obligatorio',
        'descripcion.required' => 'La descripción es obligatoria',
        'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
        'id_estado_proyecto.required' => 'Debe seleccionar un estado',
        'id_tipo_proyecto.required' => 'Debe seleccionar un tipo de proyecto',
        'id_escuela.required' => 'Debe seleccionar una escuela'
    ];

    public function mount()
    {
        logger('ProyectosInnovacion mounted successfully');
        $this->cargarDatosIniciales();
    }

    // ✅ CARGAR DATOS PARA DROPDOWNS (AGREGAR TIPOS)
    public function cargarDatosIniciales()
    {
        $this->escuelasDisponibles = Escuela::where('activo', true)
            ->orderBy('nombre')
            ->get();
            
        $this->estadosDisponibles = EstadoProyecto::orderBy('nombre')->get();
        
        // ✅ CARGAR TIPOS DE PROYECTO
        $this->tiposDisponibles = TipoProyecto::where('activo', true)
            ->orderBy('nombre')
            ->get();
    }

    public function limpiarFiltros()
    {
        $this->filtroEstado = '';
        $this->filtroEscuela = '';
        $this->resetPage();
    }

    public function render()
    {
        try {
            $proyectos = Proyecto::query()
                ->with(['escuela', 'estadoProyecto', 'tipoProyecto']) // ✅ AGREGAR RELACIÓN
                ->where('activo', true)
                ->where('id_fase', 1) // Solo proyectos fase 1
                ->when($this->search, function (Builder $query) {
                    $query->where(function ($q) {
                        $q->where('titulo', 'like', '%' . $this->search . '%')
                          ->orWhere('codigo', 'like', '%' . $this->search . '%')
                          ->orWhere('nombre_comercial', 'like', '%' . $this->search . '%')
                          ->orWhere('descripcion', 'like', '%' . $this->search . '%');
                    });
                })
                ->when($this->filtroEstado, function (Builder $query) {
                    $query->whereHas('estadoProyecto', function ($q) {
                        $q->where('nombre', $this->filtroEstado);
                    });
                })
                ->when($this->filtroEscuela, function (Builder $query) {
                    $query->whereHas('escuela', function ($q) {
                        $q->where('nombre', 'like', '%' . $this->filtroEscuela . '%');
                    });
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage);

            $estadisticas = [
                'total' => Proyecto::where('activo', true)->where('id_fase', 1)->count()
            ];

            logger('Proyectos cargados: ' . $proyectos->count());
            
            return view('livewire.proyectos-innovacion', compact('proyectos', 'estadisticas'));
        } catch (\Exception $e) {
            logger('Error en render: ' . $e->getMessage());
            
            $proyectos = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $this->perPage);
            $estadisticas = ['total' => 0];
            return view('livewire.proyectos-innovacion', compact('proyectos', 'estadisticas'));
        }
    }

    // ===== MÉTODOS CRUD =====
    
    public function abrirModalCrear()
    {
        $this->limpiarFormulario();
        $this->generarCodigoAutomatico();
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
    }

    public function guardarProyecto()
    {
        $this->validate();

        try {
            Proyecto::create([
                'codigo' => $this->codigo,
                'titulo' => $this->titulo,
                'nombre_comercial' => $this->nombre_comercial,
                'descripcion' => $this->descripcion,
                'resumen_ejecutivo' => $this->resumen_ejecutivo,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_fin' => $this->fecha_fin,
                'presupuesto' => $this->presupuesto,
                'id_estado_proyecto' => $this->id_estado_proyecto,
                'id_tipo_proyecto' => $this->id_tipo_proyecto, // ✅ CAMPO AGREGADO
                'id_escuela' => $this->id_escuela,
                'id_fase' => 1, // Siempre fase 1
                'activo' => true
            ]);

            $this->cerrarModalCrear();
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto creado exitosamente'
            ]);
            
        } catch (\Exception $e) {
            logger('Error en guardarProyecto: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al guardar: ' . $e->getMessage()
            ]);
        }
    }

    public function verProyecto($proyectoId)
    {
        logger('verProyecto called with ID: ' . $proyectoId);
        
        try {
            $this->selectedProyecto = Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto']) // ✅ AGREGAR RELACIÓN
                ->where('id_proyecto', $proyectoId)
                ->where('id_fase', 1)
                ->first();
            
            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Proyecto no encontrado con ID: ' . $proyectoId
                ]);
                return;
            }
            
            $this->showViewModal = true;
            $this->dispatch('modal-opened');
            
        } catch (\Exception $e) {
            logger('Error en verProyecto: ' . $e->getMessage());
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    public function editarProyecto($proyectoId = null)
    {
        logger('editarProyecto called with ID: ' . $proyectoId);
        
        if (!$proyectoId) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'ID de proyecto no válido'
            ]);
            return;
        }

        try {
            $this->selectedProyecto = Proyecto::where('id_proyecto', $proyectoId)
                ->where('id_fase', 1)
                ->first();
            
            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Proyecto no encontrado'
                ]);
                return;
            }
            
            // ✅ CARGAR DATOS EN EL FORMULARIO (AGREGAR id_tipo_proyecto)
            $this->codigo = $this->selectedProyecto->codigo;
            $this->titulo = $this->selectedProyecto->titulo;
            $this->nombre_comercial = $this->selectedProyecto->nombre_comercial;
            $this->descripcion = $this->selectedProyecto->descripcion;
            $this->resumen_ejecutivo = $this->selectedProyecto->resumen_ejecutivo;
            $this->fecha_inicio = $this->selectedProyecto->fecha_inicio?->format('Y-m-d');
            $this->fecha_fin = $this->selectedProyecto->fecha_fin?->format('Y-m-d');
            $this->presupuesto = $this->selectedProyecto->presupuesto;
            $this->id_estado_proyecto = $this->selectedProyecto->id_estado_proyecto;
            $this->id_tipo_proyecto = $this->selectedProyecto->id_tipo_proyecto; // ✅ AGREGAR
            $this->id_escuela = $this->selectedProyecto->id_escuela;
            
            $this->showEditModal = true;
            $this->dispatch('modal-opened');
            
        } catch (\Exception $e) {
            logger('Error en editarProyecto: ' . $e->getMessage());
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function actualizarProyecto()
    {
        $this->validate();

        try {
            $this->selectedProyecto->update([
                'codigo' => $this->codigo,
                'titulo' => $this->titulo,
                'nombre_comercial' => $this->nombre_comercial,
                'descripcion' => $this->descripcion,
                'resumen_ejecutivo' => $this->resumen_ejecutivo,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_fin' => $this->fecha_fin,
                'presupuesto' => $this->presupuesto,
                'id_estado_proyecto' => $this->id_estado_proyecto,
                'id_tipo_proyecto' => $this->id_tipo_proyecto, // ✅ AGREGAR
                'id_escuela' => $this->id_escuela
            ]);

            $this->cerrarModalEditar();
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto actualizado exitosamente'
            ]);
            
        } catch (\Exception $e) {
            logger('Error en actualizarProyecto: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al actualizar: ' . $e->getMessage()
            ]);
        }
    }

    public function confirmarEliminar($proyectoId, $titulo = '')
    {
        logger('confirmarEliminar called with ID: ' . $proyectoId);
        
        try {
            $this->selectedProyecto = Proyecto::where('id_proyecto', $proyectoId)
                ->where('id_fase', 1)
                ->first();
            
            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Proyecto no encontrado'
                ]);
                return;
            }
            
            $this->showDeleteModal = true;
            $this->dispatch('modal-opened');
            
        } catch (\Exception $e) {
            logger('Error en confirmarEliminar: ' . $e->getMessage());
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function eliminarProyecto()
    {
        try {
            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'No hay proyecto seleccionado para eliminar'
                ]);
                return;
            }
            
            $tituloProyecto = $this->selectedProyecto->titulo;
            
            // Soft delete
            $this->selectedProyecto->activo = false;
            $this->selectedProyecto->save();
            
            $this->cerrarModalEliminar();
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto eliminado: ' . $tituloProyecto
            ]);
            
        } catch (\Exception $e) {
            logger('Error en eliminarProyecto: ' . $e->getMessage());
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar: ' . $e->getMessage()
            ]);
        }
    }

    // ===== MÉTODOS AUXILIARES CORREGIDOS =====

    private function generarCodigoAutomatico()
    {
        // ✅ MÉTODO MEJORADO: Buscar el último código USADO, no solo el último ID
        $ultimoCodigo = Proyecto::where('codigo', 'like', 'PROY-%')
            ->orderByRaw('CAST(SUBSTRING(codigo, 6) AS UNSIGNED) DESC') // Ordenar por número del código
            ->first();
        
        if ($ultimoCodigo) {
            // Extraer el número del último código (ej: PROY-0040 -> 40)
            $numeroActual = (int) str_replace('PROY-', '', $ultimoCodigo->codigo);
            $siguienteNumero = $numeroActual + 1;
        } else {
            $siguienteNumero = 1;
        }
        
        // Generar el siguiente código disponible
        do {
            $nuevoCodigo = 'PROY-' . str_pad($siguienteNumero, 4, '0', STR_PAD_LEFT);
            
            // Verificar si el código ya existe
            $existe = Proyecto::where('codigo', $nuevoCodigo)->exists();
            
            if ($existe) {
                $siguienteNumero++; // Si existe, probar con el siguiente número
            }
        } while ($existe);
        
        $this->codigo = $nuevoCodigo;
        
        logger('Código generado automáticamente: ' . $this->codigo);
    }

    private function limpiarFormulario()
    {
        $this->codigo = '';
        $this->titulo = '';
        $this->nombre_comercial = '';
        $this->descripcion = '';
        $this->resumen_ejecutivo = '';
        $this->fecha_inicio = '';
        $this->fecha_fin = '';
        $this->presupuesto = '';
        $this->id_estado_proyecto = '';
        $this->id_tipo_proyecto = ''; // ✅ LIMPIAR CAMPO
        $this->id_escuela = '';
        $this->selectedProyecto = null;
        $this->resetValidation();
    }

    // ===== CERRAR MODALES =====
    
    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->limpiarFormulario();
        $this->dispatch('modal-closed');
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->limpiarFormulario();
        $this->dispatch('modal-closed');
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    // ===== MÉTODOS DE UTILIDAD =====
    
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function getListeners()
    {
        return [
            'refreshComponent' => '$refresh',
        ];
    }
}