<div>
  <div class="subnav-sticky mb-3">
    <ul class="nav nav-pills gap-2">
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='general' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('general')">General</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='docentes' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('docentes')">Docentes</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='cronograma' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('cronograma')">Cronograma</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='inscritos' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('inscritos')">Inscritos</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='asistencia' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('asistencia')">Asistencia</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='materiales' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('materiales')">Materiales</button></li>
    </ul>
  </div>

  @if($tab==='general')
    <div class="card"><div class="card-body">
      <h6 class="mb-3">Datos generales</h6>
      <div class="row g-3">
        <div class="col-md-6"><strong>Nombre:</strong> {{ $curso->nombre }}</div>
        <div class="col-md-6"><strong>Código:</strong> {{ $curso->codigo }}</div>
        <div class="col-md-12"><strong>Descripción:</strong> {{ $curso->descripcion }}</div>
        <div class="col-md-3"><strong>Modalidad:</strong> {{ $curso->modalidad }}</div>
        <div class="col-md-3"><strong>Periodo:</strong> {{ optional($curso->fecha_inicio)->format('d/m/Y') }} - {{ optional($curso->fecha_fin)->format('d/m/Y') }}</div>
        <!-- <div class="col-md-3"><strong>Lugar:</strong> {{ $curso->lugar }}</div> -->
        <!-- <div class="col-md-3"><strong>Enlace virtual:</strong> {{ $curso->enlace_virtual }}</div> -->
      </div>
    </div></div>
  @elseif($tab==='docentes')
    <div class="card"><div class="card-body">@livewire('curso-docentes', ['cursoId' => $curso->id_curso])</div></div>
  @elseif($tab==='cronograma')
    <div class="card"><div class="card-body">@livewire('curso-cronograma', ['cursoId' => $curso->id_curso])</div></div>
  @elseif($tab==='inscritos')
    <div class="card"><div class="card-body">@livewire('curso-inscritos', ['cursoId' => $curso->id_curso])</div></div>
  @elseif($tab==='asistencia')
    <div class="card"><div class="card-body">@livewire('curso-asistencia', ['cursoId' => $curso->id_curso])</div></div>
  @elseif($tab==='materiales')
    <div class="card"><div class="card-body">@livewire('curso-materiales', ['cursoId' => $curso->id_curso])</div></div>
  @endif
</div>


