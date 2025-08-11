<div>
  <div class="row g-3 align-items-end">
    <div class="col-md-3">
      <label class="form-label">Fecha</label>
      <input type="date" class="form-control" wire:model.defer="form.fecha" />
    </div>
    <div class="col-md-2">
      <label class="form-label">Hora inicio</label>
      <input type="time" class="form-control" wire:model.defer="form.hora_inicio" />
    </div>
    <div class="col-md-2">
      <label class="form-label">Hora fin</label>
      <input type="time" class="form-control" wire:model.defer="form.hora_fin" />
    </div>
    <div class="col-md-2">
      <label class="form-label">Modalidad</label>
      <select class="form-select" wire:model.defer="form.modalidad">
        <option>Presencial</option>
        <option>Virtual</option>
        <option>Mixta</option>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Aula/Lugar</label>
      <input type="text" class="form-control" wire:model.defer="form.aula_o_lugar" />
    </div>
    <div class="col-md-6">
      <label class="form-label">Enlace virtual</label>
      <input type="text" class="form-control" wire:model.defer="form.enlace_virtual" />
    </div>
    <div class="col-12 d-flex justify-content-end">
      <button class="btn btn-primary" wire:click="guardar">Agregar sesión</button>
    </div>
  </div>

  <hr/>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Fecha</th>
          <th>Inicio</th>
          <th>Fin</th>
          <th>Modalidad</th>
          <th>Lugar</th>
          <th>Enlace</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($actividad->horarios as $h)
          <tr>
            <td>{{ optional($h->fecha)->format('d/m/Y') }}</td>
            <td>{{ substr((string)$h->hora_inicio,0,5) }}</td>
            <td>{{ substr((string)$h->hora_fin,0,5) }}</td>
            <td>{{ $h->modalidad }}</td>
            <td>{{ $h->aula_o_lugar }}</td>
            <td>{{ $h->enlace_virtual }}</td>
            <td class="text-center">
              <button class="btn btn-sm btn-outline-danger" wire:click="eliminar({{ $h->id_actividad_horario }})"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">Sin sesiones</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


