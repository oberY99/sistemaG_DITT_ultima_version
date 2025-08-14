{{-- COMPONENTE LIVEWIRE MODERNO (GESTIÓN DE USUARIOS) --}}
<div>
    {{-- Controles superiores con estadisticas al mismo nivel --}}
    <div class="controls-section">
        <div class="controls-row">
            <div class="d-flex align-items-center gap-4">
                <button type="button" class="btn btn-success rounded-pill px-4 py-2 shadow-sm" wire:click="abrirModalCrear">
                    <i class="fas fa-plus me-2"></i> NUEVO USUARIO
                </button>
            </div>
            {{-- Buscador en su propia sección --}}
            <div class="search-section-solo">
                <div class="search-container">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input
                            type="text"
                            class="search-input"
                            placeholder="Buscar por nombre o username..."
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
            {{-- Estadísticas al mismo nivel que los botones --}}
            <div class="stats-card">
                <div class="stats-number">{{ $usuarios->total() }}</div>
                <div class="stats-label">
                    @if($search)
                        Resultados para "{{ Str::limit($search, 15) }}"
                    @else
                        Usuarios Totales
                    @endif
                </div>
            </div>
            <div class="filters d-flex align-items-end gap-3">
                <div>
                    <label class="form-label mb-1">Rol</label>
                    <select class="form-select" wire:model.live="filtroRol">
                        <option value="">Todos</option>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->id_rol_usuario }}">{{ $rol->nombre_rol }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label mb-1">Estado</label>
                    <select class="form-select" wire:model.live="filtroEstado">
                        <option value="">Todos</option>
                        <option value="Activo">Activo</option>
                        <option value="Pendiente">Pendiente</option>
                    </select>
                </div>
                <div>
                    <label class="form-label mb-1">Área interna</label>
                    <select class="form-select" wire:model.live="filtroArea">
                        <option value="">Todas</option>
                        @foreach($areasDisponibles as $area)
                            <option value="{{ $area['id'] }}">{{ $area['nombre'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button class="btn btn-outline-secondary mt-4" type="button" wire:click="limpiarFiltros">
                        <i class="fas fa-broom"></i> Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de usuarios con mejor diseño --}}
    <div class="table-responsive">
        <table class="table mb-0" wire:ignore.self>
            <thead>
                <tr>
                    <th style="width: 140px;">
                        <a href="#" wire:click.prevent="sortBy('persona.nro_doc')">
                            <span>DNI</span>
                            @if ($sortField === 'persona.nro_doc')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 250px;">
                        <a href="#" wire:click.prevent="sortBy('persona.nombres')">
                            <span>Nombre</span>
                            @if ($sortField === 'persona.nombres')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th>Correo</th>
                    <th style="width: 160px;" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                    <tr wire:key="user-{{ $usuario->id_usuario }}">
                        <td><span class="badge bg-primary">{{ $usuario->persona->nro_doc }}</span></td>
                        <td>{{ $usuario->persona->nombres }}</td>
                        <td>{{ $usuario->persona->correo }}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary"
                                    wire:click.stop="verUsuario({{ $usuario->id_usuario }})"
                                    title="Ver usuario">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-outline-warning"
                                    wire:click.stop="abrirModalEditar({{ $usuario->id_usuario }})"
                                    title="Editar usuario">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    wire:click.stop="abrirModalCambiarPassword({{ $usuario->id_usuario }})"
                                    title="Cambiar contraseña">
                                    <i class="fas fa-key"></i>
                                </button>
                                @if($usuario->estado)
                                    <button
                                        type="button"
                                        class="btn btn-danger"
                                        wire:click.stop="confirmarEliminar({{ $usuario->id_usuario }})"
                                        title="Eliminar usuario">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        class="btn btn-outline-success"
                                        wire:click.stop="activarUsuario({{ $usuario->id_usuario }})"
                                        title="Activar usuario">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No hay usuarios registrados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación mejorada --}}
    @if($usuarios->hasPages())
        <div class="pagination-section">
            <div class="pagination-info">
                <i class="fas fa-info-circle me-2"></i>
                Mostrando {{ $usuarios->firstItem() ?? 0 }} al {{ $usuarios->lastItem() ?? 0 }}
                de {{ $usuarios->total() }} usuarios
            </div>
            <div>
                {{ $usuarios->links() }}
            </div>
        </div>
    @endif

    <!-- Modal para ver detalles del usuario -->
    @if($showViewModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-shield"></i> Detalles del Usuario
                    </h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalVer"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">
                    @if($selectedUsuario)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Username</th>
                                <td>{{ $selectedUsuario->username }}</td>
                            </tr>
                            <tr>
                                <th>Persona</th>
                                <td>{{ $selectedUsuario->persona ? $selectedUsuario->persona->nombres : 'Sin asignar' }}</td>
                            </tr>
                            <tr>
                                <th>Rol</th>
                                <td>
                                    @foreach($roles as $rol)
                                        @if($rol->id_rol_usuario == $selectedUsuario->id_rol_usuario)
                                            {{ $rol->nombre_rol }}
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <th>Estado</th>
                                <td>
                                    <span class="badge {{ $selectedUsuario->estado ? 'bg-success' : 'bg-warning' }}">
                                        {{ $selectedUsuario->estado ? 'Activo' : 'Pendiente' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Fecha de Creación</th>
                                <td>{{ $selectedUsuario->created_at ? $selectedUsuario->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Última Actualización</th>
                                <td>{{ $selectedUsuario->updated_at ? $selectedUsuario->updated_at->format('d/m/Y H:i') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Último Acceso</th>
                                <td>{{ $selectedUsuario->ultimo_acceso ? $selectedUsuario->ultimo_acceso->format('d/m/Y H:i') : 'Nunca' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" wire:click="abrirModalEditar({{ $selectedUsuario->id_usuario }})">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                        <button type="button" class="btn btn-secondary" wire:click="abrirModalCambiarPassword({{ $selectedUsuario->id_usuario }})">
                            <i class="fas fa-key"></i> Cambiar Contraseña
                        </button>
                    </div>
                    @else
                        <p>No hay información disponible</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal para crear/editar usuario -->
    @if($showCreateModal || $showEditModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-shield"></i> {{ $usuario['id_usuario'] ? 'Editar Usuario' : 'Nuevo Usuario' }}
                    </h5>
                    <button type="button" class="btn-close-custom" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="guardarUsuario">
                        <!-- Sección mejorada del formulario para seleccionar persona -->
                        <div class="mb-3">
                            <label class="form-label">Persona asociada *</label>
                            <div class="input-group">
                                <input
                                    type="text"
                                    class="form-control @error('usuario.id_persona') is-invalid @enderror"
                                    placeholder="Buscar persona por nombre o DNI..."
                                    wire:model.live.debounce.300ms="personaSearch"
                                    autocomplete="off">
                                <button class="btn btn-outline-secondary" type="button" wire:click="buscarPersonas">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(!empty($usuario['persona_nombre']))
                                    <button class="btn btn-outline-danger" type="button" wire:click="limpiarPersona" title="Limpiar selección">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                            </div>

                            <!-- Campo oculto para el ID de la persona -->
                            <input type="hidden" wire:model="usuario.id_persona">

                            <!-- Mostrar persona seleccionada -->
                            @if(!empty($usuario['persona_nombre']))
                                <div class="mt-2">
                                    <small class="text-success">
                                        <i class="fas fa-check-circle"></i>
                                        Persona seleccionada: <strong>{{ $usuario['persona_nombre'] }}</strong>
                                    </small>
                                </div>
                            @endif

                            <!-- Dropdown de resultados -->
                            @if($showPersonaResults)
                                <div class="dropdown-menu show w-100 mt-1" style="max-height: 200px; overflow-y: auto;">
                                    @if(count($personas) > 0)
                                        @foreach($personas as $persona)
                                            <a class="dropdown-item d-flex justify-content-between align-items-center"
                                               href="javascript:void(0)"
                                               wire:click="seleccionarPersona({{ $persona->id_persona }}, '{{ $persona->nombres }}')">
                                                <span>
                                                    <strong>{{ $persona->nombres }}</strong><br>
                                                    <small class="text-muted">DNI: {{ $persona->nro_doc }}</small>
                                                </span>
                                                <i class="fas fa-user-plus text-primary"></i>
                                            </a>
                                        @endforeach
                                    @else
                                        <div class="dropdown-item">
                                            <span class="text-muted">
                                                <i class="fas fa-search"></i>
                                                No se encontraron personas disponibles
                                            </span>
                                            <br>
                                            <small class="text-info">
                                                Nota: Solo se muestran personas sin usuario asignado
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Mensajes de error -->
                            @error('usuario.id_persona')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                            <!-- Ayuda adicional -->
                            <div class="form-text">
                                <i class="fas fa-info-circle"></i>
                                Busque por nombre o DNI. Solo se mostrarán personas sin usuario asignado.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre de usuario *</label>
                            <input type="text" class="form-control @error('usuario.username') is-invalid @enderror" wire:model="usuario.username">
                            @error('usuario.username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(!$usuario['id_usuario'])
                            <div class="mb-3">
                                <label class="form-label">Contraseña *</label>
                                <input type="password" class="form-control @error('usuario.password') is-invalid @enderror" wire:model="usuario.password">
                                @error('usuario.password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirmar contraseña *</label>
                                <input type="password" class="form-control @error('usuario.password_confirmation') is-invalid @enderror" wire:model="usuario.password_confirmation">
                                @error('usuario.password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label">Nueva contraseña (opcional)</label>
                                <input type="password" class="form-control @error('usuario.password') is-invalid @enderror" wire:model="usuario.password" placeholder="Dejar en blanco para mantener la actual">
                                @error('usuario.password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirmar nueva contraseña</label>
                                <input type="password" class="form-control @error('usuario.password_confirmation') is-invalid @enderror" wire:model="usuario.password_confirmation" placeholder="Solo si cambió la contraseña">
                                @error('usuario.password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Rol de usuario *</label>
                            <select class="form-select @error('usuario.id_rol_usuario') is-invalid @enderror" wire:model.live="usuario.id_rol_usuario">
                                <option value="">Seleccione un rol</option>
                                @foreach($roles as $rol)
                                    <option value="{{ $rol->id_rol_usuario }}">{{ $rol->nombre_rol }}</option>
                                @endforeach
                            </select>
                            @error('usuario.id_rol_usuario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Áreas internas (para Coordinador/Administrativo)</label>
                            <select class="form-select js-areas-select" multiple wire:model="usuario.areas" data-placeholder="Selecciona áreas internas">
                                @foreach($areasDisponibles as $area)
                                    <option value="{{ $area['id'] }}">{{ $area['nombre'] }} ({{ $area['codigo'] }})</option>
                                @endforeach
                            </select>
                            <div class="form-text">Asigna áreas para que Coordinadores/Administrativos tengan permisos en sus módulos.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select class="form-select @error('usuario.estado') is-invalid @enderror" wire:model="usuario.estado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Activo">Activo</option>
                            </select>
                            @error('usuario.estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}">
                                <i class="fas fa-times"></i> Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> {{ $usuario['id_usuario'] ? 'Actualizar' : 'Guardar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal para cambiar contraseña -->
    @if($showChangePasswordModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-key"></i> Cambiar Contraseña - {{ $usuario['username'] }}
                    </h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalCambiarPassword"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="cambiarPassword">
                        <div class="mb-3">
                            <label class="form-label">Nueva contraseña *</label>
                            <input type="password" class="form-control @error('usuario.password') is-invalid @enderror" wire:model="usuario.password">
                            @error('usuario.password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmar nueva contraseña *</label>
                            <input type="password" class="form-control @error('usuario.password_confirmation') is-invalid @enderror" wire:model="usuario.password_confirmation">
                            @error('usuario.password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="cerrarModalCambiarPassword">
                                <i class="fas fa-times"></i> Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key"></i> Cambiar Contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal para confirmar eliminación -->
    @if($showDeleteModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle text-danger"></i> Confirmar Desactivación
                    </h5>
                    <button type="button" class="btn-close-custom" wire:click="cancelarEliminar"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">
                    @if($selectedUsuario)
                    <p>¿Está seguro de que desea desactivar el usuario <strong>{{ $selectedUsuario->username }}</strong>?</p>
                    <p>El usuario no podrá iniciar sesión en el sistema.</p>
                    @else
                    <p>No se ha seleccionado ningún usuario.</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="cancelarEliminar">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-danger" wire:click="eliminarUsuario">
                        <i class="fas fa-trash-alt"></i> Desactivar Usuario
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
            },
            error: {
                icon: 'error',
                title: '¡Error!',
                background: 'linear-gradient(135deg, #ef4444, #dc2626)',
            },
            warning: {
                icon: 'warning',
                title: '¡Advertencia!',
                background: 'linear-gradient(135deg, #f59e0b, #d97706)',
            },
            info: {
                icon: 'info',
                title: '¡Información!',
                background: 'linear-gradient(135deg, #0ea5e9, #0284c7)',
            },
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
                customClass: {
                    popup: 'swal2-popup swal2-toast',
                    backdrop: 'swal2-backdrop',
                    icon: 'swal2-icon',
                    title: 'swal2-title',
                },
                background: eventConfig.background,
                color: eventConfig.color,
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
                notification.style.animation = 'slideOutRight 0.3s ease-out';
                setTimeout(() => {
                    notification.remove();
                }, 300);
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

    // Cerrar dropdown al hacer clic fuera
    document.addEventListener('click', function(event) {
        const dropdown = document.querySelector('.dropdown-menu.show');
        const searchInput = document.querySelector('input[wire\\:model\\.live\\.debounce\\.300ms="personaSearch"]');

        if (dropdown && !dropdown.contains(event.target) && event.target !== searchInput) {
            @this.set('showPersonaResults', false);
        }
    });

    // Manejar teclas en el input de búsqueda
    document.addEventListener('keydown', function(event) {
        const searchInput = document.querySelector('input[wire\\:model\\.live\\.debounce\\.300ms="personaSearch"]');

        if (event.target === searchInput) {
            if (event.key === 'Escape') {
                @this.set('showPersonaResults', false);
            }
        }
    });

    // Animaciones CSS adicionales
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Estilos adicionales para el dropdown */
        .dropdown-menu.show {
            border: 1px solid #ddd;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 1050;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
    `;
    document.head.appendChild(style);
</script>
@endscript
