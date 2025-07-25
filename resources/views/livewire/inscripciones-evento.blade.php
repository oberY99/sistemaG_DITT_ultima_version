<div>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Participantes en {{ $evento->nombre }}</h6>
            <div class="d-flex align-items-center">
                <span class="mr-3 text-{{ $evento->inscritos_actual >= $evento->cupo_max ? 'danger' : 'success' }} font-weight-bold">
                    {{ $evento->inscritos_actual }}/{{ $evento->cupo_max }} inscritos
                </span>
                <button class="btn btn-sm btn-primary" wire:click="openModal('create')" 
                        {{ $evento->inscritos_actual >= $evento->cupo_max ? 'disabled' : '' }}>
                    <i class="fas fa-plus fa-sm"></i> Inscribir Participante
                </button>
            </div>
        </div>
        <div class="card-body">
            <!-- Buscador -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar participante..."
                            wire:model.live.debounce.300ms="search">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-control" wire:model.live="perPage">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                </div>
            </div>

            <!-- Tabla de inscripciones -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Asistencia</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inscripciones as $inscripcion)
                            <tr>
                                <td>{{ $inscripcion->persona->nombre_completo ?? $inscripcion->persona->nombre . ' ' . $inscripcion->persona->apellido }}</td>
                                <td>{{ $inscripcion->persona->email ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" 
                                               id="asistio{{ $inscripcion->id_inscripcion }}" 
                                               {{ $inscripcion->asistio ? 'checked' : '' }}
                                               wire:click="registrarAsistencia({{ $inscripcion->id_inscripcion }}, {{ $inscripcion->asistio ? 'false' : 'true' }})">
                                        <label class="custom-control-label" for="asistio{{ $inscripcion->id_inscripcion }}">
                                            {{ $inscripcion->asistio ? 'Asistió' : 'Pendiente' }}
                                        </label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary" 
                                            wire:click="openModal('edit', {{ $inscripcion->id_inscripcion }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" 
                                            wire:click="delete({{ $inscripcion->id_inscripcion }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No hay participantes inscritos en este evento</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="row">
                <div class="col-12">
                    {{ $inscripciones->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para inscribir/editar participante -->
    <div class="modal fade" id="inscripcionModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $modalMode === 'create' ? 'Inscribir Participante' : 'Editar Inscripción' }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="save">
                        @if ($modalMode === 'create')
                        <div class="form-group">
                            <label for="id_persona">Persona</label>
                            <select class="form-control @error('id_persona') is-invalid @enderror" 
                                    id="id_persona" wire:model="id_persona">
                                <option value="">Seleccione una persona</option>
                                @foreach ($personasDisponibles as $persona)
                                    <option value="{{ $persona->id_persona }}">
                                        {{ $persona->nombre }} {{ $persona->apellido }} - {{ $persona->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_persona') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        @endif
                        
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" 
                                       id="asistio" wire:model="asistio">
                                <label class="custom-control-label" for="asistio">
                                    Registrar asistencia
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="observacion">Observaciones</label>
                            <textarea class="form-control @error('observacion') is-invalid @enderror" 
                                      id="observacion" wire:model="observacion" rows="3"></textarea>
                            @error('observacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeModal">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', function () {
            Livewire.on('inscripcion-guardada', function(message) {
                $('#inscripcionModal').modal('hide');
                toastr.success(message);
            });
            
            Livewire.on('inscripcion-error', function(message) {
                toastr.error(message);
            });
        });

        window.addEventListener('showInscripcionModal', event => {
            $('#inscripcionModal').modal('show');
        });
    </script>
    @endpush
</div>
