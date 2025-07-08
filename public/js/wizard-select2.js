// public/js/wizard-select2.js
document.addEventListener('DOMContentLoaded', function() {
    console.log('*** wizard-select2.js loaded ***');

    // Inicializar solo para categorías
    const initCategoriasSelect = () => {
        const selector = '#categorias-select';
        const $el = $(selector);

        // Solo inicializar si existe y no es Select2
        if ($el.length && !$el.hasClass('select2-hidden-accessible')) {
            console.log(`[Select2] Initializing ${selector}`);

            $el.select2({
                placeholder: 'Buscar y seleccionar categorías...',
                width: '100%',
                allowClear: true,
                closeOnSelect: false
            });

            // Sincronizar con Livewire cuando cambia la selección
            $el.on('change', function() {
                const values = $(this).val();
                console.log('Categorías seleccionadas:', values);

                // Enviar a Livewire usando el método estándar
                const component = $el.closest('[wire\\:id]');
                if (component.length) {
                    const componentId = component.attr('wire:id');
                    window.Livewire.find(componentId).set('categoriasSeleccionadas', values);
                }
            });

            // Restaurar selecciones previas si existen
            if (window.livewireCategoriasSeleccionadas) {
                $el.val(window.livewireCategoriasSeleccionadas).trigger('change');
            }
        }
    };

    // Escuchar eventos de Livewire para mantener el estado
    document.addEventListener('livewire:load', function() {
        initCategoriasSelect();
    });

    document.addEventListener('livewire:update', function() {
        // Guardar estado actual antes de actualizar DOM
        const currentValues = $('#categorias-select').val();
        window.livewireCategoriasSeleccionadas = currentValues;

        // Re-inicializar después de actualización
        setTimeout(initCategoriasSelect, 10);
    });

    // Inicializar al cargar
    initCategoriasSelect();
});
