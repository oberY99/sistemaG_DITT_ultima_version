<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-exchange-alt text-primary"></i> Transferencia Tecnológica</h1>
            <p class="text-muted mb-0">Gestión de transferencias tecnológicas</p>
        </div>
        <div class="search-section-solo search-section">
            <div class="search-container">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Buscar por título, tecnología o investigador" wire:model.live="search" />
            </div>
            <a href="{{ route('transferencia.tecnologica.create') }}" class="btn-register" style="display:flex;align-items:center;gap:6px;">
                <i class="bi bi-plus-lg"></i>
                <span>Nueva Transferencia</span>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-diagram-3"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiTotal }}</div>
                    <div class="text-muted small">Total transferencias</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiActivos }}</div>
                    <div class="text-muted small">Activas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fff7ed;color:#f59e0b"><i class="bi bi-slash-circle"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiInactivos }}</div>
                    <div class="text-muted small">Inactivas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-briefcase"></i></div>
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
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select class="form-select" wire:model.live="filtroEstado">
                        <option value="">Todos</option>
                        @foreach($estados as $estado)
                            <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Modalidad</label>
                    <select class="form-select" wire:model.live="filtroModalidad">
                        <option value="">Todas</option>
                        <option>Comercial</option>
                        <option>No Comercial</option>
                        <option>Mixta</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sector</label>
                    <select class="form-select" wire:model.live="filtroSector">
                        <option value="">Todos</option>
                        @foreach($sectores as $sector)
                            <option value="{{ $sector->id }}">{{ $sector->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipo</label>
                    <select class="form-select" wire:model.live="filtroTipo">
                        <option value="">Todos</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Investigador</label>
                    <select class="form-select" wire:model.live="filtroResponsable">
                        <option value="">Todos</option>
                        @foreach($responsables as $r)
                            <option value="{{ $r->id_persona }}">{{ $r->nombres }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="soloActT" wire:model.live="soloActivos">
                        <label class="form-check-label" for="soloActT">Solo activas</label>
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
                        <th>ID</th>
                        <th>Título</th>
                        <th>Proyecto</th>
                        <th>Investigador</th>
                        <th>Tipo</th>
                        <th>Modalidad</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transferencias as $transferencia)
                        <tr wire:key="transferencia-{{ $transferencia->id }}">
                            <td><span class="badge bg-primary">{{ $transferencia->id }}</span></td>
                            <td>{{ Str::limit($transferencia->titulo, 50) }}</td>
                            <td>{{ Str::limit(optional($transferencia->proyecto)->titulo ?? 'Sin proyecto', 30) }}</td>
                            <td>{{ optional($transferencia->investigadorPrincipal)->nombres ?? '-' }}</td>
                            <td>{{ optional($transferencia->tipoTransferencia)->nombre ?? '-' }}</td>
                            <td>
                                @if($transferencia->modalidad)
                                    <span class="badge {{ $transferencia->modalidad == 'Comercial' ? 'bg-success' : 'bg-info' }}">
                                        {{ $transferencia->modalidad }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                @if($transferencia->estado)
                                    @php
                                        $estadoNombre = $transferencia->estado->nombre;
                                        $badgeClass = match($estadoNombre) {
                                            'Aprobada', 'Completado' => 'bg-success',
                                            'Activa', 'En Proceso' => 'bg-primary',
                                            'En Revisión' => 'bg-warning',
                                            'Cancelada' => 'bg-danger',
                                            'Borrador' => 'bg-secondary',
                                            default => 'bg-dark'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $estadoNombre }}</span>
                                @else
                                    <span class="badge bg-secondary">Sin estado</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <x-ui.action-buttons
                                    :editRoute="route('transferencia.tecnologica.edit', $transferencia->id)"
                                    :deleteId="$transferencia->id"
                                    :extraRoute="route('transferencia.tecnologica.show', $transferencia->id)"
                                    extraIcon="fas fa-eye"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No hay transferencias tecnológicas registradas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                @if($transferencias->total() > 0)
                    Mostrando {{ $transferencias->firstItem() }} a {{ $transferencias->lastItem() }} de {{ $transferencias->total() }}
                @else
                    No hay resultados
                @endif
            </div>
            {{ $transferencias->links() }}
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
