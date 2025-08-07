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
            <button type="submit" class="btn btn-primary">Actualizar Transferencia</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Data from Server ---
    const modalidadesPorTipo = @json($modalidadesPorTipo ?? []);
    const selectedTipo = '{{ old('id_tipo_transferencia', $transferencia->id_tipo_transferencia ?? '') }}';
    const selectedModalidad = '{{ old('modalidad', $transferencia->modalidad ?? '') }}';
    const selectedInvestigador = '{{ old('id_investigador_principal', $transferencia->id_investigador_principal ?? '') }}';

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
            if (modalidad === selectedModalidad) {
                option.selected = true;
            }
            modalidadSelect.appendChild(option);
        });
    }

    // --- Lógica para Investigadores por Proyecto ---
    function fetchProjectDetails(proyectoId, selectedInvestigadorId) {
        if (!proyectoId) {
            investigadorSelect.innerHTML = '<option value="">Seleccione un proyecto primero</option>';
            return;
        }
        fetch(`/api/proyecto-transferencia/${proyectoId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.proyecto) {
                    const proyecto = data.proyecto;
                    if(document.getElementById('nivel_trl')) document.getElementById('nivel_trl').value = proyecto.nivel_trl || 'N/A';

                    investigadorSelect.innerHTML = '<option value="">Seleccione un investigador</option>';
                    if (proyecto.investigadores && proyecto.investigadores.length > 0) {
                        proyecto.investigadores.forEach(investigador => {
                            const option = document.createElement('option');
                            option.value = investigador.id_persona;
                            option.textContent = investigador.nombre_completo;
                            if (investigador.id_persona == selectedInvestigadorId) {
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

    // --- Lógica para visibilidad de Propiedad Intelectual ---
    function toggleSolicitudPiVisibility() {
        if (propiedadIntelectualSelect.value !== 'Sin Protección') {
            campoSolicitudPi.style.display = 'block';
        } else {
            campoSolicif (solicitudPiSelect) solicitudPiSelect.value = '';
            if (infoSolicitudPi) infoSolicitudPi.style.display = 'none';
        }
    }

    // --- Lógica para detalles de Solicitud PI ---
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

    // --- Event Listeners y Cargas Iniciales ---
    tipoTransferenciaSelect.addEventListener('change', actualizarModalidades);
    proyectoSelect.addEventListener('change', function() { fetchProjectDetails(this.value, null); });
    propiedadIntelectualSelect.addEventListener('change', toggleSolicitudPiVisibility);
    solicitudPiSelect.addEventListener('change', function() { fetchSolicitudPiDetails(this.value); });
    
    // Cargas iniciales
    actualizarModalidades();
    toggleSolicitudPiVisibility();
    if (proyectoSelect.value) { fetchProjectDetails(proyectoSelect.value, selectedInvestigador); }
    if (solicitudPiSelect.value) { fetchSolicitudPiDetails(solicitudPiSelect.value); }
});
</script>
@endpush
