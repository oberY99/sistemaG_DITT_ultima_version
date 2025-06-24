{{-- COMPONENTE LIVEWIRE SIN HEADERS DUPLICADOS --}}
<div>
    {{-- Controles superiores --}}
    <div class="p-4 border-bottom">
        <div class="d-flex justify-content-between align-items-center mb-3">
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
        <div class="row">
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
    </div>

    {{-- Tabla de proyectos --}}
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
                            <span class="badge bg-primary">{{ $proyecto->codigo ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <div>
                                <strong>{{ Str::limit($proyecto->titulo ?? 'Sin título', 40) }}</strong>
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
                                    wire:click="verProyecto({{ $proyecto->id }})"
                                    title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button 
                                    type="button" 
                                    class="btn btn-outline-warning" 
                                    wire:click="editarProyecto({{ $proyecto->id }})"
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
    
    {{-- Paginación --}}
    @if($proyectos->hasPages())
        <div class="p-3 border-top bg-light">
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

    {{-- Loading indicator --}}
    <div wire:loading.delay class="text-center py-3">
        <div class="spinner-border spinner-border-sm text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
        <span class="ms-2 text-muted">Actualizando datos...</span>
    </div>

    {{-- MODAL PARA VER PROYECTO --}}
    @if($showViewModal && $selectedProyecto)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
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
                                <span class="badge bg-success ms-2">Innovación</span>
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
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL PARA CREAR --}}
    @if($showCreateModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus text-success me-2"></i>
                            Nuevo Proyecto
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalCrear"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Funcionalidad en desarrollo
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalCrear">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Scripts para el componente --}}
@script
<script>
    $wire.on('mostrar-alerta', (data) => {
        const evento = data[0];
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: evento.tipo === 'success' ? 'success' : 'info',
                title: evento.tipo === 'success' ? '¡Éxito!' : 'Información',
                text: evento.mensaje,
                toast: true,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false
            });
        }
    });
</script>
@endscript