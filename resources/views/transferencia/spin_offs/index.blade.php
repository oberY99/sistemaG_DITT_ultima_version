@extends('layouts.app')

@section('title', 'Spin-offs')

@section('content')
<div class="container-fluid">
    <!-- Header con título y botón de crear -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-industry text-primary"></i>
                Spin-offs
            </h1>
            <p class="text-muted mb-0">Empresas derivadas de la investigación universitaria</p>
        </div>
        <a href="{{ route('transferencia.spin_offs.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Spin-off
        </a>
    </div>

    <!-- Filtros -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtros de Búsqueda</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('transferencia.tecnologica.spin_offs.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <label for="buscar" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="buscar" name="buscar" 
                               value="{{ request('buscar') }}" placeholder="Nombre empresa, RUC...">
                    </div>
                    <div class="col-md-3">
                        <label for="estado" class="form-label">Estado de Desarrollo</label>
                        <select class="form-control" id="estado" name="estado">
                            <option value="">Todos</option>
                            <option value="idea" {{ request('estado') == 'idea' ? 'selected' : '' }}>Idea</option>
                            <option value="prototipo" {{ request('estado') == 'prototipo' ? 'selected' : '' }}>Prototipo</option>
                            <option value="validacion" {{ request('estado') == 'validacion' ? 'selected' : '' }}>Validación</option>
                            <option value="constitucion" {{ request('estado') == 'constitucion' ? 'selected' : '' }}>Constitución</option>
                            <option value="operacion" {{ request('estado') == 'operacion' ? 'selected' : '' }}>Operación</option>
                            <option value="escalamiento" {{ request('estado') == 'escalamiento' ? 'selected' : '' }}>Escalamiento</option>
                            <option value="consolidado" {{ request('estado') == 'consolidado' ? 'selected' : '' }}>Consolidado</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Estadísticas rápidas -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Spin-offs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $spinOffs->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-industry fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Constituidas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $spinOffs->whereIn('estado_desarrollo', ['constitucion', 'operacion', 'escalamiento', 'consolidado'])->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-certificate fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Operativas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $spinOffs->whereIn('estado_desarrollo', ['operacion', 'escalamiento', 'consolidado'])->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-play fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Empleos Generados</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $spinOffs->sum('empleos_generados') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de spin-offs -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Spin-offs</h6>
        </div>
        <div class="card-body">
            @if($spinOffs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Empresa</th>
                                <th>RUC</th>
                                <th>Estado</th>
                                <th>Investigador Líder</th>
                                <th>Empleos</th>
                                <th>Facturación</th>
                                <th>Fecha Constitución</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($spinOffs as $spinOff)
                            <tr>
                                <td>
                                    <a href="{{ route('transferencia.spin_offs.show', $spinOff->id_spin_off) }}" 
                                       class="text-decoration-none">
                                        <strong>{{ $spinOff->nombre_empresa }}</strong>
                                    </a>
                                    @if($spinOff->razon_social && $spinOff->razon_social != $spinOff->nombre_empresa)
                                        <br><small class="text-muted">{{ $spinOff->razon_social }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($spinOff->ruc)
                                        <span class="badge badge-secondary">{{ $spinOff->ruc }}</span>
                                    @else
                                        <span class="text-muted">Sin RUC</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $spinOff->estado_color }}">
                                        {{ $spinOff->estado_display }}
                                    </span>
                                </td>
                                <td>
                                    {{ $spinOff->investigadorLider->nombres ?? 'N/A' }}
                                    {{ $spinOff->investigadorLider->apellidos ?? '' }}
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $spinOff->empleos_generados }}</span>
                                </td>
                                <td>
                                    @if($spinOff->facturacion_anual > 0)
                                        <span class="text-success font-weight-bold">
                                            S/ {{ number_format($spinOff->facturacion_anual, 0) }}
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($spinOff->fecha_constitucion)
                                        {{ $spinOff->fecha_constitucion->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">No constituida</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('transferencia.spin_offs.show', $spinOff->id_spin_off) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(in_array(auth()->user()->rol, ['admin', 'super_admin', 'director_escuela', 'coordinador', 'docente']))
                                        <a href="{{ route('transferencia.spin_offs.edit', $spinOff->id_spin_off) }}" 
                                           class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endif
                                        @if(in_array(auth()->user()->rol, ['admin', 'super_admin']))
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="eliminarSpinOff({{ $spinOff->id_spin_off }})" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-center">
                    {{ $spinOffs->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-industry fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">No hay spin-offs registrados</h5>
                    <p class="text-gray-500">Comience creando su primer spin-off.</p>
                    <a href="{{ route('transferencia.spin_offs.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Spin-off
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function eliminarSpinOff(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción no se puede deshacer",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/transferencia/spin-offs/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Eliminado', data.message, 'success')
                        .then(() => location.reload());
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error', 'Ocurrió un error al eliminar', 'error');
            });
        }
    });
}
</script>
@endpush
@endsection
