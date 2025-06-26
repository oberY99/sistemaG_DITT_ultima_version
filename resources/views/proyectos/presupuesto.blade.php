@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="card-title">Presupuesto del Proyecto: {{ $proyecto->titulo }}</h4>
                            <p class="card-subtitle mb-0">Monto asignado al proyecto.</p>
                        </div>
                        <a href="{{ route('proyectos.listado') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>

                    <div class="text-center mt-4">
                        <h1 class="display-4">S/ {{ number_format($proyecto->presupuesto, 2) }}</h1>
                        <p class="text-muted">Presupuesto Total</p>
                    </div>

                    <div class="mt-5">
                        <h5>Detalles Adicionales</h5>
                        <p>Actualmente, solo se muestra el monto total del presupuesto. La sección de "Recursos" puede ser desarrollada en el futuro para incluir un desglose detallado de cómo se asigna este presupuesto (ej. equipamiento, personal, materiales, etc.).</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
