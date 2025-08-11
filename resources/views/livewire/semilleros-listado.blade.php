<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-people-group text-primary"></i> Semilleros</h1>
            <p class="text-muted mb-0">Gestión de semilleros de investigación</p>
        </div>
        <div class="search-section-solo search-section">
            <div class="search-container">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Buscar semilleros por nombre o código" wire:model.live="search" />
            </div>
            <a href="{{ route('proyectos.semilleros.create') }}" class="btn-register" style="display:flex;align-items:center;gap:6px;">
                <i class="bi bi-plus-lg"></i>
                <span>Nuevo Semillero</span>
            </a>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-icon info"><i class="bi bi-people"></i></div>
            <div class="kpi-meta"><div class="kpi-value">{{ $kpiTotal }}</div><div class="kpi-label">Total semilleros</div></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon success"><i class="bi bi-check2-circle"></i></div>
            <div class="kpi-meta"><div class="kpi-value">{{ $kpiActivos }}</div><div class="kpi-label">Activos</div></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon gray"><i class="bi bi-slash-circle"></i></div>
            <div class="kpi-meta"><div class="kpi-value">{{ $kpiInactivos }}</div><div class="kpi-label">Inactivos</div></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon warn"><i class="bi bi-diagram-3"></i></div>
            <div class="kpi-meta"><div class="kpi-value">{{ $kpiConProyecto }}</div><div class="kpi-label">Con proyecto vinculado</div></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" wire:model.live="filtroEstado">
                        <option value="">Todos</option>
                        <option>Activo</option>
                        <option>Inactivo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Líder/Coordinador</label>
                    <select class="form-select" wire:model.live="filtroLider">
                        <option value="">Todos</option>
                        @foreach($coordinadores as $c)
                            <option value="{{ $c->id_persona }}">{{ $c->nombres }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Desde</label>
                    <input type="date" class="form-control" wire:model.live="filtroDesde">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Hasta</label>
                    <input type="date" class="form-control" wire:model.live="filtroHasta">
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="soloActS" wire:model.live="soloActivos">
                        <label class="form-check-label" for="soloActS">Solo activos</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-section">
        <div class="table-responsive">
            <table class="table table-hover" width="100%">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Líder</th>
                        <th class="text-center">Estado</th>
                        <th>Creación</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semilleros as $s)
                        <tr>
                            <td><span class="badge bg-primary">{{ $s->codigo }}</span></td>
                            <td>{{ $s->nombre }}</td>
                            <td>{{ optional($s->coordinador)->nombres ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $s->activo ? 'bg-success' : 'bg-secondary' }}">{{ $s->activo ? 'Activo' : 'Inactivo' }}</span>
                            </td>
                            <td>{{ optional($s->fecha_creacion)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('proyectos.semilleros.edit', $s->id_semillero) }}" class="btn btn-outline-primary" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('proyectos.semilleros.edit', $s->id_semillero) }}" class="btn btn-outline-warning" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('proyectos.semilleros.toggle', $s->id_semillero) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger" title="Activar/Desactivar">
                                            <i class="bi bi-power"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No hay semilleros registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">Mostrando {{ $semilleros->firstItem() }} a {{ $semilleros->lastItem() }} de {{ $semilleros->total() }}</div>
            {{ $semilleros->links() }}
        </div>
    </div>
</div>


