<div>
    {{-- Header con búsqueda --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0">Proyectos de Innovación</h5>
            <p class="text-muted small mb-0">Gestión de proyectos en fase de innovación</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            {{-- Botón Crear --}}
            <button type="button" class="btn btn-primary" wire:click="abrirModalCrear">
                <i class="fas fa-plus me-2"></i>
                Nuevo Proyecto
            </button>
            
            {{-- Selector de elementos por página --}}
            <select wire:model.live="perPage" class="form-select" style="width: auto;">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>
    </div>

    {{-- Buscador --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input 
                    type="text" 
                    class="form-control" 
                    placeholder="Buscar por título, código, descripción..." 
                    wire:model.live.debounce.300ms="search">
                @if($search)
                    <button class="btn btn-outline-secondary" type="button" wire:click="$set('search', '')">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            {{-- Estadísticas rápidas --}}
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Total:</strong> {{ $proyectos->total() }} proyecto(s)
                @if($search)
                    <span class="ms-2">| Búsqueda: "{{ $search }}"</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Tabla de proyectos --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 100px;">
                                <a href="#" wire:click.prevent="sortBy('codigo')" class="text-decoration-none text-dark">
                                    Código
                                    @if($sortField === 'codigo')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                    @else
                                        <i class="fas fa-sort ms-1 text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('titulo')" class="text-decoration-none text-dark">
                                    Título
                                    @if($sortField === 'titulo')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                    @else
                                        <i class="fas fa-sort ms-1 text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Nombre Comercial</th>
                            <th>Escuela</th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('fecha_inicio')" class="text-decoration-none text-dark">
                                    Fecha Inicio
                                    @if($sortField === 'fecha_inicio')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                    @else
                                        <i class="fas fa-sort ms-1 text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Estado</th>
                            <th style="width: 120px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyectos as $proyecto)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $proyecto->codigo }}</span>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ Str::limit($proyecto->titulo, 40) }}</strong>
                                        @if($proyecto->descripcion)
                                            <br>
                                            <small class="text-muted">{{ Str::limit($proyecto->descripcion, 60) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($proyecto->nombre_comercial)
                                        <span class="text-success fw-bold">{{ $proyecto->nombre_comercial }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($proyecto->escuela)
                                        <span class="badge bg-info">{{ $proyecto->escuela->abreviatura ?? $proyecto->escuela->nombre }}</span>
                                    @else
                                        <span class="text-muted">Sin escuela</span>
                                    @endif
                                </td>
                                <td>
                                    @if($proyecto->fecha_inicio)
                                        {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($proyecto->estadoProyecto)
                                        <span class="badge bg-{{ $proyecto->estadoProyecto->activo ? 'success' : 'secondary' }}">
                                            {{ $proyecto->estadoProyecto->nombre }}
                                        </span>
                                    @else
                                        <span class="badge bg-warning">Sin estado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button 
                                            type="button" 
                                            class="btn btn-outline-primary" 
                                            wire:click="verProyecto({{ $proyecto->id_proyecto }})"
                                            title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button 
                                            type="button" 
                                            class="btn btn-outline-warning" 
                                            wire:click="editarProyecto({{ $proyecto->id_proyecto }})"
                                            title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-search fa-3x mb-3 d-block"></i>
                                        <h6>No se encontraron proyectos</h6>
                                        @if($search)
                                            <p class="mb-2">No hay resultados para: "<strong>{{ $search }}</strong>"</p>
                                            <button class="btn btn-sm btn-outline-secondary" wire:click="$set('search', '')">
                                                Limpiar búsqueda
                                            </button>
                                        @else
                                            <p>No hay proyectos de innovación registrados</p>
                                            <button class="btn btn-primary" wire:click="abrirModalCrear">
                                                <i class="fas fa-plus me-2"></i>
                                                Crear primer proyecto
                                            </button>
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
        @if($proyectos->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Mostrando {{ $proyectos->firstItem() }} - {{ $proyectos->lastItem() }} 
                        de {{ $proyectos->total() }} resultados
                    </div>
                    <div>
                        {{ $proyectos->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Loading indicator --}}
    <div wire:loading.delay class="text-center py-3">
        <div class="spinner-border spinner-border-sm text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
        <span class="ms-2 text-muted">Actualizando datos...</span>
    </div>

    {{-- MODAL PARA VER PROYECTO --}}
    @if($showViewModal && $selectedProyecto)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye text-primary me-2"></i>
                            Detalles del Proyecto
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalVer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Código:</strong>
                                <span class="badge bg-primary ms-2">{{ $selectedProyecto->codigo }}</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Estado:</strong>
                                @if($selectedProyecto->estadoProyecto)
                                    <span class="badge bg-success ms-2">{{ $selectedProyecto->estadoProyecto->nombre }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="mb-3">
                            <strong>Título:</strong>
                            <p class="mb-2">{{ $selectedProyecto->titulo }}</p>
                        </div>

                        @if($selectedProyecto->nombre_comercial)
                            <div class="mb-3">
                                <strong>Nombre Comercial:</strong>
                                <p class="mb-2 text-success">{{ $selectedProyecto->nombre_comercial }}</p>
                            </div>
                        @endif

                        <div class="mb-3">
                            <strong>Descripción:</strong>
                            <p class="mb-2">{{ $selectedProyecto->descripcion }}</p>
                        </div>

                        @if($selectedProyecto->resumen_ejecutivo)
                            <div class="mb-3">
                                <strong>Resumen Ejecutivo:</strong>
                                <div class="card">
                                    <div class="card-body">
                                        <pre class="mb-0" style="white-space: pre-wrap;">{{ $selectedProyecto->resumen_ejecutivo }}</pre>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <strong>Escuela:</strong>
                                <p class="mb-2">
                                    @if($selectedProyecto->escuela)
                                        {{ $selectedProyecto->escuela->nombre }}
                                    @else
                                        <span class="text-muted">No asignada</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <strong>Tipo de Proyecto:</strong>
                                <p class="mb-2">
                                    @if($selectedProyecto->tipoProyecto)
                                        {{ $selectedProyecto->tipoProyecto->nombre }}
                                    @else
                                        <span class="text-muted">No definido</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <strong>Fecha de Inicio:</strong>
                                <p class="mb-2">
                                    @if($selectedProyecto->fecha_inicio)
                                        {{ \Carbon\Carbon::parse($selectedProyecto->fecha_inicio)->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">No definida</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <strong>Fecha de Fin:</strong>
                                <p class="mb-2">
                                    @if($selectedProyecto->fecha_fin)
                                        {{ \Carbon\Carbon::parse($selectedProyecto->fecha_fin)->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">No definida</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($selectedProyecto->presupuesto)
                            <div class="mb-3">
                                <strong>Presupuesto:</strong>
                                <p class="mb-2 text-success fw-bold">
                                    S/. {{ number_format($selectedProyecto->presupuesto, 2) }}
                                </p>
                            </div>
                        @endif

                        @if($selectedProyecto->integrantesActivos && $selectedProyecto->integrantesActivos->count() > 0)
                            <div class="mb-3">
                                <strong>Integrantes:</strong>
                                <div class="mt-2">
                                    @foreach($selectedProyecto->integrantesActivos as $integrante)
                                        <span class="badge bg-info me-1 mb-1">
                                            {{ $integrante->nombre_completo }}
                                            @if($integrante->tipo)
                                                ({{ $integrante->tipo }})
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">
                            Cerrar
                        </button>
                        <button type="button" class="btn btn-warning" wire:click="editarProyecto({{ $selectedProyecto->id_proyecto }})">
                            <i class="fas fa-edit me-2"></i>
                            Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL PARA CREAR PROYECTO --}}
    @if($showCreateModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus text-success me-2"></i>
                            Nuevo Proyecto de Innovación
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalCrear"></button>
                    </div>
                    <form wire:submit.prevent="crearProyecto">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Título <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('form.titulo') is-invalid @enderror" 
                                               wire:model="form.titulo" placeholder="Título del proyecto">
                                        @error('form.titulo') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre Comercial</label>
                                        <input type="text" class="form-control" 
                                               wire:model="form.nombre_comercial" placeholder="Nombre comercial (opcional)">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('form.descripcion') is-invalid @enderror" 
                                          wire:model="form.descripcion" rows="3" placeholder="Descripción del proyecto"></textarea>
                                @error('form.descripcion') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Problema <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('form.problema') is-invalid @enderror" 
                                                  wire:model="form.problema" rows="3" placeholder="Problema a resolver"></textarea>
                                        @error('form.problema') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Beneficiario <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('form.beneficiario') is-invalid @enderror" 
                                                  wire:model="form.beneficiario" rows="3" placeholder="Beneficiario directo"></textarea>
                                        @error('form.beneficiario') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Solución <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('form.solucion') is-invalid @enderror" 
                                                  wire:model="form.solucion" rows="3" placeholder="Solución propuesta"></textarea>
                                        @error('form.solucion') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Escuela <span class="text-danger">*</span></label>
                                        <select class="form-select @error('form.id_escuela') is-invalid @enderror" 
                                                wire:model="form.id_escuela">
                                            <option value="">Seleccionar escuela</option>
                                            @foreach($escuelas as $escuela)
                                                <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('form.id_escuela') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Línea de Investigación <span class="text-danger">*</span></label>
                                        <select class="form-select @error('form.id_linea_investigacion') is-invalid @enderror" 
                                                wire:model="form.id_linea_investigacion">
                                            <option value="">Seleccionar línea</option>
                                            @foreach($lineasInvestigacion as $linea)
                                                <option value="{{ $linea->id_linea_investigacion }}">{{ $linea->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('form.id_linea_investigacion') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Tipo de Proyecto</label>
                                        <select class="form-select" wire:model="form.id_tipo_proyecto">
                                            <option value="">Seleccionar tipo</option>
                                            @foreach($tiposProyecto as $tipo)
                                                <option value="{{ $tipo->id_tipo_proyecto }}">{{ $tipo->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">TRL</label>
                                        <select class="form-select" wire:model="form.id_trl">
                                            <option value="">Seleccionar TRL</option>
                                            @foreach($trls as $trl)
                                                <option value="{{ $trl->id }}">TRL {{ $trl->nivel }} - {{ $trl->descripcion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Presupuesto (S/.)</label>
                                        <input type="number" class="form-control" 
                                               wire:model="form.presupuesto" step="0.01" min="0" placeholder="0.00">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Fecha de Inicio <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('form.fecha_inicio') is-invalid @enderror" 
                                               wire:model="form.fecha_inicio">
                                        @error('form.fecha_inicio') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Fecha de Fin</label>
                                        <input type="date" class="form-control @error('form.fecha_fin') is-invalid @enderror" 
                                               wire:model="form.fecha_fin">
                                        @error('form.fecha_fin') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="cerrarModalCrear">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-success" wire:loading.attr="disabled">
                                <span wire:loading.remove>
                                    <i class="fas fa-save me-2"></i>
                                    Crear Proyecto
                                </span>
                                <span wire:loading>
                                    <i class="fas fa-spinner fa-spin me-2"></i>
                                    Creando...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL PARA EDITAR PROYECTO --}}
    @if($showEditModal && $selectedProyecto)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit text-warning me-2"></i>
                            Editar Proyecto: {{ $selectedProyecto->codigo }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalEditar"></button>
                    </div>
                    <form wire:submit.prevent="actualizarProyecto">
                        <div class="modal-body">
                            {{-- Mismo formulario que crear pero con valores prellenados --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Título <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('form.titulo') is-invalid @enderror" 
                                               wire:model="form.titulo">
                                        @error('form.titulo') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre Comercial</label>
                                        <input type="text" class="form-control" wire:model="form.nombre_comercial">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('form.descripcion') is-invalid @enderror" 
                                          wire:model="form.descripcion" rows="3"></textarea>
                                @error('form.descripcion') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Problema <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('form.problema') is-invalid @enderror" 
                                                  wire:model="form.problema" rows="3"></textarea>
                                        @error('form.problema') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Beneficiario <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('form.beneficiario') is-invalid @enderror" 
                                                  wire:model="form.beneficiario" rows="3"></textarea>
                                        @error('form.beneficiario') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Solución <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('form.solucion') is-invalid @enderror" 
                                                  wire:model="form.solucion" rows="3"></textarea>
                                        @error('form.solucion') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Escuela <span class="text-danger">*</span></label>
                                        <select class="form-select @error('form.id_escuela') is-invalid @enderror" 
                                                wire:model="form.id_escuela">
                                            <option value="">Seleccionar escuela</option>
                                            @foreach($escuelas as $escuela)
                                                <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('form.id_escuela') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Línea de Investigación <span class="text-danger">*</span></label>
                                        <select class="form-select @error('form.id_linea_investigacion') is-invalid @enderror" 
                                                wire:model="form.id_linea_investigacion">
                                            <option value="">Seleccionar línea</option>
                                            @foreach($lineasInvestigacion as $linea)
                                                <option value="{{ $linea->id_linea_investigacion }}">{{ $linea->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('form.id_linea_investigacion') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Tipo de Proyecto</label>
                                        <select class="form-select" wire:model="form.id_tipo_proyecto">
                                            <option value="">Seleccionar tipo</option>
                                            @foreach($tiposProyecto as $tipo)
                                                <option value="{{ $tipo->id_tipo_proyecto }}">{{ $tipo->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">TRL</label>
                                        <select class="form-select" wire:model="form.id_trl">
                                            <option value="">Seleccionar TRL</option>
                                            @foreach($trls as $trl)
                                                <option value="{{ $trl->id }}">TRL {{ $trl->nivel }} - {{ $trl->descripcion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Presupuesto (S/.)</label>
                                        <input type="number" class="form-control" 
                                               wire:model="form.presupuesto" step="0.01" min="0">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Fecha de Inicio <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('form.fecha_inicio') is-invalid @enderror" 
                                               wire:model="form.fecha_inicio">
                                        @error('form.fecha_inicio') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Fecha de Fin</label>
                                        <input type="date" class="form-control @error('form.fecha_fin') is-invalid @enderror" 
                                               wire:model="form.fecha_fin">
                                        @error('form.fecha_fin') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="cerrarModalEditar">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-warning" wire:loading.attr="disabled">
                                <span wire:loading.remove>
                                    <i class="fas fa-save me-2"></i>
                                    Actualizar
                                </span>
                                <span wire:loading>
                                    <i class="fas fa-spinner fa-spin me-2"></i>
                                    Actualizando...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Scripts para manejar alertas --}}
    @script
    <script>
        $wire.on('mostrar-alerta', (data) => {
            const evento = data[0];
            if (evento.tipo === 'success') {
                // Usar SweetAlert2 si está disponible, sino alert básico
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: evento.mensaje,
                        timer: 3000,
                        showConfirmButton: false
                    });
                } else {
                    alert('✅ ' + evento.mensaje);
                }
            } else if (evento.tipo === 'error') {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: evento.mensaje
                    });
                } else {
                    alert('❌ ' + evento.mensaje);
                }
            }
        });
    </script>
    @endscript
</div>