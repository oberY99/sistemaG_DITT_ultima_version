@extends('layouts.app')

@section('title', 'Cursos y Actividades - Actividades')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0"><i class="bi bi-easel2"></i> Actividades formativas</h1>
  <a href="{{ route('proyectos.cursos') }}" class="btn btn-outline-primary">Ver cursos</a>
  </div>
@livewire('actividades-listado')
@endsection
