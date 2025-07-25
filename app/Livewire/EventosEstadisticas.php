<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Evento;
use App\Models\Inscripcion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EventosEstadisticas extends Component
{
    public string $periodo = 'anual'; // Opciones: 'mensual', 'anual'
    public string $tipoGrafico = 'barras'; // Opciones: 'barras', 'lineas'

    // Propiedades para las tarjetas de resumen
    public $totalEventos;
    public $totalParticipantes;
    public $tasaAsistencia;
    public $año;
    public array $totales = [];

    /**
     * Se ejecuta cuando el componente se monta por primera vez.
     */
    public function mount()
    {
        $this->año = Carbon::now()->year;
        $this->actualizarEstadisticas();
    }

    /**
     * Permite cambiar el año de las estadísticas.
     * @param int $direccion -1 para año anterior, 1 para año siguiente.
     */
    public function cambiarAño(int $direccion)
    {
        $this->año += $direccion;
        $this->actualizarEstadisticas();
        $this->dispatch('datosGraficoActualizados', $this->cargarDatosGraficos());
    }

    /**
     * Se ejecuta cada vez que la propiedad $periodo cambia.
     */
    public function updatedPeriodo()
    {
        $this->actualizarEstadisticas();
        // Emite un evento para que el frontend actualice el gráfico
        $this->dispatch('datosGraficoActualizados', $this->cargarDatosGraficos());
    }

    /**
     * Se ejecuta cada vez que la propiedad $tipoGrafico cambia.
     */
    public function updatedTipoGrafico()
    {
        // Emite un evento para que el frontend cambie el tipo de gráfico
        $this->dispatch('tipoGraficoActualizado', $this->tipoGrafico);
    }

    /**
     * Calcula las estadísticas para las tarjetas de resumen.
     */
    private function actualizarEstadisticas()
    {
        [$fechaInicio, $fechaFin] = $this->getRangoFechas();

        $queryEventos = Evento::whereBetween('fecha_inicio', [$fechaInicio, $fechaFin]);
        
        $this->totalEventos = $queryEventos->count();
        
        // Clonamos la consulta para no alterarla
        $idsEventos = $queryEventos->clone()->pluck('id_evento');

        if ($idsEventos->isEmpty()) {
                $this->totalParticipantes = 0;
            $asistentes = 0;
            $this->tasaAsistencia = 0;
            $this->totales = [
                'eventos' => $this->totalEventos,
                'participantes' => $this->totalParticipantes,
                'asistentes' => $asistentes,
                'tasa_asistencia' => $this->tasaAsistencia,
            ];
            return;
        }

        $this->totalParticipantes = Inscripcion::whereIn('id_evento', $idsEventos)->count();
        $asistentes = Inscripcion::whereIn('id_evento', $idsEventos)->where('asistio', true)->count();
        
        $this->tasaAsistencia = ($this->totalParticipantes > 0) 
            ? round(($asistentes / $this->totalParticipantes) * 100, 2)
            : 0;

        $this->totales = [
            'eventos' => $this->totalEventos,
            'participantes' => $this->totalParticipantes,
            'asistentes' => $asistentes,
            'tasa_asistencia' => $this->tasaAsistencia,
        ];
    }

    /**
     * Devuelve el rango de fechas según el período seleccionado.
     * @return array
     */
    private function getRangoFechas(): array
    {
        $fecha = Carbon::createFromDate($this->año);
        if ($this->periodo === 'mensual') {
            // Si el año seleccionado es el actual, muestra el mes actual.
            // Si no, muestra Enero de ese año como referencia.
            $mes = ($this->año == Carbon::now()->year) ? Carbon::now()->month : 1;
            $fecha->setMonth($mes);
            return [$fecha->copy()->startOfMonth(), $fecha->copy()->endOfMonth()];
        }
        // Por defecto, anual
        return [$fecha->copy()->startOfYear(), $fecha->copy()->endOfYear()];
    }

    /**
     * Prepara los datos para los gráficos.
     * @return array
     */
    private function cargarDatosGraficos(): array
    {
        [$fechaInicio, $fechaFin] = $this->getRangoFechas();
        $datosEventosPeriodo = [];
        $etiquetasPeriodo = [];

        if ($this->periodo === 'mensual') {
            // Agrupar por día para el período mensual
            $resultados = Evento::whereBetween('fecha_inicio', [$fechaInicio, $fechaFin])
                ->groupBy('fecha')
                ->orderBy('fecha')
                ->get([
                    DB::raw('DATE(fecha_inicio) as fecha'),
                    DB::raw('COUNT(*) as total')
                ])
                ->keyBy('fecha');

            $fechaBase = Carbon::createFromDate($this->año);
            $mes = ($this->año == Carbon::now()->year) ? Carbon::now()->month : 1;
            $fechaBase->setMonth($mes);

            $diasDelMes = $fechaBase->daysInMonth;
            for ($dia = 1; $dia <= $diasDelMes; $dia++) {
                $fechaActual = $fechaBase->copy()->setDay($dia)->format('Y-m-d');
                $etiquetasPeriodo[] = Carbon::parse($fechaActual)->format('d/m');
                $datosEventosPeriodo[] = $resultados->get($fechaActual)->total ?? 0;
            }
        } else { // Anual
            // Agrupar por mes para el período anual
            $resultados = Evento::whereBetween('fecha_inicio', [$fechaInicio, $fechaFin])
                ->groupBy('mes')
                ->orderBy('mes')
                ->get([
                    DB::raw('MONTH(fecha_inicio) as mes'),
                    DB::raw('COUNT(*) as total')
                ])
                ->keyBy('mes');

            for ($mes = 1; $mes <= 12; $mes++) {
                $etiquetasPeriodo[] = Carbon::create()->month($mes)->locale('es')->monthName;
                $datosEventosPeriodo[] = $resultados->get($mes)->total ?? 0;
            }
        }

        // Datos para el gráfico de tipos de evento
        $eventosPorTipo = Evento::join('tipo_evento', 'evento.id_tipo_evento', '=', 'tipo_evento.id_tipo_evento')
            ->whereBetween('evento.fecha_inicio', [$fechaInicio, $fechaFin])
            ->groupBy('tipo_evento.nombre')
            ->select('tipo_evento.nombre', DB::raw('COUNT(*) as total'))
            ->pluck('total', 'nombre');

        return [
            'eventos_periodo' => $datosEventosPeriodo,
            'labels_periodo' => $etiquetasPeriodo,
            'eventos_por_tipo_data' => $eventosPorTipo->values()->all(),
            'eventos_por_tipo_labels' => $eventosPorTipo->keys()->all(),
        ];
    }

    /**
     * Renderiza el componente.
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        $graficos = $this->cargarDatosGraficos();

        return view('livewire.eventos-estadisticas', [
            'graficos' => $graficos,
            'año' => $this->año
        ]);
    }
}
