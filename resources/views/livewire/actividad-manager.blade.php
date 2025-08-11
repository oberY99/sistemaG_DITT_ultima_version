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
        <div class="col-md-6"><strong>Nombre:</strong> {{ $actividad->nombre }}</div>
        <div class="col-md-6"><strong>Código:</strong> {{ $actividad->codigo }}</div>
        <div class="col-md-12"><strong>Descripción:</strong> {{ $actividad->descripcion }}</div>
        <div class="col-md-3"><strong>Modalidad:</strong> {{ $actividad->modalidad }}</div>
        <div class="col-md-3"><strong>Fecha:</strong> {{ optional($actividad->fecha)->format('d/m/Y') }}</div>
      </div>
    </div></div>
  @elseif($tab==='docentes')
    <div class="card"><div class="card-body">@livewire('actividad-docentes', ['actividadId' => $actividad->id_actividad_formativa])</div></div>
  @elseif($tab==='cronograma')
    <div class="card"><div class="card-body">@livewire('actividad-cronograma', ['actividadId' => $actividad->id_actividad_formativa])</div></div>
  @elseif($tab==='inscritos')
    <div class="card"><div class="card-body">@livewire('actividad-inscritos', ['actividadId' => $actividad->id_actividad_formativa])</div></div>
  @elseif($tab==='asistencia')
    <div class="card"><div class="card-body">@livewire('actividad-asistencia', ['actividadId' => $actividad->id_actividad_formativa])</div></div>
  @elseif($tab==='materiales')
    <div class="card"><div class="card-body">@livewire('actividad-materiales', ['actividadId' => $actividad->id_actividad_formativa])</div></div>
  @endif
</div>


