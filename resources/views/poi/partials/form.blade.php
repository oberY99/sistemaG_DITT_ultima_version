{{-- resources/views/poi/partials/form.blade.php --}}
<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label for="tarea_operativa_poi_2025">Tarea Operativa POI 2025</label>
            <input type="text" class="form-control @error('tarea_operativa_poi_2025') is-invalid @enderror"
                   id="tarea_operativa_poi_2025" name="tarea_operativa_poi_2025"
                   value="{{ old('tarea_operativa_poi_2025', $tarea->tarea_operativa_poi_2025 ?? '') }}">
            @error('tarea_operativa_poi_2025')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea class="form-control @error('descripcion') is-invalid @enderror"
                      id="descripcion" name="descripcion">{{ old('descripcion', $tarea->descripcion ?? '') }}</textarea>
            @error('descripcion')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="area_id">Área Responsable</label>
            <select class="form-control @error('area_id') is-invalid @enderror" id="area_id" name="area_id">
                @foreach($areas as $area)
                    <option value="{{ $area->id }}" {{ (old('area_id', $tarea->area_id ?? '') == $area->id) ? 'selected' : '' }}>
                        {{ $area->nombre }}
                    </option>
                @endforeach
            </select>
            @error('area_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="area_tematica_id">Área Temática</label>
            <select class="form-control @error('area_tematica_id') is-invalid @enderror" id="area_tematica_id" name="area_tematica_id">
                <option value="">Seleccione un área temática</option>
                @foreach($areasTematicas as $areaTematica)
                    <option value="{{ $areaTematica->id }}" {{ (old('area_tematica_id', $tarea->area_tematica_id ?? '') == $areaTematica->id) ? 'selected' : '' }}>
                        {{ $areaTematica->nombre }}
                    </option>
                @endforeach
            </select>
            @error('area_tematica_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="usuario_id">Usuario Responsable</label>
            <select class="form-control @error('usuario_id') is-invalid @enderror" id="usuario_id" name="usuario_id">
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id_usuario }}"
                        {{ (old('usuario_id', $tarea->usuario_id ?? $usuarioLogueadoId ?? '') == $usuario->id_usuario) ? 'selected' : '' }}>
                        {{ $usuario->persona->nombres ?? $usuario->username }}
                    </option>
                @endforeach
            </select>
            @error('usuario_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label for="unidad_medida">Unidad de Medida</label>
            <input type="text" class="form-control @error('unidad_medida') is-invalid @enderror"
                   id="unidad_medida" name="unidad_medida" value="{{ old('unidad_medida', $tarea->unidad_medida ?? '') }}">
            @error('unidad_medida')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="meta_anual">Meta Anual</label>
            <input type="number" step="0.01" class="form-control @error('meta_anual') is-invalid @enderror"
                   id="meta_anual" name="meta_anual" value="{{ old('meta_anual', $tarea->meta_anual ?? '') }}">
            @error('meta_anual')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="resultado_actual">Resultado Actual</label>
            <input type="number" step="0.01" class="form-control @error('resultado_actual') is-invalid @enderror"
                   id="resultado_actual" name="resultado_actual" value="{{ old('resultado_actual', $tarea->resultado_actual ?? '0') }}">
            @error('resultado_actual')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="porcentaje_cumplimiento">Porcentaje Cumplimiento (%)</label>
            <input type="text" class="form-control"
                   id="porcentaje_cumplimiento" name="porcentaje_cumplimiento"
                   value="{{ old('porcentaje_cumplimiento', $tarea->porcentaje_cumplimiento ?? '0') }}" readonly>
        </div>
    </div>
</div>

<div class="form-group">
    <label for="propuesta_mejora_ajustes">Propuesta de Mejora/Ajustes</label>
    <textarea class="form-control @error('propuesta_mejora_ajustes') is-invalid @enderror"
              id="propuesta_mejora_ajustes" name="propuesta_mejora_ajustes">{{ old('propuesta_mejora_ajustes', $tarea->propuesta_mejora_ajustes ?? '') }}</textarea>
    @error('propuesta_mejora_ajustes')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label for="fecha_inicio">Fecha de Inicio</label>
            <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror"
                   id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', optional($tarea->fecha_inicio ?? null)->format('Y-m-d')) }}">
            @error('fecha_inicio')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="fecha_limite">Fecha Límite</label>
            <input type="date" class="form-control @error('fecha_limite') is-invalid @enderror"
                   id="fecha_limite" name="fecha_limite" value="{{ old('fecha_limite', optional($tarea->fecha_limite ?? null)->format('Y-m-d')) }}">
            @error('fecha_limite')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="estado">Estado</label>
            <select class="form-control @error('estado') is-invalid @enderror" id="estado" name="estado">
                @foreach(['pendiente', 'en_progreso', 'completado', 'retrasado'] as $estado)
                    <option value="{{ $estado }}" {{ (old('estado', $tarea->estado ?? '') == $estado) ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $estado)) }}
                    </option>
                @endforeach
            </select>
            @error('estado')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="prioridad">Prioridad</label>
            <select class="form-control @error('prioridad') is-invalid @enderror" id="prioridad" name="prioridad">
                @foreach(['baja', 'media', 'alta', 'critica'] as $prioridad)
                    <option value="{{ $prioridad }}" {{ (old('prioridad', $tarea->prioridad ?? '') == $prioridad) ? 'selected' : '' }}>
                        {{ ucfirst($prioridad) }}
                    </option>
                @endforeach
            </select>
            @error('prioridad')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label for="observaciones">Observaciones</label>
    <textarea class="form-control @error('observaciones') is-invalid @enderror"
              id="observaciones" name="observaciones">{{ old('observaciones', $tarea->observaciones ?? '') }}</textarea>
    @error('observaciones')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

