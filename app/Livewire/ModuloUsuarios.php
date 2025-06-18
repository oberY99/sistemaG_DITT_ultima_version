<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Usuario;

class ModuloUsuarios extends Component
{
    use WithPagination;
    
    public $vista = 'lista'; // lista, crear, editar
    public $usuarioId = null;
    public $mostrarModulo = false;
    
    // Datos del formulario
    public $nombre;
    public $email;
    public $password;
    public $rol;
    public $estado = true;
    
    protected $rules = [
        'nombre' => 'required|min:3',
        'email' => 'required|email',
        'password' => 'required|min:6',
        'rol' => 'required',
    ];
    
    public function mount()
    {
        $this->mostrarModulo = false;
    }
    
    public function toggleModulo()
    {
        $this->mostrarModulo = !$this->mostrarModulo;
    }
    
    public function cambiarVista($vista)
    {
        $this->vista = $vista;
        $this->resetearFormulario();
    }
    
    public function crear()
    {
        $this->validate();
        
        Usuario::create([
            'nombre' => $this->nombre,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'rol' => $this->rol,
            'estado' => $this->estado,
        ]);
        
        session()->flash('mensaje', 'Usuario creado exitosamente.');
        $this->resetearFormulario();
        $this->vista = 'lista';
    }
    
    public function editar($id)
    {
        $usuario = Usuario::findOrFail($id);
        $this->usuarioId = $id;
        $this->nombre = $usuario->nombre;
        $this->email = $usuario->email;
        $this->rol = $usuario->rol;
        $this->estado = $usuario->estado;
        $this->vista = 'editar';
    }
    
    public function actualizar()
    {
        $this->validate([
            'nombre' => 'required|min:3',
            'email' => 'required|email',
            'rol' => 'required',
        ]);
        
        $usuario = Usuario::findOrFail($this->usuarioId);
        
        $datos = [
            'nombre' => $this->nombre,
            'email' => $this->email,
            'rol' => $this->rol,
            'estado' => $this->estado,
        ];
        
        if ($this->password) {
            $datos['password'] = bcrypt($this->password);
        }
        
        $usuario->update($datos);
        
        session()->flash('mensaje', 'Usuario actualizado exitosamente.');
        $this->resetearFormulario();
        $this->vista = 'lista';
    }
    
    public function eliminar($id)
    {
        Usuario::destroy($id);
        session()->flash('mensaje', 'Usuario eliminado exitosamente.');
    }
    
    public function cambiarEstado($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->estado = !$usuario->estado;
        $usuario->save();
    }
    
    private function resetearFormulario()
    {
        $this->usuarioId = null;
        $this->nombre = '';
        $this->email = '';
        $this->password = '';
        $this->rol = '';
        $this->estado = true;
    }
    
    public function render()
    {
        $usuarios = Usuario::paginate(10);
        return view('livewire.modulo-usuarios', compact('usuarios'));
    }
}