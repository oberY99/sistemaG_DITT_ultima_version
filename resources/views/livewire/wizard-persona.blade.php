<div class="wizard-persona-content p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Datos Personales</h2>
    </div>

    <div class="card mt-4 shadow-sm">
        <form wire:submit.prevent="guardar">
            <div class="mb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-user me-1"></i>Nombres *</label>
                            <input type="text" class="form-modern @error('nombres') is-invalid @enderror" wire:model="nombres" placeholder="Nombres completos..." required>
                            @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-user-tag me-1"></i>Apellido Paterno *</label>
                            <input type="text" class="form-modern @error('apellido_paterno') is-invalid @enderror" wire:model="apellido_paterno" placeholder="Apellido paterno..." required>
                            @error('apellido_paterno') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-user-tag me-1"></i>Apellido Materno *</label>
                            <input type="text" class="form-modern @error('apellido_materno') is-invalid @enderror" wire:model="apellido_materno" placeholder="Apellido materno..." required>
                            @error('apellido_materno') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-id-card me-1"></i>Tipo Documento *</label>
                            <select class="form-select-modern @error('idTipoDocPerson') is-invalid @enderror" wire:model="idTipoDocPerson" required>
                                <option value="">Seleccionar...</option>
                                @foreach($tiposDocumento as $tipo)
                                <option value="{{ $tipo->id_tipo_doc_person }}">{{ $tipo->descripcion }}</option>
                            @endforeach
                        </select>
                        @error('idTipoDocPerson') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-hashtag me-1"></i>N° Documento *</label>
                            <div class="input-group">
                                <input type="text" class="form-modern @error('nroDoc') is-invalid @enderror" wire:model="nroDoc" placeholder="Número de documento..." required>
                                <button class="btn btn-outline-secondary" type="button" wire:click="buscarPorDNI"><i class="fas fa-search"></i></button>
                            </div>
                            @error('nroDoc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-envelope me-1"></i>Correo Electrónico *</label>
                            <input type="email" class="form-modern @error('correo') is-invalid @enderror" wire:model="correo" placeholder="ejemplo@correo.com" required>
                            @error('correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                        <div class="form-group mb-3">
                        <label class="form-label"><i class="fas fa-phone me-1"></i>Teléfono</label>
                        <input type="text" class="form-modern" wire:model="telefono" placeholder="Teléfono de contacto...">
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-group mb-3">
                        <label class="form-label"><i class="fas fa-map-marker-alt me-1"></i>Dirección</label>
                        <input type="text" class="form-modern" wire:model="direccion" placeholder="Dirección completa...">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="fas fa-venus-mars me-1"></i>Género *</label>
                    <select class="form-select-modern @error('idGenero') is-invalid @enderror" wire:model="idGenero" required>
                        <option value="">Seleccionar...</option>
                        @foreach($generos as $genero)
                            <option value="{{ $genero->id_genero }}">{{ $genero->descripcion }}</option>
                        @endforeach
                    </select>
                    @error('idGenero') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="fas fa-user-shield me-1"></i>Tipo de Persona *</label>
                    <select class="form-select-modern @error('idTipoPersona') is-invalid @enderror" wire:model="idTipoPersona" required>
                        <option value="">Seleccionar...</option>
                        @foreach($tiposPersona as $tipo)
                            <option value="{{ $tipo->id_tipo_persona }}">{{ $tipo->descripcion }}</option>
                        @endforeach
                    </select>
                    @error('idTipoPersona') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="activoSwitch" wire:model="activo">
                        <label class="form-check-label" for="activoSwitch">Activo</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer-custom">
                <button type="button" class="btn-custom btn-secondary-custom" wire:click="$dispatch('cerrar-modal')">
                    <i class="fas fa-times me-2"></i>Cancelar
                </button>
                <button type="submit" class="btn-custom btn-primary-custom">
                    <span wire:loading.remove><i class="fas fa-save me-2"></i>Guardar</span>
                    <span wire:loading><i class="fas fa-spinner fa-spin me-2"></i>Guardando...</span>
                </button>
            </div>
        </form>
</div>

@push('scripts')
    {{-- Scripts específicos para el wizard de persona --}}
    <script src="{{ asset('js/wizard-persona.js') }}"></script>

    <script>
        // Script de depuración simplificado al máximo
        document.addEventListener('livewire:initialized', () => {
            console.log('Livewire inicializado correctamente');

            // Mostrar un mensaje cuando se cargue la página
            console.log('Script de wizard-persona cargado');

            // Escuchar cualquier mensaje de Livewire
            Livewire.hook('message.processed', (message, component) => {
                console.log('Mensaje de Livewire procesado:', message);
            });

            // Escuchar errores de Livewire
            Livewire.hook('message.failed', (message, component) => {
                console.error('Error en Livewire:', message);
                alert('Error en Livewire: ' + (message.response.message || 'Error desconocido'));
            });

            // Escuchar el evento de cierre de modal
            Livewire.on('cerrar-modal-wizard-persona', () => {
                console.log('Cerrando modal desde Livewire');
                // Cerrar el modal usando jQuery (si está disponible)
                if (window.jQuery) {
                    $('#modalWizardPersona').modal('hide');
                }
            });
        });
    </script>
@endpush
