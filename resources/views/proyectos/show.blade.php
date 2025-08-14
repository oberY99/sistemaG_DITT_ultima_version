@extends('layouts.app')

@section('title', 'Detalle del Proyecto')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0"><i class="bi bi-diagram-3"></i> Gestionar Proyecto</h1>
        <a href="{{ route('proyectos.listado') }}" class="btn btn-outline-secondary">Volver al listado</a>
    </div>

    @livewire('proyecto-manager', ['proyectoId' => $proyecto->id_proyecto])
</div>
@endsection


