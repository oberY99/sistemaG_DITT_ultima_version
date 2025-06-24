// Funciones globales para el modal de registro rápido de vinculación
window.showModalRegistroRapidoVinc = function(dni, campoNombreDestinoId, campoIdPersonaDestinoId) {
    console.log('[VINCULACIÓN] Ejecutando showModalRegistroRapidoVinc', {dni, campoNombreDestinoId, campoIdPersonaDestinoId});
    var form = document.getElementById('formRegistroRapidoVinc');
    if (!form) {
        console.warn('[VINCULACIÓN] No se encontró el formulario formRegistroRapidoVinc en el DOM');
        return;
    }
    form.reset();
    document.getElementById('dni_rapido_vinc').value = dni || '';
    $('#alertaRapidoErrorVinc, #alertaRapidoExitoVinc').hide();
    $('#alertaRegistroRapidoVinc').show();
    // Mostrar el modal
    const modal = $('#modalRegistroRapidoVinc');
    console.log('[VINCULACIÓN][DEBUG] Antes de modal.modal(\'show\')', modal);
    modal.modal('show');
    console.log('[VINCULACIÓN][DEBUG] Después de modal.modal(\'show\')');
};

// Versión segura que espera el form
window.safeShowModalRegistroRapidoVinc = function(dni, campoNombreDestinoId, campoIdPersonaDestinoId) {
    const check = () => {
        const form = document.getElementById('formRegistroRapidoVinc');
        if (form) {
            window.showModalRegistroRapidoVinc(dni, campoNombreDestinoId, campoIdPersonaDestinoId);
        } else {
            setTimeout(check, 50);
        }
    };
    check();
};
