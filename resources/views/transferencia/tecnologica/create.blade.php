@extends('layouts.app')

@section('title', 'Nueva Transferencia Tecnológica')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
        </a>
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
    <form action="{{ route('transferencia-tecnologica.store') }}" method="POST">
        @csrf
        
        <!-- SECCIÓN 1: Información General -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">1. Información General</h6>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="titulo_tecnologia">Título de la Tecnología <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                </div>
                <div class="form-group">
                    <label for="resumen_tecnologia">Resumen de la Tecnología <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="resumen" name="resumen" rows="3" required>{{ old('resumen') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="problema_resuelve">Problema que Resuelve</label>
                    <textarea class="form-control" id="problema_soluciona" name="problema_soluciona" rows="3">{{ old('problema_soluciona') }}</textarea>
                </div>
            </div>
        </div>

        <!-- SECCIÓN 2: Detalles del Proyecto -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">2. Detalles del Proyecto</h6>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="solucion_propuesta">Solución Propuesta</label>
                    <textarea class="form-control" id="descripcion_tecnologia" name="descripcion_tecnologia" rows="3">{{ old('descripcion_tecnologia') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="metodologia">Metodología</label>
                    <textarea class="form-control" id="metodologia" name="metodologia" rows="3">{{ old('metodologia') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="resultados_esperados">Resultados Esperados</label>
                    <textarea class="form-control" id="resultados_esperados" name="resultados_esperados" rows="3">{{ old('resultados_esperados') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="impacto_esperado">Impacto Esperado</label>
                    <textarea class="form-control" id="impacto_esperado" name="impacto_esperado" rows="3">{{ old('impacto_esperado') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="palabras_clave">Palabras Clave (separadas por coma)</label>
                    <input type="text" class="form-control" id="palabras_clave" name="palabras_clave" value="{{ old('palabras_clave') }}">
                </div>
            </div>
        </div>

        <!-- SECCIÓN 3: Vinculación y Clasificación -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">3. Vinculación y Clasificación</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="id_proyecto">Proyecto Vinculado <span class="text-danger">*</span></label>
                        <select class="form-control" id="id_proyecto" name="id_proyecto" required>
                            <option value="">Seleccione un proyecto</option>
                            @foreach($proyectos as $proyecto)
                                <option value="{{ $proyecto->id_proyecto }}" {{ old('id_proyecto') == $proyecto->id_proyecto ? 'selected' : '' }}>
                                    {{ $proyecto->titulo }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="id_investigador_principal">Investigador Principal <span class="text-danger">*</span></label>
                        <select class="form-control" id="id_investigador_principal" name="id_investigador_principal" required>
                            <option value="">Seleccione un proyecto primero</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="tipo_transferencia">Tipo de Transferencia <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_tipo_transferencia" name="id_tipo_transferencia" required>
                            <option value="">Seleccione un tipo</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('id_tipo_transferencia') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="sector_aplicacion">Sector de Aplicación <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_sector_aplicacion" name="id_sector_aplicacion" required>
                            <option value="">Seleccione un sector</option>
                            @foreach($sectores as $sector)
                                <option value="{{ $sector->id }}" {{ old('id_sector_aplicacion') == $sector->id ? 'selected' : '' }}>{{ $sector->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECCIÓN 4: Madurez y Planificación -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">4. Madurez y Planificación</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="nivel_trl_inicial">Nivel TRL Inicial <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="nivel_trl_inicial" name="nivel_trl_inicial" value="{{ old('nivel_trl_inicial') }}" readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="presupuesto">Presupuesto (S/)</label>
                        <input type="number" step="0.01" class="form-control" id="presupuesto" name="presupuesto" value="{{ old('presupuesto') }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="fecha_inicio">Fecha de Inicio <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="fecha_solicitud" name="fecha_solicitud" value="{{ old('fecha_solicitud') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="fecha_finalizacion">Fecha de Finalización</label>
                        <input type="date" class="form-control" id="fecha_finalizacion" name="fecha_finalizacion" value="{{ old('fecha_finalizacion') }}" readonly>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECCIÓN 5: Clasificación y Estado -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">5. Clasificación y Estado</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="modalidad">Modalidad <span class="text-danger">*</span></label>
                        <select class="form-select" id="modalidad" name="modalidad" required>
                            <option value="">Seleccione una modalidad</option>
                            @foreach($modalidades as $modalidad)
                                <option value="{{ $modalidad }}" {{ old('modalidad') == $modalidad ? 'selected' : '' }}>{{ $modalidad }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="estado_actual">Estado Actual <span class="text-danger">*</span></label>
                        <select class="form-select" id="estado" name="estado" required>
                            <option value="">Seleccione un estado</option>
                            <option value="En Evaluación" {{ old('estado') == 'En Evaluación' ? 'selected' : '' }}>En Evaluación</option>
                            <option value="Aprobada" {{ old('estado') == 'Aprobada' ? 'selected' : '' }}>Aprobada</option>
                            <option value="Rechazada" {{ old('estado') == 'Rechazada' ? 'selected' : '' }}>Rechazada</option>
                            <option value="Finalizada" {{ old('estado') == 'Finalizada' ? 'selected' : '' }}>Finalizada</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="observaciones">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3">{{ old('observaciones') }}</textarea>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="hidden" name="activo" value="0">
                        <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" {{ old('activo', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activo">
                            Activo
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-right mb-4">
            <button type="submit" class="btn btn-primary">Crear Transferencia</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const proyectoSelect = document.getElementById('id_proyecto');
        const nivelTrlInput = document.getElementById('nivel_trl_inicial');
        const presupuestoInput = document.getElementById('presupuesto');
        const fechaInicioInput = document.getElementById('fecha_inicio');
        const fechaFinInput = document.getElementById('fecha_finalizacion');
        const investigadorSelect = document.getElementById('id_investigador_principal');
        const oldInvestigador = '{{ old('id_investigador_principal') }}';

        function fetchProjectDetails(proyectoId) {
            // Limpiar campos si no se selecciona ningún proyecto
            if (!proyectoId) {
                nivelTrlInput.value = '';
                presupuestoInput.value = '';
                fechaInicioInput.value = '';
                fechaFinInput.value = '';
                investigadorSelect.innerHTML = '<option value="">Seleccione un investigador</option>';
                return;
            }

            const apiUrl = `/api/proyecto-transferencia/${proyectoId}`;

            // Realizar la solicitud a la API
            fetch(apiUrl)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Error en la solicitud: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    const proyecto = data.proyecto;

                    if (!proyecto) {
                        alert('Error: La respuesta de la API no tiene el formato esperado.');
                        return;
                    }

                    // Rellenar campos con los datos del proyecto
                    document.getElementById('titulo').value = proyecto.titulo_tecnologia || '';
                    document.getElementById('nivel_trl_inicial').value = proyecto.nivel_trl_inicial || '';
                    document.getElementById('presupuesto').value = proyecto.presupuesto || '';
                    document.getElementById('fecha_solicitud').value = proyecto.fecha_inicio ? proyecto.fecha_inicio.split('T')[0] : '';
                    document.getElementById('fecha_finalizacion').value = proyecto.fecha_finalizacion ? proyecto.fecha_finalizacion.split('T')[0] : '';

                    // Rellenar el select de investigadores
                    investigadorSelect.innerHTML = '<option value="">Seleccione un investigador</option>';
                    if (proyecto.investigadores && proyecto.investigadores.length > 0) {
                        proyecto.investigadores.forEach(investigador => {
                            const option = document.createElement('option');
                            option.value = investigador.id;
                            option.textContent = investigador.nombre_completo;
                            investigadorSelect.appendChild(option);
                        });
                        if (oldInvestigador) {
                            investigadorSelect.value = oldInvestigador;
                        }
                    } else {
                        investigadorSelect.innerHTML = '<option value="" disabled>No hay investigadores asignados</option>';
                    }
                })
                .catch(error => {
                    console.error('Error al cargar datos del proyecto:', error);
                    alert('No se pudieron cargar los datos del proyecto.');
                });
        }

        // Evento para cuando el usuario cambia la selección
        proyectoSelect.addEventListener('change', function() {
            fetchProjectDetails(this.value);
        });

        // Cargar datos si ya hay un proyecto seleccionado al cargar la página
        if (proyectoSelect.value) {
            fetchProjectDetails(proyectoSelect.value);
        }
    });
</script>
@endpush
