@props([
  // Soporte dual: navegar a ruta de edición o invocar método Livewire
  'editRoute' => null,
  'editId' => null,
  'toggleId' => null,
  'deleteId' => null,
  // Acción extra opcional: ruta directa o expresión Livewire JS
  'extraRoute' => null,
  'onExtra' => null,
  'extraIcon' => 'bi bi-journal-text',
])

<div class="btn-group btn-group-sm" role="group">
  @if($editRoute)
    <a href="{{ $editRoute }}" class="btn btn-outline-warning" title="Editar">
      <i class="fas fa-edit"></i>
    </a>
  @elseif(!is_null($editId))
    <button type="button" class="btn btn-outline-warning" wire:click="openEdit({{ $editId }})" title="Editar">
      <i class="fas fa-edit"></i>
    </button>
  @endif
  @if(!is_null($toggleId))
    <button type="button" class="btn btn-outline-secondary" wire:click="toggleEstado({{ $toggleId }})" title="Activar/Desactivar">
      <i class="fas fa-power-off"></i>
    </button>
  @endif
  @if($onExtra)
    <button type="button" class="btn btn-outline-info" {{ $onExtra }} title="Acción">
      <i class="{{ $extraIcon }}"></i>
    </button>
  @elseif($extraRoute)
    <a href="{{ $extraRoute }}" class="btn btn-outline-info" title="Acción">
      <i class="{{ $extraIcon }}"></i>
    </a>
  @endif
  @if(!is_null($deleteId))
    <button type="button" class="btn btn-outline-danger" wire:click="confirmDelete({{ $deleteId }})" title="Eliminar">
      <i class="bi bi-trash"></i>
    </button>
  @endif
</div>


