<?php

namespace App\Livewire;

use App\Models\Curso;
use App\Models\CursoDocumento;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class CursoMateriales extends Component
{
    use WithFileUploads;

    public int $cursoId;
    public $archivo; // uploaded file
    public string $nombre = '';
    public string $tipo = 'material';
    public bool $visible = true;

    public function mount(int $cursoId): void
    {
        $this->cursoId = $cursoId;
    }

    public function subir(): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoMateriales.subir click', ['cursoId' => $this->cursoId, 'nombre' => $this->nombre]);
        $this->validate([
            'archivo' => ['required', 'file', 'mimes:pdf', 'max:5120'], // Solo PDF, máximo 5MB
            'nombre' => ['required', 'string', 'max:255'],
        ]);
        $path = $this->archivo->store('cursos/documentos', 'public');
        CursoDocumento::create([
            'id_curso' => $this->cursoId,
            'nombre' => $this->nombre,
            'path' => $path,
            'tipo' => $this->tipo,
            'visible_a_inscritos' => $this->visible,
        ]);
        Log::info('CursoMateriales.subir OK', ['path' => $path]);
        $this->dispatch('toast', type: 'success', message: 'Documento cargado');
        $this->reset(['archivo','nombre','tipo','visible']);
    }

    public function eliminar(int $id): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoMateriales.eliminar', ['id' => $id]);
        $doc = CursoDocumento::where('id_curso', $this->cursoId)->findOrFail($id);
        Storage::disk('public')->delete($doc->path);
        $doc->delete();
        $this->dispatch('toast', type: 'success', message: 'Documento eliminado');
    }

    public function render()
    {
        $curso = Curso::with('documentos')->findOrFail($this->cursoId);
        \Gate::authorize('view', $curso);
        return view('livewire.curso-materiales', compact('curso'));
    }
}


