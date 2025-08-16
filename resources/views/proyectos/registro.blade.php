<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registro de Proyecto - Sistema de Innovación</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/inicio/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/inicio/logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/inicio/logo.png') }}">


    <!-- jQuery y Bootstrap (antes que otros scripts) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/vinculacion.css') }}">
    <!-- Diseño visual unificado: solo se usa vinculacion.css -->

    <style>
    /* Estilos para el modal emergente */
    .modal-backdrop {
        opacity: 0.6 !important;
        background-color: #1a1a1a !important;
    }

    .modal {
        z-index: 1050 !important;
        display: none;
    }

    .modal.fade .modal-dialog {
        transform: translate(0, -50px);
        transition: transform 0.3s ease-out;
    }

    .modal.show .modal-dialog {
        transform: translate(0, 0);
    }

    #modalRegistroRapido .modal-content {
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        border: none;
    }

    #modalRegistroRapido .modal-header {
        background: linear-gradient(135deg, #3a7bd5, #00d2ff);
        color: white;
        border-radius: 12px 12px 0 0;
        padding: 16px 20px;
    }

    #modalRegistroRapido .modal-title {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    #modalRegistroRapido .modal-body {
        padding: 20px 24px;
    }

    #modalRegistroRapido .form-control {
        border-radius: 6px;
        height: 45px;
        border: 1px solid #e0e0e0;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
    }

    #modalRegistroRapido .form-control:focus {
        border-color: #3a7bd5;
        box-shadow: 0 0 0 0.2rem rgba(58, 123, 213, 0.25);
    }

    #modalRegistroRapido label {
        font-weight: 500;
        margin-bottom: 6px;
        color: #444;
    }

    #modalRegistroRapido .required {
        color: #e74c3c;
    }

    #modalRegistroRapido .modal-footer {
        border-top: 1px solid #f0f0f0;
        padding: 16px 24px;
    }

    #modalRegistroRapido .btn-primary {
        background: linear-gradient(135deg, #3a7bd5, #00d2ff);
        border: none;
        padding: 10px 20px;
        font-weight: 500;
        letter-spacing: 0.5px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    #modalRegistroRapido .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    #modalRegistroRapido .btn-secondary {
        background: #f8f9fa;
        color: #444;
        border: 1px solid #ddd;
        font-weight: 500;
    }

    @media (max-width: 600px) {
        #modalRegistroRapido .modal-body { padding: 14px 4vw 8px 4vw; }
    }

    /* Otros estilos del formulario */
    .btn-danger:hover {
        background: #DC2626;
        transform: translateY(-2px);
    }

    .btn-sm {
        padding: 8px 16px;
        font-size: 0.9rem;
    }

    .button-group {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
    }

    .required {
        color: #EF4444;
    }

    .form-help {
        font-size: 0.85rem;
        color: #6B7280;
        margin-top: 5px;
    }

    .floating-icon {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        color: #6B7280;
        pointer-events: none;
    }

    .input-wrapper {
        position: relative;
    }

    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1F2937;
        margin: 30px 0 15px 0;
        padding-bottom: 8px;
        border-bottom: 2px solid #E5E7EB;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title:first-child {
        margin-top: 0;
    }

    .loading {
        display: none;
        color: #3B82F6;
    }

    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* ESTILOS PARA INTEGRANTES */
    .integrantes-container {
        background: #F3F4F6;
        border-radius: 15px;
        padding: 25px;
        margin: 20px 0;
        border: 2px solid #E5E7EB;
    }

    .integrante-form {
        background: white;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #D1D5DB;
        margin-bottom: 20px;
    }

    .integrantes-lista {
        max-height: 400px;
        overflow-y: auto;
    }

    .integrante-item {
        background: white;
        border: 1px solid #D1D5DB;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .integrante-item:hover {
        border-color: #3B82F6;
        transform: translateX(5px);
    }

    .integrante-info {
        flex: 1;
    }

    .integrante-nombre {
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 5px;
    }

    .integrante-detalles {
        font-size: 0.9rem;
        color: #6B7280;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .integrante-actions {
        display: flex;
        gap: 10px;
    }

    .contador-integrantes {
        background: linear-gradient(135deg, #F97316 0%, #F59E0B 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        text-align: center;
        margin-bottom: 15px;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6B7280;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .error-message {
        background: #FEE2E2;
        color: #991B1B;
        padding: 10px;
        border-radius: 5px;
        margin-top: 5px;
        font-size: 0.9rem;
    }

    .success-message {
        background: #D1FAE5;
        color: #065F46;
        padding: 10px;
        border-radius: 5px;
        margin-top: 5px;
        font-size: 0.9rem;
    }

    .form-grid-integrante {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 15px;
        margin-bottom: 15px;
    }

    .form-grid-integrante-full {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 15px;
    }

    .input-group {
        display: flex;
        gap: 10px;
    }

    .input-group .form-control {
        flex: 1;
    }

    .input-group .btn {
        white-space: nowrap;
    }

    @media (max-width: 768px) {
        .form-grid, .form-grid-integrante, .form-grid-integrante-full {
            grid-template-columns: 1fr;
        }

        .button-group {
            flex-direction: column;
        }

        .container {
            margin: 10px;
        }

        .form-container {
            padding: 20px;
        }

        .integrante-detalles {
            flex-direction: column;
            gap: 5px;
        }

        .integrante-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .integrante-actions {
            margin-top: 10px;
            align-self: flex-end;
        }

        .input-group {
            flex-direction: column;
        }
    }
/* Logo Animacion*/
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


    .contador-aviso { color: #f59e42 !important; font-weight: 600; }
.contador-peligro { color: #e11d48 !important; font-weight: 700; }
</style>
</head>
<body class="bg-gray-100">
    <!-- Modal para registro rápido de persona (estilo emergente) -->
    <div class="modal fade" id="modalRegistroRapido" tabindex="-1" role="dialog" aria-labelledby="modalRegistroRapidoLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalRegistroRapidoLabel"><i class="fas fa-user-plus"></i> Registro Rápido de Persona</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="formRegistroRapido" style="padding: 0 4px 0 4px;">
              @csrf
              <input type="hidden" id="campo_destino" value="">

              <!-- Notificación de información -->
              <div class="notification notification-info mb-4" id="alertaRegistroRapido">
                <div class="notification-icon">

                  <img src="{{ asset('imagen/inicio/logo.png') }}"
             alt="Logo DITT"

                  <img src="{{ asset('images/inicio/logo.png') }}"
             alt="Logo DITT"

             class="logo-ditt-diamante">
                </div>
                <div class="notification-content">
                  <div class="notification-title">Registro necesario</div>
                  <div class="notification-message">La persona con este DNI no está registrada. Por favor complete los datos para registrarla.</div>
                </div>
              </div>

              <!-- Notificación de error -->
              <div class="notification notification-error mb-4" id="alertaRapidoError" style="display:none">
                <div class="notification-icon">
                  <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="notification-content">
                  <div class="notification-title">Error</div>
                  <div class="notification-message">Mensaje de error aquí</div>
                </div>
                <button type="button" class="notification-close">
                  <i class="fas fa-times"></i>
                </button>
              </div>

              <!-- Notificación de éxito -->
              <div class="notification notification-success mb-4" id="alertaRapidoExito" style="display:none">
                <div class="notification-icon">
                  <i class="fas fa-check-circle"></i>
                </div>
                <div class="notification-content">
                  <div class="notification-title">Éxito</div>
                  <div class="notification-message">Persona registrada correctamente</div>
                </div>
                <button type="button" class="notification-close">
                  <i class="fas fa-times"></i>
                </button>
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">DNI <span class="required">*</span></label>
                    <input type="text" class="form-control" id="dni_rapido" name="nro_doc" required autocomplete="off" maxlength="8" pattern="\d{8}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Tipo de Persona <span class="required">*</span></label>
                    <select class="form-control" id="tipo_persona_rapido" name="id_tipo_persona" required>
                      <option value="1">Estudiante</option>
                      <option value="2">Docente</option>
                      <option value="3">Administrativo</option>
                      <option value="4" selected>Externo</option>
                    </select>
                  </div>
                </div>
                <!-- CAMPOS DINÁMICOS SEGÚN TIPO DE PERSONA -->
                <!-- Estudiante/Docente -->
                <div class="col-md-12 d-none" id="grupo-escuela-facultad">
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label>Escuela <span class="required">*</span></label>
                      <select class="form-control" name="id_escuela" id="id_escuela_rapido" required>
                        <option value="">Seleccione...</option>
                        @foreach($escuelas as $escuela)
                            <option value="{{ $escuela->id_escuela }}">
                                {{ $escuela->nombre }} ({{ $escuela->abreviatura }})
                            </option>
                        @endforeach
                      </select>
                    </div>
                    <!-- Campo de código solo para estudiantes -->
                    <div class="form-group col-md-6" id="grupo-codigo-estudiante" style="display: none;">
                      <label>Código de Estudiante <span class="required">*</span></label>
                      <input type="text" class="form-control" name="codigo_estudiante" id="codigo_estudiante" maxlength="20" placeholder="Ingrese el código de estudiante">
                    </div>
                  </div>
                </div>
                <!-- Administrativo -->
                <div class="col-md-12 d-none" id="grupo-dependencia">
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label>Dependencia/Oficina <span class="required">*</span></label>
                      <select class="form-control" name="id_oficina" id="id_oficina_rapido">
                        <option value="">Seleccione...</option>
                        @foreach($oficinas as $oficina)
                            <option value="{{ $oficina->id }}">{{ $oficina->nombre }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group col-md-6">
                      <label>Cargo <span class="required">*</span></label>
                      <select class="form-control" name="cargo" id="id_cargo_rapido">
    <option value="">Seleccione...</option>
    @foreach($cargos as $cargo)
        <option value="{{ $cargo->id_cargo }}">{{ $cargo->nombre }}</option>
    @endforeach
</select>
                    </div>
                  </div>
                </div>
                <!-- Externo -->
                <div class="col-md-12 d-none" id="grupo-externo">
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label>Institución/Empresa <span class="required">*</span></label>
                      <input type="text" class="form-control" name="institucion" id="institucion_rapido">
                    </div>
                  </div>
                </div>
                <!-- FIN CAMPOS DINÁMICOS -->

<script>
// Delegación robusta para campos dinámicos según tipo de persona
$(document).on('change', '#tipo_persona_rapido', function() {
    let tipo = $(this).val();
    $('#grupo-escuela-facultad').addClass('d-none');
    $('#grupo-dependencia').addClass('d-none');
    $('#grupo-externo').addClass('d-none');
    $('#grupo-codigo-estudiante').hide();

    if (tipo === '1' || tipo === '2') {
        $('#grupo-escuela-facultad').removeClass('d-none');
        // Mostrar campo de código solo para estudiantes (tipo 1)
        if (tipo === '1') {
            $('#grupo-codigo-estudiante').show();
            $('#codigo_estudiante').prop('required', true);
        } else {
            $('#codigo_estudiante').prop('required', false);
        }
    } else if (tipo === '3') {
        $('#grupo-dependencia').removeClass('d-none');
    } else if (tipo === '4') {
        $('#grupo-externo').removeClass('d-none');
    }
});
$(document).ready(function() {
    $('#tipo_persona_rapido').trigger('change');
});
</script>

                <div class="col-md-12">
                  <div class="form-group mb-3">
                    <label class="mb-1">Nombres Completos <span class="required">*</span></label>
                    <input type="text" class="form-control" name="nombres" required autocomplete="off">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Fecha de Nacimiento <span class="required">*</span></label>
                    <input type="date" class="form-control" name="fecha_nacimiento" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Género</label>
                    <select class="form-control" name="id_genero">
                      <option value="1">Masculino</option>
                      <option value="2">Femenino</option>
                      <option value="3">Otro</option>
                      <option value="4">No seleccionado</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Correo <span class="required">*</span></label>
                    <input type="email" class="form-control"  name="correo" autocomplete="off">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Teléfono <span class="required">*</label>
                    <input type="text" class="form-control" name="telefono" autocomplete="off">
                  </div>
                </div>
              </div>
              <input type="hidden" name="id_tipo_doc_person" value="1"> <!-- 1 = DNI -->
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" id="btnGuardarRapido">
              <i class="fas fa-save"></i> Guardar y Seleccionar
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="container">
        <div class="header">
            <h1>
                <img src="{{ asset('images/inicio/logo.png') }}"
             alt="Logo DITT"

               <img src="{{ asset('images/inicio/logo.png') }}"
             alt="Logo DITT"

             class="logo-ditt-diamante">
                REGISTRO DE PROYECTO</h1>
            <p>Datos Generales de Proyectos con Potencial de Innovación</p>
        </div>

        <!-- Componente de notificación de éxito -->
        @if(session('success'))
            <div class="notification notification-success">
                <div class="notification-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="notification-content">
                    <h4 class="notification-title">{{ session('success') }}</h4>
                    <p class="notification-message">El proyecto ha sido registrado en el sistema correctamente.</p>
                    @if(session('proyecto_id'))
                        <!-- Campo hidden para guardar el ID del proyecto -->
                        <input type="hidden" id="proyecto_id_hidden" value="{{ session('proyecto_id') }}">
                        <div class="mt-3">
                            <a href="{{ route('vinculacion.create', ['id' => session('proyecto_id')]) }}" class="btn btn-primary">
                                <i class="fas fa-arrow-right"></i> Siguiente: Registrar Vinculación
                            </a>
                        </div>
                    @endif
                </div>
                <button class="notification-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <!-- Componente de notificación de error -->
        @if($errors->any())
            <div class="notification notification-error">
                <div class="notification-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="notification-content">
                    <h4 class="notification-title">Por favor corrige los siguientes errores:</h4>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="notification-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <!-- Componente de notificación de éxito (oculto por defecto) -->
        <div id="mensajeExito" class="notification notification-success" style="display: none;">
            <div class="notification-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="notification-content">
                <h4 class="notification-title">Operación exitosa</h4>
                <p class="notification-message" id="textoExito"></p>
            </div>
            <button class="notification-close" onclick="document.getElementById('mensajeExito').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Componente de notificación de error (oculto por defecto) -->
        <div id="mensajeError" class="notification notification-error" style="display: none;">
            <div class="notification-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="notification-content">
                <h4 class="notification-title">Error</h4>
                <p class="notification-message" id="textoError"></p>
            </div>
            <button class="notification-close" onclick="document.getElementById('mensajeError').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Formulario de registro de proyecto -->
        <form method="POST" action="{{ route('proyecto.store') }}" id="proyectoForm">
            @csrf
            <!-- Campo oculto para integrantes -->
            <input type="hidden" name="integrantes" id="integrantesData">

            <div class="form-section card-info">
                <div class="section-title">
                    <i class="fas fa-info-circle"></i> Información General del Proyecto
                </div>
                <div class="form-grid-2">
                    <div class="form-group full-width">
                        <label for="titulo">Título del Proyecto <span class="required">*</span></label>
                        <input type="text" id="titulo" name="titulo" class="form-control" value="{{ old('titulo') }}" maxlength="255" required placeholder="Ingrese el título del proyecto">
                        @error('titulo')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="id_linea_investigacion">Línea de Investigación <span class="required">*</span></label>
                        <select name="id_linea_investigacion" id="id_linea_investigacion" class="form-control input-lg" required>
                            <option value="">Seleccione una línea...</option>
                            @foreach($lineasInvestigacion as $linea)
                                <option value="{{ $linea->id_linea_investigacion }}" {{ old('id_linea_investigacion') == $linea->id_linea_investigacion ? 'selected' : '' }}>{{ $linea->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_linea_investigacion')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="id_sublinea_investigacion">Sub-Línea de Investigación <span class="required">*</span></label>
                        <select id="id_sublinea_investigacion" name="id_sublinea_investigacion" class="form-control @error('id_sublinea_investigacion') is-invalid @enderror" required>
                                <option value="">Seleccione una sublínea...</option>
                            </select>{{-- Opciones se llenan por JS --}}
                        </select>
                        @error('id_sublinea_investigacion')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="nombre_comercial">Nombre Comercial (si lo tuviera)</label>
                        <input type="text" id="nombre_comercial" name="nombre_comercial" class="form-control input-lg" value="{{ old('nombre_comercial') }}" maxlength="255" placeholder="Ejemplo: DataVision, EduTech, etc.">
                        <div class="form-help">Opcional - Solo si ya tiene un nombre comercial definido</div>
                    </div>
                    <div class="form-group">
                        <label for="id_escuela">Escuela/Carrera Profesional <span class="required">*</span></label>
                        <select id="id_escuela" name="id_escuela" class="form-control input-lg" required>
                            <option value="">Seleccione una escuela</option>
                            @forelse($escuelas as $escuela)
                                <option value="{{ $escuela->id_escuela }}" {{ old('id_escuela') == $escuela->id_escuela ? 'selected' : '' }}>{{ $escuela->nombre }}@if(isset($escuela->abreviatura) && $escuela->abreviatura) ({{ $escuela->abreviatura }})@endif</option>
                            @empty
                                <option value="" disabled>No hay escuelas disponibles</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_tipo_proyecto">Tipo de proyecto</label>
                        <select id="id_tipo_proyecto" name="id_tipo_proyecto" class="form-control input-lg">
                            <option value="">Seleccione un tipo</option>
                            @forelse($tiposProyecto as $tipo)
                                <option value="{{ $tipo->id_tipo_proyecto }}" {{ old('id_tipo_proyecto') == $tipo->id_tipo_proyecto ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @empty
                                <option value="" disabled>Tipos no configurados</option>
                            @endforelse
                        </select>
                        <div class="form-help">Opcional</div>
                    </div>
                    <div class="form-group">
                        <label for="id_trl">TRL (Technology Readiness Level)</label>
                        <select id="id_trl" name="id_trl" class="form-control input-lg">
                            <option value="">Seleccione un TRL</option>
                            @php
                                $trl_descripciones = [
                                    1 => 'Principio básico observado',
                                    2 => 'Concepto tecnológico formulado',
                                    3 => 'Prueba experimental de concepto',
                                    4 => 'Validación de tecnología en laboratorio',
                                    5 => 'Validación de tecnología en entorno relevante',
                                    6 => 'Demostración de sistema/subsistema en entorno relevante',
                                    7 => 'Demostración de sistema en entorno real',
                                    8 => 'Sistema completo y calificado',
                                    9 => 'Producto funcionando en el mundo real',
                                ];
                            @endphp
                            @foreach($trl_descripciones as $num => $desc)
                                <option value="{{ $num }}" {{ old('id_trl') == $num ? 'selected' : '' }}>{{ $num }} - {{ $desc }}</option>
                            @endforeach
                        </select>
                        <div class="form-help">Opcional - Selecciona el nivel de madurez tecnológica del proyecto (TRL 1 a 9)</div>
                    </div>
                    <div class="form-group">
                        <label for="id_fase">Fase/Unidad <span class="required">*</span></label>
                        <select name="id_fase" id="id_fase" class="form-control" required>
                            <option value="">Seleccione una fase...</option>
                            @foreach($fases as $fase)
                                <option value="{{ $fase->id }}">{{ $fase->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN DE INTEGRANTES -->
            <div class="form-section card-info">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="section-title"><i class="fas fa-users"></i> Integrantes del Proyecto</h3>
                    <div id="contadorIntegrantes" class="badge bg-secondary"><i class="fas fa-users"></i> 0 integrantes agregados</div>
                </div>

                    <!-- Formulario para agregar integrantes -->
                    <div class="integrante-form p-4 form-card">
                        <h4 class="form-subtitle"><i class="fas fa-user-plus"></i> Agregar Integrante</h4>
                        <div class="form-grid-2">
                            <!-- Campo oculto para ID de persona -->
                            <input type="hidden" id="persona_id" name="persona_id" value="">

                            <div class="form-group">
                                <label for="integrante_dni">DNI <span class="required">*</span></label>
                                <div class="input-group dni-input-group">
                                    <input type="text" id="integrante_dni" class="form-control" maxlength="8" pattern="[0-9]{8}" placeholder="12345678">
                                    <input type="hidden" id="persona_id" name="persona_id">
                                    <div class="input-group-append">
                                        <button class="btn btn-light search-button" type="button" id="buscarDniIntegrante">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                    <button class="btn btn-outline-success ms-2" type="button" id="btnAgregarPersona" title="Registrar persona" style="display:none;height:38px;width:38px;align-items:center;justify-content:center;padding:0;border-radius:50%;"><i class="fas fa-user-plus"></i></button>
                                </div>
                                <div class="error-message" id="error_dni"></div>
                                <div class="success-message" id="success_dni" style="display: none;"></div>
                            </div>

                            <div class="form-group">
                                <label for="vinculo_universidad">Vínculo con la Universidad <span class="required">*</span></label>
                                <select id="vinculo_universidad" name="vinculo_universidad" class="form-control">
                                    <option value="">Seleccione vínculo</option>
                                    <option value="Docente">Docente</option>
                                    <option value="Estudiante">Estudiante</option>
                                    <option value="Personal Administrativo">Personal Administrativo</option>
                                </select>
                                <div class="error-message" id="error_vinculo"></div>
                            </div>

                            <div class="form-group full-width">
                                <label for="integrante_nombre">Nombres y Apellidos <span class="required">*</span></label>
                                <input type="text" id="integrante_nombre" class="form-control" maxlength="255" placeholder="Nombres y apellidos del integrante" readonly>
                                <div class="error-message" id="error_nombre"></div>
                            </div>

                            <!-- Campos ocultos para correo y celular -->
                            <div class="form-group wide-field" id="correo_container" style="display: none;">
                                <label for="integrante_correo">Correo electrónico <span class="required">*</span></label>
                                <input type="email" id="integrante_correo" class="form-control" maxlength="255" placeholder="correo@ejemplo.com">
                                <div class="error-message" id="error_correo"></div>
                            </div>

                            <div class="form-group" id="celular_container" style="display: none;">
                                <label for="integrante_celular">Celular</label>
                                <input type="text" id="integrante_celular" class="form-control" maxlength="9" placeholder="Celular (opcional)">
                                <div class="error-message" id="error_celular"></div>
                            </div>
                        </div>
                        <div class="button-group mt-4 justify-content-end">
                            <button type="button" class="btn btn-primary btn-lg" id="btnAgregarIntegrante">
                                <i class="fas fa-user-plus"></i> Agregar Integrante
                            </button>
                            <div class="success-message mt-2" id="mensajeExito">
                                <i class="fas fa-check"></i> <span id="textoExito"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de integrantes -->
                    <div class="integrantes-lista" id="listaIntegrantes">
    <!-- Aquí van las tarjetas de integrantes -->
</div>
<div class="empty-state" id="emptyState">
    <i class="fas fa-users"></i>
    <h4>No hay integrantes agregados</h4>
    <p>Utiliza el formulario de arriba para agregar integrantes al proyecto.</p>
</div>
                </div>

                <div class="form-section card-info">
                    <div class="section-title">
                        <i class="fas fa-calendar-alt"></i> Fechas y Presupuesto
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="fecha_inicio">Fecha de Inicio del Proyecto <span class="required">*</span></label>
                            <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control input-lg" value="{{ old('fecha_inicio') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="fecha_fin">Fecha de Finalización (estimada)</label>
                            <input type="date" id="fecha_fin" name="fecha_fin" class="form-control input-lg" value="{{ old('fecha_fin') }}">
                            <div class="form-help">Opcional - Fecha estimada de finalización</div>
                        </div>
                        <div class="form-group">
                            <label for="presupuesto">Presupuesto Estimado (S/.)</label>
                            <input type="number" id="presupuesto" name="presupuesto" class="form-control input-lg" value="{{ old('presupuesto') }}" min="0" step="0.01" placeholder="0.00">
                            <div class="form-help">Opcional - Presupuesto en soles</div>
                        </div>
                    </div>
                </div>

                <div class="form-section card-info">
                    <div class="section-title">
                        <i class="fas fa-file-alt"></i> Descripción del Proyecto
                    </div>
                    <div class="form-group">
                        <label for="problema">Problema <span class="required">*</span>
    <a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" title="Problema" data-content="Describe de manera clara y precisa el problema real y concreto que busca resolver el proyecto. Evita generalidades y asegúrate de que esté alineado con los desafíos del entorno o sector al que se dirige.">
        <i class="fas fa-question-circle text-info" style="cursor:pointer;"></i>
    </a>
</label>
<div x-data="{ count: '{{ strlen(old('problema', '')) }}', maxLength: 600 }" x-init="$refs.textarea.addEventListener('input', () => { count = $refs.textarea.value.length })">
    <textarea id="problema" name="problema" class="form-control" rows="2" maxlength="600" required placeholder="1) El problema que busca resolver" x-ref="textarea">{{ old('problema') }}</textarea>
    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Incluya problema de manera clara y concisa</span>
        <span class="char-count" id="problema_count"></span>
    </div>
</div>
                    </div>
                    <div class="form-group">
                        <label for="beneficiario">Beneficiario Directo <span class="required">*</span>
    <a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" title="Beneficiario Directo" data-content="Indica quiénes serán las personas, grupos u organizaciones que se beneficiarán directamente con la implementación del proyecto. Sé específico y cuantificable si es posible (por ejemplo: estudiantes de tal facultad, agricultores de determinada zona, etc.).">
        <i class="fas fa-question-circle text-info" style="cursor:pointer;"></i>
    </a>
</label>
                        <div x-data="{ count: '{{ strlen(old('beneficiario', '')) }}', maxLength: 600 }" x-init="$refs.textarea.addEventListener('input', () => { count = $refs.textarea.value.length })">
    <textarea id="beneficiario" name="beneficiario" class="form-control" rows="2" maxlength="600" required placeholder="2) ¿Quiénes serán los beneficiarios directos" x-ref="textarea">{{ old('beneficiario') }}</textarea>
    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Incluya beneficiarios de manera clara y concisa</span>
        <span class="char-count" id="beneficiario_count"></span>

    </div>
</div>
                    </div>
                    <div class="form-group">
                        <label for="solucion">Solución Propuesta <span class="required">*</span>
    <a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" title="Solución Propuesta" data-content="Explica de forma concisa y comprensible cuál es la propuesta de solución que plantea el proyecto frente al problema identificado. Menciona si se trata de una innovación tecnológica, de proceso, de producto o de servicio.">
        <i class="fas fa-question-circle text-info" style="cursor:pointer;"></i>
    </a>
</label>
                        <textarea id="solucion" name="solucion" class="form-control" rows="2" maxlength="600" required placeholder="3) ¿Cuál es la solución que propone...">{{ old('solucion') }}</textarea>
                        <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
    <span>Incluya solución propuesta de manera clara y concisa</span>
    <span class="char-count" id="solucion_count"></span>
</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="objetivo">Objetivo General</label>
                        <textarea id="objetivo" name="objetivo" class="form-control" rows="3" maxlength="600" placeholder="¿Cuál es el objetivo principal del proyecto?">{{ old('objetivo') }}</textarea>
                        <div class="form-help"><span>Enuncie el objetivo principal de su proyecto</span></div>
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción Detallada del Proyecto <span class="required">*</span></label>
                        <textarea id="descripcion" name="descripcion" class="form-control" rows="7" maxlength="600" required placeholder="Describa detalladamente el proyecto, sus objetivos, metodología y alcance...">{{ old('descripcion') }}</textarea>
                        <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
    <span>Proporcione una descripción completa del proyecto</span>
    <span class="char-count" id="descripcion_count"></span>
</div>
                    </div>
                    <div class="button-group mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5" id="submitBtn">
                            <i class="fas fa-rocket"></i> <span class="btn-text">Continuar</span>
                            <i class="fas fa-spinner fa-spin loading" id="loadingIcon"></i>
                        </button>
                        <a href="{{ route('login') }}" class="btn btn-secondary btn-lg ml-3">
                            <i class="fas fa-arrow-left"></i> Volver al Login
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>

 <script>
    // ========== GESTIÓN DE INTEGRANTES ==========

    class GestorIntegrantes {
        constructor() {
            this.integrantes = [];
            this.cargarDesdeLocalStorage();
            this.inicializarEventos();
            this.actualizarUI();
        }

        inicializarEventos() {
            // Botón agregar integrante
            document.getElementById('btnAgregarIntegrante').addEventListener('click', () => {
                this.agregarIntegrante();
            });

            // Validaciones en tiempo real
            document.getElementById('integrante_dni').addEventListener('input', (e) => {
                this.validarDNI(e.target.value);
            });

            document.getElementById('integrante_nombre').addEventListener('input', (e) => {
                this.validarNombre(e.target.value);
            });

            document.getElementById('integrante_correo').addEventListener('input', (e) => {
                this.validarCorreo(e.target.value);
            });

            document.getElementById('integrante_celular').addEventListener('input', (e) => {
                this.validarCelular(e.target.value);
            });

            // Limpiar errores al hacer focus
            ['integrante_dni', 'integrante_nombre', 'integrante_correo', 'integrante_celular'].forEach(id => {
                document.getElementById(id).addEventListener('focus', () => {
                    this.ocultarError(id.replace('integrante_', ''));
                });
            });
        }

        cargarDesdeLocalStorage() {
            try {
                const data = localStorage.getItem('integrantes_proyecto');
                this.integrantes = data ? JSON.parse(data) : [];
            } catch (error) {
                console.error('Error al cargar integrantes desde localStorage:', error);
                this.integrantes = [];
            }
        }

        guardarEnLocalStorage() {
            try {
                localStorage.setItem('integrantes_proyecto', JSON.stringify(this.integrantes));
            } catch (error) {
                console.error('Error al guardar integrantes en localStorage:', error);
            }
        }

        validarDNI(dni) {
            if (!dni.trim()) {
                this.mostrarError('dni', 'El DNI es obligatorio');
                return false;
            }

            if (!/^\d{8}$/.test(dni)) {
                this.mostrarError('dni', 'El DNI debe tener exactamente 8 dígitos');
                return false;
            }

            if (this.integrantes.some(i => i.dni === dni)) {
                this.mostrarError('dni', 'Este DNI ya fue agregado');
                return false;
            }

            this.ocultarError('dni');
            return true;
        }

        validarNombre(nombre) {
            if (!nombre.trim()) {
                this.mostrarError('nombre', 'El nombre es obligatorio');
                return false;
            }

            if (nombre.trim().length < 3) {
                this.mostrarError('nombre', 'El nombre debe tener al menos 3 caracteres');
                return false;
            }

            this.ocultarError('nombre');
            return true;
        }

        validarCorreo(correo) {
            if (!correo.trim()) {
                this.mostrarError('correo', 'El correo electrónico es obligatorio');
                return false;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(correo)) {
                this.mostrarError('correo', 'El correo electrónico no es válido');
                return false;
            }

            if (this.integrantes.some(i => i.correo === correo)) {
                this.mostrarError('correo', 'Este correo ya fue agregado');
                return false;
            }

            this.ocultarError('correo');
            return true;
        }

        validarCelular(celular) {
            if (celular.trim() === '') {
                this.ocultarError('celular');
                return true;
            }

            if (!/^9\d{8}$/.test(celular)) {
                this.mostrarError('celular', 'El celular debe empezar con 9 y tener 9 dígitos');
                return false;
            }

            this.ocultarError('celular');
            return true;
        }

        mostrarError(campo, mensaje) {
            const errorElement = document.getElementById(`error_${campo}`);
            if (errorElement) {
                errorElement.textContent = mensaje;
                errorElement.style.display = 'block';
            } else {
                const mensajeError = document.getElementById('mensajeError');
                const textoError = document.getElementById('textoError');
                if (mensajeError && textoError) {
                    textoError.textContent = mensaje;
                    mensajeError.style.display = 'block';
                    setTimeout(() => {
                        mensajeError.style.display = 'none';
                    }, 5000);
                }
            }
        }

        ocultarError(campo) {
            const errorElement = document.getElementById(`error_${campo}`);
            if (errorElement) {
                errorElement.style.display = 'none';
            }
        }

        agregarIntegrante() {
            if (this.integrantes.length >= 15) {
                this.mostrarError('dni', 'No se pueden agregar más de 15 integrantes al proyecto');
                return;
            }

            const dni = document.getElementById('integrante_dni').value.trim();
            const nombre = document.getElementById('integrante_nombre').value.trim();
            const vinculo = document.getElementById('vinculo_universidad').value;
            const persona_id = document.getElementById('persona_id').value;
            const correo = document.getElementById('integrante_correo').value.trim();
            const celular = document.getElementById('integrante_celular').value.trim();

            if (!dni || !nombre || !vinculo) {
                if (!dni) this.mostrarError('dni', 'El DNI es obligatorio');
                if (!nombre) this.mostrarError('nombre', 'El nombre es obligatorio');
                if (!vinculo) this.mostrarError('vinculo', 'Debe seleccionar un vínculo');
                return;
            }

            if (this.integrantes.find(i => i.dni === dni)) {
                this.mostrarError('dni', 'Ya existe un integrante con este DNI');
                return;
            }

            const integrante = {
                dni: dni,
                nombre: nombre,
                correo: correo,
                celular: celular || null,
                vinculo_universidad: vinculo,
                persona_id: persona_id || null,
                id_temporal: Date.now()
            };

            this.integrantes.push(integrante);
            this.guardarEnLocalStorage();
            this.actualizarUI();
            this.limpiarFormulario();
            this.mostrarMensajeExito(`Integrante ${nombre} agregado correctamente`);

            const contador = document.getElementById('contadorIntegrantes');
            if (contador) {
                const total = this.integrantes.length;
                contador.innerHTML = `<i class="fas fa-users"></i> ${total} integrante${total !== 1 ? 's' : ''} agregado${total !== 1 ? 's' : ''}`;
                if (total >= 3) {
                    contador.classList.add('success-count');
                } else {
                    contador.classList.remove('success-count');
                }
            }
        }

        eliminarIntegrante(idTemporal) {
    this.integrantes = this.integrantes.filter(i => i.id_temporal !== idTemporal);
    this.guardarEnLocalStorage();
    this.actualizarUI();
    if (this.integrantes.length === 0) {
        const emptyState = document.getElementById('emptyState');
        const lista = document.getElementById('listaIntegrantes');
        if (emptyState) emptyState.style.display = 'block';
        if (lista) lista.innerHTML = '';
    }
    this.mostrarMensajeExito('Integrante eliminado correctamente');
}



agregarIntegrante() {
    if (this.integrantes.length >= 15) {
        this.mostrarError('dni', 'No se pueden agregar más de 15 integrantes al proyecto');
        return;
    }

    const dni = document.getElementById('integrante_dni').value.trim();
    const nombre = document.getElementById('integrante_nombre').value.trim();
    const vinculo = document.getElementById('vinculo_universidad').value;
    const persona_id = document.getElementById('persona_id').value;
    const correo = document.getElementById('integrante_correo').value.trim();
    const celular = document.getElementById('integrante_celular').value.trim();

    if (!dni || !nombre || !vinculo) {
        if (!dni) this.mostrarError('dni', 'El DNI es obligatorio');
        if (!nombre) this.mostrarError('nombre', 'El nombre es obligatorio');
        if (!vinculo) this.mostrarError('vinculo', 'Debe seleccionar un vínculo');
        return;
    }

    if (this.integrantes.find(i => i.dni === dni)) {
        this.mostrarError('dni', 'Ya existe un integrante con este DNI');
        return;
    }

    const integrante = {
        dni: dni,
        nombre: nombre,
        correo: correo,
        celular: celular || null,
        vinculo_universidad: vinculo,
        id_persona: persona_id,  // Cambiado de persona_id a id_persona para coincidir con el backend
        id_temporal: Date.now()
    };

    this.integrantes.push(integrante);
    this.guardarEnLocalStorage();
    this.actualizarUI();
    this.limpiarFormulario();
    this.mostrarMensajeExito(`Integrante ${nombre} agregado correctamente`);

    const contador = document.getElementById('contadorIntegrantes');
    if (contador) {
        const total = this.integrantes.length;
        contador.innerHTML = `<i class=\"fas fa-users\"></i> ${total} integrante${total !== 1 ? 's' : ''} agregado${total !== 1 ? 's' : ''}`;
        if (total >= 3) {
            contador.classList.add('success-count');
        } else {
            contador.classList.remove('success-count');
        }
    }
}

        limpiarFormulario() {
            document.getElementById('integrante_dni').value = '';
            document.getElementById('integrante_nombre').value = '';
            document.getElementById('integrante_correo').value = '';
            document.getElementById('integrante_celular').value = '';
            const vinculoSelect = document.getElementById('vinculo_universidad');
            if (vinculoSelect) {
                vinculoSelect.value = '';
                vinculoSelect.disabled = false;
            }
            ['dni', 'nombre', 'correo', 'celular'].forEach(campo => {
                this.ocultarError(campo);
            });
        }

        mostrarMensajeExito(mensaje) {
            const elemento = document.getElementById('mensajeExito');
            const texto = document.getElementById('textoExito');
            if (elemento && texto) {
                texto.textContent = mensaje;
                elemento.style.display = 'block';
                elemento.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => {
                    elemento.style.display = 'none';
                }, 5000);
            }
        }

        actualizarUI() {
            this.actualizarContador();
            this.actualizarLista();
            this.actualizarCampoOculto();
        }

        actualizarContador() {
            const contador = document.getElementById('contadorIntegrantes');
            if (contador) {
                const total = this.integrantes.length;
                contador.innerHTML = `<i class="fas fa-users"></i> ${total} integrante${total !== 1 ? 's' : ''} agregado${total !== 1 ? 's' : ''}`;
            }
        }

        actualizarLista() {
            const lista = document.getElementById('listaIntegrantes');
            const emptyState = document.getElementById('emptyState');
            if (!lista) return;
            if (this.integrantes.length === 0) {
    // Elimina cualquier hijo previo (tarjetas, nodos, etc)
    while (lista.firstChild) {
        lista.removeChild(lista.firstChild);
    }
    if (emptyState) emptyState.style.display = 'block';
    return;
}
if (emptyState) emptyState.style.display = 'none';
            if (emptyState) {
                emptyState.style.display = 'none';
            }
            lista.innerHTML = this.integrantes.map(integrante => `
                <div class="integrante-item">
                    <div class="integrante-info">
                        <div class="integrante-nombre">
                            <i class="fas fa-user"></i> ${integrante.nombre}
                        </div>
                        <div class="integrante-detalles">
                            <span><i class="fas fa-id-card"></i> DNI: ${integrante.dni}</span>
                            <span><i class="fas fa-envelope"></i> ${integrante.correo}</span>
                            ${integrante.celular ? `<span><i class="fas fa-phone"></i> ${integrante.celular}</span>` : ''}
                            ${integrante.vinculo_universidad ? `<span><i class="fas fa-university"></i> ${integrante.vinculo_universidad}</span>` : ''}
                        </div>
                    </div>
                    <div class="integrante-actions">

                        <button type="button" class="btn btn-danger btn-sm" onclick="gestor.eliminarIntegrante(${integrante.id_temporal})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        actualizarCampoOculto() {
            const campo = document.getElementById('integrantesData');
            if (campo) {
                campo.value = JSON.stringify(this.integrantes);
            }
        }

        limpiarLocalStorage() {
            localStorage.removeItem('integrantes_proyecto');
            this.integrantes = [];
            this.actualizarUI();
        }

        validarIntegrantes() {
            return this.integrantes.length >= 1;
        }
    }

    const gestor = new GestorIntegrantes();

    // Sincronizar integrantes desde Livewire Wizard
    window.addEventListener('sincronizar-integrantes', function(event) {
        if (event.detail && event.detail.integrantes) {
            gestor.integrantes = event.detail.integrantes;
            gestor.actualizarUI(); // fuerza limpieza y recálculo total
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const btnRealAgregarIntegranteToList = document.getElementById('btnRealAgregarIntegrante');
        if (btnRealAgregarIntegranteToList) {
            console.log('Conectando evento click a btnRealAgregarIntegrante');
            btnRealAgregarIntegranteToList.addEventListener('click', function() {
                console.log('Botón Agregar a la Lista clickeado');
                gestor.agregarIntegrante();
            });
        }

        const textareas = document.querySelectorAll('textarea[maxlength]');
        textareas.forEach(textarea => {
            const countElement = document.getElementById(`${textarea.id}_count`);
            const max = 600;
            if (countElement) {
                const actualizarColorContador = (valor) => {
                    const restante = max - valor;
                    countElement.classList.remove('contador-aviso', 'contador-peligro');
                    if (restante <= max * 0.1) {
                        countElement.classList.add('contador-peligro');
                    } else if (restante <= max * 0.2) {
                        countElement.classList.add('contador-aviso');
                    }
                };
                 //Inicializa el contador correctamente
                countElement.textContent = `${textarea.value.length} / ${max} caracteres`;
                actualizarColorContador(textarea.value.length);
                textarea.addEventListener('input', function() {
                    countElement.textContent = `${this.value.length} / ${max} caracteres`;
                    actualizarColorContador(this.value.length);
                });
            }
        });
    });

    function showModalRegistroRapido(dniValue, targetNameFieldId, targetIdFieldId) {
        const modal = $('#modalRegistroRapido');
        const form = $('#formRegistroRapido');

        if (form.length > 0) {
            form[0].reset(); // Reset previous values
        }

        const dniModalInput = $('#dni_rapido_modal');
        if (dniModalInput.length > 0) {
            dniModalInput.val(dniValue || ''); // Set DNI
            if (dniValue) {
                dniModalInput.prop('readonly', true); // Make DNI readonly if prefilled
            } else {
                dniModalInput.prop('readonly', false);
            }
        }

        // Store target field IDs
        if (modal.length > 0) {
            modal.data('targetFieldName', targetNameFieldId);
            modal.data('targetFieldId', targetIdFieldId);
        }

        // Clear previous alerts in modal
        const alertaError = $('#alertaRapidoError');
        if (alertaError.length > 0) alertaError.hide();
        const alertaExito = $('#alertaRapidoExito');
        if (alertaExito.length > 0) alertaExito.hide();
        const alertaInfo = $('#alertaRegistroRapido');
        if (alertaInfo.length > 0) alertaInfo.show(); // Show default info

        if (modal.length > 0) {
            modal.modal('show');
        }
    }

    // ========== DNI SEARCH LOGIC ==========
    document.addEventListener('DOMContentLoaded', function() {
        const buscarDniBtn = document.getElementById('buscarDniIntegrante');
        const integranteDniInput = document.getElementById('integrante_dni');
        const integranteNombreInput = document.getElementById('integrante_nombre');
        const personaIdInput = document.getElementById('persona_id');
        const btnRealAgregarIntegrante = document.getElementById('btnRealAgregarIntegrante');
        const btnAgregarPersona = document.getElementById('btnAgregarPersona');
        const successDniMsg = document.getElementById('success_dni');
        const errorDniMsg = document.getElementById('error_dni');
        const correoContainer = document.getElementById('integrante_correo_container');
        const celularContainer = document.getElementById('integrante_celular_container');

        function showGlobalSuccess(message) {
            if (typeof gestor !== 'undefined' && gestor.mostrarMensajeExito) {
                gestor.mostrarMensajeExito(message);
            } else {
                console.log("SUCCESS: " + message);
            }
        }

        function showGlobalError(message) {
            if (typeof gestor !== 'undefined' && gestor.mostrarError) {
                gestor.mostrarError('global', message);
            } else {
                console.error("ERROR: " + message);
            }
        }

        function showInlineDniSuccess(message) {
            if (successDniMsg) {
                successDniMsg.textContent = message;
                successDniMsg.style.display = 'block';
            }
            if (errorDniMsg) errorDniMsg.style.display = 'none';
        }

        function showInlineDniError(message) {
            if (errorDniMsg) {
                errorDniMsg.textContent = message;
                errorDniMsg.style.display = 'block';
            }
            if (successDniMsg) successDniMsg.style.display = 'none';
        }

        function resetIntegranteFormStateForSearch() {
            integranteNombreInput.value = '';
            integranteNombreInput.readOnly = true;
            personaIdInput.value = '';
            if(correoContainer) correoContainer.style.display = 'none';
            if(celularContainer) celularContainer.style.display = 'none';
            if(btnRealAgregarIntegrante) btnRealAgregarIntegrante.disabled = true;
            if(btnAgregarPersona) btnAgregarPersona.style.display = 'none';
            if (successDniMsg) successDniMsg.style.display = 'none';
            if (errorDniMsg) errorDniMsg.style.display = 'none';
            const mensajeExitoGlobal = document.getElementById('mensajeExito');
            if(mensajeExitoGlobal) mensajeExitoGlobal.style.display = 'none';
            const mensajeErrorGlobal = document.getElementById('mensajeError');
            if(mensajeErrorGlobal) mensajeErrorGlobal.style.display = 'none';
        }

        resetIntegranteFormStateForSearch();

        if (buscarDniBtn) {
            buscarDniBtn.addEventListener('click', function() {
                const dni = integranteDniInput.value.trim().replace(/[^0-9]/g, '');
                resetIntegranteFormStateForSearch(); // Resets fields and messages

                if (dni.length !== 8) {
                    showInlineDniError('El DNI debe tener 8 dígitos.');
                    integranteDniInput.focus();
                    return; // Stop if DNI is invalid
                }

                buscarDniBtn.disabled = true;
                buscarDniBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Buscando...';

                fetch(`/api/persona/buscar?dni=${dni}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().catch(() => response.text()).then(errorData => {
                            throw { status: response.status, data: errorData, isJsonResponse: typeof errorData === 'object' };
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success && data.nombre_completo) {
                        personaIdInput.value = data.id_persona || '';
                        integranteNombreInput.value = data.nombre_completo;
                        integranteNombreInput.readOnly = true;
                        if(correoContainer) correoContainer.style.display = 'none';
                        if(celularContainer) celularContainer.style.display = 'none';
                        showInlineDniSuccess('Persona encontrada: ' + data.nombre_completo + '. Puede agregarla a la lista.');
                        if(btnRealAgregarIntegrante) btnRealAgregarIntegrante.disabled = false;
                        if(btnAgregarPersona) btnAgregarPersona.style.display = 'none';
                        const btnRemover = document.getElementById('btnRemoverIntegranteAutocompletado');
                        if(btnRemover) btnRemover.style.display = 'inline-block';
                    } else {
                        showInlineDniError(data.message || 'DNI no encontrado. Puede registrar a la persona.');
                        integranteNombreInput.readOnly = false;
                        if(correoContainer) correoContainer.style.display = 'block';
                        if(celularContainer) celularContainer.style.display = 'block';
                        if(btnRealAgregarIntegrante) btnRealAgregarIntegrante.disabled = true;
                        // btnAgregarPersona is the button that triggers the modal, or the modal is shown directly
                        // showModalRegistroRapido handles the modal display
                        if(btnAgregarPersona) btnAgregarPersona.style.display = 'inline-block'; // Ensure this button's logic is correct for your UI
                        showModalRegistroRapido(dni, 'integrante_nombre', 'persona_id');
                    }
                })
                .catch(error => {
                    console.error('Error en búsqueda de DNI:', error);
                    let errorMessage = 'Error al buscar DNI. Intente nuevamente.';
                    if (error && error.status) {
                        if (error.isJsonResponse && error.data && error.data.message) {
                            errorMessage = error.data.message;
                        } else if (!error.isJsonResponse && typeof error.data === 'string') {
                            if (error.data.toLowerCase().includes("not found") || error.status === 404) {
                                errorMessage = 'Servicio de búsqueda no disponible o DNI no encontrado.';
                            } else {
                                 errorMessage = "Error del servidor. Por favor, intente más tarde.";
                                 console.error("Server error response (non-JSON):", error.data);
                            }
                        }
                    }
                    showInlineDniError(errorMessage);
                    integranteNombreInput.readOnly = false;
                    if(correoContainer) correoContainer.style.display = 'block';
                    if(celularContainer) celularContainer.style.display = 'block';
                    if(btnRealAgregarIntegrante) btnRealAgregarIntegrante.disabled = true;
                    if(btnAgregarPersona) btnAgregarPersona.style.display = 'inline-block';
                     showModalRegistroRapido(dni, 'integrante_nombre', 'persona_id'); // Show modal on error too, if appropriate
                })
                .finally(() => {
                    buscarDniBtn.disabled = false;
                    buscarDniBtn.innerHTML = '<i class="fas fa-search"></i> Buscar';
                });
            });
        }
    });

    // Inicializar contadores de caracteres
    document.addEventListener('DOMContentLoaded', function() {
        const campos = [
            { id: 'problema', max: 600 },
            { id: 'beneficiario', max: 600 },
            { id: 'solucion', max: 600 },
            { id: 'descripcion', max: 600 }
        ];
        campos.forEach(campo => {
            const textarea = document.getElementById(campo.id);
            const counter = document.getElementById(`${campo.id}_count`);
            if (textarea && counter) {
                function actualizarContador() {
                    const longitud = textarea.value.length;
                    counter.textContent = `${longitud} / ${campo.max} caracteres`;
                    if (longitud > campo.max * 0.9) {
                        counter.style.color = '#e74c3c';
                    } else if (longitud > campo.max * 0.75) {
                        counter.style.color = '#f39c12';
                    } else {
                        counter.style.color = '';
                    }
                }
                actualizarContador();
                textarea.addEventListener('input', actualizarContador);
            }
        });
    });

    // ========== VALIDACIONES GENERALES ==========
    function validarElemento(id, valor, mensaje) {
        const elemento = document.getElementById(id);
        if (!elemento) return true;
        if (!valor || valor.trim() === '') {
            elemento.focus();
            alert(mensaje);
            return false;
        }
        return true;
    }

    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin');
    if (fechaInicio) {
        fechaInicio.addEventListener('change', function() {
            const fechaInicioValue = new Date(this.value);
            if (fechaFin && fechaFin.value) {
                const fechaFinValue = new Date(fechaFin.value);
                if (fechaFinValue <= fechaInicioValue) {
                    fechaFin.value = '';
                    alert('La fecha de finalización debe ser posterior a la fecha de inicio');
                }
            }
            if (fechaFin) {
                fechaFin.min = this.value;
            }
        });
    }

    document.querySelectorAll('textarea').forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });

    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('focus', function() {
            if (this.parentElement) {
                this.parentElement.classList.add('focused');
            }
        });
        input.addEventListener('blur', function() {
            if (this.parentElement) {
                this.parentElement.classList.remove('focused');
            }
        });
    });

    const presupuesto = document.getElementById('presupuesto');
    if (presupuesto) {
        presupuesto.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    }

    const integranteDni = document.getElementById('integrante_dni');
    if (integranteDni) {
        integranteDni.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 8) {
                this.value = this.value.slice(0, 8);
            }
        });
    }

    const integranteNombre = document.getElementById('integrante_nombre');
    if (integranteNombre) {
        integranteNombre.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚüÜ\s]/g, '');
        });
    }

    const integranteCelular = document.getElementById('integrante_celular');
    if (integranteCelular) {
        integranteCelular.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 9) {
                this.value = this.value.slice(0, 9);
            }
        });
    }

    function addCharacterCounter(textareaId, maxLength = null) {
        const textarea = document.getElementById(textareaId);
        if (!textarea) return;
        const counter = document.createElement('div');
        counter.className = 'character-counter';
        counter.style.cssText = 'font-size: 0.8rem; color: #6c757d; text-align: right; margin-top: 5px;';
        function updateCounter() {
            const currentLength = textarea.value.length;
            counter.textContent = maxLength ? `${currentLength}/${maxLength} caracteres` : `${currentLength} caracteres`;
            if (maxLength && currentLength > maxLength * 0.9) {
                counter.style.color = '#dc3545';
            } else {
                counter.style.color = '#6c757d';
            }
        }
        //textarea.addEventListener('input', updateCounter);
        //textarea.parentNode.appendChild(counter);
        updateCounter();
    }

    addCharacterCounter('descripcion');
    addCharacterCounter('problema');
    addCharacterCounter('beneficiario');
    addCharacterCounter('solucion');
    addCharacterCounter('objetivo');

    let formSubmitted = false;
    const proyectoForm = document.getElementById('proyectoForm');
    if (proyectoForm) {
        proyectoForm.addEventListener('submit', function(e) {
            gestor.actualizarCampoOculto();
            e.preventDefault();
            if (formSubmitted) {
                return false;
            }
            let formValido = true;
            const camposObligatorios = [
                'titulo', 'facultad', 'escuela', 'fecha_inicio', 'fecha_fin',
                'presupuesto', 'justificacion', 'objetivos', 'descripcion', 'objetivo'
            ];
            camposObligatorios.forEach(campo => {
                const elemento = document.getElementById(campo);
                if (elemento && (!elemento.value || elemento.value.trim() === '')) {
                    formValido = false;
                    const errorElement = document.getElementById(`error_${campo}`);
                    if (errorElement) {
                        errorElement.textContent = 'Este campo es obligatorio';
                        errorElement.style.display = 'block';
                    }
                }
            });
            if (gestor.integrantes.length < 1) {
                formValido = false;
                const mensajeError = document.createElement('div');
                mensajeError.className = 'notification notification-error';
                mensajeError.innerHTML = `
                    <div class="notification-icon"><i class="fas fa-exclamation-circle"></i></div>
                    <div class="notification-content">
                        <div class="notification-title">Error</div>
                        <div class="notification-message">El proyecto debe tener al menos 1 integrante</div>
                    </div>
                    <button type="button" class="notification-close" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                proyectoForm.insertBefore(mensajeError, proyectoForm.firstChild);
                const contador = document.getElementById('contadorIntegrantes');
                if (contador) {
                    contador.classList.add('error-count');
                    setTimeout(() => {
                        contador.classList.remove('error-count');
                    }, 2000);
                }
                window.scrollTo(0, 0);
                setTimeout(() => {
                    if (mensajeError.parentNode) {
                        mensajeError.remove();
                    }
                }, 5000);
                return false;
            }
            if (!formValido) {
                window.scrollTo(0, 0);
                return false;
            }
            const integrantesInput = document.getElementById('integrantesData');
            integrantesInput.value = JSON.stringify(gestor.integrantes);
            formSubmitted = true;
            const submitBtn = document.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
            }
            this.submit();
        });

        document.getElementById('btnAgregarPersona').addEventListener('click', function() {
            const dni = document.getElementById('integrante_dni').value.trim();
            // Call showModalRegistroRapido, passing the DNI and target field IDs
            showModalRegistroRapido(dni, 'integrante_nombre', 'persona_id');
        });

        $(document).ready(function() {
            $('#btnGuardarRapido').click(function() {
                const form = $('#formRegistroRapido');
                const formData = new FormData(form[0]);
                let isValid = true;
                let missingFields = [];

                // Reset all error states
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').remove();

                // Get selected persona type
                const tipoPersona = $('#tipo_persona_rapido').val();

                // Define required fields based on persona type
                const requiredFields = {
                    // Common required fields for all types
                    'all': ['nro_doc', 'nombres', 'fecha_nacimiento', 'correo', 'telefono'],
                    // Additional fields for Estudiante (1) and Docente (2)
                    '1': ['id_escuela'],
                    '2': ['id_escuela']
                };

                // Get all required fields for current persona type
                const currentRequiredFields = [...requiredFields.all];
                if (tipoPersona === '1' || tipoPersona === '2') {
                    currentRequiredFields.push(...requiredFields[tipoPersona]);
                }

                // Validate each field
                currentRequiredFields.forEach(fieldName => {
                    const $field = form.find(`[name="${fieldName}"]`);
                    if ($field.length === 0) return; // Skip if field not found

                    const fieldLabel = $('label[for="' + $field.attr('id') + '"]').text().replace('*', '').trim() || fieldName;
                    const fieldValue = $field.val() || '';

                    // Skip validation for hidden fields
                    if ($field.is(':hidden')) return;

                    if (!fieldValue.trim()) {
                        isValid = false;
                        $field.addClass('is-invalid');
                        missingFields.push(fieldLabel);
                        $('<div class="invalid-feedback">Este campo es obligatorio</div>').insertAfter($field);
                        return;
                    }

                    // Field-specific validations
                    if (fieldName === 'nro_doc' && !/^\d{8}$/.test(fieldValue)) {
                        isValid = false;
                        $field.addClass('is-invalid');
                        $('<div class="invalid-feedback">El DNI debe tener 8 dígitos</div>').insertAfter($field);
                    } else if (fieldName === 'correo' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fieldValue)) {
                        isValid = false;
                        $field.addClass('is-invalid');
                        $('<div class="invalid-feedback">Ingrese un correo electrónico válido</div>').insertAfter($field);
                    } else if (fieldName === 'celular' && !/^\d{9}$/.test(fieldValue)) {
                        isValid = false;
                        $field.addClass('is-invalid');
                        $('<div class="invalid-feedback">Ingrese un número de celular válido (9 dígitos)</div>').insertAfter($field);
                    }
                });

                if (!isValid) {
                    const errorMessage = missingFields.length > 0
                        ? 'Faltan campos obligatorios: ' + missingFields.join(', ')
                        : 'Por favor complete correctamente todos los campos obligatorios.';

                    const $errorAlert = $('#alertaRapidoError');
                    $errorAlert.show().find('.notification-message').html(errorMessage);

                    // Scroll to first error
                    const $firstError = $('.is-invalid').first();
                    if ($firstError.length) {
                        $('html, body').animate({
                            scrollTop: $firstError.offset().top - 100
                        }, 500);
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
                            const modalElement = $('#modalRegistroRapido');
                            const targetNameFieldId = modalElement.data('targetFieldName');
                            const targetIdFieldId = modalElement.data('targetFieldId');

                            let personaNombreCompleto = `${response.persona.nombres || ''} ${response.persona.apellido_paterno || ''} ${response.persona.apellido_materno || ''}`.trim();

                            if (targetNameFieldId && document.getElementById(targetNameFieldId)) {
                                const targetNameInput = document.getElementById(targetNameFieldId);
                                targetNameInput.value = personaNombreCompleto;
                                targetNameInput.readOnly = true;
                            }

                            if (targetIdFieldId && document.getElementById(targetIdFieldId)) {
                                document.getElementById(targetIdFieldId).value = response.persona.id_persona;
                            }

                            // Specific UI updates if this was for 'integrante_nombre'
                            if (targetNameFieldId === 'integrante_nombre') {
                                if (document.getElementById('btnRealAgregarIntegrante')) {
                                    document.getElementById('btnRealAgregarIntegrante').disabled = false;
                                }
                                if (document.getElementById('btnAgregarPersona')) {
                                    document.getElementById('btnAgregarPersona').style.display = 'none';
                                }
                                if (document.getElementById('btnRemoverIntegranteAutocompletado')) {
                                    document.getElementById('btnRemoverIntegranteAutocompletado').style.display = 'inline-block';
                                }
                                if (typeof showInlineDniSuccess === 'function') {
                                    showInlineDniSuccess('Persona registrada y seleccionada: ' + personaNombreCompleto);
                                }
                                 // Hide containers for correo and celular as they are not filled by quick registration
                                if(document.getElementById('integrante_correo_container')) document.getElementById('integrante_correo_container').style.display = 'none';
                                if(document.getElementById('integrante_celular_container')) document.getElementById('integrante_celular_container').style.display = 'none';
                            }

                            $('#alertaRapidoExito').text('Persona registrada exitosamente: ' + personaNombreCompleto).show();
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
                        console.error('=== ERROR AL GUARDAR PERSONA ===');
                        console.error('Estado:', xhr.status);
                        console.error('Respuesta:', xhr.responseText);

                        // Mostrar más detalles del error en la consola
                        if (xhr.responseJSON) {
                            console.error('Datos de la respuesta JSON:', xhr.responseJSON);
                            if (xhr.responseJSON.errors) {
                                console.error('Errores de validación:', xhr.responseJSON.errors);

                                // Mostrar el valor de cada campo que tiene error
                                const formElement = document.getElementById('formRegistroRapido');
                                if (formElement) {
                                    const formData = new FormData(formElement);
                                    console.log('=== VALORES ACTUALES DEL FORMULARIO ===');
                                    for (let pair of formData.entries()) {
                                        console.log(pair[0] + ': ', pair[1]);
                                    }

                                    // Mostrar valores específicos de interés
                                    console.log('Tipo de persona seleccionada:', formData.get('id_tipo_persona'));
                                    console.log('Valor de cargo:', formData.get('cargo'));
                                    console.log('Valor de id_cargo_rapido:', formData.get('id_cargo_rapido'));

                                    // Mostrar el valor de cada campo con error
                                    Object.keys(xhr.responseJSON.errors).forEach(field => {
                                        console.error(`Error en campo ${field}:`, xhr.responseJSON.errors[field]);
                                        console.error(`Valor actual de ${field}:`, formData.get(field));
                                    });
                                } else {
                                    console.error('No se encontró el elemento del formulario');
                                }
                            }
                        }

                        let mensaje = 'Error al guardar. Intente nuevamente.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errores = xhr.responseJSON.errors;
                            console.error('Errores de validación:', errores);
                            mensaje = Object.values(errores)[0][0] || mensaje;

                            // Mostrar todos los errores en la consola
                            Object.entries(errores).forEach(([field, errors]) => {
                                console.error(`Error en campo ${field}:`, errors);
                                console.error(`Valor enviado para ${field}:`, formData.get(field));
                            });

                            // Mostrar el tipo de persona seleccionado
                            console.error('Tipo de persona seleccionado:', formData.get('id_tipo_persona'));
                        }
                        document.getElementById('alertaRapidoError').textContent = mensaje;
                        document.getElementById('alertaRapidoError').style.display = 'block';
                        document.getElementById('alertaRapidoExito').style.display = 'none';
                    },
                    complete: function() {
                        const btn = document.getElementById('btnGuardarRapido');
                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fas fa-save"></i> Guardar y Seleccionar';
                        } else {
                            console.error("El botón 'btnGuardarRapido' no se encontró en el DOM.");
                        }
                    }
                });
            });

            $('.notification-close').click(function() {
                $(this).closest('.notification').hide();
            });

            $('#modalRegistroRapido').on('show.bs.modal', function() {
                $('#alertaRapidoError, #alertaRapidoExito').hide();
                $('#alertaRegistroRapido').show();
            });
        });

        // ========== MANEJO DEL ID DEL PROYECTO ==========
        document.addEventListener('DOMContentLoaded', function() {
            const proyectoIdHidden = document.getElementById('proyecto_id_hidden');
            if (proyectoIdHidden) {
                const proyectoId = proyectoIdHidden.value;
                console.log('ID del proyecto registrado:', proyectoId);
            }
        });
    }

 // Inicializar popovers de Bootstrap para los iconos de ayuda
 $(function () {
   $('[data-toggle="popover"]').popover({
     container: 'body',
     placement: 'right',
     html: true
   });
 });
</script>

    <!-- jQuery (si no está ya incluido) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Copia el DNI buscado al campo del modal al abrir el registro rápido
// Asegúrate de que el botón que abre el modal tenga id="abrirModalRegistro"
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('abrirModalRegistro');
    if(btn) {
        btn.addEventListener('click', function() {
            var dniBuscado = document.getElementById('dni_busqueda')?.value || '';
            var dniRegistro = document.getElementById('dni_registro');
            if(dniRegistro) dniRegistro.value = dniBuscado;
        });
    }
});
</script>
</body>

<script>
@if(isset($sublineasInvestigacion))
    const sublineasInvestigacion = @json($sublineasInvestigacion);
console.log('sublineasInvestigacion', sublineasInvestigacion);
@else
    const sublineasInvestigacion = [];
@endif

document.addEventListener('DOMContentLoaded', function() {
    const lineaSelect = document.getElementById('id_linea_investigacion');
    const sublineaSelect = document.getElementById('id_sublinea_investigacion');
    if (!lineaSelect || !sublineaSelect) return;

    function renderSublineas(lineaId) {
        sublineaSelect.innerHTML = '<option value="">Seleccione una sublínea...</option>';
        sublineasInvestigacion.forEach(function(sub) {
            if (sub.id_linea_investigacion == lineaId) {
                const opt = document.createElement('option');
                opt.value = sub.id_sublinea_investigacion;
                opt.textContent = sub.nombre;
                sublineaSelect.appendChild(opt);
            }
        });
    }

    lineaSelect.addEventListener('change', function() {
        renderSublineas(this.value);
    });

    // Si hay valor viejo (para editar o errores)
    @if(old('id_linea_investigacion'))
        renderSublineas('{{ old('id_linea_investigacion') }}');
        @if(old('id_sublinea_investigacion'))
            sublineaSelect.value = "{{ old('id_sublinea_investigacion') }}";
        @endif
    @endif
});
</script>
</html>
