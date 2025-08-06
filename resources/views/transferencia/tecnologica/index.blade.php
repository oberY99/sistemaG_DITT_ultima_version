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
        <a href="{{ route('transferencia-tecnologica.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Transferencia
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
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Tipo</th>
                                <th>Investigador Principal</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transferencias as $transferencia)
                            <tr>
                                <td>{{ $transferencia->id }}</td>
                                <td>
                                    <a href="{{ route('transferencia-tecnologica.show', $transferencia->id) }}" class="text-decoration-none">
                                        {{ Str::limit($transferencia->titulo, 70) }}
                                    </a>
                                </td>
                                <td>{{ $transferencia->tipoTransferencia->nombre ?? 'N/A' }}</td>
                                <td>
                                    {{ $transferencia->investigadorPrincipal->nombres ?? 'N/A' }}
                                    {{ $transferencia->investigadorPrincipal->apellidos ?? '' }}
                                </td>
                                <td>{{ $transferencia->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('transferencia-tecnologica.show', $transferencia->id) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transferencia-tecnologica.edit', $transferencia->id) }}" 
                                           class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('transferencia-tecnologica.destroy', $transferencia->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de que desea eliminar esta transferencia?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="fas fa-trash"></i>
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
                <div class="d-flex justify-content-center">
                    {{ $transferencias->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-share-alt fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">No hay transferencias registradas</h5>
                    <p class="text-gray-500">Comience creando su primera transferencia tecnológica.</p>
                    <a href="{{ route('transferencia-tecnologica.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nueva Transferencia
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
