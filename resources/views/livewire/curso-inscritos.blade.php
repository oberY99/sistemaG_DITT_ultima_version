<div>
  <div class="row g-3 align-items-end">
    <div class="col-md-6">
      <label class="form-label">Buscar persona (DNI o nombre)</label>
      <input type="text" class="form-control" wire:model.live="busqueda" placeholder="Ej.: 12345678 o Juan" autocomplete="off" id="busquedaInput" />
      @if(!empty($sugerencias))
            <div class="list-group mt-1 position-absolute w-100" style="max-height:240px; overflow:auto; z-index:1050;">
                @foreach($sugerencias as $s)
                    <button type="button" class="list-group-item list-group-item-action"
                            wire:click="seleccionarPersona({{ $s['id'] }})">
                        {{ $s['label'] }}
                    </button>
                @endforeach
            </div>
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
      @can('manage', $curso)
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
          <th>Estado</th>
          <th>Inscrito</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($curso->inscripciones as $i)
          <tr wire:key="{{ $i->id_curso_inscripcion }}">
            <td>{{ $i->dni }}</td>
            <td>{{ $i->nombre }}</td>
            <td>{{ $i->correo }}</td>
            <td>
              <div class="btn-group btn-group-sm" role="group">
                @can('manage', $curso)
                  <button class="btn {{ $i->estado==='Inscrito' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="cambiarEstado({{ $i->id_curso_inscripcion }}, 'Inscrito')">Inscrito</button>
                  <button class="btn {{ $i->estado==='Cancelado' ? 'btn-warning' : 'btn-outline-warning' }}" wire:click="cambiarEstado({{ $i->id_curso_inscripcion }}, 'Cancelado')">Cancelado</button>
                  <button class="btn {{ $i->estado==='Aprobado' ? 'btn-success' : 'btn-outline-success' }}" wire:click="cambiarEstado({{ $i->id_curso_inscripcion }}, 'Aprobado')">Aprobado</button>
                @endcan
              </div>
            </td>
            <td>{{ optional($i->created_at)->format('d/m/Y') ?? 'N/A' }}</td>
            <td class="text-center">
              @can('manage', $curso)
                <button class="btn btn-sm btn-outline-danger" wire:click="quitar({{ $i->id_curso_inscripcion }})"><i class="bi bi-trash"></i></button>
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
<!--
<script>
    function seleccionarYActualizar(id, label) {
        console.log('Seleccionando:', id, label);

        // 1. Actualizar el input INMEDIATAMENTE
        const input = document.getElementById('busquedaInput');
        if (input) {
            input.value = label;
            input.blur(); // Quitar foco para que se vea el cambio
        }
    }
    Livewire.dispatch('seleccionarPersona', id).then(() => {
        setTimeout(() => {
            if (input) {
                input.value = label;
            }
        }, 50);
    });
    window.addEventListener('update-busqueda', event => {
        const input = document.getElementById('busquedaInput');
        if (input) {
            input.value = event.detail.value;
            input.blur(); // Optional: Remove focus to hide suggestions and confirm update
        }
    });
</script>



