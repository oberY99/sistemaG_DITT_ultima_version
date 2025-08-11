<div>
  <div class="row g-3 align-items-end position-relative">
    <div class="col-md-6">
      <label class="form-label">Buscar persona (DNI o nombre)</label>
      <input type="text" class="form-control" wire:model.live="busqueda" placeholder="Ej.: 12345678 o Juan" autocomplete="off" />
      @if(!empty($sugerencias))
        <div class="list-group mt-1 position-absolute w-100" style="max-height:240px; overflow:auto; z-index:1050;">
          @foreach($sugerencias as $s)
            <button type="button" class="list-group-item list-group-item-action" wire:mousedown.prevent="seleccionarPersona({{ $s['id'] }})">{{ $s['label'] }}</button>
          @endforeach
        </div>
      @endif
    </div>
    <div class="col-md-2">
      <label class="form-label">Rol</label>
      <select class="form-select" wire:model.defer="form.rol">
        <option>Facilitador</option>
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
      <button class="btn btn-primary" type="button" wire:click.prevent="agregar">Agregar docente</button>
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
        @forelse($docentes as $doc)
          <tr>
            <td>{{ $doc->nro_doc }}</td>
            <td>{{ $doc->nombres }}</td>
            <td>{{ $doc->rol }}</td>
            <td>{{ $doc->horas_asignadas }}</td>
            <td>{{ number_format((float)$doc->remuneracion, 2) }}</td>
            <td class="text-center">
              <button class="btn btn-sm btn-outline-danger" wire:click="quitar({{ $doc->id_persona }})"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted">Sin docentes asignados</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


