@extends('layouts.app')

@section('title', 'Nueva Transferencia Tecnológica')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('transferencia.tecnologica.index') }}">Transferencia Tecnológica</a>
                    </li>
                    <li class="breadcrumb-item active">Nueva Transferencia</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus text-primary"></i>
                Nueva Transferencia Tecnológica
            </h1>
        </div>
        <div>
            <a href="{{ route('transferencia.tecnologica.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Listado
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulario -->
    <form action="{{ route('transferencia.tecnologica.store') }}" method="POST">
        @csrf
        
        @include('transferencia.tecnologica._form')

        <div class="text-right mb-4">
            <a href="{{ route('transferencia.tecnologica.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary" data-confirm="¿Registrar nueva transferencia tecnológica?">Crear Transferencia</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
    // --- Data from Server ---
    const modalidadesPorTipo = @json($modalidadesPorTipo ?? []);
    const oldTipo = '{{ old('id_tipo_transferencia') }}';
    const oldModalidad = '{{ old('modalidad') }}';
    const oldInvestigador = '{{ old('id_investigador_principal') }}';

    // --- Elementos del DOM ---
    const tipoTransferenciaSelect = document.getElementById('id_tipo_transferencia');
    const modalidadSelect = document.getElementById('modalidad');
        const proyectoSelect = document.getElementById('id_proyecto');
    const investigadorSelect = document.getElementById('id_investigador_principal');
    const propiedadIntelectualSelect = document.getElementById('propiedad_intelectual');
    const campoSolicitudPi = document.getElementById('campo_solicitud_pi');
    const solicitudPiSelect = document.getElementById('id_solicitud_pi');
    const infoSolicitudPi = document.getElementById('info_solicitud_pi');
    const fechaSolicitudPiInfo = document.getElementById('fecha_solicitud_pi_info');
    
    // --- Lógica para Modalidades dinámicas ---
    function actualizarModalidades() {
        const tipoId = tipoTransferenciaSelect.value;
        const modalidades = modalidadesPorTipo[tipoId] || [];
        
        modalidadSelect.innerHTML = '<option value="">Seleccione una modalidad</option>';
        
        modalidades.forEach(modalidad => {
            const option = document.createElement('option');
            option.value = modalidad;
            option.textContent = modalidad;
            if (modalidad === oldModalidad && tipoId === oldTipo) {
                option.selected = true;
            }
            modalidadSelect.appendChild(option);
        });
    }

    // --- Lógica para Investigadores y detalles por Proyecto ---
        function fetchProjectDetails(proyectoId) {
            if (!proyectoId) {
            investigadorSelect.innerHTML = '<option value="">Seleccione un proyecto primero</option>';
                return;
            }
        fetch(`/api/proyecto-transferencia/${proyectoId}`)
            .then(response => response.json())
                .then(data => {
                if (data.success && data.proyecto) {
                    const proyecto = data.proyecto;
                    // Autocompletar campos de Detalles de la Tecnología
                    if(document.getElementById('problema_soluciona')) document.getElementById('problema_soluciona').value = proyecto.problema_soluciona || '';
                    if(document.getElementById('descripcion_tecnologia')) document.getElementById('descripcion_tecnologia').value = proyecto.descripcion_tecnologia || '';
                    if(document.getElementById('antecedentes')) document.getElementById('antecedentes').value = proyecto.antecedentes || '';
                    if(document.getElementById('nivel_trl')) document.getElementById('nivel_trl').value = proyecto.nivel_trl || '';

                    // Cargar investigadores
                    investigadorSelect.innerHTML = '<option value="">Seleccione un miembro innovador</option>';
                    if (proyecto.investigadores && proyecto.investigadores.length > 0) {
                        proyecto.investigadores.forEach(investigador => {
                            const option = document.createElement('option');
                            option.value = investigador.id_persona;
                            option.textContent = investigador.nombre_completo;
                            if (investigador.id_persona == oldInvestigador) {
                                option.selected = true;
                            }
                            investigadorSelect.appendChild(option);
                        });
                    }
                } else {
                    investigadorSelect.innerHTML = '<option value="" disabled>No se encontraron miembros innovadores</option>';
                }
            });
    }

    // --- Lógica para visibilidad de Propiedad Intelectual ---
    function toggleSolicitudPiVisibility() {
        // ID 1 = 'Sin Protección'. Si no es 1, se muestra la sección.
        if (propiedadIntelectualSelect.value && propiedadIntelectualSelect.value != '1') {
            campoSolicitudPi.style.display = 'block';
        } else {
            campoSolicitudPi.style.display = 'none';
            if (solicitudPiSelect) solicitudPiSelect.value = '';
            if (infoSolicitudPi) infoSolicitudPi.style.display = 'none';
        }
    }

    // --- Lógica para detalles de Solicitud PI ---
    function fetchSolicitudPiDetails(solicitudId) {
        if (!solicitudId) {
            infoSolicitudPi.style.display = 'none';
            return;
        }
        fetch(`/api/solicitud-pi/${solicitudId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    fechaSolicitudPiInfo.textContent = new Date(data.solicitud.fecha_solicitud).toLocaleDateString('es-ES', { timeZone: 'UTC' });
                    infoSolicitudPi.style.display = 'block';
                } else {
                    infoSolicitudPi.style.display = 'none';
                }
            });
    }

    // --- Event Listeners y Cargas Iniciales ---
    tipoTransferenciaSelect.addEventListener('change', actualizarModalidades);
    proyectoSelect.addEventListener('change', function() { fetchProjectDetails(this.value); });
    propiedadIntelectualSelect.addEventListener('change', toggleSolicitudPiVisibility);
    solicitudPiSelect.addEventListener('change', function() { fetchSolicitudPiDetails(this.value); });
    
    // Cargas iniciales
    actualizarModalidades();
    toggleSolicitudPiVisibility();
    if (proyectoSelect.value) { fetchProjectDetails(proyectoSelect.value); }
    if (solicitudPiSelect.value) { fetchSolicitudPiDetails(solicitudPiSelect.value); }
    });
</script>
@endpush
