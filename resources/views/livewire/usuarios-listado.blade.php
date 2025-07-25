<div>
    <div class="container-fluid px-4">
        <h1 class="mt-4">
            <i class="fas fa-user-shield"></i> Gestión de Usuarios
        </h1>
        
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Usuarios
                </div>
                <div class="d-flex">
                    <button class="btn btn-primary" wire:click="abrirModalCrear">
                        <i class="fas fa-plus"></i> Nuevo Usuario
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filtros -->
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
                                    @endif
                                </th>
                                <th>Nombre Completo</th>
                                <th wire:click="sortBy('id_rol_usuario')" class="cursor-pointer">
                                    Rol
                                    @if ($sortField === 'id_rol_usuario')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th wire:click="sortBy('ultimo_acceso')" class="cursor-pointer">
                                    Último Acceso
                                    @if ($sortField === 'ultimo_acceso')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th wire:click="sortBy('estado')" class="cursor-pointer">
                                    Estado
                                    @if ($sortField === 'estado')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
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
                                    <td>{{ $usuario->ultimo_acceso ? $usuario->ultimo_acceso->format('d/m/Y H:i') : 'Nunca' }}</td>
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
                                                    <i class="fas fa-ban"></i>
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
                                    <td colspan="6" class="text-center">No hay usuarios registrados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        Mostrando {{ $usuarios->firstItem() ?? 0 }} a {{ $usuarios->lastItem() ?? 0 }} de {{ $usuarios->total() }} registros
                    </div>
                    <div>
                        {{ $usuarios->links() }}
                    </div>
                </div>
            </div>
        </div>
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
