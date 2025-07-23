<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\DocenteEscuela;
use App\Models\Escuela;

class DocentesListado extends Component
{
    use WithPagination;

    public $busqueda = '';
    public $filtroEscuela = '';
    public $filtroActivo = '';
    public $showModal = false;

    protected $listeners = ['docenteGuardado' => 'refrescarLista'];

    public function refrescarLista()
    {
        $this->showModal = false;
        $this->dispatch('mostrarAlerta', ['mensaje' => 'Docente guardado con éxito.', 'tipo' => 'success']);
    }

    public function render()
    {
        $query = DocenteEscuela::with(['persona.genero', 'persona.tipoDocumento', 'escuela'])
            ->whereHas('persona', function ($q) {
                $q->when($this->busqueda, function ($q) {
                    $q->where('nombres', 'like', "%{$this->busqueda}%")
                      ->orWhere('nro_doc', 'like', "%{$this->busqueda}%")
                      ->orWhere('correo', 'like', "%{$this->busqueda}%");
                });
            })
            ->when($this->filtroEscuela, fn($q) => $q->where('id_escuela', $this->filtroEscuela))
            ->when($this->filtroActivo !== '', fn($q) => $q->where('activo', $this->filtroActivo))
            ->orderBy('id_docente_escuela', 'desc');

        $docentes = $query->paginate(10);
        $escuelas = Escuela::where('activo', 1)->get();

        return view('livewire.docentes-listado', [
            'docentes' => $docentes,
            'escuelas' => $escuelas,
        ]);
    }

    public function crearDocente()
    {
        $this->dispatch('resetWizard');
        $this->showModal = true;
    }

    public function editarDocente($id)
    {
        $this->dispatch('cargarDocente', id: $id);
        $this->showModal = true;
    }

    public function cambiarEstado($id)
    {
        try {
            $docenteEscuela = DocenteEscuela::findOrFail($id);
            $docenteEscuela->activo = !$docenteEscuela->activo;
            $docenteEscuela->save();

            $mensaje = $docenteEscuela->activo ? 'Docente activado correctamente.' : 'Docente desactivado correctamente.';
            $this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => $mensaje]);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'Error al cambiar el estado del docente.']);
        }
    }
}

