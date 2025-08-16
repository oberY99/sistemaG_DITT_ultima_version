<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Proyecto;

class ProyectosListado extends Component
{
    // Para el modal de eliminación permanente
    public $showDeletePermanentModal = false;
    public $proyectoIdEliminarPermanentemente = null;
    use WithPagination;

    // Lista de eventos que este componente escucha
    protected $listeners = [
        'proyecto-guardado' => 'handleProyectoGuardado'
    ];

    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Filtros
    public $filtroEstado = '';
    public $filtroEscuela = '';
    public $filtroTipo = '';
    public $filtroDesde = '';
    public $filtroHasta = '';
    public $soloActivos = true;

    // KPIs
    public $kpiActivos = 0;
    public $kpiEnProceso = 0;
    public $kpiFinalizados = 0;

    public $selectedProyecto = null;
    public $showViewModal = false;
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Limpia el término de búsqueda y restablece la paginación
     */
    public function limpiarBusqueda()
    {
        $this->reset('search');
        $this->resetPage();

        // Forzar la actualización del DOM
        $this->dispatch('search-cleared');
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

    // === Métodos igualados a Innovación ===
    public function verProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::with(['escuela', 'estadoProyecto'])
                ->where('id_proyecto', $proyectoId)
                ->where('activo', true)
                ->first();

            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Proyecto no encontrado'
                ]);
                return;
            }

            $this->showViewModal = true;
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
        $this->dispatch('modal-closed');
    }

    public function editarProyecto($proyectoId)
    {
        $this->abrirModalEditar($proyectoId);
        $this->cerrarModalVer(); // Cierra el modal de vista para una transición fluida
    }

    public function abrirModalCrear()
    {
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
    }
    public function abrirModalEditar($proyectoId)
    {
        \Illuminate\Support\Facades\Log::info("ID del proyecto recibido para edición: " . $proyectoId);
        try {
            $this->selectedProyecto = Proyecto::findOrFail($proyectoId);
            \Illuminate\Support\Facades\Log::info("Proyecto encontrado con ID: " . $this->selectedProyecto->id_proyecto);
            $this->showEditModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error al abrir modal de edición: " . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al abrir el modal de edición: ' . $e->getMessage()
            ]);
        }
    }


    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->dispatch('modal-closed');
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    /**
     * Muestra el modal de confirmación para la eliminación permanente en cascada.
     *
     * @param int $proyectoId
     */
    public function confirmarEliminacionPermanente($proyectoId)
    {
        $this->proyectoIdEliminarPermanentemente = $proyectoId;
        $this->showDeletePermanentModal = true;
        $this->dispatch('modal-opened');
    }

    /**
     * Ejecuta la eliminación física (hard delete) del proyecto y todas sus relaciones.
     */
    public function eliminarProyectoPermanentemente()
    {
        if (!$this->proyectoIdEliminarPermanentemente) {
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'ID de proyecto no especificado.']);
            return;
        }

        try {
            $proyecto = Proyecto::findOrFail($this->proyectoIdEliminarPermanentemente);

            // El segundo parámetro `true` indica un hard delete
            $proyecto->eliminarEnCascada(true);

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'alert',
                'mensaje' => '¡Proyecto y todas sus relaciones eliminados permanentemente!'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'Error: Proyecto no encontrado.']);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error inesperado al eliminar el proyecto: ' . $e->getMessage()
            ]);
            // Opcional: Loggear el error para depuración
            // \Illuminate\Support\Facades\Log::error('Error en eliminación permanente: ' . $e->getMessage());
        } finally {
            // Cierra el modal y resetea las propiedades sin importar el resultado
            $this->showDeletePermanentModal = false;
            $this->proyectoIdEliminarPermanentemente = null;
            $this->resetPage(); // Refresca la lista de proyectos
        }
    }

    public function confirmarEliminar($proyectoId, $titulo = '')
    {
        \Illuminate\Support\Facades\Log::info("=== confirmarEliminar INICIO ===");
        \Illuminate\Support\Facades\Log::info("ID del proyecto: {$proyectoId}");
        \Illuminate\Support\Facades\Log::info("Título: {$titulo}");
        \Illuminate\Support\Facades\Log::info("selectedProyecto ANTES: " . ($this->selectedProyecto ? $this->selectedProyecto->id_proyecto : 'null'));
        \Illuminate\Support\Facades\Log::info("showDeleteModal ANTES: " . ($this->showDeleteModal ? 'true' : 'false'));

        try {
            $this->selectedProyecto = Proyecto::where('id_proyecto', $proyectoId)->first();
            \Illuminate\Support\Facades\Log::info("Proyecto encontrado: " . ($this->selectedProyecto ? 'Sí' : 'No'));

            if (!$this->selectedProyecto) {
                $mensajeError = 'Proyecto no encontrado con ID: ' . $proyectoId;
                \Illuminate\Support\Facades\Log::error($mensajeError);
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => $mensajeError
                ]);
                return;
            }

            $this->showDeleteModal = true;
            $this->dispatch('modal-opened');
            \Illuminate\Support\Facades\Log::info("Modal abierto. showDeleteModal = true");
            \Illuminate\Support\Facades\Log::info("selectedProyecto DESPUÉS: " . $this->selectedProyecto->id_proyecto);
        } catch (\Exception $e) {
            $errorMsg = 'Error en confirmarEliminar: ' . $e->getMessage();
            \Illuminate\Support\Facades\Log::error($errorMsg);
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => $errorMsg
            ]);
        }
        \Illuminate\Support\Facades\Log::info("=== confirmarEliminar FIN ===");
    }

    public function cerrarModalEliminar()
    {
        \Illuminate\Support\Facades\Log::info("=== cerrarModalEliminar INICIO ===");
        \Illuminate\Support\Facades\Log::info("showDeleteModal ANTES: " . ($this->showDeleteModal ? 'true' : 'false'));
        \Illuminate\Support\Facades\Log::info("selectedProyecto ANTES: " . ($this->selectedProyecto ? $this->selectedProyecto->id_proyecto : 'null'));

        $this->showDeleteModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');

        \Illuminate\Support\Facades\Log::info("showDeleteModal DESPUÉS: " . ($this->showDeleteModal ? 'true' : 'false'));
        \Illuminate\Support\Facades\Log::info("selectedProyecto DESPUÉS: " . ($this->selectedProyecto ? $this->selectedProyecto->id_proyecto : 'null'));
        \Illuminate\Support\Facades\Log::info("Emitiendo evento de refresco");

        // Forzar un pequeño retraso para asegurar que el modal se cierre completamente
        $this->dispatch('$refresh');
        \Illuminate\Support\Facades\Log::info("=== cerrarModalEliminar FIN ===");
    }

    /**
     * Maneja el evento cuando un proyecto se guarda desde el wizard
     * Refresca el listado y muestra un mensaje de éxito
     */
    public function handleProyectoGuardado()
    {
        // Refresca el listado de proyectos
        $this->resetPage();

        // Registra la acción en el log
        \Illuminate\Support\Facades\Log::info("Listado de proyectos actualizado después de guardar un proyecto");
    }

    public function solicitarEdicion($proyectoId)
    {
        // Emite un evento hacia arriba, al componente padre (ProyectosManager).
        $this->dispatch('solicitarEdicionProyecto', $proyectoId);
    }

    public function eliminarProyecto()
    {
        \Illuminate\Support\Facades\Log::info("=== eliminarProyecto INICIO ===");
        \Illuminate\Support\Facades\Log::info('Proyecto seleccionado:', [
            'id' => $this->selectedProyecto?->id_proyecto,
            'titulo' => $this->selectedProyecto?->titulo
        ]);

        if (!$this->selectedProyecto) {
            $mensajeError = 'No hay proyecto seleccionado para eliminar';
            \Illuminate\Support\Facades\Log::error($mensajeError);
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => $mensajeError
            ]);
            return;
        }

        try {
            $tituloProyecto = $this->selectedProyecto->titulo ?? '';
            $proyectoId = $this->selectedProyecto->id_proyecto;
            $proyecto = $this->selectedProyecto;


            // Cerrar el modal inmediatamente
            $this->showDeleteModal = false;
            $this->dispatch('modal-closed');

            // Mostrar mensaje de proceso
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'info',
                'mensaje' => 'Eliminando proyecto y sus relaciones...',
                'autoCierre' => false
            ]);

            // Ejecutar eliminación en cascada
            $resultado = $proyecto->eliminarEnCascada(false); // false = no eliminar físicamente, solo marcar como inactivo

            // Registrar resultado detallado en log
            \Illuminate\Support\Facades\Log::info("Resultado de eliminación en cascada:", $resultado);

            // Verificar si hubo errores
            if (count($resultado['errores']) > 0) {
                // Hubo algunos errores, pero posiblemente se eliminó parte
                $mensajeAdvertencia = 'El proyecto fue eliminado con advertencias. Por favor, contacte al administrador.';
                \Illuminate\Support\Facades\Log::warning($mensajeAdvertencia);
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'warning',
                    'mensaje' => $mensajeAdvertencia,
                    'duracion' => 8000
                ]);
            } else {
                // Eliminación exitosa
                $mensajeExito = 'Proyecto eliminado: ' . $tituloProyecto;
                \Illuminate\Support\Facades\Log::info($mensajeExito);
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'success',
                    'mensaje' => $mensajeExito
                ]);
            }

            // Limpiar el estado
            $this->selectedProyecto = null;

            // Forzar un refresco completo del componente
            $this->resetPage();
            \Illuminate\Support\Facades\Log::info("=== eliminarProyecto FIN ===");
        } catch (\Exception $e) {
            $mensajeError = 'Error al eliminar proyecto: ' . $e->getMessage();
            \Illuminate\Support\Facades\Log::error($mensajeError);
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => $mensajeError,
                'duracion' => 8000
            ]);
        }
    }

    public function render()
    {
        $query = Proyecto::query()
            ->with(['escuela', 'estadoProyecto','fase'])
            ->when($this->soloActivos, fn($q) => $q->where('activo', true))
            ->when($this->search, function ($q) {
                $q->where(function($subQuery) {
                    $subQuery->where('titulo', 'like', '%'.$this->search.'%')
                             ->orWhere('codigo', 'like', '%'.$this->search.'%')
                             ->orWhere('nombre_comercial', 'like', '%'.$this->search.'%')
                             ->orWhere('descripcion', 'like', '%'.$this->search.'%')
                             ->orWhere('objetivo', 'like', '%'.$this->search.'%')
                             ->orWhere('presupuesto', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filtroEstado, fn($q) => $q->where('id_estado_proyecto', $this->filtroEstado))
            ->when($this->filtroEscuela, fn($q) => $q->where('id_escuela', $this->filtroEscuela))
            ->when($this->filtroTipo, fn($q) => $q->where('id_tipo_proyecto', $this->filtroTipo))
            ->when($this->filtroDesde, fn($q) => $q->whereDate('fecha_inicio', '>=', $this->filtroDesde))
            ->when($this->filtroHasta, fn($q) => $q->whereDate('fecha_inicio', '<=', $this->filtroHasta));

        // KPIs
        $this->kpiActivos = (clone $query)->where('activo', true)->count();
        $this->kpiEnProceso = (clone $query)->where('id_estado_proyecto', 1)->count();
        $this->kpiFinalizados = (clone $query)->where('id_estado_proyecto', 3)->count();

        $total = (clone $query)->count();

        $proyectos = $query
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.proyectos-listado', [
            'proyectos' => $proyectos,
            'total' => $total,
            'showViewModal' => $this->showViewModal,
            'showCreateModal' => $this->showCreateModal,
            'showEditModal' => $this->showEditModal,
            'selectedProyecto' => $this->selectedProyecto,
        ]);
    }
}
