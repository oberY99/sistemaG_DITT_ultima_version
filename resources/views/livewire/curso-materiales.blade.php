<div>
  <div class="row g-3 align-items-end">
    <div class="col-md-4">
      <label class="form-label">Nombre</label>
      <input type="text" class="form-control" wire:model.defer="nombre" />
    </div>
    <div class="col-md-3">
      <label class="form-label">Tipo</label>
      <select class="form-select" wire:model.defer="tipo">
        <option value="material">Material</option>
        <option value="syllabus">Syllabus</option>
        <option value="otro">Otro</option>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Archivo</label>
      <input type="file" class="form-control" wire:model="archivo" />
      <div wire:loading wire:target="archivo" class="small text-muted">Subiendo…</div>
    </div>
    <div class="col-md-2">
      <label class="form-label">Visible a inscritos</label>
      <div class="form-check form-switch mt-2">
        <input class="form-check-input" type="checkbox" role="switch" wire:model.defer="visible">
      </div>
    </div>
    <div class="col-12 d-flex justify-content-end">
      <button class="btn btn-primary" wire:click="subir">Subir</button>
    </div>
  </div>

  <hr/>

  <div class="table-responsive" >
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Tipo</th>
          <th>Visible</th>
          <th>Enlace</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($curso->documentos as $d)
          <tr wire:key="{{ $d->id_curso_documento }}">
            <td>{{ $d->nombre }}</td>
            <td>{{ $d->tipo }}</td>
            <td>
              <span class="badge {{ $d->visible_a_inscritos ? 'bg-success' : 'bg-secondary' }}">{{ $d->visible_a_inscritos ? 'Sí' : 'No' }}</span>
            </td>
            <td>
              <a href="#" class="js-view-pdf" data-pdf-url="{{ route('cursos.materiales.documento.view', [$curso->id_curso, $d->id_curso_documento]) }}" title="Ver PDF">Ver</a>
            </td>
            <td class="text-center">
              @can('manage', $curso)
                <button class="btn btn-sm btn-outline-danger" wire:click="eliminar({{ $d->id_curso_documento }})"><i class="bi bi-trash"></i></button>
              @endcan
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">Sin documentos</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


