@php
use Carbon\Carbon;
@endphp

<div>
    <!-- Mensajes Flash -->
    <div id="flash-messages" class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Controles superiores -->
    <div class="controls-section">
        <div class="controls-row">
            <div class="d-flex align-items-center gap-4">
                <button type="button" class="btn btn-primary btn-lg shadow-sm" wire:click="abrirModalCrear" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); border: none; border-radius: 8px; padding: 12px 24px; font-weight: 600; transition: all 0.3s ease;">
                    <i class="fas fa-plus me-2"></i> Nuevo Cumplimiento
                </button>
            </div>
            <div class="search-section-solo">
                <div class="search-container">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Buscar por proyecto, ID, estado..."
                            wire:model.live.debounce.300ms="search">
                        @if($search)
                            <button class="search-clear-btn" type="button" wire:click="limpiarBusqueda">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-number">{{ $estadisticas['total'] ?? 0 }}</div>
                <div class="stats-label">
                    @if($search)
                        Resultados para "{{ Str::limit($search, 15) }}"
                    @else
                        Proyectos en Cumplimiento
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de cumplimientos con filas expandibles -->
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;"></th> <!-- Columna para botón de expansión -->
                    <th style="width: 100px;">
                        <a href="#" wire:click.prevent="sortBy('id_proyecto_subvencionado')">
                            <span>ID Proyecto</span>
                            @if ($sortField === 'id_proyecto_subvencionado')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 200px;">
                        <a href="#" wire:click.prevent="sortBy('proyecto.titulo')">
                            <span>Proyecto</span>
                            @if ($sortField === 'proyecto.titulo')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 200px;">
                        <a href="#" wire:click.prevent="sortBy('titulo')">
                            <span>Título del Cumplimiento</span>
                            @if ($sortField === 'titulo')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 120px;">
                        <a href="#" wire:click.prevent="sortBy('estado')">
                            <span>Estado</span>
                            @if ($sortField === 'estado')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 100px;">
                        <a href="#" wire:click.prevent="sortBy('porcentaje_avance')">
                            <span>% Avance</span>
                            @if ($sortField === 'porcentaje_avance')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 150px;">Informes</th>
                    <th style="width: 160px;" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cumplimientos as $cumplimiento)
                    <!-- Fila principal del cumplimiento -->
                    <tr class="cumplimiento-row">
                        <td>
                            <button type="button" 
                                    class="btn btn-sm btn-outline-secondary expand-btn" 
                                    wire:click="toggleFila({{ $cumplimiento->id }})"
                                    title="Ver informes mensuales">
                                <i class="fas fa-{{ in_array($cumplimiento->id, $filasExpandidas) ? 'chevron-down' : 'chevron-right' }}"></i>
                            </button>
                        </td>
                        <td><span class="badge bg-primary">{{ $cumplimiento->id_proyecto_subvencionado }}</span></td>
                        <td>{{ Str::limit($cumplimiento->proyecto->titulo ?? 'Sin título', 25) }}</td>
                        <td>{{ Str::limit($cumplimiento->titulo ?? '', 30) }}</td>
                        <td>
                            <span class="badge {{ 
                                $cumplimiento->estado === 'Completado' ? 'bg-success' : 
                                ($cumplimiento->estado === 'En Progreso' ? 'bg-primary' : 
                                ($cumplimiento->estado === 'Retrasado' ? 'bg-danger' : 
                                ($cumplimiento->estado === 'En Riesgo' ? 'bg-warning' : 'bg-secondary'))) 
                            }}">
                                {{ $cumplimiento->estado }}
                            </span>
                        </td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar {{ 
                                    $cumplimiento->porcentaje_avance == 100 ? 'bg-success' : 
                                    ($cumplimiento->porcentaje_avance >= 75 ? 'bg-info' : 
                                    ($cumplimiento->porcentaje_avance >= 50 ? 'bg-warning' : 'bg-danger')) 
                                }}" 
                                role="progressbar" 
                                style="width: {{ $cumplimiento->porcentaje_avance }}%"
                                aria-valuenow="{{ $cumplimiento->porcentaje_avance }}" 
                                aria-valuemin="0" 
                                aria-valuemax="100">
                                    {{ $cumplimiento->porcentaje_avance }}%
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $totalInformes = $this->contarInformesCompletados($cumplimiento->id);
                                $totalGastos = $this->calcularTotalGastos($cumplimiento->id);
                            @endphp
                            <div class="informes-summary">
                                <small class="text-muted d-block">
                                    <i class="fas fa-file-alt me-1"></i>{{ $totalInformes }}/12 informes
                                </small>
                                <small class="text-success d-block">
                                    <i class="fas fa-dollar-sign me-1"></i>${{ number_format($totalGastos, 0) }}
                                </small>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary" wire:click="verCumplimiento({{ $cumplimiento->id }})" title="Ver cumplimiento">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-outline-warning" wire:click="editarCumplimiento({{ $cumplimiento->id }})" title="Editar cumplimiento">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-outline-success" wire:click="abrirModalCrearInforme({{ $cumplimiento->id }})" title="Crear informe">
                                    <i class="fas fa-file-plus"></i>
                                </button>
                                <button type="button" class="btn btn-danger" wire:click="confirmarEliminar({{ $cumplimiento->id }})" title="Eliminar cumplimiento">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- FILA EXPANDIDA CORREGIDA: Sin botón verde, solo ícono + -->
                    @if(in_array($cumplimiento->id, $filasExpandidas))
                        <tr class="expanded-row">
                            <td colspan="8">
                                <div class="informes-detalle">
                                    <div class="row align-items-center mb-3">
                                        <div class="col-8">
                                            <h6 class="mb-0">
                                                <i class="fas fa-calendar-alt me-2"></i>
                                                Informes Mensuales - {{ $cumplimiento->titulo }}
                                            </h6>
                                        </div>
                                        <div class="col-4 text-end">
                                            <!-- SOLO ÍCONO + PARA CREAR NUEVO INFORME -->
                                            <button type="button" 
                                                    class="btn btn-success btn-sm rounded-circle"
                                                    wire:click="abrirModalCrearInforme({{ $cumplimiento->id }})"
                                                    title="Crear nuevo informe"
                                                    style="width: 36px; height: 36px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="meses-grid">
                                        @php
                                            $informesMensuales = $this->obtenerInformesPorCumplimiento($cumplimiento->id);
                                        @endphp
                                        
                                        @foreach($informesMensuales as $mesData)
                                            <div class="mes-card {{ $mesData->tiene_informe ? 'mes-completado' : 'mes-pendiente' }}" 
                                                 style="cursor: pointer;" 
                                                 wire:click="abrirModalInforme({{ $cumplimiento->id }}, '{{ $mesData->nombre_mes }}')"
                                                 title="{{ $mesData->tiene_informe ? 'Click para editar informe' : 'Click para agregar informe' }}">
                                                <div class="mes-header">
                                                    <span class="mes-nombre">{{ $mesData->nombre_mes }}</span>
                                                    <div class="mes-actions">
                                                        @if($mesData->tiene_informe)
                                                            <i class="fas fa-edit text-primary me-1" title="Editar informe"></i>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-danger p-0 border-0"
                                                                    style="width: 16px; height: 16px; font-size: 10px;"
                                                                    wire:click.stop="eliminarInforme({{ $mesData->informe->id }})"
                                                                    title="Eliminar informe"
                                                                    onclick="return confirm('¿Está seguro de eliminar este informe?')">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        @else
                                                            <i class="fas fa-plus-circle text-success"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                @if($mesData->tiene_informe)
                                                    <div class="mes-info">
                                                        <div class="gasto-info">
                                                            <small class="text-muted">Gasto:</small>
                                                            <strong class="text-success">${{ number_format($mesData->gasto, 0) }}</strong>
                                                        </div>
                                                        <div class="estado-info">
                                                            <span class="badge badge-sm {{ 
                                                                $mesData->informe->estado === 'Listo' ? 'bg-success' : 
                                                                ($mesData->informe->estado === 'En Progreso' ? 'bg-primary' : 
                                                                ($mesData->informe->estado === 'Enviado' ? 'bg-info' : 'bg-secondary')) 
                                                            }}">
                                                                {{ $mesData->informe->estado }}
                                                            </span>
                                                        </div>
                                                        @if($mesData->fecha_informe)
                                                            <div class="fecha-info">
                                                                <small class="text-muted">
                                                                    {{ Carbon::parse($mesData->fecha_informe)->format('d/m/Y') }}
                                                                </small>
                                                            </div>
                                                        @endif
                                                        <div class="responsable-info">
                                                            <small class="text-muted">
                                                                {{ $mesData->informe->responsable ?: 'Sin responsable' }}
                                                            </small>
                                                        </div>
                                                        <!-- INDICADORES DE ARCHIVOS -->
                                                        <div class="archivos-info mt-2">
                                                            @if($mesData->informe->informes_tecnicos)
                                                                <small class="text-info me-2">
                                                                    <i class="fas fa-file-pdf me-1"></i>Técnico
                                                                </small>
                                                            @endif
                                                            @if($mesData->informe->informes_financieros)
                                                                <small class="text-success">
                                                                    <i class="fas fa-file-invoice-dollar me-1"></i>Financiero
                                                                </small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="mes-info">
                                                        <small class="text-primary">Click para agregar informe</small>
                                                        <div class="gasto-info">
                                                            <strong class="text-muted">$0</strong>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Resumen total -->
                                    <div class="resumen-total mt-3">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stat-box">
                                                    <div class="stat-number">{{ $this->contarInformesCompletados($cumplimiento->id) }}</div>
                                                    <div class="stat-label">Informes Completados</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="stat-box">
                                                    <div class="stat-number">${{ number_format($this->calcularTotalGastos($cumplimiento->id), 0) }}</div>
                                                    <div class="stat-label">Total Gastos</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="stat-box">
                                                    <div class="stat-number">{{ 12 - $this->contarInformesCompletados($cumplimiento->id) }}</div>
                                                    <div class="stat-label">Informes Pendientes</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="empty-state">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <h5>No hay cumplimientos registrados</h5>
                                <p class="text-muted">
                                    @if($search)
                                        No se encontraron resultados para "{{ $search }}"
                                    @else
                                        Comienza agregando tu primer cumplimiento
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    @if($cumplimientos->hasPages())
        <div class="pagination-section">
            <div class="pagination-info">
                <i class="fas fa-info-circle me-2"></i>
                Mostrando {{ $cumplimientos->firstItem() ?? 0 }} al {{ $cumplimientos->lastItem() ?? 0 }}
                de {{ $cumplimientos->total() }} cumplimientos
            </div>
            <div>
                {{ $cumplimientos->links() }}
            </div>
        </div>
    @endif

    <!-- Modal para ver detalles del cumplimiento -->
    @if($showViewModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-clipboard-list"></i> Detalles del Cumplimiento
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalVer"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        @if($selectedCumplimiento)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>ID Cumplimiento</th>
                                        <td>{{ $selectedCumplimiento->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Proyecto</th>
                                        <td>{{ $selectedCumplimiento->proyecto->titulo ?? 'ID: ' . $selectedCumplimiento->id_proyecto_subvencionado }}</td>
                                    </tr>
                                    <tr>
                                        <th>Título del Cumplimiento</th>
                                        <td>{{ $selectedCumplimiento->titulo ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Estado</th>
                                        <td>
                                            <span class="badge {{ $selectedCumplimiento->estado === 'Completado' ? 'bg-success' : 'bg-primary' }}">
                                                {{ $selectedCumplimiento->estado }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Avance</th>
                                        <td>{{ $selectedCumplimiento->porcentaje_avance }}%</td>
                                    </tr>
                                    <tr>
                                        <th>Fecha de Inicio</th>
                                        <td>{{ $selectedCumplimiento->fecha_inicio ? Carbon::parse($selectedCumplimiento->fecha_inicio)->format('d/m/Y') : 'No definida' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Fecha de Vencimiento</th>
                                        <td>{{ $selectedCumplimiento->fecha_vencimiento ? Carbon::parse($selectedCumplimiento->fecha_vencimiento)->format('d/m/Y') : 'No definida' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Fecha de Completado</th>
                                        <td>
                                            @if($selectedCumplimiento->fecha_completado)
                                                <span class="text-success">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    {{ Carbon::parse($selectedCumplimiento->fecha_completado)->format('d/m/Y') }}
                                                </span>
                                            @else
                                                <span class="text-warning">
                                                    <i class="fas fa-clock me-1"></i>
                                                    Sin cumplir
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" wire:click="editarCumplimiento({{ $selectedCumplimiento->id }})">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                            </div>
                        @else
                            <p>No hay información disponible</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL CORREGIDO: Crear/editar cumplimiento - SIN VALIDACIÓN DE AÑO EN EDICIÓN -->
    @if($showCreateModal || $showEditModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-clipboard-list"></i> {{ $showEditModal ? 'Editar Cumplimiento' : 'Nuevo Cumplimiento' }}
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="{{ $showCreateModal ? 'guardarCumplimiento' : 'actualizarCumplimiento' }}">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Proyecto *</label>
                                    <select class="form-select @error('id_proyecto_subvencionado') is-invalid @enderror" 
                                            wire:model.live="id_proyecto_subvencionado" 
                                            required
                                            @if($showEditModal) disabled @endif>
                                        <option value="">Seleccionar proyecto</option>
                                        @if($showCreateModal)
                                            @foreach($proyectosDisponibles as $proyecto)
                                                <option value="{{ $proyecto->id_proyecto }}">{{ $proyecto->titulo }}</option>
                                            @endforeach
                                        @else
                                            <!-- En modo edición, mostrar solo el proyecto actual -->
                                            @if($selectedCumplimiento)
                                                <option value="{{ $selectedCumplimiento->id_proyecto_subvencionado }}" selected>
                                                    {{ $selectedCumplimiento->proyecto->titulo ?? 'ID: ' . $selectedCumplimiento->id_proyecto_subvencionado }}
                                                </option>
                                            @endif
                                        @endif
                                    </select>
                                    @if($showEditModal)
                                        <small class="text-muted">El proyecto no se puede cambiar al editar</small>
                                    @endif
                                    @error('id_proyecto_subvencionado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Título del Cumplimiento *</label>
                                    <input type="text" class="form-control @error('titulo') is-invalid @enderror" wire:model.live="titulo" required>
                                    @error('titulo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Porcentaje de Avance (%) *</label>
                                    <input type="number" class="form-control @error('porcentaje_avance') is-invalid @enderror" wire:model.live="porcentaje_avance" min="0" max="100" required>
                                    @error('porcentaje_avance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Estado *</label>
                                    <select class="form-select @error('estado') is-invalid @enderror" wire:model.live="estado" required>
                                        <option value="">Seleccionar estado</option>
                                        <option value="Pendiente">Pendiente</option>
                                        <option value="En Progreso">En Progreso</option>
                                        <option value="Completado">Completado</option>
                                        <option value="Retrasado">Retrasado</option>
                                        <option value="En Riesgo">En Riesgo</option>
                                    </select>
                                    @error('estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de Inicio</label>
                                    <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" wire:model.live="fecha_inicio">
                                    @error('fecha_inicio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de Vencimiento *</label>
                                    <input type="date" class="form-control @error('fecha_vencimiento') is-invalid @enderror" wire:model.live="fecha_vencimiento" required>
                                    @error('fecha_vencimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de Completado</label>
                                    <input type="date" class="form-control @error('fecha_completado') is-invalid @enderror" wire:model.live="fecha_completado" @if($estado !== 'Completado') disabled @endif>
                                    @error('fecha_completado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Se completa automáticamente al marcar como "Completado"</small>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}">
                                    <i class="fas fa-times"></i> Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> {{ $showEditModal ? 'Actualizar' : 'Guardar' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal para confirmar eliminación -->
    @if($showDeleteModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-exclamation-triangle"></i> Confirmar Eliminación
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalEliminar"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body text-center">
                        @if($selectedCumplimiento)
                            <p>¿Está seguro de que desea eliminar el cumplimiento <strong>{{ $selectedCumplimiento->titulo ?? '' }}</strong> del proyecto <strong>{{ $selectedCumplimiento->proyecto->titulo ?? $selectedCumplimiento->id_proyecto_subvencionado }}</strong>?</p>
                            <p>Esta acción no se puede deshacer.</p>
                        @else
                            <p>No se ha seleccionado ningún cumplimiento.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalEliminar">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <button type="button" class="btn btn-danger" wire:click="eliminarCumplimiento">
                            <i class="fas fa-trash-alt"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL CORREGIDO: Registrar/editar informe CON ARCHIVOS -->
    @if($showInformeModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-{{ $modoEdicionInforme ? 'edit' : 'file-plus' }}"></i> 
                            {{ $modoEdicionInforme ? 'Editar Informe' : 'Registrar Informe' }}
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalInforme">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="guardarInforme">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mes *</label>
                                    <select class="form-select @error('informe_mes') is-invalid @enderror" 
                                            wire:model.live="informe_mes" 
                                            required 
                                            {{ $modoEdicionInforme ? 'disabled' : '' }}>
                                        <option value="">Seleccionar mes</option>
                                        <option value="Enero">Enero</option>
                                        <option value="Febrero">Febrero</option>
                                        <option value="Marzo">Marzo</option>
                                        <option value="Abril">Abril</option>
                                        <option value="Mayo">Mayo</option>
                                        <option value="Junio">Junio</option>
                                        <option value="Julio">Julio</option>
                                        <option value="Agosto">Agosto</option>
                                        <option value="Septiembre">Septiembre</option>
                                        <option value="Octubre">Octubre</option>
                                        <option value="Noviembre">Noviembre</option>
                                        <option value="Diciembre">Diciembre</option>
                                    </select>
                                    @if($modoEdicionInforme)
                                        <small class="text-muted">El mes no se puede cambiar al editar</small>
                                    @endif
                                    @error('informe_mes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Estado *</label>
                                    <select class="form-select @error('informe_estado') is-invalid @enderror" 
                                            wire:model.live="informe_estado" required>
                                        <option value="">Seleccionar estado</option>
                                        <option value="Borrador">Borrador</option>
                                        <option value="En Progreso">En Progreso</option>
                                        <option value="Listo">Listo</option>
                                        <option value="Enviado">Enviado</option>
                                    </select>
                                    @error('informe_estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Responsable</label>
                                    <input type="text" 
                                           class="form-control @error('informe_responsable') is-invalid @enderror" 
                                           wire:model.live="informe_responsable">
                                    @error('informe_responsable')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gasto ($)</label>
                                    <input type="number" 
                                           step="0.01" 
                                           class="form-control @error('informe_gasto') is-invalid @enderror" 
                                           wire:model.live="informe_gasto" 
                                           min="0">
                                    @error('informe_gasto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha del Informe</label>
                                    <input type="date" 
                                           class="form-control @error('informe_fecha') is-invalid @enderror" 
                                           wire:model.live="informe_fecha">
                                    @error('informe_fecha')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- NUEVOS CAMPOS DE ARCHIVOS -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Documento Técnico (PDF)</label>
                                    <input type="file" 
                                           class="form-control @error('informe_tecnicos') is-invalid @enderror" 
                                           wire:model="informe_tecnicos" 
                                           accept="application/pdf">
                                    @error('informe_tecnicos')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($informe_tecnicos && is_object($informe_tecnicos))
                                        <small class="text-success">
                                            <i class="fas fa-check me-1"></i>{{ $informe_tecnicos->getClientOriginalName() }}
                                        </small>
                                    @endif
                                    @if($modoEdicionInforme && $informeEditandoId)
                                        @php
                                            $infoArchivos = $this->obtenerInfoArchivos($informeEditandoId);
                                        @endphp
                                        @if($infoArchivos && $infoArchivos->tiene_tecnico)
                                            <small class="text-info d-block">
                                                <i class="fas fa-file-pdf me-1"></i>Archivo actual: Documento técnico cargado
                                            </small>
                                        @endif
                                    @endif
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Anexo Financiero (PDF)</label>
                                    <input type="file" 
                                           class="form-control @error('informe_financieros') is-invalid @enderror" 
                                           wire:model="informe_financieros" 
                                           accept="application/pdf">
                                    @error('informe_financieros')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($informe_financieros && is_object($informe_financieros))
                                        <small class="text-success">
                                            <i class="fas fa-check me-1"></i>{{ $informe_financieros->getClientOriginalName() }}
                                        </small>
                                    @endif
                                    @if($modoEdicionInforme && $informeEditandoId)
                                        @php
                                            $infoArchivos = $this->obtenerInfoArchivos($informeEditandoId);
                                        @endphp
                                        @if($infoArchivos && $infoArchivos->tiene_financiero)
                                            <small class="text-info d-block">
                                                <i class="fas fa-file-invoice-dollar me-1"></i>Archivo actual: Anexo financiero cargado
                                            </small>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Comentarios</label>
                                <textarea class="form-control @error('informe_comentarios') is-invalid @enderror" 
                                          wire:model.live="informe_comentarios" 
                                          rows="3"></textarea>
                                @error('informe_comentarios')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" wire:click="cerrarModalInforme">
                                    <i class="fas fa-times"></i> Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> 
                                    {{ $modoEdicionInforme ? 'Actualizar Informe' : 'Guardar Informe' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
/* Estilos base del modal */
.livewire-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1050;
    overflow-y: auto;
    padding: 1rem;
}

.modal-dialog {
    max-width: 500px;
    width: 100%;
    margin: 0;
    display: flex;
    align-items: center;
    min-height: 100%;
}

.modal-dialog.modal-lg {
    max-width: 800px;
}

.modal-content {
    width: 100%;
    background: white;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    max-height: 90vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.modal-header {
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}

.modal-header.bg-danger {
    background: #dc3545;
    color: white;
}

.modal-title {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-body {
    padding: 1.5rem;
    overflow-y: auto;
    flex: 1;
}

.modal-footer {
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-top: 1px solid #dee2e6;
    display: flex;
    gap: 0.5rem;
    justify-content: flex-end;
    flex-shrink: 0;
}

.btn-close-custom {
    background: none;
    border: none;
    font-size: 1.2rem;
    color: #6c757d;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 4px;
    transition: all 0.2s;
}

.btn-close-custom:hover {
    background: rgba(0, 0, 0, 0.1);
    color: #000;
}

.bg-danger .btn-close-custom {
    color: white;
}

.bg-danger .btn-close-custom:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* Estilos para filas expandibles */
.expand-btn {
    border-radius: 50%;
    width: 32px;
    height: 32px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.expand-btn:hover {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.expanded-row {
    background-color: #f8f9fa;
}

.informes-detalle {
    padding: 20px;
    border-left: 4px solid #007bff;
}

/* Grid de meses */
.meses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.mes-card {
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.mes-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border-color: #007bff;
}

.mes-card.mes-completado {
    border-color: #28a745;
    background: linear-gradient(135deg, #d4edda 0%, #f8fff9 100%);
    position: relative;
}

.mes-card.mes-completado::before {
    content: '';
    position: absolute;
    top: -2px;
    right: -2px;
    width: 8px;
    height: 8px;
    background: #007bff;
    border-radius: 50%;
    border: 2px solid white;
}

.mes-card.mes-completado:hover {
    border-color: #1e7e34;
}

.mes-card.mes-pendiente {
    border-color: #ffc107;
    background: linear-gradient(135deg, #fff3cd 0%, #fffbf0 100%);
}

.mes-card.mes-pendiente:hover {
    border-color: #e0a800;
}

.mes-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    font-weight: 600;
    font-size: 0.9rem;
}

.mes-nombre {
    color: #495057;
}

.mes-actions {
    display: flex;
    align-items: center;
    gap: 5px;
}

.mes-actions button {
    transition: all 0.2s ease;
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.mes-actions button:hover {
    background: #dc3545;
    color: white;
    transform: scale(1.2);
}

.mes-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.gasto-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.estado-info {
    margin-top: 5px;
}

.fecha-info {
    margin-top: 5px;
}

.responsable-info {
    margin-top: 5px;
    font-style: italic;
}

.responsable-info small {
    font-size: 0.7rem;
}

.badge-sm {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Indicadores de archivos en las tarjetas de mes */
.archivos-info {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
    padding-top: 0.5rem;
}

.archivos-info small {
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.2rem 0.4rem;
    border-radius: 0.25rem;
    background: rgba(255, 255, 255, 0.8);
}

/* Mejorar la info de archivos existentes en el modal */
.text-info.d-block {
    margin-top: 0.25rem;
    padding: 0.25rem 0.5rem;
    background-color: rgba(23, 162, 184, 0.1);
    border-radius: 0.25rem;
    border-left: 3px solid #17a2b8;
}

/* Botón circular + para crear informe */
.btn-success.rounded-circle {
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
}

.btn-success.rounded-circle:hover {
    transform: scale(1.1) translateY(-1px);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
}

/* Resumen total */
.resumen-total {
    background: white;
    border-radius: 8px;
    padding: 20px;
    border: 1px solid #e9ecef;
}

.stat-box {
    text-align: center;
    padding: 15px;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #007bff;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.85rem;
    color: #6c757d;
    font-weight: 500;
}

/* Resumen de informes en tabla principal */
.informes-summary {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

/* Tabla principal */
.table th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    padding: 0.75rem 0.5rem;
}

.table td {
    padding: 0.75rem 0.5rem;
    vertical-align: middle;
}

.cumplimiento-row:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

.progress {
    background-color: #e9ecef;
    border-radius: 4px;
}

.progress-bar {
    font-size: 0.75rem;
    font-weight: 600;
    line-height: 20px;
}

.empty-state {
    padding: 3rem 1rem;
    text-align: center;
}

.empty-state i {
    opacity: 0.5;
}

.empty-state h5 {
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #adb5bd;
    margin-bottom: 0;
}

/* Campo deshabilitado en modo edición */
.form-select:disabled {
    background-color: #f8f9fa;
    opacity: 0.7;
}

/* Responsive */
@media (max-width: 768px) {
    .modal-dialog {
        max-width: 95vw;
        padding: 0.5rem;
    }
    
    .meses-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    .mes-card {
        padding: 10px;
    }
    
    .informes-detalle {
        padding: 15px;
    }
    
    .resumen-total {
        padding: 15px;
    }
    
    .stat-box {
        padding: 10px;
        margin-bottom: 10px;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .mes-actions {
        flex-direction: column;
        gap: 2px;
    }
    
    .mes-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .btn-success.rounded-circle {
        width: 32px;
        height: 32px;
        font-size: 0.9rem;
    }
    
    .archivos-info {
        gap: 0.25rem;
    }
    
    .archivos-info small {
        font-size: 0.65rem;
        padding: 0.15rem 0.3rem;
    }
}

@media (max-width: 576px) {
    .expand-btn {
        width: 28px;
        height: 28px;
    }
    
    .mes-header {
        font-size: 0.8rem;
    }
    
    .stat-number {
        font-size: 1.2rem;
    }
    
    .stat-label {
        font-size: 0.75rem;
    }
}

/* Animaciones */
.mes-card {
    animation: fadeInUp 0.3s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.expanded-row {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        max-height: 0;
    }
    to {
        opacity: 1;
        max-height: 500px;
    }
}

/* Hover en las tarjetas de mes */
.mes-card:hover .mes-actions i {
    transform: scale(1.1);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('livewire:initialized', () => {
    // Auto-hide flash messages después de 5 segundos
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if (alert.querySelector('.btn-close')) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        });
    }, 5000);

    // Cerrar modales con tecla Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            // Verificar si hay modales abiertos y cerrarlos
            if (document.querySelector('.modal-overlay')) {
                @this.call('cerrarModalCrear');
                @this.call('cerrarModalEditar');
                @this.call('cerrarModalVer');
                @this.call('cerrarModalEliminar');
            }
        }
    });

    // Cerrar modales al hacer clic en el overlay (fondo)
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal-overlay')) {
            @this.call('cerrarModalCrear');
            @this.call('cerrarModalEditar');
            @this.call('cerrarModalVer');
            @this.call('cerrarModalEliminar');
        }
    });

    // Manejo del checkbox "Solo activas" - CORREGIDO
    const soloActivasCheckbox = document.getElementById('soloActivas');
    if (soloActivasCheckbox) {
        soloActivasCheckbox.addEventListener('change', function() {
            console.log('Checkbox "Solo activas" cambiado:', this.checked);
            
            // Llamar al método de Livewire para filtrar
            if (this.checked) {
                @this.set('filtroEstado', 'Activo');
                @this.set('soloActivas', true);
            } else {
                @this.set('filtroEstado', '');
                @this.set('soloActivas', false);
            }
            
            // Forzar actualización de la vista
            @this.call('$refresh');
        });
    }

    // Manejo de filtros en tiempo real
    document.addEventListener('change', (e) => {
        // Si es un select de filtro
        if (e.target.matches('select[wire\\:model\\.live]')) {
            console.log('Filtro cambiado:', e.target.value);
        }
        
        // Si es un input de monto
        if (e.target.matches('input[wire\\:model\\.live*="Monto"]')) {
            console.log('Monto filtro cambiado:', e.target.value);
        }
    });

    // Limpiar filtros - mejorado
    window.limpiarTodosFiltros = function() {
        // Resetear todos los filtros
        @this.set('filtroEstado', '');
        @this.set('filtroEntidad', '');
        @this.set('filtroMontoMin', '');
        @this.set('filtroMontoMax', '');
        @this.set('soloActivas', false);
        @this.set('search', '');
        
        // Resetear visualmente los elementos
        const soloActivasCheckbox = document.getElementById('soloActivas');
        if (soloActivasCheckbox) {
            soloActivasCheckbox.checked = false;
        }
        
        // Resetear selects
        document.querySelectorAll('select[wire\\:model\\.live]').forEach(select => {
            select.selectedIndex = 0;
        });
        
        // Resetear inputs
        document.querySelectorAll('input[wire\\:model\\.live]').forEach(input => {
            if (input.type === 'number') {
                input.value = '';
            } else if (input.type === 'text') {
                input.value = '';
            }
        });
        
        // Refrescar componente
        @this.call('$refresh');
        
        console.log('Todos los filtros han sido limpiados');
    };

    // Confirmar eliminación con doble clic
    let deleteClicks = 0;
    let deleteTimeout = null;
    
    document.addEventListener('click', (e) => {
        if (e.target.closest('.btn-action.delete')) {
            deleteClicks++;
            if (deleteClicks === 1) {
                deleteTimeout = setTimeout(() => {
                    deleteClicks = 0;
                }, 2000);
            } else if (deleteClicks === 2) {
                clearTimeout(deleteTimeout);
                deleteClicks = 0;
                // El clic ya ejecutará la función wire:click
            }
        }
    });

    // Animación suave para elementos que aparecen
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });

    // Observar elementos animables
    document.querySelectorAll('.kpi-card, .table-section, .filters-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });

    // Efectos hover mejorados para botones
    document.querySelectorAll('.btn-action').forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px) scale(1.05)';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Validación en tiempo real para formularios
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });

    // Formateo automático de montos
    document.querySelectorAll('input[wire\\:model*="monto"]').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                const value = parseFloat(this.value);
                if (!isNaN(value)) {
                    this.value = value.toFixed(2);
                }
            }
        });
    });

    // Tooltips mejorados
    document.querySelectorAll('[title]').forEach(element => {
        element.addEventListener('mouseenter', function(e) {
            if (!this.querySelector('.custom-tooltip')) {
                const tooltip = document.createElement('div');
                tooltip.className = 'custom-tooltip';
                tooltip.textContent = this.getAttribute('title');
                tooltip.style.cssText = `
                    position: absolute;
                    background: #1f2937;
                    color: white;
                    padding: 0.5rem 0.75rem;
                    border-radius: 6px;
                    font-size: 0.75rem;
                    z-index: 9999;
                    pointer-events: none;
                    opacity: 0;
                    transition: opacity 0.2s ease;
                    white-space: nowrap;
                `;
                
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
                tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
                
                setTimeout(() => tooltip.style.opacity = '1', 10);
                
                this.addEventListener('mouseleave', () => {
                    tooltip.style.opacity = '0';
                    setTimeout(() => tooltip.remove(), 200);
                }, { once: true });
            }
        });
    });

    // Manejo de mensajes flash mejorado
    Livewire.on('error', (message) => {
        showNotification('danger', message);
    });

    Livewire.on('success', (message) => {
        showNotification('success', message);
    });

    // Listener para eventos de Livewire
    Livewire.on('filtroAplicado', (data) => {
        console.log('Filtro aplicado:', data);
        
        // Mostrar feedback visual
        const filterCard = document.querySelector('.filters-card');
        if (filterCard) {
            filterCard.style.transform = 'scale(1.02)';
            setTimeout(() => {
                filterCard.style.transform = 'scale(1)';
            }, 200);
        }
    });

    console.log('🚀 Subvenciones: Sistema de gestión cargado correctamente');
    console.log('✅ Filtro "Solo activas" configurado y funcional');
});

// Función para mostrar notificaciones personalizadas
window.showNotification = function(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    `;
    
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
};

// Función global para limpiar búsqueda
window.limpiarBusqueda = function() {
    @this.set('search', '');
    @this.call('limpiarFiltros');
    console.log('Búsqueda limpiada');
};
</script>
@endpush