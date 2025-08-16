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
    <!-- Select2 para múltiples escuelas -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/vinculacion.css') }}">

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
        display: none;
        background: #FEE2E2;
        color: #991B1B;
        padding: 10px;
        border-radius: 5px;
        margin-top: 5px;
        font-size: 0.9rem;
    }

    .error-message i {
        margin-right: 5px;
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

    /* Estilos para Select2 múltiple */
    .js-select2-multiple {
        width: 100% !important;
    }

    .select2-container {
        width: 100% !important;
    }

    .select2-selection--multiple {
        min-height: 45px !important;
        border: 1px solid #e0e0e0 !important;
        border-radius: 6px !important;
    }

    .select2-selection--multiple:focus-within {
        border-color: #3a7bd5 !important;
        box-shadow: 0 0 0 0.2rem rgba(58, 123, 213, 0.25) !important;
    }

    .select2-selection__choice {
        background-color: #3a7bd5 !important;
        border: none !important;
        color: white !important;
        border-radius: 4px !important;
    }

    .select2-selection__choice__remove {
        color: white !important;
    }

    .is-invalid {
        border-color: #dc3545 !important;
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
    </style>
</head>
<body class="bg-gray-100">
    <!-- Modal para registro rápido de persona (estilo emergente) -->
    <div class="modal fade" id="modalRegistroRapido" tabindex="-1" role="dialog" aria-labelledby="modalRegistroRapidoLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalRegistroRapidoLabel"><i class="fas fa-user-plus"></i> Registro de Datos Básicos</h5>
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
                  <img src="{{ asset('images/inicio/logo.png') }}" alt="Logo DITT" class="logo-ditt-diamante">
                </div>
                <div class="notification-content">
                  <div class="notification-title">Registro de datos para el proyecto</div>
                  <div class="notification-message">
                    La persona con este DNI no está en nuestra base de datos. Complete solo los datos básicos necesarios para incluirla en el proyecto. 
                    <br><strong>Nota:</strong> Esto NO crea una cuenta de usuario. Si la persona necesita acceso al sistema, debe solicitarlo por separado a los administradores.
                  </div>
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
                  <div class="notification-message">Datos básicos registrados correctamente</div>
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
                      <select class="form-control" name="id_escuela" id="id_escuela_rapido">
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
                      <label>Código de Estudiante</label>
                      <input type="text" class="form-control" name="codigo_estudiante" id="codigo_estudiante" maxlength="20" placeholder="Opcional - Solo si es estudiante de la universidad">
                    </div>
                  </div>
                </div>
                <!-- Administrativo -->
                <div class="col-md-12 d-none" id="grupo-dependencia">
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label>Dependencia/Oficina</label>
                      <select class="form-control" name="id_oficina" id="id_oficina_rapido">
                        <option value="">Seleccione...</option>
                        @foreach($oficinas as $oficina)
                            <option value="{{ $oficina->id }}">{{ $oficina->nombre }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group col-md-6">
                      <label>Cargo</label>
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
                      <label>Institución/Empresa</label>
                      <input type="text" class="form-control" name="institucion" id="institucion_rapido" placeholder="Opcional - Nombre de la institución o empresa">
                    </div>
                  </div>
                </div>
                <!-- FIN CAMPOS DINÁMICOS -->

                <div class="col-md-12">
                  <div class="form-group mb-3">
                    <label class="mb-1">Nombres Completos <span class="required">*</span></label>
                    <input type="text" class="form-control" name="nombres" required autocomplete="off">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" name="fecha_nacimiento">
                    <small class="form-text text-muted">Opcional - Solo para fines estadísticos</small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Género</label>
                    <select class="form-control" name="id_genero">
                      <option value="">No especificado</option>
                      <option value="1">Masculino</option>
                      <option value="2">Femenino</option>
                      <option value="3">Otro</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Correo <span class="required">*</span></label>
                    <input type="email" class="form-control" name="correo" autocomplete="off" required>
                    <small class="form-text text-muted">Necesario para comunicación del proyecto</small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="mb-1">Teléfono</label>
                    <input type="text" class="form-control" name="telefono" autocomplete="off">
                    <small class="form-text text-muted">Opcional - Para contacto directo</small>
                  </div>
                </div>
                
                <!-- Nueva sección para aclarar el propósito -->
                <div class="col-md-12">
                  <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Importante:</strong> 
                    <ul class="mb-0 mt-2">
                      <li>Este registro es solo para incluir a la persona en el proyecto</li>
                      <li>NO se crea una cuenta de usuario automáticamente</li>
                      <li>Si la persona necesita acceso al sistema, debe solicitarlo por separado</li>
                      <li>Los campos marcados con (*) son obligatorios</li>
                    </ul>
                  </div>
                </div>
              </div>
              <input type="hidden" name="id_tipo_doc_person" value="1"> <!-- 1 = DNI -->
              <input type="hidden" name="registro_solo_datos" value="1"> <!-- Flag para indicar que es solo datos básicos -->
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" id="btnGuardarRapido">
              <i class="fas fa-save"></i> Guardar Datos y Continuar
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="container">
        <div class="header">
            <h1>
                <img src="{{ asset('images/inicio/logo.png') }}" alt="Logo DITT" class="logo-ditt-diamante">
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
                        <div class="error-message" id="error_titulo"></div>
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
                        <div class="error-message" id="error_id_linea_investigacion"></div>
                        @error('id_linea_investigacion')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="id_sublinea_investigacion">Sub-Línea de Investigación <span class="required">*</span></label>
                        <select id="id_sublinea_investigacion" name="id_sublinea_investigacion" class="form-control @error('id_sublinea_investigacion') is-invalid @enderror" required>
                            <option value="">Seleccione una sublínea...</option>
                        </select>
                        <div class="error-message" id="error_id_sublinea_investigacion"></div>
                        @error('id_sublinea_investigacion')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="nombre_comercial">Nombre Comercial (si lo tuviera)</label>
                        <input type="text" id="nombre_comercial" name="nombre_comercial" class="form-control input-lg" value="{{ old('nombre_comercial') }}" maxlength="255" placeholder="Ejemplo: DataVision, EduTech, etc.">
                        <div class="form-help">Opcional - Solo si ya tiene un nombre comercial definido</div>
                    </div>
                    
                    <!-- MÚLTIPLES ESCUELAS (OPCIONAL) -->
                    <div class="form-group full-width">
                        <label for="escuelas_asociadas">Escuelas/Carreras Profesionales</label>
                        <select id="escuelas_asociadas" name="escuelas_asociadas[]" class="form-control js-select2-multiple" multiple data-placeholder="Seleccione una o más escuelas">
                            @forelse($escuelas as $escuela)
                                <option value="{{ $escuela->id_escuela }}" {{ in_array($escuela->id_escuela, old('escuelas_asociadas', [])) ? 'selected' : '' }}>
                                    {{ $escuela->nombre }}@if(isset($escuela->abreviatura) && $escuela->abreviatura) ({{ $escuela->abreviatura }})@endif
                                </option>
                            @empty
                                <option value="" disabled>No hay escuelas disponibles</option>
                            @endforelse
                        </select>
                        <div class="form-help">Opcional - Puede seleccionar múltiples escuelas relacionadas con el proyecto</div>
                        @error('escuelas_asociadas')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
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
                        <label for="id_fase">Unidad <span class="required">*</span></label>
                        <select name="id_fase" id="id_fase" class="form-control" required>
                            <option value="">Seleccione una unidad...</option>
                            @foreach($fases as $fase)
                                <option value="{{ $fase->id }}">{{ $fase->nombre }}</option>
                            @endforeach
                        </select>
                        <div class="error-message" id="error_id_fase"></div>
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
                                <option value="Externo">Externo</option>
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
                        <div class="error-message" id="error_fecha_inicio"></div>
                    </div>
                    <div class="form-group">
                        <label for="fecha_fin">Fecha de Finalización (estimada)</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" class="form-control input-lg" value="{{ old('fecha_fin') }}">
                        <div class="form-help">Opcional - Fecha estimada de finalización</div>
                        <div class="error-message" id="error_fecha_fin"></div>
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
                    <textarea id="problema" name="problema" class="form-control" rows="2" maxlength="600" required placeholder="1) El problema que busca resolver">{{ old('problema') }}</textarea>
                    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Incluya problema de manera clara y concisa</span>
                        <span class="char-count" id="problema_count"></span>
                    </div>
                    <div class="error-message" id="error_problema"></div>
                </div>
                <div class="form-group">
                    <label for="beneficiario">Beneficiario Directo <span class="required">*</span>
                        <a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" title="Beneficiario Directo" data-content="Indica quiénes serán las personas, grupos u organizaciones que se beneficiarán directamente con la implementación del proyecto. Sé específico y cuantificable si es posible (por ejemplo: estudiantes de tal facultad, agricultores de determinada zona, etc.).">
                            <i class="fas fa-question-circle text-info" style="cursor:pointer;"></i>
                        </a>
                    </label>
                    <textarea id="beneficiario" name="beneficiario" class="form-control" rows="2" maxlength="600" required placeholder="2) ¿Quiénes serán los beneficiarios directos">{{ old('beneficiario') }}</textarea>
                    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Incluya beneficiarios de manera clara y concisa</span>
                        <span class="char-count" id="beneficiario_count"></span>
                    </div>
                    <div class="error-message" id="error_beneficiario"></div>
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
                    <div class="error-message" id="error_solucion"></div>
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
                    <div class="error-message" id="error_descripcion"></div>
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

<script>
// ========== GESTIÓN DE INTEGRANTES MEJORADA ==========
class GestorIntegrantes {
    constructor() {
        this.integrantes = [];
        this.inicializarEstadoLimpio();
        this.inicializarEventos();
        this.actualizarUI();
    }

    inicializarEstadoLimpio() {
        // Limpiar localStorage al iniciar
        localStorage.removeItem('integrantes_proyecto');
        this.integrantes = [];
        console.log('Estado de integrantes inicializado limpio');
    }

    inicializarEventos() {
        // Botón agregar integrante
        document.getElementById('btnAgregarIntegrante')?.addEventListener('click', () => {
            this.agregarIntegrante();
        });

        // Validaciones en tiempo real
        document.getElementById('integrante_dni')?.addEventListener('input', (e) => {
            this.validarDNI(e.target.value);
        });

        document.getElementById('integrante_nombre')?.addEventListener('input', (e) => {
            this.validarNombre(e.target.value);
        });

        document.getElementById('integrante_correo')?.addEventListener('input', (e) => {
            this.validarCorreo(e.target.value);
        });

        document.getElementById('integrante_celular')?.addEventListener('input', (e) => {
            this.validarCelular(e.target.value);
        });

        document.getElementById('vinculo_universidad')?.addEventListener('change', (e) => {
            this.validarVinculo(e.target.value);
        });

        // Limpiar errores al hacer focus
        ['integrante_dni', 'integrante_nombre', 'integrante_correo', 'integrante_celular', 'vinculo_universidad'].forEach(id => {
            document.getElementById(id)?.addEventListener('focus', () => {
                this.ocultarError(id.replace('integrante_', '').replace('vinculo_universidad', 'vinculo'));
            });
        });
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

    validarVinculo(vinculo) {
        if (!vinculo || vinculo.trim() === '') {
            this.mostrarError('vinculo', 'Debe seleccionar un vínculo con la universidad');
            return false;
        }

        this.ocultarError('vinculo');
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
            
            // Scroll al campo con error (más suave y centrado)
            const campoElement = document.getElementById(campo === 'vinculo' ? 'vinculo_universidad' : `integrante_${campo}`);
            if (campoElement) {
                campoElement.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center',
                    inline: 'nearest' 
                });
                // Esperar un poco antes de hacer focus para que el scroll termine
                setTimeout(() => {
                    campoElement.focus();
                }, 300);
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

        const dni = document.getElementById('integrante_dni')?.value.trim();
        const nombre = document.getElementById('integrante_nombre')?.value.trim();
        const vinculo = document.getElementById('vinculo_universidad')?.value;
        const persona_id = document.getElementById('persona_id')?.value;
        const correo = document.getElementById('integrante_correo')?.value.trim();
        const celular = document.getElementById('integrante_celular')?.value.trim();

        // Validar todos los campos obligatorios
        let esValido = true;
        
        if (!this.validarDNI(dni)) esValido = false;
        if (!this.validarNombre(nombre)) esValido = false;
        if (!this.validarVinculo(vinculo)) esValido = false;

        // Si correo está visible, validarlo
        const correoContainer = document.getElementById('correo_container');
        if (correoContainer && correoContainer.style.display !== 'none') {
            if (!this.validarCorreo(correo)) esValido = false;
        }

        // Si celular tiene valor, validarlo
        if (celular && !this.validarCelular(celular)) esValido = false;

        if (!esValido) {
            return;
        }

        const integrante = {
            dni: dni,
            nombre: nombre,
            correo: correo || null,
            celular: celular || null,
            vinculo_universidad: vinculo,
            id_persona: persona_id || null,
            id_temporal: Date.now()
        };

        this.integrantes.push(integrante);
        this.guardarEnLocalStorage();
        this.actualizarUI();
        this.limpiarFormulario();
        this.mostrarMensajeExito(`Integrante ${nombre} agregado correctamente`);
    }

    eliminarIntegrante(idTemporal) {
        const nombreIntegrante = this.integrantes.find(i => i.id_temporal === idTemporal)?.nombre || 'Integrante';
        
        this.integrantes = this.integrantes.filter(i => i.id_temporal !== idTemporal);
        this.guardarEnLocalStorage();
        this.actualizarUI();
        
        this.mostrarMensajeExito(`${nombreIntegrante} eliminado correctamente`);
        console.log(`Integrante eliminado. Total actual: ${this.integrantes.length}`);
    }

    limpiarFormulario() {
        // Limpiar todos los campos
        const campos = ['integrante_dni', 'integrante_nombre', 'integrante_correo', 'integrante_celular', 'persona_id'];
        campos.forEach(campo => {
            const elemento = document.getElementById(campo);
            if (elemento) elemento.value = '';
        });

        const vinculoSelect = document.getElementById('vinculo_universidad');
        if (vinculoSelect) {
            vinculoSelect.value = '';
            vinculoSelect.disabled = false;
        }

        // Ocultar contenedores de correo y celular
        const correoContainer = document.getElementById('correo_container');
        const celularContainer = document.getElementById('celular_container');
        if (correoContainer) correoContainer.style.display = 'none';
        if (celularContainer) celularContainer.style.display = 'none';

        // Restablecer estado del nombre
        const nombreInput = document.getElementById('integrante_nombre');
        if (nombreInput) nombreInput.readOnly = false;

        // Ocultar mensajes de éxito y error
        const successDni = document.getElementById('success_dni');
        const errorDni = document.getElementById('error_dni');
        if (successDni) successDni.style.display = 'none';
        if (errorDni) errorDni.style.display = 'none';

        // Ocultar todos los errores
        ['dni', 'nombre', 'correo', 'celular', 'vinculo'].forEach(campo => {
            this.ocultarError(campo);
        });

        console.log('Formulario limpiado completamente');
    }

    guardarEnLocalStorage() {
        try {
            localStorage.setItem('integrantes_proyecto', JSON.stringify(this.integrantes));
            console.log(`Guardado en localStorage: ${this.integrantes.length} integrantes`);
        } catch (error) {
            console.error('Error al guardar integrantes en localStorage:', error);
        }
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
            }, 4000);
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
            lista.innerHTML = '';
            if (emptyState) emptyState.style.display = 'block';
            return;
        }

        if (emptyState) emptyState.style.display = 'none';
        
        lista.innerHTML = this.integrantes.map(integrante => `
            <div class="integrante-item">
                <div class="integrante-info">
                    <div class="integrante-nombre">
                        <i class="fas fa-user"></i> ${integrante.nombre}
                    </div>
                    <div class="integrante-detalles">
                        <span><i class="fas fa-id-card"></i> DNI: ${integrante.dni}</span>
                        ${integrante.correo ? `<span><i class="fas fa-envelope"></i> ${integrante.correo}</span>` : ''}
                        ${integrante.celular ? `<span><i class="fas fa-phone"></i> ${integrante.celular}</span>` : ''}
                        <span><i class="fas fa-university"></i> ${integrante.vinculo_universidad}</span>
                    </div>
                </div>
                <div class="integrante-actions">
                    <button type="button" class="btn btn-danger btn-sm" onclick="gestor.eliminarIntegrante(${integrante.id_temporal})" title="Eliminar integrante">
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

    validarIntegrantes() {
        return this.integrantes.length >= 1;
    }

    limpiarTodo() {
        this.integrantes = [];
        localStorage.removeItem('integrantes_proyecto');
        this.actualizarUI();
        this.limpiarFormulario();
        console.log('Todos los integrantes eliminados y localStorage limpiado');
    }
}

// Inicializar gestor
const gestor = new GestorIntegrantes();

// ========== VALIDACIONES MEJORADAS DEL FORMULARIO ==========
function validarFormularioCompleto() {
    let esValido = true;
    const errores = [];

    // Campos obligatorios con sus mensajes personalizados
    const camposObligatorios = [
        { id: 'titulo', nombre: 'Título del proyecto', validacion: (val) => val.trim().length >= 10 },
        { id: 'id_linea_investigacion', nombre: 'Línea de investigación' },
        { id: 'id_sublinea_investigacion', nombre: 'Sub-línea de investigación' },
        { id: 'id_fase', nombre: 'Unidad' },
        { id: 'fecha_inicio', nombre: 'Fecha de inicio' },
        { id: 'problema', nombre: 'Problema', validacion: (val) => val.trim().length >= 50 },
        { id: 'beneficiario', nombre: 'Beneficiario directo', validacion: (val) => val.trim().length >= 30 },
        { id: 'solucion', nombre: 'Solución propuesta', validacion: (val) => val.trim().length >= 50 },
        { id: 'descripcion', nombre: 'Descripción del proyecto', validacion: (val) => val.trim().length >= 100 }
    ];

    // Validar campos obligatorios
    camposObligatorios.forEach(campo => {
        const elemento = document.getElementById(campo.id);
        const valor = elemento?.value?.trim() || '';
        
        if (!valor) {
            esValido = false;
            errores.push(`• Falta completar: ${campo.nombre}`);
            mostrarErrorEnCampo(campo.id, `${campo.nombre} es obligatorio`);
        } else if (campo.validacion && !campo.validacion(valor)) {
            esValido = false;
            let mensaje = `${campo.nombre} debe tener más contenido`;
            if (campo.id === 'titulo') mensaje = 'El título debe tener al menos 10 caracteres';
            else if (campo.id === 'problema') mensaje = 'El problema debe describirse con al menos 50 caracteres';
            else if (campo.id === 'beneficiario') mensaje = 'El beneficiario debe describirse con al menos 30 caracteres';
            else if (campo.id === 'solucion') mensaje = 'La solución debe describirse con al menos 50 caracteres';
            else if (campo.id === 'descripcion') mensaje = 'La descripción debe tener al menos 100 caracteres';
            
            errores.push(`• ${mensaje}`);
            mostrarErrorEnCampo(campo.id, mensaje);
        } else {
            ocultarErrorEnCampo(campo.id);
        }
    });

    // Validar fechas
    const fechaInicio = document.getElementById('fecha_inicio')?.value;
    const fechaFin = document.getElementById('fecha_fin')?.value;
    
    if (fechaInicio && fechaFin) {
        const inicio = new Date(fechaInicio);
        const fin = new Date(fechaFin);
        
        if (fin <= inicio) {
            esValido = false;
            errores.push('• La fecha de finalización debe ser posterior a la fecha de inicio');
            mostrarErrorEnCampo('fecha_fin', 'La fecha de fin debe ser posterior a la fecha de inicio');
        }
    }

    // Validar integrantes
    if (!gestor.validarIntegrantes()) {
        esValido = false;
        errores.push('• Debe agregar al menos 1 integrante al proyecto');
    }

    // Mostrar errores si existen
    if (!esValido) {
        mostrarErroresGenerales(errores);
        // Scroll al primer campo con error en el formulario principal
        const primerError = document.querySelector('#proyectoForm .form-control.is-invalid, #proyectoForm .error-message[style*="block"]');
        if (primerError) {
            primerError.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center',
                inline: 'nearest' 
            });
            // Si es un campo de formulario, hacer focus
            if (primerError.tagName === 'INPUT' || primerError.tagName === 'TEXTAREA' || primerError.tagName === 'SELECT') {
                setTimeout(() => {
                    primerError.focus();
                }, 300);
            }
        }
    }

    return esValido;
}

function mostrarErrorEnCampo(campoId, mensaje) {
    const campo = document.getElementById(campoId);
    if (campo) {
        campo.classList.add('is-invalid');
        
        // Buscar o crear elemento de error
        let errorElement = document.getElementById(`error_${campoId}`);
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.id = `error_${campoId}`;
            errorElement.className = 'error-message';
            errorElement.style.display = 'block';
            campo.parentNode.appendChild(errorElement);
        }
        
        errorElement.textContent = mensaje;
        errorElement.style.display = 'block';
    }
}

function ocultarErrorEnCampo(campoId) {
    const campo = document.getElementById(campoId);
    if (campo) {
        campo.classList.remove('is-invalid');
    }
    
    const errorElement = document.getElementById(`error_${campoId}`);
    if (errorElement) {
        errorElement.style.display = 'none';
    }
}

function mostrarErroresGenerales(errores) {
    const mensajeError = document.getElementById('mensajeError');
    const textoError = document.getElementById('textoError');
    
    if (mensajeError && textoError) {
        textoError.innerHTML = `
            <strong>Por favor complete los siguientes campos:</strong><br>
            ${errores.join('<br>')}
        `;
        mensajeError.style.display = 'block';
        mensajeError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        setTimeout(() => {
            mensajeError.style.display = 'none';
        }, 10000);
    }
}

// ========== EVENTOS DEL FORMULARIO ==========
let formSubmitted = false;

// Actualizar validación del formulario
const proyectoForm = document.getElementById('proyectoForm');
if (proyectoForm) {
    proyectoForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (formSubmitted) {
            return false;
        }

        // Actualizar campo oculto de integrantes
        gestor.actualizarCampoOculto();

        // Validar formulario completo
        if (!validarFormularioCompleto()) {
            return false;
        }

        // Si todo es válido, enviar formulario
        formSubmitted = true;
        const submitBtn = document.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
        }

        this.submit();
    });
}

// ========== DELEGACIÓN PARA CAMPOS DINÁMICOS DEL MODAL ==========
$(document).on('change', '#tipo_persona_rapido', function() {
    let tipo = $(this).val();
    
    // Ocultar todos los grupos primero
    $('#grupo-escuela-facultad').addClass('d-none');
    $('#grupo-dependencia').addClass('d-none');
    $('#grupo-externo').addClass('d-none');
    $('#grupo-codigo-estudiante').hide();
    
    // Limpiar el estado required de todos los campos
    $('#id_escuela_rapido, #codigo_estudiante, #id_oficina_rapido, #id_cargo_rapido, #institucion_rapido').prop('required', false);
    
    if (tipo === '1' || tipo === '2') {
        $('#grupo-escuela-facultad').removeClass('d-none');
        // Para estudiantes y docentes, NO hacer campos obligatorios en registro básico
        if (tipo === '1') {
            $('#grupo-codigo-estudiante').show();
            // Código no obligatorio en registro básico
        }
    } else if (tipo === '3') {
        $('#grupo-dependencia').removeClass('d-none');
        // Para administrativos, NO hacer campos obligatorios en registro básico
    } else if (tipo === '4') {
        $('#grupo-externo').removeClass('d-none');
        // Para externos, institución NO obligatoria
    }
    
    console.log('Tipo persona cambiado a:', tipo);
});

// ========== INICIALIZACIÓN Y CONFIGURACIÓN ==========
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tipo de persona
    $('#tipo_persona_rapido').trigger('change');

    // Configurar contadores de caracteres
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
                
                // Cambiar color según el uso
                counter.classList.remove('contador-aviso', 'contador-peligro');
                if (longitud > campo.max * 0.9) {
                    counter.classList.add('contador-peligro');
                } else if (longitud > campo.max * 0.75) {
                    counter.classList.add('contador-aviso');
                }
            }
            actualizarContador();
            textarea.addEventListener('input', actualizarContador);
        }
    });

    // Configurar validaciones de entrada
    const integranteDni = document.getElementById('integrante_dni');
    if (integranteDni) {
        integranteDni.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 8) {
                this.value = this.value.slice(0, 8);
            }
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

    // Configurar fechas
    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin');
    if (fechaInicio && fechaFin) {
        fechaInicio.addEventListener('change', function() {
            if (fechaFin.value) {
                const inicio = new Date(this.value);
                const fin = new Date(fechaFin.value);
                if (fin <= inicio) {
                    fechaFin.value = '';
                    alert('La fecha de finalización debe ser posterior a la fecha de inicio');
                }
            }
            fechaFin.min = this.value;
        });
    }

    // Inicializar Select2
    if ($.fn.select2) {
        $('.js-select2-multiple').select2({
            width: '100%',
            allowClear: true,
            placeholder: function() {
                return $(this).data('placeholder') || 'Seleccione opciones';
            },
            language: {
                noResults: function() {
                    return "No se encontraron resultados";
                },
                searching: function() {
                    return "Buscando...";
                }
            }
        });
    }

    // Inicializar popovers
    if ($.fn.popover) {
        $('[data-toggle="popover"]').popover({
            container: 'body',
            placement: 'right',
            html: true
        });
    }
});

// ========== BÚSQUEDA DE DNI ==========
document.addEventListener('DOMContentLoaded', function() {
    const buscarDniBtn = document.getElementById('buscarDniIntegrante');
    const integranteDniInput = document.getElementById('integrante_dni');
    const integranteNombreInput = document.getElementById('integrante_nombre');
    const personaIdInput = document.getElementById('persona_id');
    const btnAgregarPersona = document.getElementById('btnAgregarPersona');
    const successDniMsg = document.getElementById('success_dni');
    const errorDniMsg = document.getElementById('error_dni');
    const correoContainer = document.getElementById('correo_container');
    const celularContainer = document.getElementById('celular_container');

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
        if(btnAgregarPersona) btnAgregarPersona.style.display = 'none';
        if (successDniMsg) successDniMsg.style.display = 'none';
        if (errorDniMsg) errorDniMsg.style.display = 'none';
    }

    if (buscarDniBtn) {
        buscarDniBtn.addEventListener('click', function() {
            const dni = integranteDniInput.value.trim().replace(/[^0-9]/g, '');
            resetIntegranteFormStateForSearch();

            if (dni.length !== 8) {
                showInlineDniError('El DNI debe tener 8 dígitos.');
                integranteDniInput.focus();
                return;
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
                    showInlineDniSuccess('Persona encontrada: ' + data.nombre_completo + '. Puede agregarla a la lista.');
                } else {
                    showInlineDniError(data.message || 'DNI no encontrado. Puede registrar a la persona.');
                    integranteNombreInput.readOnly = false;
                    if(correoContainer) correoContainer.style.display = 'block';
                    if(celularContainer) celularContainer.style.display = 'block';
                    if(btnAgregarPersona) btnAgregarPersona.style.display = 'inline-block';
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
                        }
                    }
                }
                showInlineDniError(errorMessage);
                integranteNombreInput.readOnly = false;
                if(correoContainer) correoContainer.style.display = 'block';
                if(celularContainer) celularContainer.style.display = 'block';
                if(btnAgregarPersona) btnAgregarPersona.style.display = 'inline-block';
                showModalRegistroRapido(dni, 'integrante_nombre', 'persona_id');
            })
            .finally(() => {
                buscarDniBtn.disabled = false;
                buscarDniBtn.innerHTML = '<i class="fas fa-search"></i>';
            });
        });
    }

    // Botón para abrir modal de registro
    if (btnAgregarPersona) {
        btnAgregarPersona.addEventListener('click', function() {
            const dni = integranteDniInput.value.trim();
            showModalRegistroRapido(dni, 'integrante_nombre', 'persona_id');
        });
    }
});

// ========== FUNCIONES DEL MODAL ==========
function showModalRegistroRapido(dniValue, targetNameFieldId, targetIdFieldId) {
    const modal = $('#modalRegistroRapido');
    const form = $('#formRegistroRapido');

    if (form.length > 0) {
        form[0].reset();
    }

    const dniModalInput = $('#dni_rapido');
    if (dniModalInput.length > 0) {
        dniModalInput.val(dniValue || '');
        if (dniValue) {
            dniModalInput.prop('readonly', true);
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
    $('#alertaRapidoError').hide();
    $('#alertaRapidoExito').hide();
    $('#alertaRegistroRapido').show();

    if (modal.length > 0) {
        modal.modal('show');
    }
}

// ========== CONFIGURACIÓN DEL MODAL ==========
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

        // Define required fields based on persona type (más flexibles para registro básico)
        const requiredFields = {
            'all': ['nro_doc', 'nombres', 'correo'], // Solo campos realmente necesarios
            '1': [], // Para estudiantes, escuela es opcional en registro básico
            '2': [], // Para docentes, escuela es opcional en registro básico
            '3': [], // Para administrativos, oficina es opcional
            '4': []  // Para externos, institución es opcional
        };

        // Get all required fields for current persona type
        const currentRequiredFields = [...requiredFields.all];
        if (requiredFields[tipoPersona]) {
            currentRequiredFields.push(...requiredFields[tipoPersona]);
        }

        // Validate each field
        currentRequiredFields.forEach(fieldName => {
            const $field = form.find(`[name="${fieldName}"]`);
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

            // Field-specific validations
            if (fieldName === 'nro_doc' && !/^\d{8}$/.test(fieldValue)) {
                isValid = false;
                $field.addClass('is-invalid');
                $('<div class="invalid-feedback">El DNI debe tener 8 dígitos</div>').insertAfter($field);
            } else if (fieldName === 'correo' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fieldValue)) {
                isValid = false;
                $field.addClass('is-invalid');
                $('<div class="invalid-feedback">Ingrese un correo electrónico válido</div>').insertAfter($field);
            } else if (fieldName === 'telefono' && fieldValue && !/^\d{7,15}$/.test(fieldValue)) {
                // Validación más flexible para teléfonos (si se proporciona)
                isValid = false;
                $field.addClass('is-invalid');
                $('<div class="invalid-feedback">Ingrese un número de teléfono válido (7-15 dígitos)</div>').insertAfter($field);
            }
        });

        if (!isValid) {
            const errorMessage = missingFields.length > 0
                ? 'Faltan campos obligatorios: ' + missingFields.join(', ')
                : 'Por favor complete correctamente todos los campos obligatorios.';

            $('#alertaRapidoError').show().find('.notification-message').html(errorMessage);

            // Hacer scroll al primer campo con error DENTRO del modal
            const $firstError = $('#modalRegistroRapido .is-invalid').first();
            if ($firstError.length) {
                const modalBody = $('#modalRegistroRapido .modal-body');
                modalBody.animate({
                    scrollTop: modalBody.scrollTop() + $firstError.position().top - 50
                }, 300);
                $firstError.focus();
            }
            return;
        }

        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

        // Debug: mostrar datos que se van a enviar
        console.log('Datos del formulario a enviar:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ':', value);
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
                        if (document.getElementById('btnAgregarPersona')) {
                            document.getElementById('btnAgregarPersona').style.display = 'none';
                        }
                        
                        const successDni = document.getElementById('success_dni');
                        if (successDni) {
                            successDni.textContent = 'Datos básicos guardados y persona seleccionada: ' + personaNombreCompleto;
                            successDni.style.display = 'block';
                        }
                        
                        const correoContainer = document.getElementById('correo_container');
                        const celularContainer = document.getElementById('celular_container');
                        if (correoContainer) correoContainer.style.display = 'none';
                        if (celularContainer) celularContainer.style.display = 'none';
                    }

                    $('#alertaRapidoExito').find('.notification-message').text('Datos básicos guardados exitosamente: ' + personaNombreCompleto).end().show();
                    $('#alertaRapidoError').hide();

                    setTimeout(function() {
                        modalElement.modal('hide');
                        $('#alertaRapidoExito').hide();
                    }, 1800);
                } else {
                    $('#alertaRapidoError').find('.notification-message').text(response.message || 'Error al guardar los datos de la persona.').end().show();
                    $('#alertaRapidoExito').hide();
                }
            },
            error: function(xhr) {
                console.error('Error al guardar persona:', xhr);
                console.error('Response Text:', xhr.responseText);
                console.error('Status:', xhr.status);
                console.error('Response JSON:', xhr.responseJSON);
                
                let mensaje = 'Error al guardar. Intente nuevamente.';
                
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.errors) {
                        // Errores de validación
                        const errores = Object.values(xhr.responseJSON.errors).flat();
                        mensaje = errores.join(', ');
                    } else if (xhr.responseJSON.message) {
                        mensaje = xhr.responseJSON.message;
                    }
                } else if (xhr.status === 500) {
                    mensaje = 'Error interno del servidor. Verifique los datos ingresados.';
                } else if (xhr.status === 422) {
                    mensaje = 'Datos inválidos. Verifique todos los campos.';
                } else if (xhr.status === 404) {
                    mensaje = 'Endpoint no encontrado. Contacte al administrador.';
                }
                
                $('#alertaRapidoError').find('.notification-message').html(mensaje).end().show();
                $('#alertaRapidoExito').hide();
            },
            complete: function() {
                const btn = $('#btnGuardarRapido');
                if (btn.length) {
                    btn.prop('disabled', false).html('<i class="fas fa-save"></i> Guardar y Seleccionar');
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

// ========== SUBLÍNEAS DE INVESTIGACIÓN ==========
@if(isset($sublineasInvestigacion))
    const sublineasInvestigacion = @json($sublineasInvestigacion);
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

</body>
</html>