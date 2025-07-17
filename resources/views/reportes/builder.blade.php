@extends('layouts.app')

@section('title', 'Constructor de Reportes')

@section('content')
<div class="container-fluid">

    {{-- Encabezado de la página --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Constructor de Reportes Personalizados</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <p class="text-muted">Seleccione un módulo y los campos que desea incluir para generar un reporte a su medida. Podrá aplicar filtros y exportar los resultados.</p>
            
            {{-- El componente Livewire manejará toda la lógica interactiva --}}
            @livewire('reporte-builder')
        </div>
    </div>

</div>
@endsection
