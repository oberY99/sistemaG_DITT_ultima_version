<div>
  <div class="subnav-sticky mb-3">
    <ul class="nav nav-pills gap-2">
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='general' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('general')">General</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='integrantes' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('integrantes')">Integrantes</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='resultados' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('resultados')">Resultados</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='documentos' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('documentos')">Documentos</button></li>
    </ul>
  </div>

  @if($tab==='general')
    <div class="card"><div class="card-body">
      <h6 class="mb-3">Datos generales</h6>
      <div class="row g-3">
        <div class="col-md-6"><strong>Nombre:</strong> {{ $semillero->nombre }}</div>
        <div class="col-md-6"><strong>Código:</strong> {{ $semillero->codigo }}</div>
        <div class="col-12"><strong>Descripción:</strong> {{ $semillero->descripcion }}</div>
        <div class="col-md-4"><strong>Fecha de creación:</strong> {{ optional($semillero->fecha_creacion)->format('d/m/Y') }}</div>
        <div class="col-md-4"><strong>Estado:</strong> {{ $semillero->estado ?? ($semillero->activo ? 'Activo' : 'Inactivo') }}</div>
        <div class="col-md-4"><strong>Líder:</strong> {{ $semillero->coordinador?->nombres ?? '—' }}</div>
      </div>
    </div></div>
  @elseif($tab==='integrantes')
    <div class="card"><div class="card-body">@livewire('semillero-integrantes', ['semilleroId' => $semillero->id_semillero])</div></div>
  @elseif($tab==='resultados')
    <div class="card"><div class="card-body">@livewire('semillero-resultados', ['semilleroId' => $semillero->id_semillero])</div></div>
  @elseif($tab==='documentos')
    <div class="card"><div class="card-body">@livewire('semillero-documentos', ['semilleroId' => $semillero->id_semillero])</div></div>
  @endif
</div>


