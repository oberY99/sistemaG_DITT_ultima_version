<div>
    {{-- Topbar: buscador + CTA (igual que Cursos/Actividades) --}}
    <div class="search-section-solo search-section mb-3">
        <div class="search-container">
            <i class="bi bi-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Buscar por tarea, área, responsable..." wire:model.live.debounce.300ms="search" />
        </div>
        <a href="{{ route('poi.create') }}" class="btn-register" style="display:flex;align-items:center;gap:6px; text-decoration:none;">
            <i class="bi bi-plus-lg"></i>
            <span>Nueva Tarea</span>
        </a>
    </div>

    {{-- KPIs al estilo Cursos/Actividades --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-list-check"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiTotal }}</div>
                    <div class="text-muted small">Total tareas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7"><i class="bi bi-clock"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiPendientes }}</div>
                    <div class="text-muted small">Pendientes</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fff7ed;color:#f59e0b"><i class="bi bi-arrow-repeat"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiEnProgreso }}</div>
                    <div class="text-muted small">En progreso</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#ecfdf5;color:#10b981"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiCompletadas }}</div>
                    <div class="text-muted small">Completadas</div>
                </div>
            </div>
        </div>
    </div>
    {{-- Filtros y búsqueda --}}
    <div class="row g-3 align-items-center mb-3">
        <div class="col-md-6 col-lg-3">
            <select wire:model.live="area_id" class="form-select">
                <option value="">Todas las Áreas</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 col-lg-3">
            <select wire:model.live="estado" class="form-select">
                <option value="">Todos los Estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="en_progreso">En Progreso</option>
                <option value="completado">Completado</option>
                <option value="retrasado">Retrasado</option>
            </select>
        </div>
        <div class="col-md-6 col-lg-2">
            <input type="date" class="form-control" wire:model.live="desde" />
        </div>
        <div class="col-md-6 col-lg-2">
            <input type="date" class="form-control" wire:model.live="hasta" />
        </div>
        <div class="col-md-12 col-lg-2 d-flex align-items-center justify-content-end gap-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="soloAct" wire:model.live="soloActivos">
                <label class="form-check-label" for="soloAct">Solo activos</label>
            </div>
            <button class="btn btn-outline-secondary" wire:click="$set('search', '') & $set('area_id', '') & $set('estado', '') & $set('desde', '') & $set('hasta', '') & $set('soloActivos', false)">Limpiar filtros</button>
        </div>
    </div>


    {{-- Tabla de Tareas --}}
    <div class="table-section">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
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
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tareas as $tarea)
                    <tr>
                        <td>{{ Str::limit($tarea->tarea_operativa_poi_2025, 40) }}</td>
                        <td>{{ $tarea->area->nombre ?? '-' }}</td>
                        <td>{{ $tarea->areaTematica->nombre ?? '-' }}</td>
                        <td>{{ $tarea->usuario?->persona?->nombres ?? $tarea->usuario?->username ?? '—' }}</td>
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
    </div>

    {{-- Paginación --}}
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">Mostrando {{ $tareas->firstItem() }} - {{ $tareas->lastItem() }} de {{ $tareas->total() }}</div>
        <x-ui.pagination-modern :paginator="$tareas" :livewire="true" />
    </div>
</div>
