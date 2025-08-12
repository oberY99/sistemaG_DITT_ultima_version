@php
use Carbon\Carbon;
@endphp

<div>
    <!-- Mensajes Flash -->
     <!-- Mensajes Flash GLOBALES - Aumentar z-index -->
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
                <!-- BOTÓN MEJORADO CON COLOR -->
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

    <!-- Tabla de cumplimientos ACTUALIZADA -->
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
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
                    <!-- NUEVAS COLUMNAS DE FECHAS -->
                    <th style="width: 180px;">
                        <a href="#" wire:click.prevent="sortBy('fecha_inicio')">
                            <span>Fecha Inicio</span>
                            @if ($sortField === 'fecha_inicio')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 180px;">
                        <a href="#" wire:click.prevent="sortBy('fecha_vencimiento')">
                            <span>Fecha Vencimiento</span>
                            @if ($sortField === 'fecha_vencimiento')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 180px;">
                        <a href="#" wire:click.prevent="sortBy('fecha_completado')">
                            <span>Fecha Completado</span>
                            @if ($sortField === 'fecha_completado')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 160px;" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cumplimientos as $cumplimiento)
                    <tr>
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
                        <!-- NUEVAS COLUMNAS DE FECHAS -->
                        <td>
                            @if($cumplimiento->fecha_inicio)
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    {{ Carbon::parse($cumplimiento->fecha_inicio)->format('d/m/Y') }}
                                </small>
                            @else
                                <small class="text-muted">No definida</small>
                            @endif
                        </td>
                        <td>
                            @if($cumplimiento->fecha_vencimiento)
                                <small class="{{ Carbon::parse($cumplimiento->fecha_vencimiento)->isPast() && $cumplimiento->estado !== 'Completado' ? 'text-danger' : 'text-muted' }}">
                                    <i class="fas fa-calendar-times me-1"></i>
                                    {{ Carbon::parse($cumplimiento->fecha_vencimiento)->format('d/m/Y') }}
                                </small>
                            @else
                                <small class="text-muted">No definida</small>
                            @endif
                        </td>
                        <td>
                            @if($cumplimiento->fecha_completado)
                                <small class="text-success">
                                    <i class="fas fa-check-circle me-1"></i>
                                    {{ Carbon::parse($cumplimiento->fecha_completado)->format('d/m/Y') }}
                                </small>
                            @else
                                <small class="text-warning">
                                    <i class="fas fa-clock me-1"></i>
                                    Sin cumplir
                                </small>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary" wire:click="verCumplimiento({{ $cumplimiento->id }})" title="Ver cumplimiento">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-outline-warning" wire:click="editarCumplimiento({{ $cumplimiento->id }})" title="Editar cumplimiento">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-danger" wire:click="confirmarEliminar({{ $cumplimiento->id }})" title="Eliminar cumplimiento">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4">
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

    <!-- Modal para ver detalles del cumplimiento ACTUALIZADO -->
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
                                    <!-- NUEVAS FILAS DE FECHAS -->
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

    <!-- Modal para crear/editar cumplimiento ACTUALIZADO -->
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
                                    <select class="form-select @error('id_proyecto_subvencionado') is-invalid @enderror" wire:model.live="id_proyecto_subvencionado" required>
                                        <option value="">Seleccionar proyecto</option>
                                        @foreach($proyectosDisponibles as $proyecto)
                                            <option value="{{ $proyecto->id_proyecto }}">{{ $proyecto->titulo }}</option>
                                        @endforeach
                                    </select>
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

                            <!-- NUEVAS FECHAS EN FORMULARIO -->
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
</div>

@push('styles')
<style>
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

.btn-secondary, .btn-primary, .btn-danger {
    padding: 0.5rem 1rem;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border: none;
}

.btn-secondary:hover {
    background: #545b62;
}

.btn-primary {
    background: #0d6efd;
    color: white;
    border: none;
}

.btn-primary:hover {
    background: #0b5ed7;
}

.btn-danger {
    background: #dc3545;
    color: white;
    border: none;
}

.btn-danger:hover {
    background: #bb2d3b;
}

/* Estilos para la tabla */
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

/* Estilos para el botón principal */
.btn-primary.btn-lg:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .modal-dialog {
        max-width: 95vw;
        padding: 0.5rem;
    }
    .modal-content {
        max-height: 95vh;
    }
    .modal-header, .modal-body, .modal-footer {
        padding: 1rem;
    }
    .table-responsive {
        font-size: 0.875rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('livewire:initialized', () => {
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (@json($showCreateModal)) @this.call('cerrarModalCrear');
            if (@json($showEditModal)) @this.call('cerrarModalEditar');
            if (@json($showViewModal)) @this.call('cerrarModalVer');
            if (@json($showDeleteModal)) @this.call('cerrarModalEliminar');
        }
    });

    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('livewire-modal-overlay')) {
            if (@json($showCreateModal)) @this.call('cerrarModalCrear');
            if (@json($showEditModal)) @this.call('cerrarModalEditar');
            if (@json($showViewModal)) @this.call('cerrarModalVer');
            if (@json($showDeleteModal)) @this.call('cerrarModalEliminar');
        }
    });

    Livewire.on('error', (message) => {
        const flashMessages = document.getElementById('flash-messages');
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger alert-dismissible fade show';
        alert.role = 'alert';
        alert.innerHTML = `<i class="fas fa-exclamation-circle me-2"></i>${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        flashMessages.appendChild(alert);
        setTimeout(() => alert.remove(), 5000);
    });
});
</script>
@endpush