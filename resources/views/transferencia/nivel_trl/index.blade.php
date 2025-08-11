@extends('layouts.app')

@section('title', 'Niveles TRL')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-line text-primary"></i> Niveles de Madurez Tecnológica (TRL)
            </h1>
            <p class="text-muted mb-0">Clasificación de madurez tecnológica según estándares internacionales</p>
        </div>
    </div>

    <!-- KPIs -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Niveles</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $nivelesTrl->count() }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-layer-group fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Transferencias Asociadas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ array_sum($estadisticas) }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-exchange-alt fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Niveles TRL</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Nivel</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th class="text-center">Nº de Transferencias</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($nivelesTrl as $nivel)
                            <tr>
                                <td class="text-center">
                                    <span class="badge bg-primary text-white px-3 py-2" style="font-size: 1rem;">
                                        TRL {{ $nivel->nivel }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $nivel->nombre }}</td>
                                <td>{{ Str::limit($nivel->descripcion, 100) }}</td>
                                <td class="text-center">
                                    @if(($estadisticas[$nivel->nivel] ?? 0) > 0)
                                        <span class="badge bg-success">{{ $estadisticas[$nivel->nivel] }}</span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <p class="text-muted mb-0">No hay niveles TRL definidos.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

