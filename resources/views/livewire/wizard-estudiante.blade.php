<div>
    <form wire:submit.prevent="guardar">
        <div class="modal-header modern-header">
            <h5 class="modal-title">
                <i class="fas {{ $modo === 'crear' ? 'fa-user-plus' : 'fa-user-graduate' }} me-2"></i>
                {{ $modo === 'crear' ? 'Registrar Nuevo Estudiante' : 'Editar Estudiante' }}
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <!-- SECCIÓN: DATOS PERSONALES -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-user-circle"></i>
                    <h6>Datos Personales</h6>
                </div>
                <div class="section-content">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-id-card me-1"></i>Tipo de Documento *</label>
                            <select class="form-modern @error('idTipoDocPerson') is-invalid @enderror" wire:model.live="idTipoDocPerson" required>
                                <option value="">📄 Seleccionar tipo...</option>
                                @foreach($tiposDocumento as $tipo)
                                    <option value="{{ $tipo->id_tipo_doc_person }}">{{ $tipo->descripcion }}</option>
                                @endforeach
                            </select>
                            @error('idTipoDocPerson') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="id_genero"><i class="fas fa-venus-mars"></i> Género</label>
                            <select id="id_genero" class="form-control-modern" wire:model.defer="id_genero">
                                <option value="">Seleccionar género...</option>
                                @foreach($generos as $genero)
                                    <option value="{{ $genero->id_genero }}">{{ $genero->descripcion }}</option>
                                @endforeach
                            </select>
                            @error('id_genero') <span class="error-modern">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="id_tipo_doc_person"><i class="fas fa-id-card"></i> Tipo de Documento</label>
                            <select id="id_tipo_doc_person" class="form-control-modern" wire:model.defer="id_tipo_doc_person">
                                <option value="">Seleccionar tipo...</option>
                                @foreach($tiposDocumento as $tipo)
                                    <option value="{{ $tipo->id_tipo_doc_person }}">{{ $tipo->descripcion }}</option>
                                @endforeach
                            </select>
                            @error('id_tipo_doc_person') <span class="error-modern">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="nro_doc"><i class="fas fa-hashtag"></i> Número de Documento</label>
                            <input type="text" id="nro_doc" class="form-control-modern" placeholder="Ej: 12345678" wire:model.defer="nro_doc">
                            @error('nro_doc') <span class="error-modern">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="correo"><i class="fas fa-envelope"></i> Correo Electrónico</label>
                            <input type="email" id="correo" class="form-control-modern" placeholder="Ej: correo@ejemplo.com" wire:model.defer="correo">
                            @error('correo') <span class="error-modern">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
                            <input type="tel" id="telefono" class="form-control-modern" placeholder="Ej: 987654321" wire:model.defer="telefono">
                            @error('telefono') <span class="error-modern">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección Datos Académicos -->
            <div class="form-section-modern">
                <h6 class="form-section-title-modern">Datos Académicos</h6>
                <div class="row gx-3">
                    <div class="col-md-8">
                        <div class="form-group-modern">
                            <label for="id_escuela"><i class="fas fa-school"></i> Escuela Profesional</label>
                            <select id="id_escuela" class="form-control-modern" wire:model.defer="id_escuela">
                                <option value="">Seleccionar escuela...</option>
                                @foreach($escuelas as $escuela)
                                    <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}</option>
                                @endforeach
                            </select>
                            @error('id_escuela') <span class="error-modern">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-barcode me-1"></i>Código de Estudiante *</label>
                            <input type="text" class="form-modern @error('codigo') is-invalid @enderror" wire:model="codigo" placeholder="Código único del estudiante..." required>
                            @error('codigo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: ESTADO -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-toggle-on"></i>
                    <h6>Estado</h6>
                </div>
                <div class="section-content">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-check form-switch form-switch-modern">
                                <input class="form-check-input" type="checkbox" id="activo" wire:model="activo">
                                <label class="form-check-label" for="activo">
                                    <i class="fas {{ $activo ? 'fa-check-circle' : 'fa-times-circle' }} me-2"></i>
                                    {{ $activo ? 'Estudiante Activo' : 'Estudiante Inactivo' }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-cancel" wire:click="cerrar">
                <i class="fas fa-times me-2"></i>Cancelar
            </button>
            <button type="submit" class="btn btn-save">
                <i class="fas {{ $modo === 'editar' ? 'fa-save' : 'fa-plus-circle' }} me-2"></i>
                {{ $modo === 'editar' ? 'Actualizar Estudiante' : 'Registrar Estudiante' }}
            </button>
        </div>
    </form>
</div>
