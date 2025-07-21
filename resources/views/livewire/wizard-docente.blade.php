<div>
    <form wire:submit.prevent="guardar">
        <!-- Encabezado del Modal -->
        <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; border-bottom: none; padding: 1.5rem;">
            <h5 class="modal-title">
                <i class="fas {{ $modo === 'editar' ? 'fa-user-tie' : 'fa-user-plus' }} me-2"></i>
                {{ $modo === 'editar' ? 'Editar Docente' : 'Registrar Nuevo Docente' }}
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Cuerpo del Modal -->
        <div class="modal-body" style="padding: 2rem;">
            <!-- SECCIÓN: DATOS PERSONALES -->
            <div class="form-section mb-4">
                <div class="section-header">
                    <h6><i class="fas fa-user-circle me-2"></i>Datos Personales</h6>
                </div>
                <div class="section-content">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-modern"><i class="fas fa-id-card me-2"></i>Tipo de Documento *</label>
                            <select class="form-modern @error('idTipoDocPerson') is-invalid @enderror" wire:model.live="idTipoDocPerson" required>
                                <option value="">📄 Seleccionar...</option>
                                @foreach($tiposDocumento as $tipo)
                                    <option value="{{ $tipo->id_tipo_doc_person }}">{{ $tipo->descripcion }}</option>
                                @endforeach
                            </select>
                            @error('idTipoDocPerson') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern"><i class="fas fa-hashtag me-2"></i>Número de Documento *</label>
                            <div class="input-group">
                                <input type="text" class="form-modern @error('nroDoc') is-invalid @enderror" wire:model.live="nroDoc" placeholder="Ingrese el número...">
                                <button class="btn btn-search" type="button" wire:click="buscarPorDNI" wire:loading.attr="disabled" wire:target="buscarPorDNI">
                                    <span wire:loading.remove wire:target="buscarPorDNI"><i class="fas fa-search"></i></span>
                                    <span wire:loading wire:target="buscarPorDNI" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                            @error('nroDoc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-12">
                            <label class="form-label-modern"><i class="fas fa-user me-2"></i>Nombres Completos *</label>
                            <input type="text" class="form-modern @error('nombres') is-invalid @enderror" wire:model.live="nombres" placeholder="Nombres completos..." required>
                            @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern"><i class="fas fa-envelope me-2"></i>Correo Electrónico *</label>
                            <input type="email" class="form-modern @error('correo') is-invalid @enderror" wire:model.live="correo" placeholder="correo@ejemplo.com" required>
                            @error('correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern"><i class="fas fa-phone me-2"></i>Teléfono</label>
                            <input type="text" class="form-modern @error('telefono') is-invalid @enderror" wire:model.live="telefono" placeholder="Número de teléfono...">
                            @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-12">
                            <label class="form-label-modern"><i class="fas fa-map-marker-alt me-2"></i>Dirección</label>
                            <input type="text" class="form-modern @error('direccion') is-invalid @enderror" wire:model.live="direccion" placeholder="Dirección completa...">
                            @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern"><i class="fas fa-calendar-alt me-2"></i>Fecha de Nacimiento</label>
                            <input type="date" class="form-modern @error('fechaNacimiento') is-invalid @enderror" wire:model.live="fechaNacimiento">
                            @error('fechaNacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern"><i class="fas fa-venus-mars me-2"></i>Género *</label>
                            <select class="form-modern @error('idGenero') is-invalid @enderror" wire:model.live="idGenero" required>
                                <option value="">🚻 Seleccionar...</option>
                                @foreach($generos as $genero)
                                    <option value="{{ $genero->id_genero }}">{{ $genero->descripcion }}</option>
                                @endforeach
                            </select>
                            @error('idGenero') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: DATOS LABORALES -->
            <div class="form-section mb-4">
                <div class="section-header">
                    <h6><i class="fas fa-briefcase me-2"></i>Datos Laborales</h6>
                </div>
                <div class="section-content">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-modern"><i class="fas fa-university me-2"></i>Escuela *</label>
                            <select class="form-modern @error('idEscuela') is-invalid @enderror" wire:model.live="idEscuela" required>
                                <option value="">🏢 Seleccionar escuela...</option>
                                @foreach($escuelas as $escuela)
                                    <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}</option>
                                @endforeach
                            </select>
                            @error('idEscuela') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern"><i class="fas fa-user-shield me-2"></i>Cargo *</label>
                            <input type="text" class="form-modern @error('cargo') is-invalid @enderror" wire:model.live="cargo" placeholder="Ej: Profesor Principal" required>
                            @error('cargo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-12">
                            <label class="form-label-modern"><i class="fas fa-calendar-check me-2"></i>Fecha de Inicio *</label>
                            <input type="date" class="form-modern @error('fechaInicio') is-invalid @enderror" wire:model.live="fechaInicio" required>
                            @error('fechaInicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- SECCIÓN: ESTADO -->
            <div class="form-section mb-4">
                <div class="section-header">
                    <h6><i class="fas fa-toggle-on me-2"></i>Estado del Docente</h6>
                </div>
                <div class="section-content">
                    <div class="form-group-modern">
                        <div class="form-switch-modern">
                            <input type="checkbox" class="form-check-input-modern" id="activoDocente" wire:model.live="activo">
                            <label class="form-check-label-modern" for="activoDocente">
                                <i class="fas {{ $activo ? 'fa-check-circle' : 'fa-times-circle' }} me-2" style="color: {{ $activo ? 'var(--success-color)' : 'var(--danger-color)' }};"></i>
                                <strong>{{ $activo ? 'Docente Activo' : 'Docente Inactivo' }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $activo ? 'El docente podrá acceder al sistema y será visible en los registros.' : 'El docente no podrá acceder al sistema y no será visible en los registros.' }}
                                </small>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pie del Modal -->
        <div class="modal-footer" style="background: var(--light-color); border-top: 1px solid var(--border-color); padding: 1.5rem;">
            <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                <i class="fas fa-times me-2"></i>Cancelar
            </button>
            <button type="submit" class="btn btn-save">
                <span wire:loading.remove wire:target="guardar">
                    <i class="fas {{ $modo === 'editar' ? 'fa-save' : 'fa-plus-circle' }} me-2"></i>
                    {{ $modo === 'editar' ? 'Actualizar Docente' : 'Registrar Docente' }}
                </span>
                <span wire:loading wire:target="guardar" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <span wire:loading wire:target="guardar">{{ $modo === 'editar' ? 'Actualizando...' : 'Registrando...' }}</span>
            </button>
        </div>
    </form>
</div>
