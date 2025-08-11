@extends('layouts.app')

@section('title', 'Cursos y Actividades - Cursos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0"><i class="bi bi-mortarboard"></i> Cursos</h1>
  <a href="{{ route('proyectos.actividades') }}" class="btn btn-outline-primary">Ver actividades</a>
  </div>
@livewire('cursos-listado')
@endsection
