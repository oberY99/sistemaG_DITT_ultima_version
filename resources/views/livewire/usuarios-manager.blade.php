<!-- 📁 resources/views/livewire/usuarios-manager.blade.php (CREAR) -->
<div>
    <!-- Header de Usuarios -->
    <div style="margin-bottom: 32px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h2 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">
                    <i class="fas fa-users" style="color: #2596be; margin-right: 12px;"></i>
                    Gestión de Usuarios
                </h2>
                <p style="color: #64748b;">Administra los usuarios del sistema</p>
            </div>
            <button wire:click="openCreateModal" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Nuevo Usuario
            </button>
        </div>

        <!-- Barra de búsqueda -->
        <div style="max-width: 400px;">
            <input type="text" 
                   wire:model.live="search" 
                   placeholder="Buscar usuarios..." 
                   style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px;">
        </div>
    </div>

    <!-- Mensajes Flash -->
    @if (session()->has('message'))
        <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-check-circle"></i>
            {{ session('message') }}
        </div>
    @endif

    <!-- Tabla de Usuarios -->
    <div class="card" style="overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">ID</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Usuario</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Nombre Completo</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Estado</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Último Acceso</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr style="border-bottom: 1px solid #f1f5f9;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                            <td style="padding: 16px;">
                                <span style="font-weight: 600; color: #2596be;">{{ $usuario->id_usuario }}</span>
                            </td>
                            <td style="padding: 16px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #2596be, #8b5cf6); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                        {{ strtoupper(substr($usuario->username, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #1e293b;">{{ $usuario->username }}</div>
                                        <div style="font-size: 12px; color: #64748b;">ID: {{ $usuario->id_usuario }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 16px;">
                                <div style="color: #64748b;">
                                    @if($usuario->persona)
                                        {{ $usuario->persona->nombres ?? 'Sin nombre' }} {{ $usuario->persona->apellidos ?? '' }}
                                    @else
                                        {{ $usuario->username }}
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 16px;">
                                <button wire:click="toggleEstado({{ $usuario->id_usuario }})" 
                                        style="border: none; background: none; cursor: pointer;">
                                    @if($usuario->estado)
                                        <span class="estado-badge estado-activo">
                                            <i class="fas fa-check"></i> Activo
                                        </span>
                                    @else
                                        <span class="estado-badge estado-inactivo">
                                            <i class="fas fa-times"></i> Inactivo
                                        </span>
                                    @endif
                                </button>
                            </td>
                            <td style="padding: 16px;">
                                <div style="color: #64748b; font-size: 14px;">
                                    @if($usuario->ultimo_acceso)
                                        {{ \Carbon\Carbon::parse($usuario->ultimo_acceso)->format('d/m/Y H:i') }}
                                        <div style="font-size: 11px; color: #94a3b8;">
                                            {{ \Carbon\Carbon::parse($usuario->ultimo_acceso)->diffForHumans() }}
                                        </div>
                                    @else
                                        <span style="color: #94a3b8;">Nunca</span>
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 16px;">
                                <div style="display: flex; gap: 8px;">
                                    <button wire:click="openEditModal({{ $usuario->id_usuario }})" 
                                            style="padding: 8px 12px; background: #f1f5f9; color: #2596be; border: none; border-radius: 6px; cursor: pointer; transition: all 0.2s;"
                                            onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button wire:click="deleteUsuario({{ $usuario->id_usuario }})" 
                                            onclick="return confirm('¿Estás seguro de eliminar este usuario?')"
                                            style="padding: 8px 12px; background: #fef2f2; color: #ef4444; border: none; border-radius: 6px; cursor: pointer; transition: all 0.2s;"
                                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 60px; text-align: center; color: #64748b;">
                                <i class="fas fa-users" style="font-size: 48px; margin-bottom: 16px; opacity: 0.5;"></i>
                                <h3>No hay usuarios registrados</h3>
                                <p>Crea el primer usuario para comenzar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if($usuarios->hasPages())
            <div style="padding: 16px; background: #f8fafc; border-top: 1px solid #e2e8f0;">
                {{ $usuarios->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Crear Usuario -->
    @if($showModal)
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center;">
            <div style="background: white; border-radius: 16px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
                <div style="padding: 24px; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="font-size: 20px; font-weight: 700; color: #1e293b; margin: 0;">Crear Nuevo Usuario</h3>
                </div>
                
                <form wire:submit.prevent="createUsuario" style="padding: 24px;">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 8px;">Username</label>
                        <input type="text" wire:model="username" 
                               style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                        @error('username') <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 8px;">Contraseña</label>
                        <input type="password" wire:model="password" 
                               style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                        @error('password') <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 8px;">Confirmar Contraseña</label>
                        <input type="password" wire:model="password_confirmation" 
                               style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" wire:model="estado" style="width: 16px; height: 16px;">
                            <span style="font-weight: 600; color: #374151;">Usuario Activo</span>
                        </label>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button type="button" wire:click="$set('showModal', false)" 
                                style="padding: 12px 24px; background: #f1f5f9; color: #64748b; border: none; border-radius: 8px; cursor: pointer;">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Crear Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal Editar Usuario -->
    @if($showEditModal)
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center;">
            <div style="background: white; border-radius: 16px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
                <div style="padding: 24px; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="font-size: 20px; font-weight: 700; color: #1e293b; margin: 0;">Editar Usuario</h3>
                </div>
                
                <form wire:submit.prevent="updateUsuario" style="padding: 24px;">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 8px;">Username</label>
                        <input type="text" wire:model="username" 
                               style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                        @error('username') <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 8px;">Nueva Contraseña (opcional)</label>
                        <input type="password" wire:model="password" 
                               style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;"
                               placeholder="Dejar vacío para mantener la actual">
                        @error('password') <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 8px;">Confirmar Nueva Contraseña</label>
                        <input type="password" wire:model="password_confirmation" 
                               style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" wire:model="estado" style="width: 16px; height: 16px;">
                            <span style="font-weight: 600; color: #374151;">Usuario Activo</span>
                        </label>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button type="button" wire:click="$set('showEditModal', false)" 
                                style="padding: 12px 24px; background: #f1f5f9; color: #64748b; border: none; border-radius: 8px; cursor: pointer;">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<!-- 📁 resources/views/livewire/proyectos-manager.blade.php (CREAR) -->
<div>
    <!-- Header de Proyectos -->
    <div style="margin-bottom: 32px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h2 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">
                    <i class="fas fa-project-diagram" style="color: #2596be; margin-right: 12px;"></i>
                    Gestión de Proyectos
                </h2>
                <p style="color: #64748b;">Administra los proyectos de innovación del sistema</p>
            </div>
            <a href="{{ route('proyecto.registro') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Nuevo Proyecto
            </a>
        </div>

        <!-- Barra de búsqueda -->
        <div style="max-width: 400px;">
            <input type="text" 
                   wire:model.live="search" 
                   placeholder="Buscar proyectos..." 
                   style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px;">
        </div>
    </div>

    <!-- Tabla de Proyectos -->
    <div class="card" style="overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Código</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Proyecto</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Escuela</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Docente Asesor</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Fecha Inicio</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Presupuesto</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #374151; border-bottom: 1px solid #e2e8f0;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proyectos as $proyecto)
                        <tr style="border-bottom: 1px solid #f1f5f9;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                            <td style="padding: 16px;">
                                <span style="font-weight: 600; color: #2596be;">{{ $proyecto->codigo }}</span>
                            </td>
                            <td style="padding: 16px;">
                                <div>
                                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">
                                        {{ Str::limit($proyecto->titulo, 40) }}
                                    </div>
                                    @if($proyecto->nombre_comercial)
                                        <div style="font-size: 12px; color: #64748b;">
                                            {{ Str::limit($proyecto->nombre_comercial, 30) }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 16px;">
                                <div style="font-size: 14px; color: #64748b;">
                                    @if($proyecto->escuela)
                                        {{ $proyecto->escuela->abreviatura ?? $proyecto->escuela->nombre }}
                                    @else
                                        Sin escuela
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 16px;">
                                @if($proyecto->nombre_docente)
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #34d399); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 12px;">
                                            {{ strtoupper(substr($proyecto->nombre_docente ?? 'D', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 500; color: #1e293b; font-size: 14px;">