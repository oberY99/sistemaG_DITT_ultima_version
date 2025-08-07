@csrf
<div class="row">
    <!-- Transferencia Vinculada -->
    <div class="col-md-12 mb-3">
        <label for="id_transferencia" class="form-label">Transferencia Tecnológica Vinculada <span class="text-danger">*</span></label>
        <select class="form-select @error('id_transferencia') is-invalid @enderror" id="id_transferencia" name="id_transferencia" required>
            <option value="">Seleccione una transferencia</option>
            @foreach ($transferencias as $transferencia)
                <option value="{{ $transferencia->id_transferencia }}" 
                    {{ old('id_transferencia', $spinOff->id_transferencia ?? '') == $transferencia->id_transferencia ? 'selected' : '' }}>
                    {{ $transferencia->titulo }} (Investigador: {{ $transferencia->investigadorPrincipal->nombre_completo ?? 'N/A' }})
                </option>
            @endforeach
        </select>
        @error('id_transferencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Nombre de la Empresa -->
    <div class="col-md-8 mb-3">
        <label for="nombre_empresa" class="form-label">Nombre Comercial de la Empresa <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('nombre_empresa') is-invalid @enderror" id="nombre_empresa" name="nombre_empresa" value="{{ old('nombre_empresa', $spinOff->nombre_empresa ?? '') }}" required>
        @error('nombre_empresa')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- RUC -->
    <div class="col-md-4 mb-3">
        <label for="ruc" class="form-label">RUC</label>
        <input type="text" class="form-control @error('ruc') is-invalid @enderror" id="ruc" name="ruc" value="{{ old('ruc', $spinOff->ruc ?? '') }}">
        @error('ruc')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Fecha de Creación -->
    <div class="col-md-4 mb-3">
        <label for="fecha_creacion" class="form-label">Fecha de Creación / Constitución <span class="text-danger">*</span></label>
        <input type="date" class="form-control @error('fecha_creacion') is-invalid @enderror" id="fecha_creacion" name="fecha_creacion" value="{{ old('fecha_creacion', isset($spinOff) ? $spinOff->fecha_creacion->format('Y-m-d') : '') }}" required>
        @error('fecha_creacion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Investigador Líder -->
    <div class="col-md-8 mb-3">
        <label for="id_lider_emprendedor" class="form-label">Investigador/Emprendedor Líder <span class="text-danger">*</span></label>
        <select class="form-select @error('id_lider_emprendedor') is-invalid @enderror" id="id_lider_emprendedor" name="id_lider_emprendedor" required>
            <option value="">Seleccione un líder</option>
            @foreach ($investigadores as $investigador)
                <option value="{{ $investigador->id_persona }}" 
                    {{ old('id_lider_emprendedor', $spinOff->id_lider_emprendedor ?? '') == $investigador->id_persona ? 'selected' : '' }}>
                    {{ $investigador->nombre_completo }}
                </option>
            @endforeach
        </select>
        @error('id_lider_emprendedor')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Estado de Desarrollo -->
    <div class="col-md-6 mb-3">
        <label for="estado_spin_off_id" class="form-label">Estado de Desarrollo <span class="text-danger">*</span></label>
        <select class="form-select @error('estado_spin_off_id') is-invalid @enderror" id="estado_spin_off_id" name="estado_spin_off_id" required>
            <option value="">Seleccione un estado</option>
            @foreach ($estados as $estado)
                <option value="{{ $estado->id }}" 
                    {{ old('estado_spin_off_id', $spinOff->estado_spin_off_id ?? '') == $estado->id ? 'selected' : '' }}>
                    {{ $estado->nombre }}
                </option>
            @endforeach
        </select>
        @error('estado_spin_off_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Sector Industrial -->
    <div class="col-md-6 mb-3">
        <label for="sector_industrial" class="form-label">Sector Industrial <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('sector_industrial') is-invalid @enderror" id="sector_industrial" name="sector_industrial" value="{{ old('sector_industrial', $spinOff->sector_industrial ?? '') }}" required>
        @error('sector_industrial')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Descripción de Actividades -->
    <div class="col-md-12 mb-3">
        <label for="descripcion_actividades" class="form-label">Descripción de Actividades <span class="text-danger">*</span></label>
        <textarea class="form-control @error('descripcion_actividades') is-invalid @enderror" id="descripcion_actividades" name="descripcion_actividades" rows="4" required>{{ old('descripcion_actividades', $spinOff->descripcion_actividades ?? '') }}</textarea>
        @error('descripcion_actividades')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end">
    <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="btn btn-secondary me-2">Cancelar</a>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ isset($spinOff) ? 'Actualizar' : 'Guardar' }}
    </button>
</div>

<div class="mb-3">
    <label for="id_transferencia_tecnologica" class="form-label">Transferencia Tecnológica Relacionada</label>
    <select class="form-control @error('id_transferencia_tecnologica') is-invalid @enderror" 
            id="id_transferencia_tecnologica" name="id_transferencia_tecnologica" required>
        <option value="">Seleccione una transferencia</option>
        @foreach($transferencias as $transferencia)
            <option value="{{ $transferencia->id_transferencia }}" {{ old('id_transferencia_tecnologica', $spinOff->id_transferencia ?? '') == $transferencia->id_transferencia ? 'selected' : '' }}>
                {{ $transferencia->titulo }}
            </option>
        @endforeach
    </select>
    @error('id_transferencia_tecnologica')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="id_investigador_lider" class="form-label">Emprendedor Líder <span class="text-danger">*</span></label>
    <select class="form-control @error('id_investigador_lider') is-invalid @enderror" 
            id="id_investigador_lider" name="id_investigador_lider" required disabled>
        <option value="">Seleccione una transferencia primero</option>
    </select>
    @error('id_investigador_lider')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const transferenciaSelect = document.getElementById('id_transferencia_tecnologica');
    const liderSelect = document.getElementById('id_investigador_lider');

    function cargarResponsableTransferencia(idTransferencia) {
        if (!idTransferencia) {
            liderSelect.innerHTML = '<option value="">Seleccione una transferencia primero</option>';
            liderSelect.disabled = true;
            return;
        }
        fetch(`/api/transferencia-tecnologica/${idTransferencia}/responsable`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.responsable) {
                    liderSelect.innerHTML = `<option value="${data.responsable.id_persona}" selected>${data.responsable.nombre_completo}</option>`;
                    liderSelect.disabled = true;
                } else {
                    liderSelect.innerHTML = '<option value="">No se encontró responsable</option>';
                    liderSelect.disabled = true;
                }
            });
    }

    transferenciaSelect.addEventListener('change', function() {
        cargarResponsableTransferencia(this.value);
    });

    // Si ya hay una transferencia seleccionada (por old() o edición), cargar responsable al cargar la página
    if (transferenciaSelect.value) {
        cargarResponsableTransferencia(transferenciaSelect.value);
    }
});
</script>

