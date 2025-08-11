@extends('layouts.app')

@section('title','Gestionar Actividad')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0"><i class="bi bi-easel2"></i> Gestionar Actividad</h1>
    <a href="{{ route('proyectos.actividades') }}" class="btn btn-outline-secondary">Volver al listado</a>
  </div>

  @livewire('actividad-manager', ['actividadId' => $id])
@endsection


