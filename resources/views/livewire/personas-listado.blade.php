{{-- COMPONENTE LIVEWIRE MODERNO (IGUAL A PROYECTOS) --}}
<div>
    {{-- Botones de emergencia para debug
    <div class="alert alert-warning mb-3">
        <h5>Botones de Emergencia (Debug)</h5>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-danger" wire:click="abrirModalAdministrativo">Abrir Modal Administrativo</button>
            <button type="button" class="btn btn-danger" wire:click="abrirModalDocente">Abrir Modal Docente</button>
            <button type="button" class="btn btn-danger" wire:click="abrirModalEstudiante">Abrir Modal Estudiante</button>
            <button type="button" class="btn btn-success" wire:click="abrirModalCrear">Abrir Modal Prueba proyecto</button>
            <button type="button" class="btn btn-info" wire:click="abrirModalCrearPersona">Abrir Modal Persona</button>
        </div>
    </div>--}}
    {{-- Controles superiores con estadísticas al mismo nivel --}}
    <div class="controls-section">
        <div class="controls-row">
            <div class="d-flex align-items-center gap-4">
                {{-- Botón Crear Mejorado con Dropdown --}}
                <div class="btn-group">
                    <button type="button" class="btn-new-person dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-plus"></i>
                        Nueva Persona
                    </button>
                    <ul class="dropdown-menu">
                        <li><button type="button" class="dropdown-item" wire:click="abrirModalAdministrativo"><i class="fas fa-user-tie me-2"></i>Administrativo</button></li>
                        <li><button type="button" class="dropdown-item" wire:click="abrirModalDocente"><i class="fas fa-chalkboard-teacher me-2"></i>Docente</button></li>
                        <li><button type="button" class="dropdown-item" wire:click="abrirModalEstudiante"><i class="fas fa-user-graduate me-2"></i>Estudiante</button></li>
                    </ul>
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
                            placeholder="Buscar por nombre, documento, correo..."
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

            {{-- Filtro por tipo de persona --}}
            <div class="filter-section d-flex align-items-center my-2">
                <label class="me-2 mb-0 fw-semibold text-secondary" for="filtroTipoPersona">
                    <i class="fas fa-filter me-1 text-info"></i>Tipo de persona:
                </label>
                <select
                    id="filtroTipoPersona"
                    class="form-select form-select-sm w-auto shadow-sm border-0"
                    style="min-width: 160px; background: #f4f8fb; font-weight: 500;"
                    wire:model.live="filtroTipoPersona"
                >
                    <option value="">Todos los Tipos</option>
                    <option value="2">Docente</option>
                    <option value="1">Estudiante</option>
                    <option value="3">Administrativo</option>
                </select>
            </div>

            {{-- Estadísticas al mismo nivel que los botones --}}
            <div class="stats-card">
                <div class="stats-number">{{ $personas->total() }}</div>
                <div class="stats-label">
                    @if($search)
                        Resultados para "{{ Str::limit($search, 15) }}"
                    @elseif($filtroTipoPersona)
                        {{ $tipoSeleccionado }} Totales
                    @else
                        Personas Totales
                    @endif
                </div>
            </div>
        </div>
    </div>



    {{-- Tabla de personas con mejor diseño
    <!-- Botones de Emergencia para Debugging -->
    <div class="my-3 p-3 bg-light border rounded">
        <h5 class="text-danger">Botones de Depuración</h5>
        <p>Usa estos botones para probar la apertura de los modales directamente.</p>
        <button class="btn btn-danger" wire:click="abrirModalAdministrativo">Abrir Modal Administrativo</button>
        <button class="btn btn-warning" wire:click="abrirModalDocente">Abrir Modal Docente</button>
        <button class="btn btn-info" wire:click="abrirModalEstudiante">Abrir Modal Estudiante</button>
    </div>--}}

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width: 140px;">
                        <a href="#" wire:click.prevent="sortBy('nro_doc')">
                            <span>Documento</span>
                            @if($sortField === 'nro_doc')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort text-muted"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="#" wire:click.prevent="sortBy('nombres')">
                            <span>Nombres</span>
                            @if($sortField === 'nombres')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort text-muted"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 200px;">Correo Electrónico</th>
                    <th style="width: 150px;">
                        <a href="#" wire:click.prevent="sortBy('created_at')">
                            <span>Fecha Registro</span>
                            @if($sortField === 'created_at')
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
                @forelse($personas as $persona)
                    <tr wire:key="persona-{{ $persona->id_persona }}">
                        <td>
                            <span class="badge bg-primary">{{ $persona->nro_doc ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $persona->nombres }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $persona->tipoPersona->descripcion ?? 'N/A' }}
                                </small>
                            </div>
                        </td>
                        <td>{{ $persona->correo ?? 'N/A' }}</td>
                        <td>
                            {{ $persona->created_at ? \Carbon\Carbon::parse($persona->created_at)->format('d/m/Y') : 'N/A' }}
                        </td>
                        <td>
                            @if($persona->activo)
                                <span class="badge bg-success">
                                    Activo
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Inactivo
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary"
                                    wire:click="verPersona({{ $persona->id_persona }})"
                                    title="Ver Detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-outline-warning"
                                    wire:click="abrirModalEditar({{ $persona->id_persona }})"
                                    title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <!--<button
                                    type="button"
                                    class="btn btn-outline-{{ $persona->activo ? 'danger' : 'success' }}"
                                    wire:click="cambiarEstado({{ $persona->id_persona }})"
                                    title="{{ $persona->activo ? 'Desactivar' : 'Activar' }}">
                                    <i class="fas fa-{{ $persona->activo ? 'ban' : 'check' }}"></i>
                                </button> -->
                                <button
                                    type="button"
                                    class="btn btn-outline-danger"
                                    wire:click="confirmarEliminar({{ $persona->id_persona }}, '{{ $persona->nombres }}')"
                                    title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="empty-state">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No hay personas registradas</h5>
                                <p class="text-muted">Comienza agregando una nueva persona al sistema</p>
                                <button type="button" class="btn btn-primary" wire:click="abrirModalCrear">
                                    <i class="fas fa-plus me-2"></i>Agregar Primera Persona
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación moderna --}}
    @if($personas->hasPages())
        <div class="pagination-section">
            <div class="pagination-info">
                <i class="fas fa-info-circle me-1"></i>
                Mostrando {{ $personas->firstItem() ?? 0 }} al {{ $personas->lastItem() ?? 0 }}
                de {{ $personas->total() }} registros
            </div>
            <div>
                {{ $personas->links() }}
            </div>
        </div>
    @endif

    {{-- MODAL PARA PROYECTO --}}
        {{-- MODAL PARA CREAR --}}
        @if($showCreateModal)
            <div class="livewire-modal-overlay">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-plus"></i> Nuevo Proyecto</h5>
                            <button type="button" class="btn-close-custom" wire:click="cerrarModalCrear"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            {{-- Aquí puedes incluir el formulario de creación igual que innovación --}}
                            @livewire('wizard-proyecto', ['modo' => 'crear'], 'crear-wizard')
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($showEditModal && $selectedProyecto)
            <div class="livewire-modal-overlay">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-edit"></i> Editar Proyecto</h5>
                            <button type="button" class="btn-close-custom" wire:click="cerrarModalEditar"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        {{-- Aquí puedes incluir el formulario de edición igual que innovación --}}
                        @livewire('wizard-proyecto', ['modo' => 'editar', 'proyectoId' => $selectedProyecto->id_proyecto], 'editar-wizard-'.$selectedProyecto->id_proyecto)
                    </div>
                </div>
            </div>
        @endif

        {{-- MODAL PARA PERSONA --}}

    @if ($showCreatePersonaModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus"></i> Nueva Persona</h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalCrearPersona"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        @livewire('wizard-persona', ['modo' => 'crear'], 'crear-wizard-persona')
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL PARA WIZARD ADMINISTRATIVO --}}
    @if ($showCreateAdministrativoModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus"></i> Nuevo Administrativo</h5>
                        <button type="button" class="btn-close-custom" wire:click="$dispatch('cerrarModalAdministrativo')"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        @livewire('wizard-administrativo', ['modo' => 'crear'], 'crear-wizard-administrativo')
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL PARA WIZARD DOCENTE--}}

    @if ($showCreateDocenteModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus"></i> Nuevo Docente</h5>
                        <button type="button" class="btn-close-custom" wire:click="$dispatch('cerrarModalDocente')"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        @livewire('wizard-docente', ['modo' => 'crear'], 'crear-wizard-docente')
                    </div>
                </div>
            </div>
        </div>
    @endif


    @if ($showCreateEstudianteModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus"></i> Nuevo Estudiante</h5>
                        <button type="button" class="btn-close-custom" wire:click="$dispatch('cerrarModalEstudiante')"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        @livewire('wizard-estudiante', ['modo' => 'crear'], 'crear-wizard-estudiante')
                    </div>
                </div>
            </div>
        </div>
    @endif






    {{-- Modal de Vista de Persona --}}
    @if ($showViewModal && $selectedPersona)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-user me-2"></i>
                            {{ $selectedPersona->nombres }}
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalVer"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-id-card me-2"></i>Información Personal</h6>
                                <table class="table table-sm">
                                    <tr><td><strong>Nombres:</strong></td><td>{{ $selectedPersona->nombres ?? 'N/A' }}</td></tr>
                                    <tr><td><strong>Documento:</strong></td><td>{{ $selectedPersona->tipoDocumento->descripcion ?? 'N/A' }} - {{ $selectedPersona->nro_doc }}</td></tr>
                                    <tr><td><strong>Género:</strong></td><td>{{ $selectedPersona->genero->descripcion ?? 'N/A' }}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-envelope me-2"></i>Información de Contacto</h6>
                                <table class="table table-sm">
                                    <tr><td><strong>Correo:</strong></td><td>{{ $selectedPersona->correo }}</td></tr>
                                    <tr><td><strong>Teléfono:</strong></td><td>{{ $selectedPersona->telefono ?? 'N/A' }}</td></tr>
                                    <tr><td><strong>Dirección:</strong></td><td>{{ $selectedPersona->direccion ?? 'N/A' }}</td></tr>
                                    <tr><td><strong>Tipo:</strong></td><td>{{ $selectedPersona->tipoPersona->descripcion ?? 'N/A' }}</td></tr>
                                    <tr><td><strong>Estado:</strong></td><td>
                                        <span class="badge bg-{{ $selectedPersona->activo ? 'success' : 'danger' }}">
                                            {{ $selectedPersona->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" wire:click="editarPersona({{ $selectedPersona->id_persona }})">
                            <i class="fas fa-edit me-2"></i>Editar
                        </button>
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal de Confirmación de Eliminación --}}
    @if ($showDeleteModal && $selectedPersona)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            Confirmar Eliminación
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalEliminar"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <p>¿Está seguro de que desea eliminar a la persona:</p>
                        <p class="fw-bold">{{ $selectedPersona->nombres }} {{ $selectedPersona->nombres }} {{ $selectedPersona->nombres }}?</p>
                        <p class="text-muted">Esta acción marcará la persona como inactiva en el sistema.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" wire:click="eliminarPersona">
                            <i class="fas fa-trash-alt me-2"></i>Confirmar Eliminación
                        </button>
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalEliminar">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal de confirmación para eliminación permanente --}}
    @if($showDeletePermanentModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle"></i> Eliminación permanente
                    </h5>
                </div>
                <div class="modal-body">
                    <p>
                        ¿Estás seguro de que deseas <b>eliminar permanentemente</b> esta persona y <b>TODAS</b> sus relaciones? <br>
                        <span class="text-danger">Esta acción no se puede deshacer.</span>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="$set('showDeletePermanentModal', false)">Cancelar</button>
                    <button type="button" class="btn btn-danger" wire:click="eliminarPersonaPermanentemente">Eliminar definitivo</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal de edición para Estudiantes --}}
    @if($showEditarEstudianteModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-graduate"></i> Editar Estudiante
                    </h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalEditarEstudiante"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body p-0">
                    @livewire('wizard-estudiante', ['idPersona' => $selectedPersona ? $selectedPersona->id_persona : null, 'modoEdicion' => true])
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal de edición para Docentes --}}
    @if($showEditarDocenteModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-chalkboard-teacher"></i> Editar Docente
                    </h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalEditarDocente"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body p-0">
                    @livewire('wizard-docente', ['idPersona' => $selectedPersona ? $selectedPersona->id_persona : null, 'modoEdicion' => true])
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal de edición para Administrativos --}}
    @if($showEditarAdministrativoModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-tie"></i> Editar Administrativo
                    </h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalEditarAdministrativo"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body p-0">
                    @livewire('wizard-administrativo', ['idPersona' => $selectedPersona ? $selectedPersona->id_persona : null, 'modoEdicion' => true])
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Scripts para el componente --}}
@script
<script>
    // Escuchar el evento de limpieza de búsqueda
    $wire.on('search-cleared', () => {
        const searchInput = document.querySelector('input[wire\\:model^="search"]');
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
            },
            warning: {
                icon: 'warning',
                title: 'Advertencia',
                background: 'linear-gradient(135deg, #f59e0b, #d97706)',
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
        }
    });

    // Manejo de modales mejorado
    $wire.on('modal-opened', () => {
        document.body.style.overflow = 'hidden';
        document.body.style.paddingRight = '15px';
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

</div>
