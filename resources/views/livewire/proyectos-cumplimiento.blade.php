@php
use Carbon\Carbon;
@endphp

<div>
    {{-- Mensajes Flash --}}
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

    {{-- Header Principal (estilo imagen 2) --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-clipboard-list text-primary"></i> Cumplimientos
            </h1>
            <p class="text-muted mb-0">Gestión de cumplimientos de proyectos</p>
        </div>
        
        <div class="d-flex align-items-center gap-3 flex-1" style="max-width: 900px; justify-content: flex-end;">
            <div class="search-container flex-1">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Buscar por proyecto, ID, estado..." wire:model.live.debounce.300ms="search" />
                @if($search)
                    <button class="search-clear-btn" type="button" wire:click="limpiarBusqueda">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
            
            <div class="d-flex gap-2 flex-shrink-0">
                <button class="btn-register" wire:click="abrirModalCrear">
                    <i class="bi bi-plus-lg me-1"></i>
                    <span>Nuevo Cumplimiento</span>
                </button>
                <a href="{{ route('proyectos.subvenciones') }}" class="btn-nav-secondary">
                    <i class="fas fa-hand-holding-usd me-1"></i>
                    <span>Subvenciones</span>
                </a>
                <a href="{{ route('proyectos.informes') }}" class="btn-nav-secondary">
                    <i class="fas fa-file-alt me-1"></i>
                    <span>Informes</span>
                </a>
            </div>
        </div>
    </div>

    {{-- KPIs (estilo imagen 2) --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                    <div class="fw-bold">{{ $estadisticas['total'] ?? 0 }}</div>
                    <div class="text-muted small">Total cumplimientos</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="fw-bold">{{ $estadisticas['completados'] ?? 0 }}</div>
                    <div class="text-muted small">Completados</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fff7ed;color:#f59e0b">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div>
                    <div class="fw-bold">{{ $estadisticas['en_progreso'] ?? 0 }}</div>
                    <div class="text-muted small">En proceso</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#dcfce7;color:#16a34a">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="fw-bold">{{ $estadisticas['retrasados'] ?? 0 }}</div>
                    <div class="text-muted small">Retrasados</div>
                </div>
            </div>
        </div>
    </div>
    {{-- Filtros CORREGIDOS --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" wire:model.live="filtroEstado">
                        <option value="">Todos</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="En Progreso">En Progreso</option>
                        <option value="Completado">Completado</option>
                        <option value="Retrasado">Retrasado</option>
                        <option value="En Riesgo">En Riesgo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Proyecto</label>
                    <select class="form-select" wire:model.live="filtroProyecto">
                        <option value="">Todos</option>
                        @forelse($proyectosParaFiltro as $proyecto)
                            <option value="{{ $proyecto->id_proyecto }}">{{ $proyecto->titulo }}</option>
                        @empty
                            <option value="" disabled>No hay proyectos disponibles</option>
                        @endforelse
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Desde</label>
                    <input type="date" class="form-control" wire:model.live="filtroDesde" />
                </div>
                <div class="col-md-2">
                    <label class="form-label">Hasta</label>
                    <input type="date" class="form-control" wire:model.live="filtroHasta" />
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="soloActivos" wire:model.live="soloActivos">
                        <label class="form-check-label" for="soloActivos">Solo activos</label>
                    </div>
                </div>
            </div>
            
            {{-- Botón para limpiar filtros --}}
            <div class="row mt-3">
                <div class="col-12">
                    <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="limpiarFiltros">
                        <i class="fas fa-times me-1"></i>Limpiar Filtros
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla (estilo imagen 2) --}}
    <div class="table-section">
        <div class="table-responsive">
            <table class="table table-hover" width="100%">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;"></th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('id_proyecto_subvencionado')">
                                <span>ID Proyecto</span>
                                @if ($sortField === 'id_proyecto_subvencionado')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('proyecto.titulo')">
                                <span>Proyecto</span>
                                @if ($sortField === 'proyecto.titulo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('titulo')">
                                <span>Título del Cumplimiento</span>
                                @if ($sortField === 'titulo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>Estado</th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('porcentaje_avance')">
                                <span>% Avance</span>
                                @if ($sortField === 'porcentaje_avance')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>Informes</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cumplimientos as $cumplimiento)
                        {{-- Fila principal --}}
                        <tr wire:key="cumplimiento-{{ $cumplimiento->id }}">
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" 
                                        wire:click="toggleFila({{ $cumplimiento->id }})"
                                        style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-{{ in_array($cumplimiento->id, $filasExpandidas) ? 'chevron-down' : 'chevron-right' }}"></i>
                                </button>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $cumplimiento->id_proyecto_subvencionado }}</span>
                            </td>
                            <td>
                                <div>
                                    <div class="fw-bold text-dark mb-2" style="font-size: 1.05rem; line-height: 1.4;">
                                        {{ Str::limit($cumplimiento->proyecto->titulo ?? 'Sin título', 55) }}
                                    </div>
                                </div>
                            </td>
                            <td>{{ Str::limit($cumplimiento->titulo ?? '', 30) }}</td>
                            <td>
                                @if($cumplimiento->estado === 'Completado')
                                    <span class="badge bg-success">{{ $cumplimiento->estado }}</span>
                                @elseif($cumplimiento->estado === 'En Progreso')
                                    <span class="badge bg-primary">{{ $cumplimiento->estado }}</span>
                                @elseif($cumplimiento->estado === 'Retrasado')
                                    <span class="badge bg-danger">{{ $cumplimiento->estado }}</span>
                                @else
                                    <span class="badge bg-warning">{{ $cumplimiento->estado }}</span>
                                @endif
                            </td>
                            <td>
                                @if($cumplimiento->porcentaje_avance)
                                    <span class="badge bg-success">{{ $cumplimiento->porcentaje_avance }}%</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $totalInformes = $this->contarInformesCompletados($cumplimiento->id);
                                    $totalGastos = $this->calcularTotalGastos($cumplimiento->id);
                                @endphp
                                <div>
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
                                    <button type="button" class="btn btn-outline-primary" wire:click="verCumplimiento({{ $cumplimiento->id }})" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" wire:click="editarCumplimiento({{ $cumplimiento->id }})" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" wire:click="confirmarEliminar({{ $cumplimiento->id }})" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Fila expandida --}}
                        @if(in_array($cumplimiento->id, $filasExpandidas))
                            <tr class="expanded-row" wire:key="expanded-{{ $cumplimiento->id }}">
                                <td colspan="8" style="background: #f8f9fa; padding: 2rem; border-left: 4px solid #4f46e5;">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0">
                                            <i class="fas fa-calendar-alt me-2"></i>
                                            Informes Mensuales - {{ $cumplimiento->titulo }}
                                        </h6>
                                        <button type="button" class="btn btn-success btn-sm rounded-circle"
                                                wire:click="abrirModalCrearInforme({{ $cumplimiento->id }})"
                                                style="width: 36px; height: 36px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    
                                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; margin: 1.5rem 0;">
                                        @php
                                            $informesMensuales = $this->obtenerInformesPorCumplimiento($cumplimiento->id);
                                        @endphp
                                        
                                        @foreach($informesMensuales as $mesData)
                                            <div class="mes-card {{ $mesData->tiene_informe ? 'completado' : 'pendiente' }}" 
                                                 style="background: white; border: 2px solid {{ $mesData->tiene_informe ? '#10b981' : '#f59e0b' }}; 
                                                        border-radius: 8px; padding: 1rem; cursor: pointer; transition: all 0.2s ease;"
                                                 wire:click="abrirModalInforme({{ $cumplimiento->id }}, '{{ $mesData->nombre_mes }}')">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="fw-bold">{{ $mesData->nombre_mes }}</span>
                                                    @if($mesData->tiene_informe)
                                                        <i class="fas fa-edit text-primary"></i>
                                                    @else
                                                        <i class="fas fa-plus-circle text-success"></i>
                                                    @endif
                                                </div>
                                                
                                                @if($mesData->tiene_informe)
                                                    <div class="d-flex justify-content-between">
                                                        <small class="text-muted">Gasto:</small>
                                                        <strong class="text-success">${{ number_format($mesData->gasto, 0) }}</strong>
                                                    </div>
                                                    <span class="badge {{ $mesData->informe->estado === 'Listo' ? 'bg-success' : 'bg-primary' }} mt-2">
                                                        {{ $mesData->informe->estado }}
                                                    </span>
                                                    @if($mesData->fecha_informe)
                                                        <small class="text-muted d-block mt-1">
                                                            {{ Carbon::parse($mesData->fecha_informe)->format('d/m/Y') }}
                                                        </small>
                                                    @endif
                                                @else
                                                    <small class="text-primary">Click para agregar</small>
                                                    <strong class="text-muted d-block">$0</strong>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    {{-- Resumen --}}
                                    <div class="row mt-3">
                                        <div class="col-md-4 text-center p-3 bg-white rounded">
                                            <div class="h4 text-primary">{{ $this->contarInformesCompletados($cumplimiento->id) }}</div>
                                            <small class="text-muted">Informes Completados</small>
                                        </div>
                                        <div class="col-md-4 text-center p-3 bg-white rounded">
                                            <div class="h4 text-success">${{ number_format($this->calcularTotalGastos($cumplimiento->id), 0) }}</div>
                                            <small class="text-muted">Total Gastos</small>
                                        </div>
                                        <div class="col-md-4 text-center p-3 bg-white rounded">
                                            <div class="h4 text-warning">{{ 12 - $this->contarInformesCompletados($cumplimiento->id) }}</div>
                                            <small class="text-muted">Pendientes</small>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state text-center py-4">
                                    @if($search)
                                        <span>No se encontraron cumplimientos para "{{ $search }}"</span>
                                    @else
                                        <span>No hay cumplimientos registrados.</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginación --}}
    @if($cumplimientos->hasPages())
        <div class="pagination-section">
            <div class="pagination-info">
                <i class="fas fa-info-circle me-2"></i> 
                Mostrando {{ $cumplimientos->firstItem() ?? 0 }} al {{ $cumplimientos->lastItem() ?? 0 }} 
                de {{ $cumplimientos->total() }} cumplimientos
            </div>
            <div>{{ $cumplimientos->links() }}</div>
        </div>
    @endif

    {{-- MODALES (mantener los mismos) --}}
    {{-- Modal Ver --}}
    @if($showViewModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-clipboard-list"></i> Detalles del Cumplimiento
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalVer">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        @if($selectedCumplimiento)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tr><th>ID Cumplimiento</th><td>{{ $selectedCumplimiento->id }}</td></tr>
                                    <tr><th>Proyecto</th><td>{{ $selectedCumplimiento->proyecto->titulo ?? 'ID: ' . $selectedCumplimiento->id_proyecto_subvencionado }}</td></tr>
                                    <tr><th>Título</th><td>{{ $selectedCumplimiento->titulo ?? '' }}</td></tr>
                                    <tr><th>Estado</th><td><span class="badge bg-{{ $selectedCumplimiento->estado === 'Completado' ? 'success' : 'primary' }}">{{ $selectedCumplimiento->estado }}</span></td></tr>
                                    <tr><th>Avance</th><td>{{ $selectedCumplimiento->porcentaje_avance }}%</td></tr>
                                </table>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">Cerrar</button>
                        <button type="button" class="btn btn-warning" wire:click="editarCumplimiento({{ $selectedCumplimiento->id ?? 0 }})">Editar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Crear/Editar COMPLETO como imagen original --}}
    @if($showCreateModal || $showEditModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; border: none;">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-clipboard-list me-2"></i>{{ $showEditModal ? 'Editar Cumplimiento' : 'Nuevo Cumplimiento' }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}" aria-label="Close">
                            ×
                        </button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="{{ $showCreateModal ? 'guardarCumplimiento' : 'actualizarCumplimiento' }}">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Proyecto Subvencionado *</label>
                                    @if($showCreateModal)
                                        <select class="form-select @error('id_proyecto_subvencionado') is-invalid @enderror" 
                                                wire:model.live="id_proyecto_subvencionado" required>
                                            <option value="">Seleccionar proyecto subvencionado</option>
                                            @forelse($proyectosDisponibles as $proyecto)
                                                <option value="{{ $proyecto->id_proyecto }}">{{ $proyecto->titulo }}</option>
                                            @empty
                                                <option value="" disabled>No hay proyectos subvencionados disponibles para {{ date('Y') }}</option>
                                            @endforelse
                                        </select>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Solo se muestran proyectos con subvenciones activas del año {{ date('Y') }} que no tengan cumplimiento registrado.
                                        </small>
                                    @else
                                        <input type="text" class="form-control" 
                                            value="{{ $selectedCumplimiento->proyecto->titulo ?? 'ID: ' . $selectedCumplimiento->id_proyecto_subvencionado }}" disabled>
                                        <small class="text-muted">
                                            <i class="fas fa-lock me-1"></i>
                                            El proyecto no se puede cambiar al editar un cumplimiento.
                                        </small>
                                        <input type="hidden" wire:model="id_proyecto_subvencionado" value="{{ $selectedCumplimiento->id_proyecto_subvencionado ?? '' }}">
                                    @endif
                                    @error('id_proyecto_subvencionado')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Título del Cumplimiento *</label>
                                    <input type="text" class="form-control @error('titulo') is-invalid @enderror" wire:model.live="titulo" required>
                                    @error('titulo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Porcentaje de Avance (%) *</label>
                                    <input type="number" class="form-control @error('porcentaje_avance') is-invalid @enderror" 
                                           wire:model.live="porcentaje_avance" min="0" max="100" required>
                                    @error('porcentaje_avance')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                                    @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de Inicio</label>
                                    <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" wire:model.live="fecha_inicio">
                                    @error('fecha_inicio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de Vencimiento *</label>
                                    <input type="date" class="form-control @error('fecha_vencimiento') is-invalid @enderror" wire:model.live="fecha_vencimiento" required>
                                    @error('fecha_vencimiento')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de Completado</label>
                                    <input type="date" class="form-control @error('fecha_completado') is-invalid @enderror" 
                                           wire:model.live="fecha_completado" @if($estado !== 'Completado') disabled @endif>
                                    @error('fecha_completado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <small class="text-muted">Se completa automáticamente al marcar como "Completado"</small>
                                </div>
                            </div>

                            {{-- INFORMACIÓN DE LA SUBVENCIÓN SELECCIONADA --}}
                            @if($showCreateModal && $id_proyecto_subvencionado)
                                @php
                                    $proyectoSeleccionado = $proyectosDisponibles->where('id_proyecto', $id_proyecto_subvencionado)->first();
                                @endphp
                                @if($proyectoSeleccionado)
                                    <div class="alert alert-info">
                                        <h6><i class="fas fa-info-circle me-2"></i>Información de la Subvención</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong>Proyecto:</strong> {{ $proyectoSeleccionado->proyecto_titulo ?? 'Sin título' }}<br>
                                                <strong>Subvención:</strong> {{ $proyectoSeleccionado->nombre_subvencion ?? 'Sin nombre' }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Monto:</strong> ${{ number_format($proyectoSeleccionado->monto_subvencion ?? 0, 0) }}<br>
                                                <strong>Entidad:</strong> {{ $proyectoSeleccionado->entidad_financiadora ?? 'Sin entidad' }}
                                            </div>
                                        </div>
                                        @if(isset($proyectoSeleccionado->codigo) && $proyectoSeleccionado->codigo)
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    <strong>Código:</strong> {{ $proyectoSeleccionado->codigo }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endif

                            @if($showEditModal && $selectedCumplimiento)
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Modo Edición</h6>
                                    <p class="mb-0">Está editando el cumplimiento del proyecto: <strong>{{ $selectedCumplimiento->proyecto->titulo ?? 'ID: ' . $selectedCumplimiento->id_proyecto_subvencionado }}</strong></p>
                                    <p class="mb-0"><small>El proyecto asociado no puede modificarse una vez creado el cumplimiento.</small></p>
                                </div>
                            @endif

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}">
                                    <i class="fas fa-times me-2"></i>Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>{{ $showEditModal ? 'Actualizar' : 'Guardar' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Eliminar --}}
    @if($showDeleteModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Confirmar Eliminación</h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalEliminar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        @if($selectedCumplimiento)
                            <p>¿Eliminar el cumplimiento <strong>{{ $selectedCumplimiento->titulo }}</strong>?</p>
                            <p>Esta acción no se puede deshacer.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalEliminar">Cancelar</button>
                        <button type="button" class="btn btn-danger" wire:click="eliminarCumplimiento">Eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Informe (mantener tu estructura completa) --}}
    @if($showInformeModal)
        {{-- Aquí va tu modal completo de informe actual --}}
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
                        {{-- Tu formulario completo actual de informe --}}
                        <form wire:submit.prevent="guardarInforme">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mes *</label>
                                    <select class="form-select" wire:model.live="informe_mes" required {{ $modoEdicionInforme ? 'disabled' : '' }}>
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
                                    @error('informe_mes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Estado *</label>
                                    <select class="form-select" wire:model.live="informe_estado" required>
                                        <option value="">Seleccionar estado</option>
                                        <option value="Borrador">Borrador</option>
                                        <option value="En Progreso">En Progreso</option>
                                        <option value="Listo">Listo</option>
                                        <option value="Enviado">Enviado</option>
                                    </select>
                                    @error('informe_estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Responsable</label>
                                    <input type="text" class="form-control" wire:model.live="informe_responsable">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gasto ($)</label>
                                    <input type="number" step="0.01" class="form-control" wire:model.live="informe_gasto" min="0">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha del Informe</label>
                                    <input type="date" class="form-control" wire:model.live="informe_fecha">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Documento Técnico (PDF)</label>
                                    <input type="file" class="form-control" wire:model="informe_tecnicos" accept="application/pdf">
                                    @if($informe_tecnicos && is_object($informe_tecnicos))
                                        <small class="text-success"><i class="fas fa-check me-1"></i>{{ $informe_tecnicos->getClientOriginalName() }}</small>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Anexo Financiero (PDF)</label>
                                    <input type="file" class="form-control" wire:model="informe_financieros" accept="application/pdf">
                                    @if($informe_financieros && is_object($informe_financieros))
                                        <small class="text-success"><i class="fas fa-check me-1"></i>{{ $informe_financieros->getClientOriginalName() }}</small>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comentarios</label>
                                <textarea class="form-control" wire:model.live="informe_comentarios" rows="3"></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" wire:click="cerrarModalInforme">Cancelar</button>
                                <button type="submit" class="btn btn-primary">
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
/* ==========================================================================
   ESTILOS COMPLETOS PARA CUMPLIMIENTOS - Versión Corregida
   ========================================================================== */

/* BASE Y FUENTES */
body { 
    background: #f8f9fa; 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
}

/* HEADER Y BÚSQUEDA (estilo imagen 2) */
.search-section { 
    display: flex; 
    align-items: center; 
    gap: 1rem; 
}

.search-section-solo { 
    display: flex; 
    align-items: center; 
    gap: 1rem; 
}

.search-container { 
    position: relative; 
    min-width: 300px;
}

.search-container.flex-1 {
    flex: 1;
    min-width: 350px;
    max-width: 500px;
}

.search-input { 
    width: 100%; 
    padding: 0.75rem 1rem 0.75rem 2.5rem; 
    border: 1px solid #ddd; 
    border-radius: 8px; 
    font-size: 0.9rem;
    transition: border-color 0.2s ease;
}

.search-input:focus {
    border-color: #4f46e5;
    outline: none;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.search-icon { 
    position: absolute; 
    left: 0.75rem; 
    top: 50%; 
    transform: translateY(-50%); 
    color: #6c757d; 
}

.search-clear-btn { 
    position: absolute; 
    right: 0.75rem; 
    top: 50%; 
    transform: translateY(-50%); 
    background: none; 
    border: none; 
    color: #6c757d; 
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
}

.search-clear-btn:hover {
    background: rgba(0, 0, 0, 0.1);
    color: #dc3545;
}

.btn-register { 
    background: #28a745; 
    color: white; 
    border: none; 
    padding: 0.75rem 1.2rem; 
    border-radius: 8px; 
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
    display: flex;
    align-items: center;
    font-size: 0.9rem;
}

.btn-register:hover { 
    background: #218838; 
    color: white; 
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
}

/* BOTONES DE NAVEGACIÓN SECUNDARIOS */
.btn-nav-secondary {
    background: #6c757d;
    color: white;
    border: none;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 0.85rem;
    white-space: nowrap;
    display: flex;
    align-items: center;
}

.btn-nav-secondary:hover {
    background: #5a6268;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
}

.btn-nav-secondary:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(108, 117, 125, 0.25);
}

/* TABLA Y SECCIONES */
.table-section { 
    background: white; 
    border-radius: 12px; 
    box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
    overflow: hidden; 
}

.table th { 
    background: #f8f9fa; 
    border-bottom: 2px solid #e9ecef; 
    font-weight: 600; 
    font-size: 0.85rem; 
    text-transform: uppercase; 
    letter-spacing: 0.5px;
    padding: 1rem 0.75rem;
}

.table td { 
    padding: 1rem 0.75rem; 
    vertical-align: middle; 
    border-bottom: 1px solid #f1f3f4; 
}

.table tbody tr:hover { 
    background: rgba(79, 70, 229, 0.05); 
}

.table th a {
    color: inherit;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.table th a:hover {
    color: #4f46e5;
}

/* BOTONES DE ACCIÓN */
.btn-group-sm .btn { 
    padding: 0.375rem 0.5rem; 
    margin: 0 1px; 
    border-radius: 6px; 
    transition: all 0.2s ease;
}

.btn-outline-primary { 
    border-color: #4f46e5; 
    color: #4f46e5; 
}

.btn-outline-primary:hover { 
    background: #4f46e5; 
    border-color: #4f46e5; 
    color: white; 
    transform: translateY(-1px);
}

.btn-outline-warning { 
    border-color: #f59e0b; 
    color: #f59e0b; 
}

.btn-outline-warning:hover { 
    background: #f59e0b; 
    border-color: #f59e0b; 
    color: white; 
    transform: translateY(-1px);
}

.btn-outline-success { 
    border-color: #10b981; 
    color: #10b981; 
}

.btn-outline-success:hover { 
    background: #10b981; 
    border-color: #10b981; 
    color: white; 
    transform: translateY(-1px);
}

.btn-danger {
    background: #ef4444;
    border-color: #ef4444;
    color: white;
}

.btn-danger:hover {
    background: #dc2626;
    border-color: #dc2626;
    transform: translateY(-1px);
}

/* FILAS EXPANDIBLES */
.btn-sm.rounded-circle { 
    border: 1px solid #e5e7eb; 
    background: white; 
    transition: all 0.2s ease;
}

.btn-sm.rounded-circle:hover { 
    background: #4f46e5; 
    color: white; 
    border-color: #4f46e5; 
    transform: scale(1.1);
}

.expanded-row { 
    animation: slideDown 0.3s ease; 
}

@keyframes slideDown {
    from { 
        opacity: 0; 
        max-height: 0; 
    }
    to { 
        opacity: 1; 
        max-height: 1000px; 
    }
}

/* MESES GRID */
.mes-card { 
    background: white; 
    border: 2px solid #e5e7eb; 
    border-radius: 8px; 
    padding: 1rem; 
    cursor: pointer; 
    transition: all 0.2s ease;
}

.mes-card:hover { 
    border-color: #4f46e5; 
    transform: translateY(-2px); 
    box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
}

.mes-card.completado { 
    border-color: #10b981; 
    background: linear-gradient(135deg, #ecfdf5, #f0fdf4); 
}

.mes-card.pendiente { 
    border-color: #f59e0b; 
    background: linear-gradient(135deg, #fffbeb, #fefce8); 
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

/* INDICADORES DE ARCHIVOS */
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

.text-info.d-block {
    margin-top: 0.25rem;
    padding: 0.25rem 0.5rem;
    background-color: rgba(23, 162, 184, 0.1);
    border-radius: 0.25rem;
    border-left: 3px solid #17a2b8;
}

/* BOTONES ESPECIALES */
.btn-success.rounded-circle {
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
}

.btn-success.rounded-circle:hover {
    transform: scale(1.1) translateY(-1px);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
}

/* RESUMEN Y ESTADÍSTICAS */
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

.informes-summary {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

/* MODALES COMPLETOS */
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

/* BOTÓN DE CERRAR MEJORADO */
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

/* BOTÓN DE CERRAR BLANCO PARA HEADER MORADO */
.btn-close-white {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: white;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 4px;
    transition: all 0.2s;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.8;
}

.btn-close-white:hover {
    background: rgba(255, 255, 255, 0.2);
    opacity: 1;
    transform: scale(1.1);
}

/* GRIDS Y LAYOUTS */
.meses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.informes-detalle {
    padding: 20px;
    border-left: 4px solid #007bff;
}

/* ESTADO VACÍO */
.empty-state { 
    text-align: center; 
    padding: 3rem 1rem; 
    color: #6b7280; 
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

/* PAGINACIÓN */
.pagination-section { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    padding: 1rem 1.5rem; 
    background: white; 
    border-top: 1px solid #e5e7eb;
}

.pagination-info {
    display: flex;
    align-items: center;
    color: #6c757d;
    font-size: 0.9rem;
}

/* FORMULARIOS Y CAMPOS */
.form-select:disabled {
    background-color: #f8f9fa;
    opacity: 0.7;
}

.invalid-feedback {
    display: block;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875rem;
    color: #dc3545;
}

/* UTILIDADES */
.text-gray-800 { 
    color: #1f2937; 
}

.shadow-sm { 
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); 
}

.fw-bold {
    font-weight: 700;
}

.text-muted {
    color: #6c757d;
}

/* RESPONSIVE COMPLETO */
@media (max-width: 1200px) {
    .search-container.flex-1 {
        min-width: 280px;
        max-width: 400px;
    }
    
    .btn-register, .btn-nav-secondary {
        padding: 0.65rem 1rem;
        font-size: 0.8rem;
    }
}

@media (max-width: 992px) {
    /* Header responsive */
    .d-flex.justify-content-between.align-items-center.mb-4 {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 1rem;
    }
    
    .d-flex.align-items-center.gap-3.flex-1 {
        width: 100%;
        max-width: none !important;
        flex-direction: column;
        gap: 1rem !important;
    }
    
    .search-container.flex-1 {
        width: 100%;
        min-width: 100%;
        max-width: 100%;
    }
    
    .d-flex.gap-2 {
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-register, .btn-nav-secondary {
        flex: 1;
        min-width: 120px;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    /* Header móvil */
    .d-flex.justify-content-between.align-items-center.mb-4 {
        padding: 0 0.5rem;
    }
    
    .search-container.flex-1 {
        width: 100%;
        min-width: 100%;
    }
    
    .search-input {
        padding: 0.7rem 1rem 0.7rem 2.5rem;
        font-size: 0.85rem;
    }
    
    .d-flex.gap-2 {
        gap: 0.5rem !important;
        flex-direction: column;
        width: 100%;
    }
    
    .btn-register, .btn-nav-secondary {
        width: 100%;
        flex: none;
        justify-content: center;
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
    }
    
    /* KPIs responsive */
    .row.g-3.mb-3 {
        margin: 0 -0.5rem;
    }
    
    .col-md-3 {
        padding: 0 0.5rem;
        margin-bottom: 0.5rem;
    }
    
    .d-flex.align-items-center.gap-3.p-3.bg-white.rounded.shadow-sm {
        padding: 1rem !important;
        gap: 0.75rem !important;
    }
    
    .rounded-circle[style*="width:36px"] {
        width: 32px !important;
        height: 32px !important;
        font-size: 0.9rem !important;
    }
    
    .fw-bold {
        font-size: 1.2rem;
    }
    
    .text-muted.small {
        font-size: 0.75rem;
    }
    
    /* Filtros responsive */
    .card.mb-3 .card-body {
        padding: 1rem;
    }
    
    .row.g-3.align-items-end {
        margin: 0 -0.25rem;
    }
    
    .row.g-3.align-items-end > * {
        padding: 0 0.25rem;
        margin-bottom: 0.75rem;
    }
    
    /* Tabla responsive */
    .table-section { 
        margin: 0 -0.5rem;
        border-radius: 8px;
    }
    
    .table-responsive { 
        font-size: 0.8rem; 
    }
    
    .table th {
        font-size: 0.7rem;
        padding: 0.75rem 0.5rem;
    }
    
    .table td {
        padding: 0.75rem 0.5rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.4rem;
        font-size: 0.75rem;
    }
    
    /* Meses grid responsive */
    .meses-grid {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    
    .mes-card {
        padding: 0.75rem;
    }
    
    .informes-detalle {
        padding: 1rem;
    }
    
    .resumen-total {
        padding: 1rem;
    }
    
    .stat-box {
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mes-actions {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .mes-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }
    
    .btn-success.rounded-circle {
        width: 32px;
        height: 32px;
        font-size: 0.8rem;
    }
    
    .archivos-info {
        gap: 0.25rem;
    }
    
    .archivos-info small {
        font-size: 0.65rem;
        padding: 0.15rem 0.3rem;
    }
    
    /* Paginación responsive */
    .pagination-section {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
        padding: 1rem;
    }
}

@media (max-width: 576px) {
    /* Extra pequeño - móviles */
    body {
        font-size: 0.9rem;
    }
    
    .container-fluid {
        padding: 0 0.75rem;
    }
    
    /* Header extra pequeño */
    .d-flex.justify-content-between.align-items-center.mb-4 {
        padding: 0;
        margin-bottom: 1rem !important;
    }
    
    .h3 {
        font-size: 1.3rem;
    }
    
    .search-input {
        padding: 0.6rem 0.8rem 0.6rem 2.2rem;
        font-size: 0.8rem;
    }
    
    .search-icon {
        left: 0.6rem;
        font-size: 0.9rem;
    }
    
    .search-clear-btn {
        right: 0.6rem;
        font-size: 0.8rem;
    }
    
    .btn-register, .btn-nav-secondary {
        padding: 0.6rem 0.8rem;
        font-size: 0.8rem;
        border-radius: 6px;
    }
    
    /* KPIs extra pequeño */
    .row.g-3.mb-3 {
        margin: 0 -0.25rem;
        margin-bottom: 1rem !important;
    }
    
    .col-md-3 {
        padding: 0 0.25rem;
    }
    
    .d-flex.align-items-center.gap-3.p-3.bg-white.rounded.shadow-sm {
        padding: 0.75rem !important;
        gap: 0.5rem !important;
        flex-direction: column;
        text-align: center;
    }
    
    .rounded-circle[style*="width:36px"] {
        width: 28px !important;
        height: 28px !important;
        font-size: 0.8rem !important;
        margin-bottom: 0.25rem;
    }
    
    .fw-bold {
        font-size: 1.1rem;
        margin-bottom: 0.1rem;
    }
    
    /* Filtros extra pequeño */
    .card.mb-3 {
        margin: 0 -0.25rem 1rem;
    }
    
    .card.mb-3 .card-body {
        padding: 0.75rem;
    }
    
    .form-label {
        font-size: 0.8rem;
        margin-bottom: 0.25rem;
    }
    
    .form-select, .form-control {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
    }
    
    .form-check-label {
        font-size: 0.8rem;
    }
    
    /* Tabla extra pequeño */
    .table-section {
        margin: 0 -0.25rem;
    }
    
    .table th {
        font-size: 0.65rem;
        padding: 0.5rem 0.25rem;
        line-height: 1.2;
    }
    
    .table td {
        padding: 0.5rem 0.25rem;
        font-size: 0.75rem;
    }
    
    .btn-sm.rounded-circle {
        width: 24px;
        height: 24px;
        font-size: 0.7rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.2rem 0.3rem;
        font-size: 0.7rem;
        margin: 0 0.5px;
    }
    
    .badge {
        font-size: 0.65rem;
        padding: 0.3rem 0.5rem;
    }
    
    /* Estados expandidos extra pequeño */
    .mes-header {
        font-size: 0.75rem;
    }
    
    .stat-number {
        font-size: 1rem;
    }
    
    .stat-label {
        font-size: 0.7rem;
    }
    
    /* Modales extra pequeño */
    .modal-dialog {
        max-width: 95vw;
        padding: 0.25rem;
    }
    
    .modal-title {
        font-size: 1.1rem;
    }
    
    .modal-body {
        padding: 1rem;
    }
    
    .modal-footer {
        padding: 0.75rem 1rem;
    }
    
    /* Navegación extra pequeño */
    .d-flex.gap-2 {
        gap: 0.25rem !important;
    }
}

@media (max-width: 400px) {
    /* Pantallas muy pequeñas */
    .container-fluid {
        padding: 0 0.5rem;
    }
    
    .h3 {
        font-size: 1.2rem;
    }
    
    .text-muted {
        font-size: 0.75rem;
    }
    
    .btn-register, .btn-nav-secondary {
        padding: 0.5rem 0.6rem;
        font-size: 0.75rem;
    }
    
    .search-input {
        padding: 0.5rem 0.7rem 0.5rem 2rem;
        font-size: 0.75rem;
    }
    
    .d-flex.align-items-center.gap-3.p-3.bg-white.rounded.shadow-sm {
        padding: 0.5rem !important;
    }
    
    .fw-bold {
        font-size: 1rem;
    }
    
    .text-muted.small {
        font-size: 0.7rem;
    }
}

/* ANIMACIONES ADICIONALES */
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

.mes-card:hover .mes-actions i {
    transform: scale(1.1);
}

/* HOVER EFFECTS */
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

</style>
@endpush

@push('scripts')
<script>
// ==========================================================================
// JAVASCRIPT PARA CUMPLIMIENTOS - Versión Corregida con Filtros
// ==========================================================================

document.addEventListener('livewire:initialized', () => {
    console.log('✅ Cumplimientos: Sistema cargado');

    // Auto-hide mensajes flash
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            if (alert.querySelector('.btn-close')) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        });
    }, 5000);

    // Cerrar modales con Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.livewire-modal-overlay');
            if (modals.length > 0) {
                // Cerrar todos los modales
                modals.forEach(modal => {
                    modal.style.opacity = '0';
                    setTimeout(() => modal.remove(), 300);
                });
            }
        }
    });

    // Cerrar modales al hacer clic en overlay
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('livewire-modal-overlay')) {
            e.target.style.opacity = '0';
            setTimeout(() => e.target.remove(), 300);
        }
    });

    // MANEJO DE FILTROS - CORREGIDO
    // Escuchar cambios en todos los filtros
    document.addEventListener('change', (e) => {
        const target = e.target;
        
        // Filtro de Estado
        if (target.matches('select[wire\\:model\\.live="filtroEstado"]')) {
            console.log('Filtro Estado cambiado:', target.value);
            // Livewire se encarga automáticamente del filtrado
        }
        
        // Filtro de Proyecto  
        if (target.matches('select[wire\\:model\\.live="filtroProyecto"]')) {
            console.log('Filtro Proyecto cambiado:', target.value);
            // Livewire se encarga automáticamente del filtrado
        }
        
        // Filtro Solo Activos
        if (target.matches('input[wire\\:model\\.live="soloActivos"]')) {
            console.log('Solo Activos cambiado:', target.checked);
            // Livewire se encarga automáticamente del filtrado
        }
    });

    // MANEJO DE FECHAS - CORREGIDO
    document.addEventListener('input', (e) => {
        const target = e.target;
        
        // Filtro Fecha Desde
        if (target.matches('input[wire\\:model\\.live="filtroDesde"]')) {
            console.log('Fecha Desde cambiada:', target.value);
            // Livewire actualiza automáticamente
        }
        
        // Filtro Fecha Hasta
        if (target.matches('input[wire\\:model\\.live="filtroHasta"]')) {
            console.log('Fecha Hasta cambiada:', target.value);
            // Livewire actualiza automáticamente
        }
    });

    // BÚSQUEDA EN TIEMPO REAL - CORREGIDO
    const searchInput = document.querySelector('input[wire\\:model\\.live\\.debounce\\.300ms="search"]');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            console.log('Búsqueda:', e.target.value);
            // Livewire maneja el debounce automáticamente
        });
    }

    // VALIDACIÓN PARA INPUTS NUMÉRICOS
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) this.value = 0;
        });
    });

    // TOOLTIPS MEJORADOS
    document.querySelectorAll('[title]').forEach(element => {
        element.addEventListener('mouseenter', function() {
            if (!this.querySelector('.custom-tooltip')) {
                const tooltip = document.createElement('div');
                tooltip.className = 'custom-tooltip';
                tooltip.textContent = this.getAttribute('title');
                tooltip.style.cssText = `
                    position: absolute; background: #1f2937; color: white;
                    padding: 0.5rem 0.75rem; border-radius: 6px; font-size: 0.75rem;
                    z-index: 9999; pointer-events: none; opacity: 0;
                    transition: opacity 0.2s ease; white-space: nowrap;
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

    // ANIMACIONES SUAVES PARA ELEMENTOS
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });

    // Aplicar animaciones a elementos
    document.querySelectorAll('.card, .table-section').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });

    // REFRESH DE EVENTOS DESPUÉS DE UPDATES DE LIVEWIRE
    window.addEventListener('livewire:navigated', () => {
        console.log('📄 Página navegada - reinicializando...');
        
        // Reinicializar event listeners para nuevos elementos
        setTimeout(() => {
            initializeFilterListeners();
        }, 100);
    });
});

// FUNCIÓN PARA INICIALIZAR LISTENERS DE FILTROS
function initializeFilterListeners() {
    console.log('🔄 Reinicializando listeners de filtros...');
    
    // Buscar y configurar nuevamente todos los elementos de filtro
    const filtroEstado = document.querySelector('select[wire\\:model\\.live="filtroEstado"]');
    const filtroProyecto = document.querySelector('select[wire\\:model\\.live="filtroProyecto"]');
    const soloActivos = document.querySelector('input[wire\\:model\\.live="soloActivos"]');
    const filtroDesde = document.querySelector('input[wire\\:model\\.live="filtroDesde"]');
    const filtroHasta = document.querySelector('input[wire\\:model\\.live="filtroHasta"]');
    
    if (filtroEstado) console.log('✅ Filtro Estado encontrado');
    if (filtroProyecto) console.log('✅ Filtro Proyecto encontrado');
    if (soloActivos) console.log('✅ Solo Activos encontrado');
    if (filtroDesde) console.log('✅ Filtro Desde encontrado');
    if (filtroHasta) console.log('✅ Filtro Hasta encontrado');
}

// FUNCIÓN GLOBAL PARA MOSTRAR NOTIFICACIONES
window.showNotification = function(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show`;
    notification.style.cssText = `
        position: fixed; top: 20px; right: 20px; z-index: 9999;
        min-width: 300px; border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    `;
    
    const iconMap = {
        success: 'check-circle',
        danger: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    
    notification.innerHTML = `
        <i class="fas fa-${iconMap[type] || 'info-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
};

// FUNCIÓN PARA LIMPIAR BÚSQUEDA
window.limpiarBusqueda = function() {
    console.log('🧹 Limpiando búsqueda...');
    const searchInput = document.querySelector('input[wire\\:model\\.live\\.debounce\\.300ms="search"]');
    if (searchInput) {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input', { bubbles: true }));
    }
};

// FUNCIÓN PARA LIMPIAR TODOS LOS FILTROS
window.limpiarTodosFiltros = function() {
    console.log('🧹 Limpiando todos los filtros...');
    
    // Limpiar búsqueda
    const searchInput = document.querySelector('input[wire\\:model\\.live\\.debounce\\.300ms="search"]');
    if (searchInput) {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input', { bubbles: true }));
    }
    
    // Resetear filtros de select
    const selectFilters = document.querySelectorAll('select[wire\\:model\\.live]');
    selectFilters.forEach(select => {
        select.selectedIndex = 0;
        select.dispatchEvent(new Event('change', { bubbles: true }));
    });
    
    // Resetear checkbox
    const checkbox = document.querySelector('input[wire\\:model\\.live="soloActivos"]');
    if (checkbox) {
        checkbox.checked = false;
        checkbox.dispatchEvent(new Event('change', { bubbles: true }));
    }
    
    // Resetear fechas
    const dateInputs = document.querySelectorAll('input[type="date"][wire\\:model\\.live]');
    dateInputs.forEach(input => {
        input.value = '';
        input.dispatchEvent(new Event('input', { bubbles: true }));
    });
};

// EVENT LISTENERS PARA LIVEWIRE
document.addEventListener('livewire:load', function() {
    console.log('📡 Livewire cargado - configurando eventos...');
    
    // Escuchar eventos personalizados de Livewire
    window.addEventListener('mostrar-alerta', event => {
        const { tipo, mensaje } = event.detail;
        showNotification(tipo, mensaje);
    });
    
    window.addEventListener('cerrar-modales', event => {
        document.querySelectorAll('.livewire-modal-overlay').forEach(modal => {
            modal.style.opacity = '0';
            setTimeout(() => modal.remove(), 300);
        });
    });
    
    // Inicializar filtros
    initializeFilterListeners();
});

// LISTENERS PARA ACTUALIZAR DESPUÉS DE CAMBIOS DE LIVEWIRE
document.addEventListener('livewire:update', function() {
    console.log('🔄 Livewire actualizado - reinicializando...');
    setTimeout(() => {
        initializeFilterListeners();
    }, 50);
});

console.log('🚀 Cumplimientos JS: Cargado correctamente con filtros funcionales');
</script>
@endpush