@php
    // Variables esperadas: $proyecto_id, $vinculacion (opcional para edición)
@endphp
<form id="formVinculacion" onsubmit="guardarVinculacion(event)" autocomplete="off">
    <input type="hidden" name="proyecto_id" value="{{ $proyecto_id }}">
    <div class="form-group">
        <label class="form-label">Tipo de Vinculación *</label>
        <select name="tipo" id="tipo" required class="form-input">
            <option value="">Seleccione tipo</option>
            <option value="OER" {{ old('tipo', $vinculacion->vinculacionOer->count() ? 'OER' : ($vinculacion->tipo ?? '')) == 'OER' ? 'selected' : '' }}>OER</option>
            <option value="AER" {{ old('tipo', $vinculacion->vinculacionOer->count() ? '' : ($vinculacion->tipo ?? '')) == 'AER' ? 'selected' : '' }}>AER</option>
        </select>
        <div class="invalid-feedback" id="error-tipo"></div>
    </div>
    <div class="form-group">
        <label class="form-label">OER/AER asignados</label>
        <input type="text" name="oer_aer" id="oer_aer" class="form-input" placeholder="Ej: OER 1, OER 2" value="{{ old('oer_aer', $vinculacion && $vinculacion->vinculacionOer ? $vinculacion->vinculacionOer->pluck('nombre')->implode(', ') : '') }}">
        <div class="invalid-feedback" id="error-oer_aer"></div>
    </div>
    <div class="form-group">
        <label class="form-label">ODS Relacionados</label>
        <input type="text" name="ods" id="ods" class="form-input" placeholder="Ej: ODS 4, ODS 5" value="{{ old('ods', $vinculacion && $vinculacion->vinculacionOds ? $vinculacion->vinculacionOds->pluck('nombre')->implode(', ') : '') }}">
        <div class="invalid-feedback" id="error-ods"></div>
    </div>
    <div class="form-group">
        <label class="form-label">Instituciones colaboradoras</label>
        <div id="institucionesList">
            @if($vinculacion && $vinculacion->instituciones)
                @foreach($vinculacion->instituciones as $i => $inst)
                <div class="institucion-row" data-index="{{ $i }}">
                    <input type="text" name="instituciones[{{ $i }}][nombre]" class="form-input" placeholder="Nombre" value="{{ $inst->nombre }}" required style="width:18%">
                    <select name="instituciones[{{ $i }}][tipo]" class="form-input" required style="width:16%">
                        <option value="publica" {{ $inst->tipo=='publica'?'selected':'' }}>Pública</option>
                        <option value="privada" {{ $inst->tipo=='privada'?'selected':'' }}>Privada</option>
                        <option value="sin_fines_lucro" {{ $inst->tipo=='sin_fines_lucro'?'selected':'' }}>Sin Fines de Lucro</option>
                    </select>
                    <input type="text" name="instituciones[{{ $i }}][representante]" class="form-input" placeholder="Representante" value="{{ $inst->representante->nombres ?? '' }}" required style="width:18%">
                    <input type="text" name="instituciones[{{ $i }}][dni]" class="form-input" placeholder="DNI" value="{{ $inst->representante->nro_doc ?? '' }}" required style="width:14%">
                    <input type="text" name="instituciones[{{ $i }}][cargo]" class="form-input" placeholder="Cargo" value="{{ $inst->cargo ?? '' }}" required style="width:18%">
                    <button type="button" class="btn btn-danger btn-sm" onclick="eliminarInstitucion(this)"><i class="fas fa-trash"></i></button>
                </div>
                @endforeach
            @endif
        </div>
        <button type="button" class="btn btn-success btn-sm" onclick="agregarInstitucion()"><i class="fas fa-plus"></i> Agregar institución</button>
    </div>
    <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
        <button type="button" onclick="wizardAnterior()" class="btn btn-secondary">Anterior</button>
        <button type="submit" class="btn btn-primary">Finalizar</button>
    </div>
</form>
<script>
// --- Instituciones colaboradoras dinámicas ---
function agregarInstitucion() {
    const list = document.getElementById('institucionesList');
    const idx = list.children.length;
    const row = document.createElement('div');
    row.className = 'institucion-row';
    row.setAttribute('data-index', idx);
    row.innerHTML = `
        <input type="text" name="instituciones[${idx}][nombre]" class="form-input" placeholder="Nombre" required style="width:18%">
        <select name="instituciones[${idx}][tipo]" class="form-input" required style="width:16%">
            <option value="publica">Pública</option>
            <option value="privada">Privada</option>
            <option value="sin_fines_lucro">Sin Fines de Lucro</option>
        </select>
        <input type="text" name="instituciones[${idx}][representante]" class="form-input" placeholder="Representante" required style="width:18%">
        <input type="text" name="instituciones[${idx}][dni]" class="form-input" placeholder="DNI" required style="width:14%">
        <input type="text" name="instituciones[${idx}][cargo]" class="form-input" placeholder="Cargo" required style="width:18%">
        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarInstitucion(this)"><i class="fas fa-trash"></i></button>
    `;
    list.appendChild(row);
}
function eliminarInstitucion(btn) {
    btn.closest('.institucion-row').remove();
}
// --- Fin instituciones colaboradoras ---
// Validación y feedback profesional para vinculación
function guardarVinculacion(event) {
    event.preventDefault();
    const form = event.target;
    const data = new FormData(form);
    // Limpiar feedback previo
    form.querySelectorAll('.invalid-feedback').forEach(e => e.textContent = '');
    form.querySelectorAll('.form-input').forEach(e => e.classList.remove('is-invalid'));

    // Detectar si estamos editando (PATCH) o creando (POST)
    let isEdit = {{ $vinculacion ? 'true' : 'false' }};
    let url = isEdit ? `/dashboard-vinculacion/${encodeURIComponent({{ $proyecto_id }})}` : '/vinculaciones';
    let method = isEdit ? 'PATCH' : 'POST';
    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
        },
        body: data
    })
    .then(async res => {
        if (res.status === 422) {
            const errors = await res.json();
            for (const campo in errors.errors) {
                const input = form.querySelector('[name='+campo+']');
                if(input) input.classList.add('is-invalid');
                const feedback = form.querySelector('#error-'+campo);
                if(feedback) feedback.textContent = errors.errors[campo][0];
            }
            throw new Error('Errores de validación');
        }
        if (!res.ok) throw new Error('Error al guardar vinculación');
        return res.json();
    })
    .then(data => {
        document.getElementById('modalBody').innerHTML = `<div style='text-align:center;padding:40px;'><i class='fas fa-check-circle' style='font-size:48px;color:#38a169;'></i><h3>¡Proyecto y vinculación registrados!</h3><button onclick='cerrarModal();actualizarTabla();' class='btn btn-primary' style='margin-top:20px;'>Continuar</button></div>`;
    })
    .catch(e => {
        // Feedback de error general
        if(!form.querySelector('.alert-danger')){
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger';
            alert.innerHTML = 'Ocurrió un error al guardar la vinculación.';
            form.prepend(alert);
        }
    });
}
</script>

// Validación y feedback profesional para vinculación
function guardarVinculacion(event) {
    event.preventDefault();
    const form = event.target;
    const data = new FormData(form);
    // Limpiar feedback previo
    form.querySelectorAll('.invalid-feedback').forEach(e => e.textContent = '');
    form.querySelectorAll('.form-input').forEach(e => e.classList.remove('is-invalid'));

    fetch('/vinculaciones', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept': 'application/json'
        },
        body: data,
        credentials: 'same-origin'
    })
    .then(async res => {
        if (res.status === 422) {
            const errors = await res.json();
            for (const campo in errors.errors) {
                const input = form.querySelector('[name='+campo+']');
                if(input) input.classList.add('is-invalid');
                const feedback = form.querySelector('#error-'+campo);
                if(feedback) feedback.textContent = errors.errors[campo][0];
            }
            throw new Error('Errores de validación');
        }
        if (!res.ok) throw new Error('Error al guardar vinculación');
        return res.json();
    })
    .then(data => {
        document.getElementById('modalBody').innerHTML = `<div style='text-align:center;padding:40px;'><i class='fas fa-check-circle' style='font-size:48px;color:#38a169;'></i><h3>¡Proyecto y vinculación registrados!</h3><button onclick='cerrarModal();actualizarTabla();' class='btn btn-primary' style='margin-top:20px;'>Continuar</button></div>`;
    })
    .catch(e => {
        // Feedback de error general
        if(!form.querySelector('.alert-danger')){
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger';
            alert.innerHTML = 'Ocurrió un error al guardar la vinculación.';
            form.prepend(alert);
        }
    });
}
</script>
