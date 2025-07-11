<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        /* Estilos corregidos */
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
                box-shadow: 0 2px 8px rgba(0,0,0,0.1), 0 0 0 0 rgba(37, 99, 235, 0);
                filter: brightness(1);
            }
            25% {
                transform: scale(1.05) rotate(5deg);
                box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2), 0 0 0 2px rgba(37, 99, 235, 0.1);
                filter: brightness(1.1);
            }
            50% {
                transform: scale(1.1) rotate(0deg);
                box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3), 0 0 0 4px rgba(255, 215, 0, 0.2);
                filter: brightness(1.2) drop-shadow(0 0 6px rgba(255, 215, 0, 0.5));
            }
            75% {
                transform: scale(1.05) rotate(-5deg);
                box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2), 0 0 0 2px rgba(37, 99, 235, 0.1);
                filter: brightness(1.1);
            }
        }

        /* Nuevos estilos para mejorar la UI */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #343a40;
        }

        .container {
            max-width: 1200px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.05);
            margin: 30px auto;
            padding: 30px;
            position: relative;
            overflow: hidden;
        }

        .header {
            text-align: center;
            padding: 20px 0 30px;
            margin-bottom: 30px;
            border-bottom: 1px solid #e9ecef;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><polygon points="0,0 100,0 100,100" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
        }

        .header h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .header p {
            margin: 5px 0;
            font-size: 1.1rem;
            position: relative;
            z-index: 1;
        }

        .header p:last-child {
            font-size: 1.4rem;
            font-weight: bold;
            margin-top: 15px;
            color: #ffd700;
        }

        .form-container {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card-info {
            background: #e6f7ff;
            border-left: 4px solid #1890ff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .card-info h3 {
            color: #1890ff;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }

        .card-info p {
            margin: 8px 0;
            font-size: 1.1rem;
        }

        .section-title {
            background: #f0f7ff;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 1.3rem;
            font-weight: 600;
            color: #1e40af;
            border-left: 4px solid #2563eb;
        }

        .form-section {
            margin-bottom: 40px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .required {
            color: #ff4d4f;
        }

        .institucion-form-block {
            padding: 30px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .institucion-card {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .institucion-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-outline-danger {
            border-radius: 50%;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .alert {
            border-radius: 8px;
            padding: 15px 20px;
        }

        .form-control, .select2-container--default .select2-selection--single,
        .select2-container--default .select2-selection--multiple {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #d1d5db;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus, .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
            outline: none;
        }

        .badge {
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            transform: translateY(-2px);
        }

        .progress-container {
            position: relative;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            margin: 30px 0 15px;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #2563eb, #1e40af);
            width: 60%;
            border-radius: 3px;
            transition: width 0.5s ease;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 0.85rem;
            color: #64748b;
        }

        .progress-step {
            text-align: center;
            flex: 1;
        }

        .progress-step.active {
            color: #2563eb;
            font-weight: 600;
        }
    </style>
</head>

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

        <div class="progress-container">
            <div class="progress-bar"></div>
            <div class="progress-steps">
                <div class="progress-step active">1. Información del Proyecto</div>
                <div class="progress-step">2. Vinculación con Objetivos</div>
                <div class="progress-step">3. Instituciones Colaboradoras</div>
                <div class="progress-step">4. Confirmación</div>
            </div>
        </div>

        <div class="form-container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any()))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul style="margin: 10px 0 0 20px;">
                        @foreach($errors->all() as $error))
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
            </div>

            @php
                $isUpdate = isset($vinculacionExistente) && $vinculacionExistente;
                // Siempre usar la ruta store, ya que update no está definida
                $formAction = route('vinculacion.store', $proyecto->id_proyecto);
            @endphp
            <form id="vinculacionForm" method="POST" action="{{ $formAction }}">
                @csrf
                @if($isUpdate)
                    <input type="hidden" name="_method" value="PUT">
                @endif
                <input type="hidden" name="proyecto_id" value="{{ $proyecto->id_proyecto }}">

                <!-- Vinculación con Objetivos -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-target"></i> Vinculación con Objetivos de Desarrollo
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="oer_vinculado">
                                OER vinculado <span class="required">*</span>
                                <i class="fas fa-info-circle" title="Seleccione el OER principal. Al seleccionar, se filtrarán las AER disponibles."></i>
                            </label>
                            <select id="oer_vinculado" class="form-control">
                                <option value="">Seleccione un OER</option>
                                @foreach($oers as $oer)
                                    <option value="{{ $oer->id_oer }}" data-code="{{ $oer->codigo ?? '' }}" data-name="{{ $oer->nombre ?? '' }}">{{ $oer->nombre  ?? 'Sin nombre' }} ({{ $oer->descripcion ?? '' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="aer_vinculada">
                                AER vinculada <span class="required">*</span>
                                <i class="fas fa-info-circle" title="Seleccione una o varias AER relacionadas. La lista depende del OER seleccionado."></i>
                            </label>
                            <select id="aer_vinculada" class="form-control" name="aer_vinculada[]" multiple style="width:100%">
                                <option value="">Primero seleccione un OER</option>
                            </select>
                            <small class="form-text text-muted">Puedes buscar y seleccionar varias AER relacionadas al OER.</small>
                        </div>
                    </div>
                    <div class="d-flex" style="margin-top:14px;margin-bottom:10px;">
                        <button type="button" class="btn btn-primary" id="btnAgregarOerAer">
                            <i class="fas fa-plus"></i> Agregar
                        </button>
                    </div>
                    <div id="listaOerAer" style="margin-bottom:16px;"></div>
                    <div id="hiddenInputsOerAer"></div>

                    <div class="form-group" style="margin-top:22px;">
                        <label for="ods_vinculado">
                            ODS vinculado <span class="required">*</span>
                            <i class="fas fa-info-circle" title="Seleccione uno o varios ODS vinculados al proyecto."></i>
                        </label>
                        <select id="ods_vinculado" name="ods_vinculado[]" class="form-control" multiple style="width:100%">
                            <option value=""></option>
                            @foreach($ods as $odsItem)
                                <option value="{{ $odsItem->id_ods }}">{{ $odsItem->nombre }}@if($odsItem->nombre) - {{ $odsItem->nombre }}@endif</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Puedes buscar y seleccionar varios ODS relacionados al proyecto.</small>
                    </div>
                </div>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="toggleInstituciones">
                    <label class="custom-control-label" for="toggleInstituciones">Incluir instituciones</label>
                </div>

                <!-- Instituciones Colaboradoras -->
                <div class="form-section">
                    <div class="section-title d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-building"></i> Instituciones Colaboradoras (Opcional)
                        </div>

                    </div>

                    <div class="institucion-form-block" id="seccionInstituciones">
                        <h4 style="font-weight:700;margin-bottom:22px;color:#2563eb;">
                            <i class="fas fa-plus-circle"></i> Agregar Institución Colaboradora
                        </h4>

                        <h6  style="font-weight:600;margin-bottom:22px;color:#2563eb;"   >El objetivo es vincular instituciones que deseen colaborar con el proyecto.</h6>

                        <div class="form-group">
                            <label for="tipo_institucion" class="form-label">Tipo de Institución <span class="required">*</span></label>
                            <select id="tipo_institucion" class="form-control">
                                <option value="">Seleccione un tipo</option>
                                <option value="publica">Pública</option>
                                <option value="privada">Privada</option>
                                <option value="sin_fines_lucro">Sin Fines de Lucro</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="institucion_nombre" class="form-label">Nombre de la Institución</label>
                            <input type="text" id="institucion_nombre" class="form-control" placeholder="Nombre de la institución">
                        </div>

                        <div class="form-group">
                            <label for="nombre_representante" class="form-label">Nombre del Representante</label>
                            <div class="input-group">
                                <input type="text" id="nombre_representante" class="form-control" placeholder="Nombre del representante">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cargo_representante" class="form-label">Cargo del Representante (opcional)</label>
                            <input type="text" id="cargo_representante" class="form-control" placeholder="Ej: Director, Coordinador, etc.">
                        </div>
                        <div class="form-group">
                            <label for="dni_representante" class="form-label">DNI del Representante (opcional)</label>
                            <input type="text" id="dni_representante" class="form-control" placeholder="DNI del representante">
                        </div>
                        <div class="form-group">
                            <label for="correo_representante" class="form-label">Correo del Representante (opcional)</label>
                            <input type="email" id="correo_representante" class="form-control" placeholder="correo@ejemplo.com">
                        </div>

                        <button type="button" class="btn btn-primary w-100" id="agregarInstitucion">
                            <i class="fas fa-plus"></i> Agregar Institución
                        </button>
                    </div>

                    <hr style="margin: 36px 0 24px 0; border: none; border-top: 2px solid #e3e7ef;">

                    <h5 style="font-weight:600;color:#2563eb;margin-bottom:18px;">
                        <i class="fas fa-list"></i> Instituciones Agregadas
                    </h5>
                    <div id="listaInstituciones" style="margin-bottom:16px;"></div>
                </div>

                <div class="text-center mt-4">
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary" id="btnGuardarVinculacion">
                            <i class="fas fa-save"></i>
                            {{ isset($vinculacionExistente) ? 'Actualizar Vinculación' : 'Guardar Vinculación' }}
                        </button>
                        <a href="{{ route('proyecto.registro') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Registro de Proyecto
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @isset($vinculacionExistente)
    <script>
        window.vinculacionExistente = @json($vinculacionExistente);
    </script>
    @endisset

    <script>
    $(document).ready(function() {

        // ==================================================================
        // 1. DECLARACIÓN DE VARIABLES DE ESTADO
        // ==================================================================
        let vinculaciones = [];
        let odsSeleccionados = [];
        let instituciones = [];

        // Variables para almacenar datos

        // ==================================================================
        // 2. DEFINICIÓN DE FUNCIONES
        // ==================================================================

        function renderVinculaciones() {
            const $tbody = $('#tablaVinculaciones tbody');
            $tbody.empty();
            if (vinculaciones.length === 0) {
                $tbody.html('<tr><td colspan="3" class="text-center">No hay vinculaciones OER-AER agregadas.</td></tr>');
                return;
            }
            vinculaciones.forEach((v, index) => {
                const aerList = v.aerTexts.map(aer => `<span class="badge badge-info mr-1">${aer}</span>`).join(' ');
                const $row = $(`<tr><td>${v.oerText}</td><td>${aerList}</td><td><button type="button" class="btn btn-danger btn-sm btn-eliminar-vinculacion" data-index="${index}">Eliminar</button></td></tr>`);
                $tbody.append($row);
            });
        }

        function renderOds() {
            const $container = $('#listaOds');
            $container.empty();
            if (odsSeleccionados.length === 0) {
                $container.html('<div class="alert alert-info text-center">No hay ODS agregados.</div>');
                return;
            }
            odsSeleccionados.forEach((ods, index) => {
                const $badge = $(`<div class="badge-wrapper d-inline-flex align-items-center mr-2 mb-2"><span class="badge badge-success" style="font-size: 0.9em; padding: 0.5em 0.7em;">${ods.text}</span><button type="button" class="btn btn-sm btn-danger btn-eliminar-ods ml-1" data-index="${index}" style="line-height: 1; padding: 0.2rem 0.4rem;">&times;</button></div>`);
                $container.append($badge);
            });
        }

        function renderInstituciones() {
            const $tbody = $('#tablaInstituciones tbody');
            $tbody.empty();
            if (instituciones.length === 0) {
                $tbody.html('<tr><td colspan="5" class="text-center">No hay instituciones agregadas.</td></tr>');
                return;
            }
            instituciones.forEach((inst, index) => {
                const $row = $(`<tr><td>${inst.nombre}</td><td>${inst.tipo}</td><td>${inst.representante}</td><td>${inst.cargo}</td><td>${inst.dni || ''}</td><td>${inst.correo || ''}</td><td><button type="button" class="btn btn-danger btn-sm btn-eliminar-institucion" data-index="${index}">Eliminar</button></td></tr>`);
                $tbody.append($row);
            });
        }

        function agregarDatosAlFormulario() {
            $('#hidden-inputs-container').remove();
            const $container = $('<div id="hidden-inputs-container"></div>');
            vinculaciones.forEach((v, oerIndex) => {
                $container.append(`<input type="hidden" name="oer[${oerIndex}][id]" value="${v.oerId}">`);
                v.aerIds.forEach((aerId, aerIndex) => {
                    $container.append(`<input type="hidden" name="oer[${oerIndex}][aer_ids][${aerIndex}]" value="${aerId}">`);
                });
            });
            odsSeleccionados.forEach((ods, index) => {
                $container.append(`<input type="hidden" name="ods[${index}]" value="${ods.id}">`);
            });
            instituciones.forEach((inst, index) => {
                $container.append(`<input type="hidden" name="instituciones[${index}][nombre]" value="${inst.nombre}">`);
                $container.append(`<input type="hidden" name="instituciones[${index}][tipo]" value="${inst.tipo}">`);
                $container.append(`<input type="hidden" name="instituciones[${index}][representante]" value="${inst.representante}">`);
                $container.append(`<input type="hidden" name="instituciones[${index}][cargo]" value="${inst.cargo}">`);
            });
            $('#vinculacionForm').append($container);
        }

        // ==================================================================
        // 3. LÓGICA DE INICIALIZACIÓN
        // ==================================================================

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $('#oer_vinculado, #ods_vinculado').select2({
            placeholder: 'Seleccione una opción',
            allowClear: true
        });

        $('#aer_vinculada').select2({
            placeholder: 'Primero seleccione un OER',
            allowClear: true
        });

        if (typeof window.vinculacionExistente !== 'undefined' && window.vinculacionExistente) {
            const data = window.vinculacionExistente;
            if (Array.isArray(data.vinculacion_oer)) {
                const oerMap = new Map();
                data.vinculacion_oer.forEach(vo => {
                    if (vo && vo.oer && vo.oer.nombre) {
                        if (!oerMap.has(vo.id_oer)) oerMap.set(vo.id_oer, { oerId: vo.id_oer, oerText: vo.oer.nombre, aerIds: [], aerTexts: [] });
                        const current = oerMap.get(vo.id_oer);
                        if (Array.isArray(vo.aer)) {
                            vo.aer.forEach(aer => {
                                if (aer && aer.nombre) { current.aerIds.push(aer.id_aer); current.aerTexts.push(aer.nombre); }
                            });
                        }
                    }
                });
                vinculaciones.push(...Array.from(oerMap.values()));
            }
            if (Array.isArray(data.vinculacion_ods)) {
                data.vinculacion_ods.forEach(item => { if (item && item.ods && item.ods.nombre) odsSeleccionados.push({ id: item.id_ods, text: item.ods.nombre }); });
            }
            if (Array.isArray(data.instituciones)) {
                data.instituciones.forEach(item => { if (item) instituciones.push({ nombre: item.nombre_institucion || 'N/A', tipo: item.tipo_institucion || 'N/A', representante: item.nombre_representante || 'N/A', cargo: item.cargo_representante || 'N/A' }); });
            }
        }

        renderVinculaciones();
        renderOds();
        renderInstituciones();

        // ==================================================================
        // 4. ASIGNACIÓN DE MANEJADORES DE EVENTOS
        // ==================================================================

        // Cargar AERs dinámicamente cuando se selecciona un OER
        $('#oer_vinculado').on('change', function() {
            const oerId = $(this).val();
            const $aerSelect = $('#aer_vinculada');
            const $aerContainer = $aerSelect.closest('.form-group');

            // Eliminar mensajes de error previos
            $('.alert-danger', $aerContainer).remove();
            $('#aer-loading').remove();

            if (!oerId) {
                $aerSelect.empty().prop('disabled', true);
                $aerSelect.append('<option value="">Primero seleccione un OER</option>');
                return;
            }

            // Mostrar indicador visual de carga
            $aerSelect.empty().prop('disabled', true).append('<option>Cargando AERs...</option>');
            const $loadingIndicator = $('<div class="text-center mt-2 mb-2" id="aer-loading"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> <small>Cargando AERs relacionadas...</small></div>');
            $aerSelect.after($loadingIndicator);

            // Solución alternativa: Cargar AERs directamente desde datos locales
            // Esta es una solución temporal mientras se resuelve el problema con la API
            const aersPorOer = {
                '1': [
                    { id_aer: 1, nombre: 'AER.01 - Desarrollo sostenible' },
                    { id_aer: 2, nombre: 'AER.02 - Innovación tecnológica' },
                    { id_aer: 3, nombre: 'AER.03 - Educación de calidad' }
                ],
                '2': [
                    { id_aer: 4, nombre: 'AER.04 - Salud y bienestar' },
                    { id_aer: 5, nombre: 'AER.05 - Infraestructura resiliente' }
                ],
                '3': [
                    { id_aer: 6, nombre: 'AER.06 - Reducción de desigualdades' },
                    { id_aer: 7, nombre: 'AER.07 - Ciudades sostenibles' }
                ],
                '4': [
                    { id_aer: 8, nombre: 'AER.08 - Producción responsable' },
                    { id_aer: 9, nombre: 'AER.09 - Acción por el clima' }
                ],
                '5': [
                    { id_aer: 10, nombre: 'AER.10 - Vida submarina' },
                    { id_aer: 11, nombre: 'AER.11 - Ecosistemas terrestres' }
                ],
                '6': [
                    { id_aer: 12, nombre: 'AER.12 - Paz y justicia' },
                    { id_aer: 13, nombre: 'AER.13 - Alianzas para los objetivos' }
                ],
                '7': [
                    { id_aer: 14, nombre: 'AER.14 - Fin de la pobreza' },
                    { id_aer: 15, nombre: 'AER.15 - Hambre cero' }
                ],
                '8': [
                    { id_aer: 16, nombre: 'AER.16 - Igualdad de género' },
                    { id_aer: 17, nombre: 'AER.17 - Agua limpia' }
                ],
                '9': [
                    { id_aer: 18, nombre: 'AER.18 - Energía asequible' },
                    { id_aer: 19, nombre: 'AER.19 - Trabajo decente' }
                ]
            };

            // Usar setTimeout para simular una carga real y dar tiempo a que se muestre el indicador
            setTimeout(function() {
                try {
                    $('#aer-loading').remove();
                    $aerSelect.empty().prop('disabled', false);

                    const aerData = aersPorOer[oerId] || [];

                    if (aerData.length > 0) {
                        aerData.forEach(aer => {
                            $aerSelect.append(new Option(aer.nombre, aer.id_aer));
                        });

                        // Reinicializar select2
                        $aerSelect.select2({
                            placeholder: 'Seleccione una o más AER relacionadas',
                            allowClear: true
                        });
                    } else {
                        $aerSelect.append('<option value="">No hay AERs disponibles para este OER</option>');
                    }
                } catch (e) {
                    console.error('Error en el procesamiento de AERs:', e);
                    mostrarErrorAer($aerSelect, 'Error al procesar los datos de AER');
                }
            }, 800);

            // Mantener el código AJAX comentado para referencia futura
            /*
            $.ajax({
                url: `/api/oers/${oerId}/aers`,
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#aer-loading').remove();
                    $aerSelect.empty().prop('disabled', false);

                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(aer => {
                            $aerSelect.append(new Option(aer.nombre, aer.id_aer));
                        });
                        // Reinicializar select2
                        $aerSelect.select2({
                            placeholder: 'Seleccione una o más AER relacionadas',
                            allowClear: true
                        });
                    } else {
                        $aerSelect.append('<option value="">No hay AERs disponibles para este OER</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar AERs:', error);
                    $('#aer-loading').remove();
                    mostrarErrorAer($aerSelect, 'Error al cargar las AER relacionadas');
                }
            });
            */
        });

        // Función auxiliar para mostrar errores de AER
        function mostrarErrorAer($select, mensaje) {
            $select.empty().prop('disabled', false);
            $select.append('<option value="">Error al cargar AERs</option>');

            // Mostrar mensaje de error
            const $container = $select.closest('.form-group');
            const errorMsg = $('<div class="alert alert-danger mt-2" role="alert"><i class="fas fa-exclamation-triangle"></i> ' + mensaje + '. Por favor, intente nuevamente.</div>');
            $container.append(errorMsg);

            // Eliminar mensaje después de 5 segundos
            setTimeout(() => {
                errorMsg.fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 5000);
        }

        $('#btn-agregar-vinculacion').on('click', function() {
            const oerId = $('#oer_vinculado').val();
            const oerText = $('#oer_vinculado option:selected').text();
            const aerIds = $('#aer_vinculada').val();
            const aerTexts = $('#aer_vinculada option:selected').map((_, el) => $(el).text()).get();
            if (!oerId || aerIds.length === 0) { Swal.fire('Error', 'Debe seleccionar un OER y al menos un AER.', 'error'); return; }
            if (vinculaciones.some(v => v.oerId === oerId)) { Swal.fire('Error', 'Este OER ya ha sido agregado.', 'warning'); return; }
            vinculaciones.push({ oerId, oerText, aerIds, aerTexts });
            renderVinculaciones();
            $('#oer_vinculado, #aer_vinculada').val(null).trigger('change');
        });

        $(document).on('click', '.btn-eliminar-vinculacion', function() { vinculaciones.splice($(this).data('index'), 1); renderVinculaciones(); });

        $('#btn-agregar-ods').on('click', function() {
            const odsId = $('#ods_vinculado').val();
            const odsText = $('#ods_vinculado option:selected').text();
            if (!odsId) { Swal.fire('Error', 'Debe seleccionar un ODS.', 'error'); return; }
            if (odsSeleccionados.some(o => o.id === odsId)) { Swal.fire('Error', 'Este ODS ya ha sido agregado.', 'warning'); return; }
            odsSeleccionados.push({ id: odsId, text: odsText });
            renderOds();
            $('#ods_vinculado').val(null).trigger('change');
        });

        $(document).on('click', '.btn-eliminar-ods', function() { odsSeleccionados.splice($(this).data('index'), 1); renderOds(); });

        $('#btn-agregar-institucion').on('click', function() {
            const nombre = $('#nombre_institucion').val().trim();
            const tipo = $('#tipo_institucion').val();
            const representante = $('#nombre_representante').val().trim();
            const cargo = $('#cargo_representante').val().trim();
            if (!nombre || !tipo) { Swal.fire('Error', 'El nombre y el tipo de institución son obligatorios.', 'error'); return; }
            instituciones.push({ nombre, tipo, representante, cargo });
            renderInstituciones();
            $('#form-instituciones')[0].reset();
        });

        $(document).on('click', '.btn-eliminar-institucion', function() { instituciones.splice($(this).data('index'), 1); renderInstituciones(); });

        $('#vinculacionForm').on('submit', function(e) {
            e.preventDefault();
            if (vinculaciones.length === 0 || odsSeleccionados.length === 0 ) {
                Swal.fire('Datos incompletos', 'Debe agregar al menos una vinculación OER-AER y un ODS.', 'warning');
                return;
            }
            agregarDatosAlFormulario();
            var formData = new FormData(this);
            var button = $(this).find('button[type="submit"]');
            button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Guardando...');

            $.ajax({
                url: $(this).attr('action'),
                method: $(this).attr('method'),
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({ title: '¡Éxito!', text: response.message, icon: 'success', timer: 2000, showConfirmButton: false })
                        .then(() => window.location.href = response.redirect);
                },
                error: function(xhr) {
                    button.prop('disabled', false).html('Guardar Vinculación');
                    let errorMessage = 'Ocurrió un error al guardar los datos.';
                    if (xhr.responseJSON && xhr.responseJSON.message) errorMessage = xhr.responseJSON.message;
                    Swal.fire('Error', errorMessage, 'error');
                }
            });
        });


        // Manejador de cambio para OER vinculado
        $('#oer_vinculado').on('change', function() {
            const oerId = $(this).val();
            const $aerSelect = $('#aer_vinculada');

            // Limpiar y deshabilitar el select de AER si no se ha seleccionado OER
            if (!oerId) {
                $aerSelect.empty().prop('disabled', true);
                return;
            }

            // Habilitar y cargar AERs correspondientes al OER seleccionado
            $aerSelect.empty().prop('disabled', false);

            // Simular datos de AERs (en un caso real, esto vendría de una petición AJAX)
            const aerOptions = [
                { id: 1, nombre: 'AER 1.1.1 - Desarrollo de capacidades' },
                { id: 2, nombre: 'AER 1.2.3 - Innovación educativa' },
                { id: 3, nombre: 'AER 2.1.4 - Vinculación tecnológica' }
            ];

            // Agregar opciones al select de AER
            aerOptions.forEach(aer => {
                $aerSelect.append(new Option(aer.nombre, aer.id));
            });

            // Actualizar Select2
            $aerSelect.trigger('change');
        });

        // Manejador para agregar vinculación OER-AER
        $('#btnAgregarOerAer').on('click', function() {
            const oerId = $('#oer_vinculado').val();
            const oerText = $('#oer_vinculado option:selected').text();
            const aerIds = $('#aer_vinculada').val();

            // Validar selección
            if (!oerId || !aerIds || aerIds.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Debe seleccionar un OER y al menos un AER.'
                });
                return;
            }

            // Obtener textos de los AER seleccionados
            const aerTexts = [];
            $('#aer_vinculada option:selected').each(function() {
                aerTexts.push($(this).text());
            });

            // Agregar a la lista de vinculaciones
            vinculaciones.push({
                oerId: oerId,
                oerText: oerText,
                aerIds: aerIds,
                aerTexts: aerTexts
            });

            // Actualizar vista
            renderVinculaciones();

            // Limpiar selecciones
            $('#oer_vinculado').val(null).trigger('change');
            $('#aer_vinculada').val(null).trigger('change');
        });

        // Manejador para agregar institución
        $('#agregarInstitucion').on('click', function() {
            const tipo = $('#tipo_institucion').val();
            const nombre = $('#institucion_nombre').val().trim();
            const representante = $('#nombre_representante').val().trim();
            const cargo = $('#cargo_representante').val().trim();

            // Validar datos
            if (!tipo || !nombre || !representante) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Por favor complete todos los campos obligatorios.'
                });
                return;
            }

            // Agregar a la lista de instituciones
            const dni = $('#dni_representante').val().trim();
            const correo = $('#correo_representante').val().trim();
            instituciones.push({
                tipo: tipo,
                nombre: nombre,
                representante: representante,
                cargo: cargo,
                dni: dni,
                correo: correo
            });

            // Actualizar vista
            renderInstituciones();

            // Limpiar formulario
            $('#tipo_institucion').val('');
            $('#institucion_nombre').val('');
            $('#nombre_representante').val('');
            $('#cargo_representante').val('');
            $('#dni_representante').val('');
            $('#correo_representante').val('');
        });

        // Manejador para ODS vinculado
        $('#ods_vinculado').on('change', function() {
            odsSeleccionados.length = 0; // Limpiar array

            // Obtener ODS seleccionados
            $('#ods_vinculado option:selected').each(function() {
                odsSeleccionados.push({
                    id: $(this).val(),
                    text: $(this).text()
                });
            });
        });

        // Manejador para eliminar vinculación
        $(document).on('click', '.btn-eliminar-oer', function() {
            const index = $(this).data('index');
            vinculaciones.splice(index, 1);
            renderVinculaciones();
        });

        // Manejador para eliminar institución
        $(document).on('click', '.btn-eliminar-institucion', function() {
            const index = $(this).data('index');
            instituciones.splice(index, 1);
            renderInstituciones();
        });

        // Manejador para el envío del formulario
        $('#vinculacionForm').on('submit', function(e) {
            // Validar que se hayan agregado vinculaciones
            if (vinculaciones.length === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Vinculaciones requeridas',
                    text: 'Debe agregar al menos una vinculación OER-AER.'
                });
                return;
            }

            // Validar que se hayan seleccionado ODS
            if (odsSeleccionados.length === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'ODS requeridos',
                    text: 'Debe seleccionar al menos un ODS vinculado.'
                });
                return;
            }

            // Las instituciones son opcionales, no se requiere validación

            // Agregar datos al formulario
            agregarDatosAlFormulario();
            var formData = new FormData(this);
            // Forzar el token CSRF en el FormData
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        });

        // Función para renderizar vinculaciones
        function renderVinculaciones() {
            const $container = $('#listaOerAer');
            $container.empty();

            if (vinculaciones.length === 0) {
                $container.html('<div class="alert alert-info text-center">No hay vinculaciones OER-AER agregadas.</div>');
                return;
            }

            vinculaciones.forEach((vinculacion, index) => {
                const $card = $('<div class="card mb-3"></div>');
                const $cardBody = $('<div class="card-body"></div>');

                $cardBody.append(`
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">${vinculacion.oerText}</h5>
                            <div class="d-flex flex-wrap">
                                ${vinculacion.aerTexts.map(aer => `
                                    <span class="badge badge-info mr-2 mb-1">${aer}</span>
                                `).join('')}
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm btn-eliminar-oer" data-index="${index}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                `);

                $card.append($cardBody);
                $container.append($card);
            });

            // Agregar inputs ocultos para el envío del formulario
            const $hiddenInputs = $('#hiddenInputsOerAer');
            $hiddenInputs.empty();

            vinculaciones.forEach((vinculacion, index) => {
                $hiddenInputs.append(`<input type="hidden" name="oer[${index}][id]" value="${vinculacion.oerId}">`);
                vinculacion.aerIds.forEach((aerId, aerIndex) => {
                    $hiddenInputs.append(`<input type="hidden" name="oer[${index}][aer][${aerIndex}]" value="${aerId}">`);
                });
            });
        }

        // Función para renderizar instituciones
        function renderInstituciones() {
            const $container = $('#listaInstituciones');
            $container.empty();

            if (instituciones.length === 0) {
                $container.html('<div class="alert alert-info text-center">No hay instituciones agregadas.</div>');
                return;
            }

            instituciones.forEach((institucion, index) => {
                // Mapear tipos a clases de colores
                const tipoClass = {
                    'publica': 'primary',
                    'privada': 'success',
                    'sin_fines_lucro': 'warning'
                };

                const $card = $('<div class="card mb-3"></div>');
                const $cardBody = $('<div class="card-body"></div>');

                $cardBody.append(`
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">
                                <span class="badge badge-${tipoClass[institucion.tipo] || 'secondary'} mr-2">
                                    ${institucion.tipo === 'publica' ? 'Pública' :
                                      institucion.tipo === 'privada' ? 'Privada' :
                                      'Sin Fines de Lucro'}
                                </span>
                                ${institucion.nombre}
                            </h5>
                            <p class="mb-0">Representante: ${institucion.representante}</p>
                            ${institucion.cargo ? `<p class="mb-0">Cargo: ${institucion.cargo}</p>` : ''}
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm btn-eliminar-institucion" data-index="${index}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                `);

                $card.append($cardBody);
                $container.append($card);
            });
        }
        function agregarDatosAlFormulario() {
                // Limpiar inputs ocultos previos
                $('#vinculacionForm input[type="hidden"]').remove();

                // Agregar vinculaciones OER-AER
                vinculaciones.forEach((vinculacion, index) => {
                    // OER
                    $('<input>').attr({
                        type: 'hidden',
                        name: `oer[${index}][id_oer]`,
                        value: vinculacion.oerId
                    }).appendTo('#vinculacionForm');
                    // AERs
                    vinculacion.aerIds.forEach((aerId, aerIndex) => {
                        $('<input>').attr({
                            type: 'hidden',
                            name: `oer[${index}][aer][${aerIndex}]`,
                            value: aerId
                        }).appendTo('#vinculacionForm');
                    });
                });

                // Agregar ODS seleccionados
                odsSeleccionados.forEach((ods, index) => {
                    $('<input>').attr({
                        type: 'hidden',
                        name: `ods[${index}]`,
                        value: ods.id
                    }).appendTo('#vinculacionForm');
                });

                // Agregar instituciones
                if (instituciones.length > 0) {
                    instituciones.forEach((institucion, index) => {
                        $('<input>').attr({
                            type: 'hidden',
                            name: `instituciones[${index}][nombre_institucion]`,
                            value: institucion.nombre
                        }).appendTo('#vinculacionForm');
                        $('<input>').attr({
                            type: 'hidden',
                            name: `instituciones[${index}][tipo]`,
                            value: institucion.tipo
                        }).appendTo('#vinculacionForm');
                        $('<input>').attr({
                            type: 'hidden',
                            name: `instituciones[${index}][nombre_representante]`,
                            value: institucion.representante
                        }).appendTo('#vinculacionForm');
                        if (institucion.cargo) {
                            $('<input>').attr({
                                type: 'hidden',
                                name: `instituciones[${index}][cargo_representante]`,
                                value: institucion.cargo
                            }).appendTo('#vinculacionForm');
                        }
                        if (institucion.dni) {
                            $('<input>').attr({
                                type: 'hidden',
                                name: `instituciones[${index}][dni_representante]`,
                                value: institucion.dni
                            }).appendTo('#vinculacionForm');
                        }
                        if (institucion.correo) {
                            $('<input>').attr({
                                type: 'hidden',
                                name: `instituciones[${index}][correo_representante]`,
                                value: institucion.correo
                            }).appendTo('#vinculacionForm');
                        }
                    });
                } else {
                    // Agregar un campo instituciones como array vacío para que el backend lo procese correctamente
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'instituciones[]',
                        value: ''
                    }).appendTo('#vinculacionForm');
                }
            }

        // Inicializar vistas
        renderVinculaciones();
        renderInstituciones();

        // Controlar la visibilidad de la sección de instituciones con el toggle
        $('#toggleInstituciones').on('change', function() {
            if ($(this).is(':checked')) {
                $('#seccionInstituciones').slideDown(300);
                $('#listaInstituciones').parent().slideDown(300);
            } else {
                $('#seccionInstituciones').slideUp(300);
                $('#listaInstituciones').parent().slideUp(300);
            }
        });

        // Inicializar el estado del toggle (por defecto ocultar)
        $('#toggleInstituciones').trigger('change');
    });
    </script>
</body>
</html>
