@php
use Carbon\Carbon;
@endphp

<!-- COMPONENTE LIVEWIRE SIMPLE - CUMPLIMIENTO DE PROYECTOS -->
<div>
    <!-- Controles superiores -->
    <div class="controls-section">
        <div class="controls-row">
            <div class="d-flex align-items-center gap-4">
                <!-- Botón Crear -->
                <button type="button" class="btn-new-project" wire:click="abrirModalCrear">
                    <i class="fas fa-plus"></i>
                    Nuevo Cumplimiento
                </button>
            </div>
            
            <!-- Buscador -->
            <div class="search-section-solo">
                <div class="search-container">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input
                            type="text"
                            class="search-input"
                            placeholder="Buscar por proyecto, ID, estado..."
                            wire:model.live.debounce.300ms="search">
                        @if($search)
                            <button class="search-clear-btn" type="button" wire:click="limpiarBusqueda">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Estadísticas -->
            <div class="stats-card">
                <div class="stats-number">{{ $estadisticas['total'] ?? 0 }}</div>
                <div class="stats-label">Proyectos en Cumplimiento</div>
            </div>
        </div>
        
        <!-- Filtros Activos -->
        @if($filtroEstado || $filtroProyecto)
            <div class="filters-active">
                <strong>Filtros activos:</strong>
                @if($filtroEstado)
                    <span class="badge bg-primary me-2">
                        Estado: {{ $filtroEstado }}
                        <i wire:click="$set('filtroEstado', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                    </span>
                @endif
                @if($filtroProyecto)
                    <span class="badge bg-info me-2">
                        Proyecto: {{ $filtroProyecto }}
                        <i wire:click="$set('filtroProyecto', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                    </span>
                @endif
                <button wire:click="limpiarFiltros" class="btn btn-outline-secondary btn-sm ms-2">
                    <i class="fas fa-filter-circle-xmark me-1"></i>
                    Limpiar Filtros
                </button>
            </div>
        @endif
    </div>

    <!-- Tabla de cumplimiento de proyectos -->
    @if($cumplimientos && $cumplimientos->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('id')">
                                ID
                                @if($sortField === 'id')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('titulo')">
                                Proyecto y Subvención
                                @if($sortField === 'titulo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>Porcentaje de Cumplimiento</th>
                        <th>Fecha Vencimiento</th>
                        <th>Estado</th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('updated_at')">
                                Última Actualización
                                @if($sortField === 'updated_at')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th style="width: 120px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cumplimientos as $cumplimiento)
                        <tr>
                            <td>
                                <span class="badge bg-primary">CUMP-{{ $cumplimiento->id }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ Str::limit($cumplimiento->proyecto->titulo ?? 'Sin título', 40) }}
                                    @if($cumplimiento->proyecto->subvencion->nombre ?? null)
                                        <small class="text-muted d-block">
                                            Subvención: {{ Str::limit($cumplimiento->proyecto->subvencion->nombre, 40) }}
                                        </small>
                                    @else
                                        <small class="text-muted d-block">Sin subvención</small>
                                    @endif
                                </div>
                                @if($cumplimiento->descripcion || ($cumplimiento->proyecto->descripcion ?? null))
                                    <small class="text-muted">
                                        {{ Str::limit($cumplimiento->descripcion ?? $cumplimiento->proyecto->descripcion, 60) }}
                                    </small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-success">{{ $cumplimiento->porcentaje_avance ?? 0 }}%</span>
                            </td>
                            <td>
                                {{ $cumplimiento->fecha_vencimiento ? Carbon::parse($cumplimiento->fecha_vencimiento)->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                @if($cumplimiento->estado)
                                    <span class="badge {{ $cumplimiento->estado === 'Completado' ? 'bg-success' : ($cumplimiento->estado === 'En Riesgo' ? 'bg-warning' : 'bg-info') }}">
                                        {{ $cumplimiento->estado }}
                                    </span>
                                @else
                                    <span class="badge bg-warning">Sin estado</span>
                                @endif
                            </td>
                            <td>
                                {{ $cumplimiento->updated_at ? Carbon::parse($cumplimiento->updated_at)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td>
                                <div class="btn-group-sm" role="group">
                                    <button 
                                        type="button"
                                        class="btn btn-outline-primary"
                                        wire:click="verCumplimiento({{ $cumplimiento->id }})"
                                        title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button 
                                        type="button"
                                        class="btn btn-outline-warning"
                                        wire:click="editarCumplimiento({{ $cumplimiento->id }})"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button 
                                        type="button"
                                        class="btn btn-outline-danger"
                                        wire:click="confirmarEliminar({{ $cumplimiento->id }}, '{{ addslashes($cumplimiento->titulo ?? $cumplimiento->proyecto->titulo ?? 'Sin título') }}')"
                                        title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if($cumplimientos->hasPages())
            <div class="pagination-section">
                <div class="pagination-info">
                    Mostrando {{ $cumplimientos->firstItem() ?? 0 }} al {{ $cumplimientos->lastItem() ?? 0 }}
                    de {{ $cumplimientos->total() }} registros
                </div>
                {{ $cumplimientos->links() }}
            </div>
        @endif
    @else
        <!-- Estado vacío -->
        <div class="empty-state">
            <i class="fas fa-lightbulb"></i>
            <h6>No hay registros de cumplimiento</h6>
            <p class="text-muted">
                @if($search || $filtroEstado || $filtroProyecto)
                    No se encontraron registros que coincidan con los criterios de búsqueda.
                    <br>
                    <button wire:click="limpiarBusqueda" class="btn btn-link p-0">
                        Limpiar búsqueda y filtros
                    </button>
                @else
                    Comienza agregando tu primer registro haciendo clic en "Nuevo Cumplimiento".
                @endif
            </p>
        </div>
    @endif

    <!-- ===== MODAL CREAR CUMPLIMIENTO ===== -->
    @if($showCreateModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle"></i>
                            Nuevo Cumplimiento
                        </h5>
                        <button wire:click="cerrarModalCrear" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="guardarCumplimiento">
                        <div class="modal-body modal-form">
                            <div class="row">
                                <!-- Proyecto -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="id_proyecto_subvencionado" 
                                            class="form-select @error('id_proyecto_subvencionado') is-invalid @enderror" 
                                            id="id_proyecto_subvencionado"
                                            required
                                        >
                                            <option value="">Seleccionar proyecto</option>
                                            @foreach($proyectosDisponibles as $proyecto)
                                                <option value="{{ $proyecto->id_proyecto }}">
                                                    {{ $proyecto->titulo }} @if($proyecto->subvencion->nombre ?? null) - {{ $proyecto->subvencion->nombre }} @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="id_proyecto_subvencionado">Proyecto y Subvención *</label>
                                        @error('id_proyecto_subvencionado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Porcentaje de Cumplimiento -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="number" 
                                            wire:model.live="porcentaje_avance" 
                                            class="form-control @error('porcentaje_avance') is-invalid @enderror" 
                                            id="porcentaje_avance" 
                                            placeholder="0"
                                            min="0"
                                            max="100"
                                            required
                                        >
                                        <label for="porcentaje_avance">Porcentaje de Cumplimiento (%)*</label>
                                        @error('porcentaje_avance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Vencimiento -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_vencimiento" 
                                            class="form-control @error('fecha_vencimiento') is-invalid @enderror" 
                                            id="fecha_vencimiento"
                                            required
                                        >
                                        <label for="fecha_vencimiento">Fecha de Vencimiento *</label>
                                        @error('fecha_vencimiento')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Estado -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="estado" 
                                            class="form-select @error('estado') is-invalid @enderror" 
                                            id="estado"
                                            required
                                        >
                                            <option value="">Seleccionar estado</option>
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="En Progreso">En Progreso</option>
                                            <option value="Completado">Completado</option>
                                            <option value="Retrasado">Retrasado</option>
                                            <option value="En Riesgo">En Riesgo</option>
                                        </select>
                                        <label for="estado">Estado *</label>
                                        @error('estado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Prioridad -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="prioridad" 
                                            class="form-select @error('prioridad') is-invalid @enderror" 
                                            id="prioridad"
                                        >
                                            <option value="">Seleccionar prioridad</option>
                                            <option value="Baja">Baja</option>
                                            <option value="Media">Media</option>
                                            <option value="Alta">Alta</option>
                                            <option value="Crítica">Crítica</option>
                                        </select>
                                        <label for="prioridad">Prioridad</label>
                                        @error('prioridad')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Inicio -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_inicio" 
                                            class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                            id="fecha_inicio"
                                        >
                                        <label for="fecha_inicio">Fecha de Inicio</label>
                                        @error('fecha_inicio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Completado -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_completado" 
                                            class="form-control @error('fecha_completado') is-invalid @enderror" 
                                            id="fecha_completado"
                                        >
                                        <label for="fecha_completado">Fecha de Completado</label>
                                        @error('fecha_completado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Título -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="text" 
                                            wire:model.live="titulo" 
                                            class="form-control @error('titulo') is-invalid @enderror" 
                                            id="titulo" 
                                            placeholder="Título del cumplimiento"
                                        >
                                        <label for="titulo">Título del Cumplimiento</label>
                                        @error('titulo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Descripción -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="descripcion" 
                                            class="form-control @error('descripcion') is-invalid @enderror" 
                                            id="descripcion" 
                                            placeholder="Descripción"
                                            style="height: 100px"
                                        ></textarea>
                                        <label for="descripcion">Descripción</label>
                                        @error('descripcion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Observaciones -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="observaciones" 
                                            class="form-control @error('observaciones') is-invalid @enderror" 
                                            id="observaciones" 
                                            placeholder="Observaciones"
                                            style="height: 120px"
                                        ></textarea>
                                        <label for="observaciones">Observaciones</label>
                                        @error('observaciones')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click="cerrarModalCrear" class="btn-cancel">
                                <i class="fas fa-times me-2"></i> Cancelar
                            </button>
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save me-2"></i> Guardar Cumplimiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL EDITAR CUMPLIMIENTO ===== -->
    @if($showEditModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit"></i>
                            Editar Cumplimiento
                        </h5>
                        <button wire:click="cerrarModalEditar" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="actualizarCumplimiento">
                        <div class="modal-body modal-form">
                            <div class="row">
                                <!-- Proyecto -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="id_proyecto_subvencionado" 
                                            class="form-select @error('id_proyecto_subvencionado') is-invalid @enderror" 
                                            id="id_proyecto_subvencionado_edit"
                                            required
                                        >
                                            <option value="">Seleccionar proyecto</option>
                                            @foreach($proyectosDisponibles as $proyecto)
                                                <option value="{{ $proyecto->id_proyecto }}">
                                                    {{ $proyecto->titulo }} @if($proyecto->subvencion->nombre ?? null) - {{ $proyecto->subvencion->nombre }} @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="id_proyecto_subvencionado_edit">Proyecto y Subvención *</label>
                                        @error('id_proyecto_subvencionado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Porcentaje de Cumplimiento -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="number" 
                                            wire:model.live="porcentaje_avance" 
                                            class="form-control @error('porcentaje_avance') is-invalid @enderror" 
                                            id="porcentaje_avance_edit" 
                                            placeholder="0"
                                            min="0"
                                            max="100"
                                            required
                                        >
                                        <label for="porcentaje_avance_edit">Porcentaje de Cumplimiento (%)*</label>
                                        @error('porcentaje_avance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Vencimiento -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_vencimiento" 
                                            class="form-control @error('fecha_vencimiento') is-invalid @enderror" 
                                            id="fecha_vencimiento_edit"
                                            required
                                        >
                                        <label for="fecha_vencimiento_edit">Fecha de Vencimiento *</label>
                                        @error('fecha_vencimiento')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Estado -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="estado" 
                                            class="form-select @error('estado') is-invalid @enderror" 
                                            id="estado_edit"
                                            required
                                        >
                                            <option value="">Seleccionar estado</option>
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="En Progreso">En Progreso</option>
                                            <option value="Completado">Completado</option>
                                            <option value="Retrasado">Retrasado</option>
                                            <option value="En Riesgo">En Riesgo</option>
                                        </select>
                                        <label for="estado_edit">Estado *</label>
                                        @error('estado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Prioridad -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="prioridad" 
                                            class="form-select @error('prioridad') is-invalid @enderror" 
                                            id="prioridad_edit"
                                        >
                                            <option value="">Seleccionar prioridad</option>
                                            <option value="Baja">Baja</option>
                                            <option value="Media">Media</option>
                                            <option value="Alta">Alta</option>
                                            <option value="Crítica">Crítica</option>
                                        </select>
                                        <label for="prioridad_edit">Prioridad</label>
                                        @error('prioridad')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Inicio -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_inicio" 
                                            class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                            id="fecha_inicio_edit"
                                        >
                                        <label for="fecha_inicio_edit">Fecha de Inicio</label>
                                        @error('fecha_inicio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Completado -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_completado" 
                                            class="form-control @error('fecha_completado') is-invalid @enderror" 
                                            id="fecha_completado_edit"
                                        >
                                        <label for="fecha_completado_edit">Fecha de Completado</label>
                                        @error('fecha_completado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Título -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="text" 
                                            wire:model.live="titulo" 
                                            class="form-control @error('titulo') is-invalid @enderror" 
                                            id="titulo_edit" 
                                            placeholder="Título del cumplimiento"
                                        >
                                        <label for="titulo_edit">Título del Cumplimiento</label>
                                        @error('titulo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Descripción -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="descripcion" 
                                            class="form-control @error('descripcion') is-invalid @enderror" 
                                            id="descripcion_edit" 
                                            placeholder="Descripción"
                                            style="height: 100px"
                                        ></textarea>
                                        <label for="descripcion_edit">Descripción</label>
                                        @error('descripcion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Observaciones -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="observaciones" 
                                            class="form-control @error('observaciones') is-invalid @enderror" 
                                            id="observaciones_edit" 
                                            placeholder="Observaciones"
                                            style="height: 120px"
                                        ></textarea>
                                        <label for="observaciones_edit">Observaciones</label>
                                        @error('observaciones')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click="cerrarModalEditar" class="btn-cancel">
                                <i class="fas fa-times me-2"></i> Cancelar
                            </button>
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save me-2"></i> Actualizar Cumplimiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL VER CUMPLIMIENTO ===== -->
    @if($showViewModal && $selectedCumplimiento)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye"></i>
                            Detalles del Cumplimiento
                        </h5>
                        <button wire:click="cerrarModalVer" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">ID:</label>
                                <div><span class="badge bg-primary fs-6 px-3 py-2">CUMP-{{ $selectedCumplimiento->id }}</span></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Proyecto:</label>
                                <div><span class="badge bg-info fs-6 px-3 py-2">{{ $selectedCumplimiento->proyecto->titulo ?? 'Sin proyecto' }}</span></div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Subvención:</label>
                            <div><span class="badge bg-info fs-6 px-3 py-2">{{ $selectedCumplimiento->proyecto->subvencion->nombre ?? 'Sin subvención' }}</span></div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Porcentaje de Cumplimiento:</label>
                            <h5 class="text-dark fw-bold">{{ $selectedCumplimiento->porcentaje_avance ?? 0 }}%</h5>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Fecha de Vencimiento:</label>
                            <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedCumplimiento->fecha_vencimiento ? Carbon::parse($selectedCumplimiento->fecha_vencimiento)->format('d/m/Y') : 'N/A' }}</span></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Estado:</label>
                            <div>
                                <span class="badge {{ $selectedCumplimiento->estado === 'Completado' ? 'bg-success' : ($selectedCumplimiento->estado === 'En Riesgo' ? 'bg-warning' : 'bg-info') }} fs-6 px-3 py-2">
                                    {{ $selectedCumplimiento->estado }}
                                </span>
                            </div>
                        </div>

                        @if($selectedCumplimiento->titulo)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Título:</label>
                                <h6 class="text-dark">{{ $selectedCumplimiento->titulo }}</h6>
                            </div>
                        @endif

                        @if($selectedCumplimiento->descripcion)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Descripción:</label>
                                <p class="text-muted">{{ $selectedCumplimiento->descripcion }}</p>
                            </div>
                        @endif

                        @if($selectedCumplimiento->observaciones)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Observaciones:</label>
                                <p class="text-muted">{{ $selectedCumplimiento->observaciones }}</p>
                            </div>
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-bold">Última Actualización:</label>
                            <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedCumplimiento->updated_at ? Carbon::parse($selectedCumplimiento->updated_at)->format('d/m/Y H:i') : 'N/A' }}</span></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalVer" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cerrar
                        </button>
                        <button wire:click="editarCumplimiento({{ $selectedCumplimiento->id }})" class="btn-save">
                            <i class="fas fa-edit me-2"></i> Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL CONFIRMAR ELIMINAR ===== -->
    @if($showDeleteModal && $selectedCumplimiento)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle"></i>
                            Confirmar Eliminación
                        </h5>
                        <button wire:click="cerrarModalEliminar" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-trash-alt text-danger" style="font-size: 4rem; opacity: 0.7;"></i>
                        </div>
                        <h5 class="mb-3 text-dark">¿Eliminar este cumplimiento?</h5>
                        <p class="text-muted mb-0">
                            Esta acción no se puede deshacer. El registro será eliminado permanentemente.<br>
                            <span class="fw-bold">{{ $selectedCumplimiento->titulo ?? $selectedCumplimiento->proyecto->titulo ?? 'Sin título' }}</span>
                            @if($selectedCumplimiento->proyecto->subvencion->nombre ?? null)
                                <br><small class="text-muted">Subvención: {{ $selectedCumplimiento->proyecto->subvencion->nombre }}</small>
                            @endif
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEliminar" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="eliminarCumplimiento" class="btn-save bg-danger">
                            <i class="fas fa-trash me-2"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>