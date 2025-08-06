<div>
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-chart-line text-info me-2"></i>
                Niveles TRL (Technology Readiness Level)
            </h4>
            <p class="text-muted mb-0">Evaluación y seguimiento de la madurez tecnológica</p>
        </div>
        <button type="button" class="btn btn-info" wire:click="nuevaEvaluacion">
            <i class="fas fa-plus me-2"></i>Nueva Evaluación
        </button>
    </div>

    {{-- Estadísticas TRL --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ $estadisticasTrl['total_transferencias'] }}</h5>
                            <p class="card-text">Total Transferencias</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exchange-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ $estadisticasTrl['promedio_trl'] }}</h5>
                            <p class="card-text">Promedio TRL</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chart-bar fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ $estadisticasTrl['evaluaciones_pendientes'] }}</h5>
                            <p class="card-text">Evaluaciones Pendientes</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ $estadisticasTrl['evaluaciones_mes'] }}</h5>
                            <p class="card-text">Evaluaciones este Mes</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Distribución por Nivel TRL --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Distribución por Nivel TRL
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($estadisticasTrl['distribucion'] as $nivel => $cantidad)
                            <div class="col-md-4 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <span class="badge bg-primary fs-6">TRL {{ $nivel }}</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ $estadisticasTrl['total_transferencias'] > 0 ? ($cantidad / $estadisticasTrl['total_transferencias']) * 100 : 0 }}%">
                                                {{ $cantidad }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-layer-group me-2"></i>Rangos TRL
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">TRL Bajo (1-3)</span>
                            <span class="badge bg-danger">{{ $estadisticasTrl['trl_bajo'] }}</span>
                        </div>
                        <div class="progress mt-1" style="height: 8px;">
                            <div class="progress-bar bg-danger" role="progressbar" 
                                 style="width: {{ $estadisticasTrl['total_transferencias'] > 0 ? ($estadisticasTrl['trl_bajo'] / $estadisticasTrl['total_transferencias']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">TRL Medio (4-6)</span>
                            <span class="badge bg-warning">{{ $estadisticasTrl['trl_medio'] }}</span>
                        </div>
                        <div class="progress mt-1" style="height: 8px;">
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: {{ $estadisticasTrl['total_transferencias'] > 0 ? ($estadisticasTrl['trl_medio'] / $estadisticasTrl['total_transferencias']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">TRL Alto (7-9)</span>
                            <span class="badge bg-success">{{ $estadisticasTrl['trl_alto'] }}</span>
                        </div>
                        <div class="progress mt-1" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $estadisticasTrl['total_transferencias'] > 0 ? ($estadisticasTrl['trl_alto'] / $estadisticasTrl['total_transferencias']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Buscar</label>
                    <input type="text" class="form-control" wire:model.live="buscar" 
                           placeholder="Buscar por título de transferencia...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filtrar por Nivel TRL</label>
                    <select class="form-select" wire:model.live="filtroNivel">
                        <option value="">Todos los niveles</option>
                        @foreach($nivelesTrl as $nivel)
                            <option value="{{ $nivel->nivel }}">TRL {{ $nivel->nivel }} - {{ $nivel->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary" wire:click="limpiarFiltros">
                        <i class="fas fa-times me-1"></i>Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de evaluaciones --}}
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fas fa-list me-2"></i>Evaluaciones TRL Recientes
            </h6>
        </div>
        <div class="card-body">
            @if($evaluacionesRecientes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Transferencia</th>
                                <th>Evaluador</th>
                                <th>Nivel TRL</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($evaluacionesRecientes as $evaluacion)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $evaluacion->transferencia->titulo }}</div>
                                        <small class="text-muted">
                                            {{ Str::limit($evaluacion->justificacion, 80) }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($evaluacion->evaluador)
                                            <div>{{ $evaluacion->evaluador->name }}</div>
                                            <small class="text-muted">{{ $evaluacion->evaluador->email }}</small>
                                        @else
                                            <span class="text-muted">No disponible</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($evaluacion->nivel_trl_anterior)
                                                <span class="badge bg-secondary me-2">
                                                    TRL {{ $evaluacion->nivel_trl_anterior }}
                                                </span>
                                                <i class="fas fa-arrow-right me-2 text-muted"></i>
                                            @endif
                                            <span class="badge bg-primary">
                                                TRL {{ $evaluacion->nivel_trl_actual }}
                                            </span>
                                        </div>
                                        <div class="small text-muted mt-1">
                                            {{ $evaluacion->avance_trl }}
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $evaluacion->fecha_evaluacion->format('d/m/Y') }}</div>
                                        @if($evaluacion->proxima_evaluacion)
                                            <small class="text-muted">
                                                Próxima: {{ $evaluacion->proxima_evaluacion->format('d/m/Y') }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $evaluacion->estado_badge }}">
                                            {{ $evaluacion->estado_texto }}
                                        </span>
                                        @if($evaluacion->aprobado && $evaluacion->fecha_aprobacion)
                                            <div class="small text-muted">
                                                {{ $evaluacion->fecha_aprobacion->format('d/m/Y H:i') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if(!$evaluacion->aprobado)
                                                <button type="button" class="btn btn-sm btn-outline-success" 
                                                        wire:click="aprobarEvaluacion({{ $evaluacion->id_evaluacion_trl }})"
                                                        title="Aprobar evaluación">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        wire:click="rechazarEvaluacion({{ $evaluacion->id_evaluacion_trl }})"
                                                        title="Rechazar evaluación">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-outline-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalDetalleEvaluacion{{ $evaluacion->id_evaluacion_trl }}"
                                                    title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>

                                        {{-- Modal de detalles --}}
                                        <div class="modal fade" id="modalDetalleEvaluacion{{ $evaluacion->id_evaluacion_trl }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            <i class="fas fa-chart-line me-2"></i>
                                                            Detalles de Evaluación TRL
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6>Información General</h6>
                                                                <p><strong>Transferencia:</strong> {{ $evaluacion->transferencia->titulo }}</p>
                                                                <p><strong>Evaluador:</strong> {{ $evaluacion->evaluador->name ?? 'No disponible' }}</p>
                                                                <p><strong>Fecha:</strong> {{ $evaluacion->fecha_evaluacion->format('d/m/Y') }}</p>
                                                                <p><strong>Estado:</strong> 
                                                                    <span class="badge bg-{{ $evaluacion->estado_badge }}">
                                                                        {{ $evaluacion->estado_texto }}
                                                                    </span>
                                                                </p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>Nivel TRL</h6>
                                                                <div class="d-flex align-items-center mb-2">
                                                                    @if($evaluacion->nivel_trl_anterior)
                                                                        <span class="badge bg-secondary me-2">
                                                                            Anterior: TRL {{ $evaluacion->nivel_trl_anterior }}
                                                                        </span>
                                                                        <i class="fas fa-arrow-right me-2"></i>
                                                                    @endif
                                                                    <span class="badge bg-primary">
                                                                        Actual: TRL {{ $evaluacion->nivel_trl_actual }}
                                                                    </span>
                                                                </div>
                                                                <p><strong>Avance:</strong> {{ $evaluacion->avance_trl }}</p>
                                                                @if($evaluacion->proxima_evaluacion)
                                                                    <p><strong>Próxima evaluación:</strong> {{ $evaluacion->proxima_evaluacion->format('d/m/Y') }}</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        
                                                        <hr>
                                                        
                                                        <div class="mb-3">
                                                            <h6>Justificación</h6>
                                                            <p>{{ $evaluacion->justificacion }}</p>
                                                        </div>

                                                        @if($evaluacion->evidencias && count($evaluacion->evidencias) > 0)
                                                            <div class="mb-3">
                                                                <h6>Evidencias</h6>
                                                                <ul>
                                                                    @foreach($evaluacion->evidencias as $evidencia)
                                                                        <li>{{ $evidencia }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif

                                                        @if($evaluacion->observaciones)
                                                            <div class="mb-3">
                                                                <h6>Observaciones</h6>
                                                                <p>{{ $evaluacion->observaciones }}</p>
                                                            </div>
                                                        @endif

                                                        @if($evaluacion->recomendaciones)
                                                            <div class="mb-3">
                                                                <h6>Recomendaciones</h6>
                                                                <p>{{ $evaluacion->recomendaciones }}</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            Cerrar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $evaluacionesRecientes->firstItem() }} a {{ $evaluacionesRecientes->lastItem() }} 
                        de {{ $evaluacionesRecientes->total() }} resultados
                    </div>
                    {{ $evaluacionesRecientes->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No se encontraron evaluaciones TRL</h5>
                    <p class="text-muted">
                        @if($buscar || $filtroNivel)
                            Intenta ajustar los filtros de búsqueda.
                        @else
                            Comienza creando una nueva evaluación TRL.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal de nueva evaluación --}}
    @if($mostrarModalEvaluacion)
        <div class="modal fade show" style="display: block;" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-chart-line me-2"></i>
                            Nueva Evaluación TRL
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalEvaluacion"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="guardarEvaluacion">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Transferencia Tecnológica <span class="text-danger">*</span></label>
                                    <select class="form-select @error('transferencia_id') is-invalid @enderror" 
                                            wire:model="transferencia_id">
                                        <option value="">Seleccionar transferencia...</option>
                                        @foreach($transferenciasDisponibles as $transferencia)
                                            <option value="{{ $transferencia->id_transferencia }}">
                                                {{ $transferencia->titulo }} (TRL Actual: {{ $transferencia->nivel_trl }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('transferencia_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nivel TRL Anterior</label>
                                    <select class="form-select" wire:model="nivel_trl_anterior" disabled>
                                        <option value="">No aplica (evaluación inicial)</option>
                                        @foreach($nivelesTrl as $nivel)
                                            <option value="{{ $nivel->nivel }}">
                                                TRL {{ $nivel->nivel }} - {{ $nivel->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nivel TRL Actual <span class="text-danger">*</span></label>
                                    <select class="form-select @error('nivel_trl_actual') is-invalid @enderror" 
                                            wire:model="nivel_trl_actual">
                                        @foreach($nivelesTrl as $nivel)
                                            <option value="{{ $nivel->nivel }}">
                                                TRL {{ $nivel->nivel }} - {{ $nivel->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('nivel_trl_actual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Justificación <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('justificacion') is-invalid @enderror" 
                                              wire:model="justificacion" rows="4" 
                                              placeholder="Justificación detallada del nivel TRL asignado (mínimo 50 caracteres)"></textarea>
                                    @error('justificacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Mínimo 50 caracteres</div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Evidencias</label>
                                    <input type="text" class="form-control @error('evidencias_input') is-invalid @enderror" 
                                           wire:model="evidencias_input" 
                                           placeholder="Separar evidencias por comas">
                                    @error('evidencias_input') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Separar las evidencias con comas</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Observaciones</label>
                                    <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                              wire:model="observaciones" rows="3" 
                                              placeholder="Observaciones adicionales"></textarea>
                                    @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Recomendaciones</label>
                                    <textarea class="form-control @error('recomendaciones') is-invalid @enderror" 
                                              wire:model="recomendaciones" rows="3" 
                                              placeholder="Recomendaciones para mejorar el TRL"></textarea>
                                    @error('recomendaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Próxima Evaluación</label>
                                    <input type="date" class="form-control @error('proxima_evaluacion') is-invalid @enderror" 
                                           wire:model="proxima_evaluacion" min="{{ now()->addDay()->toDateString() }}">
                                    @error('proxima_evaluacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalEvaluacion">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </button>
                        <button type="button" class="btn btn-info" wire:click="guardarEvaluacion">
                            <i class="fas fa-save me-2"></i>Guardar Evaluación
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif
</div>
