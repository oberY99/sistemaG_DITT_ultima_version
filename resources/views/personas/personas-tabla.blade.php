<div class="table-responsive">
    <table class="table table-hover table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th scope="col">#</th>
                <th scope="col" wire:click="sortBy('nombres')" style="cursor: pointer;">
                    Nombres
                    @if($sortField == 'nombres')
                        @if($sortDirection == 'asc')
                            <i class="fas fa-sort-up"></i>
                        @else
                            <i class="fas fa-sort-down"></i>
                        @endif
                    @else
                        <i class="fas fa-sort"></i>
                    @endif
                </th>
                <th scope="col">Documento</th>
                <th scope="col">Tipo</th>
                <th scope="col">Correo</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($personas as $persona)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $persona->nombres }}</td>
                    <td>{{ $persona->tipoDocumento->tipo_documento }}: {{ $persona->nro_doc }}</td>
                    <td>
                        <span class="badge bg-primary">{{ $persona->tipoPersona->nombre }}</span>
                    </td>
                    <td>{{ $persona->correo }}</td>
                    <td>
                        @if ($persona->activo)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button wire:click="verPersona({{ $persona->id_persona }})" class="btn btn-outline-primary" title="Ver">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button wire:click="solicitarEdicion({{ $persona->id_persona }})" class="btn btn-outline-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button wire:click="confirmarEliminar({{ $persona->id_persona }})" class="btn btn-danger" title="Eliminar">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay personas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

