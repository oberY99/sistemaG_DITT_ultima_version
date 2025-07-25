<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Usuario;
// use App\Models\RolUsuario; // No existe la tabla aún
use App\Models\Persona;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UsuariosListado extends Component
{
    use WithPagination;

    // Propiedades para filtrado y búsqueda
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $filtroRol = '';
    public $filtroEstado = '';


    // Propiedades para modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $showChangePasswordModal = false;


    // Propiedad para el usuario seleccionado
    public $selectedUsuario = null;


    // Propiedades para el formulario
    public $usuario = [
        'id_usuario' => null,
        'id_persona' => null,
        'nro_doc' => '',
        'username' => '',
        'password' => '',
        'password_confirmation' => '',
        'id_rol_usuario' => '',
        'estado' => 'Pendiente',
    ];

    // Propiedades para persona
    public $personaSearch = '';
    public $personas = [];
    public $showPersonaResults = false;

    // Lista de roles
    public $roles = [];

    protected $listeners = [
        'usuarioCreado' => '$refresh',
        'usuarioActualizado' => '$refresh',
        'refreshComponent' => '$refresh'
    ];

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        // Definimos roles estáticos hasta que exista la tabla rol_usuarios
        $this->roles = collect([
            (object)['id_rol_usuario' => 1, 'nombre_rol' => 'Administrador'],
            (object)['id_rol_usuario' => 2, 'nombre_rol' => 'Gestor'],
            (object)['id_rol_usuario' => 3, 'nombre_rol' => 'Docente'],
            (object)['id_rol_usuario' => 4, 'nombre_rol' => 'Estudiante']
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function verUsuario($usuarioId)
    {
        try {
            $this->selectedUsuario = Usuario::with(['persona'])
                ->where('id_usuario', $usuarioId)
                ->first();

            if (!$this->selectedUsuario) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Usuario no encontrado'
                ]);
                return;
            }

            $this->showViewModal = true;
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el usuario: ' . $e->getMessage()
            ]);
        }
    }

    public function abrirModalCrear()
    {
        $this->resetFormulario();
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetFormulario();
    }

    public function abrirModalEditar($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Usuario no encontrado'
            ]);
            return;
        }
        
        $this->selectedUsuario = $usuario;
        $this->usuario = [
            'id_usuario' => $usuario->id_usuario,
            'id_persona' => $usuario->id_persona,
            'username' => $usuario->username,
            'id_rol_usuario' => $usuario->id_rol_usuario,
            'estado' => $usuario->estado ? 'Activo' : 'Pendiente',
        ];
        
        // Si hay una persona asociada, cargarla
        if ($usuario->id_persona) {
            $persona = Persona::find($usuario->id_persona);
            if ($persona) {
                $this->usuario['persona_nombre'] = $persona->nombres;
            }
        }
        
        $this->showEditModal = true;
        
        Log::info('Editando usuario', [
            'id' => $id, 
            'selectedUsuario' => $this->selectedUsuario->toArray()
        ]);
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->resetFormulario();
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedUsuario = null;
    }

    public function abrirModalCambiarPassword($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Usuario no encontrado'
            ]);
            return;
        }
        
        $this->selectedUsuario = $usuario;
        $this->usuario['id_usuario'] = $usuario->id_usuario;
        $this->usuario['username'] = $usuario->username;
        $this->usuario['password'] = '';
        $this->usuario['password_confirmation'] = '';
        
        $this->showChangePasswordModal = true;
    }

    public function cerrarModalCambiarPassword()
    {
        $this->showChangePasswordModal = false;
        $this->resetPasswordFields();
    }

    public function cambiarPassword()
    {
        $this->validate([
            'usuario.password' => 'required|min:8|confirmed',
            'usuario.password_confirmation' => 'required',
        ]);

        try {
            $usuario = Usuario::find($this->usuario['id_usuario']);
            if (!$usuario) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Usuario no encontrado'
                ]);
                return;
            }

            $usuario->password_hash = Hash::make($this->usuario['password']);
            $usuario->updated_at = now();
            $usuario->save();

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Contraseña actualizada correctamente'
            ]);

            $this->cerrarModalCambiarPassword();
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cambiar la contraseña: ' . $e->getMessage()
            ]);
        }
    }

    public function confirmarEliminar($id)
    {
        $this->selectedUsuario = Usuario::find($id);
        $this->showDeleteModal = true;
    }

    public function eliminarUsuario()
    {
        if (!$this->selectedUsuario) {
            return;
        }

        try {
            // No eliminamos físicamente el usuario, solo lo inactivamos
            $usuario = Usuario::find($this->selectedUsuario->id_usuario);
            $usuario->estado = false;
            $usuario->updated_at = now();
            $usuario->save();

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Usuario desactivado correctamente'
            ]);

            $this->showDeleteModal = false;
            $this->selectedUsuario = null;
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al desactivar el usuario: ' . $e->getMessage()
            ]);
        }
    }

    public function cancelarEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedUsuario = null;
    }

    public function guardarUsuario()
    {
        $this->validate([
            'usuario.username' => 'required|string|max:30|unique:usuario,username,' . ($this->usuario['id_usuario'] ?? 'null') . ',id_usuario',
            'usuario.id_persona' => 'required|exists:persona,id_persona',
            'usuario.id_rol_usuario' => 'required|exists:rol_usuario,id_rol_usuario',
        ]);

        try {
            $isNew = !$this->usuario['id_usuario'];
            $passwordRules = $isNew ? ['required', 'min:8', 'confirmed'] : ['nullable', 'min:8', 'confirmed'];
            
            if ($isNew || !empty($this->usuario['password'])) {
                $this->validate([
                    'usuario.password' => $passwordRules,
                    'usuario.password_confirmation' => $isNew ? 'required' : 'nullable',
                ]);
            }

            $data = [
                'id_persona' => $this->usuario['id_persona'],
                'username' => $this->usuario['username'],
                'id_rol_usuario' => $this->usuario['id_rol_usuario'],
                'estado' => $this->usuario['estado'] == 'Activo',
                'updated_at' => now(),
            ];

            if ($isNew) {
                $data['created_at'] = now();
                $data['password_hash'] = Hash::make($this->usuario['password']);
                $data['intentos_fallidos'] = 0;
            } elseif (!empty($this->usuario['password'])) {
                $data['password_hash'] = Hash::make($this->usuario['password']);
            }

            Usuario::updateOrCreate(
                ['id_usuario' => $this->usuario['id_usuario']],
                $data
            );

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => $isNew ? 'Usuario creado correctamente' : 'Usuario actualizado correctamente'
            ]);

            $this->showCreateModal = false;
            $this->showEditModal = false;
            $this->resetFormulario();
            $this->dispatch('usuarioGuardado');

        } catch (\Exception $e) {
            Log::error('Error al guardar usuario', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al guardar el usuario: ' . $e->getMessage()
            ]);
        }
    }

    public function buscarPersonas()
    {
        if (strlen($this->personaSearch) < 3) {
            $this->personas = [];
            $this->showPersonaResults = false;
            return;
        }

        $this->personas = Persona::where('nombres', 'like', '%' . $this->personaSearch . '%')
            ->orWhere('nro_doc', 'like', '%' . $this->personaSearch . '%')
            ->limit(5)
            ->get();
        
        $this->showPersonaResults = true;
    }

    public function seleccionarPersona($personaId, $personaNombre)
    {
        $this->usuario['id_persona'] = $personaId;
        $this->usuario['persona_nombre'] = $personaNombre;
        $this->showPersonaResults = false;
        $this->personaSearch = $personaNombre;
    }

    private function resetFormulario()
    {
        $this->usuario = [
            'id_usuario' => null,
            'id_persona' => null,
            'username' => '',
            'password' => '',
            'password_confirmation' => '',
            'id_rol_usuario' => '',
            'estado' => 'Pendiente',
            'persona_nombre' => '',
        ];
        $this->personaSearch = '';
        $this->personas = [];
        $this->showPersonaResults = false;
    }

    private function resetPasswordFields()
    {
        $this->usuario['password'] = '';
        $this->usuario['password_confirmation'] = '';
    }

    public function render()
    {
        $query = Usuario::query()
            ->with(['persona']);
            
        // Filtros
        if (!empty($this->search)) {
            $query->whereHas('persona', function ($q) {
                $q->where('nombres', 'like', '%' . $this->search . '%')
                  ->orWhere('nro_doc', 'like', '%' . $this->search . '%');
            })
            ->orWhere('username', 'like', '%' . $this->search . '%');
        }
        
        if (!empty($this->filtroRol)) {
            $query->where('id_rol_usuario', $this->filtroRol);
        }
        
        if ($this->filtroEstado !== '') {
            $query->where('estado', $this->filtroEstado == 'Activo');
        }
        
        // Ordenación
        $query->orderBy($this->sortField, $this->sortDirection);
        
        // Paginación
        $usuarios = $query->paginate($this->perPage);
        
        // No necesitamos cargar roles de nuevo, ya los tenemos en $this->roles
        $roles = $this->roles;
        
        return view('livewire.usuarios-listado', [
            'usuarios' => $usuarios,
            'roles' => $roles
        ]);
    }
}
