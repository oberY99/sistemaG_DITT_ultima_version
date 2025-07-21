<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Estudiante;
use App\Models\Persona;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EstudiantesListado extends Component
{
    use WithPagination;

    public $busqueda = '';
    public $filtroActivo = ''; // '', '1', '0'

    public $sortField = 'id_estudiante';
    public $sortDirection = 'desc';

    protected $listeners = [
        'estudianteGuardado' => '$refresh',
        'cambiarEstadoEstudiante' => 'cambiarEstado'
    ];

    public function updatingBusqueda()
    {
        $this->resetPage();
    }

    public function limpiarBusqueda()
    {
        $this->reset('busqueda');
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function solicitarCreacion()
    {
        $this->dispatch('abrirWizardCreacion');
    }

    public function solicitarEdicion($estudianteId)
    {
        $this->dispatch('abrirWizardEdicion', estudianteId: $estudianteId);
    }

    public function confirmarCambiarEstado($estudianteId)
    {
        $this->dispatch('mostrar-alerta-confirmacion', $estudianteId);
    }

    public function cambiarEstado($estudianteId)
    {
        DB::beginTransaction();
        try {
            $estudiante = Estudiante::with('persona')->find($estudianteId);

            if (!$estudiante || !$estudiante->persona) {
                throw new \Exception("No se encontró el estudiante o la persona asociada.");
            }

            // Alternar el estado de la persona
            $nuevoEstado = !$estudiante->persona->activo;
            $estudiante->persona->activo = $nuevoEstado;
            $estudiante->persona->save();

            DB::commit();

            $mensaje = $nuevoEstado ? 'Estudiante activado correctamente.' : 'Estudiante desactivado correctamente.';
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => $mensaje
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al cambiar estado del estudiante: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Hubo un error al cambiar el estado del estudiante.'
            ]);
        }
    }

    public function render()
    {
        $query = Estudiante::with(['persona.tipoDocumento', 'escuela'])
            ->whereHas('persona', function ($q) {
                if ($this->filtroActivo !== '') {
                    $q->where('activo', $this->filtroActivo);
                }

                $q->when($this->busqueda, function ($subQuery) {
                    $subQuery->where('nombres', 'like', '%' . $this->busqueda . '%')
                             ->orWhere('nro_doc', 'like', '%' . $this->busqueda . '%')
                             ->orWhere('correo', 'like', '%' . $this->busqueda . '%');
                });
            });

        $estudiantes = $query->orderBy($this->sortField, $this->sortDirection)->paginate(10);

        return view('livewire.estudiantes-listado', [
            'estudiantes' => $estudiantes,
        ]);
    }
}
