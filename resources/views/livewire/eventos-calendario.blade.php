<div>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Calendario de Eventos</h6>
        <div class="btn-group">
            <button wire:click="mesAnterior" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-chevron-left"></i>
            </button>
            <span class="btn btn-sm btn-light font-weight-bold">
                {{ $nombresMeses[$mes] }} {{ $año }}
            </span>
            <button wire:click="mesSiguiente" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="calendario">
            <!-- Cabecera de días de la semana -->
            <div class="fila cabecera">
                <div class="celda-dia">Lun</div>
                <div class="celda-dia">Mar</div>
                <div class="celda-dia">Mié</div>
                <div class="celda-dia">Jue</div>
                <div class="celda-dia">Vie</div>
                <div class="celda-dia">Sáb</div>
                <div class="celda-dia">Dom</div>
            </div>
            
            <!-- Días del calendario -->
            @foreach($diasDelMes as $semana)
                <div class="fila">
                    @foreach($semana as $dia)
                        <div class="celda {{ $dia['dia'] ? 'dia' : 'vacia' }} {{ isset($dia['esHoy']) && $dia['esHoy'] ? 'hoy' : '' }}">
                            @if($dia['dia'])
                                <div class="numero-dia">{{ $dia['dia'] }}</div>
                                @if(count($dia['eventos']) > 0)
                                    <div class="eventos-dia">
                                        @foreach($dia['eventos'] as $evento)
                                            <a href="{{ route('eventos.show', $evento->id_evento) }}" 
                                               class="evento-item" 
                                               data-toggle="tooltip" 
                                               title="{{ $evento->nombre }}">
                                                <div class="punto-evento" 
                                                     style="background-color: {{ $evento->color ?? '#4e73df' }}"></div>
                                                <span class="evento-texto">{{ Str::limit($evento->nombre, 15) }}</span>
                                            </a>
                                        @endforeach
                                        
                                        @if(count($dia['eventos']) > 2)
                                            <div class="mas-eventos">+{{ count($dia['eventos']) - 2 }} más</div>
                                        @endif
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .calendario {
        width: 100%;
        border-collapse: collapse;
        background-color: #fff;
    }
    
    .fila {
        display: flex;
        width: 100%;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .fila.cabecera {
        background-color: #f8f9fc;
        font-weight: bold;
    }
    
    .celda-dia {
        flex: 1;
        padding: 8px;
        text-align: center;
        border-right: 1px solid #e3e6f0;
    }
    
    .celda {
        flex: 1;
        height: 100px;
        padding: 8px;
        border-right: 1px solid #e3e6f0;
        position: relative;
    }
    
    .celda:last-child {
        border-right: none;
    }
    
    .celda.vacia {
        background-color: #f8f9fc;
    }
    
    .celda.dia {
        background-color: #fff;
    }
    
    .celda.hoy {
        background-color: #eaf6ff;
    }
    
    .numero-dia {
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .celda.hoy .numero-dia {
        background-color: #4e73df;
        color: white;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .eventos-dia {
        display: flex;
        flex-direction: column;
    }
    
    .evento-item {
        display: flex;
        align-items: center;
        padding: 2px 5px;
        margin-bottom: 3px;
        background-color: #f8f9fc;
        border-radius: 3px;
        font-size: 0.8rem;
        color: #5a5c69;
        text-decoration: none;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .evento-item:hover {
        background-color: #eaecf4;
    }
    
    .punto-evento {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 5px;
    }
    
    .mas-eventos {
        font-size: 0.7rem;
        color: #4e73df;
        text-align: center;
        cursor: pointer;
    }
</style>

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', function() {
        $('[data-toggle="tooltip"]').tooltip();
        
        Livewire.on('calendarUpdated', function() {
            $('[data-toggle="tooltip"]').tooltip('dispose').tooltip();
        });
    });
</script>
@endpush
</div>
