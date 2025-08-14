<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Usuario;
// use App\Models\RolUsuario; // No existe la tabla aún
use App\Models\Persona;
use App\Models\Area;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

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
    public $filtroArea = '';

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
    public $areasDisponibles = [];

    protected $listeners = [
        'usuarioCreado' => '$refresh',
        'usuarioActualizado' => '$refresh',
        'refreshComponent' => '$refresh'
    ];

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        // Definimos roles estáticos hasta que exista la tabla rol_usuarios
        $baseRoles = [
            (object)['id_rol_usuario' => 1, 'nombre_rol' => 'Administrador'],
            (object)['id_rol_usuario' => 2, 'nombre_rol' => 'Coordinador'],
            (object)['id_rol_usuario' => 3, 'nombre_rol' => 'Docente'],
            (object)['id_rol_usuario' => 4, 'nombre_rol' => 'Estudiante'],
        ];
        // Evitar problemas de caché en Livewire: lee de request auth de forma segura
        try {
            $currentUser = Auth::user();
            $username = is_object($currentUser) ? strtolower((string)($currentUser->username ?? '')) : '';
            $roleId = is_object($currentUser) ? (int)($currentUser->id_rol_usuario ?? 0) : 0;
        } catch (\Throwable $e) {
            $username = '';
            $roleId = 0;
        }
        $isSuper = $roleId === 5;
        $isCoreAdmin = in_array($username, ['ober','ever'], true);
        if ($isSuper || $isCoreAdmin) {
            $baseRoles[] = (object)['id_rol_usuario' => 5, 'nombre_rol' => 'Superadmin'];
        }
        $this->roles = collect($baseRoles);

        // Áreas internas disponibles para asignación
        try {
            $this->areasDisponibles = Area::whereIn('codigo', ['INNOV','TRANSF','PROPINT'])
                ->orderBy('orden')
                ->get(['id','nombre','codigo'])
                ->toArray();
        } catch (\Throwable $e) {
            $this->areasDisponibles = [];
        }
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

    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->resetPage();
        $this->dispatch('search-cleared');
    }

    public function limpiarFiltros()
    {
        $this->filtroRol = '';
        $this->filtroEstado = '';
        $this->filtroArea = '';
        $this->resetPage();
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
        $this->usuario['areas'] = [];
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetFormulario();
        $this->dispatch('modal-closed');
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
            'password' => '',
            'password_confirmation' => '',
            'areas' => method_exists($usuario, 'areas') ? $usuario->areas()->pluck('id')->toArray() : [],
        ];

        // Si hay una persona asociada, cargarla
        if ($usuario->id_persona) {
            $persona = Persona::find($usuario->id_persona);
            if ($persona) {
                $this->usuario['persona_nombre'] = $persona->nombres;
                $this->personaSearch = $persona->nombres;
            }
        }

        $this->showEditModal = true;
        $this->dispatch('modal-opened');

        Log::info('Editando usuario', [
            'id' => $id,
            'selectedUsuario' => $this->selectedUsuario->toArray()
        ]);
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->resetFormulario();
        $this->dispatch('modal-closed');
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedUsuario = null;
        $this->dispatch('modal-closed');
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
        $this->dispatch('modal-opened');
    }

    public function cerrarModalCambiarPassword()
    {
        $this->showChangePasswordModal = false;
        $this->resetPasswordFields();
        $this->dispatch('modal-closed');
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
        $this->dispatch('modal-opened');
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
            $this->dispatch('modal-closed');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al desactivar el usuario: ' . $e->getMessage()
            ]);
        }
    }

    public function activarUsuario($id)
    {
        try {
            $usuario = Usuario::find($id);
            if (!$usuario) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Usuario no encontrado'
                ]);
                return;
            }

            $usuario->estado = true;
            $usuario->updated_at = now();
            $usuario->save();

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Usuario activado correctamente'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al activar el usuario: ' . $e->getMessage()
            ]);
        }
    }

    public function cancelarEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedUsuario = null;
        $this->dispatch('modal-closed');
    }

    public function guardarUsuario()
    {
        // Validaciones básicas
        $this->validate([
            'usuario.username' => 'required|string|max:30|unique:usuario,username,' . ($this->usuario['id_usuario'] ?? 'null') . ',id_usuario',
            'usuario.id_persona' => 'required|exists:persona,id_persona',
            'usuario.id_rol_usuario' => 'required',
        ]);

        try {
            $isNew = !$this->usuario['id_usuario'];

            // Validar contraseña solo si es necesario
            if ($isNew || !empty($this->usuario['password'])) {
                $passwordRules = $isNew ? ['required', 'min:8', 'confirmed'] : ['nullable', 'min:8', 'confirmed'];
                $this->validate([
                    'usuario.password' => $passwordRules,
                    'usuario.password_confirmation' => $isNew ? 'required' : 'nullable',
                ]);
            }

            // Verificar que la persona no tenga ya un usuario asignado
            $usuarioExistente = Usuario::where('id_persona', $this->usuario['id_persona'])
                ->when(!$isNew, function($query) {
                    // Excluir el usuario actual si es edición
                    $query->where('id_usuario', '!=', $this->usuario['id_usuario']);
                })
                ->first();

            if ($usuarioExistente) {
                $this->addError('usuario.id_persona', 'Esta persona ya tiene un usuario asignado.');
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Esta persona ya tiene un usuario asignado.'
                ]);
                return;
            }

            // Verificar que el username no exista (adicional a la validación de Laravel)
            $usernameExistente = Usuario::where('username', $this->usuario['username'])
                ->when(!$isNew, function($query) {
                    $query->where('id_usuario', '!=', $this->usuario['id_usuario']);
                })
                ->first();

            if ($usernameExistente) {
                $this->addError('usuario.username', 'Este nombre de usuario ya está en uso.');
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Este nombre de usuario ya está en uso.'
                ]);
                return;
            }

            // Preparar datos para guardar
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

            // Crear o actualizar usuario
            $modelo = Usuario::updateOrCreate(
                ['id_usuario' => $this->usuario['id_usuario']],
                $data
            );

            // Sincronizar áreas internas
            if (method_exists($modelo, 'areas')) {
                $modelo->areas()->sync($this->usuario['areas'] ?? []);
            }

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => $isNew ? 'Usuario creado correctamente' : 'Usuario actualizado correctamente'
            ]);

            $this->showCreateModal = false;
            $this->showEditModal = false;
            $this->resetFormulario();
            $this->dispatch('modal-closed');
            $this->dispatch('usuarioGuardado');

        } catch (\Exception $e) {
            Log::error('Error al guardar usuario', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'usuario_data' => $this->usuario
            ]);

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al guardar el usuario: ' . $e->getMessage()
            ]);
        }
    }

    public function buscarPersonas()
    {
        if (strlen($this->personaSearch) < 2) {
            $this->personas = [];
            $this->showPersonaResults = false;
            return;
        }

        // Buscar personas que NO tengan usuario asignado (excepto si estamos editando)
        $this->personas = Persona::where(function($query) {
            $query->where('nombres', 'like', '%' . $this->personaSearch . '%')
                  ->orWhere('nro_doc', 'like', '%' . $this->personaSearch . '%');
        })
        ->whereDoesntHave('usuario', function($query) {
            // Si estamos editando, excluir el usuario actual
            if (!empty($this->usuario['id_usuario'])) {
                $query->where('id_usuario', '!=', $this->usuario['id_usuario']);
            }
        })
        ->limit(10)
        ->get();

        $this->showPersonaResults = true;
    }

    public function seleccionarPersona($personaId, $personaNombre)
    {
        $this->usuario['id_persona'] = $personaId;
        $this->usuario['persona_nombre'] = $personaNombre;
        $this->personaSearch = $personaNombre;
        $this->showPersonaResults = false;

        // Limpiar errores previos relacionados con la persona
        $this->resetErrorBag(['usuario.id_persona']);
    }

    public function limpiarPersona()
    {
        $this->usuario['id_persona'] = null;
        $this->usuario['persona_nombre'] = '';
        $this->personaSearch = '';
        $this->personas = [];
        $this->showPersonaResults = false;
    }

    public function updatedPersonaSearch()
    {
        // Si el usuario borra el campo, limpiar la selección
        if (empty($this->personaSearch)) {
            $this->limpiarPersona();
            return;
        }

        // Si el texto no coincide con la persona seleccionada, limpiar la selección
        if (!empty($this->usuario['persona_nombre']) &&
            $this->personaSearch !== $this->usuario['persona_nombre']) {
            $this->usuario['id_persona'] = null;
            $this->usuario['persona_nombre'] = '';
        }

        // Buscar automáticamente si hay suficientes caracteres
        if (strlen($this->personaSearch) >= 2) {
            $this->buscarPersonas();
        }
    }

    private function resetFormulario()
    {
        $this->usuario = [
            'id_usuario' => null,
            'id_persona' => null,
            'nro_doc' => '',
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
        $this->selectedUsuario = null;

        // Limpiar todos los errores
        $this->resetErrorBag();
    }

    private function resetPasswordFields()
    {
        $this->usuario['password'] = '';
        $this->usuario['password_confirmation'] = '';
    }

    public function verificarPersonaExistente($personaId)
    {
        $usuarioExistente = Usuario::where('id_persona', $personaId)
            ->when(!empty($this->usuario['id_usuario']), function($query) {
                $query->where('id_usuario', '!=', $this->usuario['id_usuario']);
            })
            ->first();

        return $usuarioExistente ? true : false;
    }

    public function render()
    {
        $query = Usuario::query()
        ->join('persona', 'usuario.id_persona', '=', 'persona.id_persona')
        ->select(
            'usuario.*',
            'persona.nombres as persona_nombres',
            'persona.nro_doc as persona_nro_doc',
            'persona.correo as persona_correo'
        );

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

        if (!empty($this->filtroArea) && method_exists(new Usuario, 'areas')) {
            $query->whereHas('areas', function($qq){
                $qq->where('areas.id', $this->filtroArea);
            });
        }

        // Ordenación
        $sortField = match($this->sortField) {
            'persona.nro_doc' => 'persona_nro_doc',
            'persona.nombres' => 'persona_nombres',
            default => $this->sortField
        };
        $query->orderBy($sortField, $this->sortDirection);

        // Paginación
        $usuarios = $query->paginate($this->perPage);

        // Asegurar que Superadmin esté disponible si el usuario autenticado es ober/ever o rol 5
        try {
            $cu = Auth::user();
            $uName = is_object($cu) ? strtolower((string)($cu->username ?? '')) : '';
            $rId = is_object($cu) ? (int)($cu->id_rol_usuario ?? 0) : 0;
            $shouldIncludeSuper = in_array($uName, ['ober','ever'], true) || $rId === 5;
            if ($shouldIncludeSuper && !$this->roles->contains(function($r){ return (int)$r->id_rol_usuario === 5; })) {
                $this->roles = $this->roles->push((object)['id_rol_usuario' => 5, 'nombre_rol' => 'Superadmin']);
            }
        } catch (\Throwable $e) {}

        $roles = $this->roles;

        return view('livewire.usuarios-listado', [
            'usuarios' => $usuarios,
            'roles' => $roles
        ]);
    }
}
