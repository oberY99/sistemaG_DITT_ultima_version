<?php

namespace App\Livewire;

use App\Models\Semillero;
use App\Models\SemilleroResultado;
use Livewire\Component;

class SemilleroResultados extends Component
{
    public int $semilleroId;
    public array $form = [
        'titulo' => '',
        'tipo' => 'Publicación',
        'fecha' => null,
        'evidencia_url' => null,
        'descripcion' => null,
    ];

    public function agregar(): void
    {
        \Gate::authorize('manage', \App\Models\Semillero::findOrFail($this->semilleroId));
        $this->validate([
            'form.titulo' => ['required','string','max:255'],
            'form.tipo' => ['required','string','max:50'],
            'form.fecha' => ['nullable','date'],
            'form.evidencia_url' => ['nullable','url'],
            'form.descripcion' => ['nullable','string'],
        ]);
        $s = Semillero::findOrFail($this->semilleroId);
        SemilleroResultado::create([
            'id_semillero' => $s->id_semillero,
            'titulo' => $this->form['titulo'],
            'tipo' => $this->form['tipo'],
            'fecha' => $this->form['fecha'],
            'evidencia_url' => $this->form['evidencia_url'],
            'descripcion' => $this->form['descripcion'],
        ]);
        $this->dispatch('toast', type: 'success', message: 'Resultado agregado');
        $this->form = ['titulo'=>'','tipo'=>'Publicación','fecha'=>null,'evidencia_url'=>null,'descripcion'=>null];
    }

    public function quitar(int $id): void
    {
        \Gate::authorize('manage', \App\Models\Semillero::findOrFail($this->semilleroId));
        $r = SemilleroResultado::where('id_semillero', $this->semilleroId)->findOrFail($id);
        $r->delete();
        $this->dispatch('toast', type: 'success', message: 'Resultado eliminado');
    }

    public function render()
    {
        \Gate::authorize('view', \App\Models\Semillero::findOrFail($this->semilleroId));
        $resultados = SemilleroResultado::where('id_semillero', $this->semilleroId)
            ->orderByRaw('COALESCE(fecha, created_at) DESC')
            ->get();
        return view('livewire.semillero-resultados', compact('resultados'));
    }
}


