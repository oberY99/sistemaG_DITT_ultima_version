<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-building text-primary"></i> Spin-Offs & Startups</h1>
            <p class="text-muted mb-0">Gestión de empresas de base tecnológica</p>
        </div>
        <div class="search-section-solo search-section">
            <div class="search-container">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Buscar por nombre, RUC o líder" wire:model.live="search" />
            </div>
            <a href="{{ route('transferencia.tecnologica.spin_offs.create') }}" class="btn-register" style="display:flex;align-items:center;gap:6px;">
                <i class="bi bi-plus-lg"></i>
                <span>Nueva Empresa</span>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-building"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiTotal }}</div>
                    <div class="text-muted small">Total registradas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiConstituidas }}</div>
                    <div class="text-muted small">Constituidas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fff7ed;color:#f59e0b"><i class="bi bi-gear"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiOperativas }}</div>
                    <div class="text-muted small">En operación</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-people"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiEmpleos }}</div>
                    <div class="text-muted small">Empleos generados</div>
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
                        @foreach($estados as $estado)
                            <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipo</label>
                    <select class="form-select" wire:model.live="filtroTipo">
                        <option value="">Todos</option>
                        <option value="Spin-Off">Spin-Off</option>
                        <option value="Startup">Startup</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Líder</label>
                    <select class="form-select" wire:model.live="filtroLider">
                        <option value="">Todos</option>
                        @foreach($lideres as $lider)
                            <option value="{{ $lider->id_persona }}">{{ $lider->nombres }}</option>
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
            </div>
        </div>
    </div>

    <div class="table-section">
        <div class="table-responsive">
            <table class="table table-hover" width="100%">
                <thead class="table-light">
                    <tr>
                        <th>Empresa</th>
                        <th>Tipo</th>
                        <th>Transferencia Origen</th>
                        <th>Líder</th>
                        <th class="text-center">Estado</th>
                        <th>Fecha Creación</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($spinOffs as $spinOff)
                        <tr wire:key="spinoff-{{ $spinOff->id }}">
                            <td>
                                <strong>{{ $spinOff->nombre_empresa }}</strong>
                                @if($spinOff->ruc)
                                    <br><small class="text-muted">RUC: {{ $spinOff->ruc }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $spinOff->tipo == 'Spin-Off' ? 'bg-primary' : 'bg-info' }}">
                                    {{ $spinOff->tipo }}
                                </span>
                            </td>
                            <td>
                                @if($spinOff->transferencia)
                                    <a href="{{ route('transferencia.tecnologica.show', $spinOff->transferencia->id) }}" 
                                       class="text-decoration-none" 
                                       title="{{ $spinOff->transferencia->titulo }}">
                                        {{ Str::limit($spinOff->transferencia->titulo, 30) }}
                                    </a>
                                @else
                                    <span class="text-muted">No vinculada</span>
                                @endif
                            </td>
                            <td>{{ optional($spinOff->liderEmprendedor)->nombres ?? '-' }}</td>
                            <td class="text-center">
                                @if($spinOff->estado)
                                    @php
                                        $estadoNombre = $spinOff->estado->nombre;
                                        $badgeClass = match($estadoNombre) {
                                            'Idea' => 'bg-secondary',
                                            'Prototipo' => 'bg-warning',
                                            'Validación' => 'bg-info',
                                            'Constitución' => 'bg-primary',
                                            'Operación' => 'bg-success',
                                            'Escalamiento' => 'bg-purple',
                                            'Consolidado' => 'bg-dark',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $estadoNombre }}</span>
                                @else
                                    <span class="badge bg-secondary">Sin estado</span>
                                @endif
                            </td>
                            <td>{{ optional($spinOff->fecha_creacion)->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-center">
                                <x-ui.action-buttons
                                    :editRoute="route('transferencia.tecnologica.spin_offs.edit', $spinOff->id)"
                                    :deleteId="$spinOff->id"
                                    :extraRoute="route('transferencia.tecnologica.spin_offs.show', $spinOff->id)"
                                    extraIcon="fas fa-eye"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No hay Spin-Offs/Startups registradas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                @if($spinOffs->total() > 0)
                    Mostrando {{ $spinOffs->firstItem() }} a {{ $spinOffs->lastItem() }} de {{ $spinOffs->total() }}
                @else
                    No hay resultados
                @endif
            </div>
            {{ $spinOffs->links() }}
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:init', function() {
            Livewire.on('confirm-delete', (data) => {
                Swal.fire({
                    title: data[0].title,
                    text: data[0].text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.delete(data[0].id);
                    }
                });
            });

            Livewire.on('toast', (data) => {
                const type = data[0].type;
                const message = data[0].message;
                
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type,
                    title: message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            });
        });
    </script>
    @endpush
</div>
