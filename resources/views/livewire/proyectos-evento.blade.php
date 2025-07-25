<div>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Proyectos en {{ $evento->nombre }}</h6>
            <button class="btn btn-sm btn-primary" wire:click="openModal('create')">
                <i class="fas fa-plus fa-sm"></i> Asignar Proyecto
            </button>
        </div>
        <div class="card-body">
            <!-- Buscador -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar proyecto..."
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

            <!-- Tabla de proyectos -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Código</th>
                            <th>Proyecto</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proyectosEvento as $proyectoEvento)
                            <tr>
                                <td>{{ $proyectoEvento->proyecto->codigo ?? 'N/A' }}</td>
                                <td>{{ $proyectoEvento->proyecto->nombre ?? 'N/A' }}</td>
                                <td>{{ $proyectoEvento->situacion->nombre ?? 'Sin estado' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary" 
                                            wire:click="openModal('edit', {{ $proyectoEvento->id_proyecto_evento }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" 
                                            wire:click="delete({{ $proyectoEvento->id_proyecto_evento }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No hay proyectos asignados a este evento</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="row">
                <div class="col-12">
                    {{ $proyectosEvento->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para asignar/editar proyectos -->
    <div class="modal fade" id="proyectoEventoModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $modalMode === 'create' ? 'Asignar Proyecto' : 'Editar Proyecto' }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="save">
                        @if ($modalMode === 'create')
                        <div class="form-group">
                            <label for="id_proyecto">Proyecto</label>
                            <select class="form-control @error('id_proyecto') is-invalid @enderror" 
                                    id="id_proyecto" wire:model="id_proyecto">
                                <option value="">Seleccione un proyecto</option>
                                @foreach ($proyectosDisponibles as $proyecto)
                                    <option value="{{ $proyecto->id_proyecto }}">
                                        {{ $proyecto->codigo }} - {{ $proyecto->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_proyecto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        @endif
                        
                        <div class="form-group">
                            <label for="id_situacion">Estado</label>
                            <select class="form-control @error('id_situacion') is-invalid @enderror" 
                                    id="id_situacion" wire:model="id_situacion">
                                <option value="">Seleccione un estado</option>
                                @foreach ($situaciones as $situacion)
                                    <option value="{{ $situacion->id_situacion }}">{{ $situacion->nombre }}</option>
                                @endforeach
                            </select>
                            @error('id_situacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="observaciones">Observaciones</label>
                            <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                      id="observaciones" wire:model="observaciones" rows="3"></textarea>
                            @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
            Livewire.on('evento-guardado', function(message) {
                $('#proyectoEventoModal').modal('hide');
                toastr.success(message);
            });
            
            Livewire.on('evento-error', function(message) {
                toastr.error(message);
            });
        });

        window.addEventListener('showModal', event => {
            $('#proyectoEventoModal').modal('show');
        });
    </script>
    @endpush
</div>
