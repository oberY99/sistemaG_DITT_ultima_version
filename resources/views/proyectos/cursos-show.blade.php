@extends('layouts.app')

@section('title','Gestionar Curso')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0"><i class="bi bi-mortarboard"></i> Gestionar Curso</h1>
    <a href="{{ route('proyectos.cursos') }}" class="btn btn-outline-secondary">Volver al listado</a>
  </div>

  @livewire('curso-manager', ['cursoId' => $id])
@endsection


