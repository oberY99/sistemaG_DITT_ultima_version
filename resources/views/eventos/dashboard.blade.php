@extends('layouts.app')

@section('title', 'Panel de Control de Eventos')

@section('content')
<div class="container-fluid">

    <!-- Encabezado de página -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Panel de Control de Eventos</h1>
        <a href="{{ route('eventos.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-list fa-sm text-white-50"></i> Ver Listado de Eventos
        </a>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <!-- Estadísticas de eventos -->
            @livewire('eventos-estadisticas')
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <!-- Calendario de eventos -->
            @livewire('eventos-calendario')
        </div>
    </div>

    <!-- Próximos eventos -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Próximos Eventos</h6>
                    <a href="{{ route('eventos.index') }}" class="btn btn-sm btn-primary">Ver Todos</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Evento</th>
                                    <th>Tipo</th>
                                    <th>Fecha</th>
                                    <th>Cupo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $proximosEventos = \App\Models\Evento::where('fecha_inicio', '>=', now())
                                        ->where('estado', 1)
                                        ->orderBy('fecha_inicio', 'asc')
                                        ->limit(5)
                                        ->get();
                                @endphp
                                
                                @forelse($proximosEventos as $evento)
                                    <tr>
                                        <td>
                                            <strong>{{ $evento->nombre }}</strong>
                                            @if($evento->imagen)
                                                <span class="badge badge-info"><i class="fas fa-image"></i></span>
                                            @endif
                                        </td>
                                        <td>{{ $evento->tipo_evento->nombre ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge badge-primary">
                                                {{ \Carbon\Carbon::parse($evento->fecha_inicio)->format('d/m/Y H:i') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $evento->inscritos_actual >= $evento->cupo_max ? 'badge-danger' : 'badge-success' }}">
                                                {{ $evento->inscritos_actual }}/{{ $evento->cupo_max }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('eventos.show', $evento->id_evento) }}" class="btn btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('eventos.edit', $evento->id_evento) }}" class="btn btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No hay próximos eventos programados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        margin-bottom: 24px;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicialización de tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush
