// Dashboard Simple Fix - Solución garantizada
console.log('🔧 Dashboard Simple Fix cargado');

// Variables globales
let currentView = 'general';

// Función principal para cambiar vistas
function cambiarVista(targetView) {
    console.log('🎯 Cambiando a vista:', targetView);

    try {
        // 1. Actualizar pestañas
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });

        // 2. Activar pestaña correcta
        const targetTab = document.querySelector(`[wire\\:click\\.prevent*="${targetView}"]`);
        if (targetTab) {
            targetTab.classList.add('active');
        }

        // 3. Cambiar contenido
        mostrarVista(targetView);

        // 4. Actualizar variable global
        currentView = targetView;

        console.log('✅ Vista cambiada exitosamente a:', targetView);

    } catch (error) {
        console.error('❌ Error cambiando vista:', error);
    }
}

// Función para mostrar/ocultar vistas
function mostrarVista(targetView) {
    console.log('👁️ Mostrando vista:', targetView);

    // Mapeo simple de vistas
    const vistas = {
        'general': 0,
        'poi': 1,
        'innovacion': 2,
        'transferencia': 3,
        'pi': 4
    };

    // Buscar todos los contenedores de vista
    const containers = document.querySelectorAll('div').forEach((div, index) => {
        // Buscar divs que contengan elementos de vista
        const hasViewContent = div.querySelector('.kpi-card, .mini-stat-card, .info-box, .counter-card, .stat-card-gradient');

        if (hasViewContent) {
            // Verificar si es un contenedor principal
            const isMainContainer = !div.closest('.kpi-card, .mini-stat-card, .info-box, .counter-card, .stat-card-gradient');

            if (isMainContainer) {
                // Determinar qué vista es basándose en el contenido
                let vistaDetectada = detectarTipoVista(div);

                if (vistaDetectada === targetView) {
                    div.classList.remove('d-none');
                    div.style.display = 'block';
                    console.log(`✅ Mostrando contenedor de vista: ${vistaDetectada}`);
                } else {
                    div.classList.add('d-none');
                    div.style.display = 'none';
                }
            }
        }
    });
}

// Función para detectar el tipo de vista basándose en el contenido
function detectarTipoVista(container) {
    if (container.querySelector('.kpi-card')) return 'general';
    if (container.querySelector('.mini-stat-card')) return 'poi';
    if (container.querySelector('.stat-card-gradient')) return 'innovacion';
    if (container.querySelector('.info-box')) return 'transferencia';
    if (container.querySelector('.counter-card')) return 'pi';
    return 'unknown';
}

// Inicialización cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando Dashboard Simple Fix');

    // Agregar event listeners a todas las pestañas
    document.querySelectorAll('.nav-link[wire\\:click\\.prevent]').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            console.log('🖱️ Click interceptado en:', this.textContent.trim());

            // Extraer vista del atributo
            const wireClick = this.getAttribute('wire:click.prevent');
            const match = wireClick.match(/cambiarVista\('(.+?)'\)/);

            if (match && match[1]) {
                cambiarVista(match[1]);
            }
        });
    });

    console.log('✅ Event listeners agregados a las pestañas');
});

// Funciones globales para testing
window.cambiarVista = cambiarVista;
window.testVista = function(vista) {
    console.log('🧪 Probando vista:', vista);
    cambiarVista(vista);
};

console.log('✅ Dashboard Simple Fix cargado completamente');
