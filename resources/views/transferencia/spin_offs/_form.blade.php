@csrf
<div class="row">
    <!-- Transferencia Vinculada -->
    <div class="col-md-12 mb-3">
        <label for="id_transferencia" class="form-label">Transferencia Tecnológica Vinculada <span class="text-danger">*</span></label>
        <select class="form-select @error('id_transferencia') is-invalid @enderror" id="id_transferencia" name="id_transferencia" required>
            <option value="">Seleccione una transferencia</option>
            @foreach ($transferencias as $transferencia)
                <option value="{{ $transferencia->id }}" 
                    {{ old('id_transferencia', $spinOff->id_transferencia ?? '') == $transferencia->id ? 'selected' : '' }}>
                    {{ $transferencia->titulo }} (Miembro innovador: {{ $transferencia->investigadorPrincipal->nombre_completo ?? 'N/A' }})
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

    <!-- Emprendedor Líder (solo lectura) -->
    <div class="col-md-8 mb-3">
        <label for="nombre_lider_emprendedor" class="form-label">Emprendedor Líder <span class="text-danger">*</span></label>
        <input type="text" id="nombre_lider_emprendedor" class="form-control @error('id_lider_emprendedor') is-invalid @enderror" value="{{ old('nombre_lider_emprendedor', isset($spinOff) && $spinOff->liderEmprendedor ? $spinOff->liderEmprendedor->nombre_completo : 'Seleccione una transferencia primero') }}" readonly>
        <input type="hidden" name="id_lider_emprendedor" id="id_lider_emprendedor" value="{{ old('id_lider_emprendedor', $spinOff->id_lider_emprendedor ?? '') }}">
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
        <input type="text" class="form-control @error('sector_industrial') is-invalid @enderror" id="sector_industrial" name="sector_industrial" value="{{ old('sector_industrial', $spinOff->sector_industrial ?? ($spinOff->sector_economico ?? '')) }}" required>
        @error('sector_industrial')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Descripción de Actividades -->
    <div class="col-md-12 mb-3">
        <label for="descripcion_actividades" class="form-label">Descripción de Actividades <span class="text-danger">*</span></label>
        <textarea class="form-control @error('descripcion_actividades') is-invalid @enderror" id="descripcion_actividades" name="descripcion_actividades" rows="4" required>{{ old('descripcion_actividades', $spinOff->descripcion ?? ($spinOff->descripcion_actividades ?? '')) }}</textarea>
        @error('descripcion_actividades')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end">
    <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="btn btn-secondary me-2">Cancelar</a>
    <button type="submit" class="btn btn-primary" data-confirm="{{ isset($spinOff) ? '¿Actualizar este Spin-Off?' : '¿Registrar nuevo Spin-Off?' }}">
        <i class="fas fa-save"></i> {{ isset($spinOff) ? 'Actualizar' : 'Guardar' }}
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const transferenciaSelect = document.getElementById('id_transferencia');
    const nombreLiderInput = document.getElementById('nombre_lider_emprendedor');
    const idLiderInput = document.getElementById('id_lider_emprendedor');

    function cargarResponsableTransferencia(transferenciaId) {
        if (!transferenciaId) {
            nombreLiderInput.value = 'Seleccione una transferencia primero';
            idLiderInput.value = '';
            return;
        }
        fetch(`/api/transferencia-tecnologica/${transferenciaId}/responsable`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.responsable) {
                    nombreLiderInput.value = data.responsable.nombre_completo;
                    idLiderInput.value = data.responsable.id_persona;
                } else {
                    nombreLiderInput.value = 'No se encontró responsable';
                    idLiderInput.value = '';
                }
            })
            .catch(() => {
                nombreLiderInput.value = 'Error al cargar datos';
                idLiderInput.value = '';
            });
    }

    transferenciaSelect.addEventListener('change', function() {
        cargarResponsableTransferencia(this.value);
    });

    if (transferenciaSelect.value) {
        cargarResponsableTransferencia(transferenciaSelect.value);
    }
});
</script>

