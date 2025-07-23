<div class="wizard-administrativo-content p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Datos Administrativo</h2>
    </div>

    <div class="card mt-4 shadow-sm">


                {{-- Barra de Progreso --}}
                <div class="card-header bg-white border-0 pb-0">
                    <div class="d-flex align-items-center mb-2">
                        <div class="progress flex-grow-1" style="height: 6px; background: #e5e7eb;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($pasoActual / $totalPasos) * 100 }}%;" aria-valuenow="{{ $pasoActual }}" aria-valuemin="1" aria-valuemax="{{ $totalPasos }}"></div></div>
                        <span class="ms-3 small text-muted">Paso {{ $pasoActual }} de {{ $totalPasos }}</span>
                    </div>
                </div>

                <div class="card-body" style="max-height: 55vh; overflow-y: auto;">
                    <form wire:submit.prevent="save">
                    {{-- PASO 1: Datos Personales --}}
                    <div class="{{ $pasoActual == 1 ? 'd-block' : 'd-none' }}">
                        <div class="card mb-4 ">
                            <div class="card-header">
                                <i class="fas fa-user-circle me-2"></i> Datos Personales
                            </div>
                            <div class="card-body">
                                <x-forms.datos-persona
                                    :tiposDocumentos="$tiposDocumentos"
                                    :generos="$generos"
                                    :tiposPersona="$tiposPersona"
                                />
                            </div>
                        </div>
                    </div>

                    {{-- PASO 2: Datos Laborales --}}
                    <div class="{{ $pasoActual == 2 ? 'd-block' : 'd-none' }}">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-briefcase me-2"></i> Datos Laborales
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Oficina <span class="text-danger">*</span></label>
                                        <select class="form-select @error('datosAdministrativo.id_oficina') is-invalid @enderror" wire:model.live="datosAdministrativo.id_oficina" required>
                                            <option value="">Seleccione...</option>
                                            @foreach($oficinas as $oficina)
                                                <option value="{{ $oficina->id_oficina }}">{{ $oficina->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('datosAdministrativo.id_oficina') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Cargo <span class="text-danger">*</span></label>
                                        <select class="form-select @error('datosAdministrativo.id_cargo') is-invalid @enderror" wire:model.live="datosAdministrativo.id_cargo" required>
                                            <option value="">Seleccione...</option>
                                            @foreach($cargos as $cargo)
                                                <option value="{{ $cargo->id_cargo }}">{{ $cargo->nombre_cargo  }}</option>
                                            @endforeach
                                        </select>
                                        @error('datosAdministrativo.id_cargo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <div>
                    <button type="button" class="btn btn-secondary" wire:click="$dispatch('cerrarModalAdministrativo')"><i class="fas fa-times me-2"></i>Cancelar</button>
                </div>
                <div>
                    @if ($pasoActual > 1)
                        <button type="button" class="btn btn-info me-2" wire:click="pasoAnterior">
                            <i class="fas fa-arrow-left me-2"></i>Anterior
                        </button>
                    @endif

                    @if ($pasoActual < $totalPasos)
                        <button type="button" class="btn btn-primary" wire:click="siguientePaso">
                            Siguiente<i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    @endif

                    @if ($pasoActual == $totalPasos)
                        <button type="button" class="btn btn-success" wire:click="save" wire:loading.attr="disabled">
                            <span wire:loading.remove><i class="fas fa-save me-2"></i>{{ $administrativoId ? 'Actualizar' : 'Guardar' }}</span>
                            <span wire:loading><i class="fas fa-spinner fa-spin me-2"></i>Procesando...</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
</div>


@push('scripts')
    {{-- Scripts específicos para el wizard de proyecto --}}
    <script src="{{ asset('js/wizard-administrativo.js') }}"></script>

    <script>
        // Script de depuración simplificado al máximo
        document.addEventListener('livewire:initialized', () => {
            console.log('Livewire inicializado correctamente');

            // Mostrar un mensaje cuando se cargue la página
            console.log('Script de wizard-administrativo cargado');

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
            Livewire.on('cerrar-modal-administrativo', () => {
                console.log('Cerrando modal desde Livewire');
                // Cerrar el modal usando jQuery (si está disponible)
                if (window.jQuery) {
                    $('#modalAdministrativo').modal('hide');
                }
            });


        });
    </script>
    @include('components.alert-listener')
@endpush

