@extends('layouts.app')

@section('title', 'Transferencia Tecnológica')

@section('content')
<div class="container-fluid">
    <!-- Header con título y botón de crear -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-share-alt text-primary"></i>
                Transferencia Tecnológica
            </h1>
            <p class="text-muted mb-0">Gestión de transferencias de tecnología y conocimiento</p>
        </div>
        <a href="{{ route('transferencia.tecnologica.create') }}" class="btn btn-success rounded-pill px-4 py-2 shadow-sm">
            <i class="fas fa-plus me-2"></i> NUEVA TRANSFERENCIA
        </a>
    </div>

    <!-- Tabla de transferencias -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Transferencias</h6>
        </div>
        <div class="card-body">
            @if($transferencias->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Tipo</th>
                                <th>Proyecto</th>
                                <th>Investigador Principal</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transferencias as $transferencia)
                            <tr>
                                <td>{{ $transferencia->id }}</td>
                                <td>
                                    <a href="{{ route('transferencia.tecnologica.show', $transferencia->id) }}" class="text-decoration-none fw-bold">
                                        {{ Str::limit($transferencia->titulo, 60) }}
                                    </a>
                                </td>
                                <td>{{ $transferencia->tipoTransferencia->nombre ?? 'N/A' }}</td>
                                <td>{{ Str::limit($transferencia->proyecto->titulo ?? 'N/A', 40) }}</td>
                                <td>{{ $transferencia->investigadorPrincipal->nombre_completo ?? 'N/A' }}</td>
                                <td class="text-center">
                                    @php
                                        $estadoNombre = $transferencia->estado->nombre ?? 'N/A';
                                        $buttonClass = match($estadoNombre) {
                                            'Aprobada' => 'btn btn-success btn-sm rounded-pill text-white',
                                            'Activa' => 'btn btn-primary btn-sm rounded-pill text-white',
                                            'En Revisión' => 'btn btn-warning btn-sm rounded-pill text-dark',
                                            'Finalizada' => 'btn btn-secondary btn-sm rounded-pill text-white',
                                            'Cancelada' => 'btn btn-danger btn-sm rounded-pill text-white',
                                            'Borrador' => 'btn btn-light btn-sm rounded-pill text-dark',
                                            default => 'btn btn-dark btn-sm rounded-pill text-white'
                                        };
                                    @endphp
                                    <span class="badge {{ str_replace('btn ', '', $buttonClass) }} px-2 py-1" style="font-size: 11px;">{{ strtoupper($estadoNombre) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('transferencia.tecnologica.show', $transferencia->id) }}" class="btn btn-outline-primary" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transferencia.tecnologica.edit', $transferencia->id) }}" class="btn btn-outline-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('transferencia.tecnologica.destroy', $transferencia->id) }}" method="POST" class="d-inline" data-confirm="¿Está seguro de que desea eliminar esta transferencia?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Eliminar">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $transferencias->firstItem() }} a {{ $transferencias->lastItem() }} de {{ $transferencias->total() }} resultados
                    </div>
                    <x-ui.pagination-modern :paginator="$transferencias" />
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-share-alt fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">No hay transferencias registradas</h5>
                    <p class="text-gray-500">Comience creando su primera transferencia tecnológica.</p>
                    <a href="{{ route('transferencia.tecnologica.create') }}" class="btn btn-success rounded-pill px-4">
                        <i class="fas fa-plus me-2"></i> NUEVA TRANSFERENCIA
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
