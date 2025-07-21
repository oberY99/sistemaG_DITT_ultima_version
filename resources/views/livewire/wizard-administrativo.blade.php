<div class="livewire-modal-overlay">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas {{ $administrativoId ? 'fa-edit' : 'fa-plus-circle' }} me-2"></i>{{ $modalTitle }}</h5>
                <button type="button" class="btn-close-custom" wire:click="$dispatch('cerrarModalAdministrativo')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">

                {{-- Barra de Progreso --}}
                <div class="progress mb-4" style="height: 20px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($pasoActual / $totalPasos) * 100 }}%;" aria-valuenow="{{ $pasoActual }}" aria-valuemin="1" aria-valuemax="{{ $totalPasos }}">
                        Paso {{ $pasoActual }} de {{ $totalPasos }}
                    </div>
                </div>

                <form wire:submit.prevent="save">
                    {{-- PASO 1: Datos Personales --}}
                    <div class="{{ $pasoActual == 1 ? 'd-block' : 'd-none' }}">
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-user-circle me-2"></i> Datos Personales
                            </div>
                            <div class="card-body">
                                <x-forms.datos-persona 
                                    :tiposDocumentos="$tiposDocumentos"
                                    :generos="$generos"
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
                                                <option value="{{ $cargo->id_cargo }}">{{ $cargo->nombre }}</option>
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
</div>
