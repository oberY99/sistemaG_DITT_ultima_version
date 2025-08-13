<?php

namespace App\Livewire;

use App\Models\ActividadDocumento;
use App\Models\ActividadFormativa;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ActividadMateriales extends Component
{
    use WithFileUploads;

    public int $actividadId;
    public $archivo;
    public string $nombre = '';
    public string $tipo = 'material';
    public bool $visible = true;

    public function mount(int $actividadId): void
    {
        $this->actividadId = $actividadId;
    }

    public function subir(): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        $this->validate([
            'archivo' => ['required','file','max:5120'],
            'nombre' => ['required','string','max:255'],
        ]);
        $path = $this->archivo->store('actividades/documentos', 'public');
        ActividadDocumento::create([
            'id_actividad_formativa' => $this->actividadId,
            'nombre' => $this->nombre,
            'path' => $path,
            'tipo' => $this->tipo,
            'visible_a_inscritos' => $this->visible,
        ]);
        $this->dispatch('toast', type: 'success', message: 'Documento cargado');
        $this->reset(['archivo','nombre','tipo','visible']);
    }

    public function eliminar(int $id): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        $doc = ActividadDocumento::where('id_actividad_formativa', $this->actividadId)->findOrFail($id);
        Storage::disk('public')->delete($doc->path);
        $doc->delete();
        $this->dispatch('toast', type: 'success', message: 'Documento eliminado');
    }

    public function render()
    {
        $actividad = ActividadFormativa::with('documentos')->findOrFail($this->actividadId);
        \Gate::authorize('view', $actividad);
        return view('livewire.actividad-materiales', compact('actividad'));
    }
}


