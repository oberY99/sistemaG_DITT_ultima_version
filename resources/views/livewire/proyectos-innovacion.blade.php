{{-- COMPONENTE LIVEWIRE MODERNO --}}
<div>
    {{-- Controles superiores con estadísticas al mismo nivel --}}
    <div class="controls-section">
        <div class="controls-row">
            <div class="d-flex align-items-center gap-4">
                {{-- Botón Crear Mejorado --}}
                <button type="button" class="btn-new-project" wire:click="abrirModalCrear">
                    <i class="fas fa-plus"></i>
                    Nuevo Proyecto
                </button>
                
                {{-- Selector de elementos por página con mejor diseño --}}
                <select wire:model.live="perPage" class="perpage-selector">
                    <option value="5">5 por página</option>
                    <option value="10">10 por página</option>
                    <option value="25">25 por página</option>
                    <option value="50">50 por página</option>
                </select>
            </div>
            
            {{-- Estadísticas al mismo nivel que los botones --}}
            <div class="stats-card">
                <div class="stats-number">{{ $proyectos->total() }}</div>
                <div class="stats-label">
                    @if($search)
                        Resultados para "{{ Str::limit($search, 15) }}"
                    @else
                        Proyectos Totales
                    @endif
                </div>
            </div>
        </div>

        {{-- Buscador en su propia sección --}}
        <div class="search-section-solo">
            <div class="search-container">
                <div class="search-input-group">
                    <i class="fas fa-search search-icon"></i>
                    <input 
                        type="text" 
                        class="search-input" 
                        placeholder="Buscar por título, código, nombre comercial o descripción..." 
                        wire:model.live.debounce.300ms="search">
                    @if($search)
                        <button class="search-clear-btn" type="button" wire:click="limpiarBusqueda" title="Limpiar búsqueda">
                            <i class="fas fa-times"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de proyectos con mejor diseño --}}
    <div class="table-section">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width: 140px;">
                            <a href="#" wire:click.prevent="sortBy('codigo')">
                                <span>Código</span>
                                @if($sortField === 'codigo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('titulo')">
                                <span>Título del Proyecto</span>
                                @if($sortField === 'titulo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th style="width: 200px;">Nombre Comercial</th>
                        <th style="width: 150px;">Escuela</th>
                        <th style="width: 150px;">
                            <a href="#" wire:click.prevent="sortBy('fecha_inicio')">
                                <span>Fecha Inicio</span>
                                @if($sortField === 'fecha_inicio')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th style="width: 130px;">Estado</th>
                        <th style="width: 160px;" class="text-center">Acciones</th>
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
                                    <div class="fw-bold text-dark mb-2" style="font-size: 1.05rem; line-height: 1.4;">
                                        {{ Str::limit($proyecto->titulo ?? 'Sin título', 55) }}
                                    </div>
                                    @if($proyecto->descripcion)
                                        <div class="text-muted small" style="line-height: 1.4;">
                                            {{ Str::limit($proyecto->descripcion, 90) }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($proyecto->nombre_comercial)
                                    <span class="badge bg-success">{{ Str::limit($proyecto->nombre_comercial, 25) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($proyecto->escuela)
                                    <span class="badge bg-info">
                                        {{ $proyecto->escuela->abreviatura ?? Str::limit($proyecto->escuela->nombre, 12) }}
                                    </span>
                                @else
                                    <span class="text-muted small">Sin escuela</span>
                                @endif
                            </td>
                            <td>
                                @if($proyecto->fecha_inicio)
                                    <span class="text-dark fw-medium">
                                        {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($proyecto->estadoProyecto)
                                    <span class="badge bg-success">
                                        {{ Str::limit($proyecto->estadoProyecto->nombre, 15) }}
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
                                        title="Ver detalles del proyecto">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn btn-outline-warning" 
                                        wire:click="editarProyecto({{ $proyecto->id_proyecto }})"
                                        title="Editar proyecto">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn btn-outline-danger" 
                                        wire:click="eliminarProyecto({{ $proyecto->id_proyecto }})"
                                        title="Desactivar proyecto"
                                        onclick="if(!confirm('¿Desactivar el proyecto: {{ Str::limit($proyecto->titulo, 30) }}?')) event.stopImmediatePropagation()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    @if($search)
                                        <i class="fas fa-search"></i>
                                        <h6>No se encontraron resultados</h6>
                                        <p>No hay proyectos que coincidan con "<strong>{{ $search }}</strong>"</p>
                                        <button class="btn btn-outline-primary btn-lg" wire:click="limpiarBusqueda">
                                            <i class="fas fa-times me-2"></i>
                                            Limpiar búsqueda
                                        </button>
                                    @else
                                        <i class="fas fa-lightbulb"></i>
                                        <h6>¡Comienza tu primer proyecto!</h6>
                                        <p>No hay proyectos de innovación registrados aún. Crea el primero para comenzar.</p>
                                        <button class="btn-new-project" wire:click="abrirModalCrear">
                                            <i class="fas fa-plus"></i>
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

    {{-- Paginación mejorada --}}
    @if($proyectos->hasPages())
        <div class="pagination-section">
            <div class="pagination-info">
                <i class="fas fa-info-circle me-2"></i>
                Mostrando {{ $proyectos->firstItem() ?? 0 }} al {{ $proyectos->lastItem() ?? 0 }} 
                de {{ $proyectos->total() }} proyectos
            </div>
            <div>
                {{ $proyectos->links() }}
            </div>
        </div>
    @endif

    {{-- MODAL PARA VER PROYECTO --}}
    @if($showViewModal && $selectedProyecto)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye me-3"></i>
                            Detalles del Proyecto
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalVer"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Información principal --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Código del Proyecto</label>
                                    <div class="mt-1">
                                        <span class="badge bg-primary fs-6 px-3 py-2">{{ $selectedProyecto->codigo }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Estado Actual</label>
                                    <div class="mt-1">
                                        @if($selectedProyecto->estadoProyecto)
                                            <span class="badge bg-success fs-6 px-3 py-2">
                                                {{ $selectedProyecto->estadoProyecto->nombre }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning fs-6 px-3 py-2">Sin estado</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        {{-- Título del proyecto --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Título del Proyecto</label>
                            <div class="mt-2">
                                <h5 class="text-dark fw-bold">{{ $selectedProyecto->titulo }}</h5>
                            </div>
                        </div>

                        {{-- Nombre comercial --}}
                        @if($selectedProyecto->nombre_comercial)
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Nombre Comercial</label>
                                <div class="mt-2">
                                    <span class="badge bg-success fs-6 px-3 py-2">{{ $selectedProyecto->nombre_comercial }}</span>
                                </div>
                            </div>
                        @endif

                        {{-- Descripción --}}
                        @if($selectedProyecto->descripcion)
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Descripción</label>
                                <div class="mt-2">
                                    <div class="bg-light p-3 rounded" style="border-left: 4px solid var(--primary-color);">
                                        {{ $selectedProyecto->descripcion }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Información adicional en grid --}}
                        <div class="row">
                            @if($selectedProyecto->escuela)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Escuela</label>
                                    <div class="mt-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-university text-info me-2"></i>
                                            <span class="fw-medium">{{ $selectedProyecto->escuela->nombre }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($selectedProyecto->fecha_inicio)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Fecha de Inicio</label>
                                    <div class="mt-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-alt text-primary me-2"></i>
                                            <span class="fw-medium">{{ \Carbon\Carbon::parse($selectedProyecto->fecha_inicio)->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($selectedProyecto->fecha_fin)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Fecha de Fin</label>
                                    <div class="mt-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-check text-success me-2"></i>
                                            <span class="fw-medium">{{ \Carbon\Carbon::parse($selectedProyecto->fecha_fin)->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($selectedProyecto->presupuesto)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Presupuesto</label>
                                    <div class="mt-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-dollar-sign text-warning me-2"></i>
                                            <span class="fw-bold text-success fs-5">S/. {{ number_format($selectedProyecto->presupuesto, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-lg px-4" wire:click="cerrarModalVer">
                            <i class="fas fa-times me-2"></i>
                            Cerrar
                        </button>
                        <button type="button" class="btn btn-primary btn-lg px-4" wire:click="editarProyecto({{ $selectedProyecto->id_proyecto }})">
                            <i class="fas fa-edit me-2"></i>
                            Editar Proyecto
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL PARA CREAR --}}
    @if($showCreateModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus me-3"></i>
                            Nuevo Proyecto de Innovación
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalCrear"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info d-flex align-items-center" style="border-left: 4px solid var(--info-color);">
                            <i class="fas fa-info-circle me-3 fs-4"></i>
                            <div>
                                <h6 class="alert-heading mb-1">Funcionalidad en desarrollo</h6>
                                <p class="mb-0">El formulario para crear nuevos proyectos estará disponible próximamente.</p>
                            </div>
                        </div>
                        
                        <div class="text-center py-4">
                            <i class="fas fa-cogs text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                            <h6 class="mt-3 text-muted">Formulario de creación próximamente</h6>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-lg px-4" wire:click="cerrarModalCrear">
                            <i class="fas fa-times me-2"></i>
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL PARA EDITAR --}}
    @if($showEditModal && $selectedProyecto)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit me-3"></i>
                            Editar Proyecto
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalEditar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning d-flex align-items-center" style="border-left: 4px solid var(--warning-color);">
                            <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                            <div>
                                <h6 class="alert-heading mb-1">Funcionalidad en desarrollo</h6>
                                <p class="mb-0">El formulario para editar proyectos estará disponible próximamente.</p>
                            </div>
                        </div>
                        
                        <div class="bg-light p-4 rounded">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-project-diagram text-primary me-3 fs-4"></i>
                                <div>
                                    <h6 class="mb-1">Proyecto seleccionado:</h6>
                                    <strong class="text-dark">{{ $selectedProyecto->titulo }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-lg px-4" wire:click="cerrarModalEditar">
                            <i class="fas fa-times me-2"></i>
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
            // Fallback mejorado si SweetAlert no está disponible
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

    // Manejo de modales mejorado
    $wire.on('modal-opened', () => {
        document.body.style.overflow = 'hidden';
        document.body.style.paddingRight = '15px'; // Compensar scrollbar
    });

    $wire.on('modal-closed', () => {
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    });

    // Animaciones CSS adicionales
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
</script>
@endscript