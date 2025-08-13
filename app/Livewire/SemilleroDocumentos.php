<?php

namespace App\Livewire;

use App\Models\Semillero;
use App\Models\SemilleroDocumento;
use Livewire\Component;
use Livewire\WithFileUploads;

class SemilleroDocumentos extends Component
{
    use WithFileUploads;

    public int $semilleroId;
    public $archivo;
    public string $nombre = '';
    public string $tipo = 'material';

    public bool $visible = true; // por consistencia

    public function subir(): void
    {
        \Gate::authorize('manage', \App\Models\Semillero::findOrFail($this->semilleroId));
        $this->validate([
            'archivo' => ['required','file','mimes:pdf','max:5120'],
            'nombre' => ['nullable','string','max:255'],
        ]);
        $originalName = $this->archivo->getClientOriginalName();
        $titulo = trim((string)$this->nombre) !== '' ? trim((string)$this->nombre) : pathinfo($originalName, PATHINFO_FILENAME);
        $path = $this->archivo->store('semilleros/documentos', 'public');
        SemilleroDocumento::create([
            'id_semillero' => $this->semilleroId,
            'titulo' => $titulo,
            'tipo' => $this->tipo,
            'path' => $path,
            'original_name' => $originalName,
            'mime' => $this->archivo->getMimeType(),
            'size' => $this->archivo->getSize(),
        ]);
        $this->dispatch('toast', type: 'success', message: 'Documento cargado');
        $this->reset(['archivo','nombre','tipo','visible']);
    }

    public function eliminar(int $id): void
    {
        \Gate::authorize('manage', \App\Models\Semillero::findOrFail($this->semilleroId));
        $doc = SemilleroDocumento::where('id_semillero', $this->semilleroId)->findOrFail($id);
        \Storage::disk('public')->delete($doc->path);
        $doc->delete();
        $this->dispatch('toast', type: 'success', message: 'Documento eliminado');
    }

    public function render()
    {
        $semillero = Semillero::with('documentos')->findOrFail($this->semilleroId);
        \Gate::authorize('view', $semillero);
        return view('livewire.semillero-documentos', compact('semillero'));
    }
}


