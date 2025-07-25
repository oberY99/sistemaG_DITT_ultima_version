<?php

namespace App\Livewire;

use App\Models\Evento;
use Livewire\Component;
use Carbon\Carbon;

class EventosCalendario extends Component
{
    public $eventos = [];
    public $mes;
    public $año;
    public $diasDelMes = [];
    public $nombresMeses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];
    
    public function mount()
    {
        $fecha = Carbon::now();
        $this->mes = (int) $fecha->format('m');
        $this->año = (int) $fecha->format('Y');
        $this->cargarEventos();
        $this->generarCalendario();
    }
    
    public function render()
    {
        return view('livewire.eventos-calendario');
    }
    
    public function mesAnterior()
    {
        $fecha = Carbon::createFromDate($this->año, $this->mes, 1)->subMonth();
        $this->mes = (int) $fecha->format('m');
        $this->año = (int) $fecha->format('Y');
        $this->cargarEventos();
        $this->generarCalendario();
    }
    
    public function mesSiguiente()
    {
        $fecha = Carbon::createFromDate($this->año, $this->mes, 1)->addMonth();
        $this->mes = (int) $fecha->format('m');
        $this->año = (int) $fecha->format('Y');
        $this->cargarEventos();
        $this->generarCalendario();
    }
    
    private function cargarEventos()
    {
        $this->eventos = Evento::whereDate('fecha_inicio', '<=', Carbon::createFromDate($this->año, $this->mes)->endOfMonth())
            ->whereDate('fecha_fin', '>=', Carbon::createFromDate($this->año, $this->mes)->startOfMonth())
            ->where('estado', 1)
            ->get();
    }
    
    private function generarCalendario()
    {
        $this->diasDelMes = [];
        
        $primerDia = Carbon::createFromDate($this->año, $this->mes, 1);
        $ultimoDia = Carbon::createFromDate($this->año, $this->mes, 1)->endOfMonth();
        
        $diasEnMes = $ultimoDia->day;
        $diaDeLaSemanaInicio = $primerDia->dayOfWeek; // 0 (domingo) a 6 (sábado)
        
        // Ajustar para que la semana comience en lunes (1) en lugar de domingo (0)
        $diaDeLaSemanaInicio = $diaDeLaSemanaInicio == 0 ? 6 : $diaDeLaSemanaInicio - 1;
        
        $semanaActual = [];
        
        // Agregar días vacíos al principio
        for ($i = 0; $i < $diaDeLaSemanaInicio; $i++) {
            $semanaActual[] = [
                'dia' => null,
                'eventos' => []
            ];
        }
        
        // Agregar los días del mes
        for ($dia = 1; $dia <= $diasEnMes; $dia++) {
            $fechaDia = Carbon::createFromDate($this->año, $this->mes, $dia);
            
            // Encontrar eventos para este día
            $eventosDelDia = [];
            foreach ($this->eventos as $evento) {
                $inicio = Carbon::parse($evento->fecha_inicio)->startOfDay();
                $fin = Carbon::parse($evento->fecha_fin)->endOfDay();
                if ($fechaDia->between($inicio, $fin)) {
                    $eventosDelDia[] = $evento;
                }
            }
            
            $semanaActual[] = [
                'dia' => $dia,
                'fecha' => $fechaDia->format('Y-m-d'),
                'esHoy' => $fechaDia->isToday(),
                'eventos' => $eventosDelDia
            ];
            
            // Si llegamos al final de la semana (domingo) o al final del mes
            if (count($semanaActual) == 7 || $dia == $diasEnMes) {
                // Si estamos al final del mes y no hemos completado la última semana
                while (count($semanaActual) < 7) {
                    $semanaActual[] = [
                        'dia' => null,
                        'eventos' => []
                    ];
                }
                
                $this->diasDelMes[] = $semanaActual;
                $semanaActual = [];
            }
        }
    }
}
