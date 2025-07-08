<!-- COMPONENTE LIVEWIRE SIMPLE - PROYECTOS INNOVACIÓN -->
<div>
    <!-- Controles superiores -->
    <div class="controls-section">
        <div class="controls-row">
            <div class="d-flex align-items-center gap-4">
                <!-- Botón Crear -->
                <button type="button" class="btn-new-project" wire:click="abrirModalCrear">
                    <i class="fas fa-plus"></i>
                    Nuevo Proyecto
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
                            placeholder="Buscar por título, código, nombre comercial..."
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
                <div class="stats-label">Proyectos Fase 1</div>
            </div>
        </div>
        
        <!-- Filtros Activos -->
        @if($filtroEstado || $filtroEscuela)
            <div class="filters-active">
                <strong>Filtros activos:</strong>
                @if($filtroEstado)
                    <span class="badge bg-primary me-2">
                        Estado: {{ $filtroEstado }}
                        <i wire:click="$set('filtroEstado', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                    </span>
                @endif
                @if($filtroEscuela)
                    <span class="badge bg-info me-2">
                        Escuela: {{ $filtroEscuela }}
                        <i wire:click="$set('filtroEscuela', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                    </span>
                @endif
                <button wire:click="limpiarFiltros" class="btn btn-outline-secondary btn-sm ms-2">
                    <i class="fas fa-filter-circle-xmark me-1"></i>
                    Limpiar Filtros
                </button>
            </div>
        @endif
    </div>

    <!-- Tabla de proyectos -->
    @if($proyectos && $proyectos->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('codigo')">
                                Código
                                @if($sortField === 'codigo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('titulo')">
                                Título
                                @if($sortField === 'titulo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>Nombre Comercial</th>
                        <th>Estado</th>
                        <th>Escuela</th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('fecha_inicio')">
                                Fecha Inicio
                                @if($sortField === 'fecha_inicio')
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
                    @foreach($proyectos as $proyecto)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $proyecto->codigo ?? 'PROY-' . $proyecto->id_proyecto }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ Str::limit($proyecto->titulo ?? 'Sin título', 40) }}</div>
                                @if($proyecto->descripcion)
                                    <small class="text-muted">{{ Str::limit($proyecto->descripcion, 60) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($proyecto->nombre_comercial)
                                    <span class="badge bg-success">{{ Str::limit($proyecto->nombre_comercial, 25) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($proyecto->estadoProyecto)
                                    <span class="badge bg-info">{{ $proyecto->estadoProyecto->nombre }}</span>
                                @else
                                    <span class="badge bg-warning">Sin estado</span>
                                @endif
                            </td>
                            <td>
                                @if($proyecto->escuela)
                                    <span class="badge bg-secondary">{{ Str::limit($proyecto->escuela->nombre, 20) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                {{ $proyecto->fecha_inicio ? $proyecto->fecha_inicio->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                <div class="btn-group-sm" role="group">
                                    <button 
                                        type="button"
                                        class="btn btn-outline-primary"
                                        wire:click="verProyecto({{ $proyecto->id_proyecto }})"
                                        title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button 
                                        type="button"
                                        class="btn btn-outline-warning"
                                        wire:click="editarProyecto({{ $proyecto->id_proyecto }})"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button 
                                        type="button"
                                        class="btn btn-outline-danger"
                                        wire:click="confirmarEliminar({{ $proyecto->id_proyecto }}, '{{ addslashes($proyecto->titulo) }}')"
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
        @if($proyectos->hasPages())
            <div class="pagination-section">
                <div class="pagination-info">
                    Mostrando {{ $proyectos->firstItem() ?? 0 }} al {{ $proyectos->lastItem() ?? 0 }}
                    de {{ $proyectos->total() }} proyectos
                </div>
                {{ $proyectos->links() }}
            </div>
        @endif
    @else
        <!-- Estado vacío -->
        <div class="empty-state">
            <i class="fas fa-lightbulb"></i>
            <h6>No hay proyectos registrados</h6>
            <p class="text-muted">
                @if($search || $filtroEstado || $filtroEscuela)
                    No se encontraron proyectos que coincidan con los criterios de búsqueda.
                    <br>
                    <button wire:click="limpiarBusqueda" class="btn btn-link p-0">
                        Limpiar búsqueda y filtros
                    </button>
                @else
                    Comienza agregando tu primer proyecto haciendo clic en "Nuevo Proyecto".
                @endif
            </p>
        </div>
    @endif

    <!-- ===== MODAL CREAR PROYECTO ===== -->
    @if($showCreateModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle"></i>
                            Nuevo Proyecto
                        </h5>
                        <button wire:click="cerrarModalCrear" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body modal-form">
                        <div class="row">
                            <!-- Código -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="text" 
                                        wire:model="codigo" 
                                        class="form-control @error('codigo') is-invalid @enderror" 
                                        id="codigo" 
                                        placeholder="Código"
                                        required
                                    >
                                    <label for="codigo">Código *</label>
                                    @error('codigo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Estado -->
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="id_estado_proyecto" 
                                        class="form-select @error('id_estado_proyecto') is-invalid @enderror" 
                                        id="id_estado_proyecto"
                                        required
                                    >
                                        <option value="">Seleccionar estado</option>
                                        @foreach($estadosDisponibles as $estado)
                                            <option value="{{ $estado->id_estado_proyecto }}">
                                                {{ $estado->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="id_estado_proyecto">Estado *</label>
                                    @error('id_estado_proyecto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tipo de Proyecto -->
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="id_tipo_proyecto" 
                                        class="form-select @error('id_tipo_proyecto') is-invalid @enderror" 
                                        id="id_tipo_proyecto"
                                        required
                                    >
                                        <option value="">Seleccionar tipo</option>
                                        @foreach($tiposDisponibles as $tipo)
                                            <option value="{{ $tipo->id_tipo_proyecto }}">
                                                {{ $tipo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="id_tipo_proyecto">Tipo de Proyecto *</label>
                                    @error('id_tipo_proyecto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Título -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="text" 
                                        wire:model="titulo" 
                                        class="form-control @error('titulo') is-invalid @enderror" 
                                        id="titulo" 
                                        placeholder="Título del proyecto"
                                        required
                                    >
                                    <label for="titulo">Título del Proyecto *</label>
                                    @error('titulo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nombre Comercial -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="text" 
                                        wire:model="nombre_comercial" 
                                        class="form-control" 
                                        id="nombre_comercial" 
                                        placeholder="Nombre comercial"
                                    >
                                    <label for="nombre_comercial">Nombre Comercial</label>
                                </div>
                            </div>

                            <!-- Escuela -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="id_escuela" 
                                        class="form-select @error('id_escuela') is-invalid @enderror" 
                                        id="id_escuela"
                                        required
                                    >
                                        <option value="">Seleccionar escuela</option>
                                        @foreach($escuelasDisponibles as $escuela)
                                            <option value="{{ $escuela->id_escuela }}">
                                                {{ $escuela->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="id_escuela">Escuela *</label>
                                    @error('id_escuela')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Presupuesto -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="number" 
                                        wire:model="presupuesto" 
                                        class="form-control" 
                                        id="presupuesto" 
                                        placeholder="0.00"
                                        step="0.01"
                                        min="0"
                                    >
                                    <label for="presupuesto">Presupuesto (S/.)</label>
                                </div>
                            </div>

                            <!-- Fecha Inicio -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="date" 
                                        wire:model="fecha_inicio" 
                                        class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                        id="fecha_inicio"
                                        required
                                    >
                                    <label for="fecha_inicio">Fecha de Inicio *</label>
                                    @error('fecha_inicio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Fecha Fin -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="date" 
                                        wire:model="fecha_fin" 
                                        class="form-control @error('fecha_fin') is-invalid @enderror" 
                                        id="fecha_fin"
                                    >
                                    <label for="fecha_fin">Fecha de Fin</label>
                                    @error('fecha_fin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Descripción -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <textarea 
                                        wire:model="descripcion" 
                                        class="form-control @error('descripcion') is-invalid @enderror" 
                                        id="descripcion" 
                                        placeholder="Descripción del proyecto"
                                        style="height: 120px"
                                        required
                                    ></textarea>
                                    <label for="descripcion">Descripción *</label>
                                    @error('descripcion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Resumen Ejecutivo -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <textarea 
                                        wire:model="resumen_ejecutivo" 
                                        class="form-control" 
                                        id="resumen_ejecutivo" 
                                        placeholder="Resumen ejecutivo"
                                        style="height: 100px"
                                    ></textarea>
                                    <label for="resumen_ejecutivo">Resumen Ejecutivo</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalCrear" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="guardarProyecto" class="btn-save">
                            <i class="fas fa-save me-2"></i> Guardar Proyecto
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL EDITAR PROYECTO ===== -->
    @if($showEditModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit"></i>
                            Editar Proyecto
                        </h5>
                        <button wire:click="cerrarModalEditar" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body modal-form">
                        <div class="row">
                            <!-- Código -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="text" 
                                        wire:model="codigo" 
                                        class="form-control @error('codigo') is-invalid @enderror" 
                                        id="codigo_edit" 
                                        placeholder="Código"
                                        required
                                    >
                                    <label for="codigo_edit">Código *</label>
                                    @error('codigo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Estado -->
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="id_estado_proyecto" 
                                        class="form-select @error('id_estado_proyecto') is-invalid @enderror" 
                                        id="id_estado_proyecto_edit"
                                        required
                                    >
                                        <option value="">Seleccionar estado</option>
                                        @foreach($estadosDisponibles as $estado)
                                            <option value="{{ $estado->id_estado_proyecto }}">
                                                {{ $estado->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="id_estado_proyecto_edit">Estado *</label>
                                    @error('id_estado_proyecto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tipo de Proyecto -->
                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="id_tipo_proyecto" 
                                        class="form-select @error('id_tipo_proyecto') is-invalid @enderror" 
                                        id="id_tipo_proyecto_edit"
                                        required
                                    >
                                        <option value="">Seleccionar tipo</option>
                                        @foreach($tiposDisponibles as $tipo)
                                            <option value="{{ $tipo->id_tipo_proyecto }}">
                                                {{ $tipo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="id_tipo_proyecto_edit">Tipo de Proyecto *</label>
                                    @error('id_tipo_proyecto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Título -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="text" 
                                        wire:model="titulo" 
                                        class="form-control @error('titulo') is-invalid @enderror" 
                                        id="titulo_edit" 
                                        placeholder="Título del proyecto"
                                        required
                                    >
                                    <label for="titulo_edit">Título del Proyecto *</label>
                                    @error('titulo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nombre Comercial -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="text" 
                                        wire:model="nombre_comercial" 
                                        class="form-control" 
                                        id="nombre_comercial_edit" 
                                        placeholder="Nombre comercial"
                                    >
                                    <label for="nombre_comercial_edit">Nombre Comercial</label>
                                </div>
                            </div>

                            <!-- Escuela -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select 
                                        wire:model="id_escuela" 
                                        class="form-select @error('id_escuela') is-invalid @enderror" 
                                        id="id_escuela_edit"
                                        required
                                    >
                                        <option value="">Seleccionar escuela</option>
                                        @foreach($escuelasDisponibles as $escuela)
                                            <option value="{{ $escuela->id_escuela }}">
                                                {{ $escuela->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="id_escuela_edit">Escuela *</label>
                                    @error('id_escuela')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Presupuesto -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="number" 
                                        wire:model="presupuesto" 
                                        class="form-control" 
                                        id="presupuesto_edit" 
                                        placeholder="0.00"
                                        step="0.01"
                                        min="0"
                                    >
                                    <label for="presupuesto_edit">Presupuesto (S/.)</label>
                                </div>
                            </div>

                            <!-- Fecha Inicio -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="date" 
                                        wire:model="fecha_inicio" 
                                        class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                        id="fecha_inicio_edit"
                                        required
                                    >
                                    <label for="fecha_inicio_edit">Fecha de Inicio *</label>
                                    @error('fecha_inicio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Fecha Fin -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input 
                                        type="date" 
                                        wire:model="fecha_fin" 
                                        class="form-control @error('fecha_fin') is-invalid @enderror" 
                                        id="fecha_fin_edit"
                                    >
                                    <label for="fecha_fin_edit">Fecha de Fin</label>
                                    @error('fecha_fin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Descripción -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <textarea 
                                        wire:model="descripcion" 
                                        class="form-control @error('descripcion') is-invalid @enderror" 
                                        id="descripcion_edit" 
                                        placeholder="Descripción del proyecto"
                                        style="height: 120px"
                                        required
                                    ></textarea>
                                    <label for="descripcion_edit">Descripción *</label>
                                    @error('descripcion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Resumen Ejecutivo -->
                            <div class="col-12 mb-3">
                                <div class="form-floating">
                                    <textarea 
                                        wire:model="resumen_ejecutivo" 
                                        class="form-control" 
                                        id="resumen_ejecutivo_edit" 
                                        placeholder="Resumen ejecutivo"
                                        style="height: 100px"
                                    ></textarea>
                                    <label for="resumen_ejecutivo_edit">Resumen Ejecutivo</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEditar" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="actualizarProyecto" class="btn-save">
                            <i class="fas fa-save me-2"></i> Actualizar Proyecto
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL VER PROYECTO ===== -->
    @if($showViewModal && $selectedProyecto)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye"></i>
                            Detalles del Proyecto
                        </h5>
                        <button wire:click="cerrarModalVer" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Código:</label>
                                <div><span class="badge bg-primary fs-6 px-3 py-2">{{ $selectedProyecto->codigo }}</span></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Estado:</label>
                                <div>
                                    @if($selectedProyecto->estadoProyecto)
                                        <span class="badge bg-success fs-6 px-3 py-2">{{ $selectedProyecto->estadoProyecto->nombre }}</span>
                                    @else
                                        <span class="badge bg-warning fs-6 px-3 py-2">Sin estado</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Título:</label>
                            <h5 class="text-dark fw-bold">{{ $selectedProyecto->titulo }}</h5>
                        </div>
                        
                        @if($selectedProyecto->nombre_comercial)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Nombre Comercial:</label>
                                <div><span class="badge bg-success fs-6 px-3 py-2">{{ $selectedProyecto->nombre_comercial }}</span></div>
                            </div>
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-bold">Descripción:</label>
                            <p class="text-muted">{{ $selectedProyecto->descripcion }}</p>
                        </div>

                        @if($selectedProyecto->resumen_ejecutivo)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Resumen Ejecutivo:</label>
                                <p class="text-muted">{{ $selectedProyecto->resumen_ejecutivo }}</p>
                            </div>
                        @endif

                        <div class="row">
                            @if($selectedProyecto->escuela)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Escuela:</label>
                                    <div><span class="badge bg-info fs-6 px-3 py-2">{{ $selectedProyecto->escuela->nombre }}</span></div>
                                </div>
                            @endif

                            @if($selectedProyecto->tipoProyecto)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Tipo de Proyecto:</label>
                                    <div><span class="badge bg-warning fs-6 px-3 py-2">{{ $selectedProyecto->tipoProyecto->nombre }}</span></div>
                                </div>
                            @endif
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Fecha de Inicio:</label>
                                <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedProyecto->fecha_inicio ? $selectedProyecto->fecha_inicio->format('d/m/Y') : 'N/A' }}</span></div>
                            </div>

                            @if($selectedProyecto->fecha_fin)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Fecha de Fin:</label>
                                    <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedProyecto->fecha_fin->format('d/m/Y') }}</span></div>
                                </div>
                            @endif

                            @if($selectedProyecto->presupuesto)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Presupuesto:</label>
                                    <div><span class="badge bg-success fs-6 px-3 py-2">S/. {{ number_format($selectedProyecto->presupuesto, 2) }}</span></div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalVer" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cerrar
                        </button>
                        <button wire:click="editarProyecto({{ $selectedProyecto->id_proyecto }})" class="btn-save">
                            <i class="fas fa-edit me-2"></i> Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL CONFIRMAR ELIMINAR ===== -->
    @if($showDeleteModal && $selectedProyecto)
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
                        <h5 class="mb-3 text-dark">¿Eliminar este proyecto?</h5>
                        <p class="text-muted mb-0">
                            Esta acción no se puede deshacer. El proyecto será eliminado permanentemente.<br>
                            <span class="fw-bold">{{ $selectedProyecto->titulo }}</span>
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEliminar" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="eliminarProyecto" class="btn-save bg-danger">
                            <i class="fas fa-trash me-2"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Scripts -->
@script
<script>
console.log('🚀 Componente proyectos-innovacion cargado');

$wire.on('mostrar-alerta', (data) => {
    const evento = data[0];

    const config = {
        success: {
            icon: 'success',
            title: '¡Éxito!',
            background: 'linear-gradient(135deg, #10b981, #059669)',
            color: 'white'
        },
        error: {
            icon: 'error',
            title: 'Error',
            background: 'linear-gradient(135deg, #ef4444, #dc2626)',
            color: 'white'
        },
        info: {
            icon: 'info',
            title: 'Información',
            background: 'linear-gradient(135deg, #06b6d4, #0891b2)',
            color: 'white'
        }
    };

    const eventConfig = config[evento.tipo] || config.info;

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: eventConfig.icon,
            title: eventConfig.title,
            text: evento.mensaje,
            toast: true,
            position: 'top-end',
            timer: 4000,
            showConfirmButton: false,
            timerProgressBar: true,
            background: eventConfig.background,
            color: eventConfig.color,
            customClass: {
                popup: 'border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.2);',
                title: 'font-weight: 700;',
                timerProgressBar: 'background: rgba(255,255,255,0.3);'
            }
        });
    } else {
        const notification = document.createElement('div');
        notification.className = 'alert alert-' + (evento.tipo === 'success' ? 'success' : evento.tipo === 'error' ? 'danger' : 'info');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 300px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            animation: slideInRight 0.3s ease-out;
        `;
        notification.innerHTML = `
            <strong>${eventConfig.title}</strong><br>
            ${evento.mensaje}
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease-in';
            setTimeout(() => notification.remove(), 300);
        }, 4000);
    }
});

$wire.on('modal-opened', () => {
    document.body.style.overflow = 'hidden';
    document.body.style.paddingRight = '15px';
});

$wire.on('modal-closed', () => {
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (document.querySelector('.livewire-modal-overlay')) {
            const closeButtons = document.querySelectorAll('[wire\\:click*="cerrarModal"]');
            if (closeButtons.length > 0) {
                closeButtons[0].click();
            }
        }
    }
});

const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

console.log('✅ Script de proyectos innovación configurado');
</script>
@endscript