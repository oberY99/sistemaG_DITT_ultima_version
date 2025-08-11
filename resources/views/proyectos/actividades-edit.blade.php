@extends('layouts.app')

@section('title','Editar Actividad')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0"><i class="bi bi-easel2"></i> Editar Actividad</h1>
    <a href="{{ route('proyectos.actividades') }}" class="btn btn-outline-secondary">Volver</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      @livewire('actividades-listado', ['startInForm' => true, 'onlyForm' => true, 'editingId' => $id])
    </div>
  </div>
@endsection


