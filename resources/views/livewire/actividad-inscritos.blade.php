<div>
  <div class="row g-3 align-items-end position-relative">
    <div class="col-md-6 position-relative">
      <label class="form-label">Buscar persona (DNI o nombre)</label>
      <input type="text" class="form-control" wire:model.live.debounce.300ms="busqueda" placeholder="Ej.: 12345678 o Juan" autocomplete="off" id="busquedaInput" />
      @if(!empty($sugerencias))
        <div class="list-group mt-1 position-absolute w-100" style="max-height:240px; overflow:auto; z-index:1050;">
          @foreach($sugerencias as $idx => $s)
            <button type="button" class="list-group-item list-group-item-action" wire:key="sug-{{ $s['id'] }}-{{ $idx }}" wire:click="seleccionarPersona({{ $s['id'] }})">{{ $s['label'] }}</button>
          @endforeach
        </div>
      @endif
    </div>
    <div class="col-md-3">
      <label class="form-label">Tipo de participante</label>
      <select class="form-select" wire:model.defer="form.tipo_participante">
        <option>Estudiante</option>
        <option>Docente</option>
        <option>Administrativo</option>
        <option>Externo</option>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Fuente</label>
      <select class="form-select" wire:model.defer="form.fuente">
        <option>Interno</option>
        <option>Web</option>
        <option>Otro</option>
      </select>
    </div>
    <div class="col-12 d-flex justify-content-end">
      @can('manage', $actividad)
        <button class="btn btn-primary" type="button" wire:click.prevent="inscribir">Inscribir</button>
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
          <th>Correo</th>
          <th>Tipo</th>
          <th>Estado</th>
          <th>Inscrito</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($actividad->inscripciones as $i)
          <tr>
            <td>{{ $i->dni }}</td>
            <td>{{ $i->nombre }}</td>
            <td>{{ $i->correo }}</td>
            <td>{{ $i->tipo_participante }}</td>
            <td>
              <div class="btn-group btn-group-sm" role="group">
                @can('manage', $actividad)
                  <button class="btn {{ $i->estado==='Inscrito' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="cambiarEstado({{ $i->id_actividad_inscripcion }}, 'Inscrito')">Inscrito</button>
                  <button class="btn {{ $i->estado==='Cancelado' ? 'btn-warning' : 'btn-outline-warning' }}" wire:click="cambiarEstado({{ $i->id_actividad_inscripcion }}, 'Cancelado')">Cancelado</button>
                  <button class="btn {{ $i->estado==='Aprobado' ? 'btn-success' : 'btn-outline-success' }}" wire:click="cambiarEstado({{ $i->id_actividad_inscripcion }}, 'Aprobado')">Aprobado</button>
                @endcan
              </div>
            </td>
            <td>{{ optional($i->fecha_inscripcion)->format('d/m/Y') }}</td>
            <td class="text-center">
              @can('manage', $actividad)
                <button class="btn btn-sm btn-outline-danger" wire:click="quitar({{ $i->id_actividad_inscripcion }})"><i class="bi bi-trash"></i></button>
              @endcan
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">Sin inscritos</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


