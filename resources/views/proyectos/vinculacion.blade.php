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
        .instituciones-section {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 16px;
    padding: 24px;
    margin: 32px 0;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

/* Header con Toggle */
.instituciones-header {
    margin-bottom: 24px;
}

.instituciones-toggle-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 20px 24px;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
}

.instituciones-toggle-container:hover {
    border-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
}

.toggle-content {
    flex: 1;
}

.toggle-title {
    color: #1e293b;
    font-size: 1.25rem;
    font-weight: 700;
    margin: 0 0 8px 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.toggle-title i {
    color: #3b82f6;
    font-size: 1.1em;
}

.toggle-subtitle {
    color: #64748b;
    font-size: 0.95rem;
    margin: 0;
    line-height: 1.4;
}

/* Toggle Switch Moderno */
.toggle-switch-wrapper {
    margin-left: 20px;
}

.toggle-switch {
    position: relative;
    display: inline-block;
    width: 80px;
    height: 40px;
    cursor: pointer;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #cbd5e1;
    border-radius: 20px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 4px 8px;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
}

.toggle-slider:before {
    content: "";
    position: absolute;
    height: 32px;
    width: 32px;
    background: white;
    border-radius: 50%;
    transition: all 0.3s ease;
    left: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.toggle-switch input:checked + .toggle-slider {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.toggle-switch input:checked + .toggle-slider:before {
    transform: translateX(40px);
}

.toggle-text-off, .toggle-text-on {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    transition: all 0.3s ease;
}

.toggle-switch input:checked + .toggle-slider .toggle-text-on {
    color: white;
}

.toggle-switch input:not(:checked) + .toggle-slider .toggle-text-off {
    color: #374151;
}

/* Contenido de Instituciones */
.instituciones-content {
    animation: slideDown 0.4s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Formulario de Institución */
.institucion-form-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    margin-bottom: 32px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.form-card-header {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    padding: 20px 24px;
}

.form-card-title {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0 0 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-card-subtitle {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.form-card-body {
    padding: 24px;
}

/* Grid para formulario */
.form-grid-instituciones {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

/* Campos de formulario modernos */
.form-label-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.form-label-modern i {
    color: #3b82f6;
    width: 16px;
}

.form-control-modern {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #fafafa;
}

.form-control-modern:focus {
    outline: none;
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-control-modern::placeholder {
    color: #9ca3af;
}

/* Botón agregar institución */
.form-actions {
    text-align: center;
}

.btn-add-institucion {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    padding: 14px 32px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);
}

.btn-add-institucion:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
}

.btn-add-institucion:active {
    transform: translateY(0);
}

/* Lista de instituciones */
.instituciones-list-container {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
}

.list-header {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
    padding: 16px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e2e8f0;
}

.list-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #374151;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.list-counter {
    background: #3b82f6;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Grid de instituciones */
.instituciones-grid {
    padding: 20px;
    display: grid;
    gap: 16px;
}

/* Tarjeta de institución */
.institucion-card {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.institucion-card:hover {
    border-color: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15);
}

.institucion-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.institucion-info h6 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 4px 0;
}

.institucion-tipo {
    display: inline-block;
    padding: 4px 12px;
    background: #3b82f6;
    color: white;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.institucion-detalles {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
}

.detalle-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    color: #64748b;
}

.detalle-item i {
    color: #3b82f6;
    width: 16px;
}

.btn-eliminar-institucion {
    background: #ef4444;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.85rem;
}

.btn-eliminar-institucion:hover {
    background: #dc2626;
    transform: scale(1.05);
}

/* Estado vacío */
.empty-state-instituciones {
    text-align: center;
    padding: 60px 20px;
    color: #64748b;
}

.empty-icon {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 16px;
}

.empty-state-instituciones h6 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
}

.empty-state-instituciones p {
    margin: 0;
    font-size: 0.9rem;
}

/* Responsive */
@media (max-width: 768px) {
    .instituciones-toggle-container {
        flex-direction: column;
        gap: 16px;
        text-align: center;
    }
    
    .toggle-switch-wrapper {
        margin-left: 0;
    }
    
    .form-grid-instituciones {
        grid-template-columns: 1fr;
    }
    
    .list-header {
        flex-direction: column;
        gap: 12px;
        text-align: center;
    }
    
    .institucion-card-header {
        flex-direction: column;
        gap: 12px;
        align-items: center;
        text-align: center;
    }
    
    .institucion-detalles {
        grid-template-columns: 1fr;
    }
}

/* Animaciones adicionales */
.institucion-card {
    animation: fadeInUp 0.4s ease-out;
}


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
                                <option value="{{ $odsItem->id_ods }}">{{ $odsItem->nombre }}@if($odsItem->codigo) - {{ $odsItem->nombre }}@endif</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Puedes buscar y seleccionar varios ODS relacionados al proyecto.</small>
                    </div>
                </div>
<!-- Sección de Instituciones Colaboradoras Mejorada -->
                <div class="instituciones-section">
                    <!-- Header con Toggle Mejorado -->
                    <div class="instituciones-header">
                        <div class="instituciones-toggle-container">
                            <div class="toggle-content">
                                <h4 class="toggle-title">
                                    <i class="fas fa-handshake"></i>
                                    ¿Cuenta con instituciones colaboradoras?
                                </h4>
                                <p class="toggle-subtitle">
                                    Agregue instituciones que colaborarán en el desarrollo o implementación del proyecto
                                </p>
                            </div>
                            <div class="toggle-switch-wrapper">
                                <label class="toggle-switch">
                                    <input type="checkbox" id="toggleInstituciones">
                                    <span class="toggle-slider">
                                        <span class="toggle-text-off">No</span>
                                        <span class="toggle-text-on">Sí</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Contenido de Instituciones (Inicialmente Oculto) -->
                    <div class="instituciones-content" id="seccionInstituciones" style="display: none;">
                        <!-- Formulario de Agregar Institución -->
                        <div class="institucion-form-card">
                            <div class="form-card-header">
                                <div class="header-content">
                                    <p class="form-card-subtitle">
                                        Complete los datos de la institución que colaborará con su proyecto
                                    </p>
                                </div>
                            </div>

                            <div class="form-card-body">
                                <div class="form-grid-instituciones">
                                    <div class="form-group">
                                        <label for="tipo_institucion" class="form-label-modern">
                                            <i class="fas fa-building"></i>
                                            Tipo de Institución <span class="required">*</span>
                                        </label>
                                        <select id="tipo_institucion" class="form-control-modern">
                                            <option value="">Seleccione un tipo</option>
                                            <option value="publica">🏛️ Pública</option>
                                            <option value="privada">🏢 Privada</option>
                                            <option value="sin_fines_lucro">🤝 Sin Fines de Lucro</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="institucion_nombre" class="form-label-modern">
                                            <i class="fas fa-university"></i>
                                            Nombre de la Institución <span class="required">*</span>
                                        </label>
                                        <input type="text" id="institucion_nombre" class="form-control-modern" 
                                            placeholder="Ej: Universidad Nacional, Ministerio de..., etc.">
                                    </div>

                                    <div class="form-group">
                                        <label for="nombre_representante" class="form-label-modern">
                                            <i class="fas fa-user-tie"></i>
                                            Nombre del Representante <span class="required">*</span>
                                        </label>
                                        <input type="text" id="nombre_representante" class="form-control-modern" 
                                            placeholder="Nombres y apellidos completos">
                                    </div>

                                    <div class="form-group">
                                        <label for="cargo_representante" class="form-label-modern">
                                            <i class="fas fa-id-badge"></i>
                                            Cargo del Representante
                                        </label>
                                        <input type="text" id="cargo_representante" class="form-control-modern" 
                                            placeholder="Ej: Director, Coordinador, Gerente, etc.">
                                    </div>

                                    <div class="form-group">
                                        <label for="dni_representante" class="form-label-modern">
                                            <i class="fas fa-id-card"></i>
                                            DNI del Representante
                                        </label>
                                        <input type="text" id="dni_representante" class="form-control-modern" 
                                            placeholder="12345678" maxlength="8" pattern="[0-9]{8}">
                                    </div>

                                    <div class="form-group">
                                        <label for="correo_representante" class="form-label-modern">
                                            <i class="fas fa-envelope"></i>
                                            Correo del Representante
                                        </label>
                                        <input type="email" id="correo_representante" class="form-control-modern" 
                                            placeholder="representante@institucion.com">
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="button" class="btn-add-institucion" id="agregarInstitucion">
                                        <i class="fas fa-plus"></i>
                                        <span>Agregar Institución</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Lista de Instituciones -->
                        <div class="instituciones-list-container">
                            <div class="list-header">
                                <h5 class="list-title">
                                    <i class="fas fa-list-check"></i>
                                    Instituciones Colaboradoras
                                </h5>
                                <div class="list-counter" id="contadorInstituciones">
                                    <i class="fas fa-building"></i> 0 instituciones
                                </div>
                            </div>

                            <div id="listaInstituciones" class="instituciones-grid">
                                <!-- Las instituciones se mostrarán aquí -->
                            </div>

                            <!-- Estado vacío -->
                            <div class="empty-state-instituciones" id="emptyStateInstituciones">
                                <div class="empty-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h6>No hay instituciones agregadas</h6>
                                <p>Use el formulario de arriba para agregar instituciones colaboradoras</p>
                            </div>
                        </div>
                    </div>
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

        // Función para renderizar instituciones usando jQuery (unificada)
        function renderInstituciones() {
            const $container = $('#listaInstituciones');
            const $contador = $('#contadorInstituciones');
            const $emptyState = $('#emptyStateInstituciones');

            // Actualizar contador
            $contador.html(`<i class="fas fa-building"></i> ${instituciones.length} instituciones`);

            if (instituciones.length === 0) {
                $container.empty();
                $emptyState.show();
                return;
            }

            $emptyState.hide();

            // Generar HTML de instituciones
            const institucionesHtml = instituciones.map((inst, index) => {
                const tipoEmoji = {
                    'publica': '🏛️',
                    'privada': '🏢',
                    'sin_fines_lucro': '🤝'
                };

                return `
                    <div class="institucion-card">
                        <div class="institucion-card-header">
                            <div class="institucion-info">
                                <h6>${inst.nombre}</h6>
                                <span class="institucion-tipo">
                                    ${tipoEmoji[inst.tipo] || '🏢'} ${inst.tipo.replace('_', ' ').toUpperCase()}
                                </span>
                            </div>
                            <button type="button" class="btn-eliminar-institucion" data-index="${index}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="institucion-detalles">
                            <div class="detalle-item">
                                <i class="fas fa-user-tie"></i>
                                <span>${inst.representante}</span>
                            </div>
                            <div class="detalle-item">
                                <i class="fas fa-id-badge"></i>
                                <span>${inst.cargo}</span>
                            </div>
                            ${inst.dni !== 'No especificado' ? `
                                <div class="detalle-item">
                                    <i class="fas fa-id-card"></i>
                                    <span>${inst.dni}</span>
                                </div>
                            ` : ''}
                            ${inst.correo !== 'No especificado' ? `
                                <div class="detalle-item">
                                    <i class="fas fa-envelope"></i>
                                    <span>${inst.correo}</span>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `;
            }).join('');

            $container.html(institucionesHtml);
        }

        function agregarDatosAlFormulario() {
            $('#hidden-inputs-container').remove();
            const $container = $('<div id="hidden-inputs-container"></div>');
            
                         // Agregar vinculaciones OER-AER con los nombres correctos
             vinculaciones.forEach((v, oerIndex) => {
                 $container.append(`<input type="hidden" name="oer[${oerIndex}][id_oer]" value="${parseInt(v.oerId)}">`);
                 v.aerIds.forEach((aerId, aerIndex) => {
                     // Asegurar que el ID del AER sea un entero
                     const aerIdNumerico = parseInt(aerId);
                     $container.append(`<input type="hidden" name="oer[${oerIndex}][aer][${aerIndex}]" value="${aerIdNumerico}">`);
                 });
             });
            
                         // Agregar ODS seleccionados
             odsSeleccionados.forEach((ods, index) => {
                 $container.append(`<input type="hidden" name="ods[${index}]" value="${parseInt(ods.id)}">`);
             });
            
                         // Agregar instituciones colaboradoras (con ambas versiones de nombres)
             instituciones.forEach((inst, index) => {
                 // Versión con nombres largos
                 $container.append(`<input type="hidden" name="instituciones[${index}][nombre_institucion]" value="${inst.nombre}">`);
                 $container.append(`<input type="hidden" name="instituciones[${index}][tipo_institucion]" value="${inst.tipo}">`);
                 $container.append(`<input type="hidden" name="instituciones[${index}][nombre_representante]" value="${inst.representante}">`);
                 $container.append(`<input type="hidden" name="instituciones[${index}][cargo_representante]" value="${inst.cargo}">`);
                 
                 // Versión con nombres cortos (por si el backend espera estos)
                 $container.append(`<input type="hidden" name="instituciones[${index}][nombre]" value="${inst.nombre}">`);
                 $container.append(`<input type="hidden" name="instituciones[${index}][tipo]" value="${inst.tipo}">`);
                 $container.append(`<input type="hidden" name="instituciones[${index}][representante]" value="${inst.representante}">`);
                 $container.append(`<input type="hidden" name="instituciones[${index}][cargo]" value="${inst.cargo}">`);
                 
                 if (inst.dni && inst.dni !== 'No especificado') {
                     $container.append(`<input type="hidden" name="instituciones[${index}][dni_representante]" value="${inst.dni}">`);
                     $container.append(`<input type="hidden" name="instituciones[${index}][dni]" value="${inst.dni}">`);
                 }
                 if (inst.correo && inst.correo !== 'No especificado') {
                     $container.append(`<input type="hidden" name="instituciones[${index}][correo_representante]" value="${inst.correo}">`);
                     $container.append(`<input type="hidden" name="instituciones[${index}][correo]" value="${inst.correo}">`);
                 }
             });
            
            $('#vinculacionForm').append($container);
        }

        function limpiarFormularioInstitucion() {
            $('#tipo_institucion').val('');
            $('#institucion_nombre').val('');
            $('#nombre_representante').val('');
            $('#cargo_representante').val('');
            $('#dni_representante').val('');
            $('#correo_representante').val('');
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

        // Manejo del toggle de instituciones
        $('#toggleInstituciones').on('change', function() {
            const $seccion = $('#seccionInstituciones');
            if (this.checked) {
                $seccion.slideDown(300);
                $seccion[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                $seccion.slideUp(300);
            }
        });

        // Validación de DNI solo números
        $('#dni_representante').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 8) {
                this.value = this.value.slice(0, 8);
            }
        });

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

                         // Datos de AERs con IDs numéricos correctos
             const aersPorOer = {
                 "1": [
                     { "id_aer": 1, "codigo": "AER.01.01", "nombre": "Ampliar el acceso oportuno y de calidad a servicios de salud." },
                     { "id_aer": 2, "codigo": "AER.01.02", "nombre": "Mejorar el acceso a los servicios de salud de las gestantes y mujeres en edad fértil." },
                     { "id_aer": 3, "codigo": "AER.01.03", "nombre": "Disminuir la incidencia de enfermedades en la primera infancia." }
                 ],
                 "2": [
                     { "id_aer": 4, "codigo": "AER.02.01", "nombre": "Ampliar el acceso oportuno y de calidad a servicios educativos." },
                     { "id_aer": 5, "codigo": "AER.02.02", "nombre": "Fortalecer la calidad docente de la educación básica regular urbana, rural y bilingüe." },
                     { "id_aer": 6, "codigo": "AER.02.03", "nombre": "Mejorar la calidad pedagógica en un contexto andino amazónico." }
                 ],
                 "3": [
                     { "id_aer": 7, "codigo": "AER.03.01", "nombre": "Mejorar la atención oportuna a la población vulnerable." },
                     { "id_aer": 8, "codigo": "AER.03.02", "nombre": "Promover la participación ciudadana de pueblos indígenas." }
                 ],
                 "4": [
                     { "id_aer": 9, "codigo": "AER.04.01", "nombre": "Ampliar la cobertura de servicios básicos." },
                     { "id_aer": 10, "codigo": "AER.04.02", "nombre": "Incrementar la cobertura de energía eléctrica urbana y rural." }
                 ],
                 "5": [
                     { "id_aer": 11, "codigo": "AER.05.01", "nombre": "Incrementar la productividad sostenible de las cadenas productivas." },
                     { "id_aer": 12, "codigo": "AER.05.02", "nombre": "Incrementar la productividad hidrobiológica en el departamento." },
                     { "id_aer": 13, "codigo": "AER.05.03", "nombre": "Impulsar el desarrollo de la oferta exportable." },
                     { "id_aer": 14, "codigo": "AER.05.04", "nombre": "Mejorar la calidad de la oferta turística." },
                     { "id_aer": 15, "codigo": "AER.05.05", "nombre": "Promover mecanismos de economías verdes sostenibles." },
                     { "id_aer": 16, "codigo": "AER.05.06", "nombre": "Promover las condiciones adecuadas para el empleo decente." },
                     { "id_aer": 17, "codigo": "AER.05.07", "nombre": "Impulsar la competitividad de las MYPES." },
                     { "id_aer": 18, "codigo": "AER.05.08", "nombre": "Impulsar la innovación tecnológica (I+D+i) en el departamento." },
                     { "id_aer": 19, "codigo": "AER.05.09", "nombre": "Mejorar las condiciones de la red vial vecinal y departamental." },
                     { "id_aer": 20, "codigo": "AER.05.10", "nombre": "Incrementar la conectividad aeroportuaria y terminales portuarios fluviales en el departamento." },
                     { "id_aer": 21, "codigo": "AER.05.11", "nombre": "Promover el acceso al servicio de internet en las localidades rurales." }
                 ],
                 "6": [
                     { "id_aer": 22, "codigo": "AER.06.01", "nombre": "Reducir la deforestación de bosques." },
                     { "id_aer": 23, "codigo": "AER.06.02", "nombre": "Promover la recuperación de ecosistemas degradados." },
                     { "id_aer": 24, "codigo": "AER.06.03", "nombre": "Fortalecer adecuadamente el sistema de áreas de conservación natural." },
                     { "id_aer": 25, "codigo": "AER.06.04", "nombre": "Aprovechar sosteniblemente los servicios ecosistémicos y la producción forestal." },
                     { "id_aer": 26, "codigo": "AER.06.05", "nombre": "Fortalecer el sistema de gestión ambiental." },
                     { "id_aer": 27, "codigo": "AER.06.06", "nombre": "Ampliar la cobertura de recolección y tratamiento de residuos sólidos." },
                     { "id_aer": 28, "codigo": "AER.06.07", "nombre": "Mejorar la gestión integrada de recursos hídricos." }
                 ],
                 "7": [
                     { "id_aer": 29, "codigo": "AER.07.01", "nombre": "Fortalecer la gestión del riesgo de desastres." },
                     { "id_aer": 30, "codigo": "AER.07.02", "nombre": "Fortalecer el componente prospectivo de la gestión del riesgo de desastres." },
                     { "id_aer": 31, "codigo": "AER.07.03", "nombre": "Fortalecer el componente correctivo de la gestión del riesgo de desastres." },
                     { "id_aer": 32, "codigo": "AER.07.04", "nombre": "Fortalecer el componente reactivo de la gestión del riesgo de desastres." }
                 ],
                 "8": [
                     { "id_aer": 33, "codigo": "AER.08.01", "nombre": "Fortalecer la capacidad de gestión de los gobiernos subnacionales." },
                     { "id_aer": 34, "codigo": "AER.08.02", "nombre": "Mejorar la gestión integrada territorial." },
                     { "id_aer": 35, "codigo": "AER.08.03", "nombre": "Disminuir los conflictos sociales del departamento." }
                 ],
                 "9": [
                     { "id_aer": 36, "codigo": "AER.09.01", "nombre": "Ampliar mecanismos adecuados de seguridad ciudadana." },
                     { "id_aer": 37, "codigo": "AER.09.02", "nombre": "Fortalecer alianzas participativas de seguridad ciudadana." }
                 ]
             };

            // Usar setTimeout para simular una carga real
            setTimeout(function() {
                try {
                    $('#aer-loading').remove();
                    $aerSelect.empty().prop('disabled', false);

                    const aerData = aersPorOer[oerId] || [];

                                         if (aerData.length > 0) {
                         aerData.forEach(aer => {
                             // Mostrar código y nombre, pero usar ID numérico como valor
                             const optionText = `${aer.codigo} - ${aer.nombre}`;
                             $aerSelect.append(new Option(optionText, aer.id_aer));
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
        });

        // Función auxiliar para mostrar errores de AER
        function mostrarErrorAer($select, mensaje) {
            $select.empty().prop('disabled', false);
            $select.append('<option value="">Error al cargar AERs</option>');

            const $container = $select.closest('.form-group');
            const errorMsg = $('<div class="alert alert-danger mt-2" role="alert"><i class="fas fa-exclamation-triangle"></i> ' + mensaje + '. Por favor, intente nuevamente.</div>');
            $container.append(errorMsg);

            setTimeout(() => {
                errorMsg.fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 5000);
        }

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

             // Verificar que no se repita el OER
             if (vinculaciones.some(v => v.oerId === parseInt(oerId))) {
                 Swal.fire('Error', 'Este OER ya ha sido agregado.', 'warning');
                 return;
             }

             // Agregar a la lista de vinculaciones (convertir IDs a números)
             vinculaciones.push({
                 oerId: parseInt(oerId),
                 oerText: oerText,
                 aerIds: aerIds.map(id => parseInt(id)), // Convertir a números
                 aerTexts: aerTexts
             });

            // Actualizar vista
            renderVinculacionesOerAer();

            // Limpiar selecciones
            $('#oer_vinculado').val(null).trigger('change');
            $('#aer_vinculada').val(null).trigger('change');
        });

        // Función para renderizar vinculaciones OER-AER
        function renderVinculacionesOerAer() {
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
                  $hiddenInputs.append(`<input type="hidden" name="oer[${index}][id_oer]" value="${parseInt(vinculacion.oerId)}">`);
                  vinculacion.aerIds.forEach((aerId, aerIndex) => {
                      $hiddenInputs.append(`<input type="hidden" name="oer[${index}][aer][${aerIndex}]" value="${parseInt(aerId)}">`);
                  });
              });
        }

        // Manejador para eliminar vinculación OER-AER
        $(document).on('click', '.btn-eliminar-oer', function() {
            const index = $(this).data('index');
            vinculaciones.splice(index, 1);
            renderVinculacionesOerAer();
        });

                 // Manejador para ODS vinculado
         $('#ods_vinculado').on('change', function() {
             odsSeleccionados.length = 0; // Limpiar array

             // Obtener ODS seleccionados
             $('#ods_vinculado option:selected').each(function() {
                 odsSeleccionados.push({
                     id: parseInt($(this).val()), // Convertir a número
                     text: $(this).text()
                 });
             });
         });

        // MANEJADOR CORREGIDO PARA AGREGAR INSTITUCIÓN
        $('#agregarInstitucion').on('click', function() {
            const tipo = $('#tipo_institucion').val();
            const nombre = $('#institucion_nombre').val().trim();
            const representante = $('#nombre_representante').val().trim();
            const cargo = $('#cargo_representante').val().trim();
            const dni = $('#dni_representante').val().trim();
            const correo = $('#correo_representante').val().trim();

            // Validaciones corregidas
            if (!tipo) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Por favor seleccione el tipo de institución.'
                });
                return;
            }
            
            if (!nombre) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Por favor ingrese el nombre de la institución.'
                });
                return;
            }
            
            if (!representante) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Por favor ingrese el nombre del representante.'
                });
                return;
            }

            // Crear objeto institución
            const institucion = {
                id: Date.now(),
                tipo: tipo,
                nombre: nombre,
                representante: representante,
                cargo: cargo || 'No especificado',
                dni: dni || 'No especificado',
                correo: correo || 'No especificado'
            };

            // Agregar al array
            instituciones.push(institucion);

            // Actualizar UI
            renderInstituciones();
            limpiarFormularioInstitucion();

            // Mostrar mensaje de éxito
            Swal.fire({
                icon: 'success',
                title: 'Institución agregada',
                text: 'La institución ha sido agregada correctamente.',
                timer: 1500,
                showConfirmButton: false
            });
        });

        // Manejador para eliminar institución
        $(document).on('click', '.btn-eliminar-institucion', function() {
            const index = $(this).data('index');
            
            Swal.fire({
                title: '¿Está seguro?',
                text: '¿Desea eliminar esta institución?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    instituciones.splice(index, 1);
                    renderInstituciones();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Eliminado',
                        text: 'La institución ha sido eliminada.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        });

                 // Manejador para el envío del formulario
         $('#vinculacionForm').on('submit', function(e) {
             e.preventDefault();
             
             // Validar que se hayan agregado vinculaciones
             if (vinculaciones.length === 0) {
                 Swal.fire({
                     icon: 'error',
                     title: 'Vinculaciones requeridas',
                     text: 'Debe agregar al menos una vinculación OER-AER.'
                 });
                 return;
             }

             // Validar que se hayan seleccionado ODS
             if (odsSeleccionados.length === 0) {
                 Swal.fire({
                     icon: 'error',
                     title: 'ODS requeridos',
                     text: 'Debe seleccionar al menos un ODS vinculado.'
                 });
                 return;
             }

             // Agregar datos al formulario
             agregarDatosAlFormulario();
             
             // Debug: mostrar datos que se van a enviar (solo en desarrollo)
             console.log('Datos a enviar:');
             console.log('Vinculaciones:', vinculaciones);
             console.log('ODS:', odsSeleccionados);
             console.log('Instituciones:', instituciones);
             
             // Debug: mostrar TODOS los inputs hidden que se agregaron
             console.log('=== INPUTS HIDDEN GENERADOS ===');
             $('#hidden-inputs-container input').each(function() {
                 console.log('Nombre:', $(this).attr('name'), '| Valor:', $(this).val());
             });
             
             var button = $(this).find('button[type="submit"]');
             button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Guardando...');

             $.ajax({
                 url: $(this).attr('action'),
                 method: $(this).attr('method'),
                 data: new FormData(this),
                 processData: false,
                 contentType: false,
                 success: function(response) {
                     Swal.fire({ 
                         title: '¡Éxito!', 
                         text: response.message, 
                         icon: 'success', 
                         timer: 2000, 
                         showConfirmButton: false 
                     }).then(() => {
                         if (response.redirect) {
                             window.location.href = response.redirect;
                         }
                     });
                 },
                 error: function(xhr) {
                     button.prop('disabled', false).html('Guardar Vinculación');
                     
                     console.log('Error completo:', xhr.responseJSON);
                     
                     let errorMessage = 'Ocurrió un error al guardar los datos.';
                     
                     if (xhr.responseJSON) {
                         if (xhr.responseJSON.errors) {
                             // Errores de validación de Laravel
                             const errors = xhr.responseJSON.errors;
                             const errorList = Object.keys(errors).map(field => {
                                 return `• ${field}: ${errors[field][0]}`;
                             }).join('\n');
                             
                             errorMessage = `Errores de validación:\n${errorList}`;
                         } else if (xhr.responseJSON.message) {
                             errorMessage = xhr.responseJSON.message;
                         }
                     }
                     
                     Swal.fire({
                         icon: 'error',
                         title: 'Error al guardar',
                         text: errorMessage,
                         confirmButtonText: 'Entendido'
                     });
                 }
             });
         });

        // Inicializar vistas al cargar la página
        renderVinculacionesOerAer();
        renderInstituciones();
    });
    </script>


</body>
</html>
