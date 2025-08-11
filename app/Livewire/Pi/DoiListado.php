<?php

namespace App\Livewire\Pi;

use App\Models\Persona;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class DoiListado extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;
    public bool $showModal = false;

    // Formulario (plantilla)
    public array $form = [
        'titulo' => '',
        'resumen' => '',
        'inventores' => [], // arreglo de id_persona
    ];

    // Autocompletado inventores
    public string $inventorSearch = '';
    public array $inventorOptions = [];

    public function updatingSearch(): void { $this->resetPage(); }

    private function emptyPaginator(): LengthAwarePaginator
    {
        $items = collect([]);
        return new LengthAwarePaginator(
            $items,
            0,
            $this->perPage,
            request()->input('page', 1),
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function openCreate(): void
    {
        $this->form = [
            'titulo' => '',
            'resumen' => '',
            'inventores' => [],
        ];
        $this->inventorSearch = '';
        $this->inventorOptions = [];
        $this->showModal = true;
        $this->dispatch('modal-opened');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->dispatch('modal-closed');
    }

    public function updatedInventorSearch(): void
    {
        $term = trim($this->inventorSearch);
        if ($term === '') { $this->inventorOptions = []; return; }
        $this->inventorOptions = Persona::query()
            ->where('nombres','like',"%{$term}%")
            ->orWhere('nro_doc','like',"%{$term}%")
            ->orderBy('nombres')
            ->limit(10)
            ->get(['id_persona','nombres','nro_doc'])
            ->map(fn($p) => [
                'id' => $p->id_persona,
                'label' => $p->nombres.' ('.$p->nro_doc.')',
            ])->toArray();
    }

    public function selectInventor(int $personaId): void
    {
        if (!in_array($personaId, $this->form['inventores'] ?? [])) {
            $this->form['inventores'][] = $personaId;
        }
        $this->inventorSearch = '';
        $this->inventorOptions = [];
    }

    public function removeInventor(int $personaId): void
    {
        $this->form['inventores'] = array_values(array_filter(
            $this->form['inventores'],
            fn($id) => (int)$id !== (int)$personaId
        ));
    }

    public function save(): void
    {
        $this->validate([
            'form.titulo' => ['required','string','min:5','max:255'],
            'form.resumen' => ['nullable','string','max:2000'],
            'form.inventores' => ['array','min:1'],
        ]);

        // Aquí se implementará la persistencia real cuando definamos el modelo de PI
        $this->dispatch('toast', type: 'success', message: 'DOI (plantilla) validada. Falta persistencia cuando PI esté listo.');
        $this->closeModal();
    }

    public function render()
    {
        // Placeholder: cuando el modelo esté listo, reemplazar por el query real
        $dois = $this->emptyPaginator();

        return view('livewire.pi.doi-listado', [
            'dois' => $dois,
        ]);
    }
}


