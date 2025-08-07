@extends('layouts.app')

@section('title', 'Gestión de Tareas POI')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tasks text-primary"></i>
            Gestión de Tareas POI
        </h1>
        <a href="{{ route('poi.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Nueva Tarea
        </a>
    </div>

    {{-- Aquí va el componente Livewire --}}
    @livewire('poi.tareas-manager')
</div>
@endsection

