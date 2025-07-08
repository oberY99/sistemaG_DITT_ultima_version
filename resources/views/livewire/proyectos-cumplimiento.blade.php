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
                            <a href="#" wire:click.prevent="sortBy('id_cumplimiento')">
                                ID
                                @if($sortField === 'id_cumplimiento')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('proyecto_titulo')">
                                Proyecto
                                @if($sortField === 'proyecto_titulo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>Porcentaje de Cumplimiento</th>
                        <th>Fecha Entrega</th>
                        <th>Estado</th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('fecha_actualizacion')">
                                Última Actualización
                                @if($sortField === 'fecha_actualizacion')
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
                                <span class="badge bg-primary">{{ $cumplimiento->id_cumplimiento ?? 'CUMP-' . $cumplimiento->id }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ Str::limit($cumplimiento->proyecto_titulo ?? 'Sin título', 40) }}</div>
                                @if($cumplimiento->proyecto_descripcion)
                                    <small class="text-muted">{{ Str::limit($cumplimiento->proyecto_descripcion, 60) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-success">{{ $cumplimiento->porcentaje_cumplimiento ?? 0 }}%</span>
                            </td>
                            <td>
                                {{ $cumplimiento->fecha_entrega ? $cumplimiento->fecha_entrega->format('d/m/Y') : '-' }}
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
                                {{ $cumplimiento->fecha_actualizacion ? $cumplimiento->fecha_actualizacion->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td>
                                <div class="btn-group-sm" role="group">
                                    <button 
                                        type="button"
                                        class="btn btn-outline-primary"
                                        wire:click="verCumplimiento({{ $cumplimiento->id_cumplimiento }})"
                                        title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button 
                                        type="button"
                                        class="btn btn-outline-warning"
                                        wire:click="editarCumplimiento({{ $cumplimiento->id_cumplimiento }})"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button 
                                        type="button"
                                        class="btn btn-outline-danger"
                                        wire:click="confirmarEliminar({{ $cumplimiento->id_cumplimiento }}, '{{ addslashes($cumplimiento->proyecto_titulo) }}')"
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
                    <div class="modal-body modal-form">
                        <div class="row">
                            <!-- Proyecto -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="id_proyecto" 
                                        class="form-select @error('id_proyecto') is-invalid @enderror" 
                                        id="id_proyecto"
                                        required
                                    >
                                        <option value="">Seleccionar proyecto</option>
                                        @foreach($proyectosDisponibles as $proyecto)
                                            <option value="{{ $proyecto->id_proyecto }}">
                                                {{ $proyecto->titulo }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="id_proyecto">Proyecto *</label>
                                    @error('id_proyecto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Porcentaje de Cumplimiento -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="number" 
                                        wire:model="porcentaje_cumplimiento" 
                                        class="form-control @error('porcentaje_cumplimiento') is-invalid @enderror" 
                                        id="porcentaje_cumplimiento" 
                                        placeholder="0"
                                        min="0"
                                        max="100"
                                        required
                                    >
                                    <label for="porcentaje_cumplimiento">Porcentaje de Cumplimiento (%)*</label>
                                    @error('porcentaje_cumplimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Fecha Entrega -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="date" 
                                        wire:model="fecha_entrega" 
                                        class="form-control @error('fecha_entrega') is-invalid @enderror" 
                                        id="fecha_entrega"
                                        required
                                    >
                                    <label for="fecha_entrega">Fecha de Entrega *</label>
                                    @error('fecha_entrega')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Estado -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="estado" 
                                        class="form-select @error('estado') is-invalid @enderror" 
                                        id="estado"
                                        required
                                    >
                                        <option value="">Seleccionar estado</option>
                                        <option value="En Progreso">En Progreso</option>
                                        <option value="Completado">Completado</option>
                                        <option value="En Riesgo">En Riesgo</option>
                                    </select>
                                    <label for="estado">Estado *</label>
                                    @error('estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Observaciones -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <textarea 
                                        wire:model="observaciones" 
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
                        <button wire:click="cerrarModalCrear" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="guardarCumplimiento" class="btn-save">
                            <i class="fas fa-save me-2"></i> Guardar Cumplimiento
                        </button>
                    </div>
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
                    <div class="modal-body modal-form">
                        <div class="row">
                            <!-- Proyecto -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="id_proyecto" 
                                        class="form-select @error('id_proyecto') is-invalid @enderror" 
                                        id="id_proyecto_edit"
                                        required
                                    >
                                        <option value="">Seleccionar proyecto</option>
                                        @foreach($proyectosDisponibles as $proyecto)
                                            <option value="{{ $proyecto->id_proyecto }}">
                                                {{ $proyecto->titulo }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="id_proyecto_edit">Proyecto *</label>
                                    @error('id_proyecto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Porcentaje de Cumplimiento -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="number" 
                                        wire:model="porcentaje_cumplimiento" 
                                        class="form-control @error('porcentaje_cumplimiento') is-invalid @enderror" 
                                        id="porcentaje_cumplimiento_edit" 
                                        placeholder="0"
                                        min="0"
                                        max="100"
                                        required
                                    >
                                    <label for="porcentaje_cumplimiento_edit">Porcentaje de Cumplimiento (%)*</label>
                                    @error('porcentaje_cumplimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Fecha Entrega -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="date" 
                                        wire:model="fecha_entrega" 
                                        class="form-control @error('fecha_entrega') is-invalid @enderror" 
                                        id="fecha_entrega_edit"
                                        required
                                    >
                                    <label for="fecha_entrega_edit">Fecha de Entrega *</label>
                                    @error('fecha_entrega')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Estado -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="estado" 
                                        class="form-select @error('estado') is-invalid @enderror" 
                                        id="estado_edit"
                                        required
                                    >
                                        <option value="">Seleccionar estado</option>
                                        <option value="En Progreso">En Progreso</option>
                                        <option value="Completado">Completado</option>
                                        <option value="En Riesgo">En Riesgo</option>
                                    </select>
                                    <label for="estado_edit">Estado *</label>
                                    @error('estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Observaciones -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <textarea 
                                        wire:model="observaciones" 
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
                        <button wire:click="cerrarModalEditar" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="actualizarCumplimiento" class="btn-save">
                            <i class="fas fa-save me-2"></i> Actualizar Cumplimiento
                        </button>
                    </div>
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
                                <div><span class="badge bg-primary fs-6 px-3 py-2">{{ $selectedCumplimiento->id_cumplimiento }}</span></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Proyecto:</label>
                                <div><span class="badge bg-info fs-6 px-3 py-2">{{ $selectedCumplimiento->proyecto_titulo }}</span></div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Porcentaje de Cumplimiento:</label>
                            <h5 class="text-dark fw-bold">{{ $selectedCumplimiento->porcentaje_cumplimiento ?? 0 }}%</h5>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Fecha de Entrega:</label>
                            <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedCumplimiento->fecha_entrega ? $selectedCumplimiento->fecha_entrega->format('d/m/Y') : 'N/A' }}</span></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Estado:</label>
                            <div>
                                <span class="badge {{ $selectedCumplimiento->estado === 'Completado' ? 'bg-success' : ($selectedCumplimiento->estado === 'En Riesgo' ? 'bg-warning' : 'bg-info') }} fs-6 px-3 py-2">
                                    {{ $selectedCumplimiento->estado }}
                                </span>
                            </div>
                        </div>

                        @if($selectedCumplimiento->observaciones)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Observaciones:</label>
                                <p class="text-muted">{{ $selectedCumplimiento->observaciones }}</p>
                            </div>
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-bold">Última Actualización:</label>
                            <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedCumplimiento->fecha_actualizacion ? $selectedCumplimiento->fecha_actualizacion->format('d/m/Y H:i') : 'N/A' }}</span></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalVer" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cerrar
                        </button>
                        <button wire:click="editarCumplimiento({{ $selectedCumplimiento->id_cumplimiento }})" class="btn-save">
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
                            <span class="fw-bold">{{ $selectedCumplimiento->proyecto_titulo }}</span>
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