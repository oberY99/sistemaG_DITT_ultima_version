<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evidencia de Vinculación - Sistema de Innovación</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('images/inicio/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/inicio/logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/inicio/logo.png') }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Hoja de estilos central de Vinculación -->
    <link rel="stylesheet" href="{{ asset('css/vinculacion.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>

<style>
        /* PEGA AQUÍ LA ANIMACIÓN QUE ELIJAS DEL ARTIFACT ANTERIOR */

        /* Ejemplo con "efecto diamante" (recomendado): */
        .logo-ditt-diamante {
            width: 32px;
            height: 32px;
            margin-right: 10px;
            vertical-align: middle;
            border-radius: 6px;
            animation: efectoDiamante 4s ease-in-out infinite;
            transition: all 0.3s ease;
            position: relative;
        }

        @keyframes efectoDiamante {
            0%, 100% {
                transform: scale(1) rotate(0deg);
                box-shadow:
                    0 2px 8px rgba(0,0,0,0.1),
                    0 0 0 0 rgba(37, 99, 235, 0);
                filter: brightness(1);
            }
            25% {
                transform: scale(1.05) rotate(5deg);
                box-shadow:
                    0 4px 12px rgba(37, 99, 235, 0.2),
                    0 0 0 2px rgba(37, 99, 235, 0.1);
                filter: brightness(1.1);
            }
            50% {
                transform: scale(1.1) rotate(0deg);
                box-shadow:
                    0 6px 20px rgba(37, 99, 235, 0.3),
                    0 0 0 4px rgba(255, 215, 0, 0.2);
                filter: brightness(1.2) drop-shadow(0 0 6px rgba(255, 215, 0, 0.5));
            }
            75% {
                transform: scale(1.05) rotate(-5deg);
                box-shadow:
                    0 4px 12px rgba(37, 99, 235, 0.2),
                    0 0 0 2px rgba(37, 99, 235, 0.1);
                filter: brightness(1.1);
            }
        }
</style>
<body>
    <div class="container">
    <div class="header">
        <h1>
             <img src="{{ asset('images/inicio/logo.png') }}"
             alt="Logo DITT"
             class="logo-ditt-diamante">
            VINCULACIÓN - EVIDENCIA DE LAS CUATRO HÉLICES PARA EL DESARROLLO REGIONAL
        </h1>
        <p>PLAN DE DESARROLLO CONCERTADO 2033 - ODS 2030</p>
        <p><strong>EVIDENCIA DE VINCULACIÓN</strong></p>
    </div>

        <div class="form-container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul style="margin: 10px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Información del proyecto -->
            <div class="card-info">
                <h3><i class="fas fa-project-diagram"></i> Información del Proyecto</h3>
                <p><strong>Código:</strong> {{ $proyecto->codigo ?? 'N/A' }}</p>
                <p><strong>Título:</strong> {{ $proyecto->titulo ?? 'N/A' }}</p>
                <p><strong>Escuela:</strong> {{ $proyecto->escuela->nombre ?? 'N/A' }}</p>
                <p><strong>ID Proyecto:</strong> {{ $proyecto->id_proyecto }}</p>
            </div>

            <form method="POST" action="{{ route('vinculacion.store', $proyecto->id_proyecto) }}" id="vinculacionForm">
                @csrf

                <!-- Campo hidden para el ID del proyecto -->
                <input type="hidden" name="proyecto_id" value="{{ $proyecto->id_proyecto }}">

                <!-- Vinculación con Objetivos -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-target"></i> Vinculación con Objetivos de Desarrollo
                    </div>

                    <div class="form-grid" style="display: flex; gap: 24px; align-items: flex-end; flex-wrap: wrap;">
    <div class="form-group" style="flex: 1 1 300px; min-width: 260px;">
        <label for="oer_vinculado">
            OER vinculado <span class="required">*</span>
            <i class="fas fa-info-circle" title="Seleccione el OER principal. Al seleccionar, se filtrarán las AER disponibles."></i>
        </label>
        <select id="oer_vinculado" class="form-control">
            <option value="">Seleccione un OER</option>
            @foreach($oers as $oer)
    <option value="{{ $oer->id_oer }}" data-codigo="{{ $oer->codigo ?? '' }}" data-nombre="{{ $oer->nombre ?? '' }}" data-descripcion="{{ $oer->descripcion ?? '' }}">
        {{ $oer->codigo ?? '' }}@if($oer->codigo && $oer->nombre) - @endif{{ $oer->nombre ?? '' }}@if($oer->descripcion) - {{ $oer->descripcion }}@endif
    </option>
@endforeach
        </select>
    </div>
    <div class="form-group" style="flex: 2 1 400px; min-width: 320px;">
        <label for="aer_vinculada">
            AER vinculada <span class="required">*</span>
            <i class="fas fa-info-circle" title="Seleccione una o varias AER relacionadas. La lista depende del OER seleccionado."></i>
        </label>
        <select id="aer_vinculada" class="form-control" name="aer_vinculada[]" multiple style="width:100%">
    <!-- Opciones serán llenadas por JS, pero deben tener data-codigo y data-nombre -->
</select>
        <small class="form-text text-muted">Puedes buscar y seleccionar varias AER relacionadas al OER.</small>
    </div>
</div>
<div class="d-flex" style="margin-top:14px;margin-bottom:10px;">
    <button type="button" class="btn btn-primary" id="btnAgregarOerAer"><i class="fas fa-plus"></i> Agregar</button>
</div>
<div id="listaOerAer" style="margin-bottom:16px;"></div>
<div id="hiddenInputsOerAer"></div>

<!-- ODS vinculado (igual que AER)  ahora puedes analizar como debo de guardar mis datos lo de vinculacion . .. ... -->
<div class="form-grid" style="display: flex; gap: 24px; align-items: flex-end; flex-wrap: wrap; margin-top:22px;">
    <div class="form-group" style="flex: 2 1 400px; min-width: 320px;">
        <label for="ods_vinculado">
            ODS vinculado <span class="required">*</span>
            <i class="fas fa-info-circle" title="Seleccione uno o varios ODS vinculados al proyecto."></i>
        </label>
        <select id="ods_vinculado" name="ods_vinculado[]" class="form-control" multiple style="width:100%">
    <option></option>
    @foreach($ods as $odsItem)
        <option value="{{ $odsItem->id_ods }}">{{ $odsItem->nombre }}@if($odsItem->descripcion) - {{ $odsItem->descripcion }}@endif</option>
    @endforeach
</select>
        <small class="form-text text-muted">Puedes buscar y seleccionar varios ODS relacionados al proyecto.</small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- GLOBAL STATE & CONFIG ---
    window.vinculaciones = []; // OER-AER
    window.odsSeleccionados = [];
    window.instituciones = {
        privada: [],
        publica: [],
        ong: []
    };
    const allAers = @json($aers);
    console.log(allAers);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const proyectoId = '{{ $proyecto->id_proyecto }}';

    // --- RENDER FUNCTIONS ---
    function renderResumenOerAer() {
        const container = document.getElementById('listaOerAer');
        if (!container) return;
        container.innerHTML = '';
        if (window.vinculaciones.length === 0) {
            container.innerHTML = '<p class="text-muted" style="padding: 10px;">No hay vinculaciones OER-AER agregadas.</p>';
            return;
        }
        window.vinculaciones.forEach((v, index) => {
            console.log('Renderizando AERs para tarjeta:', JSON.stringify(v.aers, null, 2));
            const aersHtml = v.aers
                .filter(a => a.codigo) // Nos aseguramos que al menos el código exista
                .map(a => `
                    <div class="aer-item d-flex align-items-center mb-1">
                        <span class="badge badge-info mr-2">${a.codigo}</span>
                        <small class="text-muted">${a.nombre || 'Sin descripción'}</small>
                    </div>
                `)
                .join('');
            container.innerHTML += `
                <div class="card mb-2 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center p-2">
                        <div>
                            <h6 class="mb-1">${v.oer_codigo || 'OER Desconocido'} - ${v.oer_nombre || 'Sin nombre'}</h6>
                            <div class="d-flex flex-wrap">${aersHtml || '<small class="text-muted">No se han vinculado AERs</small>'}</div>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm btn-eliminar-oer" data-index="${index}"><i class="fas fa-trash-alt"></i></button>
                    </div>
                </div>`;
        });
    }

    function renderResumenOds() {
        // This function is called, but the summary container is not in the provided HTML.
        // If a container with id="resumenOds" exists, this will populate it.
        const container = document.getElementById('resumenOds');
        if (!container) return;
        container.innerHTML = '';
        if (window.odsSeleccionados.length === 0) {
            container.innerHTML = '<p class="text-muted">No hay ODS seleccionados.</p>';
            return;
        }
        const odsHtml = window.odsSeleccionados.map(ods => `<span class="badge badge-success mr-1">${ods.nombre}</span>`).join(' ');
        container.innerHTML = `<div class="p-2">${odsHtml}</div>`;
    }

    function renderListaInstituciones(tipo) {
        const capTipo = tipo.charAt(0).toUpperCase() + tipo.slice(1);
        const container = document.getElementById(`listaInstituciones${capTipo}`);
        const arrayGlobal = window.instituciones[tipo];
        if (!container) return;
        container.innerHTML = '';
        arrayGlobal.forEach((inst, index) => {
            container.innerHTML += `
                <div class="card institucion-card mb-2 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">${inst.nombre_institucion}</h6>
                            <small class="text-muted">${inst.nombre_representante} (Cargo: ${inst.cargo_representante || 'N/A'})</small>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm btn-eliminar-institucion" data-tipo="${tipo}" data-index="${index}"><i class="fas fa-trash-alt"></i></button>
                    </div>
                </div>`;
        });
    }

    // --- INITIALIZATION ---
    $('#oer_vinculado').select2({ placeholder: 'Seleccione un OER', width: '100%', allowClear: true });
    $('#aer_vinculada').select2({ placeholder: 'Seleccione AER(s)', width: '100%', allowClear: true, multiple: true });
    $('#ods_vinculado').select2({ placeholder: 'Seleccione ODS', width: '100%', allowClear: true, multiple: true });

    // --- EVENT LISTENERS ---
    // OER/AER
    $('#oer_vinculado').on('change', function() {
        const oerId = $(this).val();
        const aerSelect = $('#aer_vinculada');
        aerSelect.empty();
        if (oerId) {
            const filteredAers = allAers.filter(aer => String(aer.oer_id) === String(oerId));
            filteredAers.forEach(aer => {
                let text = aer.descripcion || aer.nombre || 'AER Desconocido'; // Usar descripcion para el texto
                let value = aer.id_aer; // Usamos el ID de entero para el valor, que es lo que espera la validación
                let option = new Option(text, value);
                option.dataset.codigo = aer.nombre;      // Guardar el código (AER.XX.XX)
                option.dataset.nombre = aer.descripcion || aer.nombre; // Guardar la descripción
                aerSelect.append(option);
            });
        }
        aerSelect.trigger('change');
    });

    $('#btnAgregarOerAer').on('click', function() {
        const oerId = $('#oer_vinculado').val();
        const oerOption = $('#oer_vinculado').find('option:selected');
        const aerIds = $('#aer_vinculada').val();

        if (!oerId || !aerIds || aerIds.length === 0) {
            alert('Debe seleccionar un OER y al menos un AER.');
            return;
        }
        if (window.vinculaciones.some(v => v.id_oer === oerId)) {
            alert('Este OER ya ha sido agregado. Puede eliminarlo para agregar una nueva combinación.');
            return;
        }

        const oerText = oerOption.text();
        const [oerCodigo, ...oerNombreParts] = oerText.split(' - ');
        const oerNombre = oerNombreParts.join(' - ');

        const aersData = aerIds.map(id => {
            const aerOption = $('#aer_vinculada').find(`option[value="${id}"]`);
            // Prioritize data attributes from the option, then fallback to allAers (which might be incomplete)
            const aerNombre = aerOption.data('nombre') || allAers.find(a => String(a.id_aer) === String(id))?.nombre;
            const aerCodigo = aerOption.data('codigo') || allAers.find(a => String(a.id_aer) === String(id))?.codigo;
            return { id_aer: id, nombre: aerNombre, codigo: aerCodigo };
        });

        window.vinculaciones.push({ id_oer: oerId, nombre: oerNombre, codigo: oerCodigo, aers: aersData });
        renderResumenOerAer();
        $('#oer_vinculado').val(null).trigger('change');
    });

    $('#listaOerAer').on('click', '.btn-eliminar-oer', function() {
        const index = $(this).data('index');
        window.vinculaciones.splice(index, 1);
        renderResumenOerAer();
    });

    // ODS
    $('#ods_vinculado').on('change', function() {
        window.odsSeleccionados = $(this).select2('data').map(item => ({ id: item.id, nombre: item.text }));
        renderResumenOds();
    });

    // Institutions
    ['privada', 'publica', 'ong'].forEach(tipo => {
        const capTipo = tipo.charAt(0).toUpperCase() + tipo.slice(1);

        $(`#agregarInstitucion${capTipo}`).on('click', function() {
            const nombreEl = $(`#institucion_${tipo}`);
            const dniRepEl = $(`#dni_representante_${tipo}`);
            const nombreRepEl = $(`#nombre_representante_${tipo}`);
            const idRepEl = $(`#id_persona_representante_${tipo}`);
            const cargoRepEl = $(`#cargo_representante_${tipo}`);

            if (!nombreEl.val().trim()) return;
            if (!dniRepEl.val().trim() || !nombreRepEl.val().trim()) {
                alert('Por favor, busque y seleccione un representante.');
                return;
            }
            window.instituciones[tipo].push({
                tipo: tipo === 'ong' ? 'sin_fines_lucro' : tipo,
                nombre_institucion: nombreEl.val().trim(),
                id_representante: idRepEl.val(),
                dni_representante: dniRepEl.val().trim(),
                nombre_representante: nombreRepEl.val().trim(),
                cargo_representante: cargoRepEl ? cargoRepEl.val().trim() : '',
            });
            renderListaInstituciones(tipo);
            [nombreEl, dniRepEl, nombreRepEl, idRepEl, cargoRepEl].forEach(el => { if(el) el.val('') });
        });

        $(`#listaInstituciones${capTipo}`).on('click', '.btn-eliminar-institucion', function() {
            const index = $(this).data('index');
            const tipoBtn = $(this).data('tipo');
            window.instituciones[tipoBtn].splice(index, 1);
            renderListaInstituciones(tipoBtn);
        });

        $(`#buscarDniBtn${capTipo}`).on('click', async function() {
            const dniEl = $(`#dni_representante_${tipo}`);
            const dni = dniEl.val();
            const messageEl = $(`#dniMessage${capTipo}`);
            if (dni.length !== 8) {
                messageEl.html('<span class="text-danger">El DNI debe tener 8 dígitos.</span>');
                return;
            }
            messageEl.html('<span class="text-info">Buscando...</span>');
            try {
                const response = await fetch(`/api/persona/buscar/${dni}`);
                const data = await response.json();
                if (data.success) {
                    $(`#nombre_representante_${tipo}`).val(data.persona.nombre_completo);
                    $(`#id_persona_representante_${tipo}`).val(data.persona.id_persona);
                    messageEl.html(`<span class="text-success">Representante encontrado: ${data.persona.nombre_completo}</span>`);
                    $(`#btnAgregarPersona${capTipo}`).hide();
                } else {
                    messageEl.html(`<span class="text-warning">${data.message}. Puede registrarlo usando el botón (+).</span>`);
                    $(`#btnAgregarPersona${capTipo}`).show();
                    // Abrir modal automáticamente si así lo deseas:
                    // safeShowModalRegistroRapidoVinc(dni, `nombre_representante_${tipo}`, `id_persona_representante_${tipo}`);
                }
            } catch (error) {
                messageEl.html('<span class="text-danger">Error en la búsqueda. Intente de nuevo.</span>');
                $(`#btnAgregarPersona${capTipo}`).show();
            }
        });

        // Botón (+) para abrir el modal de registro rápido
    });

    // Form Submission
    $('#vinculacionForm').on('submit', async function(e) {
        e.preventDefault();
        const submitBtn = $('#btnGuardarVinculacion');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

        const oerData = window.vinculaciones.map(v => ({ id_oer: v.id_oer, aer: v.aers.map(a => a.id_aer) }));
        const odsData = window.odsSeleccionados.map(ods => ods.id);
        const institucionesData = [...window.instituciones.privada, ...window.instituciones.publica, ...window.instituciones.ong];

        if (oerData.length === 0) {
            alert('Debe agregar al menos una vinculación OER-AER.');
            submitBtn.prop('disabled', false).html('Guardar Vinculación');
            return;
        }
        if (odsData.length === 0) {
            alert('Debe seleccionar al menos un ODS.');
            submitBtn.prop('disabled', false).html('Guardar Vinculación');
            return;
        }
        if (institucionesData.length === 0) {
            alert('Debe agregar al menos una institución colaboradora.');
            submitBtn.prop('disabled', false).html('Guardar Vinculación');
            return;
        }

        const formData = new FormData();
        formData.append('proyecto_id', proyectoId);
        oerData.forEach((oer, i) => {
            formData.append(`oer[${i}][id_oer]`, oer.id_oer);
            oer.aer.forEach((aerId, j) => formData.append(`oer[${i}][aer][${j}]`, aerId));
        });
        odsData.forEach((id, i) => formData.append(`ods[${i}]`, id));
        institucionesData.forEach((inst, i) => {
            Object.keys(inst).forEach(key => formData.append(`instituciones[${i}][${key}]`, inst[key]));
        });

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const result = await response.json();
            if (!response.ok) {
                const errorMessages = Object.values(result.errors || { 'error': [result.message] }).flat().join('\n');
                alert(`Error de validación:\n${errorMessages}`);
            } else {
                alert('Vinculación guardada con éxito.');
                window.location.href = result.redirect || '{{ route("proyectos.index") }}';
            }
        } catch (error) {
            alert('Ocurrió un error inesperado al guardar el formulario.');
            console.error(error);
        } finally {
            submitBtn.prop('disabled', false).html('Guardar Vinculación');
        }
    });
});
</script>

                </div>
            </div>

                <style>
.institucion-form-block { padding: 48px 44px 36px 44px !important; border-radius: 20px !important; box-shadow: 0 6px 32px rgba(37, 99, 235, 0.13) !important; margin-bottom: 44px !important; }
.institucion-form-block .form-label { font-weight: 500; margin-bottom: 8px; color: #374151; font-size: 0.95em; }
.institucion-form-block .form-label .text-danger { font-size: 1em; color: #ef4444; }
.institucion-form-block .form-control {
    margin-bottom: 22px !important; /* Default margin for standalone controls */
    font-size: 1.05em;
    padding: .75rem 1rem;
    border-radius: .75rem; /* 12px */
    box-shadow: 0 1px 3px 0 rgba(0,0,0,.07), 0 1px 2px 0 rgba(0,0,0,.03);
    border: 1px solid #d1d5db;
}
/* Override margin for form-controls within an input-group */
.institucion-form-block .input-group .form-control {
    margin-bottom: 0 !important;
    /* Bootstrap handles border-radius for input-group children, but we ensure our custom radius is respected if needed */
}
.institucion-form-block .input-group .btn {
    font-size: 1.05em; /* Match input font-size */
    padding: .75rem 1.25rem; /* Match input padding */
}

/* General d-flex rule, ensure it's not overly broad */
.institucion-form-block .d-flex:not(.input-group) { /* Avoid affecting input-group's d-flex */
    gap: 18px !important;
    margin-bottom: 22px !important;
}

.institucion-form-block button.w-100.btn-primary { /* Specific to the main 'Add' button */
    margin-top: 22px !important;
    margin-bottom: 8px !important;
    padding: 0.7em 2.2em 0.7em 1.6em !important;
    font-size: 1.1em !important;
    border-radius: .75rem; /* 12px */
}

@media (max-width: 600px) {
  .institucion-form-block { padding: 28px 5vw 20px 5vw !important; }
  .institucion-form-block .form-control,
  .institucion-form-block .input-group .form-control,
  .institucion-form-block .input-group .btn {
    font-size: 1em;
  }
  .institucion-form-block .form-label { font-size: 0.9em; }
}
</style>

<!-- Instituciones Públicas -->
<div class="form-section">
    <div class="section-title" style="margin-bottom: 28px;">
        <i class="fas fa-university"></i> Instituciones Públicas Colaboradoras
    </div>
    <div class="institucion-form-block" style="max-width: 650px; margin: 0 auto 32px auto; background: #fff; border-radius: 18px; box-shadow: 0 4px 24px rgba(37, 99, 235, 0.13); padding: 32px 36px 24px 36px; border: 1.5px solid #e0e7ff;">
        <h4 style="font-weight:700;margin-bottom:22px;color:#2563eb;letter-spacing:-0.5px;"><i class="fas fa-plus-circle"></i> Agregar Institución Pública Colaboradora</h4>
        <div class="row" style="gap: 0;">
            <div class="col-12 mb-2">
                <input type="text" id="institucion_publica" class="form-control input-lg" placeholder="Nombre de la institución pública" required style="width:100%;max-width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);" />
                <div id="errorNombreInstitucionPublica" class="invalid-feedback" style="display:none;color:#ef4444;font-size:0.97em;margin-top:4px;"></div>
            </div>
            <div class="col-12 mb-2">
                <input type="text" id="nombre_representante_publica" class="form-control input-lg" placeholder="Nombre del representante (opcional)" style="width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);background:#f8fafc;" />
            </div>
            <div class="col-12 mb-2">
                <input type="text" id="dni_representante_publica" class="form-control input-lg" placeholder="DNI del representante (opcional)" maxlength="12" style="width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);" />
            </div>
            <div class="col-12 mb-3">
                <input type="text" id="cargo_representante_publica" class="form-control input-lg" placeholder="Cargo del representante (opcional)" style="width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);" />
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    <button type="button" class="btn btn-primary btn-lg institucion-form-block-button" id="agregarInstitucionPublica">
                        <i class="fas fa-plus"></i> Agregar Institución
                    </button>
                </div>
            </div>
        </div>
        <small class="form-text text-muted mt-3" style="color:#64748b;font-size:0.97em;">Agrega una o varias instituciones públicas colaboradoras. Solo el nombre de la institución es obligatorio. Los demás campos son opcionales.</small>
    </div>
</div>

<!-- Instituciones Sin Fines de Lucro / ONG -->
<div class="form-section">
    <div class="section-title" style="margin-bottom: 28px;">
        <i class="fas fa-hands-helping"></i> Instituciones Sin Fines de Lucro / ONG aqui
    </div>
    <div class="institucion-form-block" style="max-width: 650px; margin: 0 auto 32px auto; background: #fff; border-radius: 18px; box-shadow: 0 4px 24px rgba(37, 99, 235, 0.13); padding: 32px 36px 24px 36px; border: 1.5px solid #e0e7ff;">
        <h4 style="font-weight:700;margin-bottom:22px;color:#2563eb;letter-spacing:-0.5px;"><i class="fas fa-plus-circle"></i> Agregar Institución Sin Fines de Lucro / ONG</h4>
        <div class="row" style="gap: 0;">
            <div class="col-12 mb-2">
                <input type="text" id="institucion_ong" class="form-control input-lg" placeholder="Nombre de la institución sin fines de lucro / ONG" required style="width:100%;max-width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);" />
                <div id="errorNombreInstitucionOng" class="invalid-feedback" style="display:none;color:#ef4444;font-size:0.97em;margin-top:4px;"></div>
            </div>
            <div class="col-12 mb-2">
                <input type="text" id="nombre_representante_ong" class="form-control input-lg" placeholder="Nombre del representante (opcional)" style="width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);background:#f8fafc;" />
            </div>
            <div class="col-12 mb-2">
                <input type="text" id="dni_representante_ong" class="form-control input-lg" placeholder="DNI del representante (opcional)" maxlength="12" style="width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);" />
            </div>
            <div class="col-12 mb-3">
                <input type="text" id="cargo_representante_ong" class="form-control input-lg" placeholder="Cargo del representante (opcional)" style="width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);" />
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    <button type="button" class="btn btn-primary btn-lg institucion-form-block-button" id="agregarInstitucionOng">
                        <i class="fas fa-plus"></i> Agregar Institución
                    </button>
                </div>
            </div>
        </div>
        <small class="form-text text-muted mt-3" style="color:#64748b;font-size:0.97em;">Agrega una o varias instituciones sin fines de lucro u ONG colaboradoras. Solo el nombre de la institución es obligatorio. Los demás campos son opcionales.</small>
    </div>
</div>
    <hr style="margin: 36px 0 24px 0; border: none; border-top: 2px solid #e3e7ef;">
                    <h5 style="font-weight:600;color:#2563eb;margin-bottom:18px;"><i class="fas fa-list"></i> Instituciones Agregadas</h5>
                    <div id="listaInstitucionesPrivada" style="margin-bottom:16px;">
                        <!-- Aquí se agregan dinámicamente las tarjetas de instituciones -->
                    </div>
                    <!-- Campos ocultos para enviar al backend -->
                    <div id="hiddenInputsInstitucionesPrivada"></div>
                </div>

                <div class="form-section">
    <div class="section-title" style="margin-bottom: 28px;">
        <i class="fas fa-building"></i> Instituciones Colaboradoras
    </div>
    <div class="institucion-form-block" style="max-width: 650px; margin: 0 auto 32px auto; background: #fff; border-radius: 18px; box-shadow: 0 4px 24px rgba(37, 99, 235, 0.13); padding: 32px 36px 24px 36px; border: 1.5px solid #e0e7ff;">
        <h4 style="font-weight:700;margin-bottom:22px;color:#2563eb;"><i class="fas fa-plus-circle"></i> Agregar Institución Colaboradora</h4>
        <div class="row" style="gap: 0;">
            <div class="col-12 mb-2">
                <label for="tipo_institucion" class="form-label">Tipo de Institución <span class="text-danger">*</span></label>
                <select id="tipo_institucion" class="form-control" style="border-radius: .75rem;">
                    <option value="">Seleccione un tipo</option>
                    <option value="publica">Pública</option>
                    <option value="privada">Privada</option>
                    <option value="sin_fines_lucro">Sin Fines de Lucro</option>
                </select>
            </div>
            <div class="col-12 mb-2">
                <label for="institucion_nombre" class="form-label">Nombre de la Institución <span class="text-danger">*</span></label>
                <input type="text" id="institucion_nombre" class="form-control" placeholder="Nombre de la institución" style="border-radius: .75rem;">
            </div>
            <div class="col-12 mb-2">
                <label for="nombre_representante" class="form-label">Nombre del Representante <span class="text-danger">*</span></label>
                <input type="text" id="nombre_representante" class="form-control" placeholder="Nombre del representante" style="border-radius: .75rem;">
            </div>
            <div class="col-12 mb-3">
                <label for="cargo_representante" class="form-label">Cargo del Representante (opcional)</label>
                <input type="text" id="cargo_representante" class="form-control" placeholder="Ej: Director, Coordinador, etc." style="border-radius: .75rem;">
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <button type="button" class="btn btn-primary" id="agregarInstitucion">
                    <i class="fas fa-plus"></i> Agregar Institución
                </button>
            </div>
        </div>
        <small class="form-text text-muted mt-3" style="color:#64748b;font-size:0.97em;">Agrega una o varias instituciones colaboradoras. El tipo, nombre de la institución y nombre del representante son obligatorios.</small>
    </div>
    <hr style="margin: 36px 0 24px 0; border: none; border-top: 2px solid #e3e7ef;">
    <h5 style="font-weight:600;color:#2563eb;margin-bottom:18px;"><i class="fas fa-list"></i> Instituciones Agregadas</h5>
    <div id="listaInstituciones" style="margin-bottom:16px;"></div>
</div>
<!-- FIN BLOQUE UNIFICADO DE INSTITUCIONES -->

<!-- (Eliminado: bloques antiguos de privada, pública, ONG) -->

<!-- CONTINÚA EL RESTO DEL FORMULARIO -->
            class="form-control"
            style="width: 120px; height: 38px; text-align: center; font-size: 1.08em; border-radius: 12px 0 0 12px;"
            maxlength="8"
            placeholder="DNI"
            id="dni_representante_publica"
            name="dni_representante_publica"
            aria-label="DNI del representante"
            aria-describedby="buscarDniBtnPublica">
        <button class="btn btn-light"
            type="button"
            id="buscarDniBtnPublica"
            style="height: 38px; width: 38px; border-radius: 0 12px 12px 0; display: flex; align-items: center; justify-content: center; padding: 0; border-color: #d1d5db;">
            <i class="fas fa-search"></i>
        </button>
        <button class="btn btn-outline-success ms-2" type="button" id="btnAgregarPersonaPublica" title="Registrar persona" style="height:38px;width:38px;display:none;align-items:center;justify-content:center;padding:0;border-radius:50%;"><i class="fas fa-user-plus"></i></button>
    </div>
</div>
<div class="col-12 mb-2" style="margin-top: 16px;">
    <input type="text" id="nombre_representante_publica" class="form-control input-lg" placeholder="Nombre del representante" readonly style="width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);background:#f8fafc;" />
    <input type="hidden" id="id_persona_representante_publica" name="id_persona_representante_publica">
</div>
<div class="col-12 mb-3">
    <label for="cargo_representante_publica" class="form-label" style="font-weight: 500; color: #4a5568;">Cargo del representante</label>
    <input type="text" id="cargo_representante_publica" name="cargo_representante_publica" class="form-control input-lg" placeholder="Ej: Decano, Director General, etc." style="width:100%;border-radius:12px;font-size:1.08em;padding:12px 16px;box-shadow:0 1px 6px rgba(37, 99, 235, 0.13);"/>
</div>

<div class="row mt-2">
    <div class="col-12">
        <div class="d-flex justify-content-center">
            <button type="button" class="btn btn-primary btn-lg institucion-form-block-button" id="agregarInstitucionPublica">
                <i class="fas fa-plus"></i> Agregar Institución
            </button>
        </div>
    </div>
</div>
    <small class="form-text text-muted mt-3" style="color:#64748b;font-size:0.97em;">Agrega una o varias instituciones públicas colaboradoras. Busca el DNI del representante antes de agregar.</small>
</div>
</div>
<hr style="margin: 36px 0 24px 0; border: none; border-top: 2px solid #e3e7ef;">
<h5 style="font-weight:600;color:#2563eb;margin-bottom:18px;"><i class="fas fa-list"></i> Instituciones Agregadas</h5>
<div id="listaInstitucionesPublica" style="margin-bottom:16px;">
    <!-- Aquí se agregan dinámicamente las tarjetas de instituciones -->
</div>
<!-- Campos ocultos para enviar al backend -->
<div id="hiddenInputsInstitucionesPublica"></div>
</div>

<!-- ONG: bloque independiente, igual que privadas y públicas -->


<!-- Resumen de lo que se va a guardar -->
<!--
<div class="card mt-4 mb-4">
    <div class="card-header bg-info text-white">
        <strong><i class="fas fa-list"></i> Resumen de lo que se guardará</strong>
    </div>
    <div class="card-body">
        <h5>OER y AER seleccionados:</h5>
        <ul id="resumenOerAer" class="mb-3"></ul>
        <h5>ODS seleccionados:</h5>
        <ul id="resumenOds"></ul>
    </div>
</div>-->


<div class="text-center mt-3">
    <div class="d-flex justify-content-center gap-2 flex-wrap button-group">
        <button type="submit" class="btn btn-primary" id="submitBtn">
            <i class="fas fa-save"></i>
            <span class="btn-text">{{ isset($vinculacionExistente) ? 'Actualizar Vinculación' : 'Guardar Vinculación' }}</span>
            <i class="fas fa-spinner fa-spin loading" id="loadingIcon"></i>
        </button>
        <a href="{{ route('proyecto.registro') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Registro de Proyecto
        </a>
    </div>
</div>

<script>
// Renderiza el resumen de OER/AER
function renderResumenOerAer() {
    const resumen = document.getElementById('resumenOerAer');
    resumen.innerHTML = '';
    if (!Array.isArray(window.vinculaciones) || vinculaciones.length === 0) {
        resumen.innerHTML = '<li style="color:#64748b;">No hay OER-AER agregados.</li>';
        return;
    }
    vinculaciones.forEach(function(item, idx) {
        let aerList = (item.aers || []).map(aer => aer.codigo && aer.nombre ? `${aer.codigo} - ${aer.nombre}` : (aer.nombre || aer.codigo || 'AER no especificado'));
        let li = document.createElement('li');
        li.innerHTML = `<strong>OER:</strong> ${item.oer_codigo || ''} - ${item.oer_nombre || ''} <br><strong>AER:</strong> ${aerList}`;
        resumen.appendChild(li);
    });
}

// Llama a renderResumenOerAer y renderResumenOds tras cada cambio
function agregarOerAer(oer, aers) {
    vinculaciones.push({oer_codigo: oer.codigo, oer_nombre: oer.nombre, aers});
    renderResumenOerAer();
}
function eliminarOerAer(idx) {
    vinculaciones.splice(idx,1);
    renderResumenOerAer();
}

// Al cargar, si hay tarjetas ya renderizadas, reconstruye vinculaciones
window.addEventListener('DOMContentLoaded', function() {
    if (typeof vinculaciones === 'undefined' || !Array.isArray(vinculaciones)) {
        window.vinculaciones = [];
    }
    if (typeof odsSeleccionados === 'undefined' || !Array.isArray(odsSeleccionados)) {
        window.odsSeleccionados = [];
    }
    const cards = document.querySelectorAll('#listaOerAer .oer-card');
    if (cards.length > 0 && vinculaciones.length === 0) {
        cards.forEach(card => {
            const oer_codigo = card.querySelector('.oer-badge')?.innerText || '';
            const oer_nombre = card.querySelector('.oer-desc')?.innerText || '';
            const aer_nodes = card.querySelectorAll('.aer-chip');
            let aers = [];
            aer_nodes.forEach(aerNode => {
                let txt = aerNode.innerText.trim();
                let [codigo, nombre] = txt.split(' - ');
                aers.push({codigo: codigo || '', nombre: nombre || txt, id: ''});
            });
            vinculaciones.push({oer_codigo, oer_nombre, aers});
        });
    }
    renderResumenOerAer();
    renderResumenOds();
});
// Renderiza el resumen de ODS
function renderResumenOds() {
    const resumen = document.getElementById('resumenOds');
    resumen.innerHTML = '';
    if (!window.odsSeleccionados || odsSeleccionados.length === 0) {
        resumen.innerHTML = '<li style="color:#64748b;">No hay ODS agregados.</li>';
        return;
    }
    odsSeleccionados.forEach(function(ods) {
        let li = document.createElement('li');
        li.textContent = ods.nombre;
        resumen.appendChild(li);
    });
}

function agregarOds(ods) {
    odsSeleccionados.push(ods);
    renderResumenOds();
}
function eliminarOds(idx) {
    odsSeleccionados.splice(idx,1);
    renderResumenOds();
}

// Llama a los render cada vez que cambian los datos
// Inicializa al cargar
</script>

<style>
#modalRegistroRapidoVinc .modal-content {
    border-radius: 18px;
    box-shadow: 0 8px 40px #2563eb33;
    border: none;
    overflow: hidden;
}
#modalRegistroRapidoVinc .modal-header {
    background: #fff;
    color: #2563eb;
    border-bottom: none;
    align-items: center;
    padding-top: 24px;
    padding-bottom: 12px;
    box-shadow: 0 1px 10px #e0e7ff44;
}
#modalRegistroRapidoVinc .modal-title i {
    color: #7ca7e6;
    filter: none;
}

#modalRegistroRapidoVinc .modal-title {
    font-size: 1.5em;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 14px;
}
#modalRegistroRapidoVinc .modal-title i {
    font-size: 2.1em;
    color: #fff;
    filter: drop-shadow(0 2px 8px #1e293b33);
}
#modalRegistroRapidoVinc .close {
    color: #fff;
    opacity: 1;
    font-size: 1.8em;
    margin-top: -10px;
}
#modalRegistroRapidoVinc .modal-body {
    background: #f8fafc;
    padding: 32px 28px 18px 28px;
}
#modalRegistroRapidoVinc .form-group label {
    font-weight: 500;
    color: #1e293b;
}
#modalRegistroRapidoVinc .form-control {
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 1px 4px #2563eb09;
    border: 1.2px solid #e3e8f0;
    font-size: 1.07em;
    padding-left: 2.2em;
    margin-bottom: 10px;
    color: #334155;
    height: 42px;
}
#modalRegistroRapidoVinc .form-control:focus {
    border-color: #7ca7e6;
    box-shadow: 0 0 0 2px #e0e7ff;
    background: #f8fafc;
}
#modalRegistroRapidoVinc .input-icon {
    position: absolute;
    left: 14px;
    top: 0;
    bottom: 0;
    display: flex;
    align-items: center;
    height: 100%;
    color: #7ca7e6;
    font-size: 1.07em;
    opacity: 0.95;
    pointer-events: none;
}
#modalRegistroRapidoVinc .form-group {
    position: relative;
}
#modalRegistroRapidoVinc .input-icon {
    position: absolute;
    left: 14px;
    top: 0;
    bottom: 0;
    display: flex;
    align-items: center;
    color: #7ca7e6;
    font-size: 1.08em;
    opacity: 0.95;
    pointer-events: none;
    height: 100%;
    line-height: 1;
}
#modalRegistroRapidoVinc .form-control {
    padding-left: 2.2em;
    height: 44px;
    line-height: 44px;
}
#modalRegistroRapidoVinc .form-control {
    padding-left: 2.2em;
    height: 44px;
}
#modalRegistroRapidoVinc .form-control {
    padding-left: 2.2em;
}
#modalRegistroRapidoVinc .alert-info {
    background: #e0e7ff;
    color: #3730a3;
    border: none;
    font-size: 1.04em;
    margin-bottom: 18px;
    border-radius: 10px;
}
#modalRegistroRapidoVinc .modal-footer {
    background: #f8fafc;
    border-top: none;
    padding-bottom: 28px;
    display: flex;
    justify-content: center;
    gap: 18px;
}
#modalRegistroRapidoVinc .btn-primary {
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 1.09em;
    font-weight: 600;
    padding: 0.7em 2.2em 0.7em 1.6em;
    box-shadow: none;
    display: flex;
    align-items: center;
    gap: 0.7em;
    transition: background .18s;
}
#modalRegistroRapidoVinc .btn-primary i {
    font-size: 1.18em;
}
#modalRegistroRapidoVinc .btn-primary:hover, #modalRegistroRapidoVinc .btn-primary:focus {
    background: #1746b0;
    color: #fff;
}
#modalRegistroRapidoVinc .btn-secondary {
    background: #e5e7eb;
    color: #374151;
    border: none;
    border-radius: 50px;
    font-size: 1.04em;
    padding: 0.7em 2.2em 0.7em 1.6em;
    font-weight: 500;
    box-shadow: none;
    display: flex;
    align-items: center;
    gap: 0.7em;
    transition: background .18s, color .18s;
}
#modalRegistroRapidoVinc .btn-secondary:hover, #modalRegistroRapidoVinc .btn-secondary:focus {
    background: #cbd5e1;
    color: #1e293b;
}

@media (max-width: 600px) {
  #modalRegistroRapidoVinc .modal-body { padding: 14px 4vw 8px 4vw; }
}
</style>
@include('components.modal_registro_rapido_vinculacion')
<!-- Script inline para forzar la apertura del modal -->
<script>
// Función de emergencia para abrir el modal
window.abrirModalEmergencia = function(dni, campoNombreDestinoId, campoIdPersonaDestinoId) {
    // 1. Limpiar backdrops vivos
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

    // 2. Mostrar el modal forzadamente
    const modal = document.getElementById('modalRegistroRapidoVinc');
    if (modal) {
        // Resetear formulario
        const form = document.getElementById('formRegistroRapidoVinc');
        if (form) form.reset();

        // Establecer DNI si se proporciona
        const dniInput = document.getElementById('dni_rapido_vinc');
        if (dniInput && dni) dniInput.value = dni;

        // Mostrar el modal
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');

        // Añadir backdrop
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        document.body.appendChild(backdrop);

        console.log('[EMERGENCIA] Modal abierto forzadamente');
    } else {
        console.error('[EMERGENCIA] No se encontró el modal');
    }
};

// Sobrescribir la función original para usar nuestra versión de emergencia
window.safeShowModalRegistroRapidoVinc = window.abrirModalEmergencia;
</script>

<!-- Scripts relacionados con el modal deben ir después de incluir el modal -->
<script>
// --- Listener y helpers robustos para el modal de registro rápido de vinculación ---
function ensureModalRegistroRapidoVincReady(cb) {
    const check = () => {
        const form = document.getElementById('formRegistroRapidoVinc');
        const modal = document.getElementById('modalRegistroRapidoVinc');
        if (form && modal) {
            cb(form, modal);
        } else {
            setTimeout(check, 50);
        }
    };
    check();
}

// Reemplaza cualquier listener duplicado y asegura un solo punto de entrada
$(document).off('click', '#btnGuardarRapidoVinc').on('click', '#btnGuardarRapidoVinc', function() {
    ensureModalRegistroRapidoVincReady(function(form) {
        // DEBUG extra: mostrar todos los inputs y sus valores antes de crear FormData
        if (form) {
            console.log('--- Valores actuales de los campos del formulario (VINCULACIÓN) ---');
            for (let el of form.elements) {
                if (el.name) {
                    console.log(el.name + ':', el.value);
                }
            }
        } else {
            console.warn('No se encontró el formulario formRegistroRapidoVinc en el DOM');
            return;
        }
        const formData = new FormData(form);
        // DEBUG: Mostrar todos los valores enviados
        console.log('=== FormData enviado al backend (VINCULACIÓN) ===');
        for (let pair of formData.entries()) {
            console.log(pair[0] + ':', pair[1]);
        }
        // ... (resto de tu lógica AJAX aquí, sin duplicar listeners)
    });
});

// --- Corrección de búsqueda de persona por DNI (endpoint RESTful) ---
function buscarPersonaPorDniVinc(dni, onSuccess, onError) {
    if (!dni || dni.length !== 8) {
        if (onError) onError('El DNI debe tener 8 dígitos.');
        return;
    }
    fetch(`/api/persona/buscar/${dni}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (onSuccess) onSuccess(data);
            } else {
                if (onError) onError(data.message || 'No se encontró la persona.');
            }
        })
        .catch(() => {
            if (onError) onError('Error de red al buscar persona.');
        });
}

</script>
// Delegación robusta para campos dinámicos según tipo de persona (idéntico a registro.blade.php)

// === Lógica dinámica y validación para el modal de registro rápido de VINCULACIÓN ===

// 1. Mostrar/ocultar campos según tipo de persona (IDs _vinc)
$(document).on('change', '#tipo_persona_rapido_vinc', function() {
    let tipo = $(this).val();
    $('#grupo-escuela-facultad-vinc').addClass('d-none');
    $('#grupo-dependencia-vinc').addClass('d-none');
    $('#grupo-externo-vinc').addClass('d-none');
    $('#grupo-codigo-estudiante-vinc').hide();
    if (tipo === '1' || tipo === '2') {
        $('#grupo-escuela-facultad-vinc').removeClass('d-none');
        if (tipo === '1') {
            $('#grupo-codigo-estudiante-vinc').show();
            $('#codigo_estudiante_vinc').prop('required', true);
        } else {
            $('#codigo_estudiante_vinc').prop('required', false);
        }
    } else if (tipo === '3') {
        $('#grupo-dependencia-vinc').removeClass('d-none');
    } else if (tipo === '4') {
        $('#grupo-externo-vinc').removeClass('d-none');
    }
});
$(document).ready(function() {
    $('#tipo_persona_rapido_vinc').trigger('change');
});

// 2. Cierre de notificaciones en el modal de vinculación
$('.notification-close').click(function() {
    $(this).closest('.notification').hide();
});

// 3. Mostrar/ocultar alertas al abrir/cerrar el modal de vinculación
$('#modalRegistroRapidoVinc').on('show.bs.modal', function() {
    $('#alertaRapidoErrorVinc, #alertaRapidoExitoVinc').hide();
    $('#alertaRegistroRapidoVinc').show();
});
$('#modalRegistroRapidoVinc').on('hidden.bs.modal', function() {
    $('#formRegistroRapidoVinc')[0].reset();
    $('#alertaRapidoErrorVinc, #alertaRapidoExitoVinc, #alertaRegistroRapidoVinc').hide();
});

// 4. Guardado AJAX con validación igual al original (pero usando IDs _vinc)
$(document).ready(function() {
    $('#btnGuardarRapidoVinc').click(function() {
        const $form = $('#formRegistroRapidoVinc');
        const form = $form[0];
        if (!form) {
            console.warn('No se encontró el formulario formRegistroRapidoVinc en el DOM');
            return;
        }
        // Validación básica de campos obligatorios
        let isValid = true;
        let missingFields = [];
        $form.find('[required]').each(function() {
            if (!$(this).val()) {
                isValid = false;
                missingFields.push($(this).closest('.form-group').find('label').text().trim());
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        if (!isValid) {
            const errorMessage = missingFields.length > 0
                ? 'Faltan campos obligatorios: ' + missingFields.join(', ')
                : 'Por favor complete correctamente todos los campos obligatorios.';
            const $errorAlert = $('#alertaRapidoErrorVinc');
            $errorAlert.show().find('.notification-message').html(errorMessage);
            const $firstError = $('.is-invalid').first();
            if ($firstError.length) {
                $('html, body').animate({scrollTop: $firstError.offset().top - 100}, 500);
            }
            return;
        }
        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');
        const formData = new FormData(form);
        // DEBUG: Mostrar todos los valores enviados
        console.log('=== FormData enviado al backend (VINCULACIÓN) ===');
        for (let pair of formData.entries()) {
            console.log(pair[0] + ':', pair[1]);
        }
        $.ajax({
            url: '/api/persona/registro-rapido',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.persona) {
                    const modalElement = $('#modalRegistroRapidoVinc');
                    $('#alertaRapidoExitoVinc').text('Persona registrada exitosamente').show();
                    $('#alertaRapidoErrorVinc').hide();
                    setTimeout(function() {
                        modalElement.modal('hide');
                        $('#alertaRapidoExitoVinc').hide();
                    }, 1800);
                } else {
                    $('#alertaRapidoErrorVinc').text(response.message || 'Error al guardar los datos de la persona.').show();
                    $('#alertaRapidoExitoVinc').hide();
                }
            },
            error: function(xhr) {
                let mensaje = 'Error al guardar. Intente nuevamente.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errores = xhr.responseJSON.errors;
                    mensaje = Object.values(errores)[0][0] || mensaje;
                }
                $('#alertaRapidoErrorVinc').text(mensaje).show();
                $('#alertaRapidoExitoVinc').hide();
            },
            complete: function() {
                const btn = document.getElementById('btnGuardarRapidoVinc');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-save"></i> Guardar y Seleccionar';
                }
            }
        });
    });
});
// === FIN lógica dinámica y validación para el modal de registro rápido de VINCULACIÓN ===

$(document).ready(function() {
    $('#btnGuardarRapido').click(function() {
        // 🔧 CORRECCIÓN: Mantener como jQuery object para métodos jQuery
        const $form = $('#formRegistroRapido');
        const form = $form[0]; // Solo para FormData
        const formData = new FormData(form);
        let isValid = true;
        let missingFields = [];

        // 🔧 CORRECCIÓN: Usar $form (jQuery) en lugar de form (DOM)
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();
        $('#alertaRapidoError').hide();
        $('#alertaRapidoExito').hide();

        // Validación dinámica según tipo de persona
        const tipoPersona = $form.find('[name="id_tipo_persona"]').val();
        const requiredFields = {
            'all': ['nro_doc', 'nombres', 'fecha_nacimiento', 'correo', 'telefono'],
            '1': ['id_escuela', 'codigo_estudiante'], // Estudiante
            '2': ['id_escuela'], // Docente
            '3': ['id_oficina', 'cargo'], // Administrativo
            '4': ['institucion'] // Externo
        };
        let currentRequiredFields = [...requiredFields.all];
        if (requiredFields[tipoPersona]) currentRequiredFields.push(...requiredFields[tipoPersona]);

        currentRequiredFields.forEach(fieldName => {
            // 🔧 CORRECCIÓN: Usar $form en lugar de form
            const $field = $form.find(`[name="${fieldName}"]`);
            if ($field.length === 0) return;
            const fieldLabel = $('label[for="' + $field.attr('id') + '"]').text().replace('*', '').trim() || fieldName;
            const fieldValue = $field.val() || '';
            if ($field.is(':hidden')) return;
            if (!fieldValue.trim()) {
                isValid = false;
                $field.addClass('is-invalid');
                missingFields.push(fieldLabel);
                $('<div class="invalid-feedback">Este campo es obligatorio</div>').insertAfter($field);
                return;
            }
            if (fieldName === 'nro_doc' && !/^\d{8}$/.test(fieldValue)) {
                isValid = false;
                $field.addClass('is-invalid');
                $('<div class="invalid-feedback">El DNI debe tener 8 dígitos</div>').insertAfter($field);
            } else if (fieldName === 'correo' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fieldValue)) {
                isValid = false;
                $field.addClass('is-invalid');
                $('<div class="invalid-feedback">Ingrese un correo electrónico válido</div>').insertAfter($field);
            }
        });

        if (!isValid) {
            const errorMessage = missingFields.length > 0
                ? 'Faltan campos obligatorios: ' + missingFields.join(', ')
                : 'Por favor complete correctamente todos los campos obligatorios.';
            const $errorAlert = $('#alertaRapidoError');
            $errorAlert.show().find('.notification-message').html(errorMessage);
            const $firstError = $('.is-invalid').first();
            if ($firstError.length) {
                $('html, body').animate({scrollTop: $firstError.offset().top - 100}, 500);
            }
            return;
        }

        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

        $.ajax({
            url: '/api/persona/registro-rapido',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.persona) {
                    const modalElement = $('#modalRegistroRapidoVinc');
                    $('#alertaRapidoExito').text('Persona registrada exitosamente').show();
                    $('#alertaRapidoError').hide();
                    setTimeout(function() {
                        modalElement.modal('hide');
                        $('#alertaRapidoExito').hide();
                    }, 1800);
                } else {
                    $('#alertaRapidoError').text(response.message || 'Error al guardar los datos de la persona.').show();
                    $('#alertaRapidoExito').hide();
                }
            },
            error: function(xhr) {
                let mensaje = 'Error al guardar. Intente nuevamente.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errores = xhr.responseJSON.errors;
                    mensaje = Object.values(errores)[0][0] || mensaje;
                }
                $('#alertaRapidoError').text(mensaje).show();
                $('#alertaRapidoExito').hide();
            },
            complete: function() {
                const btn = document.getElementById('btnGuardarRapido');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-save"></i> Guardar y Seleccionar';
                }
            }
        });
    });

    $('.notification-close').click(function() {
        $(this).closest('.notification').hide();
    });

    $('#modalRegistroRapidoVinc').on('show.bs.modal', function() {
        $('#alertaRapidoError, #alertaRapidoExito').hide();
        $('#alertaRegistroRapido').show();
    });
});
</script>
    <!-- jQuery (primero) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap Bundle JS (incluye Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    $(function() {
        if ($('#aer_vinculada').length) {
            $('#aer_vinculada').select2({
                placeholder: 'Selecciona AER',
                width: '100%'
            });
        }
        if ($('#ods_vinculados').length) {
            $('#ods_vinculados').select2({
                placeholder: 'Selecciona ODS',
                width: '100%'
            });
        }
    });
    </script>
    <script src="{{ asset('js/vinculacion-instituciones.js') }}"></script>
<!-- El script de limpieza de required ya está incluido arriba -->
<script>
document.addEventListener('DOMContentLoaded', function() {

    const csrfToken = document.querySelector('input[name="_token"]').value;

    function showInlineMessage(elementId, message, isError = false) {
        const el = document.getElementById(elementId);
        if (el) {
            el.innerHTML = message;
            el.className = isError ? 'text-danger' : 'text-success';
            el.style.display = message ? 'block' : 'none';
        }
    }

    async function buscarPersonaVinculacion(dniValue, tipoInstitucion) {
        const dniInput = document.getElementById(`dni_representante_${tipoInstitucion}`);
        const nombreInput = document.getElementById(`nombre_representante_${tipoInstitucion}`);
        const idPersonaInput = document.getElementById(`id_persona_representante_${tipoInstitucion}`);
        const btnAgregarPersona = document.getElementById(`btnAgregarPersona${tipoInstitucion.charAt(0).toUpperCase() + tipoInstitucion.slice(1)}`);
        const messageDivId = `dniMessage${tipoInstitucion.charAt(0).toUpperCase() + tipoInstitucion.slice(1)}`;
        const institucionNombreInput = document.getElementById(`institucion_${tipoInstitucion}`);

        showInlineMessage(messageDivId, '<i class="fas fa-spinner fa-spin"></i> Buscando DNI...', false);
        nombreInput.value = '';
        idPersonaInput.value = '';
        if(btnAgregarPersona) btnAgregarPersona.style.display = 'none';

        if (!dniValue || dniValue.length !== 8 || !/^[0-9]+$/.test(dniValue)) {
            showInlineMessage(messageDivId, 'DNI inválido. Debe tener 8 dígitos numéricos.', true);
            if(btnAgregarPersona) btnAgregarPersona.style.display = 'block';
            return;
        }

        try {
            const response = await fetch(`/api/persona/buscar?dni=${dniValue}`);
            const data = await response.json();

            if (response.ok && data.success) {
                showInlineMessage(messageDivId, `<i class="fas fa-check-circle"></i> Persona encontrada: ${data.nombre_completo}`, false);
                nombreInput.value = data.nombre_completo;
                idPersonaInput.value = data.id_persona;
                if(btnAgregarPersona) btnAgregarPersona.style.display = 'none';

                // Si hay un nombre de institución, llenar el campo correspondiente
                if (institucionNombreInput) {
                    const tipoInstitucionMap = {
                        'privada': 'Institución Privada',
                        'publica': 'Institución Pública',
                        'ong': 'ONG'
                    };
                    const tipoInstitucionTexto = tipoInstitucionMap[tipoInstitucion] || 'Institución';

                    // Mostrar mensaje de éxito con el tipo de institución
                    showInlineMessage(
                        messageDivId,
                        `<i class="fas fa-check-circle"></i> ${tipoInstitucionTexto} registrada correctamente.`,
                        false
                    );
                }
            } else {
                // Si no se encuentra la persona, abrir el modal de registro rápido
                showInlineMessage(messageDivId, '<i class="fas fa-exclamation-triangle"></i> Persona no encontrada. Complete los datos para registrarla.', true);

                // Abrir el modal de registro rápido con el DNI prellenado
                if (typeof abrirModalEmergencia === 'function') {
                    abrirModalEmergencia(dniValue, `nombre_representante_${tipoInstitucion}`, `id_persona_representante_${tipoInstitucion}`);
                } else {
                    console.error('La función abrirModalEmergencia no está definida');
                }

                // Limpiar campos
                nombreInput.value = '';
                idPersonaInput.value = '';
                if(btnAgregarPersona) btnAgregarPersona.style.display = 'block';
            }
        } catch (error) {
            console.error('Error en búsqueda DNI:', error);
            showInlineMessage(messageDivId, '<i class="fas fa-times-circle"></i> Error de red al buscar DNI.', true);
            if(btnAgregarPersona) btnAgregarPersona.style.display = 'block';
            nombreInput.value = '';
            idPersonaInput.value = '';
        }
    }



    // Event listener para el botón de búsqueda DNI de Instituciones Privadas
    const buscarDniBtnPrivada = document.getElementById('buscarDniBtnPrivada');
    if (buscarDniBtnPrivada) {
        buscarDniBtnPrivada.addEventListener('click', function() {
            const dniValue = document.getElementById('dni_representante_privada').value;
            buscarPersonaVinculacion(dniValue, 'privada');
        });
    }

    // Función para abrir el modal de registro rápido de manera segura
    function safeShowModalRegistroRapidoVinc(dni, nombreCampo, idPersonaCampo) {
        // Verificar si el modal existe
        const modal = document.getElementById('modalRegistroRapidoVinc');
        if (!modal) {
            console.error('No se encontró el modal de registro rápido');
            return;
        }

        // Establecer el valor del DNI en el formulario
        const dniInput = document.querySelector('#formRegistroRapidoVinc input[name="nro_doc"]');
        if (dniInput && dni) {
            dniInput.value = dni;
        }

        // Establecer los campos de destino para cuando se guarde la persona
        const campoDestino = document.createElement('input');
        campoDestino.type = 'hidden';
        campoDestino.id = 'campo_destino';
        campoDestino.value = nombreCampo;

        const campoIdPersona = document.createElement('input');
        campoIdPersona.type = 'hidden';
        campoIdPersona.id = 'campo_id_persona_destino';
        campoIdPersona.value = idPersonaCampo;

        // Limpiar campos anteriores si existen
        const destinoAnterior = document.getElementById('campo_destino');
        const idPersonaAnterior = document.getElementById('campo_id_persona_destino');
        if (destinoAnterior) destinoAnterior.remove();
        if (idPersonaAnterior) idPersonaAnterior.remove();

        // Agregar los nuevos campos al formulario
        const form = document.getElementById('formRegistroRapidoVinc');
        if (form) {
            form.appendChild(campoDestino);
            form.appendChild(campoIdPersona);
        }

        // Mostrar el modal
        $(modal).modal('show');
    }

    // Event listeners para los botones de agregar persona
    const tiposInstitucion = ['privada', 'publica', 'ong'];
    tiposInstitucion.forEach(tipo => {
        const btnAgregarPersona = document.getElementById(`btnAgregarPersona${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`);
        if (btnAgregarPersona) {
            btnAgregarPersona.addEventListener('click', function() {
                const dni = document.getElementById(`dni_representante_${tipo}`).value;
                safeShowModalRegistroRapidoVinc(dni, `nombre_representante_${tipo}`, `id_persona_representante_${tipo}`);
            });
        }
    });

    // Event listener para el botón Guardar del modal de registro rápido
    const btnGuardarRapido = document.getElementById('btnGuardarRapido');
    // Eliminado: Listener vanilla JS duplicado para btnGuardarRapido (solo dejamos el de jQuery)
                return;
            }
            const formData = new FormData(form);
            // DEBUG: Mostrar todos los valores enviados
            console.log('=== FormData enviado al backend ===');
            for (let pair of formData.entries()) {
                console.log(pair[0] + ':', pair[1]);
            }
            const alertaError = document.getElementById('alertaRapidoError');
            const alertaExito = document.getElementById('alertaRapidoExito');

            alertaError.style.display = 'none';
            alertaExito.style.display = 'none';

            // Validación simple de campos requeridos del modal
            let isValid = true;
            let errorMessages = [];
            if (!formData.get('nro_doc')) { isValid = false; errorMessages.push('DNI es requerido.'); }
            if (!formData.get('nombres')) { isValid = false; errorMessages.push('Nombres son requeridos.'); }
            if (!formData.get('fecha_nacimiento')) { isValid = false; errorMessages.push('Fecha de nacimiento es requerida.'); }
            if (!formData.get('id_genero')) { isValid = false; errorMessages.push('Género es requerido.'); }
            if (!formData.get('id_tipo_persona')) { isValid = false; errorMessages.push('Tipo de persona es requerido.'); }

            if (!isValid) {
                alertaError.innerHTML = errorMessages.join('<br>');
                alertaError.style.display = 'block';
                return;
            }

            try {
                const response = await fetch('/api/persona/registro-rapido', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    alertaExito.innerHTML = '<i class="fas fa-check-circle"></i> Persona registrada con éxito: ' + data.persona.nombres;
                    alertaExito.style.display = 'block';

                    const nombreDestinoId = document.getElementById('campo_destino').value;
                    const idPersonaDestinoId = document.getElementById('campo_id_persona_destino').value;

                    if (document.getElementById(nombreDestinoId)) {
                        document.getElementById(nombreDestinoId).value = data.persona.nombres + (data.persona.apellidos ? ' ' + data.persona.apellidos : '');
                    }
                    if (document.getElementById(idPersonaDestinoId)) {
                        document.getElementById(idPersonaDestinoId).value = data.persona.id_persona;
                    }

                    // Ocultar botón de agregar y mensaje de DNI de la sección correspondiente
                    const tipoInstitucion = nombreDestinoId.includes('privada') ? 'Privada' : (nombreDestinoId.includes('publica') ? 'Publica' : (nombreDestinoId.includes('ong') ? 'Ong' : ''));
                    if (tipoInstitucion) {
                        document.getElementById(`btnAgregarPersona${tipoInstitucion}`).style.display = 'none';
                        showInlineMessage(`dniMessage${tipoInstitucion}`, `<i class="fas fa-check-circle"></i> Persona registrada y seleccionada: ${data.persona.nombres}`, false);
                    }

                    setTimeout(() => {
                        $('#modalRegistroRapidoVinc').modal('hide');
                        form.reset();
                        alertaExito.style.display = 'none';
                    }, 1500);

                } else {
                    let errors = 'Error al registrar: ';
                    if (data.errors) {
                        errors += Object.values(data.errors).flat().join(', ');
                    } else if (data.message) {
                        errors += data.message;
                    }
                    alertaError.innerHTML = errors;
                    alertaError.style.display = 'block';
                }
            } catch (error) {
                console.error('Error en registro rápido:', error);
                alertaError.innerHTML = 'Error de red al intentar registrar.';
                alertaError.style.display = 'block';
            }
        });
    }

    // Lógica similar se necesitará para 'buscarDniBtnPublica', 'btnAgregarPersonaPublica',
    // 'buscarDniBtnOng', 'btnAgregarPersonaOng' cuando esos IDs existan en el HTML.

});
</script>
<script>
// Eliminar el formulario del modal justo antes de guardar la vinculación
// --- GESTIÓN ROBUSTA DEL MODAL DE REGISTRO RÁPIDO (SOLUCIÓN DEFINITIVA) ---
$(document).ready(function() {

    // 1. DESHABILITAR required del modal al cargar la página
    function disableModalRequired() {
        $('#formRegistroRapido input[required], #formRegistroRapido select[required]').each(function() {
            $(this).removeAttr('required').data('was-required', true);
        });
    }

    // 2. HABILITAR required cuando el modal se abre
    function enableModalRequired() {
        $('#formRegistroRapido input[data-was-required], #formRegistroRapido select[data-was-required]').each(function() {
            $(this).attr('required', true);
        });
    }

    // 3. VOLVER A DESHABILITAR required cuando el modal se cierra
    function disableModalRequiredAndReset() {
        $('#formRegistroRapido input[required], #formRegistroRapido select[required]').each(function() {
            $(this).removeAttr('required');
        });
        // Resetear formulario solo si existe
        var form = document.getElementById('formRegistroRapido');
        if (form && typeof form.reset === 'function') form.reset();
        // Mover foco a botón seguro solo si existe
        const opener = document.querySelector('#buscarDniBtnPrivada, #buscarDniBtnPublica, #buscarDniBtnOng');
        if (opener && typeof opener.focus === 'function') {
            opener.focus();
        } else {
            var vincForm = document.getElementById('vinculacionForm');
            if (vincForm && typeof vincForm.focus === 'function') {
                vincForm.focus();
            }
        }
    }

    // EJECUTAR: Deshabilitar required al cargar
    disableModalRequired();

    // EVENTOS: Habilitar/deshabilitar según estado del modal
    $('#modalRegistroRapidoVinc').on('show.bs.modal', enableModalRequired);
    $('#modalRegistroRapidoVinc').on('hidden.bs.modal', disableModalRequiredAndReset);
});
// --- FIN GESTIÓN MODAL ---
</script>
<script src="/js/modal_registro_rapido_vinc.js"></script>

    console.log('[VINCULACIÓN] Ejecutando showModalRegistroRapidoVinc', {dni, campoNombreDestinoId, campoIdPersonaDestinoId});
    var form = document.getElementById('formRegistroRapidoVinc');
    if (!form) {
        console.warn('[VINCULACIÓN] No se encontró el formulario formRegistroRapidoVinc en el DOM');
        return;
    }
    form.reset(); // Limpiar todos los campos
    document.getElementById('dni_rapido_vinc').value = dni || '';
    // Ocultar/mostrar notificaciones del modal correcto
    $('#alertaRapidoErrorVinc, #alertaRapidoExitoVinc').hide();
    $('#alertaRegistroRapidoVinc').show();
    // Mostrar el modal
    const modal = $('#modalRegistroRapidoVinc');
    if (modal.length === 0) {
        console.warn('[VINCULACIÓN] No se encontró el modal #modalRegistroRapidoVinc en el DOM');
        return;
    }
    console.log('[VINCULACIÓN] Mostrando modal #modalRegistroRapidoVinc');
    modal.modal('show');
}
// --- FIN FUNCIONES GLOBALES ---
</script>
</body>
<script>
// --- LOGS DE DIAGNÓSTICO PARA ORDEN DE CARGA Y PRESENCIA DEL MODAL ---
document.addEventListener('DOMContentLoaded', function() {
    console.log('[DIAGNÓSTICO] DOM fully loaded');
    console.log('[DIAGNÓSTICO] ¿Existe modalRegistroRapidoVinc?', !!document.getElementById('modalRegistroRapidoVinc'));
    console.log('[DIAGNÓSTICO] ¿Existe formRegistroRapidoVinc?', !!document.getElementById('formRegistroRapidoVinc'));
    // Si quieres probar manualmente:
    // window.safeShowModalRegistroRapidoVinc('','campoNombreDestinoId','campoIdPersonaDestinoId');
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Gestión de Instituciones Privadas ---
    const btnAgregarInstitucionPrivada = document.getElementById('agregarInstitucionPrivada');
    const listaInstitucionesPrivadaEl = document.getElementById('listaInstitucionesPrivada');
    const institucionPrivadaNombreEl = document.getElementById('institucion_privada');
    const institucionPrivadaDniRepEl = document.getElementById('dni_representante_privada');
    const institucionPrivadaNombreRepEl = document.getElementById('nombre_representante_privada');
    const institucionPrivadaIdRepEl = document.getElementById('id_persona_representante_privada');
    const institucionPrivadaCargoRepEl = document.getElementById('cargo_representante_privada');

    // Initialize global array if not already present (e.g., by other scripts or server-side)
    if (typeof window.institucionesPrivadas === 'undefined') {
        window.institucionesPrivadas = [];
    }

    function renderListaInstitucionesPrivadas() {
        if (!listaInstitucionesPrivadaEl) return;
        listaInstitucionesPrivadaEl.innerHTML = '';
        window.institucionesPrivadas.forEach((inst, index) => {
            const cardHtml = `
                <div class="card institucion-card mb-3 shadow-sm" data-index="${index}" style="border-radius: 12px; border: 1px solid #e0e7ff;">
                    <div class="card-body" style="padding: 1.25rem;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-1" style="color: #2563eb; font-weight: 600;">${inst.nombre_institucion || 'Nombre no especificado'}</h5>
                                <p class="card-text text-muted small mb-1">
                                    Representante: ${inst.nombre_representante || 'N/A'} (DNI: ${inst.dni_representante || 'N/A'})
                                </p>
                                <p class="card-text text-muted small">
                                    Cargo: ${inst.cargo_representante || 'N/A'}
                                </p>
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-eliminar-institucion" data-tipo="privada" data-index="${index}" style="border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; padding:0;"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
            `;
            listaInstitucionesPrivadaEl.insertAdjacentHTML('beforeend', cardHtml);
        });
        // if (typeof renderResumenInstituciones === 'function') { // For a global summary if needed
        //     renderResumenInstituciones();
        // }
    }

    if (btnAgregarInstitucionPrivada) {
        btnAgregarInstitucionPrivada.addEventListener('click', function() {
            const nombreInstitucionValue = institucionPrivadaNombreEl.value;
            console.log('Valor de institucionPrivadaNombreEl.value:', nombreInstitucionValue);
            const nombreInstitucion = nombreInstitucionValue.trim();
            console.log('Valor de nombreInstitucion (después de trim):', nombreInstitucion);
            const dniRepresentante = institucionPrivadaDniRepEl.value.trim();
            const nombreRepresentante = institucionPrivadaNombreRepEl.value.trim();
            const idRepresentante = institucionPrivadaIdRepEl.value;
            const cargoRepresentante = institucionPrivadaCargoRepEl ? institucionPrivadaCargoRepEl.value.trim() : '';

            if (!nombreInstitucion) {
                //alert('Por favor, ingrese el nombre de la institución privada.'); // Replace with showInlineMessage
                institucionPrivadaNombreEl.focus();
                return;
            }
            if (!dniRepresentante || !nombreRepresentante) {
                alert('Por favor, busque y seleccione un representante para la institución privada.'); // Replace with showInlineMessage
                institucionPrivadaDniRepEl.focus();
                return;
            }

            const nuevaInstitucion = {
                tipo: 'privada',
                nombre_institucion: nombreInstitucion,
                id_representante: idRepresentante,
                nombre_representante: nombreRepresentante,
                dni_representante: dniRepresentante,
                cargo_representante: cargoRepresentante,
                id_institucion: null
            };

            window.institucionesPrivadas.push(nuevaInstitucion);
            renderListaInstitucionesPrivadas();

            institucionPrivadaNombreEl.value = '';
            institucionPrivadaDniRepEl.value = '';
            institucionPrivadaNombreRepEl.value = '';
            institucionPrivadaIdRepEl.value = '';
            if (institucionPrivadaCargoRepEl) institucionPrivadaCargoRepEl.value = '';
            const dniMessagePrivada = document.getElementById('dniMessagePrivada');
            if (dniMessagePrivada) dniMessagePrivada.innerHTML = '';

            console.log('Instituciones Privadas (JS Global):', window.institucionesPrivadas);
        });
    }

    if (listaInstitucionesPrivadaEl) {
        listaInstitucionesPrivadaEl.addEventListener('click', function(event) {
            const targetButton = event.target.closest('.btn-eliminar-institucion');
            if (targetButton && targetButton.dataset.tipo === 'privada') {
                const indexToRemove = parseInt(targetButton.dataset.index, 10);
                if (!isNaN(indexToRemove) && indexToRemove >= 0 && indexToRemove < window.institucionesPrivadas.length) {
                    window.institucionesPrivadas.splice(indexToRemove, 1);
                    renderListaInstitucionesPrivadas();
                    console.log('Instituciones Privadas (JS Global) después de eliminar:', window.institucionesPrivadas);
                }
            }
        });
    }
    // Initial render if data is pre-loaded (e.g. for an edit page)
    // renderListaInstitucionesPrivadas();

    // --- Gestión de Instituciones Públicas ---
    const btnAgregarInstitucionPublica = document.getElementById('agregarInstitucionPublica');
    const listaInstitucionesPublicaEl = document.getElementById('listaInstitucionesPublica');
    const institucionPublicaNombreEl = document.getElementById('institucion_publica');
    const institucionPublicaDniRepEl = document.getElementById('dni_representante_publica');
    const institucionPublicaNombreRepEl = document.getElementById('nombre_representante_publica');
    const institucionPublicaIdRepEl = document.getElementById('id_persona_representante_publica');
    const institucionPublicaCargoRepEl = document.getElementById('cargo_representante_publica');

    if (typeof window.institucionesPublicas === 'undefined') {
        window.institucionesPublicas = [];
    }

    function renderListaInstitucionesPublicas() {
        if (!listaInstitucionesPublicaEl) return;
        listaInstitucionesPublicaEl.innerHTML = '';
        window.institucionesPublicas.forEach((inst, index) => {
            const cardHtml = `
                <div class="card institucion-card mb-3 shadow-sm" data-index="${index}" style="border-radius: 12px; border: 1px solid #e0e7ff;">
                    <div class="card-body" style="padding: 1.25rem;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-1" style="color: #2563eb; font-weight: 600;">${inst.nombre_institucion || 'Nombre no especificado'}</h5>
                                <p class="card-text text-muted small mb-1">
                                    Representante: ${inst.nombre_representante || 'N/A'} (DNI: ${inst.dni_representante || 'N/A'})
                                </p>
                                <p class="card-text text-muted small">
                                    Cargo: ${inst.cargo_representante || 'N/A'}
                                </p>
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-eliminar-institucion" data-tipo="publica" data-index="${index}" style="border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; padding:0;"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
            `;
            listaInstitucionesPublicaEl.insertAdjacentHTML('beforeend', cardHtml);
        });
    }

    if (btnAgregarInstitucionPublica) {
        btnAgregarInstitucionPublica.addEventListener('click', function() {
            const nombreInstitucionValue = institucionPublicaNombreEl.value;
            const nombreInstitucion = nombreInstitucionValue.trim();
            const dniRepresentante = institucionPublicaDniRepEl.value.trim();
            const nombreRepresentante = institucionPublicaNombreRepEl.value.trim();
            const idRepresentante = institucionPublicaIdRepEl.value;
            const cargoRepresentante = institucionPublicaCargoRepEl ? institucionPublicaCargoRepEl.value.trim() : '';

            // Inline error message
            let errorDiv = document.getElementById('errorNombreInstitucionPublica');
            if (!nombreInstitucion) {
                errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Por favor, ingrese el nombre de la institución pública.';
                errorDiv.style.display = 'block';
                institucionPublicaNombreEl.classList.add('is-invalid');
                institucionPublicaNombreEl.focus();
                return;
            } else {
                errorDiv.innerHTML = '';
                errorDiv.style.display = 'none';
                institucionPublicaNombreEl.classList.remove('is-invalid');
            }

            if (!dniRepresentante || !nombreRepresentante) {
                alert('Por favor, busque y seleccione un representante para la institución pública.'); // Replace with showInlineMessage
                institucionPublicaDniRepEl.focus();
                return;
            }

            const nuevaInstitucion = {
                tipo: 'publica',
                nombre_institucion: nombreInstitucion,
                id_representante: idRepresentante,
                nombre_representante: nombreRepresentante,
                dni_representante: dniRepresentante,
                cargo_representante: cargoRepresentante,
                id_institucion: null
            };

            window.institucionesPublicas.push(nuevaInstitucion);
            renderListaInstitucionesPublicas();

            institucionPublicaNombreEl.value = '';
            institucionPublicaDniRepEl.value = '';
            institucionPublicaNombreRepEl.value = '';
            institucionPublicaIdRepEl.value = '';
            if (institucionPublicaCargoRepEl) institucionPublicaCargoRepEl.value = '';
            const dniMessagePublica = document.getElementById('dniMessagePublica');
            if (dniMessagePublica) dniMessagePublica.innerHTML = '';

            console.log('Instituciones Públicas (JS Global):', window.institucionesPublicas);
        });
    }

    if (listaInstitucionesPublicaEl) {
        listaInstitucionesPublicaEl.addEventListener('click', function(event) {
            const targetButton = event.target.closest('.btn-eliminar-institucion');
            if (targetButton && targetButton.dataset.tipo === 'publica') {
                const indexToRemove = parseInt(targetButton.dataset.index, 10);
                if (!isNaN(indexToRemove) && indexToRemove >= 0 && indexToRemove < window.institucionesPublicas.length) {
                    window.institucionesPublicas.splice(indexToRemove, 1);
                    renderListaInstitucionesPublicas();
                    console.log('Instituciones Públicas (JS Global) después de eliminar:', window.institucionesPublicas);
                }
            }
        });
    }

    // --- Gestión de Instituciones ONG ---
    const btnAgregarInstitucionOng = document.getElementById('agregarInstitucionOng');
    const listaInstitucionesOngEl = document.getElementById('listaInstitucionesOng');
    const institucionOngNombreEl = document.getElementById('institucion_ong');
    const institucionOngDniRepEl = document.getElementById('dni_representante_ong');
    const institucionOngNombreRepEl = document.getElementById('nombre_representante_ong');
    const institucionOngIdRepEl = document.getElementById('id_persona_representante_ong');
    const institucionOngCargoRepEl = document.getElementById('cargo_representante_ong');

    if (typeof window.institucionesOng === 'undefined') {
        window.institucionesOng = [];
    }

    function renderListaInstitucionesOng() {
        if (!listaInstitucionesOngEl) return;
        listaInstitucionesOngEl.innerHTML = '';
        window.institucionesOng.forEach((inst, index) => {
            const cardHtml = `
                <div class="card institucion-card mb-3 shadow-sm" data-index="${index}" style="border-radius: 12px; border: 1px solid #e0e7ff;">
                    <div class="card-body" style="padding: 1.25rem;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-1" style="color: #2563eb; font-weight: 600;">${inst.nombre_institucion || 'Nombre no especificado'}</h5>
                                <p class="card-text text-muted small mb-1">
                                    Representante: ${inst.nombre_representante || 'N/A'} (DNI: ${inst.dni_representante || 'N/A'})
                                </p>
                                <p class="card-text text-muted small">
                                    Cargo: ${inst.cargo_representante || 'N/A'}
                                </p>
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-eliminar-institucion" data-tipo="ong" data-index="${index}" style="border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; padding:0;"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
            `;
            listaInstitucionesOngEl.insertAdjacentHTML('beforeend', cardHtml);
        });
    }

    if (btnAgregarInstitucionOng) {
        btnAgregarInstitucionOng.addEventListener('click', function() {
            const nombreInstitucion = institucionOngNombreEl.value.trim();
            const dniRepresentante = institucionOngDniRepEl.value.trim();
            const nombreRepresentante = institucionOngNombreRepEl.value.trim();
            const idRepresentante = institucionOngIdRepEl.value;
            const cargoRepresentante = institucionOngCargoRepEl ? institucionOngCargoRepEl.value.trim() : '';

            // Inline error message
            let errorDiv = document.getElementById('errorNombreInstitucionOng');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.id = 'errorNombreInstitucionOng';
                errorDiv.className = 'invalid-feedback';
                errorDiv.style.display = 'none';
                errorDiv.style.color = '#ef4444';
                errorDiv.style.fontSize = '0.97em';
                errorDiv.style.marginTop = '4px';
                institucionOngNombreEl.parentNode.appendChild(errorDiv);
            }
            if (!nombreInstitucion) {
                errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Por favor, ingrese el nombre de la organización.';
                errorDiv.style.display = 'block';
                institucionOngNombreEl.classList.add('is-invalid');
                institucionOngNombreEl.focus();
                return;
            } else {
                errorDiv.innerHTML = '';
                errorDiv.style.display = 'none';
                institucionOngNombreEl.classList.remove('is-invalid');
            }
            if (!dniRepresentante || !nombreRepresentante) {
                alert('Por favor, busque y seleccione un representante para la organización.');
                institucionOngDniRepEl.focus();
                return;
            }

            const nuevaInstitucion = {
                tipo: 'ong',
                nombre_institucion: nombreInstitucion,
                id_representante: idRepresentante,
                nombre_representante: nombreRepresentante,
                dni_representante: dniRepresentante,
                cargo_representante: cargoRepresentante,
                id_institucion: null
            };

            window.institucionesOng.push(nuevaInstitucion);
            renderListaInstitucionesOng();

            institucionOngNombreEl.value = '';
            institucionOngDniRepEl.value = '';
            institucionOngNombreRepEl.value = '';
            institucionOngIdRepEl.value = '';
            if (institucionOngCargoRepEl) institucionOngCargoRepEl.value = '';
            const dniMessageOng = document.getElementById('dniMessageOng');
            if (dniMessageOng) dniMessageOng.innerHTML = '';

            console.log('Instituciones ONG (JS Global):', window.institucionesOng);
        });
    }

    if (listaInstitucionesOngEl) {
        listaInstitucionesOngEl.addEventListener('click', function(event) {
            const targetButton = event.target.closest('.btn-eliminar-institucion');
            if (targetButton && targetButton.dataset.tipo === 'ong') {
                const indexToRemove = parseInt(targetButton.dataset.index, 10);
                if (!isNaN(indexToRemove) && indexToRemove >= 0 && indexToRemove < window.institucionesOng.length) {
                    window.institucionesOng.splice(indexToRemove, 1);
                    renderListaInstitucionesOng();
                    console.log('Instituciones ONG (JS Global) después de eliminar:', window.institucionesOng);
                }
            }
        });
    }
});
</script>
</html>
