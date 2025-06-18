{{-- resources/views/components/formulario-proyecto.blade.php --}}
<form id="formProyecto" onsubmit="guardarProyecto(event)">
    <div style="display: grid; gap: 20px;">
        <div>
            <label for="titulo" style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                Título del Proyecto <span style="color:#e53e3e">*</span>
                <span title="Campo obligatorio" style="color:#a0aec0; cursor:help;">&#9432;</span>
            </label>
            <input type="text" id="titulo" name="titulo" required maxlength="500"
                   style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px;"
                   placeholder="Ingrese el título del proyecto"
                   value="{{ old('titulo', $proyecto->titulo ?? '') }}">
            <div class="invalid-feedback" id="error-titulo"></div>
        </div>

        <div>
            <label for="nombre_comercial" style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                Nombre Comercial
            </label>
            <input type="text" id="nombre_comercial" name="nombre_comercial" maxlength="255"
                   style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px;"
                   placeholder="Nombre comercial (opcional)"
                   value="{{ old('nombre_comercial', $proyecto->nombre_comercial ?? '') }}">
            <div class="invalid-feedback" id="error-nombre_comercial"></div>
        </div>

        <div>
            <label for="descripcion" style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                Descripción <span style="color:#e53e3e">*</span>
                <span title="Campo obligatorio" style="color:#a0aec0; cursor:help;">&#9432;</span>
            </label>
            <textarea id="descripcion" name="descripcion" required rows="4" maxlength="2000"
                      style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; resize: vertical;"
                      placeholder="Describa el proyecto detalladamente">{{ old('descripcion', $proyecto->descripcion ?? '') }}</textarea>
            <div class="invalid-feedback" id="error-descripcion"></div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div>
                <label for="id_escuela" style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Escuela <span style="color:#e53e3e">*</span>
                </label>
                <select id="id_escuela" name="id_escuela" required
                        style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px;">
                    <option value="">Seleccione una escuela</option>
                    @foreach(\App\Models\Escuela::where('activo', true)->orderBy('nombre')->get() as $escuela)
                        <option value="{{ $escuela->id }}" {{ (old('id_escuela', $proyecto->id_escuela ?? '') == $escuela->id) ? 'selected' : '' }}>{{ $escuela->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Fecha de Inicio *
                </label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" required
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                       value="{{ old('fecha_inicio', isset($proyecto->fecha_inicio) ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('Y-m-d') : '') }}">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Docente Asesor *
                </label>
                <input type="text" id="nombre_docente" name="nombre_docente" required maxlength="255"
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                       placeholder="Nombre del docente" autocomplete="off"
                       value="{{ old('nombre_docente', $proyecto->nombre_docente ?? '') }}">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    DNI del Docente *
                </label>
                <input type="text" id="dni_docente" name="dni_docente" required maxlength="8" pattern="\d{8}"
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                       placeholder="12345678" autocomplete="off"
                       value="{{ old('dni_docente', $proyecto->dni_docente ?? '') }}"
                       oninput="if(this.value.length===8){buscarDocentePorDNI(this.value);}else{document.getElementById('nombre_docente').value='';}">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Fecha de Fin
                </label>
                <input type="date" id="fecha_fin" name="fecha_fin"
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                       value="{{ old('fecha_fin', isset($proyecto->fecha_fin) ? \Carbon\Carbon::parse($proyecto->fecha_fin)->format('Y-m-d') : '') }}">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Presupuesto (S/.)
                </label>
                <input type="number" id="presupuesto" name="presupuesto" min="0" step="0.01"
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                       placeholder="0.00"
                       value="{{ old('presupuesto', $proyecto->presupuesto ?? '') }}">
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: end; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
        <button type="button" onclick="cerrarModal()"
                style="padding: 12px 24px; border: 1px solid #d1d5db; background: white; color: #374151; border-radius: 8px; cursor: pointer;">
            Cancelar
        </button>
        
        <button type="submit"
                style="padding: 12px 24px; background: #2596be; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
            <i class="fas fa-save"></i>
            Guardar Proyecto
        </button>
    </div>
</form>

<script>
function guardarProyecto(event) {
    event.preventDefault();
    
    const form = document.getElementById('formProyecto');
    const formData = new FormData(form);
    
    // Mostrar loading
    document.getElementById('modal-body').innerHTML = '<div class="loading"><i class="fas fa-spinner"></i><p>Guardando proyecto...</p></div>';
    
    // Simular guardado (aquí harías la petición AJAX real)
    setTimeout(() => {
        // Simular éxito
        document.getElementById('modal-body').innerHTML = `
            <div style="text-align: center; padding: 40px; color: #10b981;">
                <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 16px;"></i>
                <h3>¡Proyecto guardado exitosamente!</h3>
                <button onclick="cerrarModal(); location.reload();" class="btn btn-primary" style="margin-top: 20px;">
                    Continuar
                </button>
            </div>
        `;
    }, 2000);
}

// Validación simple del DNI
document.querySelector('[name="dni_docente"]').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').substring(0, 8);
});
</script>