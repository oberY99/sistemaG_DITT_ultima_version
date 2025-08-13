<div>
  <div class="row g-3 align-items-end">

    <div class="col-md-6 position-relative">
    <label class="form-label">Buscar persona (DNI o nombre)</label>
    <input type="text" class="form-control" wire:model.live.debounce.300ms="busqueda"
            placeholder="Ej.: 12345678 o Juan" autocomplete="off" id="busquedaInput" />
            @if(!empty($sugerencias))
            <div class="list-group mt-1 position-absolute w-100" style="max-height:240px; overflow:auto; z-index:1050;">
                @foreach($sugerencias as $s)
                    <button type="button" class="list-group-item list-group-item-action"
                            wire:click="seleccionarPersona({{ $s['id'] }})">
                        {{ $s['label'] }}
                    </button>
                @endforeach
            </div>
            @endif
    </div>

    <div class="col-md-2">
      <label class="form-label">Rol</label>
      <select class="form-select" wire:model.defer="form.rol">
        <option>Principal</option>
        <option>Co-facilitador</option>
        <option>Invitado</option>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Horas</label>
      <input type="number" class="form-control" wire:model.defer="form.horas_asignadas" />
    </div>
    <div class="col-md-2">
      <label class="form-label">Remuneración (S/.)</label>
      <input type="number" step="0.01" class="form-control" wire:model.defer="form.remuneracion" />
    </div>
    <div class="col-12">
      <label class="form-label">Observaciones</label>
      <textarea class="form-control" rows="2" wire:model.defer="form.observaciones"></textarea>
    </div>
    <div class="col-12 d-flex justify-content-end">
      @can('manage', $curso)
        <button class="btn btn-primary" type="button" wire:click.prevent="agregar">Agregar docente</button>
      @endcan
    </div>
  </div>

  <hr/>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>DNI</th>
          <th>Nombre</th>
          <th>Rol</th>
          <th>Horas</th>
          <th>Remuneración</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
            @forelse($curso->docentes as $doc)
                <tr wire:key="{{ $doc->id_persona }}">
                    <td>{{ $doc->nro_doc ?? '-' }}</td>
                    <td>{{ $doc->nombres }}</td>
                    <td>{{ $doc->pivot->rol }}</td>
                    <td>{{ $doc->pivot->horas_asignadas }}</td>
                    <td>{{ number_format((float)$doc->pivot->remuneracion, 2) }}</td>
                    <td class="text-center">
                        @can('manage', $curso)
                          <button class="btn btn-sm btn-outline-danger" wire:click="quitar({{ $doc->id_persona }})">
                              <i class="bi bi-trash"></i>
                          </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Sin docentes asignados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
  </div>
</div>

<script>
function seleccionarYActualizar(id, label) {
    console.log('Seleccionando:', id, label);

    // 1. Actualizar el input INMEDIATAMENTE
    const input = document.getElementById('busquedaInput');
    if (input) {
        input.value = label;
        input.blur(); // Quitar foco para que se vea el cambio
    }

    // 2. Llamar al método de Livewire
    Livewire.dispatch('seleccionarPersona', id).then(() => {
        // 3. Asegurar que el input tenga el valor correcto después de Livewire
        setTimeout(() => {
            if (input) {
                input.value = label;
            }
        }, 50);
    });
}
window.addEventListener('update-busqueda', event => {
        const input = document.getElementById('busquedaInput');
        if (input) {
            input.value = event.detail.value;
            input.blur(); // Optional: Remove focus to hide suggestions and confirm update
        }
    });
</script>


