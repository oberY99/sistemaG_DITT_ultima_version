@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="card-title">Proyectos con Potencial de Innovación</h4>
                            <p class="card-subtitle mb-0">Todos los proyectos registrados en el sistema</p>
                        </div>
                        <a href="{{ route('proyectos.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nuevo Proyecto
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>CÓDIGO</th>
                                    <th>PROYECTO</th>
                                    <th>ESCUELA</th>
                                    <th>DOCENTE</th>
                                    <th>FECHA</th>
                                    <th>ESTADO</th>
                                    <th>ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($proyectos as $proyecto)
                                    <tr>
                                        <td>
                                            <span class="badge badge-info">{{ $proyecto->codigo }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $proyecto->titulo }}</strong>
                                            @if($proyecto->nombre_comercial)
                                                <br><small class="text-muted">{{ $proyecto->nombre_comercial }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $proyecto->escuela ? $proyecto->escuela->abreviatura : 'N/A' }}</td>
                                        <td>{{ $proyecto->asesor ? $proyecto->asesor->nombres : 'Sin asesor' }}</td>
                                        <td>{{ $proyecto->fecha_inicio ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>
                                            <span class="badge badge-success">{{ $proyecto->estadoProyecto ? $proyecto->estadoProyecto->nombre : 'No definido' }}</span>
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-info" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('proyectos.equipo', $proyecto) }}" class="btn btn-sm btn-success" title="Ver Equipo">
                                                <i class="fas fa-users"></i>
                                            </a>
                                            <a href="{{ route('proyectos.presupuesto', $proyecto) }}" class="btn btn-sm btn-primary" title="Ver Presupuesto">
                                                <i class="fas fa-dollar-sign"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No hay proyectos registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end">
                        <p class="text-muted">Mostrando {{ $proyectos->count() }} de {{ $proyectos->count() }} proyectos</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
