<div class="card h-100" style="border: none; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; border-bottom: none;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0" style="font-weight: 600;">
                    <i class="fas fa-calendar-alt me-2"></i> Próximos Eventos
                </h5>
            </div>
            <a href="{{ route('eventos.dashboard') }}" class="btn btn-sm" style="background-color: rgba(255,255,255,0.2); color: white; border: none;">
                <i class="fas fa-chart-bar me-1"></i> Dashboard
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if($proximosEventos->count() > 0)
            <div class="list-group list-group-flush">
                @foreach($proximosEventos as $evento)
                    <div class="list-group-item list-group-item-action p-3 d-flex align-items-center" style="border-left: none; border-right: none; transition: background-color 0.2s;">
                        <div class="event-date text-center me-3" style="min-width: 60px; background: {{ $loop->first ? '#4e73df' : '#f8f9fc' }}; padding: 8px; border-radius: 8px; color: {{ $loop->first ? 'white' : '#4e73df' }};">
                            <div style="font-size: 18px; font-weight: bold;">{{ \Carbon\Carbon::parse($evento->fecha_inicio)->format('d') }}</div>
                            <div style="font-size: 12px; text-transform: uppercase;">{{ \Carbon\Carbon::parse($evento->fecha_inicio)->format('M') }}</div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold">{{ $evento->nombre }}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i> 
                                        {{ Str::limit($evento->ubicacion, 20) }}
                                    </small>
                                </div>
                                <div>
                                    <span class="badge" style="background-color: #4e73df;">
                                        {{ $evento->tipoEvento ? $evento->tipoEvento->nombre : 'N/A' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="card-footer text-center bg-light p-2">
                <a href="{{ route('eventos.index') }}" class="btn btn-link text-primary">
                    Ver todos los eventos <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-calendar-times text-muted" style="font-size: 48px; opacity: 0.4;"></i>
                </div>
                <h6 class="text-muted">No hay próximos eventos</h6>
                <a href="{{ route('eventos.index') }}" class="btn btn-sm btn-primary mt-2">
                    <i class="fas fa-plus-circle me-1"></i> Crear evento
                </a>
            </div>
        @endif
    </div>
</div>
