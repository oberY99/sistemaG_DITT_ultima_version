// public/js/wizard-oer-aer.js
// Lógica robusta y centralizada para los selects dinámicos de OER y AER.

function initOerAerSelects() {
    const $oer = $('#oer_vinculado');
    const $aer = $('#aer_vinculada');

    // 1. Inicialización de Select2 (si no están ya inicializados)
    if (!$oer.data('select2')) {
        $oer.select2({ theme: 'bootstrap4', width: '100%', placeholder: 'Seleccione un OER' });
    }
    if (!$aer.data('select2')) {
        $aer.select2({ theme: 'bootstrap4', width: '100%', placeholder: 'Seleccione AER(s)' });
    }

    // 2. Lógica de carga dinámica de AERs
    $oer.off('change.oer_aer').on('change.oer_aer', function() {
        const oerId = $(this).val();
        const componentId = $(this).closest('[wire\\:id]').attr('wire:id');

        // Sincronizar OER seleccionado con Livewire
        if (window.Livewire && componentId) {
            window.Livewire.find(componentId).set('oerSeleccionado', oerId);
        }

        $aer.empty().prop('disabled', true).append('<option>Cargando AERs...</option>').trigger('change');

        if (oerId) {
            $.ajax({
                url: `/api/oers/${oerId}/aers`,
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    $aer.empty().prop('disabled', false);
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(aer => {
                            $aer.append(new Option(aer.nombre, aer.id_aer));
                        });
                    } else {
                        $aer.append('<option value="" disabled>No hay AERs disponibles</option>');
                    }
                    $aer.trigger('change');
                },
                error: function(xhr) {
                    console.error('Error al cargar AERs:', xhr.responseText);
                    $aer.empty().prop('disabled', false).append('<option value="" disabled>Error al cargar AERs</option>').trigger('change');
                }
            });
        } else {
            $aer.empty().prop('disabled', true).append('<option value="" disabled>Primero seleccione un OER</option>').trigger('change');
        }
    });

    // 3. Sincronización de AERs seleccionados con Livewire
    $aer.off('change.aer_sync').on('change.aer_sync', function() {
        const componentId = $(this).closest('[wire\\:id]').attr('wire:id');
        if (window.Livewire && componentId) {
            window.Livewire.find(componentId).set('aersSeleccionados', $(this).val());
        }
    });
}

document.addEventListener('livewire:load', function () {
    console.log('*** wizard-oer-aer.js cargado ***');
    initOerAerSelects();
});

document.addEventListener('livewire:update', function () {
    // Opcional: si los selects se rompen en actualizaciones parciales, 
    // se puede llamar a initOerAerSelects() aquí, pero con cuidado para no recrear listeners.
    // El uso de .off('change.namespace') ayuda a prevenir duplicados.
});
