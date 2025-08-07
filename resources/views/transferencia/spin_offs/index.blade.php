@extends('layouts.app')

@section('title', 'Spin-Offs / Startups')

@section('content')
<div class="container-fluid">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-building text-primary"></i> Spin-Offs &amp; Startups
            </h1>
            <p class="text-muted mb-0">Gestión de empresas de base tecnológica</p>
        </div>
        <a href="{{ route('transferencia.spin_offs.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Nuevo Registro
        </a>
    </div>

    <!-- KPIs -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Registradas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kpis['total'] }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-building fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Constituidas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kpis['constituidas'] }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">En Operación</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kpis['operativas'] }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-cogs fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Empleos Generados</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kpis['empleos'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y Tabla -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Empresas</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label for="buscar" class="form-label">Buscar por Nombre o RUC</label>
                        <input type="text" class="form-control" id="buscar" name="buscar" value="{{ request('buscar') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="estado_spin_off_id" class="form-label">Estado de Desarrollo</label>
                        <select class="form-select" id="estado_spin_off_id" name="estado_spin_off_id">
                            <option value="">-- Todos --</option>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->id }}" {{ request('estado_spin_off_id') == $estado->id ? 'selected' : '' }}>
                                    {{ $estado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrar</button>
                        <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Limpiar</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>Empresa</th>
                            <th>Transferencia Origen</th>
                            <th class="text-center">Estado</th>
                            <th>Líder Emprendedor</th>
                            <th>Fecha Creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($spinOffs as $spinOff)
                        <tr>
                            <td>
                                <a href="{{ route('transferencia.tecnologica.spin_offs.show', $spinOff) }}"><strong>{{ $spinOff->nombre_empresa }}</strong></a>
                                <br><small class="text-muted">{{ $spinOff->ruc ?? 'RUC no especificado' }}</small>
                            </td>
                            <td>
                                @if ($spinOff->transferencia)
                                    <a href="{{ route('transferencia.tecnologica.show', $spinOff->transferencia) }}" title="{{ $spinOff->transferencia->titulo }}">
                                        {{ Str::limit($spinOff->transferencia->titulo, 35) }}
                                    </a>
                                @else
                                    <span class="text-muted">No vinculada</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($spinOff->estado)
                                    <span class="badge {{ $spinOff->estado->color_badge }}">{{ $spinOff->estado->nombre }}</span>
                                @else
                                    <span class="badge bg-secondary">Sin estado</span>
                                @endif
                            </td>
                            <td>{{ $spinOff->liderEmprendedor->nombre_completo ?? 'N/A' }}</td>
                            <td>{{ $spinOff->fecha_creacion->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('transferencia.tecnologica.spin_offs.show', $spinOff) }}" class="btn btn-sm btn-outline-info" title="Ver Detalles"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('transferencia.tecnologica.spin_offs.edit', $spinOff) }}" class="btn btn-sm btn-outline-warning" title="Editar"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('transferencia.tecnologica.spin_offs.destroy', $spinOff) }}" method="POST" onsubmit="return confirm('¿Está seguro que desea eliminar este registro?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <p class="text-muted">No se encontraron registros que coincidan con su búsqueda.</p>
                                <a href="{{ route('transferencia.spin_offs.create') }}" class="btn btn-primary">Crear primer Spin-Off</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                {{ $spinOffs->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
