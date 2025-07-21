<div class="modal-content">
    <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-user-graduate me-2"></i>{{ $estudianteId ? 'Editar Estudiante' : 'Nuevo Estudiante' }}</h5>
        <button type="button" class="btn-close-custom" wire:click="$dispatch('cerrarModalEstudiante')"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body">

        {{-- Barra de Progreso --}}
        <div class="progress mb-4" style="height: 20px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($pasoActual / 2) * 100 }}%;" aria-valuenow="{{ $pasoActual }}" aria-valuemin="1" aria-valuemax="2">
                Paso {{ $pasoActual }} de 2
            </div>
        </div>

        <form wire:submit.prevent="guardar">
            {{-- PASO 1: Datos Personales --}}
            <div class="{{ $pasoActual == 1 ? 'd-block' : 'd-none' }}">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-user-circle me-2"></i> Datos Personales
                    </div>
                    <div class="card-body">
                        <x-forms.datos-persona />
                    </div>
                </div>
            </div>

            {{-- PASO 2: Datos del Estudiante --}}
            <div class="{{ $pasoActual == 2 ? 'd-block' : 'd-none' }}">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-graduation-cap me-2"></i> Datos Académicos
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Escuela Profesional <span class="text-danger">*</span></label>
                                <select class="form-select @error('datosEstudiante.id_escuela') is-invalid @enderror" wire:model.live="datosEstudiante.id_escuela" required>
                                    <option value="">Seleccione...</option>
                                    @foreach($escuelas as $escuela)
                                        <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('datosEstudiante.id_escuela') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Código de Estudiante <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('datosEstudiante.codigo') is-invalid @enderror" wire:model.live="datosEstudiante.codigo" placeholder="Ingrese código..." required>
                                @error('datosEstudiante.codigo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer d-flex justify-content-between">
        <div>
            <button type="button" class="btn btn-secondary" wire:click="$dispatch('cerrarModalEstudiante')"><i class="fas fa-times me-2"></i>Cancelar</button>
        </div>
        <div>
            @if ($pasoActual > 1)
                <button type="button" class="btn btn-info me-2" wire:click="wizardAnterior">
                    <i class="fas fa-arrow-left me-2"></i>Anterior
                </button>
            @endif

            @if ($pasoActual < 2)
                <button type="button" class="btn btn-primary" wire:click="siguientePaso">
                    Siguiente<i class="fas fa-arrow-right ms-2"></i>
                </button>
            @endif

            @if ($pasoActual == 2)
                <button type="button" class="btn btn-success" wire:click="guardar" wire:loading.attr="disabled">
                    <span wire:loading.remove><i class="fas fa-save me-2"></i>{{ $estudianteId ? 'Actualizar' : 'Guardar' }}</span>
                    <span wire:loading><i class="fas fa-spinner fa-spin me-2"></i>Procesando...</span>
                </button>
            @endif
        </div>
    </div>
</div>
