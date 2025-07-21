<div>
    <div class="modal-content">
        <!-- HEADER MODERNO -->
        <div class="modal-header-modern">
            <h5 class="modal-title-modern">
                <i class="fas {{ $administrativoId ? 'fa-edit' : 'fa-plus-circle' }} me-2"></i>
                {{ $modalTitle }}
            </h5>
            <button type="button" class="btn-close btn-close-white" wire:click="cerrarModal" aria-label="Close"></button>
        </div>

        <!-- BODY MODERNO -->
        <div class="modal-body-modern">
            <form wire:submit.prevent="guardarAdministrativo">
                <!-- SECCIÓN: DATOS PERSONALES -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-user-circle"></i>
                        <h5>Datos Personales</h5>
                        <small>Información básica de la persona</small>
                    </div>
                    <div class="section-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label for="nombres" class="form-label-modern">
                                        <i class="fas fa-user me-2"></i>Nombres Completos
                                    </label>
                                    <input type="text" id="nombres" class="form-control-modern" 
                                           wire:model.live="nombres" placeholder="Ej: Juan Carlos">
                                    @error('nombres') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label for="idTipoDocPerson" class="form-label-modern">
                                        <i class="fas fa-id-card me-2"></i>Tipo de Documento
                                    </label>
                                    <select id="idTipoDocPerson" class="form-control-modern" wire:model.live="idTipoDocPerson">
                                        <option value="">Seleccione...</option>
                                        @foreach($tiposDocumento as $tipo)
                                            <option value="{{ $tipo->id_tipo_doc_person }}">{{ $tipo->descripcion }}</option>
                                        @endforeach
                                    </select>
                                    @error('idTipoDocPerson') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label for="nroDoc" class="form-label-modern">
                                        <i class="fas fa-hashtag me-2"></i>Número de Documento
                                    </label>
                                    <div class="input-group">
                                        <input type="text" id="nroDoc" class="form-control-modern" 
                                               wire:model.live="nroDoc" placeholder="Ej: 71234567">
                                        <button class="btn btn-search" type="button" wire:click="buscarPorDNI">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                    @error('nroDoc') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label for="correo" class="form-label-modern">
                                        <i class="fas fa-envelope me-2"></i>Correo Electrónico
                                    </label>
                                    <input type="email" id="correo" class="form-control-modern" 
                                           wire:model.live="correo" placeholder="Ej: juan.perez@example.com">
                                    @error('correo') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label for="telefono" class="form-label-modern">
                                        <i class="fas fa-phone me-2"></i>Teléfono
                                    </label>
                                    <input type="text" id="telefono" class="form-control-modern" 
                                           wire:model.live="telefono" placeholder="Ej: 987654321">
                                    @error('telefono') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label for="fechaNacimiento" class="form-label-modern">
                                        <i class="fas fa-calendar-alt me-2"></i>Fecha de Nacimiento
                                    </label>
                                    <input type="date" id="fechaNacimiento" class="form-control-modern" 
                                           wire:model.live="fechaNacimiento">
                                    @error('fechaNacimiento') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-modern">
                                    <label for="idGenero" class="form-label-modern">
                                        <i class="fas fa-venus-mars me-2"></i>Género
                                    </label>
                                    <select id="idGenero" class="form-control-modern" wire:model.live="idGenero">
                                        <option value="">Seleccione...</option>
                                        @foreach($generos as $genero)
                                            <option value="{{ $genero->id_genero }}">{{ $genero->descripcion }}</option>
                                        @endforeach
                                    </select>
                                    @error('idGenero') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-modern">
                                    <label for="direccion" class="form-label-modern">
                                        <i class="fas fa-map-marker-alt me-2"></i>Dirección
                                    </label>
                                    <input type="text" id="direccion" class="form-control-modern" 
                                           wire:model.live="direccion" placeholder="Ej: Av. Principal 123">
                                    @error('direccion') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECCIÓN: DATOS LABORALES -->
                <div class="form-section mt-4">
                    <div class="section-header">
                        <i class="fas fa-briefcase"></i>
                        <h5>Datos Laborales</h5>
                        <small>Información sobre el cargo y la oficina</small>
                    </div>
                    <div class="section-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label for="idOficina" class="form-label-modern">
                                        <i class="fas fa-building me-2"></i>Oficina
                                    </label>
                                    <select id="idOficina" class="form-control-modern" wire:model.live="idOficina">
                                        <option value="">Seleccione...</option>
                                        @foreach($oficinas as $oficina)
                                            <option value="{{ $oficina->id_oficina }}">{{ $oficina->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('idOficina') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label for="idCargo" class="form-label-modern">
                                        <i class="fas fa-user-tag me-2"></i>Cargo
                                    </label>
                                    <select id="idCargo" class="form-control-modern" wire:model.live="idCargo">
                                        <option value="">Seleccione...</option>
                                        @foreach($cargos as $cargo)
                                            <option value="{{ $cargo->id_cargo }}">{{ $cargo->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('idCargo') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECCIÓN: ESTADO DEL ADMINISTRATIVO -->
                <div class="form-section mt-4">
                    <div class="section-header">
                        <i class="fas fa-toggle-on"></i>
                        <h5>Estado del Administrativo</h5>
                        <small>Configuración del estado activo/inactivo</small>
                    </div>
                    <div class="section-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-switch-modern">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="switch-info">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas {{ $activo ? 'fa-toggle-on' : 'fa-toggle-off' }} me-2"
                                                   style="color: {{ $activo ? 'var(--success-color)' : 'var(--danger-color)' }}; font-size: 1.2rem;"></i>
                                                <strong style="color: {{ $activo ? 'var(--success-color)' : 'var(--danger-color)' }};">
                                                    {{ $activo ? 'Administrativo Activo' : 'Administrativo Inactivo' }}
                                                </strong>
                                            </div>
                                            <small class="text-muted">
                                                {{ $activo ? 'El administrativo puede acceder al sistema y realizar sus funciones.' : 'El administrativo no puede acceder al sistema.' }}
                                            </small>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input switch-modern" type="checkbox"
                                                   id="activo" wire:model.live="activo">
                                            <label class="form-check-label" for="activo"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- FOOTER MODERNO -->
        <div class="modal-footer-modern">
            <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                <i class="fas fa-times me-2"></i>Cancelar
            </button>
            <button type="button" class="btn btn-save" wire:click="save">
                <i class="fas {{ $administrativoId ? 'fa-save' : 'fa-plus' }} me-2"></i>
                {{ $administrativoId ? 'Actualizar Administrativo' : 'Registrar Administrativo' }}
            </button>
        </div>
    </div>
</div>
