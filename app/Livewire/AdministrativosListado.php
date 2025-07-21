<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Persona;
use App\Models\Administrativo;
use App\Models\TipoPersona;
use App\Models\TipoDocPerson;
use App\Models\Cargo;

class AdministrativosListado extends Component
{
    use WithPagination;

    public $busqueda = '';
    public $filtroOficina = '';
    public $filtroCargo = '';
    public $filtroActivo = '';

    protected $listeners = ['administrativoGuardado'];

    public function administrativoGuardado()
    {
        $this->dispatch('mostrarAlerta', ['mensaje' => 'Administrativo guardado con éxito.', 'tipo' => 'success']);
        $this->dispatch('cerrarModal'); // Evento para cerrar el modal desde JS
        $this->render(); // Forzar re-renderizado
    }

    public function crearAdministrativo()
    {
        $this->dispatch('resetWizard');
        $this->dispatch('abrirModal'); // Evento para abrir el modal desde JS
    }

    public function editarAdministrativo($id)
    {
        $this->dispatch('cargarAdministrativo', $id);
        $this->dispatch('abrirModal'); // Evento para abrir el modal desde JS
    }

    public function render()
    {
        $query = Administrativo::with(['persona', 'oficina', 'cargo'])
            ->whereHas('persona', function ($q) {
                $q->when($this->busqueda, function ($q) {
                    return $q->where(function ($q) {
                        $q->where('nombres', 'LIKE', '%' . $this->busqueda . '%')
                          ->orWhere('nro_doc', 'LIKE', '%' . $this->busqueda . '%')
                          ->orWhere('correo', 'LIKE', '%' . $this->busqueda . '%');
                    });
                })
                ->when($this->filtroActivo !== '', function ($q) {
                    return $q->where('activo', $this->filtroActivo);
                });
            })
            ->when($this->filtroOficina, function ($q) {
                return $q->where('id_oficina', $this->filtroOficina);
            })
            ->when($this->filtroCargo, function ($q) {
                return $q->where('id_cargo', $this->filtroCargo);
            })
            ->orderBy('id_administrativo', 'desc');

        $administrativos = $query->paginate(10);
        $oficinas = Oficina::where('activo', 1)->get();
        $cargos = Cargo::where('activo', 1)->get();

        return view('livewire.administrativos-listado', [
            'administrativos' => $administrativos,
            'oficinas' => $oficinas,
            'cargos' => $cargos,
        ]);
    }

    public function cambiarEstadoAdministrativo($idAdministrativo)
    {
        try {
            $administrativo = Administrativo::findOrFail($idAdministrativo);
            $administrativo->activo = !$administrativo->activo;
            $administrativo->save();
            
            // También actualizamos el estado de la persona asociada
            $persona = $administrativo->persona;
            if ($persona) {
                $persona->activo = $administrativo->activo;
                $persona->save();
            }
            
            $estado = $administrativo->activo ? 'activado' : 'desactivado';
            $this->dispatch('mostrarAlerta', ['mensaje' => "Administrativo y persona asociada {$estado}s correctamente", 'tipo' => 'success']);
        } catch (\Exception $e) {
            $this->dispatch('mostrarAlerta', ['mensaje' => 'Error al cambiar estado: ' . $e->getMessage(), 'tipo' => 'error']);
        }
    }
}
