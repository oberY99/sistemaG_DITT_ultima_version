@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestión de Eventos</h1>
    </div>

    <div class="row">
        <div class="col-12">
            <!-- Descripción del módulo -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sobre este módulo</h6>
                </div>
                <div class="card-body">
                    <p>El módulo de <strong>Gestión de Eventos</strong> permite administrar todas las actividades organizadas por la institución, como ferias, congresos, seminarios y otros eventos académicos o administrativos.</p>
                    <p>Desde aquí puedes:</p>
                    <ul>
                        <li>Crear y editar información básica de los eventos</li>
                        <li>Visualizar proyectos participantes en cada evento</li>
                        <li>Gestionar inscripciones de participantes</li>
                        <li>Monitorear el cupo y estado de los eventos</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Componente Livewire para gestión de eventos -->
    @livewire('eventos-listado')
</div>
@endsection

@push('scripts')
<!-- Script específico para eventos si se requiere -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicialización de componentes JS específicos para eventos
    });
</script>
@endpush
