<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\ProyectoCumplimiento;
use App\Models\Proyecto;
use App\Models\Informes;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyectosCumplimiento extends Component
{
    use WithPagination, WithFileUploads;

    // Propiedades de filtros y búsqueda
    public $search = '';
    public $filtroAno = '';
    public $filtroEstado = '';
    public $filtroProyecto = '';
    public $filtroDesde = '';
    public $filtroHasta = '';
    public $soloActivos = false;
    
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

    // Propiedades para filas expandidas
    public $filasExpandidas = [];

    // Propiedades para formulario de informes
    public $informe_id_cumplimiento = '';
    public $informe_mes = '';
    public $informe_responsable = '';
    public $informe_gasto = '';
    public $informe_estado = '';
    public $informe_comentarios = '';
    public $informe_fecha = '';
    public $informeEditandoId = null;
    public $modoEdicionInforme = false;

    // Propiedades para archivos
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
        'porcentaje_avance.required' => 'El porcentaje de cumplimiento es obligatorio.',
        'porcentaje_avance.numeric' => 'El porcentaje debe ser un número.',
        'porcentaje_avance.min' => 'El porcentaje no puede ser menor a 0.',
        'porcentaje_avance.max' => 'El porcentaje no puede ser mayor a 100.',
        'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
        'estado.required' => 'Debe seleccionar un estado.',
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
        $proyectosParaFiltro = $this->obtenerProyectosParaFiltro();

        return view('livewire.proyectos-cumplimiento', [
            'cumplimientos' => $cumplimientos,
            'proyectosDisponibles' => $proyectosDisponibles,
            'proyectosParaFiltro' => $proyectosParaFiltro
        ]);
    }

    // MÉTODO ACTUALIZADO CON TODOS LOS FILTROS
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

        if ($this->filtroProyecto) {
            $query->where('id_proyecto_subvencionado', $this->filtroProyecto);
        }

        if ($this->filtroAno) {
            $query->whereYear('fecha_vencimiento', $this->filtroAno);
        }

        if ($this->filtroDesde) {
            $query->where('fecha_vencimiento', '>=', $this->filtroDesde);
        }

        if ($this->filtroHasta) {
            $query->where('fecha_vencimiento', '<=', $this->filtroHasta);
        }

        if ($this->soloActivos) {
            $query->whereHas('proyecto', function ($q) {
                $q->where('activo', '1');
            });
        }

        return $query->orderBy($this->sortField, $this->sortDirection)->paginate(10);
    }

    // MÉTODO CORREGIDO: Solo proyectos con subvenciones activas y fase 1
    private function obtenerProyectosDisponibles()
    {
        $anoActual = date('Y');
        
        return DB::table('proyectos_subvencionados as ps')
            ->join('proyecto as p', 'ps.id_proyecto', '=', 'p.id_proyecto')
            ->leftJoin('cumplimiento as c', function($join) use ($anoActual) {
                $join->on('c.id_proyecto_subvencionado', '=', 'p.id_proyecto')
                     ->whereYear('c.created_at', $anoActual);
            })
            ->where('ps.estado_subvencion', 'Activo')
            ->where('p.activo', '1')
            ->where('p.id_fase', '1')
            ->whereYear('ps.created_at', $anoActual)
            ->whereNull('c.id')
            ->select(
                'p.id_proyecto',
                'p.titulo as proyecto_titulo',
                'ps.nombre_subvencion',
                'ps.monto_subvencion',
                'ps.entidad_financiadora',
                'p.codigo'
            )
            ->orderBy('p.titulo')
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id_proyecto' => $item->id_proyecto,
                    'titulo' => $item->proyecto_titulo . ' - ' . $item->nombre_subvencion,
                    'proyecto_titulo' => $item->proyecto_titulo,
                    'nombre_subvencion' => $item->nombre_subvencion,
                    'monto_subvencion' => $item->monto_subvencion,
                    'entidad_financiadora' => $item->entidad_financiadora,
                    'codigo' => $item->codigo ?? null
                ];
            });
    }

    // MÉTODO NUEVO: Para obtener proyectos para el filtro
    private function obtenerProyectosParaFiltro()
    {
        return DB::table('proyectos_subvencionados as ps')
            ->join('proyecto as p', 'ps.id_proyecto', '=', 'p.id_proyecto')
            ->where('ps.estado_subvencion', 'Activo')
            ->where('p.activo', '1')
            ->where('p.id_fase', '1')
            ->select(
                'p.id_proyecto',
                'p.titulo as proyecto_titulo',
                'ps.nombre_subvencion'
            )
            ->orderBy('p.titulo')
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id_proyecto' => $item->id_proyecto,
                    'titulo' => $item->proyecto_titulo . ' - ' . $item->nombre_subvencion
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

    // MÉTODO MEJORADO PARA OBTENER INFORMES POR CUMPLIMIENTO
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
            // Buscar informe por diferentes variaciones del nombre del mes
            $informe = $informes->first(function($inf) use ($nombreMes) {
                $mesInforme = strtolower(trim($inf->mes));
                $mesComparar = strtolower($nombreMes);
                return $mesInforme === $mesComparar || 
                       $mesInforme === strtoupper($nombreMes) ||
                       $mesInforme === ucfirst($mesComparar);
            });
            
            $informesPorMes[] = (object)[
                'numero_mes' => $numeroMes,
                'nombre_mes' => $nombreMes,
                'tiene_informe' => $informe ? true : false,
                'informe' => $informe,
                'gasto' => $informe ? ($informe->gasto ?? 0) : 0,
                'estado' => $informe ? ($informe->estado ?? 'Sin estado') : 'Sin informe',
                'fecha_informe' => $informe ? $informe->fecha_informe : null,
                'responsable' => $informe ? ($informe->responsable ?? '') : '',
                'comentarios' => $informe ? ($informe->comentarios ?? '') : '',
            ];
        }

        return collect($informesPorMes);
    }

    public function calcularTotalGastos($cumplimientoId)
    {
        return Informes::where('id_cumplimiento', $cumplimientoId)->sum('gasto');
    }

    public function contarInformesCompletados($cumplimientoId)
    {
        return Informes::where('id_cumplimiento', $cumplimientoId)->count();
    }

    // MÉTODO PARA OBTENER ESTADÍSTICAS POR CUMPLIMIENTO
    public function obtenerEstadisticasPorMes($cumplimientoId)
    {
        $informes = Informes::where('id_cumplimiento', $cumplimientoId)->get();
        
        return [
            'total_meses' => 12,
            'informes_creados' => $informes->count(),
            'informes_enviados' => $informes->where('estado', 'Enviado')->count(),
            'informes_listos' => $informes->where('estado', 'Listo')->count(),
            'informes_progreso' => $informes->where('estado', 'En Progreso')->count(),
            'informes_borrador' => $informes->where('estado', 'Borrador')->count(),
            'total_gastos' => $informes->sum('gasto'),
            'promedio_gastos' => $informes->count() > 0 ? $informes->avg('gasto') : 0,
            'porcentaje_completado' => round(($informes->count() / 12) * 100, 2),
        ];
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

    // MÉTODO CORREGIDO PARA VALIDAR PROYECTOS SUBVENCIONADOS CON FASE 1
    private function validarProyectoUnicoPorAno()
    {
        if (empty($this->id_proyecto_subvencionado)) {
            return;
        }

        $anoActual = date('Y');
        
        // SOLO VALIDAR EN MODO CREACIÓN, NO EN EDICIÓN
        if ($this->showCreateModal && !$this->cumplimientoEditandoId) {
            // Verificar que el proyecto tiene una subvención activa en el año actual Y tiene id_fase = 1
            $tieneSubvencionActual = DB::table('proyectos_subvencionados as ps')
                ->join('proyecto as p', 'ps.id_proyecto', '=', 'p.id_proyecto')
                ->where('ps.id_proyecto', $this->id_proyecto_subvencionado)
                ->where('ps.estado_subvencion', 'Activo')
                ->where('p.id_fase', '1')
                ->whereYear('ps.created_at', $anoActual)
                ->exists();

            if (!$tieneSubvencionActual) {
                $this->addError('id_proyecto_subvencionado', 'El proyecto seleccionado no tiene una subvención activa para el año actual (' . $anoActual . ') o no está en fase 1.');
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
    }
        
    public function editarCumplimiento($id)
    {
        $cumplimiento = ProyectoCumplimiento::with('proyecto')->find($id);
        
        if (!$cumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->cumplimientoEditandoId = $id;
        $this->selectedCumplimiento = $cumplimiento;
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
        // En modo edición NO validamos proyectos, ya que no se puede cambiar
        $this->validate();

        try {
            $cumplimiento = ProyectoCumplimiento::find($this->cumplimientoEditandoId);
            
            if (!$cumplimiento) {
                session()->flash('error', 'Cumplimiento no encontrado.');
                return;
            }
            
            $dataToUpdate = [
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

    // === MÉTODOS PARA MODAL DE INFORMES MEJORADOS ===
    
    public function abrirModalInforme($cumplimientoId, $mes = null)
    {
        $this->resetearFormularioInforme();
        $this->informe_id_cumplimiento = $cumplimientoId;
        
        // Obtener la referencia del cumplimiento
        $cumplimiento = ProyectoCumplimiento::with('proyecto')->find($cumplimientoId);
        if ($cumplimiento) {
            $this->selectedCumplimiento = $cumplimiento;
        }
        
        if ($mes) {
            $this->informe_mes = $mes;
            
            // Buscar informe existente para este cumplimiento y mes
            $informeExistente = Informes::where('id_cumplimiento', $cumplimientoId)
                                      ->where(function($query) use ($mes) {
                                          $query->where('mes', $mes)
                                                ->orWhere('mes', strtoupper($mes))
                                                ->orWhere('mes', ucfirst(strtolower($mes)));
                                      })
                                      ->first();
            
            if ($informeExistente) {
                // MODO EDICIÓN - Cargar todos los datos del informe existente
                $this->modoEdicionInforme = true;
                $this->informeEditandoId = $informeExistente->id;
                $this->informe_mes = $informeExistente->mes;
                $this->informe_responsable = $informeExistente->responsable ?? '';
                $this->informe_gasto = $informeExistente->gasto ?? 0;
                $this->informe_estado = $informeExistente->estado ?? 'Borrador';
                $this->informe_comentarios = $informeExistente->comentarios ?? '';
                
                // Formatear fecha correctamente
                if ($informeExistente->fecha_informe) {
                    try {
                        $this->informe_fecha = Carbon::parse($informeExistente->fecha_informe)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $this->informe_fecha = now()->format('Y-m-d');
                    }
                } else {
                    $this->informe_fecha = now()->format('Y-m-d');
                }
                
                // Limpiar archivos temporales (no cargar archivos existentes en el formulario)
                $this->informe_tecnicos = null;
                $this->informe_financieros = null;
                
            } else {
                // MODO CREACIÓN - Configurar valores por defecto
                $this->modoEdicionInforme = false;
                $this->informeEditandoId = null;
                $this->informe_mes = $mes;
                $this->informe_responsable = '';
                $this->informe_gasto = 0;
                $this->informe_estado = 'Borrador';
                $this->informe_comentarios = '';
                $this->informe_fecha = now()->format('Y-m-d');
                $this->informe_tecnicos = null;
                $this->informe_financieros = null;
            }
        } else {
            // Crear informe sin mes específico
            $this->modoEdicionInforme = false;
            $this->informeEditandoId = null;
            $this->informe_mes = '';
            $this->informe_responsable = '';
            $this->informe_gasto = 0;
            $this->informe_estado = 'Borrador';
            $this->informe_comentarios = '';
            $this->informe_fecha = now()->format('Y-m-d');
            $this->informe_tecnicos = null;
            $this->informe_financieros = null;
        }
        
        $this->showInformeModal = true;
    }

    public function abrirModalCrearInforme($cumplimientoId)
    {
        $this->resetearFormularioInforme();
        $this->informe_id_cumplimiento = $cumplimientoId;
        
        // Obtener la referencia del cumplimiento
        $cumplimiento = ProyectoCumplimiento::with('proyecto')->find($cumplimientoId);
        if ($cumplimiento) {
            $this->selectedCumplimiento = $cumplimiento;
        }
        
        $this->modoEdicionInforme = false;
        $this->informeEditandoId = null;
        $this->informe_fecha = now()->format('Y-m-d');
        $this->informe_estado = 'Borrador';
        $this->showInformeModal = true;
    }

    public function cerrarModalInforme()
    {
        $this->showInformeModal = false;
        $this->resetearFormularioInforme();
        $this->modoEdicionInforme = false;
        $this->informeEditandoId = null;
        $this->selectedCumplimiento = null;
    }

    // MÉTODO MEJORADO PARA GUARDAR INFORME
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
        ]);

        try {
            $data = [
                'id_cumplimiento' => $this->informe_id_cumplimiento,
                'id_proyecto' => ProyectoCumplimiento::find($this->informe_id_cumplimiento)->id_proyecto_subvencionado,
                'mes' => $this->informe_mes,
                'responsable' => $this->informe_responsable ?? '',
                'gasto' => $this->informe_gasto ?? 0,
                'estado' => $this->informe_estado,
                'comentarios' => $this->informe_comentarios ?? '',
                'fecha_informe' => $this->informe_fecha ?: now()->format('Y-m-d'),
            ];

            if ($this->modoEdicionInforme && $this->informeEditandoId) {
                // ACTUALIZAR INFORME EXISTENTE
                $informe = Informes::find($this->informeEditandoId);
                if (!$informe) {
                    session()->flash('error', 'Informe no encontrado.');
                    return;
                }
                
                // Manejar archivo técnico
                if ($this->informe_tecnicos) {
                    // Eliminar archivo anterior si existe
                    if ($informe->informes_tecnicos && Storage::disk('public')->exists($informe->informes_tecnicos)) {
                        Storage::disk('public')->delete($informe->informes_tecnicos);
                    }
                    $data['informes_tecnicos'] = $this->guardarArchivo($this->informe_tecnicos, 'tecnico', $informe->id);
                }

                // Manejar archivo financiero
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
                // CREAR NUEVO INFORME
                
                // Verificar si ya existe un informe para este mes
                $informeExistente = Informes::where('id_cumplimiento', $this->informe_id_cumplimiento)
                                          ->where(function($query) {
                                              $query->where('mes', $this->informe_mes)
                                                    ->orWhere('mes', strtoupper($this->informe_mes))
                                                    ->orWhere('mes', ucfirst(strtolower($this->informe_mes)));
                                          })
                                          ->first();

                if ($informeExistente) {
                    session()->flash('error', 'Ya existe un informe para este mes en este cumplimiento.');
                    return;
                }

                $informe = Informes::create($data);
                
                // Guardar archivos después de crear el informe
                if ($informe) {
                    if ($this->informe_tecnicos) {
                        $rutaTecnico = $this->guardarArchivo($this->informe_tecnicos, 'tecnico', $informe->id);
                        $informe->update(['informes_tecnicos' => $rutaTecnico]);
                    }

                    if ($this->informe_financieros) {
                        $rutaFinanciero = $this->guardarArchivo($this->informe_financieros, 'financiero', $informe->id);
                        $informe->update(['informes_financieros' => $rutaFinanciero]);
                    }
                }

                $mensaje = 'Informe creado exitosamente.';
            }

            if ($informe) {
                $this->cerrarModalInforme();
                session()->flash('message', $mensaje);
                $this->calcularEstadisticas();
            } else {
                session()->flash('error', 'No se pudo procesar el informe.');
            }
            
        } catch (\Exception $e) {
            Log::error('Error al procesar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al procesar el informe: ' . $e->getMessage());
        }
    }

    public function eliminarInforme($informeId)
    {
        try {
            $informe = Informes::find($informeId);
            if ($informe) {
                if ($informe->informes_tecnicos && Storage::disk('public')->exists($informe->informes_tecnicos)) {
                    Storage::disk('public')->delete($informe->informes_tecnicos);
                }
                if ($informe->informes_financieros && Storage::disk('public')->exists($informe->informes_financieros)) {
                    Storage::disk('public')->delete($informe->informes_financieros);
                }
                
                $informe->delete();
                session()->flash('message', 'Informe eliminado exitosamente.');
                $this->calcularEstadisticas();
            } else {
                session()->flash('error', 'Informe no encontrado.');
            }
        } catch (\Exception $e) {
            Log::error('Error al eliminar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al eliminar el informe.');
        }
    }

    // MÉTODO AUXILIAR PARA OBTENER INFORMACIÓN DE ARCHIVOS
    public function obtenerArchivosExistentes($informeId)
    {
        if (!$informeId) return null;
        
        $informe = Informes::find($informeId);
        if (!$informe) return null;
        
        return [
            'tecnico' => [
                'existe' => !empty($informe->informes_tecnicos),
                'ruta' => $informe->informes_tecnicos,
                'nombre' => $informe->informes_tecnicos ? basename($informe->informes_tecnicos) : null
            ],
            'financiero' => [
                'existe' => !empty($informe->informes_financieros),
                'ruta' => $informe->informes_financieros,
                'nombre' => $informe->informes_financieros ? basename($informe->informes_financieros) : null
            ]
        ];
    }

    // MÉTODO PARA ELIMINAR ARCHIVO ESPECÍFICO
    public function eliminarArchivo($informeId, $tipoArchivo)
    {
        try {
            $informe = Informes::find($informeId);
            if (!$informe) {
                session()->flash('error', 'Informe no encontrado.');
                return;
            }
            
            $campoArchivo = $tipoArchivo === 'tecnico' ? 'informes_tecnicos' : 'informes_financieros';
            $rutaArchivo = $informe->{$campoArchivo};
            
            if ($rutaArchivo && Storage::disk('public')->exists($rutaArchivo)) {
                Storage::disk('public')->delete($rutaArchivo);
                $informe->update([$campoArchivo => null]);
                
                session()->flash('message', 'Archivo eliminado exitosamente.');
            } else {
                session()->flash('error', 'Archivo no encontrado.');
            }
            
        } catch (\Exception $e) {
            Log::error('Error al eliminar archivo: ' . $e->getMessage());
            session()->flash('error', 'Error al eliminar el archivo.');
        }
    }

    // MÉTODO PARA DESCARGAR ARCHIVOS
    public function descargarArchivo($informeId, $tipoArchivo)
    {
        try {
            $informe = Informes::find($informeId);
            if (!$informe) {
                session()->flash('error', 'Informe no encontrado.');
                return;
            }
            
            $campoArchivo = $tipoArchivo === 'tecnico' ? 'informes_tecnicos' : 'informes_financieros';
            $rutaArchivo = $informe->{$campoArchivo};
            
            if ($rutaArchivo && Storage::disk('public')->exists($rutaArchivo)) {
                return Storage::disk('public')->download($rutaArchivo);
            } else {
                session()->flash('error', 'Archivo no encontrado.');
                return;
            }
            
        } catch (\Exception $e) {
            Log::error('Error al descargar archivo: ' . $e->getMessage());
            session()->flash('error', 'Error al descargar el archivo.');
            return;
        }
    }

    private function guardarArchivo($archivo, $tipo, $informeId)
    {
        try {
            $fecha = now()->format('Y-m-d');
            $extension = $archivo->getClientOriginalExtension();
            $nombreArchivo = $tipo . '_informe_' . $informeId . '_' . time() . '.' . $extension;
            $carpeta = 'documentos/informes/' . $fecha . '/' . $tipo;
            
            Storage::disk('public')->makeDirectory($carpeta);
            
            $rutaCompleta = $carpeta . '/' . $nombreArchivo;
            Storage::disk('public')->putFileAs($carpeta, $archivo, $nombreArchivo);
            
            return $rutaCompleta;
        } catch (\Exception $e) {
            Log::error('Error al guardar archivo: ' . $e->getMessage());
            throw $e;
        }
    }

    public function obtenerInfoArchivos($informeId)
    {
        $informe = Informes::find($informeId);
        if (!$informe) return null;
        
        return (object)[
            'tiene_tecnico' => !empty($informe->informes_tecnicos),
            'tiene_financiero' => !empty($informe->informes_financieros),
            'ruta_tecnico' => $informe->informes_tecnicos,
            'ruta_financiero' => $informe->informes_financieros,
            'nombre_tecnico' => $informe->informes_tecnicos ? basename($informe->informes_tecnicos) : null,
            'nombre_financiero' => $informe->informes_financieros ? basename($informe->informes_financieros) : null,
        ];
    }

    // MÉTODO PARA VALIDAR Y ABRIR MODAL INFORME
    public function validarYAbrirModalInforme($cumplimientoId, $mes = null)
    {
        $cumplimiento = ProyectoCumplimiento::find($cumplimientoId);
        
        if (!$cumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }
        
        // Guardar referencia al cumplimiento seleccionado
        $this->selectedCumplimiento = $cumplimiento;
        
        $this->abrirModalInforme($cumplimientoId, $mes);
    }

    // MÉTODO PARA EXPORTAR INFORMES (OPCIONAL)
    public function exportarInformesCumplimiento($cumplimientoId)
    {
        // Este método puede implementarse más tarde para exportar a Excel/PDF
        Log::info("Solicitud de exportación de informes para cumplimiento: " . $cumplimientoId);
        session()->flash('message', 'Funcionalidad de exportación en desarrollo.');
    }

    // === MÉTODOS AUXILIARES ACTUALIZADOS ===
    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->filtroAno = '';
        $this->filtroEstado = '';
        $this->filtroProyecto = '';
        $this->filtroDesde = '';
        $this->filtroHasta = '';
        $this->soloActivos = false;
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function limpiarFiltros()
    {
        $this->search = '';
        $this->filtroAno = '';
        $this->filtroEstado = '';
        $this->filtroProyecto = '';
        $this->filtroDesde = '';
        $this->filtroHasta = '';
        $this->soloActivos = false;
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
        $this->selectedCumplimiento = null;
        $this->resetErrorBag();
    }

    // MÉTODO MEJORADO PARA RESETEAR FORMULARIO DE INFORME
    private function resetearFormularioInforme()
    {
        $this->informe_id_cumplimiento = '';
        $this->informe_mes = '';
        $this->informe_responsable = '';
        $this->informe_gasto = 0;
        $this->informe_estado = 'Borrador';
        $this->informe_comentarios = '';
        $this->informe_fecha = '';
        $this->informe_tecnicos = null;
        $this->informe_financieros = null;
        $this->informeEditandoId = null;
        $this->modoEdicionInforme = false;
        
        // Limpiar errores específicos de informe
        $this->resetErrorBag([
            'informe_mes', 'informe_estado', 'informe_gasto', 
            'informe_responsable', 'informe_fecha', 'informe_comentarios',
            'informe_tecnicos', 'informe_financieros'
        ]);
    }

    // === MÉTODOS DE EVENTOS ACTUALIZADOS ===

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

    public function updatedFiltroProyecto()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedFiltroDesde()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedFiltroHasta()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedSoloActivos()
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