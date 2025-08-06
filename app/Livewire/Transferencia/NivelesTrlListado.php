<?php

namespace App\Livewire\Transferencia;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\NivelTrl;
use App\Models\TransferenciaTecnologica;
use App\Models\EvaluacionTrl;
use Illuminate\Support\Facades\DB;

class NivelesTrlListado extends Component
{
    use WithPagination;

    // Propiedades de filtros
    public $buscar = '';
    public $filtroNivel = '';

    // Propiedades del modal de evaluación
    public $mostrarModalEvaluacion = false;
    public $transferencia_id = '';
    public $nivel_trl_anterior = '';
    public $nivel_trl_actual = 1;
    public $justificacion = '';
    public $evidencias = [];
    public $observaciones = '';
    public $recomendaciones = '';
    public $proxima_evaluacion = '';

    // Propiedades auxiliares
    public $evidencias_input = '';

    protected $paginationTheme = 'bootstrap';

    protected $listeners = [
        'confirmarEliminacion' => 'eliminar',
        'evaluacionesActualizadas' => '$refresh'
    ];

    public function rules()
    {
        return [
            'transferencia_id' => 'required|exists:transferencias_tecnologicas,id_transferencia',
            'nivel_trl_actual' => 'required|integer|between:1,9',
            'justificacion' => 'required|string|min:50',
            'evidencias_input' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'recomendaciones' => 'nullable|string',
            'proxima_evaluacion' => 'nullable|date|after:today'
        ];
    }

    public function mount()
    {
        $this->resetearFormularioEvaluacion();
    }

    public function render()
    {
        // Obtener estadísticas de TRL
        $estadisticasTrl = $this->obtenerEstadisticasTrl();

        // Obtener evaluaciones recientes
        $evaluacionesRecientes = EvaluacionTrl::with([
                'transferencia',
                'evaluador',
                'nivelTrlAnterior',
                'nivelTrlActual'
            ])
            ->when($this->buscar, function ($query) {
                $query->whereHas('transferencia', function ($q) {
                    $q->where('titulo', 'like', '%' . $this->buscar . '%');
                });
            })
            ->when($this->filtroNivel, function ($query) {
                $query->where('nivel_trl_actual', $this->filtroNivel);
            })
            ->activos()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $nivelesTrl = NivelTrl::orderBy('nivel')->get();
        $transferenciasDisponibles = TransferenciaTecnologica::activos()
            ->orderBy('titulo')
            ->get();

        return view('livewire.transferencia.niveles-trl-listado', [
            'estadisticasTrl' => $estadisticasTrl,
            'evaluacionesRecientes' => $evaluacionesRecientes,
            'nivelesTrl' => $nivelesTrl,
            'transferenciasDisponibles' => $transferenciasDisponibles
        ]);
    }

    private function obtenerEstadisticasTrl()
    {
        $estadisticas = [];
        
        // Distribución por nivel TRL
        $distribucion = TransferenciaTecnologica::activos()
            ->select('nivel_trl', DB::raw('count(*) as total'))
            ->groupBy('nivel_trl')
            ->orderBy('nivel_trl')
            ->get()
            ->pluck('total', 'nivel_trl')
            ->toArray();

        // Completar niveles faltantes con 0
        for ($i = 1; $i <= 9; $i++) {
            $estadisticas['distribucion'][$i] = $distribucion[$i] ?? 0;
        }

        // Estadísticas generales
        $estadisticas['total_transferencias'] = TransferenciaTecnologica::activos()->count();
        $estadisticas['evaluaciones_pendientes'] = EvaluacionTrl::where('aprobado', false)->activos()->count();
        $estadisticas['evaluaciones_mes'] = EvaluacionTrl::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->activos()
            ->count();

        // Promedio TRL
        $estadisticas['promedio_trl'] = round(
            TransferenciaTecnologica::activos()->avg('nivel_trl') ?? 0, 
            1
        );

        // Transferencias por rango TRL
        $estadisticas['trl_bajo'] = TransferenciaTecnologica::activos()
            ->whereBetween('nivel_trl', [1, 3])
            ->count();
        
        $estadisticas['trl_medio'] = TransferenciaTecnologica::activos()
            ->whereBetween('nivel_trl', [4, 6])
            ->count();
        
        $estadisticas['trl_alto'] = TransferenciaTecnologica::activos()
            ->whereBetween('nivel_trl', [7, 9])
            ->count();

        return $estadisticas;
    }

    public function limpiarFiltros()
    {
        $this->reset(['buscar', 'filtroNivel']);
        $this->resetPage();
    }

    public function nuevaEvaluacion()
    {
        $this->resetearFormularioEvaluacion();
        $this->mostrarModalEvaluacion = true;
    }

    public function evaluarTransferencia($transferencia_id)
    {
        $transferencia = TransferenciaTecnologica::findOrFail($transferencia_id);
        
        $this->transferencia_id = $transferencia_id;
        $this->nivel_trl_anterior = $transferencia->nivel_trl;
        $this->nivel_trl_actual = $transferencia->nivel_trl;
        
        $this->mostrarModalEvaluacion = true;
    }

    public function guardarEvaluacion()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            // Procesar evidencias
            if ($this->evidencias_input) {
                $this->evidencias = array_map('trim', explode(',', $this->evidencias_input));
                $this->evidencias = array_filter($this->evidencias);
            }

            $datos = [
                'id_transferencia' => $this->transferencia_id,
                'nivel_trl_anterior' => $this->nivel_trl_anterior ?: null,
                'nivel_trl_actual' => $this->nivel_trl_actual,
                'fecha_evaluacion' => now()->toDateString(),
                'justificacion' => $this->justificacion,
                'evidencias' => $this->evidencias,
                'observaciones' => $this->observaciones,
                'recomendaciones' => $this->recomendaciones,
                'proxima_evaluacion' => $this->proxima_evaluacion ?: null,
                'aprobado' => false, // Requiere aprobación posterior
                'activo' => true
            ];

            EvaluacionTrl::create($datos);

            DB::commit();

            $this->cerrarModalEvaluacion();
            session()->flash('success', 'Evaluación TRL registrada exitosamente. Pendiente de aprobación.');
            $this->dispatch('evaluacionesActualizadas');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al guardar la evaluación: ' . $e->getMessage());
        }
    }

    public function aprobarEvaluacion($evaluacion_id)
    {
        try {
            DB::beginTransaction();

            $evaluacion = EvaluacionTrl::findOrFail($evaluacion_id);
            
            // Aprobar la evaluación
            $evaluacion->update([
                'aprobado' => true,
                'aprobado_por' => auth()->id(),
                'fecha_aprobacion' => now()
            ]);

            // Actualizar el nivel TRL en la transferencia
            $evaluacion->transferencia()->update([
                'nivel_trl' => $evaluacion->nivel_trl_actual
            ]);

            DB::commit();

            session()->flash('success', 'Evaluación TRL aprobada y nivel actualizado exitosamente.');
            $this->dispatch('evaluacionesActualizadas');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al aprobar la evaluación: ' . $e->getMessage());
        }
    }

    public function rechazarEvaluacion($evaluacion_id)
    {
        try {
            DB::beginTransaction();

            $evaluacion = EvaluacionTrl::findOrFail($evaluacion_id);
            $evaluacion->update(['activo' => false]);

            DB::commit();

            session()->flash('success', 'Evaluación TRL rechazada.');
            $this->dispatch('evaluacionesActualizadas');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al rechazar la evaluación: ' . $e->getMessage());
        }
    }

    public function cerrarModalEvaluacion()
    {
        $this->mostrarModalEvaluacion = false;
        $this->resetearFormularioEvaluacion();
    }

    private function resetearFormularioEvaluacion()
    {
        $this->reset([
            'transferencia_id',
            'nivel_trl_anterior',
            'nivel_trl_actual',
            'justificacion',
            'evidencias',
            'evidencias_input',
            'observaciones',
            'recomendaciones',
            'proxima_evaluacion'
        ]);

        $this->nivel_trl_actual = 1;
    }

    public function updatingBuscar()
    {
        $this->resetPage();
    }

    public function updatingFiltroNivel()
    {
        $this->resetPage();
    }

    public function updatedTransferenciaId()
    {
        if ($this->transferencia_id) {
            $transferencia = TransferenciaTecnologica::find($this->transferencia_id);
            if ($transferencia) {
                $this->nivel_trl_anterior = $transferencia->nivel_trl;
                $this->nivel_trl_actual = $transferencia->nivel_trl;
            }
        }
    }
}
