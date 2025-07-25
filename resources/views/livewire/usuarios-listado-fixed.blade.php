{{-- COMPONENTE LIVEWIRE MODERNO (GESTIÓN DE USUARIOS) --}}
<div>
    {{-- Controles superiores con estadisticas al mismo nivel --}}
    <div class="controls-section">
        <div class="card mb-4">
            <div class="d-flex align-items-center gap-4">
                <button type="button" class="btn btn-new-user" wire:click="abrirModalCrear">
                    <i class="fas fa-plus"></i> Nuevo Usuario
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
           <!-- <div class="card-body">
                
                <div class="row mb-3">
                    <div class="col-md-3">
                        <input type="text" class="form-control" placeholder="Buscar por nombre o username..." wire:model.live.debounce.300ms="search">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" wire:model.live="filtroRol">
                            <option value="">Todos los Roles</option>
                            @foreach($roles as $rol)
                                <option value="{{ $rol->id_rol_usuario }}">{{ $rol->nombre_rol }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" wire:model.live="filtroEstado">
                            <option value="">Todos los Estados</option>
                            <option value="Activo">Activos</option>
                            <option value="Pendiente">Pendientes</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" wire:model.live="perPage">
                            <option value="10">10 por página</option>
                            <option value="25">25 por página</option>
                            <option value="50">50 por página</option>
                            <option value="100">100 por página</option>
                        </select>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th wire:click="sortBy('username')" class="cursor-pointer">
                                    Usuario
                                    @if ($sortField === 'username')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </th>
                                <th wire:click="sortBy('persona.nombres')" class="cursor-pointer">
                                    Persona
                                    @if ($sortField === 'persona.nombres')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </th>
                                <th wire:click="sortBy('id_rol_usuario')" class="cursor-pointer">
                                    Rol
                                    @if ($sortField === 'id_rol_usuario')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </th>
                                <th wire:click="sortBy('estado')" class="cursor-pointer">
                                    Estado
                                    @if ($sortField === 'estado')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->username }}</td>
                                <td>{{ $usuario->persona ? $usuario->persona->nombres : 'Sin asignar' }}</td>
                                <td>
                                    @foreach($roles as $rol)
                                        @if($rol->id_rol_usuario == $usuario->id_rol_usuario)
                                            {{ $rol->nombre_rol }}
                                        @endif
                                    @endforeach
                                </td>
                                <td>
                                    <span class="badge {{ $usuario->estado ? 'bg-success' : 'bg-warning' }}">
                                        {{ $usuario->estado ? 'Activo' : 'Pendiente' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-info" wire:click="verUsuario({{ $usuario->id_usuario }})">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning" wire:click="abrirModalEditar({{ $usuario->id_usuario }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-secondary" wire:click="abrirModalCambiarPassword({{ $usuario->id_usuario }})">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        @if($usuario->estado)
                                            <button class="btn btn-sm btn-danger" wire:click="confirmarEliminar({{ $usuario->id_usuario }})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @else
                                            <button class="btn btn-sm btn-success" wire:click="activarUsuario({{ $usuario->id_usuario }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No hay usuarios registrados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        {{ $usuarios->links() }}
                    </div>
                </div>
            </div> -->
        </div>
    </div>

    {{-- Tabla de usuarios con mejor diseño --}}
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width: 140px;">
                        <a href="#" wire:click.prevent="sortBy('codigo')">
                            <span>Código</span>
                            @if ($sortField === 'codigo')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th wire:click="sortBy('persona.nombres')" class="cursor-pointer">Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->codigo }}</td>
                        <td>{{ $usuario->persona->nombres }}</td>
                        <td>{{ $usuario->persona->apellidos }}</td>
                        <td>{{ $usuario->persona->correo }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-info" wire:click="verUsuario({{ $usuario->id_usuario }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" wire:click="abrirModalEditar({{ $usuario->id_usuario }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-secondary" wire:click="abrirModalCambiarPassword({{ $usuario->id_usuario }})">
                                    <i class="fas fa-key"></i>
                                </button>
                                @if($usuario->estado)
                                    <button class="btn btn-sm btn-danger" wire:click="confirmarEliminar({{ $usuario->id_usuario }})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-success" wire:click="activarUsuario({{ $usuario->id_usuario }})">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay usuarios registrados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>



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
                        <div class="mb-3">
                            <label class="form-label">Persona asociada *</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Buscar persona por nombre o DNI..." 
                                    wire:model.live.debounce.300ms="personaSearch" 
                                    value="{{ $usuario['persona_nombre'] ?? '' }}">
                                <button class="btn btn-outline-secondary" type="button" wire:click="buscarPersonas">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <input type="hidden" wire:model="usuario.id_persona">
                            @if($showPersonaResults && count($personas) > 0)
                            <div class="dropdown-menu show w-100">
                                @foreach($personas as $persona)
                                <a class="dropdown-item" href="javascript:void(0)" 
                                   wire:click="seleccionarPersona({{ $persona->id_persona }}, '{{ $persona->nombres }}')">
                                    {{ $persona->nombres }} ({{ $persona->nro_doc }})
                                </a>
                                @endforeach
                            </div>
                            @elseif($showPersonaResults && count($personas) === 0)
                            <div class="dropdown-menu show w-100">
                                <span class="dropdown-item">No se encontraron personas</span>
                            </div>
                            @endif
                            @error('usuario.id_persona') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nombre de usuario *</label>
                            <input type="text" class="form-control" wire:model="usuario.username">
                            @error('usuario.username') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        @if(!$usuario['id_usuario'])
                        <div class="mb-3">
                            <label class="form-label">Contraseña *</label>
                            <input type="password" class="form-control" wire:model="usuario.password">
                            @error('usuario.password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmar contraseña *</label>
                            <input type="password" class="form-control" wire:model="usuario.password_confirmation">
                            @error('usuario.password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Rol de usuario *</label>
                            <select class="form-select" wire:model="usuario.id_rol_usuario">
                                <option value="">Seleccione un rol</option>
                                @foreach($roles as $rol)
                                <option value="{{ $rol->id_rol_usuario }}">{{ $rol->nombre_rol }}</option>
                                @endforeach
                            </select>
                            @error('usuario.id_rol_usuario') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select class="form-select" wire:model="usuario.estado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Activo">Activo</option>
                            </select>
                            @error('usuario.estado') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                {{ $usuario['id_usuario'] ? 'Actualizar' : 'Guardar' }}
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
                            <input type="password" class="form-control" wire:model="usuario.password">
                            @error('usuario.password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmar nueva contraseña *</label>
                            <input type="password" class="form-control" wire:model="usuario.password_confirmation">
                            @error('usuario.password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="cerrarModalCambiarPassword">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Cambiar Contraseña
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
                        Cancelar
                    </button>
                    <button type="button" class="btn btn-danger" wire:click="eliminarUsuario">
                        Desactivar Usuario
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
    `;
    document.head.appendChild(style);
    // Fin de manejo de modales mejorado
</script>
@endscript
