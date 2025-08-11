<div>
    <div class="controls-section">
        <div class="controls-row">
            <div class="search-section-solo search-section">
                <div class="search-container">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Buscar semilleros por nombre o código" wire:model.live="search" />
                </div>
                <button class="btn btn-new-project" type="button" wire:click="openCreate" style="display:flex;align-items:center;gap:6px;">
                    <i class="bi bi-plus-lg"></i>
                    <span>Nuevo Semillero</span>
                </button>
            </div>
        </div>
    </div>

    <div class="kpi-grid" x-data>
        <div class="kpi-card">
            <div class="kpi-icon success"><i class="bi bi-people"></i></div>
            <div class="kpi-meta">
                <div class="kpi-value">{{ $kpiActivos }}</div>
                <div class="kpi-label">Semilleros activos</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon info"><i class="bi bi-graph-up"></i></div>
            <div class="kpi-meta">
                <div class="kpi-value">{{ $kpiEnFormacion }}</div>
                <div class="kpi-label">En formación</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon warn"><i class="bi bi-person-video3"></i></div>
            <div class="kpi-meta">
                <div class="kpi-value">{{ $kpiConIntegrantes }}</div>
                <div class="kpi-label">Con integrantes</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon gray"><i class="bi bi-collection"></i></div>
            <div class="kpi-meta">
                <div class="kpi-value">{{ $kpiTotal }}</div>
                <div class="kpi-label">Total</div>
            </div>
        </div>
    </div>

    <div class="table-section">
        <div class="table-responsive">
            <table class="table table-hover align-middle" x-data>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Líder</th>
                        <th>Estado</th>
                        <th>Creación</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semilleros as $s)
                        <tr>
                            <td>{{ $s->codigo }}</td>
                            <td>{{ $s->nombre }}</td>
                            <td>{{ optional($s->coordinador)->nombres ?? optional($s->lider)->nombres ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $s->activo ? 'bg-success' : 'bg-warning' }}">{{ $s->activo ? 'Activo' : 'Inactivo' }}</span>
                            </td>
                            <td>{{ optional($s->fecha_creacion)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-warning" wire:click="openEdit({{ $s->id_semillero }})" title="Editar"><i class="fas fa-edit"></i></button>
                                    <button type="button" class="btn btn-outline-primary" wire:click="iniciarDoi({{ $s->id_semillero }})" title="Iniciar DOI"><i class="fas fa-book"></i></button>
                                    <button type="button" class="btn btn-danger" wire:click="toggleEstado({{ $s->id_semillero }})" title="Activar/Desactivar"><i class="fas fa-power-off"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-folder2-open"></i>
                                    <h6>Sin semilleros registrados</h6>
                                    <p>Empieza creando tu primer semillero de investigación.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-section">
            <div class="pagination-info">Mostrando {{ $semilleros->firstItem() }} - {{ $semilleros->lastItem() }} de {{ $semilleros->total() }}</div>
            {{ $semilleros->links() }}
        </div>
    </div>

    @if($showModal)
        <div class="livewire-modal-overlay" wire:key="modal" x-data x-transition.opacity
             style="position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:1055;
                    display:flex; align-items:flex-start; justify-content:center; overflow-y:auto; padding:24px;">
            <div class="modal-dialog" style="width:100%; max-width:900px; max-height:90vh; overflow-y:auto; margin:0;">
                <div class="modal-content" style="border-radius:14px; overflow:hidden;">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-people"></i>
                            {{ $editingId ? 'Editar Semillero' : 'Nuevo Semillero' }}
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="$set('showModal', false)">✕</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-form">
                            <div class="form-group">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-input" wire:model.defer="form.nombre">
                                @error('form.nombre')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Descripción</label>
                                <textarea class="form-input" rows="3" wire:model.defer="form.descripcion"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fecha de creación</label>
                                <input type="date" class="form-input" wire:model.defer="form.fecha_creacion">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Misión</label>
                                <textarea class="form-input" rows="2" wire:model.defer="form.mision" placeholder="Misión del semillero"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Visión</label>
                                <textarea class="form-input" rows="2" wire:model.defer="form.vision" placeholder="Visión del semillero"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email de contacto</label>
                                <input type="email" class="form-input" wire:model.defer="form.email_contacto" placeholder="email@example.com">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Líder</label>
                                <input type="text" class="form-input" placeholder="Buscar por nombre o DNI" wire:model.live="leaderSearch">
                                @if(!empty($leaderOptions))
                                    <div class="list-group" style="max-height: 180px; overflow:auto; border:1px solid #e5e7eb; border-radius:6px; margin-top:6px;">
                                        @foreach($leaderOptions as $opt)
                                            <button type="button" class="list-group-item list-group-item-action" wire:click="selectLeader({{ $opt['id'] }})">{{ $opt['label'] }}</button>
                                        @endforeach
                                    </div>
                                @endif
                                @if($form['id_coordinador'])
                                    <small class="text-muted">Coordinador seleccionado: {{ $leaderSearch }}</small>
                                @endif
                            </div>

                            @if($editingId)
                            <div class="form-group">
                                <label class="form-label">Agregar integrante</label>
                                <div class="search-input-group">
                                    <input type="text" class="form-input" placeholder="Buscar persona (nombre o DNI)" wire:model="personaSearch" wire:keydown.debounce.300ms="searchPersona">
                                </div>
                                @if(!empty($personaOptions))
                                    <div class="list-group" style="max-height: 180px; overflow:auto; border:1px solid #e5e7eb; border-radius:6px; margin-top:6px;">
                                        @foreach($personaOptions as $po)
                                            <button type="button" class="list-group-item list-group-item-action" wire:click="addIntegrante({{ $po['id'] }})">{{ $po['label'] }}</button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="form-group">
                                <label class="form-label">Integrantes</label>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr><th>Nombre</th><th>DNI</th><th>Correo</th><th>Rol</th><th></th></tr>
                                        </thead>
                                        <tbody>
                                            @forelse($integrantes as $i)
                                                <tr>
                                                    <td>{{ $i['nombre'] }}</td>
                                                    <td>{{ $i['dni'] }}</td>
                                                    <td>{{ $i['correo'] }}</td>
                                                    <td>{{ $i['rol'] }}</td>
                                                    <td class="text-end">
                                                        <button class="btn btn-outline-danger btn-sm" wire:click="removeIntegrante({{ $i['id'] }})"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5"><em>Sin integrantes aún</em></td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif

                            <div class="form-group">
                                <label class="form-label">Cursos recomendados</label>
                                <div class="d-flex" style="gap:10px; flex-wrap: wrap;">
                                    @forelse(($recomendados ?? []) as $c)
                                        @php
                                            // $c puede venir como array (toArray) desde cursos/actividades
                                            $nombre = is_array($c) ? ($c['nombre'] ?? '-') : ($c->nombre ?? '-');
                                            $modalidad = is_array($c)
                                                ? ($c['modalidad'] ?? ($c['tipo'] ?? ''))
                                                : ($c->modalidad ?? ($c->tipo ?? ''));
                                        @endphp
                                        <span class="badge bg-info" title="{{ $modalidad }}">{{ $nombre }}</span>
                                    @empty
                                        <small class="text-muted">No hay recomendaciones disponibles.</small>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-cancel" wire:click="$set('showModal', false)">Cancelar</button>
                        <button class="btn btn-save" wire:click="save">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
