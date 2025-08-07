<!-- SECCIÓN 1: Información General -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">1. Información General de la Transferencia</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="titulo" class="form-label">Título de la Transferencia <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('titulo') is-invalid @enderror" id="titulo" name="titulo" value="{{ old('titulo', $transferencia->titulo ?? '') }}" required>
            </div>
            <div class="col-md-12 mb-3">
                <label for="resumen" class="form-label">Resumen de la Transferencia <span class="text-danger">*</span></label>
                <textarea class="form-control @error('resumen') is-invalid @enderror" id="resumen" name="resumen" rows="3" required>{{ old('resumen', $transferencia->resumen ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<!-- SECCIÓN 2: Vinculación y Clasificación -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">2. Vinculación y Clasificación</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="id_proyecto" class="form-label">Proyecto Vinculado (Opcional)</label>
                <select class="form-select @error('id_proyecto') is-invalid @enderror" id="id_proyecto" name="id_proyecto">
                    <option value="">Seleccione un proyecto</option>
                    @foreach($proyectos as $proyecto)
                        <option value="{{ $proyecto->id_proyecto }}" {{ (old('id_proyecto', $transferencia->id_proyecto ?? '') == $proyecto->id_proyecto) ? 'selected' : '' }}>
                            {{ $proyecto->titulo }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Al seleccionar un proyecto, sus datos (título, resumen, TRL) se usarán como plantilla.</small>
            </div>
            <div class="col-md-6 mb-3">
                <label for="id_investigador_principal" class="form-label">Investigador Principal <span class="text-danger">*</span></label>
                <select class="form-select @error('id_investigador_principal') is-invalid @enderror" id="id_investigador_principal" name="id_investigador_principal" required>
                    <option value="">Seleccione un proyecto primero</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="id_tipo_transferencia" class="form-label">Tipo de Transferencia <span class="text-danger">*</span></label>
                <select class="form-select @error('id_tipo_transferencia') is-invalid @enderror" id="id_tipo_transferencia" name="id_tipo_transferencia" required>
                    <option value="">Seleccione un tipo</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id }}" {{ (old('id_tipo_transferencia', $transferencia->id_tipo_transferencia ?? '') == $tipo->id) ? 'selected' : '' }}>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="modalidad" class="form-label">Modalidad <span class="text-danger">*</span></label>
                <select class="form-select @error('modalidad') is-invalid @enderror" id="modalidad" name="modalidad" required>
                    <option value="">Seleccione un tipo primero</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="id_sector_aplicacion" class="form-label">Sector de Aplicación <span class="text-danger">*</span></label>
                <select class="form-select @error('id_sector_aplicacion') is-invalid @enderror" id="id_sector_aplicacion" name="id_sector_aplicacion" required>
                    @foreach($sectores as $sector)
                        <option value="{{ $sector->id }}" {{ (old('id_sector_aplicacion', $transferencia->id_sector_aplicacion ?? '') == $sector->id) ? 'selected' : '' }}>
                            {{ $sector->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<!-- SECCIÓN 3: Detalles de la Tecnología -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">3. Detalles de la Tecnología</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="problema_soluciona" class="form-label">Problema que Soluciona</label>
                <textarea class="form-control @error('problema_soluciona') is-invalid @enderror" id="problema_soluciona" name="problema_soluciona" rows="3">{{ old('problema_soluciona', $transferencia->problema_soluciona ?? '') }}</textarea>
            </div>
            <div class="col-md-12 mb-3">
                <label for="descripcion_tecnologia" class="form-label">Descripción de la Tecnología</label>
                <textarea class="form-control @error('descripcion_tecnologia') is-invalid @enderror" id="descripcion_tecnologia" name="descripcion_tecnologia" rows="3">{{ old('descripcion_tecnologia', $transferencia->descripcion_tecnologia ?? '') }}</textarea>
            </div>
            <div class="col-md-12 mb-3">
                <label for="antecedentes" class="form-label">Antecedentes</label>
                <textarea class="form-control @error('antecedentes') is-invalid @enderror" id="antecedentes" name="antecedentes" rows="3">{{ old('antecedentes', $transferencia->antecedentes ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<!-- SECCIÓN 4: Madurez y Propiedad Intelectual -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">4. Madurez y Propiedad Intelectual</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nivel_trl" class="form-label">Nivel de Madurez (TRL)</label>
                <input type="number" class="form-control @error('nivel_trl') is-invalid @enderror" id="nivel_trl" name="nivel_trl" value="{{ old('nivel_trl', $transferencia->nivel_trl ?? '') }}" min="1" max="9">
                @error('nivel_trl')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="estado_desarrollo_id" class="form-label">Estado de Desarrollo</label>
                <select class="form-select @error('estado_desarrollo_id') is-invalid @enderror" id="estado_desarrollo_id" name="estado_desarrollo_id">
                    @foreach($estadosDesarrollo as $estado)
                        <option value="{{ $estado->id }}" {{ (old('estado_desarrollo_id', $transferencia->estado_desarrollo_id ?? '1') == $estado->id) ? 'selected' : '' }}>
                            {{ $estado->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 mb-3">
                <label for="propiedad_intelectual_id" class="form-label">Propiedad Intelectual</label>
                <select class="form-select @error('propiedad_intelectual_id') is-invalid @enderror" id="propiedad_intelectual_id" name="propiedad_intelectual_id">
                    @foreach($tiposPropiedad as $tipo)
                        <option value="{{ $tipo->id }}" {{ (old('propiedad_intelectual_id', $transferencia->propiedad_intelectual_id ?? '') == $tipo->id) ? 'selected' : '' }}>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 mb-3" id="campo_solicitud_pi" style="display: none;">
                <label for="id_solicitud_pi" class="form-label">Solicitud de PI Vinculada</label>
                @if($solicitudesPi->isEmpty())
                    <div class="alert alert-warning">No hay solicitudes de PI registradas.</div>
                @else
                    <select class="form-select @error('id_solicitud_pi') is-invalid @enderror" id="id_solicitud_pi" name="id_solicitud_pi">
                        <option value="">Seleccione una solicitud</option>
                        @foreach($solicitudesPi as $solicitud)
                            <option value="{{ $solicitud->id_solicitud_pi }}" {{ (old('id_solicitud_pi', $transferencia->id_solicitud_pi ?? '') == $solicitud->id_solicitud_pi) ? 'selected' : '' }}>
                                {{ $solicitud->tipo_pi }} - {{ $solicitud->numero_expediente ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
             <div class="col-md-12 mb-3" id="info_solicitud_pi" style="display: none;">
                <div class="alert alert-info">
                    <strong>Fecha de Solicitud (Propiedad Intelectual):</strong> <span id="fecha_solicitud_pi_info"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SECCIÓN 5: Fechas y Estado -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">5. Fechas y Estado</h6>
    </div>
    <div class="card-body">
        <div class="row">
             <div class="col-md-6 mb-3">
                <label for="fecha_solicitud" class="form-label">Fecha de Registro (Transferencia)</label>
                <input type="date" class="form-control @error('fecha_solicitud') is-invalid @enderror" id="fecha_solicitud" name="fecha_solicitud" value="{{ old('fecha_solicitud', (isset($transferencia) && $transferencia->fecha_solicitud) ? $transferencia->fecha_solicitud->format('Y-m-d') : date('Y-m-d')) }}">
            </div>
            @if(isset($transferencia))
            <div class="col-md-6 mb-3">
                <label for="fecha_aprobacion" class="form-label">Fecha de Aprobación (Transferencia)</label>
                <input type="date" class="form-control @error('fecha_aprobacion') is-invalid @enderror" id="fecha_aprobacion" name="fecha_aprobacion" value="{{ old('fecha_aprobacion', (isset($transferencia) && $transferencia->fecha_aprobacion) ? $transferencia->fecha_aprobacion->format('Y-m-d') : '') }}">
            </div>
            @endif
            <div class="col-md-6 mb-3">
                <label for="estado_id" class="form-label">Estado <span class="text-danger">*</span></label>
                <select class="form-select @error('estado_id') is-invalid @enderror" id="estado_id" name="estado_id" required>
                     @foreach($estadosTransferencia as $estado)
                        <option value="{{ $estado->id }}" {{ (old('estado_id', $transferencia->estado_id ?? '1') == $estado->id) ? 'selected' : '' }}>
                            {{ $estado->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>
