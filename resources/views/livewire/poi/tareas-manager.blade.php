<div>
    {{-- Filtros y búsqueda --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="Buscar por tarea, área, responsable...">
        </div>
        <div class="col-md-3">
            <select wire:model="area_id" class="form-control">
                <option value="">Todas las Áreas</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select wire:model="estado" class="form-control">
                <option value="">Todos los Estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="en_progreso">En Progreso</option>
                <option value="completado">Completado</option>
                <option value="retrasado">Retrasado</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary" wire:click="$set('search', '') & $set('area_id', '') & $set('estado', '')">
                <i class="fas fa-times"></i> Limpiar
            </button>
        </div>
    </div>
    

    {{-- Tabla de Tareas --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="thead-dark">
                <tr>
                    <th wire:click="sortBy('tarea_operativa_poi_2025')" style="cursor: pointer;">
                        Tarea POI
                        @if($sort_by == 'tarea_operativa_poi_2025')
                            <i class="fas fa-sort-{{ $sort_direction == 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('area_id')" style="cursor: pointer;">
                        Área Interna
                        @if($sort_by == 'area_id')
                            <i class="fas fa-sort-{{ $sort_direction == 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('area_tematica_id')" style="cursor: pointer;">
                        Área Temática
                        @if($sort_by == 'area_tematica_id')
                            <i class="fas fa-sort-{{ $sort_direction == 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('usuario_id')" style="cursor: pointer;">
                        Responsable
                        @if($sort_by == 'usuario_id')
                            <i class="fas fa-sort-{{ $sort_direction == 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('porcentaje_cumplimiento')" style="cursor: pointer;">
                        Avance
                        @if($sort_by == 'porcentaje_cumplimiento')
                            <i class="fas fa-sort-{{ $sort_direction == 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('estado')" style="cursor: pointer;">
                        Estado
                        @if($sort_by == 'estado')
                            <i class="fas fa-sort-{{ $sort_direction == 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('fecha_limite')" style="cursor: pointer;">
                        Fecha Límite
                        @if($sort_by == 'fecha_limite')
                            <i class="fas fa-sort-{{ $sort_direction == 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tareas as $tarea)
                <tr>
                    <td>{{ Str::limit($tarea->tarea_operativa_poi_2025, 40) }}</td>
                    <td>{{ $tarea->area->nombre }}</td>
                    <td>{{ $tarea->areaTematica->nombre ?? '-' }}</td>
                    <td>{{ $tarea->usuario->persona->nombres ?? $tarea->usuario->username }}</td>
                    <td>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar"
                                 style="width: {{ $tarea->porcentaje_cumplimiento }}%; background-color: {{ $tarea->getEstadoColorAttribute() }};"
                                 aria-valuenow="{{ $tarea->porcentaje_cumplimiento }}"
                                 aria-valuemin="0" aria-valuemax="100">
                                 {{ number_format($tarea->porcentaje_cumplimiento, 1) }}%
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge" style="background-color: {{ $tarea->getEstadoColorAttribute() }}; color: white;">
                            {{ ucfirst(str_replace('_', ' ', $tarea->estado)) }}
                        </span>
                    </td>
                    <td>{{ optional($tarea->fecha_limite)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('poi.edit', $tarea) }}" class="btn btn-outline-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('poi.destroy', $tarea) }}" method="POST" class="d-inline" data-confirm="¿Está seguro de eliminar esta tarea?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No se encontraron tareas con los filtros aplicados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación --}}
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">Mostrando {{ $tareas->firstItem() }} - {{ $tareas->lastItem() }} de {{ $tareas->total() }}</div>
        <x-ui.pagination-modern :paginator="$tareas" :livewire="true" />
    </div>
</div>
