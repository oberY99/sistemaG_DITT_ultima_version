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
                <select class="form-control" id="tipo_persona_rapido" name="tipo_persona_rapido" required>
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
                    @if(isset($escuelas))
                      @foreach($escuelas as $escuela)
                        <option value="{{ $escuela->id_escuela }}">
                          {{ $escuela->nombre }} ({{ $escuela->abreviatura }})
                        </option>
                      @endforeach
                    @endif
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
                    @if(isset($oficinas))
                      @foreach($oficinas as $oficina)
                        <option value="{{ $oficina->id_oficina }}">{{ $oficina->nombre }}</option>
                      @endforeach
                    @endif
                  </select>
                </div>
                <div class="form-group col-md-6">
                  <label>Cargo <span class="required">*</span></label>
                  <select class="form-control" name="cargo" id="id_cargo_rapido">
                    <option value="">Seleccione...</option>
                    @if(isset($cargos))
                      @foreach($cargos as $cargo)
                        <option value="{{ $cargo->id_cargo }}">{{ $cargo->nombre }}</option>
                      @endforeach
                    @endif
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
<!-- Fin Modal -->
