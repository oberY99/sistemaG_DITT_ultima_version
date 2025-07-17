<div class="card card-dashboard">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list mr-2"></i> Detalle de Proyectos</h5>
        <span class="badge badge-primary badge-pill">{{ $proyectos->total() }} resultados</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Escuela</th>
                        <th>Estado</th>
                        <th>Fase</th>
                        <th>Asesor</th>
                        <th>Presupuesto</th>
                        <th>Fechas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proyectos as $proyecto)
                    <tr>
                        <td><strong>{{ $proyecto->codigo }}</strong></td>
                        <td title="{{ $proyecto->titulo }}">{{ Str::limit($proyecto->titulo, 40) }}</td>
                        <td>{{ optional($proyecto->escuela)->nombre }}</td>
                        <td>
                            @php
                                $estadoClass = 'secondary';
                                if ($proyecto->estadoProyecto) {
                                    $estado = strtolower($proyecto->estadoProyecto->nombre);
                                    if (strpos($estado, 'inici') !== false) $estadoClass = 'iniciado';
                                    elseif (strpos($estado, 'proces') !== false) $estadoClass = 'proceso';
                                    elseif (strpos($estado, 'final') !== false || strpos($estado, 'complet') !== false) $estadoClass = 'finalizado';
                                    elseif (strpos($estado, 'cancel') !== false) $estadoClass = 'cancelado';
                                    elseif (strpos($estado, 'suspend') !== false) $estadoClass = 'suspendido';
                                }
                            @endphp
                            <span class="badge badge-{{ $estadoClass }} badge-pill">
                                {{ optional($proyecto->estadoProyecto)->nombre }}
                            </span>
                        </td>
                        <td>{{ optional($proyecto->fase)->nombre }}</td>
                        <td>{{ optional($proyecto->asesor)->nombres }} {{ optional($proyecto->asesor)->apellido_paterno }}</td>
                        <td>S/ {{ number_format($proyecto->presupuesto, 2) }}</td>
                        <td>
                            <small>
                                <i class="far fa-calendar-alt mr-1"></i> Inicio: {{ $proyecto->fecha_inicio ? date('d/m/Y', strtotime($proyecto->fecha_inicio)) : 'N/A' }}<br>
                                <i class="far fa-calendar-check mr-1"></i> Fin: {{ $proyecto->fecha_fin ? date('d/m/Y', strtotime($proyecto->fecha_fin)) : 'N/A' }}
                            </small>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('proyectos.show', $proyecto->id_proyecto) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                    <i class="far fa-eye"></i>
                                </a>
                                @if (auth()->user()->can('editar proyectos') || auth()->user()->can('editar todos los proyectos'))
                                <a href="{{ route('proyectos.edit', $proyecto->id_proyecto) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="far fa-edit"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle mr-2"></i> No se encontraron proyectos con los filtros seleccionados
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $proyectos->appends(request()->except('page'))->links() }}
        </div>
    </div>
</div>
