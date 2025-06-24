// Mostrar/ocultar campos dinámicos usando Bootstrap d-none (sin animaciones)
function setRequiredGroup(group, required) {
    Array.from(group.querySelectorAll('input, select')).forEach(function(el) {
        if (required) {
            el.setAttribute('required', 'required');
        } else {
            el.removeAttribute('required');
        }
    });
}

function limpiarErroresCampos() {
    document.querySelectorAll('.is-invalid').forEach(function(el) {
        el.classList.remove('is-invalid');
    });
}

if (document.getElementById('tipo_persona_rapido')) {
    const grupoEscuela = document.getElementById('grupo-escuela-facultad');
    const grupoDependencia = document.getElementById('grupo-dependencia');
    const grupoExterno = document.getElementById('grupo-externo');

    function ocultarTodos() {
        grupoEscuela.classList.add('d-none'); setRequiredGroup(grupoEscuela, false);
        grupoDependencia.classList.add('d-none'); setRequiredGroup(grupoDependencia, false);
        grupoExterno.classList.add('d-none'); setRequiredGroup(grupoExterno, false);
    }

    document.getElementById('tipo_persona_rapido').addEventListener('change', function() {
        let tipo = this.value;
        ocultarTodos();
        if (tipo === '1' || tipo === '2') {
            grupoEscuela.classList.remove('d-none'); setRequiredGroup(grupoEscuela, true);
        } else if (tipo === '3') {
            grupoDependencia.classList.remove('d-none'); setRequiredGroup(grupoDependencia, true);
        } else if (tipo === '4') {
            grupoExterno.classList.remove('d-none'); setRequiredGroup(grupoExterno, true);
        }
    });
    // Trigger on load
    document.getElementById('tipo_persona_rapido').dispatchEvent(new Event('change'));

    // Validación visual al guardar
    const form = document.getElementById('formRegistroRapido');
    if(form) {
        form.addEventListener('submit', function(e) {
            limpiarErroresCampos();
            let tipo = document.getElementById('tipo_persona_rapido').value;
            let error = false;
            if ((tipo === '1' || tipo === '2')) {
                ['id_facultad_rapido','id_escuela_rapido'].forEach(function(id) {
                    let el = document.getElementById(id);
                    if (el && !el.value) { el.classList.add('is-invalid'); error = true; }
                });
            }
            if (tipo === '3') {
                ['id_oficina_rapido','id_cargo_rapido'].forEach(function(id) {
                    let el = document.getElementById(id);
                    if (el && !el.value) { el.classList.add('is-invalid'); error = true; }
                });
            }
            if (tipo === '4') {
                ['institucion_rapido','cargo_rapido'].forEach(function(id) {
                    let el = document.getElementById(id);
                    if (el && !el.value) { el.classList.add('is-invalid'); error = true; }
                });
            }
            if(error) {
                e.preventDefault();
                alert('Por favor complete todos los campos obligatorios para este tipo de persona.');
            }
        });
    }
}
        if (tipo === '1' || tipo === '2') {
            fadeIn(grupoEscuela); setRequiredGroup(grupoEscuela, true);
        } else if (tipo === '3') {
            fadeIn(grupoDependencia); setRequiredGroup(grupoDependencia, true);
        } else if (tipo === '4') {
            fadeIn(grupoExterno); setRequiredGroup(grupoExterno, true);
        }
    });
    // Trigger on load
    document.getElementById('tipo_persona_rapido').dispatchEvent(new Event('change'));

    // Validación visual al guardar
    const form = document.getElementById('formRegistroRapido');
    if(form) {
        form.addEventListener('submit', function(e) {
            limpiarErroresCampos();
            let tipo = document.getElementById('tipo_persona_rapido').value;
            let error = false;
            if ((tipo === '1' || tipo === '2')) {
                ['id_facultad_rapido','id_escuela_rapido'].forEach(function(id) {
                    let el = document.getElementById(id);
                    if (el && !el.value) { el.classList.add('is-invalid'); error = true; }
                });
            }
            if (tipo === '3') {
                ['id_oficina_rapido','id_cargo_rapido'].forEach(function(id) {
                    let el = document.getElementById(id);
                    if (el && !el.value) { el.classList.add('is-invalid'); error = true; }
                });
            }
            if (tipo === '4') {
                ['institucion_rapido','cargo_rapido'].forEach(function(id) {
                    let el = document.getElementById(id);
                    if (el && !el.value) { el.classList.add('is-invalid'); error = true; }
                });
            }
            if(error) {
                e.preventDefault();
                alert('Por favor complete todos los campos obligatorios para este tipo de persona.');
            }
        });
    }
}
