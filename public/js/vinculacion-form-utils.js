// Utilidad para limpiar required de inputs ocultos antes de enviar cualquier formulario relevante
function limpiarRequiredInputsOcultos(formSelector) {
    // Además, limpia y deshabilita todos los campos del modal antes de submit global
    if (document.getElementById('formRegistroRapido')) {
        $('#formRegistroRapido').find(':input[required]').each(function() {
            $(this).prop('required', false);
            $(this).prop('disabled', true);
        });
    }

    const $form = $(formSelector);
    // Busca todos los inputs requeridos que estén ocultos o sean type hidden
    $form.find(':input[required]').each(function() {
        const $el = $(this);
        // Si es hidden o no es visible
        if ($el.attr('type') === 'hidden' || !$el.is(':visible')) {
            $el.prop('required', false);
        }
    });
}

// Utilidad para limpiar required de inputs ocultos SOLO en el formulario que se está enviando
function limpiarRequiredInputsOcultos(formSelector) {
    const $form = $(formSelector);
    $form.find(':input[required]').each(function() {
        const $el = $(this);
        if ($el.attr('type') === 'hidden' || !$el.is(':visible')) {
            $el.prop('required', false);
        }
    });
}

$(function() {
    // Solo limpiar en el submit del formulario principal
    $('#vinculacionForm').on('submit', function(e) {
        limpiarRequiredInputsOcultos(this);
    });
    // Solo limpiar en el submit del modal
    $('#formRegistroRapido').on('submit', function(e) {
        limpiarRequiredInputsOcultos(this);
    });

    // --- Lógica para habilitar/deshabilitar TODOS los campos del modal ---
    // Al ocultar el modal, deshabilita todos los campos del formulario del modal
    $('#modalRegistroRapido').on('hidden.bs.modal', function () {
        $('#formRegistroRapido :input').each(function() {
            $(this).prop('disabled', true);
        });
    });
    // Al mostrar el modal, habilita todos los campos del formulario del modal
    $('#modalRegistroRapido').on('show.bs.modal', function () {
        $('#formRegistroRapido :input').each(function() {
            $(this).prop('disabled', false);
        });
    });
});
