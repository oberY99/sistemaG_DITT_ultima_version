<div>
    {{-- ===== CONTROLES SUPERIORES ===== --}}
    <div class="controls-section">
        <div class="controls-row">
            {{-- Botón Nuevo Proyecto Subvencionado --}}
            <button wire:click="abrirModalCrear" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Nueva Subvención
            </button>

            {{-- Sección de Búsqueda --}}
            <div class="search-section-solo">
                <div class="search-container">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="search" 
                            class="search-input" 
                            placeholder="Buscar por nombre de subvención, entidad financiadora, código..."
                        >
                        @if($search)
                            <button wire:click="limpiarBusqueda" class="btn btn-outline-secondary btn-sm search-clear-btn">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Estadísticas --}}
            <div class="stats-card">
                <div class="stats-number">{{ $estadisticas['total'] ?? 0 }}</div>
                <div class="stats-label">Total Subvenciones</div>
            </div>
        </div>

        {{-- Filtros Activos --}}
        @if($filtroEstado || $filtroEntidad)
            <div class="filters-active">
                <strong>Filtros activos:</strong>
                @if($filtroEstado)
                    <span class="badge bg-primary me-2">
                        Estado: {{ $estadosSubvencion[$filtroEstado] ?? $filtroEstado }}
                        <i wire:click="$set('filtroEstado', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                    </span>
                @endif
                @if($filtroEntidad)
                    <span class="badge bg-info me-2">
                        Entidad: {{ $filtroEntidad }}
                        <i wire:click="$set('filtroEntidad', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                    </span>
                @endif
                <button wire:click="limpiarFiltros" class="btn btn-sm btn-outline-secondary ms-2">
                    <i class="fas fa-filter-circle-xmark me-1"></i>
                    Limpiar Filtros
                </button>
            </div>
        @endif
    </div>

    {{-- ===== TABLA DE SUBVENCIONES ===== --}}
    <div class="table-section">
        @if($subvenciones && $subvenciones->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('codigo_subvencion')">
                                    Código
                                    @if($sortField === 'codigo_subvencion')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('nombre_subvencion')">
                                    Nombre Subvención
                                    @if($sortField === 'nombre_subvencion')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('entidad_financiadora')">
                                    Entidad Financiadora
                                    @if($sortField === 'entidad_financiadora')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('monto_subvencion')">
                                    Monto Subvención
                                    @if($sortField === 'monto_subvencion')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('estado_subvencion')">
                                    Estado
                                    @if($sortField === 'estado_subvencion')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Proyecto</th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('fecha_inicio_subvencion')">
                                    Fecha Inicio
                                    @if($sortField === 'fecha_inicio_subvencion')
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
                        @foreach($subvenciones as $subvencion)
                            <tr>
                                <td>
                                    <strong>{{ $subvencion->codigo_subvencion ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $subvencion->nombre_subvencion ?? 'Sin nombre' }}</div>
                                </td>
                                <td>
                                    <span class="fw-medium">{{ $subvencion->entidad_financiadora ?? 'Sin entidad' }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary">S/. {{ number_format($subvencion->monto_subvencion ?? 0, 2) }}</span>
                                </td>
                                <td>
                                    @php
                                        $estadoClases = [
                                            'PENDIENTE' => 'bg-warning',
                                            'EN_EVALUACION' => 'bg-info',
                                            'APROBADA' => 'bg-success',
                                            'RECHAZADA' => 'bg-danger',
                                            'CANCELADA' => 'bg-secondary',
                                            'EN_EJECUCION' => 'bg-primary',
                                            'FINALIZADA' => 'bg-success',
                                            'Activo' => 'bg-success'
                                        ];
                                    @endphp
                                    <span class="badge {{ $estadoClases[$subvencion->estado_subvencion] ?? 'bg-secondary' }}">
                                        {{ $subvencion->estado_subvencion ?? 'Sin estado' }}
                                    </span>
                                </td>
                                <td>
                                    @if($subvencion->proyecto)
                                        <div class="fw-medium text-success">
                                            {{ Str::limit($subvencion->proyecto->titulo, 30) }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $subvencion->proyecto->codigo ?? 'PROY-' . $subvencion->proyecto->id_proyecto }}
                                        </small>
                                    @else
                                        <span class="text-muted fst-italic">Sin proyecto</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $subvencion->fecha_inicio_subvencion ? $subvencion->fecha_inicio_subvencion->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <div class="btn-group-sm" role="group">
                                        <button 
                                            wire:click="verSubvencion({{ $subvencion->id_proyecto }})" 
                                            class="btn btn-outline-primary btn-sm" 
                                            title="Ver detalles"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button 
                                            wire:click="abrirModalEditar({{ $subvencion->id_proyecto }})" 
                                            class="btn btn-outline-warning btn-sm" 
                                            title="Editar"
                                        >
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button 
                                            wire:click="confirmarEliminar({{ $subvencion->id_proyecto }})" 
                                            class="btn btn-outline-danger btn-sm" 
                                            title="Eliminar"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            @if($subvenciones->hasPages())
                <div class="pagination-section">
                    <div class="pagination-info">
                        Mostrando {{ $subvenciones->firstItem() }} a {{ $subvenciones->lastItem() }} de {{ $subvenciones->total() }} resultados
                    </div>
                    {{ $subvenciones->links() }}
                </div>
            @endif
        @else
            {{-- Estado vacío --}}
            <div class="empty-state">
                <i class="fas fa-coins"></i>
                <h6>No hay subvenciones registradas</h6>
                <p class="text-muted">
                    @if($search || $filtroEstado || $filtroEntidad)
                        No se encontraron subvenciones que coincidan con los criterios de búsqueda.
                        <br>
                        <button wire:click="limpiarBusqueda" class="btn btn-link p-0">
                            Limpiar búsqueda y filtros
                        </button>
                    @else
                        Comienza agregando tu primera subvención haciendo clic en "Nueva Subvención".
                    @endif
                </p>
            </div>
        @endif
    </div>

    {{-- ===== MODAL CREAR SUBVENCIÓN ===== --}}
    @if($showCreateModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle"></i>
                            Nueva Subvención
                        </h5>
                        <button wire:click="cerrarModalCrear" class="btn btn-secondary btn-sm btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        {{-- ⭐ FORMULARIO COMPLETO AQUÍ --}}
                        <div class="row">
                            <!-- SECCIÓN 1: INFORMACIÓN BÁSICA -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Información Básica
                                </h6>
                                <div class="row">
                                    <!-- Código de Subvención -->
                                    <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="text" 
                                                wire:model="codigo_subvencion" 
                                                class="form-control" 
                                                id="codigo_subvencion" 
                                                placeholder="Código automático"
                                                readonly
                                            >
                                            <label for="codigo_subvencion">
                                                <i class="fas fa-hashtag me-1"></i>Código Subvención
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Estado -->
                                    <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <select 
                                                wire:model="estado_subvencion" 
                                                class="form-select" 
                                                id="estado_subvencion"
                                            >
                                                <option value="Activo">Activo</option>
                                                <option value="PENDIENTE">Pendiente</option>
                                                <option value="EN_EVALUACION">En Evaluación</option>
                                                <option value="APROBADA">Aprobada</option>
                                                <option value="RECHAZADA">Rechazada</option>
                                                <option value="CANCELADA">Cancelada</option>
                                                <option value="EN_EJECUCION">En Ejecución</option>
                                                <option value="FINALIZADA">Finalizada</option>
                                            </select>
                                            <label for="estado_subvencion">
                                                <i class="fas fa-flag me-1"></i>Estado
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Búsqueda de Proyecto -->
                                    <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <select 
                                                wire:model="id_proyecto_selected" 
                                                class="form-select" 
                                                id="id_proyecto_selected"
                                                wire:change="seleccionarProyecto"
                                            >
                                                <option value="">Seleccionar proyecto (opcional)</option>
                                                @foreach($proyectosDisponibles as $proyecto)
                                                    <option value="{{ $proyecto->id_proyecto }}">
                                                        {{ $proyecto->codigo ?? 'PROY-' . $proyecto->id_proyecto }} - {{ Str::limit($proyecto->titulo, 40) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="id_proyecto_selected">
                                                <i class="fas fa-project-diagram me-1"></i>Proyecto Asociado
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                {{-- Información del proyecto seleccionado --}}
                                @if($proyectoSeleccionado)
                                    <div class="alert alert-info mt-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-lightbulb me-2"></i>
                                            <div>
                                                <strong>Proyecto seleccionado:</strong> {{ $proyectoSeleccionado->titulo }}<br>
                                                <small>
                                                    <strong>Código:</strong> {{ $proyectoSeleccionado->codigo ?? 'PROY-' . $proyectoSeleccionado->id_proyecto }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- SECCIÓN 2: DETALLES DE LA SUBVENCIÓN -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-file-alt me-2"></i>
                                    Detalles de la Subvención
                                </h6>
                                <div class="row">
                                    <!-- Nombre de la Subvención -->
                                    <div class="col-12 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="text" 
                                                wire:model="nombre_subvencion" 
                                                class="form-control @error('nombre_subvencion') is-invalid @enderror" 
                                                id="nombre_subvencion" 
                                                placeholder="Nombre completo de la subvención"
                                                required
                                            >
                                            <label for="nombre_subvencion">
                                                <i class="fas fa-signature me-1"></i>Nombre de la Subvención *
                                            </label>
                                            @error('nombre_subvencion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Entidad Financiadora -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="text" 
                                                wire:model="entidad_financiadora" 
                                                class="form-control @error('entidad_financiadora') is-invalid @enderror" 
                                                id="entidad_financiadora" 
                                                placeholder="Nombre de la entidad"
                                                list="entidades_existentes"
                                                required
                                            >
                                            <label for="entidad_financiadora">
                                                <i class="fas fa-university me-1"></i>Entidad Financiadora *
                                            </label>
                                            <datalist id="entidades_existentes">
                                                @foreach($entidadesFinanciadoras as $entidad)
                                                    <option value="{{ $entidad }}">
                                                @endforeach
                                            </datalist>
                                            @error('entidad_financiadora')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Monto de la Subvención -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="number" 
                                                wire:model="monto_subvencion" 
                                                class="form-control @error('monto_subvencion') is-invalid @enderror" 
                                                id="monto_subvencion" 
                                                placeholder="0.00"
                                                step="0.01"
                                                min="0"
                                                required
                                            >
                                            <label for="monto_subvencion">
                                                <i class="fas fa-dollar-sign me-1"></i>Monto Subvención (S/.) *
                                            </label>
                                            @error('monto_subvencion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 3: FECHAS -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-calendar me-2"></i>
                                    Fechas de la Subvención
                                </h6>
                                <div class="row">
                                    <!-- Fecha de Inicio -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="date" 
                                                wire:model="fecha_inicio_subvencion" 
                                                class="form-control @error('fecha_inicio_subvencion') is-invalid @enderror" 
                                                id="fecha_inicio_subvencion"
                                                required
                                            >
                                            <label for="fecha_inicio_subvencion">
                                                <i class="fas fa-play me-1"></i>Fecha de Inicio *
                                            </label>
                                            @error('fecha_inicio_subvencion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Fecha de Fin -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="date" 
                                                wire:model="fecha_fin_subvencion" 
                                                class="form-control @error('fecha_fin_subvencion') is-invalid @enderror" 
                                                id="fecha_fin_subvencion"
                                            >
                                            <label for="fecha_fin_subvencion">
                                                <i class="fas fa-stop me-1"></i>Fecha de Fin
                                            </label>
                                            @error('fecha_fin_subvencion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 4: OBSERVACIONES -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-sticky-note me-2"></i>
                                    Información Adicional
                                </h6>
                                <div class="form-floating">
                                    <textarea 
                                        wire:model="observaciones" 
                                        class="form-control" 
                                        id="observaciones" 
                                        placeholder="Observaciones adicionales..."
                                        style="height: 100px"
                                    ></textarea>
                                    <label for="observaciones">
                                        <i class="fas fa-comment me-1"></i>Observaciones
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalCrear" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="guardarSubvencion" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Guardar Subvención
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ===== MODAL EDITAR SUBVENCIÓN ===== --}}
    @if($showEditModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit"></i>
                            Editar Subvención
                        </h5>
                        <button wire:click="cerrarModalEditar" class="btn btn-secondary btn-sm btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        {{-- ⭐ MISMO FORMULARIO PARA EDITAR --}}
                        <div class="row">
                            <!-- SECCIÓN 1: INFORMACIÓN BÁSICA -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Información Básica
                                </h6>
                                <div class="row">
                                    <!-- Código de Subvención -->
                                    <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="text" 
                                                wire:model="codigo_subvencion" 
                                                class="form-control" 
                                                id="codigo_subvencion_edit" 
                                                placeholder="Código automático"
                                                readonly
                                            >
                                            <label for="codigo_subvencion_edit">
                                                <i class="fas fa-hashtag me-1"></i>Código Subvención
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Estado -->
                                    <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <select 
                                                wire:model="estado_subvencion" 
                                                class="form-select" 
                                                id="estado_subvencion_edit"
                                            >
                                                <option value="Activo">Activo</option>
                                                <option value="PENDIENTE">Pendiente</option>
                                                <option value="EN_EVALUACION">En Evaluación</option>
                                                <option value="APROBADA">Aprobada</option>
                                                <option value="RECHAZADA">Rechazada</option>
                                                <option value="CANCELADA">Cancelada</option>
                                                <option value="EN_EJECUCION">En Ejecución</option>
                                                <option value="FINALIZADA">Finalizada</option>
                                            </select>
                                            <label for="estado_subvencion_edit">
                                                <i class="fas fa-flag me-1"></i>Estado
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Búsqueda de Proyecto -->
                                    <div class="col-md-4 mb-3">
                                        <div class="form-floating">
                                            <select 
                                                wire:model="id_proyecto_selected" 
                                                class="form-select" 
                                                id="id_proyecto_selected_edit"
                                                wire:change="seleccionarProyecto"
                                            >
                                                <option value="">Seleccionar proyecto (opcional)</option>
                                                @foreach($proyectosDisponibles as $proyecto)
                                                    <option value="{{ $proyecto->id_proyecto }}">
                                                        {{ $proyecto->codigo ?? 'PROY-' . $proyecto->id_proyecto }} - {{ Str::limit($proyecto->titulo, 40) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="id_proyecto_selected_edit">
                                                <i class="fas fa-project-diagram me-1"></i>Proyecto Asociado
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 2: DETALLES DE LA SUBVENCIÓN -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-file-alt me-2"></i>
                                    Detalles de la Subvención
                                </h6>
                                <div class="row">
                                    <!-- Nombre de la Subvención -->
                                    <div class="col-12 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="text" 
                                                wire:model="nombre_subvencion" 
                                                class="form-control @error('nombre_subvencion') is-invalid @enderror" 
                                                id="nombre_subvencion_edit" 
                                                placeholder="Nombre completo de la subvención"
                                                required
                                            >
                                            <label for="nombre_subvencion_edit">
                                                <i class="fas fa-signature me-1"></i>Nombre de la Subvención *
                                            </label>
                                            @error('nombre_subvencion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Entidad Financiadora -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="text" 
                                                wire:model="entidad_financiadora" 
                                                class="form-control @error('entidad_financiadora') is-invalid @enderror" 
                                                id="entidad_financiadora_edit" 
                                                placeholder="Nombre de la entidad"
                                                required
                                            >
                                            <label for="entidad_financiadora_edit">
                                                <i class="fas fa-university me-1"></i>Entidad Financiadora *
                                            </label>
                                            @error('entidad_financiadora')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Monto de la Subvención -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="number" 
                                                wire:model="monto_subvencion" 
                                                class="form-control @error('monto_subvencion') is-invalid @enderror" 
                                                id="monto_subvencion_edit" 
                                                placeholder="0.00"
                                                step="0.01"
                                                min="0"
                                                required
                                            >
                                            <label for="monto_subvencion_edit">
                                                <i class="fas fa-dollar-sign me-1"></i>Monto Subvención (S/.) *
                                            </label>
                                            @error('monto_subvencion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 3: FECHAS -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-calendar me-2"></i>
                                    Fechas de la Subvención
                                </h6>
                                <div class="row">
                                    <!-- Fecha de Inicio -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="date" 
                                                wire:model="fecha_inicio_subvencion" 
                                                class="form-control @error('fecha_inicio_subvencion') is-invalid @enderror" 
                                                id="fecha_inicio_subvencion_edit"
                                                required
                                            >
                                            <label for="fecha_inicio_subvencion_edit">
                                                <i class="fas fa-play me-1"></i>Fecha de Inicio *
                                            </label>
                                            @error('fecha_inicio_subvencion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Fecha de Fin -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-floating">
                                            <input 
                                                type="date" 
                                                wire:model="fecha_fin_subvencion" 
                                                class="form-control @error('fecha_fin_subvencion') is-invalid @enderror" 
                                                id="fecha_fin_subvencion_edit"
                                            >
                                            <label for="fecha_fin_subvencion_edit">
                                                <i class="fas fa-stop me-1"></i>Fecha de Fin
                                            </label>
                                            @error('fecha_fin_subvencion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 4: OBSERVACIONES -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-sticky-note me-2"></i>
                                    Información Adicional
                                </h6>
                                <div class="form-floating">
                                    <textarea 
                                        wire:model="observaciones" 
                                        class="form-control" 
                                        id="observaciones_edit" 
                                        placeholder="Observaciones adicionales..."
                                        style="height: 100px"
                                    ></textarea>
                                    <label for="observaciones_edit">
                                        <i class="fas fa-comment me-1"></i>Observaciones
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEditar" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="actualizarSubvencion" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Actualizar Subvención
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ===== MODAL VER SUBVENCIÓN ===== --}}
    @if($showViewModal && $selectedSubvencion)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye"></i>
                            Detalles de la Subvención
                        </h5>
                        <button wire:click="cerrarModalVer" class="btn btn-secondary btn-sm btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Código:</label>
                                <p>{{ $selectedSubvencion->codigo_subvencion ?? 'No asignado' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Estado:</label>
                                <p>
                                    @php
                                        $estadoClases = [
                                            'PENDIENTE' => 'bg-warning',
                                            'EN_EVALUACION' => 'bg-info',
                                            'APROBADA' => 'bg-success',
                                            'RECHAZADA' => 'bg-danger',
                                            'CANCELADA' => 'bg-secondary',
                                            'EN_EJECUCION' => 'bg-primary',
                                            'FINALIZADA' => 'bg-success',
                                            'Activo' => 'bg-success'
                                        ];
                                    @endphp
                                    <span class="badge {{ $estadoClases[$selectedSubvencion->estado_subvencion] ?? 'bg-secondary' }}">
                                        {{ $selectedSubvencion->estado_subvencion ?? 'Sin estado' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Nombre:</label>
                                <p>{{ $selectedSubvencion->nombre_subvencion ?? 'Sin nombre' }}</p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Entidad Financiadora:</label>
                                <p>{{ $selectedSubvencion->entidad_financiadora ?? 'Sin entidad' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Monto:</label>
                                <p class="text-primary fw-bold">S/. {{ number_format($selectedSubvencion->monto_subvencion ?? 0, 2) }}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Fecha Inicio:</label>
                                <p>{{ $selectedSubvencion->fecha_inicio_subvencion ? $selectedSubvencion->fecha_inicio_subvencion->format('d/m/Y') : 'No definida' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Fecha Fin:</label>
                                <p>{{ $selectedSubvencion->fecha_fin_subvencion ? $selectedSubvencion->fecha_fin_subvencion->format('d/m/Y') : 'No definida' }}</p>
                            </div>
                        </div>

                        @if($selectedSubvencion->proyecto)
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Proyecto Asociado:</label>
                                    <div class="alert alert-info">
                                        <i class="fas fa-project-diagram me-2"></i>
                                        <strong>{{ $selectedSubvencion->proyecto->titulo }}</strong><br>
                                        <small>Código: {{ $selectedSubvencion->proyecto->codigo ?? 'PROY-' . $selectedSubvencion->proyecto->id_proyecto }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($selectedSubvencion->observaciones)
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Observaciones:</label>
                                    <p>{{ $selectedSubvencion->observaciones }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalVer" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i> Cerrar
                        </button>
                        <button wire:click="abrirModalEditar({{ $selectedSubvencion->id_proyecto }})" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i> Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ===== MODAL CONFIRMAR ELIMINAR ===== --}}
    @if($showDeleteModal && $selectedSubvencion)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle"></i>
                            Confirmar Eliminación
                        </h5>
                        <button wire:click="cerrarModalEliminar" class="btn btn-secondary btn-sm btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert-custom warning">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle alert-icon"></i>
                                <div>
                                    <div class="alert-heading">¿Estás seguro?</div>
                                    <p class="mb-0">
                                        Esta acción eliminará la subvención "<strong>{{ $selectedSubvencion->nombre_subvencion ?? 'Sin nombre' }}</strong>" 
                                        de forma permanente y no se podrá deshacer.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEliminar" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="eliminarSubvencion" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i> Eliminar Definitivamente
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    /* Estilos adicionales para el formulario */
    .form-floating > label {
        color: #6c757d;
        font-weight: 500;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .alert {
        border-radius: 10px;
        border: none;
    }

    .alert-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border-left: 4px solid #2196f3;
    }

    h6.text-primary {
        color: #667eea !important;
        font-weight: 600;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 0.5rem;
    }

    /* Mejoras para el datalist */
    .form-control[list]::-webkit-calendar-picker-indicator {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    }

    /* Animaciones suaves */
    .form-control, .form-select {
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        transform: translateY(-1px);
    }

    /* Estilos para botones */
    .btn {
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #667eea;
        border-color: #667eea;
    }

    .btn-primary:hover {
        background-color: #5a6dd9;
        border-color: #5a6dd9;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #5c636a;
        border-color: #5c636a;
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    .btn-danger:hover {
        background-color: #c82333;
        border-color: #c82333;
    }

    .btn-outline-primary:hover {
        background-color: #667eea;
        color: #fff;
    }

    .btn-outline-warning:hover {
        background-color: #ffc107;
        color: #fff;
    }

    .btn-outline-danger:hover {
        background-color: #dc3545;
        color: #fff;
    }

    .btn-close-custom {
        background: none;
        border: none;
        font-size: 1.2rem;
        color: #6c757d;
    }

    .btn-close-custom:hover {
        color: #343a40;
    }
</style>
@endpush

@push('scripts')
<script>
console.log('🚀 Componente proyectos-subvenciones.blade.php cargado');

// ⭐ TU CÓDIGO QUE FUNCIONA ADAPTADO PARA SUBVENCIONES
$wire.on('mostrar-alerta', (data) => {
    console.log('🔔 Evento mostrar-alerta recibido:', data);
    const evento = data[0];

    // Configuración de iconos y colores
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
        console.warn('⚠️ SweetAlert2 no disponible, usando fallback');
        // Fallback nativo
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
        notification.innerHTML = `<strong>${eventConfig.title}</strong><br>${evento.mensaje}`;
        document.body.appendChild(notification);
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease-in';
            setTimeout(() => notification.remove(), 300);
        }, 4000);
    }
});

// ⭐ EVENTOS ESPECÍFICOS PARA SUBVENCIONES
$wire.on('subvencion-creada', (data) => {
    console.log('✅ Subvención creada');
    $wire.dispatch('mostrar-alerta', [{ 
        tipo: 'success', 
        mensaje: 'La subvención se ha registrado exitosamente' 
    }]);
});

$wire.on('subvencion-actualizada', (data) => {
    console.log('✅ Subvención actualizada');
    $wire.dispatch('mostrar-alerta', [{ 
        tipo: 'success', 
        mensaje: 'Los cambios se han guardado correctamente' 
    }]);
});

$wire.on('subvencion-eliminada', (data) => {
    console.log('✅ Subvención eliminada');
    $wire.dispatch('mostrar-alerta', [{ 
        tipo: 'success', 
        mensaje: 'La subvención se ha eliminado correctamente' 
    }]);
});

$wire.on('error-validacion', (data) => {
    console.log('❌ Error de validación');
    $wire.dispatch('mostrar-alerta', [{ 
        tipo: 'error', 
        mensaje: 'Por favor, revisa los campos marcados en rojo' 
    }]);
});

// ⭐ MANEJO DE MODALES MEJORADO
$wire.on('modal-opened', () => {
    console.log('🔓 Modal abierto');
    document.body.style.overflow = 'hidden';
    document.body.style.paddingRight = '15px'; // Compensar scrollbar
});

$wire.on('modal-closed', () => {
    console.log('🔒 Modal cerrado');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
});

// ⭐ CONFIRMAR ELIMINACIÓN
$wire.on('confirmar-eliminacion', (data) => {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $wire.call('eliminarSubvencionConfirmado');
            }
        });
    }
});

// ⭐ CERRAR MODALES CON ESCAPE (método específico)
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (document.querySelector('.livewire-modal-overlay')) {
            // Intentar cerrar cualquier modal abierto
            if (typeof $wire.cerrarModalCrear === 'function') $wire.cerrarModalCrear();
            if (typeof $wire.cerrarModalEditar === 'function') $wire.cerrarModalEditar();
            if (typeof $wire.cerrarModalVer === 'function') $wire.cerrarModalVer();
            if (typeof $wire.cerrarModalEliminar === 'function') $wire.cerrarModalEliminar();
        }
    }
});

// ⭐ PREVENIR CIERRE ACCIDENTAL DEL MODAL
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('livewire-modal-overlay')) {
        e.preventDefault();
    }
});

// ⭐ GUARDAR CON CTRL+S
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        const saveButton = document.querySelector('[wire\\:click="guardarSubvencion"]') || 
                          document.querySelector('[wire\\:click="actualizarSubvencion"]');
        if (saveButton) {
            console.log('💾 Guardando con Ctrl+S');
            saveButton.click();
        }
    }
});

// ⭐ ANIMACIONES CSS (de tu código que funciona)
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

console.log('✅ Todos los eventos del componente Livewire configurados');
</script>
@endpush