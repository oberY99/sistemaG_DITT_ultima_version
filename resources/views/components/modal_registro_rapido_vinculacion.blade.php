<!-- Modal para registro rápido de persona (VINCULACIÓN, copia independiente) -->
<div class="modal fade" id="modalRegistroRapidoVinc" tabindex="-1" role="dialog" aria-labelledby="modalRegistroRapidoVincLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalRegistroRapidoVincLabel"><i class="fas fa-user-plus"></i> Registro Rápido de Persona (Vinculación)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formRegistroRapidoVinc" style="padding: 0 4px 0 4px;">
          @csrf
          <input type="hidden" id="campo_destino_vinc" value="">

          <!-- Notificaciones -->
          <div class="notification notification-info mb-4" id="alertaRegistroRapidoVinc">
            <div class="notification-icon">
              <img src="{{ asset('images/inicio/logo.png') }}"
             alt="Logo DITT"
             class="logo-ditt-diamante">
            </div>
            <div class="notification-content">
              <div class="notification-title">Registro necesario </div>
              <div class="notification-message">La persona con este DNI no está registrada. Por favor complete los datos para registrarla.</div>
            </div>
          </div>

          <div class="notification notification-error mb-4" id="alertaRapidoErrorVinc" style="display:none">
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

          <div class="notification notification-success mb-4" id="alertaRapidoExitoVinc" style="display:none">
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
                <input type="text" class="form-control" id="dni_rapido_vinc" name="nro_doc" required autocomplete="off" maxlength="8" pattern="\d{8}">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="mb-1">Tipo de Persona <span class="required">*</span></label>
                <select class="form-control" id="tipo_persona_rapido_vinc" name="id_tipo_persona" required>
                  <option value="1">Estudiante</option>
                  <option value="2">Docente</option>
                  <option value="3">Administrativo</option>
                  <option value="4" selected>Externo</option>
                </select>
              </div>
            </div>
            <!-- Puedes agregar aquí los campos dinámicos y adicionales según tu lógica original -->
            <div class="col-md-12 d-none" id="grupo-escuela-facultad-vinc">
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label>Escuela <span class="required">*</span></label>
                  <select class="form-control" name="id_escuela" id="id_escuela_rapido_vinc" required>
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
                <div class="form-group col-md-6" id="grupo-codigo-estudiante-vinc" style="display: none;">
                  <label>Código de Estudiante <span class="required">*</span></label>
                  <input type="text" class="form-control" name="codigo_estudiante" id="codigo_estudiante_vinc" maxlength="20" placeholder="Ingrese el código de estudiante">
                </div>
              </div>
            </div>
            <div class="col-md-12 d-none" id="grupo-dependencia-vinc">
              <div class="form-group">
                <label>Dependencia <span class="required">*</span></label>
                <input type="text" class="form-control" name="dependencia" id="dependencia_rapido_vinc" maxlength="100" placeholder="Ingrese la dependencia">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="mb-1">Género</label>
                <select class="form-control" name="id_genero" id="id_genero_rapido_vinc">
                  <option value="1">Masculino</option>
                  <option value="2">Femenino</option>
                  <option value="3">Otro</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="mb-1">Teléfono</label>
                <input type="text" class="form-control" name="telefono" id="telefono_rapido_vinc" maxlength="20">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="mb-1">Correo electrónico</label>
                <input type="email" class="form-control" name="correo" id="correo_rapido_vinc" maxlength="100">
              </div>
            </div>
          </div>
          <input type="hidden" name="id_tipo_doc_person" value="1"> <!-- 1 = DNI -->
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btnGuardarRapidoVinc">
          <i class="fas fa-save"></i> Guardar y Seleccionar
        </button>
      </div>
    </div>
  </div>
</div>
<!-- Fin Modal Vinculación -->
