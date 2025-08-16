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

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-people"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiTotal }}</div>
                    <div class="text-muted small">Total semilleros</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiActivos }}</div>
                    <div class="text-muted small">Activos</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fff7ed;color:#f59e0b"><i class="bi bi-slash-circle"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiInactivos }}</div>
                    <div class="text-muted small">Inactivos</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-diagram-3"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiConProyecto }}</div>
                    <div class="text-muted small">Con proyecto vinculado</div>
                </div>
            </div>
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
                        <tr wire:key="semillero-{{ $s->id_semillero }}">
                            <td><span class="badge bg-primary">{{ $s->codigo }}</span></td>
                            <td>{{ $s->nombre }}</td>
                            <td>{{ optional($s->coordinador)->nombres ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $s->activo ? 'bg-success' : 'bg-secondary' }}">{{ $s->activo ? 'Activo' : 'Inactivo' }}</span>
                            </td>
                            <td>{{ optional($s->fecha_creacion)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <x-ui.action-buttons
                                    :editRoute="route('proyectos.semilleros.edit', $s->id_semillero)"
                                    :toggleId="$s->id_semillero"
                                    :extraRoute="route('proyectos.semilleros.show', $s->id_semillero)"
                                    extraIcon="bi bi-gear" />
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


