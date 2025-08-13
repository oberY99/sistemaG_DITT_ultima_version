@extends('layouts.app')

@section('title', 'Gestión de Tareas POI')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0"><i class="bi bi-card-checklist"></i> Gestión de Tareas POI</h1>
  </div>

  @livewire('poi.tareas-manager')
</div>
@endsection

