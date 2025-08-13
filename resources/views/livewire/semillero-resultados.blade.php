<div>
  <div class="row g-3 align-items-end">
    <div class="col-md-4">
      <label class="form-label">Título</label>
      <input type="text" class="form-control" wire:model.defer="form.titulo" placeholder="Ej.: Publicación, Prototipo..." />
      @error('form.titulo')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
      <label class="form-label">Tipo</label>
      <select class="form-select" wire:model.defer="form.tipo">
        <option>Publicación</option>
        <option>Prototipo</option>
        <option>Divulgación</option>
        <option>Otro</option>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Fecha</label>
      <input type="date" class="form-control" wire:model.defer="form.fecha" />
      @error('form.fecha')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
      <label class="form-label">Evidencia URL</label>
      <input type="url" class="form-control" wire:model.defer="form.evidencia_url" placeholder="https://..." />
      @error('form.evidencia_url')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
      <label class="form-label">Descripción</label>
      <textarea class="form-control" rows="2" wire:model.defer="form.descripcion"></textarea>
      @error('form.descripcion')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 d-flex justify-content-end">
      <button class="btn btn-primary" type="button" wire:click.prevent="agregar" wire:loading.attr="disabled" wire:target="agregar">
        <span wire:loading.remove wire:target="agregar">Agregar resultado</span>
        <span wire:loading wire:target="agregar">Guardando...</span>
      </button>
    </div>
  </div>

  <hr/>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>Título</th><th>Tipo</th><th>Fecha</th><th>Evidencia</th><th class="text-center">Acciones</th></tr></thead>
      <tbody>
        @forelse($resultados as $r)
          <tr>
            <td>{{ $r->titulo }}</td>
            <td>{{ $r->tipo }}</td>
            <td>{{ optional($r->fecha)->format('d/m/Y') ?? '—' }}</td>
            <td>
              @if($r->evidencia_url)
                <a href="{{ $r->evidencia_url }}" target="_blank">Ver</a>
              @else
                —
              @endif
            </td>
            <td class="text-center">
              <button class="btn btn-sm btn-outline-danger" wire:click="quitar({{ $r->id }})"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">Sin resultados registrados</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


