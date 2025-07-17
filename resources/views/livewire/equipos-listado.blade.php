<div>
    {{-- Controles de la tabla --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Input de búsqueda --}}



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
                        <button class="search-clear-btn" type="button" wire:click.prevent="limpiarBusqueda" title="Limpiar búsqueda" x-data @click="
                            $wire.set('search', '');
                            $wire.limpiarBusqueda();
                        ">
                            <i class="fas fa-times"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Paginación y total de registros --}}
        <div class="d-flex align-items-center">
            <select wire:model.live="perPage" class="form-select form-select-sm" style="width: 75px; margin-right: 10px;">
                <option value="10">10</option>
                <option value="15">15</option>
                <option value="20">20</option>
                <option value="50">50</option>
            </select>
        </div>
        <div class="stats-card">
            <div class="stats-number">{{ $proyectos->total() }}</div>
            <div class="stats-label">
                @if($search)
                    Resultados para "{{ Str::limit($search, 15) }}"
                @else
                    Equipos Totales
                @endif
            </div>
        </div>
    </div>

    {{-- Tabla de Proyectos --}}
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th scope="col" style="width: 120px;">
                        <a href="#" wire:click.prevent="sortBy('codigo')">
                            Código
                            @if ($sortField === 'codigo')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort text-muted"></i>
                            @endif
                        </a>
                    </th>
                    <th scope="col">
                        <a href="#" wire:click.prevent="sortBy('titulo')">
                            Título del Proyecto
                            @if ($sortField === 'titulo')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort text-muted"></i>
                            @endif
                        </a>
                    </th>
                    <th scope="col">Integrantes</th>
                    <th scope="col" class="text-center" style="width: 150px;">
                        Accion <br> (Paso 2)
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($proyectos as $proyecto)
                    <tr wire:key="proyecto-{{ $proyecto->id_proyecto }}">
                        <td>
                            <span class="badge bg-primary">{{ $proyecto->codigo ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-2">{{ Str::limit($proyecto->titulo, 60) }}</div>
                            <small class="text-muted">{{ Str::limit($proyecto->descripcion, 80) }}</small>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap">
                                @forelse ($proyecto->integrantes->take(10) as $integrante)
                                    <span class="badge bg-success mb-1" style="font-size: 0.85rem; line-height: 1.0;">
                                        {{ Str::limit($integrante->nombre, 40) }}
                                        @if ($integrante->vinculo)
                                            <small class="text-white-50"> ({{ $integrante->vinculo }})</small>
                                        @endif
                                    </span>
                                @empty
                                    <span class="badge bg-light text-dark">Sin integrantes</span>
                                @endforelse
                                @if ($proyecto->integrantes->count() > 10)
                                    <span class="badge bg-light me-1 mb-1">+{{ $proyecto->integrantes->count() - 4 }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-warning"
                                    wire:click="abrirModalEditar({{ $proyecto->id_proyecto }})"
                                    title="Editar Proyecto">
                                    <i class="fas fa-users"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <p class="mb-0">
                                @if ($search)
                                    No se encontró  "{{ $search }}".
                                @else
                                    No hay equipos activos para mostrar.
                                @endif
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    {{-- MODAL PARA EDITAR --}}
    @if($showEditModal && $selectedProyecto)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-edit"></i> Editar Proyecto</h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalEditar"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        @livewire('wizard-proyecto', ['modo' => 'editar', 'proyectoId' => $selectedProyecto->id_proyecto], 'editar-wizard-'.$selectedProyecto->id_proyecto)
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- Paginación mejorada --}}
    @if($proyectos->hasPages())
        <div class="pagination-section">
            <div class="pagination-info">
                <i class="fas fa-info-circle me-2"></i>
                Mostrando {{ $proyectos->firstItem() ?? 0 }} al {{ $proyectos->lastItem() ?? 0 }}
                de {{ $proyectos->total() }} equipos
            </div>
            <div>
                {{ $proyectos->links() }}
            </div>
        </div>
    @endif

    {{-- Modal para Gestionar Equipo --}}
    @if ($showModalGestionarEquipo)
        <div class="modal fade show" style="display: block;" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Gestionar Equipo: {{ $proyectoSeleccionadoTitulo }}</h5>
                        <button type="button" class="btn-close" wire:click="cerrarModalGestionarEquipo"></button>
                    </div>
                    <div class="modal-body">
                        @if ($proyectoSeleccionadoId)
                            <livewire:gestion-integrantes :proyectoId="$proyectoSeleccionadoId"
                                wire:key="gestion-integrantes-{{ $proyectoSeleccionadoId }}" />
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif


</div>

@script
<script>
    // Escuchar el evento de limpieza de búsqueda
    $wire.on('search-cleared', () => {
        const searchInput = document.querySelector('input[wire\:model^="search"]');
        if (searchInput) {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input', { bubbles: true }));
        }
    });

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
