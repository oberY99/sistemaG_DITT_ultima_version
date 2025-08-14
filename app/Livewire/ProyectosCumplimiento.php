<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads; // AGREGAR ESTA LÍNEA
use App\Models\ProyectoCumplimiento;
use App\Models\Proyecto;
use App\Models\Informes;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // AGREGAR ESTA LÍNEA
use Illuminate\Support\Str; // AGREGAR ESTA LÍNEA

class ProyectosCumplimiento extends Component
{
    use WithPagination, WithFileUploads; // MODIFICAR ESTA LÍNEA

    // Propiedades de filtros y búsqueda
    public $search = '';
    public $filtroAno = '';
    public $filtroEstado = '';
    
    // Propiedades de ordenamiento
    public $sortField = 'id_proyecto_subvencionado';
    public $sortDirection = 'asc';

    // Propiedades del formulario
    public $id_proyecto_subvencionado = '';
    public $titulo = '';
    public $porcentaje_avance = 0;
    public $estado = '';
    public $fecha_vencimiento = '';
    public $fecha_inicio = '';
    public $fecha_completado = '';
    public $mes_cumplimiento = '';

    // Propiedades para modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $showInformeModal = false;
    public $selectedCumplimiento = null;
    public $cumplimientoEditandoId = null;

    // NUEVA PROPIEDAD PARA CONTROLAR FILAS EXPANDIDAS
    public $filasExpandidas = [];

    // NUEVAS PROPIEDADES PARA EL FORMULARIO DE INFORMES
    public $informe_id_cumplimiento = '';
    public $informe_mes = '';
    public $informe_responsable = '';
    public $informe_gasto = '';
    public $informe_estado = '';
    public $informe_comentarios = '';
    public $informe_fecha = '';
    
    // NUEVAS PROPIEDADES PARA MANEJAR EDICIÓN DE INFORMES
    public $informeEditandoId = null;
    public $modoEdicionInforme = false;

    // NUEVAS PROPIEDADES PARA ARCHIVOS - AGREGAR ESTAS LÍNEAS
    public $informe_tecnicos = null;
    public $informe_financieros = null;

    // Propiedades para estadísticas
    public $estadisticas = [];

    protected $rules = [
        'id_proyecto_subvencionado' => 'required|exists:proyecto,id_proyecto',
        'titulo' => 'required|string|max:255',
        'porcentaje_avance' => 'required|numeric|min:0|max:100',
        'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
        'fecha_vencimiento' => 'required|date',
        'fecha_inicio' => 'nullable|date',
        'fecha_completado' => 'nullable|date',
    ];

    protected $messages = [
        'id_proyecto_subvencionado.required' => 'Debe seleccionar un proyecto.',
        'id_proyecto_subvencionado.exists' => 'El proyecto seleccionado no existe.',
        'titulo.required' => 'El título del cumplimiento es obligatorio.',
        'titulo.string' => 'El título debe ser un texto.',
        'titulo.max' => 'El título no puede exceder los 255 caracteres.',
        'porcentaje_avance.required' => 'El porcentaje de cumplimiento es obligatorio.',
        'porcentaje_avance.numeric' => 'El porcentaje debe ser un número.',
        'porcentaje_avance.min' => 'El porcentaje no puede ser menor a 0.',
        'porcentaje_avance.max' => 'El porcentaje no puede ser mayor a 100.',
        'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
        'fecha_vencimiento.date' => 'La fecha de vencimiento debe ser una fecha válida.',
        'fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida.',
        'fecha_completado.date' => 'La fecha de completado debe ser una fecha válida.',
        'estado.required' => 'Debe seleccionar un estado.',
        'estado.in' => 'El estado seleccionado no es válido.',
    ];

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        $this->filtroAno = date('Y');
        $this->calcularEstadisticas();
    }

    public function render()
    {
        $cumplimientos = $this->obtenerCumplimientos();
        $proyectosDisponibles = $this->obtenerProyectosDisponibles();

        return view('livewire.proyectos-cumplimiento', [
            'cumplimientos' => $cumplimientos,
            'proyectosDisponibles' => $proyectosDisponibles
        ]);
    }

    private function obtenerCumplimientos()
    {
        $query = ProyectoCumplimiento::with('proyecto');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('estado', 'like', '%' . $this->search . '%')
                  ->orWhere('id_proyecto_subvencionado', 'like', '%' . $this->search . '%')
                  ->orWhere('titulo', 'like', '%' . $this->search . '%')
                  ->orWhereHas('proyecto', function ($q) {
                      $q->where('titulo', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->filtroEstado) {
            $query->where('estado', $this->filtroEstado);
        }

        if ($this->filtroAno) {
            $query->whereYear('fecha_vencimiento', $this->filtroAno);
        }

        return $query->orderBy($this->sortField, $this->sortDirection)->paginate(10);
    }

    private function obtenerProyectosDisponibles()
    {
        $anoActual = date('Y');
        
        return Proyecto::where('id_fase', 1)
                     ->where('activo', '1')
                     ->whereYear('created_at', $anoActual)
                     ->whereNotExists(function ($query) use ($anoActual) {
                         $query->select(\DB::raw(1))
                               ->from('cumplimiento')
                               ->whereColumn('cumplimiento.id_proyecto_subvencionado', 'proyecto.id_proyecto')
                               ->whereYear('cumplimiento.created_at', $anoActual);
                     })
                     ->orderBy('titulo')
                     ->get()
                     ->map(function ($proyecto) {
                         return (object)[
                             'id_proyecto' => $proyecto->id_proyecto,
                             'titulo' => $proyecto->titulo ?? 'Sin título',
                         ];
                     });
    }

    // MÉTODO PARA ALTERNAR EXPANSIÓN DE FILAS
    public function toggleFila($cumplimientoId)
    {
        if (in_array($cumplimientoId, $this->filasExpandidas)) {
            $this->filasExpandidas = array_diff($this->filasExpandidas, [$cumplimientoId]);
        } else {
            $this->filasExpandidas[] = $cumplimientoId;
        }
    }

    // MÉTODO PARA OBTENER INFORMES POR CUMPLIMIENTO
    public function obtenerInformesPorCumplimiento($cumplimientoId)
    {
        $informes = Informes::where('id_cumplimiento', $cumplimientoId)->get();
        
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $informesPorMes = [];
        
        foreach ($meses as $numeroMes => $nombreMes) {
            // Buscar informe por nombre del mes
            $informe = $informes->where('mes', $nombreMes)->first();
            
            // Si no encuentra por nombre normal, buscar por nombre en mayúsculas
            if (!$informe) {
                $informe = $informes->where('mes', strtoupper($nombreMes))->first();
            }
            
            $informesPorMes[] = (object)[
                'numero_mes' => $numeroMes,
                'nombre_mes' => $nombreMes,
                'tiene_informe' => $informe ? true : false,
                'informe' => $informe,
                'gasto' => $informe ? $informe->gasto : 0,
                'estado' => $informe ? $informe->estado : 'Sin informe',
                'fecha_informe' => $informe ? $informe->fecha_informe : null,
            ];
        }

        return collect($informesPorMes);
    }

    // MÉTODO PARA CALCULAR TOTAL DE GASTOS POR CUMPLIMIENTO
    public function calcularTotalGastos($cumplimientoId)
    {
        return Informes::where('id_cumplimiento', $cumplimientoId)->sum('gasto');
    }

    // MÉTODO PARA CONTAR INFORMES COMPLETADOS
    public function contarInformesCompletados($cumplimientoId)
    {
        return Informes::where('id_cumplimiento', $cumplimientoId)->count();
    }

    private function calcularEstadisticas()
    {
        $baseQuery = ProyectoCumplimiento::query();
        
        if ($this->filtroAno) {
            $baseQuery->whereYear('fecha_vencimiento', $this->filtroAno);
        }

        $this->estadisticas = [
            'total' => $baseQuery->count(),
            'completados' => (clone $baseQuery)->where('estado', 'Completado')->count(),
            'en_progreso' => (clone $baseQuery)->where('estado', 'En Progreso')->count(),
            'retrasados' => (clone $baseQuery)->where('estado', 'Retrasado')->count(),
            'en_riesgo' => (clone $baseQuery)->where('estado', 'En Riesgo')->count(),
            'pendientes' => (clone $baseQuery)->where('estado', 'Pendiente')->count(),
        ];
    }

    // === MÉTODOS PARA MODAL DE CUMPLIMIENTOS ===
    public function abrirModalCrear()
    {
        $this->resetearFormulario();
        $this->showCreateModal = true;
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetearFormulario();
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->resetearFormulario();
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

    // === MÉTODOS PARA MODAL DE INFORMES ===
    
    // MÉTODO MODIFICADO PARA ABRIR MODAL DE INFORME (CREAR O EDITAR) - CON ARCHIVOS
    public function abrirModalInforme($cumplimientoId, $mes = null)
    {
        $this->resetearFormularioInforme();
        $this->informe_id_cumplimiento = $cumplimientoId;
        
        if ($mes) {
            $this->informe_mes = $mes;
            
            // Verificar si ya existe un informe para este mes
            $informeExistente = Informes::where('id_cumplimiento', $cumplimientoId)
                                      ->where('mes', $mes)
                                      ->first();
            
            if ($informeExistente) {
                // MODO EDICIÓN - Cargar datos del informe existente
                $this->modoEdicionInforme = true;
                $this->informeEditandoId = $informeExistente->id;
                $this->informe_mes = $informeExistente->mes;
                $this->informe_responsable = $informeExistente->responsable;
                $this->informe_gasto = $informeExistente->gasto;
                $this->informe_estado = $informeExistente->estado;
                $this->informe_comentarios = $informeExistente->comentarios;
                $this->informe_fecha = $informeExistente->fecha_informe ? 
                    Carbon::parse($informeExistente->fecha_informe)->format('Y-m-d') : '';
                    
                // RESETEAR ARCHIVOS (no cargar archivos existentes, solo mostrar info)
                $this->informe_tecnicos = null;
                $this->informe_financieros = null;
            } else {
                // MODO CREACIÓN - Formulario vacío
                $this->modoEdicionInforme = false;
                $this->informeEditandoId = null;
            }
        } else {
            // MODO CREACIÓN - Sin mes preseleccionado
            $this->modoEdicionInforme = false;
            $this->informeEditandoId = null;
        }
        
        $this->showInformeModal = true;
    }

    // NUEVO MÉTODO ESPECÍFICO PARA CREAR INFORME (BOTÓN +)
    public function abrirModalCrearInforme($cumplimientoId)
    {
        $this->resetearFormularioInforme();
        $this->informe_id_cumplimiento = $cumplimientoId;
        $this->modoEdicionInforme = false;
        $this->informeEditandoId = null;
        $this->showInformeModal = true;
    }

    public function cerrarModalInforme()
    {
        $this->showInformeModal = false;
        $this->resetearFormularioInforme();
        $this->modoEdicionInforme = false;
        $this->informeEditandoId = null;
    }

    // MÉTODO MODIFICADO PARA RESETEAR FORMULARIO - CON ARCHIVOS
    private function resetearFormularioInforme()
    {
        $this->informe_id_cumplimiento = '';
        $this->informe_mes = '';
        $this->informe_responsable = '';
        $this->informe_gasto = '';
        $this->informe_estado = '';
        $this->informe_comentarios = '';
        $this->informe_fecha = '';
        $this->informe_tecnicos = null;
        $this->informe_financieros = null;
        $this->resetErrorBag(['informe_mes', 'informe_estado', 'informe_gasto', 'informe_tecnicos', 'informe_financieros']);
    }

    // MÉTODO MODIFICADO PARA GUARDAR O ACTUALIZAR INFORME - CON ARCHIVOS
    public function guardarInforme()
    {
        $this->validate([
            'informe_id_cumplimiento' => 'required|exists:cumplimiento,id',
            'informe_mes' => 'required|string',
            'informe_responsable' => 'nullable|string|max:255',
            'informe_gasto' => 'nullable|numeric|min:0',
            'informe_estado' => 'required|in:Borrador,En Progreso,Listo,Enviado',
            'informe_comentarios' => 'nullable|string',
            'informe_fecha' => 'nullable|date',
            'informe_tecnicos' => 'nullable|file|max:10240|mimes:pdf',
            'informe_financieros' => 'nullable|file|max:10240|mimes:pdf',
        ], [
            'informe_id_cumplimiento.required' => 'El cumplimiento es obligatorio.',
            'informe_mes.required' => 'El mes es obligatorio.',
            'informe_estado.required' => 'El estado es obligatorio.',
            'informe_gasto.numeric' => 'El gasto debe ser un número.',
            'informe_gasto.min' => 'El gasto no puede ser negativo.',
            'informe_tecnicos.mimes' => 'El documento técnico debe ser un archivo PDF.',
            'informe_tecnicos.max' => 'El documento técnico no puede exceder 10MB.',
            'informe_financieros.mimes' => 'El anexo financiero debe ser un archivo PDF.',
            'informe_financieros.max' => 'El anexo financiero no puede exceder 10MB.',
        ]);

        try {
            $data = [
                'id_cumplimiento' => $this->informe_id_cumplimiento,
                'id_proyecto' => ProyectoCumplimiento::find($this->informe_id_cumplimiento)->id_proyecto_subvencionado,
                'mes' => $this->informe_mes,
                'responsable' => $this->informe_responsable,
                'gasto' => $this->informe_gasto ?: 0,
                'estado' => $this->informe_estado,
                'comentarios' => $this->informe_comentarios,
                'fecha_informe' => $this->informe_fecha ?: now()->format('Y-m-d'),
            ];

            if ($this->modoEdicionInforme && $this->informeEditandoId) {
                // ACTUALIZAR INFORME EXISTENTE
                $informe = Informes::find($this->informeEditandoId);
                if ($informe) {
                    // Manejar archivos en edición
                    if ($this->informe_tecnicos) {
                        // Eliminar archivo anterior si existe
                        if ($informe->informes_tecnicos && Storage::disk('public')->exists($informe->informes_tecnicos)) {
                            Storage::disk('public')->delete($informe->informes_tecnicos);
                        }
                        $data['informes_tecnicos'] = $this->guardarArchivo($this->informe_tecnicos, 'tecnico', $informe->id);
                    }

                    if ($this->informe_financieros) {
                        // Eliminar archivo anterior si existe
                        if ($informe->informes_financieros && Storage::disk('public')->exists($informe->informes_financieros)) {
                            Storage::disk('public')->delete($informe->informes_financieros);
                        }
                        $data['informes_financieros'] = $this->guardarArchivo($this->informe_financieros, 'financiero', $informe->id);
                    }

                    $informe->update($data);
                    $mensaje = 'Informe actualizado exitosamente.';
                } else {
                    session()->flash('error', 'Informe no encontrado.');
                    return;
                }
            } else {
                // CREAR NUEVO INFORME
                // Verificar si ya existe un informe para este cumplimiento y mes
                $informeExistente = Informes::where('id_cumplimiento', $this->informe_id_cumplimiento)
                                          ->where('mes', $this->informe_mes)
                                          ->first();

                if ($informeExistente) {
                    session()->flash('error', 'Ya existe un informe para este mes en este cumplimiento.');
                    return;
                }

                $informe = Informes::create($data);
                
                // Guardar archivos para nuevo informe
                if ($informe && $this->informe_tecnicos) {
                    $rutaTecnico = $this->guardarArchivo($this->informe_tecnicos, 'tecnico', $informe->id);
                    $informe->update(['informes_tecnicos' => $rutaTecnico]);
                }

                if ($informe && $this->informe_financieros) {
                    $rutaFinanciero = $this->guardarArchivo($this->informe_financieros, 'financiero', $informe->id);
                    $informe->update(['informes_financieros' => $rutaFinanciero]);
                }

                $mensaje = 'Informe registrado exitosamente.';
            }

            if ($informe) {
                $this->cerrarModalInforme();
                session()->flash('message', $mensaje);
                $this->calcularEstadisticas(); // Actualizar estadísticas
            } else {
                session()->flash('error', 'No se pudo procesar el informe.');
            }
        } catch (\Exception $e) {
            Log::error('Error al procesar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al procesar el informe: ' . $e->getMessage());
        }
    }

    // NUEVO MÉTODO PARA GUARDAR ARCHIVOS
    private function guardarArchivo($archivo, $tipo, $informeId)
    {
        try {
            $fecha = now()->format('Y-m-d');
            $extension = $archivo->getClientOriginalExtension();
            $nombreArchivo = $tipo . '_informe_' . $informeId . '_' . time() . '.' . $extension;
            $carpeta = 'documentos/informes/' . $fecha . '/' . $tipo;
            
            // Crear directorio si no existe
            Storage::disk('public')->makeDirectory($carpeta);
            
            // Guardar archivo
            $rutaCompleta = $carpeta . '/' . $nombreArchivo;
            Storage::disk('public')->putFileAs($carpeta, $archivo, $nombreArchivo);
            
            return $rutaCompleta;
        } catch (\Exception $e) {
            Log::error('Error al guardar archivo: ' . $e->getMessage());
            throw $e;
        }
    }

    // NUEVO MÉTODO PARA OBTENER INFO DE ARCHIVOS EXISTENTES (para mostrar en el modal)
    public function obtenerInfoArchivos($informeId)
    {
        $informe = Informes::find($informeId);
        if (!$informe) return null;
        
        return (object)[
            'tiene_tecnico' => !empty($informe->informes_tecnicos),
            'tiene_financiero' => !empty($informe->informes_financieros),
            'ruta_tecnico' => $informe->informes_tecnicos,
            'ruta_financiero' => $informe->informes_financieros,
        ];
    }

    // NUEVO MÉTODO PARA ELIMINAR INFORME - CON ARCHIVOS
    public function eliminarInforme($informeId)
    {
        try {
            $informe = Informes::find($informeId);
            if ($informe) {
                // Eliminar archivos si existen
                if ($informe->informes_tecnicos && Storage::disk('public')->exists($informe->informes_tecnicos)) {
                    Storage::disk('public')->delete($informe->informes_tecnicos);
                }
                if ($informe->informes_financieros && Storage::disk('public')->exists($informe->informes_financieros)) {
                    Storage::disk('public')->delete($informe->informes_financieros);
                }
                
                $informe->delete();
                session()->flash('message', 'Informe eliminado exitosamente.');
                $this->calcularEstadisticas(); // Actualizar estadísticas
            } else {
                session()->flash('error', 'Informe no encontrado.');
            }
        } catch (\Exception $e) {
            Log::error('Error al eliminar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al eliminar el informe.');
        }
    }

    // === MÉTODOS PARA CUMPLIMIENTOS ===
    public function guardarCumplimiento()
    {
        $this->validarProyectoUnicoPorAno();
        $this->validate();

        if (empty($this->mes_cumplimiento)) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }

        $fechaCompletado = null;
        if ($this->estado === 'Completado' && $this->fecha_completado) {
            $fechaCompletado = $this->fecha_completado;
        } elseif ($this->estado === 'Completado' && !$this->fecha_completado) {
            $fechaCompletado = now()->format('Y-m-d');
        }

        $data = [
            'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
            'titulo' => $this->titulo,
            'porcentaje_avance' => $this->porcentaje_avance,
            'estado' => $this->estado,
            'fecha_vencimiento' => $this->fecha_vencimiento,
            'fecha_inicio' => $this->fecha_inicio ?: null,
            'fecha_completado' => $fechaCompletado,
        ];

        try {
            $cumplimiento = ProyectoCumplimiento::create($data);

            if ($cumplimiento) {
                $this->cerrarModalCrear();
                $this->calcularEstadisticas();
                session()->flash('message', 'Cumplimiento creado exitosamente.');
            } else {
                session()->flash('error', 'No se pudo crear el cumplimiento. Verifique los datos.');
            }
        } catch (\Exception $e) {
            Log::error('Error al crear cumplimiento: ' . $e->getMessage());
            session()->flash('error', 'Error al crear el cumplimiento: ' . $e->getMessage());
        }
    }

// REEMPLAZA EL MÉTODO validarProyectoUnicoPorAno() EN TU CONTROLLER CON ESTA VERSIÓN CORREGIDA:

    private function validarProyectoUnicoPorAno()
    {
        if (empty($this->id_proyecto_subvencionado)) {
            return;
        }

        $anoActual = date('Y');
        
        // SOLO VALIDAR EN MODO CREACIÓN, NO EN EDICIÓN
        if ($this->showCreateModal && !$this->cumplimientoEditandoId) {
            // Verificar si el proyecto subvencionado pertenece al año actual
            $proyecto = Proyecto::where('id_proyecto', $this->id_proyecto_subvencionado)
                            ->where('id_fase', 1)
                            ->where('activo', '1')
                            ->whereYear('created_at', $anoActual)
                            ->first();

            if (!$proyecto) {
                $this->addError('id_proyecto_subvencionado', 'El proyecto seleccionado no es válido para el año actual o no cumple los requisitos.');
                return;
            }

            // Verificar si ya existe un cumplimiento para este proyecto en el año actual
            $cumplimientoExistente = ProyectoCumplimiento::where('id_proyecto_subvencionado', $this->id_proyecto_subvencionado)
                                                        ->whereYear('created_at', $anoActual)
                                                        ->exists();

            if ($cumplimientoExistente) {
                $this->addError('id_proyecto_subvencionado', 'Ya existe un cumplimiento para este proyecto en el año actual (' . $anoActual . ').');
            }
        }
        
        // EN MODO EDICIÓN NO HACER VALIDACIONES RESTRICTIVAS
        // El proyecto ya está seleccionado y no se puede cambiar
    }
        
    public function editarCumplimiento($id)
    {
        $cumplimiento = ProyectoCumplimiento::find($id);
        
        if (!$cumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->cumplimientoEditandoId = $id;
        $this->id_proyecto_subvencionado = $cumplimiento->id_proyecto_subvencionado;
        $this->titulo = $cumplimiento->titulo ?? '';
        $this->porcentaje_avance = $cumplimiento->porcentaje_avance ?? 0;
        $this->estado = $cumplimiento->estado ?? '';
        
        $this->fecha_vencimiento = $cumplimiento->fecha_vencimiento ? 
            Carbon::parse($cumplimiento->fecha_vencimiento)->format('Y-m-d') : '';
        $this->fecha_inicio = $cumplimiento->fecha_inicio ? 
            Carbon::parse($cumplimiento->fecha_inicio)->format('Y-m-d') : '';
        $this->fecha_completado = $cumplimiento->fecha_completado ? 
            Carbon::parse($cumplimiento->fecha_completado)->format('Y-m-d') : '';

        $this->showEditModal = true;
        $this->showViewModal = false;
    }

    public function actualizarCumplimiento()
    {
        $this->validarProyectoUnicoPorAno();
        $this->validate();

        try {
            $cumplimiento = ProyectoCumplimiento::find($this->cumplimientoEditandoId);
            
            if (!$cumplimiento) {
                session()->flash('error', 'Cumplimiento no encontrado.');
                return;
            }
            
            $dataToUpdate = [
                'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                'titulo' => $this->titulo,
                'porcentaje_avance' => $this->porcentaje_avance,
                'estado' => $this->estado,
                'fecha_vencimiento' => $this->fecha_vencimiento ?: null,
                'fecha_inicio' => $this->fecha_inicio ?: null,
                'fecha_completado' => $this->fecha_completado ?: null,
            ];
            
            if ($this->estado === 'Completado' && empty($this->fecha_completado)) {
                $dataToUpdate['fecha_completado'] = now()->format('Y-m-d');
            }
            
            $result = $cumplimiento->update($dataToUpdate);
            
            if ($result) {
                $this->cerrarModalEditar();
                $this->calcularEstadisticas();
                session()->flash('message', 'Cumplimiento actualizado exitosamente.');
            } else {
                session()->flash('error', 'No se pudo actualizar el cumplimiento.');
            }
            
        } catch (\Exception $e) {
            Log::error('Error al actualizar cumplimiento: ' . $e->getMessage());
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    public function verCumplimiento($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::with('proyecto')->find($id);
        
        if (!$this->selectedCumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->showViewModal = true;
    }

    public function confirmarEliminar($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::find($id);
        
        if (!$this->selectedCumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->showDeleteModal = true;
    }

    public function eliminarCumplimiento()
    {
        try {
            if ($this->selectedCumplimiento) {
                $this->selectedCumplimiento->delete();
                $this->cerrarModalEliminar();
                $this->calcularEstadisticas();
                session()->flash('message', 'Cumplimiento eliminado exitosamente.');
            }
        } catch (\Exception $e) {
            Log::error('Error al eliminar cumplimiento: ' . $e->getMessage());
            session()->flash('error', 'Error al eliminar el cumplimiento: ' . $e->getMessage());
        }
    }

    // === MÉTODOS AUXILIARES ===
    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->filtroAno = '';
        $this->filtroEstado = '';
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function limpiarFiltros()
    {
        $this->search = '';
        $this->filtroAno = '';
        $this->filtroEstado = '';
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    private function resetearFormulario()
    {
        $this->id_proyecto_subvencionado = '';
        $this->titulo = '';
        $this->porcentaje_avance = 0;
        $this->estado = '';
        $this->fecha_vencimiento = '';
        $this->fecha_inicio = '';
        $this->fecha_completado = '';
        $this->mes_cumplimiento = '';
        $this->cumplimientoEditandoId = null;
        $this->resetErrorBag();
    }

    public function updatedEstado()
    {
        if ($this->estado === 'Completado' && empty($this->fecha_completado)) {
            $this->fecha_completado = now()->format('Y-m-d');
        } elseif ($this->estado !== 'Completado') {
            $this->fecha_completado = '';
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFiltroAno()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedFiltroEstado()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedPorcentajeAvance()
    {
        if ($this->porcentaje_avance == 100) {
            $this->estado = 'Completado';
        } elseif ($this->porcentaje_avance >= 75) {
            $this->estado = 'En Progreso';
        } elseif ($this->porcentaje_avance >= 50) {
            $this->estado = 'En Progreso';
        } elseif ($this->porcentaje_avance >= 25) {
            $this->estado = 'En Riesgo';
        } elseif ($this->porcentaje_avance > 0) {
            $this->estado = 'Pendiente';
        }
    }

    public function updatedFechaVencimiento()
    {
        if ($this->fecha_vencimiento) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }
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
}