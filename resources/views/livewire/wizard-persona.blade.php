<div class="wizard-proyecto-content p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Datos Personales</h2>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-body" style="max-height: 55vh; overflow-y: auto; ">
            <form wire:submit.prevent="guardar">
                <div class="mb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-semibold">Nombre completo<span  class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nombres') is-invalid @enderror" wire:model.defer="nombres" placeholder="Nombres completos..." aria-describedby="error-nombre">
                                @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Tipo Documento <span class="text-danger">*</span></label>
                                <select class="form-control @error('id_tipo_doc_person') is-invalid @enderror" wire:model="id_tipo_doc_person" required disabled>
                                    <option value="">DNI</option>
                                    @foreach($component->tiposDocumento as $tipo)
                                    <option value="{{ $tipo->id_tipo_doc_person }}">{{ $tipo->descripcion }}</option>
                                @endforeach
                            </select>
                            @error('id_tipo_doc_person') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label"><i class="fas fa-hashtag me-1"></i>N° Documento *</label>
                                <div class="input-group">
                                    <input type="text" class="form-control @error('nroDoc') is-invalid @enderror" wire:model="nroDoc" placeholder="Número de documento..." required>
                                    <button class="btn btn-outline-secondary" type="button" wire:click="buscarPorDNI"><i class="fas fa-search"></i></button>
                                </div>
                                @error('nroDoc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label"><i class="fas fa-envelope me-1"></i>Correo Electrónico *</label>
                                <input type="email" class="form-control @error('correo') is-invalid @enderror" wire:model="correo" placeholder="ejemplo@correo.com" required>
                                @error('correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                            <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-phone me-1"></i>Teléfono</label>
                            <input type="text" class="form-control" wire:model="telefono" placeholder="Teléfono de contacto...">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-map-marker-alt me-1"></i>Dirección</label>
                            <input type="text" class="form-control" wire:model="direccion" placeholder="Dirección completa...">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label"><i class="fas fa-venus-mars me-1"></i>Género *</label>
                        <select class="form-select @error('idGenero') is-invalid @enderror" wire:model="idGenero" required>
                            <option value="">Seleccione...</option>
                            @foreach($component->generos as $genero)
                                <option value="{{ $genero->id_genero }}">{{ $genero->nombre }}</option>
                            @endforeach
                        </select>
                        @error('idGenero') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label"><i class="fas fa-user-shield me-1"></i>Tipo de Persona *</label>
                        <select class="form-select @error('idTipoPersona') is-invalid @enderror" wire:model="idTipoPersona" required>
                            <option value="">Seleccione...</option>
                            @foreach($component->tiposPersona as $tipo)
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
                <div class="card-footer d-flex justify-content-between sticky-bottom" style="position:sticky; bottom:0; z-index:20; background:#fff; border-top:1px solid #eee;">
                                        <button type="button" class="btn btn-secondary" wire:click="$dispatch('cerrarModalCrear')">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <span wire:loading.remove><i class="fas fa-save"></i> Guardar</span>
                        <span wire:loading><i class="fas fa-spinner fa-spin"></i>Guardando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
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
