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
                        <a href="{{ route('transferencia-tecnologica.index') }}">Transferencia Tecnológica</a>
                    </li>
                    <li class="breadcrumb-item active">Editar Transferencia</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit text-primary"></i>
                Editar Transferencia Tecnológica
            </h1>
        </div>
        <a href="{{ route('transferencia-tecnologica.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Formulario -->
    <form action="{{ route('transferencia-tecnologica.update', $transferencia->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información de la Transferencia</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Título -->
                    <div class="col-md-12 mb-3">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                               id="titulo" name="titulo" value="{{ old('titulo', $transferencia->titulo) }}" required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Resumen -->
                    <div class="col-md-12 mb-3">
                        <label for="resumen" class="form-label">Resumen <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('resumen') is-invalid @enderror" 
                                  id="resumen" name="resumen" rows="4" required>{{ old('resumen', $transferencia->resumen) }}</textarea>
                        @error('resumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tipo de Transferencia -->
                    <div class="col-md-6 mb-3">
                        <label for="id_tipo_transferencia" class="form-label">Tipo de Transferencia <span class="text-danger">*</span></label>
                        <select class="form-control @error('id_tipo_transferencia') is-invalid @enderror" 
                                id="id_tipo_transferencia" name="id_tipo_transferencia" required>
                            <option value="">Seleccione un tipo</option>
                            @foreach($tiposTransferencia as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('id_tipo_transferencia', $transferencia->id_tipo_transferencia) == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tipo_transferencia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Sector de Aplicación -->
                    <div class="col-md-6 mb-3">
                        <label for="id_sector_aplicacion" class="form-label">Sector de Aplicación <span class="text-danger">*</span></label>
                        <select class="form-control @error('id_sector_aplicacion') is-invalid @enderror" 
                                id="id_sector_aplicacion" name="id_sector_aplicacion" required>
                            <option value="">Seleccione un sector</option>
                            @foreach($sectoresAplicacion as $sector)
                                <option value="{{ $sector->id }}" {{ old('id_sector_aplicacion', $transferencia->id_sector_aplicacion) == $sector->id ? 'selected' : '' }}>
                                    {{ $sector->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_sector_aplicacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Investigador Principal -->
                    <div class="col-md-6 mb-3">
                        <label for="id_investigador_principal" class="form-label">Investigador Principal <span class="text-danger">*</span></label>
                        <select class="form-control @error('id_investigador_principal') is-invalid @enderror" 
                                id="id_investigador_principal" name="id_investigador_principal" required>
                            <option value="">Seleccione un investigador</option>
                            @foreach($investigadores as $investigador)
                                <option value="{{ $investigador->id }}" {{ old('id_investigador_principal', $transferencia->id_investigador_principal) == $investigador->id ? 'selected' : '' }}>
                                    {{ $investigador->nombres }} {{ $investigador->apellidos }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_investigador_principal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Proyecto Relacionado -->
                    <div class="col-md-6 mb-3">
                        <label for="id_proyecto" class="form-label">Proyecto Relacionado (Opcional)</label>
                        <select class="form-control @error('id_proyecto') is-invalid @enderror" 
                                id="id_proyecto" name="id_proyecto">
                            <option value="">Seleccione un proyecto</option>
                            @foreach($proyectos as $proyecto)
                                <option value="{{ $proyecto->id }}" {{ old('id_proyecto', $transferencia->id_proyecto) == $proyecto->id ? 'selected' : '' }}>
                                    {{ $proyecto->titulo }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_proyecto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('transferencia-tecnologica.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar Transferencia
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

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
                        <a href="{{ route('transferencia.tecnologica.show', $transferencia->id_transferencia) }}">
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
            <a href="{{ route('transferencia.tecnologica.show', $transferencia->id_transferencia) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <!-- Información del registro -->
    <div class="alert alert-info mb-4">
        <div class="row">
            <div class="col-md-6">
                <strong>Código:</strong> {{ $transferencia->codigo_transferencia }}<br>
                <strong>Creado:</strong> {{ $transferencia->created_at->format('d/m/Y H:i') }}
            </div>
            <div class="col-md-6">
                <strong>Estado:</strong> 
                <span class="badge badge-{{ $transferencia->estado_color }}">
                    {{ $transferencia->estado_display }}
                </span><br>
                <strong>Última actualización:</strong> {{ $transferencia->updated_at->format('d/m/Y H:i') }}
            </div>
        </div>
    </div>

    <!-- Formulario -->
    <form action="{{ route('transferencia.tecnologica.update', $transferencia->id_transferencia) }}" method="POST" id="formTransferencia">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Información Principal -->
            <div class="col-lg-8">
                <!-- Información Básica -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Información Básica</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                                       id="titulo" name="titulo" value="{{ old('titulo', $transferencia->titulo) }}" 
                                       required maxlength="500">
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo_transferencia" class="form-label">Tipo de Transferencia <span class="text-danger">*</span></label>
                                <select class="form-control @error('tipo_transferencia') is-invalid @enderror" 
                                        id="tipo_transferencia" name="tipo_transferencia" required>
                                    <option value="">Seleccione un tipo</option>
                                    <optgroup label="Comerciales">
                                        <option value="comercial_licencia" {{ old('tipo_transferencia', $transferencia->tipo_transferencia) == 'comercial_licencia' ? 'selected' : '' }}>
                                            Licencia
                                        </option>
                                        <option value="comercial_consultoria" {{ old('tipo_transferencia', $transferencia->tipo_transferencia) == 'comercial_consultoria' ? 'selected' : '' }}>
                                            Consultoría
                                        </option>
                                        <option value="comercial_asesoria" {{ old('tipo_transferencia', $transferencia->tipo_transferencia) == 'comercial_asesoria' ? 'selected' : '' }}>
                                            Asesoría
                                        </option>
                                    </optgroup>
                                    <optgroup label="No Comerciales">
                                        <option value="no_comercial_colaboracion" {{ old('tipo_transferencia', $transferencia->tipo_transferencia) == 'no_comercial_colaboracion' ? 'selected' : '' }}>
                                            Colaboración
                                        </option>
                                        <option value="no_comercial_capacitacion" {{ old('tipo_transferencia', $transferencia->tipo_transferencia) == 'no_comercial_capacitacion' ? 'selected' : '' }}>
                                            Capacitación
                                        </option>
                                        <option value="no_comercial_publicacion" {{ old('tipo_transferencia', $transferencia->tipo_transferencia) == 'no_comercial_publicacion' ? 'selected' : '' }}>
                                            Publicación
                                        </option>
                                    </optgroup>
                                    <optgroup label="Empresas de Base Tecnológica">
                                        <option value="empresa_spin_off" {{ old('tipo_transferencia', $transferencia->tipo_transferencia) == 'empresa_spin_off' ? 'selected' : '' }}>
                                            Spin-off
                                        </option>
                                        <option value="empresa_startup" {{ old('tipo_transferencia', $transferencia->tipo_transferencia) == 'empresa_startup' ? 'selected' : '' }}>
                                            Startup
                                        </option>
                                    </optgroup>
                                </select>
                                @error('tipo_transferencia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="nivel_trl" class="form-label">Nivel TRL</label>
                                <select class="form-control @error('nivel_trl') is-invalid @enderror" 
                                        id="nivel_trl" name="nivel_trl">
                                    <option value="">Seleccione un nivel</option>
                                    @foreach($nivelesTrl as $nivel)
                                        <option value="{{ $nivel->nivel }}" {{ old('nivel_trl', $transferencia->nivel_trl) == $nivel->nivel ? 'selected' : '' }}>
                                            TRL {{ $nivel->nivel }} - {{ $nivel->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('nivel_trl')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="4" required>{{ old('descripcion', $transferencia->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="resumen_ejecutivo" class="form-label">Resumen Ejecutivo</label>
                            <textarea class="form-control @error('resumen_ejecutivo') is-invalid @enderror" 
                                      id="resumen_ejecutivo" name="resumen_ejecutivo" rows="3">{{ old('resumen_ejecutivo', $transferencia->resumen_ejecutivo) }}</textarea>
                            @error('resumen_ejecutivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Información Técnica -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Información Técnica</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="ventajas_competitivas" class="form-label">Ventajas Competitivas</label>
                            <textarea class="form-control @error('ventajas_competitivas') is-invalid @enderror" 
                                      id="ventajas_competitivas" name="ventajas_competitivas" rows="3">{{ old('ventajas_competitivas', $transferencia->ventajas_competitivas) }}</textarea>
                            @error('ventajas_competitivas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="mercado_objetivo" class="form-label">Mercado Objetivo</label>
                            <textarea class="form-control @error('mercado_objetivo') is-invalid @enderror" 
                                      id="mercado_objetivo" name="mercado_objetivo" rows="3">{{ old('mercado_objetivo', $transferencia->mercado_objetivo) }}</textarea>
                            @error('mercado_objetivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="areas_conocimiento" class="form-label">Áreas de Conocimiento</label>
                                <input type="text" class="form-control @error('areas_conocimiento') is-invalid @enderror" 
                                       id="areas_conocimiento_input" placeholder="Ingrese áreas separadas por comas">
                                <input type="hidden" name="areas_conocimiento" id="areas_conocimiento" 
                                       value="{{ old('areas_conocimiento', $transferencia->areas_conocimiento) }}">
                                <div id="areas_tags" class="mt-2"></div>
                                @error('areas_conocimiento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="sectores_aplicacion" class="form-label">Sectores de Aplicación</label>
                                <input type="text" class="form-control @error('sectores_aplicacion') is-invalid @enderror" 
                                       id="sectores_aplicacion_input" placeholder="Ingrese sectores separados por comas">
                                <input type="hidden" name="sectores_aplicacion" id="sectores_aplicacion"
                                       value="{{ old('sectores_aplicacion', $transferencia->sectores_aplicacion) }}">
                                <div id="sectores_tags" class="mt-2"></div>
                                @error('sectores_aplicacion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información Económica -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Información Económica</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="valor_estimado" class="form-label">Valor Estimado</label>
                                <div class="input-group">
                                    <select class="form-control" name="moneda" style="max-width: 80px;">
                                        <option value="PEN" {{ old('moneda', $transferencia->moneda) == 'PEN' ? 'selected' : '' }}>PEN</option>
                                        <option value="USD" {{ old('moneda', $transferencia->moneda) == 'USD' ? 'selected' : '' }}>USD</option>
                                        <option value="EUR" {{ old('moneda', $transferencia->moneda) == 'EUR' ? 'selected' : '' }}>EUR</option>
                                    </select>
                                    <input type="number" class="form-control @error('valor_estimado') is-invalid @enderror" 
                                           id="valor_estimado" name="valor_estimado" 
                                           value="{{ old('valor_estimado', $transferencia->valor_estimado) }}" 
                                           step="0.01" min="0">
                                </div>
                                @error('valor_estimado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información Lateral -->
            <div class="col-lg-4">
                <!-- Estado y Control -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Estado y Control</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                            <select class="form-control @error('estado') is-invalid @enderror" 
                                    id="estado" name="estado" required>
                                <option value="borrador" {{ old('estado', $transferencia->estado) == 'borrador' ? 'selected' : '' }}>Borrador</option>
                                <option value="revision" {{ old('estado', $transferencia->estado) == 'revision' ? 'selected' : '' }}>En Revisión</option>
                                <option value="aprobado" {{ old('estado', $transferencia->estado) == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                                <option value="activo" {{ old('estado', $transferencia->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="finalizado" {{ old('estado', $transferencia->estado) == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                <option value="cancelado" {{ old('estado', $transferencia->estado) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Asignaciones -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Asignaciones</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="id_investigador_principal" class="form-label">Investigador Principal <span class="text-danger">*</span></label>
                            <select class="form-control @error('id_investigador_principal') is-invalid @enderror" 
                                    id="id_investigador_principal" name="id_investigador_principal" required>
                                <option value="">Seleccione un investigador</option>
                                @foreach($investigadores as $investigador)
                                    <option value="{{ $investigador->id_persona }}" 
                                            {{ old('id_investigador_principal', $transferencia->id_investigador_principal) == $investigador->id_persona ? 'selected' : '' }}>
                                        {{ $investigador->nombres }} {{ $investigador->apellidos }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_investigador_principal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="id_escuela" class="form-label">Escuela</label>
                            <select class="form-control @error('id_escuela') is-invalid @enderror" 
                                    id="id_escuela" name="id_escuela">
                                <option value="">Seleccione una escuela</option>
                                @foreach($escuelas as $escuela)
                                    <option value="{{ $escuela->id_escuela }}" 
                                            {{ old('id_escuela', $transferencia->id_escuela) == $escuela->id_escuela ? 'selected' : '' }}>
                                        {{ $escuela->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_escuela')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="id_proyecto" class="form-label">Proyecto Relacionado</label>
                            <select class="form-control @error('id_proyecto') is-invalid @enderror" 
                                    id="id_proyecto" name="id_proyecto">
                                <option value="">Seleccione un proyecto</option>
                                @foreach($proyectos as $proyecto)
                                    <option value="{{ $proyecto->id_proyecto }}" 
                                            {{ old('id_proyecto', $transferencia->id_proyecto) == $proyecto->id_proyecto ? 'selected' : '' }}>
                                        {{ $proyecto->titulo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_proyecto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Aspectos Legales -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Aspectos Legales</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="requiere_confidencialidad" 
                                   name="requiere_confidencialidad" value="1" 
                                   {{ old('requiere_confidencialidad', $transferencia->requiere_confidencialidad) ? 'checked' : '' }}>
                            <label class="form-check-label" for="requiere_confidencialidad">
                                Requiere Confidencialidad
                            </label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="conflicto_interes_declarado" 
                                   name="conflicto_interes_declarado" value="1" 
                                   {{ old('conflicto_interes_declarado', $transferencia->conflicto_interes_declarado) ? 'checked' : '' }}>
                            <label class="form-check-label" for="conflicto_interes_declarado">
                                Conflicto de Interés Declarado
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="card shadow">
                    <div class="card-body">
                        <button type="submit" class="btn btn-warning btn-block">
                            <i class="fas fa-save"></i> Actualizar Transferencia
                        </button>
                        <a href="{{ route('transferencia.tecnologica.show', $transferencia->id_transferencia) }}" 
                           class="btn btn-secondary btn-block mt-2">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejo de tags para áreas de conocimiento
    setupTagInput('areas_conocimiento_input', 'areas_conocimiento', 'areas_tags');
    
    // Manejo de tags para sectores de aplicación
    setupTagInput('sectores_aplicacion_input', 'sectores_aplicacion', 'sectores_tags');
    
    // Cargar tags existentes
    loadExistingTags();
});

function setupTagInput(inputId, hiddenId, tagsContainerId) {
    const input = document.getElementById(inputId);
    const hidden = document.getElementById(hiddenId);
    const container = document.getElementById(tagsContainerId);
    let tags = [];

    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            addTag(this.value.trim());
            this.value = '';
        }
    });

    input.addEventListener('blur', function() {
        if (this.value.trim()) {
            addTag(this.value.trim());
            this.value = '';
        }
    });

    function addTag(value) {
        if (value && !tags.includes(value)) {
            tags.push(value);
            updateTags();
            updateHidden();
        }
    }

    function removeTag(index) {
        tags.splice(index, 1);
        updateTags();
        updateHidden();
    }

    function updateTags() {
        container.innerHTML = '';
        tags.forEach((tag, index) => {
            const span = document.createElement('span');
            span.className = 'badge badge-primary mr-1 mb-1';
            span.innerHTML = `${tag} <button type="button" class="btn btn-sm p-0 ml-1" onclick="removeTag${hiddenId}(${index})" style="color: white; border: none; background: none;">×</button>`;
            container.appendChild(span);
        });
    }

    function updateHidden() {
        hidden.value = JSON.stringify(tags);
    }

    function loadTags(existingTags) {
        if (existingTags) {
            try {
                tags = typeof existingTags === 'string' ? JSON.parse(existingTags) : existingTags;
                updateTags();
            } catch (e) {
                console.error('Error parsing existing tags:', e);
            }
        }
    }

    // Hacer las funciones globales para este input específico
    window[`removeTag${hiddenId}`] = removeTag;
    window[`loadTags${hiddenId}`] = loadTags;
}

function loadExistingTags() {
    // Cargar áreas de conocimiento existentes
    const areasValue = document.getElementById('areas_conocimiento').value;
    if (areasValue && window.loadTagsareas_conocimiento) {
        window.loadTagsareas_conocimiento(areasValue);
    }
    
    // Cargar sectores de aplicación existentes
    const sectoresValue = document.getElementById('sectores_aplicacion').value;
    if (sectoresValue && window.loadTagssectores_aplicacion) {
        window.loadTagssectores_aplicacion(sectoresValue);
    }
}
</script>
@endpush
@endsection
