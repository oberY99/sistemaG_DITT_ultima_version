@extends('layouts.app')

@section('title', 'Gestionar Semillero')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0"><i class="bi bi-diagram-3"></i> Gestionar Semillero</h1>
    <a href="{{ route('proyectos.semilleros') }}" class="btn btn-outline-secondary">Volver al listado</a>
  </div>

  @livewire('semillero-manager', ['id' => $id])
@endsection


