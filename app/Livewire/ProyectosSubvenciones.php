<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Subvenciones;
use App\Models\Proyecto;
use Illuminate\Validation\ValidationException;

class ProyectosSubvenciones extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // ===== PROPIEDADES BÁSICAS =====
    public $search = '';
    public $filtroEstado = '';
    public $filtroEntidad = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // ===== ESTADOS DE MODALES =====
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $selectedSubvencion = null;

    // ===== CAMPOS DEL FORMULARIO =====
    public $codigo_subvencion = '';
    public $nombre_subvencion = '';
    public $entidad_financiadora = '';
    public $monto_subvencion = '';
    public $fecha_inicio_subvencion = '';
    public $fecha_fin_subvencion = '';
    public $estado_subvencion = 'Activo';
    public $observaciones = '';
    public $id_proyecto_selected = null;
    public $proyectoSeleccionado = null;

    // ===== REGLAS DE VALIDACIÓN =====
    protected function rules()
    {
        return [
            'codigo_subvencion' => 'required|string|max:100',
            'nombre_subvencion' => 'required|string|max:255',
            'entidad_financiadora' => 'required|string|max:255',
            'monto_subvencion' => 'required|numeric|min:0',
            'fecha_inicio_subvencion' => 'required|date',
            'fecha_fin_subvencion' => 'nullable|date|after_or_equal:fecha_inicio_subvencion',
            'estado_subvencion' => 'required|string',
            'observaciones' => 'nullable|string|max:1000',
            'id_proyecto_selected' => 'nullable|exists:proyecto,id_proyecto',
        ];
    }

    protected $messages = [
        'nombre_subvencion.required' => 'El nombre de la subvención es obligatorio',
        'entidad_financiadora.required' => 'La entidad financiadora es obligatoria',
        'monto_subvencion.required' => 'El monto es obligatorio',
        'monto_subvencion.numeric' => 'El monto debe ser un número',
        'fecha_inicio_subvencion.required' => 'La fecha de inicio es obligatoria',
    ];

    // ===== CICLO DE VIDA =====
    public function mount()
    {
        $this->codigo_subvencion = Subvenciones::generarCodigo();
    }

    // ===== MÉTODOS DE BÚSQUEDA =====
    public function updatingSearch() { $this->resetPage(); }
    public function updatingFiltroEstado() { $this->resetPage(); }
    public function updatingFiltroEntidad() { $this->resetPage(); }

    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->filtroEstado = '';
        $this->filtroEntidad = '';
        $this->resetPage();
    }

    public function limpiarFiltros()
    {
        $this->filtroEstado = '';
        $this->filtroEntidad = '';
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    // ===== MODAL CREAR =====
    public function abrirModalCrear()
    {
        $this->resetForm();
        $this->codigo_subvencion = Subvenciones::generarCodigo();
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
    }

   public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetForm();
        $this->dispatch('modal-closed');
        
        \Log::info('✅ Modal de crear cerrado correctamente');
    }

    // ⭐ MÉTODO GUARDAR - CORREGIDO Y FUNCIONAL
    public function guardarSubvencion()
    {
        \Log::info('🚀 INICIANDO GUARDADO DE SUBVENCIÓN');
        
        try {
            // Validar datos
            $validated = $this->validate();
            \Log::info('✅ Validación exitosa', $validated);

            // 🚨 VALIDACIÓN CRÍTICA: Asegurar que id_proyecto sea numérico
            $idProyectoFinal = null;
            if ($this->id_proyecto_selected) {
                if (is_numeric($this->id_proyecto_selected)) {
                    $idProyectoFinal = (int) $this->id_proyecto_selected;
                    \Log::info("✅ ID_PROYECTO NUMÉRICO CORRECTO: {$idProyectoFinal}");
                } else {
                    // Si por alguna razón llega un código, convertirlo
                    $proyecto = \App\Models\Proyecto::where('codigo', $this->id_proyecto_selected)->first();
                    if ($proyecto) {
                        $idProyectoFinal = $proyecto->id_proyecto;
                        \Log::warning("🚨 CONVERSIÓN DE CÓDIGO A ID: '{$this->id_proyecto_selected}' → {$idProyectoFinal}");
                    } else {
                        \Log::error("❌ PROYECTO NO ENCONTRADO CON CÓDIGO: '{$this->id_proyecto_selected}'");
                    }
                }
            }

            // Crear subvención
            $subvencion = Subvenciones::create([
                'codigo_subvencion' => $validated['codigo_subvencion'],
                'nombre_subvencion' => $validated['nombre_subvencion'],
                'entidad_financiadora' => $validated['entidad_financiadora'],
                'monto_subvencion' => (float) $validated['monto_subvencion'],
                'fecha_inicio_subvencion' => $validated['fecha_inicio_subvencion'],
                'fecha_fin_subvencion' => $validated['fecha_fin_subvencion'],
                'estado_subvencion' => $validated['estado_subvencion'],
                'observaciones' => $validated['observaciones'],
                'id_proyecto' => $idProyectoFinal, // ✅ SIEMPRE NUMÉRICO O NULL
            ]);

            \Log::info('✅ Subvención creada con ID: ' . $subvencion->id);

            // Cerrar modal y limpiar
            $this->cerrarModalCrear();
            
            // Mostrar mensaje de éxito
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Subvención creada exitosamente'
            ]);

        } catch (ValidationException $e) {
            \Log::error('❌ Error de validación:', $e->errors());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error de validación: Revisa los campos marcados'
            ]);
        } catch (\Exception $e) {
            \Log::error('❌ Error al guardar: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al guardar la subvención: ' . $e->getMessage()
            ]);
        }
    }

    // ===== MODAL EDITAR =====
    public function abrirModalEditar($id)
    {
        try {
            $this->selectedSubvencion = Subvenciones::findOrFail($id);
            $this->cargarDatosFormulario();
            $this->showEditModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar la subvención'
            ]);
        }
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->resetForm();
        $this->selectedSubvencion = null;
        $this->dispatch('modal-closed');
    }

    // ⭐ MÉTODO ACTUALIZAR - CORREGIDO Y FUNCIONAL
    public function actualizarSubvencion()
    {
        \Log::info('🚀 INICIANDO ACTUALIZACIÓN DE SUBVENCIÓN');
        
        try {
            if (!$this->selectedSubvencion) {
                throw new \Exception('No hay subvención seleccionada');
            }

            // Validar datos
            $validated = $this->validate();
            \Log::info('✅ Validación de actualización exitosa');

            // 🚨 VALIDACIÓN CRÍTICA: Asegurar que id_proyecto sea numérico
            $idProyectoFinal = null;
            if ($this->id_proyecto_selected) {
                if (is_numeric($this->id_proyecto_selected)) {
                    $idProyectoFinal = (int) $this->id_proyecto_selected;
                    \Log::info("✅ ID_PROYECTO NUMÉRICO CORRECTO EN ACTUALIZACIÓN: {$idProyectoFinal}");
                } else {
                    // Si por alguna razón llega un código, convertirlo
                    $proyecto = \App\Models\Proyecto::where('codigo', $this->id_proyecto_selected)->first();
                    if ($proyecto) {
                        $idProyectoFinal = $proyecto->id_proyecto;
                        \Log::warning("🚨 CONVERSIÓN DE CÓDIGO A ID EN ACTUALIZACIÓN: '{$this->id_proyecto_selected}' → {$idProyectoFinal}");
                    } else {
                        \Log::error("❌ PROYECTO NO ENCONTRADO CON CÓDIGO EN ACTUALIZACIÓN: '{$this->id_proyecto_selected}'");
                    }
                }
            }

            // Actualizar subvención
            $this->selectedSubvencion->update([
                'codigo_subvencion' => $validated['codigo_subvencion'],
                'nombre_subvencion' => $validated['nombre_subvencion'],
                'entidad_financiadora' => $validated['entidad_financiadora'],
                'monto_subvencion' => (float) $validated['monto_subvencion'],
                'fecha_inicio_subvencion' => $validated['fecha_inicio_subvencion'],
                'fecha_fin_subvencion' => $validated['fecha_fin_subvencion'],
                'estado_subvencion' => $validated['estado_subvencion'],
                'observaciones' => $validated['observaciones'],
                'id_proyecto' => $idProyectoFinal, // ✅ SIEMPRE NUMÉRICO O NULL
            ]);

            \Log::info('✅ Subvención actualizada con ID: ' . $this->selectedSubvencion->id);

            // Cerrar modal
            $this->cerrarModalEditar();
            
            // Mostrar mensaje de éxito
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Subvención actualizada exitosamente'
            ]);

        } catch (ValidationException $e) {
            \Log::error('❌ Error de validación en actualización:', $e->errors());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error de validación: Revisa los campos marcados'
            ]);
        } catch (\Exception $e) {
            \Log::error('❌ Error al actualizar: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al actualizar la subvención: ' . $e->getMessage()
            ]);
        }
    }

    // ===== MODAL VER =====
    public function verSubvencion($id)
    {
        try {
            $this->selectedSubvencion = Subvenciones::with('proyecto')->findOrFail($id);
            $this->showViewModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar los detalles'
            ]);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedSubvencion = null;
        $this->dispatch('modal-closed');
    }

    // ===== MODAL ELIMINAR =====
    public function confirmarEliminar($id)
    {
        try {
            $this->selectedSubvencion = Subvenciones::findOrFail($id);
            $this->showDeleteModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar la subvención'
            ]);
        }
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedSubvencion = null;
        $this->dispatch('modal-closed');
    }

    public function eliminarSubvencion()
    {
        try {
            if (!$this->selectedSubvencion) {
                throw new \Exception('No hay subvención seleccionada');
            }

            $this->selectedSubvencion->delete();

            $this->cerrarModalEliminar();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Subvención eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar: ' . $e->getMessage()
            ]);
        }
    }

    // ===== MÉTODOS AUXILIARES =====
    public function seleccionarProyecto()
    {
        if ($this->id_proyecto_selected) {
            try {
                $this->proyectoSeleccionado = Proyecto::find($this->id_proyecto_selected);
            } catch (\Exception $e) {
                $this->proyectoSeleccionado = null;
            }
        } else {
            $this->proyectoSeleccionado = null;
        }
    }

    private function resetForm()
    {
        // ⭐ LIMPIAR CAMPOS PERO MANTENER CÓDIGO VÁLIDO
        $this->nombre_subvencion = '';
        $this->entidad_financiadora = '';
        $this->monto_subvencion = '';
        $this->fecha_inicio_subvencion = '';
        $this->fecha_fin_subvencion = '';
        $this->estado_subvencion = 'Activo';
        $this->observaciones = '';
        $this->id_proyecto_selected = null;
        $this->proyectoSeleccionado = null;
        
        // ⭐ REGENERAR CÓDIGO DESPUÉS DE LIMPIAR
        $this->codigo_subvencion = Subvenciones::generarCodigo();
        
        $this->resetErrorBag();
        $this->resetValidation();
        
        \Log::info('✅ Formulario reseteado con nuevo código: ' . $this->codigo_subvencion);
    }

    private function cargarDatosFormulario()
    {
        if ($this->selectedSubvencion) {
            $this->codigo_subvencion = $this->selectedSubvencion->codigo_subvencion;
            $this->nombre_subvencion = $this->selectedSubvencion->nombre_subvencion;
            $this->entidad_financiadora = $this->selectedSubvencion->entidad_financiadora;
            $this->monto_subvencion = $this->selectedSubvencion->monto_subvencion;
            $this->fecha_inicio_subvencion = $this->selectedSubvencion->fecha_inicio_subvencion?->format('Y-m-d');
            $this->fecha_fin_subvencion = $this->selectedSubvencion->fecha_fin_subvencion?->format('Y-m-d');
            $this->estado_subvencion = $this->selectedSubvencion->estado_subvencion;
            $this->observaciones = $this->selectedSubvencion->observaciones;
            
            // 🚨 CORRECCIÓN CRÍTICA: Convertir id_proyecto a numérico si es código
            $idProyecto = $this->selectedSubvencion->id_proyecto;
            
            // Si id_proyecto es un código (empieza con letra), buscar el ID numérico
            if ($idProyecto && preg_match('/^[A-Z]/', $idProyecto)) {
                \Log::warning("🚨 ID_PROYECTO INCORRECTO DETECTADO: '{$idProyecto}' - Buscando ID numérico correcto");
                
                $proyecto = \App\Models\Proyecto::where('codigo', $idProyecto)->first();
                if ($proyecto) {
                    $this->id_proyecto_selected = $proyecto->id_proyecto;
                    \Log::info("✅ ID_PROYECTO CORREGIDO: '{$idProyecto}' → {$proyecto->id_proyecto}");
                } else {
                    $this->id_proyecto_selected = null;
                    \Log::error("❌ NO SE ENCONTRÓ PROYECTO CON CÓDIGO: '{$idProyecto}'");
                }
            } else {
                // Si ya es numérico, usarlo directamente
                $this->id_proyecto_selected = is_numeric($idProyecto) ? (int)$idProyecto : null;
            }
            
            $this->seleccionarProyecto();
        }
    }

    // ===== PROPIEDADES COMPUTADAS =====
    public function getSubvencionesProperty()
    {
        $query = Subvenciones::with('proyecto');

        if ($this->search) {
            $query->buscar($this->search);
        }

        if ($this->filtroEstado) {
            $query->porEstado($this->filtroEstado);
        }

        if ($this->filtroEntidad) {
            $query->porEntidadFinanciadora($this->filtroEntidad);
        }

        return $query->orderBy($this->sortField, $this->sortDirection)->paginate(10);
    }

    public function getEstadisticasProperty()
    {
        return Subvenciones::obtenerEstadisticas();
    }

    public function getEstadosSubvencionProperty()
    {
        return [
            'Activo' => 'Activo',
            'PENDIENTE' => 'Pendiente',
            'EN_EVALUACION' => 'En Evaluación',
            'APROBADA' => 'Aprobada',
            'RECHAZADA' => 'Rechazada',
            'CANCELADA' => 'Cancelada',
            'EN_EJECUCION' => 'En Ejecución',
            'FINALIZADA' => 'Finalizada',
        ];
    }

    public function getEntidadesFinanciadorasProperty()
    {
        return Subvenciones::obtenerEntidadesFinanciadoras()->toArray();
    }

    public function getProyectosDisponiblesProperty()
    {
        try {
            return Proyecto::orderBy('titulo')->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    // ===== RENDER =====
    public function render()
    {
        return view('livewire.proyectos-subvenciones', [
            'subvenciones' => $this->subvenciones,
            'estadisticas' => $this->estadisticas,
            'estadosSubvencion' => $this->estadosSubvencion,
            'entidadesFinanciadoras' => $this->entidadesFinanciadoras,
            'proyectosDisponibles' => $this->proyectosDisponibles,
        ]);
    }
}