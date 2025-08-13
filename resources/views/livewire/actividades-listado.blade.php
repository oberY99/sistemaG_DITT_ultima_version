<div>
    @if(!$onlyForm)
    <div class="controls-section">
        <div class="controls-row">
            <div class="search-section-solo search-section">
                <div class="search-container">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Buscar actividades por nombre o código" wire:model.live="search" />
                </div>
                <a href="{{ route('proyectos.actividades.create') }}" class="btn-register" style="display:flex;align-items:center;gap:6px; text-decoration:none;">
                    <i class="bi bi-plus-lg"></i>
                    <span>Nueva Actividad</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-list-check"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiTotal }}</div>
                    <div class="text-muted small">Total actividades</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7"><i class="bi bi-clock"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiProgramadas }}</div>
                    <div class="text-muted small">Programadas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fff7ed;color:#f59e0b"><i class="bi bi-arrow-repeat"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiEnCurso }}</div>
                    <div class="text-muted small">En curso</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiFinalizadas }}</div>
                    <div class="text-muted small">Finalizadas</div>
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
                        <option>Programado</option>
                        <option>En curso</option>
                        <option>Finalizado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Modalidad</label>
                    <select class="form-select" wire:model.live="filtroModalidad">
                        <option value="">Todas</option>
                        <option>Presencial</option>
                        <option>Virtual</option>
                        <option>Mixta</option>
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
                        <input class="form-check-input" type="checkbox" id="soloActA" wire:model.live="soloActivos">
                        <label class="form-check-label" for="soloActA">Solo activos</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-section">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Fecha</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actividades as $a)
                        <tr>
                            <td>{{ $a->codigo }}</td>
                            <td>{{ $a->nombre }}</td>
                            <td><span class="badge bg-info">{{ $a->tipo }}</span></td>
                            <td>{{ optional($a->fecha)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <x-ui.action-buttons
                                    :editRoute="route('proyectos.actividades.edit', $a->id_actividad_formativa)"
                                    :toggleId="$a->id_actividad_formativa"
                                    :extraRoute="route('proyectos.actividades.show', $a->id_actividad_formativa)"
                                    extraIcon="bi bi-gear" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-folder2-open"></i>
                                    <h6>Sin actividades registradas</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-section">
            <div class="pagination-info">Mostrando {{ $actividades->firstItem() }} - {{ $actividades->lastItem() }} de {{ $actividades->total() }}</div>
            <x-ui.pagination-modern :paginator="$actividades" :livewire="true" />
        </div>
    </div>
    @endif

    @if($showForm)
        <div class="card mt-3 {{ $onlyForm ? '' : 'position-fixed bottom-0 start-50 translate-middle-x w-75 shadow-lg' }}" style="z-index:1050; max-height:85vh; overflow:auto;" wire:key="form-actividad">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">

                    @if($onlyForm)

                    @else
                        <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="$set('showForm', false)">Cerrar</button>
                    @endif
                </div>
                <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" wire:model.defer="form.nombre">
                                @error('form.nombre')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Descripción</label>
                                <textarea class="form-control" rows="3" wire:model.defer="form.descripcion"></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tipo</label>
                                <select class="form-select" wire:model.defer="form.tipo">
                                    <option>Taller</option>
                                    <option>Charla</option>
                                    <option>Seminario</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Modalidad</label>
                                <select class="form-select" wire:model.defer="form.modalidad">
                                    <option>Presencial</option>
                                    <option>Virtual</option>
                                    <option>Mixta</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Fecha</label>
                                <input type="date" class="form-control" wire:model.defer="form.fecha">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Duración (horas)</label>
                                <input type="number" class="form-control" wire:model.defer="form.duracion_horas">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Cupos</label>
                                <input type="number" class="form-control" wire:model.defer="form.cupos">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Estado</label>
                                <select class="form-select" wire:model.defer="form.estado">
                                    <option>Programado</option>
                                    <option>En curso</option>
                                    <option>Finalizado</option>
                                </select>
                            </div>
                </div>
                <div class="mt-3 d-flex justify-content-end gap-2">
                    @if($onlyForm)
                        <a href="{{ route('proyectos.actividades') }}" class="btn btn-outline-secondary">Cancelar</a>
                    @else
                        <button class="btn btn-outline-secondary" wire:click="$set('showForm', false)">Cancelar</button>
                    @endif
                    <button class="btn btn-primary" wire:click="save">Guardar</button>
                </div>
            </div>
        </div>
    @endif
</div>
