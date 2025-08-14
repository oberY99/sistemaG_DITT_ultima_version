<?php

namespace App\Livewire;

use App\Models\Proyecto;
use App\Models\ProyectoDocumento;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProyectoDocumentos extends Component
{
    use WithFileUploads;

    public int $proyectoId;
    public $archivo; // uploaded file
    public string $nombre = '';
    public string $tipo = 'material';

    public function mount(int $proyectoId): void
    {
        $this->proyectoId = $proyectoId;
    }

    public function subir(): void
    {
        $this->validate([
            'archivo' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'nombre' => ['required', 'string', 'max:255'],
        ]);
        $path = $this->archivo->store('proyectos/documentos', 'public');
        ProyectoDocumento::create([
            'id_proyecto' => $this->proyectoId,
            'nombre' => $this->nombre,
            'path' => $path,
            'tipo' => $this->tipo,
            'visible' => true,
        ]);
        $this->dispatch('toast', type: 'success', message: 'Documento cargado');
        $this->reset(['archivo','nombre','tipo']);
    }

    public function eliminar(int $id): void
    {
        $doc = ProyectoDocumento::where('id_proyecto', $this->proyectoId)->findOrFail($id);
        Storage::disk('public')->delete($doc->path);
        $doc->delete();
        $this->dispatch('toast', type: 'success', message: 'Documento eliminado');
    }

    public function render()
    {
        $proyecto = Proyecto::with('documentos')->findOrFail($this->proyectoId);
        return view('livewire.proyecto-documentos', compact('proyecto'));
    }
}
