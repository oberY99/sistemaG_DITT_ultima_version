<div>
    {{-- ===== CONTROLES SUPERIORES ===== --}}
    <div class="controls-section">
        <div class="controls-row">
            {{-- Botón Nuevo Proyecto Subvencionado --}}
            <button wire:click="abrirModalCrear" class="btn-new-project">
                <i class="fas fa-plus"></i>
                Nueva Subvención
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
                            placeholder="Buscar por nombre del programa, entidad financiadora, código..."
                        >
                        @if($search)
                            <button wire:click="limpiarBusqueda" class="search-clear-btn">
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
                        Estado: {{ $estadosSubvencion[$filtroEstado] }}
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
        @if($subvenciones->count() > 0)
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
                                <a href="#" wire:click.prevent="sortBy('nombre_programa')">
                                    Programa
                                    @if($sortField === 'nombre_programa')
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
                                <a href="#" wire:click.prevent="sortBy('monto_solicitado')">
                                    Monto Solicitado
                                    @if($sortField === 'monto_solicitado')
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
                            <th>Proyecto Asociado</th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('fecha_convocatoria')">
                                    Fecha Convocatoria
                                    @if($sortField === 'fecha_convocatoria')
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
                                    <strong>{{ $subvencion->codigo_subvencion }}</strong>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $subvencion->nombre_programa }}</div>
                                    @if($subvencion->modalidad_subvencion)
                                        <small class="text-muted">{{ $subvencion->modalidad_subvencion }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-medium">{{ $subvencion->entidad_financiadora }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary">S/. {{ number_format($subvencion->monto_solicitado, 2) }}</span>
                                    @if($subvencion->monto_aprobado)
                                        <br><small class="text-success">Aprobado: S/. {{ number_format($subvencion->monto_aprobado, 2) }}</small>
                                    @endif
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
                                            'FINALIZADA' => 'bg-success'
                                        ];
                                    @endphp
                                    <span class="badge {{ $estadoClases[$subvencion->estado_subvencion] ?? 'bg-secondary' }}">
                                        {{ $estadosSubvencion[$subvencion->estado_subvencion] ?? $subvencion->estado_subvencion }}
                                    </span>
                                </td>
                                <td>
                                    @if($subvencion->proyecto)
                                        <div class="fw-medium text-success">{{ $subvencion->proyecto->titulo }}</div>
                                        @if($subvencion->proyecto->escuela)
                                            <small class="text-muted">{{ $subvencion->proyecto->escuela->nombre_escuela }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted fst-italic">Sin proyecto asignado</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $subvencion->fecha_convocatoria ? $subvencion->fecha_convocatoria->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <div class="btn-group-sm" role="group">
                                        <button 
                                            wire:click="verSubvencion({{ $subvencion->id_subvencion }})" 
                                            class="btn btn-outline-primary" 
                                            title="Ver detalles"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button 
                                            wire:click="abrirModalEditar({{ $subvencion->id_subvencion }})" 
                                            class="btn btn-outline-warning" 
                                            title="Editar"
                                        >
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button 
                                            wire:click="confirmarEliminar({{ $subvencion->id_subvencion }})" 
                                            class="btn btn-outline-danger" 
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
                        <button wire:click="cerrarModalCrear" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        @include('livewire.partials.subvencion-form')
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalCrear" class="btn-secondary-custom btn-custom">
                            <i class="fas fa-times me-2"></i>
                            Cancelar
                        </button>
                        <button wire:click="guardarSubvencion" class="btn-primary-custom btn-custom">
                            <i class="fas fa-save me-2"></i>
                            Guardar Subvención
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
                        <button wire:click="cerrarModalEditar" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        @include('livewire.partials.subvencion-form')
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEditar" class="btn-secondary-custom btn-custom">
                            <i class="fas fa-times me-2"></i>
                            Cancelar
                        </button>
                        <button wire:click="actualizarSubvencion" class="btn-primary-custom btn-custom">
                            <i class="fas fa-save me-2"></i>
                            Actualizar Subvención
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
                        <button wire:click="cerrarModalVer" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        @include('livewire.partials.subvencion-details')
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalVer" class="btn-secondary-custom btn-custom">
                            <i class="fas fa-times me-2"></i>
                            Cerrar
                        </button>
                        <button wire:click="abrirModalEditar({{ $selectedSubvencion->id_subvencion }})" class="btn-primary-custom btn-custom">
                            <i class="fas fa-edit me-2"></i>
                            Editar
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
                        <button wire:click="cerrarModalEliminar" class="btn-close-custom">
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
                                        Esta acción eliminará la subvención "<strong>{{ $selectedSubvencion->nombre_programa }}</strong>" 
                                        de forma permanente y no se podrá deshacer.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEliminar" class="btn-secondary-custom btn-custom">
                            <i class="fas fa-times me-2"></i>
                            Cancelar
                        </button>
                        <button wire:click="eliminarSubvencion" class="btn-danger-custom btn-custom">
                            <i class="fas fa-trash me-2"></i>
                            Eliminar Definitivamente
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Scripts para mejorar la experiencia --}}
@script
<script>
    // Manejo de eventos de Livewire
    $wire.on('mostrar-alerta', (event) => {
        const data = event[0];
        Swal.fire({
            icon: data.tipo,
            title: data.tipo === 'success' ? '¡Éxito!' : data.tipo === 'error' ? 'Error' : 'Información',
            text: data.mensaje,
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false,
            background: data.tipo === 'success' ? 'linear-gradient(135deg, #10b981, #059669)' : undefined,
            color: data.tipo === 'success' ? 'white' : undefined
        });
    });

    // Cerrar modales con Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (document.querySelector('.livewire-modal-overlay')) {
                $wire.cerrarModalCrear();
                $wire.cerrarModalEditar();
                $wire.cerrarModalVer();
                $wire.cerrarModalEliminar();
            }
        }
    });

    // Prevenir cierre accidental al hacer click fuera del modal
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('livewire-modal-overlay')) {
            e.preventDefault();
        }
    });
</script>
@endscript