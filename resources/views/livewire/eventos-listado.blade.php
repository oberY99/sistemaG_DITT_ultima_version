<div>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Gestión de Eventos</h6>
            <div class="dropdown no-arrow">
                <button class="btn btn-sm btn-primary shadow-sm" wire:click="openCreateModal">
                    <i class="fas fa-plus fa-sm text-white-50 mr-1"></i>
                    Crear Evento
                </button>
            </div>
        </div>
        <div class="card-body">
            <!-- Barra de búsqueda y filtros -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por código, nombre o ubicación..."
                            wire:model.live.debounce.300ms="search">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" wire:click="limpiarBusqueda">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-right">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Mostrar</span>
                        </div>
                        <select class="form-control" wire:model.live="perPage">
                            <option>10</option>
                            <option>25</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tabla de eventos -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th wire:click="sortBy('codigo')" class="cursor-pointer">
                                Código
                                @if ($sortField === 'codigo')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('nombre')" class="cursor-pointer">
                                Nombre
                                @if ($sortField === 'nombre')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('fecha_inicio')" class="cursor-pointer">
                                Fecha Inicio
                                @if ($sortField === 'fecha_inicio')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('fecha_fin')" class="cursor-pointer">
                                Fecha Fin
                                @if ($sortField === 'fecha_fin')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th>Tipo</th>
                            <th>Cupo</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($eventos as $evento)
                            <tr>
                                <td>{{ $evento->codigo }}</td>
                                <td>{{ $evento->nombre }}</td>
                                <td>{{ \Carbon\Carbon::parse($evento->fecha_inicio)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($evento->fecha_fin)->format('d/m/Y') }}</td>
                                <td>{{ $evento->tipoEvento ? $evento->tipoEvento->nombre : 'N/A' }}</td>
                                <td>{{ $evento->inscritos_actual }}/{{ $evento->cupo_max }}</td>
                                <td>
                                    @if ($evento->estado == 1)
                                        <span class="badge badge-success">Activo</span>
                                    @else
                                        <span class="badge badge-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-outline-primary" wire:click="openViewModal({{ $evento->id_evento }})" title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" wire:click="openEditModal({{ $evento->id_evento }})" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger" wire:click="openDeleteModal({{ $evento->id_evento }})" title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-3">No se encontraron eventos</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="row">
                <div class="col-12">
                    {{ $eventos->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para ver detalles del evento -->
    <div class="modal fade" id="viewModal" tabindex="-1" wire:ignore.self aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles del Evento</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeViewModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if ($selectedEvento)
                    <div class="row">
                        @if ($selectedEvento->url_imagen)
                            <div class="col-md-4 text-center mb-3">
                                <img src="{{ asset('storage/' . $selectedEvento->url_imagen) }}" 
                                     class="img-fluid rounded" alt="{{ $selectedEvento->nombre }}">
                            </div>
                            <div class="col-md-8">
                        @else
                            <div class="col-12">
                        @endif
                                <h4>{{ $selectedEvento->nombre }}</h4>
                                <p class="text-muted">Código: {{ $selectedEvento->codigo }}</p>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p><strong>Tipo:</strong> {{ $selectedEvento->tipoEvento->nombre }}</p>
                                        <p><strong>Fecha Inicio:</strong> {{ \Carbon\Carbon::parse($selectedEvento->fecha_inicio)->format('d/m/Y') }}</p>
                                        <p><strong>Fecha Fin:</strong> {{ \Carbon\Carbon::parse($selectedEvento->fecha_fin)->format('d/m/Y') }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Ubicación:</strong> {{ $selectedEvento->ubicacion }}</p>
                                        <p><strong>Cupo:</strong> {{ $selectedEvento->inscritos_actual }}/{{ $selectedEvento->cupo_max }}</p>
                                        <p><strong>Responsable:</strong> {{ $selectedEvento->responsable->nombre_completo ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <h6>Descripción:</h6>
                                    <p>{{ $selectedEvento->descripcion }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Proyectos Participantes ({{ $selectedEvento->proyectosEvento->count() }})</h6>
                                @if ($selectedEvento->proyectosEvento->count() > 0)
                                    <ul class="list-group">
                                        @foreach ($selectedEvento->proyectosEvento->take(5) as $proyectoEvento)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ $proyectoEvento->proyecto->codigo ?? 'N/A' }} - {{ $proyectoEvento->proyecto->nombre ?? 'N/A' }}
                                                <span class="badge badge-primary badge-pill">
                                                    {{ $proyectoEvento->situacion->nombre ?? 'Sin estado' }}
                                                </span>
                                            </li>
                                        @endforeach
                                        @if ($selectedEvento->proyectosEvento->count() > 5)
                                            <li class="list-group-item text-center text-muted">
                                                Y {{ $selectedEvento->proyectosEvento->count() - 5 }} más...
                                            </li>
                                        @endif
                                    </ul>
                                @else
                                    <p class="text-muted">No hay proyectos asociados</p>
                                @endif
                            </div>
                            
                            <div class="col-md-6">
                                <h6>Participantes ({{ $selectedEvento->inscripciones->count() }})</h6>
                                @if ($selectedEvento->inscripciones->count() > 0)
                                    <ul class="list-group">
                                        @foreach ($selectedEvento->inscripciones->take(5) as $inscripcion)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ $inscripcion->persona->nombre_completo ?? 'N/A' }}
                                                @if ($inscripcion->asistio)
                                                    <span class="badge badge-success badge-pill">Asistió</span>
                                                @else
                                                    <span class="badge badge-secondary badge-pill">Pendiente</span>
                                                @endif
                                            </li>
                                        @endforeach
                                        @if ($selectedEvento->inscripciones->count() > 5)
                                            <li class="list-group-item text-center text-muted">
                                                Y {{ $selectedEvento->inscripciones->count() - 5 }} más...
                                            </li>
                                        @endif
                                    </ul>
                                @else
                                    <p class="text-muted">No hay participantes inscritos</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeViewModal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para crear evento -->
    <div class="modal fade" id="createModal" tabindex="-1" wire:ignore.self aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Evento</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeCreateModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="createEvento">
                        <div class="form-group">
                            <label for="codigo">Código <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('codigo') is-invalid @enderror" 
                                   id="codigo" wire:model="codigo" placeholder="Código único del evento">
                            @error('codigo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="nombre">Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" wire:model="nombre" placeholder="Nombre del evento">
                            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="descripcion">Descripción <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                     id="descripcion" wire:model="descripcion" rows="3"></textarea>
                            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_inicio">Fecha Inicio <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                           id="fecha_inicio" wire:model="fecha_inicio">
                                    @error('fecha_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_fin">Fecha Fin <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('fecha_fin') is-invalid @enderror" 
                                           id="fecha_fin" wire:model="fecha_fin">
                                    @error('fecha_fin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="ubicacion">Ubicación <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('ubicacion') is-invalid @enderror" 
                                   id="ubicacion" wire:model="ubicacion" placeholder="Ubicación del evento">
                            @error('ubicacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="cupo_max">Cupo Máximo <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('cupo_max') is-invalid @enderror" 
                                   id="cupo_max" wire:model="cupo_max" min="1">
                            @error('cupo_max') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="id_tipo_evento">Tipo de Evento <span class="text-danger">*</span></label>
                            <select class="form-control @error('id_tipo_evento') is-invalid @enderror" 
                                    id="id_tipo_evento" wire:model="id_tipo_evento">
                                <option value="">Seleccione un tipo</option>
                                @foreach ($tiposEvento as $tipo)
                                    <option value="{{ $tipo->id_tipo_evento }}">{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            @error('id_tipo_evento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="id_responsable">Responsable <span class="text-danger">*</span></label>
                            <select class="form-control @error('id_responsable') is-invalid @enderror" 
                                    id="id_responsable" wire:model="id_responsable">
                                <option value="">Seleccione un responsable</option>
                                @foreach ($responsables as $responsable)
                                    <option value="{{ $responsable->id_persona }}">{{ $responsable->nombre_completo }}</option>
                                @endforeach
                            </select>
                            @error('id_responsable') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="tempImagen">Imagen</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('tempImagen') is-invalid @enderror" 
                                       id="tempImagen" wire:model="tempImagen" accept="image/*">
                                <label class="custom-file-label" for="tempImagen">Elegir imagen</label>
                            </div>
                            @error('tempImagen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if ($tempImagen)
                                <div class="mt-2">
                                    <img src="{{ $tempImagen->temporaryUrl() }}" class="img-thumbnail" style="max-height: 150px">
                                </div>
                            @endif
                        </div>
                        
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="estado" wire:model="estado">
                                <label class="custom-control-label" for="estado">Activo</label>
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeCreateModal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para editar evento -->
    <div class="modal fade" id="editModal" tabindex="-1" wire:ignore.self aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Evento</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeEditModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if ($selectedEvento)
                    <form wire:submit.prevent="updateEvento">
                        <div class="form-group">
                            <label for="edit_codigo">Código <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('codigo') is-invalid @enderror" 
                                   id="edit_codigo" wire:model="codigo">
                            @error('codigo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_nombre">Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   id="edit_nombre" wire:model="nombre">
                            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_descripcion">Descripción <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                     id="edit_descripcion" wire:model="descripcion" rows="3"></textarea>
                            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_fecha_inicio">Fecha Inicio <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                           id="edit_fecha_inicio" wire:model="fecha_inicio">
                                    @error('fecha_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_fecha_fin">Fecha Fin <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('fecha_fin') is-invalid @enderror" 
                                           id="edit_fecha_fin" wire:model="fecha_fin">
                                    @error('fecha_fin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_ubicacion">Ubicación <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('ubicacion') is-invalid @enderror" 
                                   id="edit_ubicacion" wire:model="ubicacion">
                            @error('ubicacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_cupo_max">Cupo Máximo <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('cupo_max') is-invalid @enderror" 
                                   id="edit_cupo_max" wire:model="cupo_max" min="1">
                            @error('cupo_max') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_id_tipo_evento">Tipo de Evento <span class="text-danger">*</span></label>
                            <select class="form-control @error('id_tipo_evento') is-invalid @enderror" 
                                    id="edit_id_tipo_evento" wire:model="id_tipo_evento">
                                <option value="">Seleccione un tipo</option>
                                @foreach ($tiposEvento as $tipo)
                                    <option value="{{ $tipo->id_tipo_evento }}">{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            @error('id_tipo_evento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_id_responsable">Responsable <span class="text-danger">*</span></label>
                            <select class="form-control @error('id_responsable') is-invalid @enderror" 
                                    id="edit_id_responsable" wire:model="id_responsable">
                                <option value="">Seleccione un responsable</option>
                                @foreach ($responsables as $responsable)
                                    <option value="{{ $responsable->id_persona }}">{{ $responsable->nombre_completo }}</option>
                                @endforeach
                            </select>
                            @error('id_responsable') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_tempImagen">Imagen</label>
                            @if ($imagen)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $imagen) }}" class="img-thumbnail" style="max-height: 100px">
                                    <small class="form-text text-muted">Imagen actual</small>
                                </div>
                            @endif
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('tempImagen') is-invalid @enderror" 
                                       id="edit_tempImagen" wire:model="tempImagen" accept="image/*">
                                <label class="custom-file-label" for="edit_tempImagen">Cambiar imagen</label>
                            </div>
                            @error('tempImagen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if ($tempImagen)
                                <div class="mt-2">
                                    <img src="{{ $tempImagen->temporaryUrl() }}" class="img-thumbnail" style="max-height: 100px">
                                    <small class="form-text text-muted">Nueva imagen</small>
                                </div>
                            @endif
                        </div>
                        
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="edit_estado" wire:model="estado">
                                <label class="custom-control-label" for="edit_estado">Activo</label>
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeEditModal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para confirmar eliminación -->
    <div class="modal fade" id="deleteModal" tabindex="-1" wire:ignore.self aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmar Eliminación</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeDeleteModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas eliminar este evento? Esta acción no se puede deshacer.</p>
                    <p class="text-danger"><strong>Nota:</strong> No se pueden eliminar eventos con inscripciones activas o proyectos asignados.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeDeleteModal">Cancelar</button>
                    <button type="button" class="btn btn-danger" wire:click="deleteEvento">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script para inicialización de modales -->
    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', function () {
            Livewire.on('evento-guardado', function(message) {
                $('#createModal').modal('hide');
                $('#editModal').modal('hide');
                toastr.success(message);
            });
            
            Livewire.on('evento-eliminado', function(message) {
                $('#deleteModal').modal('hide');
                toastr.success(message);
            });
            
            Livewire.on('evento-error', function(message) {
                $('#deleteModal').modal('hide');
                toastr.error(message);
            });
        });

        // Initialize Bootstrap modals and other JS functionality
        window.addEventListener('showViewModal', event => {
            $('#viewModal').modal('show');
        });
        
        window.addEventListener('showCreateModal', event => {
            $('#createModal').modal('show');
        });
        
        window.addEventListener('showEditModal', event => {
            $('#editModal').modal('show');
        });
        
        window.addEventListener('showDeleteModal', event => {
            $('#deleteModal').modal('show');
        });
    </script>
    @endpush
</div>
