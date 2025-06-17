{{-- resources/views/components/formulario-proyecto.blade.php --}}
<form id="formProyecto" onsubmit="guardarProyecto(event)">
    <div style="display: grid; gap: 20px;">
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                Título del Proyecto *
            </label>
            <input type="text" name="titulo" required
                   style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                   placeholder="Ingrese el título del proyecto">
        </div>

        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                Nombre Comercial
            </label>
            <input type="text" name="nombre_comercial"
                   style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                   placeholder="Nombre comercial (opcional)">
        </div>

        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                Descripción *
            </label>
            <textarea name="descripcion" required rows="4"
                      style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; resize: vertical;"
                      placeholder="Describa el proyecto detalladamente"></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Escuela *
                </label>
                <select name="id_escuela" required
                        style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                    <option value="">Seleccione una escuela</option>
                    @foreach(\App\Models\Escuela::where('activo', true)->orderBy('nombre')->get() as $escuela)
                        <option value="{{ $escuela->id }}">{{ $escuela->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Fecha de Inicio *
                </label>
                <input type="date" name="fecha_inicio" required
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Docente Asesor *
                </label>
                <input type="text" name="nombre_docente" required
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                       placeholder="Nombre del docente">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    DNI del Docente *
                </label>
                <input type="text" name="dni_docente" required maxlength="8"
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                       placeholder="12345678">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Fecha de Fin
                </label>
                <input type="date" name="fecha_fin"
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">
                    Presupuesto (S/.)
                </label>
                <input type="number" name="presupuesto" min="0" step="0.01"
                       style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                       placeholder="0.00">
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