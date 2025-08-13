<div>
  <div class="row g-3 align-items-end">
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
    <div class="col-12 d-flex justify-content-end">
      <button class="btn btn-primary" type="button" wire:click.prevent="agregar">Agregar integrante</button>
    </div>
  </div>

  <hr/>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>DNI</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Inicio</th><th class="text-center">Acciones</th></tr></thead>
      <tbody>
        @forelse($semillero->integrantesTodos as $i)
          <tr>
            <td>{{ $i->dni ?? $i->persona?->nro_doc ?? '—' }}</td>
            <td>{{ $i->nombre ?? $i->persona?->nombres ?? '—' }}</td>
            <td>{{ $i->correo ?? $i->persona?->correo ?? '—' }}</td>
            <td>{{ $i->rol ?? 'Miembro' }}</td>
            <td>{{ optional($i->fecha_inicio ?? $i->created_at)->format('d/m/Y') ?? '—' }}</td>
            <td class="text-center">
              <button class="btn btn-sm btn-outline-danger" wire:click="quitar({{ $i->id_semillero_integrante }})"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted">Sin integrantes</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


