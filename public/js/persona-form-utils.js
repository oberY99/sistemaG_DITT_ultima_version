// Archivo: public/js/persona-form-utils.js
// Funciones para manejo de formularios de personas

// Función para establecer campos requeridos en un grupo
function setRequiredGroup(group, required) {
    if (!group) return;
    
    Array.from(group.querySelectorAll('input, select')).forEach(function(el) {
        if (required) {
            el.setAttribute('required', 'required');
        } else {
            el.removeAttribute('required');
        }
    });
}

// Función para limpiar errores de validación visual
function limpiarErroresCampos() {
    document.querySelectorAll('.is-invalid').forEach(function(el) {
        el.classList.remove('is-invalid');
    });
}

// Función para mostrar elemento con efecto fade (opcional)
function fadeIn(element) {
    if (!element) return;
    element.classList.remove('d-none');
    element.style.opacity = '0';
    element.style.transition = 'opacity 0.3s ease';
    setTimeout(() => {
        element.style.opacity = '1';
    }, 10);
}

// Función para ocultar elemento con efecto fade (opcional)
function fadeOut(element) {
    if (!element) return;
    element.style.opacity = '0';
    setTimeout(() => {
        element.classList.add('d-none');
        element.style.opacity = '';
    }, 300);
}

// Inicialización del formulario de registro rápido
document.addEventListener('DOMContentLoaded', function() {
    const tipoPersonaSelect = document.getElementById('tipo_persona_rapido');
    
    if (!tipoPersonaSelect) {
        return; // No hay formulario de registro rápido en esta página
    }

    // Obtener elementos del DOM
    const grupoEscuela = document.getElementById('grupo-escuela-facultad');
    const grupoDependencia = document.getElementById('grupo-dependencia');
    const grupoExterno = document.getElementById('grupo-externo');

    // Verificar que existen los elementos
    if (!grupoEscuela || !grupoDependencia || !grupoExterno) {
        console.warn('Algunos elementos del formulario no fueron encontrados');
        return;
    }

    // Función para ocultar todos los grupos
    function ocultarTodos() {
        grupoEscuela.classList.add('d-none');
        setRequiredGroup(grupoEscuela, false);
        
        grupoDependencia.classList.add('d-none');
        setRequiredGroup(grupoDependencia, false);
        
        grupoExterno.classList.add('d-none');
        setRequiredGroup(grupoExterno, false);
    }

    // Manejar cambio de tipo de persona
    tipoPersonaSelect.addEventListener('change', function() {
        const tipo = this.value;
        
        // Ocultar todos primero
        ocultarTodos();
        
        // Mostrar el grupo correspondiente
        if (tipo === '1' || tipo === '2') {
            // Estudiante o Docente
            grupoEscuela.classList.remove('d-none');
            setRequiredGroup(grupoEscuela, true);
        } else if (tipo === '3') {
            // Administrativo
            grupoDependencia.classList.remove('d-none');
            setRequiredGroup(grupoDependencia, true);
        } else if (tipo === '4') {
            // Externo
            grupoExterno.classList.remove('d-none');
            setRequiredGroup(grupoExterno, true);
        }
    });

    // Disparar evento al cargar la página
    tipoPersonaSelect.dispatchEvent(new Event('change'));

    // Validación del formulario
    const form = document.getElementById('formRegistroRapido');
    if (form) {
        form.addEventListener('submit', function(e) {
            limpiarErroresCampos();
            
            const tipo = tipoPersonaSelect.value;
            let error = false;
            
            // Validar campos según tipo de persona
            if (tipo === '1' || tipo === '2') {
                // Estudiante o Docente - validar escuela y facultad
                ['id_facultad_rapido', 'id_escuela_rapido'].forEach(function(id) {
                    const el = document.getElementById(id);
                    if (el && !el.value) {
                        el.classList.add('is-invalid');
                        error = true;
                    }
                });
            } else if (tipo === '3') {
                // Administrativo - validar oficina y cargo
                ['id_oficina_rapido', 'id_cargo_rapido'].forEach(function(id) {
                    const el = document.getElementById(id);
                    if (el && !el.value) {
                        el.classList.add('is-invalid');
                        error = true;
                    }
                });
            } else if (tipo === '4') {
                // Externo - validar institución y cargo
                ['institucion_rapido', 'cargo_rapido'].forEach(function(id) {
                    const el = document.getElementById(id);
                    if (el && !el.value) {
                        el.classList.add('is-invalid');
                        error = true;
                    }
                });
            }
            
            // Si hay errores, prevenir envío
            if (error) {
                e.preventDefault();
                
                // Mostrar alerta más amigable
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos incompletos',
                        text: 'Por favor complete todos los campos obligatorios para este tipo de persona.',
                        confirmButtonText: 'Entendido'
                    });
                } else {
                    alert('Por favor complete todos los campos obligatorios para este tipo de persona.');
                }
            }
        });
    }
});

// Función adicional para validar un campo específico
function validarCampo(campoId, esRequerido = true) {
    const campo = document.getElementById(campoId);
    if (!campo) return true;
    
    campo.classList.remove('is-invalid');
    
    if (esRequerido && !campo.value.trim()) {
        campo.classList.add('is-invalid');
        return false;
    }
    
    return true;
}

// Exportar funciones para uso global (opcional)
window.PersonaFormUtils = {
    setRequiredGroup: setRequiredGroup,
    limpiarErroresCampos: limpiarErroresCampos,
    validarCampo: validarCampo,
    fadeIn: fadeIn,
    fadeOut: fadeOut
};