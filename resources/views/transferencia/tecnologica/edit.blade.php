@extends('layouts.app')

@section('title', 'Editar Transferencia Tecnológica')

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
                    <li class="breadcrumb-item">
                        <a href="{{ route('transferencia.tecnologica.show', ['transferencia' => $transferencia->id]) }}">
                            {{ Str::limit($transferencia->titulo, 30) }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Editar</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit text-warning"></i>
                Editar Transferencia Tecnológica
            </h1>
        </div>
        <div>
            <a href="{{ route('transferencia.tecnologica.show', ['transferencia' => $transferencia->id]) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <!-- Formulario -->
    <form action="{{ route('transferencia.tecnologica.update', ['transferencia' => $transferencia->id]) }}" method="POST" id="formTransferencia">
        @csrf
        @method('PUT')
        
        @include('transferencia.tecnologica._form')

            <div class="card-footer text-end">
            <a href="{{ route('transferencia.tecnologica.show', ['transferencia' => $transferencia->id]) }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary" data-confirm="¿Desea actualizar esta transferencia?">Actualizar Transferencia</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Data from Server ---
    const modalidadesPorTipo = @json($modalidadesPorTipo ?? []);
    const selectedInvestigadorId = '{{ old('id_investigador_principal', $transferencia->id_investigador_principal ?? '') }}';
    const selectedModalidad = '{{ old('modalidad', $transferencia->modalidad ?? '') }}';
    const selectedTipoId = '{{ old('id_tipo_transferencia', $transferencia->id_tipo_transferencia ?? '') }}';

    // --- Elementos del DOM ---
    const tipoTransferenciaSelect = document.getElementById('id_tipo_transferencia');
    const modalidadSelect = document.getElementById('modalidad');
    const proyectoSelect = document.getElementById('id_proyecto');
    const investigadorSelect = document.getElementById('id_investigador_principal');
    const propiedadIntelectualSelect = document.getElementById('propiedad_intelectual_id');
    const campoSolicitudPi = document.getElementById('campo_solicitud_pi');
    const solicitudPiSelect = document.getElementById('id_solicitud_pi');
    const infoSolicitudPi = document.getElementById('info_solicitud_pi');
    const fechaSolicitudPiInfo = document.getElementById('fecha_solicitud_pi_info');

    // --- Lógica de Funciones ---

    function actualizarModalidades(tipoId, modalidadPreseleccionada = null) {
        const modalidades = modalidadesPorTipo[tipoId] || [];
        
        modalidadSelect.innerHTML = '<option value="">Seleccione una modalidad</option>';
        
        modalidades.forEach(modalidad => {
            const option = document.createElement('option');
            option.value = modalidad;
            option.textContent = modalidad;
            if (modalidad === modalidadPreseleccionada) {
                option.selected = true;
            }
            modalidadSelect.appendChild(option);
        });
    }

    function fetchProjectDetails(proyectoId, investigadorPreseleccionadoId = null) {
        if (!proyectoId) {
            investigadorSelect.innerHTML = '<option value="">Seleccione un proyecto primero</option>';
            return;
        }

        fetch(`/api/proyecto-transferencia/${proyectoId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.proyecto) {
                    const proyecto = data.proyecto;
                    investigadorSelect.innerHTML = '<option value="">Seleccione un investigador</option>';
                    
                    if (proyecto.investigadores && proyecto.investigadores.length > 0) {
                        proyecto.investigadores.forEach(investigador => {
                            const option = document.createElement('option');
                            option.value = investigador.id_persona;
                            option.textContent = investigador.nombre_completo;
                            if (investigador.id_persona == investigadorPreseleccionadoId) {
                                option.selected = true;
                            }
                            investigadorSelect.appendChild(option);
                        });
                    }
                } else {
                    investigadorSelect.innerHTML = '<option value="" disabled>No se encontraron investigadores</option>';
                }
            });
    }

    function toggleSolicitudPiVisibility() {
        if (propiedadIntelectualSelect.value && propiedadIntelectualSelect.value != '1') {
            campoSolicitudPi.style.display = 'block';
        } else {
            campoSolicitudPi.style.display = 'none';
            if (solicitudPiSelect) solicitudPiSelect.value = '';
            if (infoSolicitudPi) infoSolicitudPi.style.display = 'none';
        }
    }

    function fetchSolicitudPiDetails(solicitudId) {
        if (!solicitudId) {
            if (infoSolicitudPi) infoSolicitudPi.style.display = 'none';
            return;
        }
        fetch(`/api/solicitud-pi/${solicitudId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    fechaSolicitudPiInfo.textContent = new Date(data.solicitud.fecha_solicitud).toLocaleDateString('es-ES', { timeZone: 'UTC' });
                    infoSolicitudPi.style.display = 'block';
                } else {
                    if (infoSolicitudPi) infoSolicitudPi.style.display = 'none';
                }
            });
    }

    // --- Inicialización del Formulario ---
    function initializeForm() {
        // Cargar modalidades con preselección
        if (selectedTipoId) {
            actualizarModalidades(selectedTipoId, selectedModalidad);
        }
        
        // Cargar investigadores con preselección
        if (proyectoSelect.value) {
            fetchProjectDetails(proyectoSelect.value, selectedInvestigadorId);
        }

        // Visibilidad de PI
        toggleSolicitudPiVisibility();
        
        // Detalles de solicitud PI
        if (solicitudPiSelect && solicitudPiSelect.value) {
            fetchSolicitudPiDetails(solicitudPiSelect.value);
        }
    }

    // --- Event Listeners ---
    tipoTransferenciaSelect.addEventListener('change', function() {
        // Al cambiar, solo pasamos el tipo, sin preselección
        actualizarModalidades(this.value);
    });
    
    proyectoSelect.addEventListener('change', function() { 
        // Al cambiar, solo pasamos el proyecto, sin preselección de investigador
        fetchProjectDetails(this.value); 
    });

    propiedadIntelectualSelect.addEventListener('change', toggleSolicitudPiVisibility);
    
    if(solicitudPiSelect) {
        solicitudPiSelect.addEventListener('change', function() { fetchSolicitudPiDetails(this.value); });
    }
    
    // Ejecutar la inicialización al cargar la página.
    initializeForm();
});
</script>
@endpush
