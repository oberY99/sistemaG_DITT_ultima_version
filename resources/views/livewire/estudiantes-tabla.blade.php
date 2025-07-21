<div class="table-responsive">
    <table class="table table-modern">
        <thead>
            <tr>
                <th style="width: 80px;">
                    <i class="fas fa-hashtag me-1"></i>ID
                </th>
                <th>
                    <i class="fas fa-user-graduate me-1"></i>Estudiante
                </th>
                <th>
                    <i class="fas fa-id-card me-1"></i>Documento
                </th>
                <th>
                    <i class="fas fa-at me-1"></i>Contacto
                </th>
                <th>
                    <i class="fas fa-school me-1"></i>Escuela
                </th>
                <th>
                    <i class="fas fa-barcode me-1"></i>Código
                </th>
                <th style="width: 100px;">
                    <i class="fas fa-toggle-on me-1"></i>Estado
                </th>
                <th style="width: 120px;" class="text-center">
                    <i class="fas fa-cogs me-1"></i>Acciones
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse ($estudiantes as $estudiante)
                <tr>
                    <td>
                        <span class="badge-modern bg-primary-light">{{ $estudiante->id_estudiante }}</span>
                    </td>
                    <td>
                        <div>
                            <strong class="text-dark-75">{{ $estudiante->persona->nombres }}</strong>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-venus-mars me-1"></i>{{ $estudiante->persona->genero->descripcion ?? 'N/A' }}
                            </small>
                        </div>
                    </td>
                    <td>
                        <div>
                            <span class="badge-modern bg-secondary-light">{{ $estudiante->persona->tipoDocumento->descripcion ?? 'N/A' }}</span>
                            <br>
                            <strong>{{ $estudiante->persona->nro_doc }}</strong>
                        </div>
                    </td>
                    <td>
                        <div>
                            <small><i class="fas fa-envelope me-1 text-info"></i>{{ $estudiante->persona->correo }}</small>
                            <br>
                            <small><i class="fas fa-phone me-1 text-info"></i>{{ $estudiante->persona->telefono ?? 'N/A' }}</small>
                        </div>
                    </td>
                    <td>
                        <div>
                            <i class="fas fa-school me-1 text-warning"></i>
                            <strong>{{ $estudiante->escuela->nombre ?? 'Sin asignar' }}</strong>
                        </div>
                    </td>
                    <td>
                        <span class="badge-modern bg-info-light">{{ $estudiante->codigo }}</span>
                    </td>
                    <td>
                        <span class="badge-modern {{ $estudiante->persona->activo ? 'badge-activo' : 'badge-inactivo' }}">
                            <i class="fas {{ $estudiante->persona->activo ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                            {{ $estudiante->persona->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            <button class="btn-action btn-edit" wire:click="solicitarEdicion({{ $estudiante->id_estudiante }})" title="Editar Estudiante">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action {{ $estudiante->persona->activo ? 'btn-delete' : 'btn-success-light' }}" 
                                    wire:click="confirmarCambiarEstado({{ $estudiante->id_estudiante }})" 
                                    title="{{ $estudiante->persona->activo ? 'Desactivar' : 'Activar' }}">
                                <i class="fas {{ $estudiante->persona->activo ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-user-graduate" style="font-size: 3rem; color: var(--border-color); margin-bottom: 1rem;"></i>
                            <h5 style="color: var(--secondary-color);">No se encontraron estudiantes</h5>
                            <p class="text-muted">No hay estudiantes registrados que coincidan con los criterios de búsqueda.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
