$(function() {
    // Toast Bootstrap dinámico para feedback profesional
    if (!$('#toastContainer').length) {
        $('body').append(`
            <div id="toastContainer" aria-live="polite" aria-atomic="true" style="position: fixed; top: 24px; right: 24px; z-index: 1080; min-width: 320px;">
            </div>
        `);
    }

    // Función global para mostrar mensajes toast
    window.showToast = function(msg, type = 'danger') {
        const icon = type === 'danger' ? 'fa-times-circle' : (type === 'warning' ? 'fa-exclamation-triangle' : 'fa-check-circle');
        const bg = type === 'danger' ? 'bg-danger' : (type === 'warning' ? 'bg-warning text-dark' : 'bg-success');
        const toastId = 'toast' + Date.now();
        const toastHtml = `
        <div id="${toastId}" class="toast ${bg}" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3500" style="min-width:320px;max-width:420px;box-shadow:0 4px 24px #0002;">
            <div class="toast-body d-flex align-items-center">
                <i class="fas ${icon} mr-2" style="font-size:1.4em;"></i>
                <span style="flex:1;">${msg}</span>
                <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Cerrar" style="outline:none;font-size:1.3em;">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        </div>`;
        $('#toastContainer').append(toastHtml);
        const $toast = $('#' + toastId);
        $toast.toast('show');
        $toast.on('hidden.bs.toast', function(){ $(this).remove(); });
    };

    // Función para mostrar mensaje de éxito inline
    window.showSuccessMsg = function(selector, msg) {
        const $input = $(selector);
        const $container = $input.closest('.input-group'); // Ajusta el selector si tu contenedor tiene otra clase
        let $msg = $container.siblings('.inline-feedback');
        if (!$msg.length) {
            $msg = $('<div class="inline-feedback"></div>').insertAfter($container);
        }
        $msg.html(`<i class='fas fa-check-circle' style='margin-right:7px;'></i> ${msg}`)
            .css({
                'background': '#f0fdf4',
                'color': '#166534',
                'border': '1.5px solid #bbf7d0',
                'border-radius': '8px',
                'padding': '9px 16px',
                'margin-top': '10px',
                'font-size': '1.01em',
                'font-weight': 500,
                'box-shadow': '0 2px 10px #0001',
                'display': 'block',
                'transition': 'all .2s',
                'position': 'relative',
                'z-index': 2,
                'width': '100%',
                'clear': 'both'
            });
        $msg.stop(true, true).fadeIn(180);
        clearTimeout($msg.data('timeout'));
        $msg.data('timeout', setTimeout(() => { $msg.fadeOut(250); }, 2500));
    };

    // Función global para mostrar mensajes inline
    window.showInlineMsg = function(selector, msg, type = 'danger') {
    const $input = $(selector);
    let $container = $input.closest('.input-group');
    let $msg;
    if ($container.length) {
        $msg = $container.siblings('.inline-feedback');
        if (!$msg.length) {
            $msg = $('<div class="inline-feedback"></div>').insertAfter($container);
        }
    } else {
        $msg = $input.siblings('.inline-feedback');
        if (!$msg.length) {
            $msg = $('<div class="inline-feedback"></div>').insertAfter($input);
        }
    }
    $msg.html(`<i class='fas ${type === 'warning' ? 'fa-exclamation-triangle' : 'fa-times-circle'}' style='margin-right:7px;'></i> ${msg}`)
        .css({
            'background': type === 'warning' ? '#fffbe7' : '#fef2f2',
            'color': type === 'warning' ? '#c2410c' : '#b91c1c',
            'border': '1.5px solid ' + (type === 'warning' ? '#fde68a' : '#fecaca'),
            'border-radius': '8px',
            'padding': '9px 16px',
            'margin-top': '10px',
            'font-size': '1.01em',
            'font-weight': 500,
            'box-shadow': '0 2px 10px #0001',
            'display': 'block',
            'transition': 'all .2s',
            'position': 'relative',
            'z-index': 2,
            'width': '100%',
            'clear': 'both'
        });
    $msg.stop(true, true).fadeIn(180);
    clearTimeout($msg.data('timeout'));
    $msg.data('timeout', setTimeout(() => { $msg.fadeOut(250); }, 3000));
    $input.on('focus.inline-feedback', () => $msg.fadeOut(180));
};

    // Tipos de institución manejados
    const tipos = ['privada', 'publica', 'ong'];

    // Búsqueda de persona por DNI y registro rápido
    tipos.forEach(tipo => {
        $(`#buscarDniBtn${capitalize(tipo)}`).on('click', function() {
            const dni = $(`#dni_representante_${tipo}`).val().trim();
            if (dni.length !== 8 || isNaN(dni)) {
                showInlineMsg(`#dni_representante_${tipo}`, 'Ingrese un DNI válido de 8 dígitos.');
                return;
            }
            $(this).prop('disabled', true);
            $.ajax({
                url: '/api/persona/buscar',
                method: 'GET',
                data: { dni },
                success(resp) {
                    if (resp.success) {
                        $(`#nombre_representante_${tipo}`).val(resp.nombre_completo);
                        $(`#btnAgregarPersona${capitalize(tipo)}`).hide();
                        showSuccessMsg(`#dni_representante_${tipo}`, 'Persona encontrada correctamente');
                    } else {
                        $(`#nombre_representante_${tipo}`).val('');
                        $(`#btnAgregarPersona${capitalize(tipo)}`).show();
                        showInlineMsg(`#dni_representante_${tipo}`, 'Persona no encontrada. Puede registrarla.', 'warning');
                    }
                },
                error() {
                    $(`#nombre_representante_${tipo}`).val('');
                    $(`#btnAgregarPersona${capitalize(tipo)}`).show();
                    showInlineMsg(`#dni_representante_${tipo}`, 'Error al buscar la persona. Intente nuevamente.');
                },
                complete: () => $(this).prop('disabled', false)
            });
        });

        $(`#btnAgregarPersona${capitalize(tipo)}`).on('click', function() {
            const dni = $(`#dni_representante_${tipo}`).val().trim();
            if ($('#formRegistroRapido').length && $('#formRegistroRapido')[0]) {
    $('#formRegistroRapido')[0].reset();
}
            $('#dni_rapido').val(dni);
            $('#campo_destino').val(`#nombre_representante_${tipo}`);
            $('#modalRegistroRapido').modal('show');
            $('#modalRegistroRapido .modal-title').html('<i class="fas fa-user-plus"></i> Registrar Persona');
        });
    });

    // Agregar institución
    $('#agregarInstitucionPrivada').click(() => agregarInstitucion('privada'));
    $('#agregarInstitucionPublica').click(() => agregarInstitucion('publica'));
    $('#agregarInstitucionOng').click(() => agregarInstitucion('ong'));

    // Eliminar institución
    $('#listaInstitucionesPrivada').on('click', '.btn-eliminar-institucion-privada', function() {
        eliminarInstitucion('privada', $(this));
    });
    $('#listaInstitucionesPublica').on('click', '.btn-eliminar-institucion-publica', function() {
        eliminarInstitucion('publica', $(this));
    });
    $('#listaInstitucionesOng').on('click', '.btn-eliminar-institucion-ong', function() {
        eliminarInstitucion('ong', $(this));
    });

    // Funciones
    function agregarInstitucion(tipo) {
        const inst = $(`#institucion_${tipo}`).val().trim();
        const dni = $(`#dni_representante_${tipo}`).val().trim();
        const nombre = $(`#nombre_representante_${tipo}`).val().trim();

        if (!inst) {
            showInlineMsg(`#institucion_${tipo}`, 'Ingrese el nombre de la institución.');
            return;
        }
        if (!dni || dni.length !== 8 || isNaN(dni)) {
            showInlineMsg(`#dni_representante_${tipo}`, 'Ingrese un DNI válido.');
            return;
        }
        if (!nombre) {
            showInlineMsg(`#nombre_representante_${tipo}`, 'Busque el DNI para obtener el nombre.');
            return;
        }

        const inputs = $(`#hiddenInputsInstituciones${capitalize(tipo)} input[name$="[institucion]"]`);
        let existe = false;
        inputs.each(function() {
            if ($(this).val().toLowerCase() === inst.toLowerCase()) existe = true;
        });
        if (existe) {
            showInlineMsg(`#institucion_${tipo}`, 'Ya agregaste esa institución.', 'warning');
            return;
        }

        const idx = inputs.length;
        const hiddenDiv = $(`#hiddenInputsInstituciones${capitalize(tipo)}`);
        hiddenDiv.append(`<input type="hidden" name="instituciones_${tipo}s[${idx}][institucion]" value="${inst}">`);
        hiddenDiv.append(`<input type="hidden" name="instituciones_${tipo}s[${idx}][dni]" value="${dni}">`);
        hiddenDiv.append(`<input type="hidden" name="instituciones_${tipo}s[${idx}][nombre]" value="${nombre}">`);

        renderInstituciones(tipo);

        $(`#institucion_${tipo}`).val('');
        $(`#dni_representante_${tipo}`).val('');
        $(`#nombre_representante_${tipo}`).val('');
        $(`#btnAgregarPersona${capitalize(tipo)}`).hide();

        showSuccessMsg(`#institucion_${tipo}`, `Institución "${inst}" agregada correctamente`);
    }

    function eliminarInstitucion(tipo, $btn) {
        const idx = $btn.data('idx');
        const institucionNombre = $btn.closest('.institucion-card').find('.institucion-badge').text();

        const $hidden = $(`#hiddenInputsInstituciones${capitalize(tipo)}`);
        $hidden.find(`input[name="instituciones_${tipo}s[${idx}][institucion]"]`).remove();
        $hidden.find(`input[name="instituciones_${tipo}s[${idx}][dni]"]`).remove();
        $hidden.find(`input[name="instituciones_${tipo}s[${idx}][nombre]"]`).remove();
        renderInstituciones(tipo);

        showInlineMsg(`#institucion_${tipo}`, `Institución "${institucionNombre}" eliminada`, 'warning');
    }

    function renderTodos() {
        tipos.forEach(tipo => renderInstituciones(tipo));
    }

    function renderInstituciones(tipo) {
        const $lista = $(`#listaInstituciones${capitalize(tipo)}`);
        $lista.empty();

        const inputs = $(`#hiddenInputsInstituciones${capitalize(tipo)} input`);
        const instituciones = [];

        for (let i = 0; i < inputs.length; i += 3) {
            if (inputs[i] && inputs[i + 1] && inputs[i + 2]) {
                instituciones.push({
                    institucion: $(inputs[i]).val(),
                    dni: $(inputs[i + 1]).val(),
                    nombre: $(inputs[i + 2]).val()
                });
            }
        }

        instituciones.forEach((item, idx) => {
            $lista.append(cardHtml(item, idx, tipo));
        });
    }

    function cardHtml(item, idx, tipo) {
        const icon = tipo === 'privada' ? 'fa-building' : (tipo === 'publica' ? 'fa-university' : 'fa-hands-helping');
        const color = tipo === 'privada' ? 'var(--primary)' : (tipo === 'publica' ? '#059669' : '#c026d3');

        return `
        <div class="institucion-card redesign-card d-flex align-items-center justify-content-between" data-idx="${idx}" style="background:#fff;border-radius:16px;box-shadow:0 2px 14px #2563eb13;padding:14px 20px;margin-bottom:10px;gap:18px;">
            <div class="d-flex align-items-center" style="gap:18px;">
                <div class="institucion-icon" style="font-size:2.1em;color:${color};background:#f3f7ff;border-radius:50%;width:48px;height:48px;display:flex;align-items:center;justify-content:center;">
                    <i class="fas ${icon}"></i>
                </div>
                <div class="institucion-info-text">
                    <div class="institucion-badge" style="font-size:1.08em;font-weight:600;color:#2563eb;margin-bottom:2px;">${item.institucion}</div>
                    <div style="font-size:0.98em;color:#64748b;display:flex;gap:20px;align-items:center;">
                        <span><i class="fas fa-id-card"></i> <b>DNI:</b> ${item.dni}</span>
                        <span><i class="fas fa-user"></i> <b>Rep.:</b> ${item.nombre}</span>
                    </div>
                </div>
            </div>
            <div class="institucion-actions vinculacion-actions" style="margin-left:auto;">
                <button type="button" class="btn btn-danger btn-icon btn-eliminar-institucion-${tipo}" data-idx="${idx}" title="Eliminar"><i class="fas fa-trash"></i></button>
            </div>
        </div>`;
    }

    function capitalize(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    renderTodos();
});
