@extends('layouts.app')

@section('title', 'Transferencia Tecnológica')

@section('content')
<div>
    <!-- Header con título y botón de crear -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"> <i></i>
                <i class="fas fa-share-alt text-primary"></i>
                Transferencia Tecnológica
            </h1>
            <p class="text-muted mb-0">Gestión de transferencias de tecnología y conocimiento</p>
        </div>
        <div class="search-section-solo search-section">
            <div class="search-container">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Buscar transferencias por título o investigador" wire:model.live="buscar" />
            </div>
        <a href="{{ route('transferencia.tecnologica.create') }}" class="btn-register" style="display:flex;align-items:center;gap:6px;">
            <i class="bi bi-plus-lg"></i>
                <span>Nueva Transferencia</span>
            </a>
        </div>
    </div>

    <!-- KPIs -->
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="bi bi-share"></i></div>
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

    <!-- filtros -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" wire:model.live="filtroEstado">
                        <option value="">Todos</option>
                        <option>Borrador</option>
                        <option>En Evaluación</option>
                        <option>Aprobado</option>
                        <option>En Proceso</option>
                        <option>Completado</option>
                        <option>Cancelado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipo de Transferencia</label>
                    <select class="form-select" wire:model.live="filtroTipoTransferencia">
                        <option value="">Todos</option>
                        <option>Comercial</option>
                        <option>No Comercial</option>
                        <option>Mixta</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sector Aplicacion</label>
                    <select class="form-select" wire:model.live="filtroSectorAplicacion">
                        <option value="">Todos</option>
                        @foreach($sectores as $s)
                            <option value="{{ $s->id }}">{{ $s->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nivel TRl</label>
                    <select class="form-select" wire:model.live="filtroNivelTrl">
                        <option value="">Todos</option>
                        @foreach($nivelesTrl as $n)
                            <option value="{{ $n->id }}">{{ $n->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de transferencias -->
    <div class="table-section">
        <div class="table-responsive">
            @if($transferencias->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Tipo</th>
                                <th>Proyecto</th>
                                <th>Investigador Principal</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transferencias as $transferencia)
                            <tr>
                                <td>{{ $transferencia->id }}</td>
                                <td>
                                    <a href="{{ route('transferencia.tecnologica.show', $transferencia->id) }}" class="text-decoration-none fw-bold">
                                        {{ Str::limit($transferencia->titulo, 60) }}
                                    </a>
                                </td>
                                <td>{{ $transferencia->tipoTransferencia->nombre ?? 'N/A' }}</td>
                                <td>{{ Str::limit($transferencia->proyecto->titulo ?? 'N/A', 40) }}</td>
                                <td>{{ $transferencia->investigadorPrincipal->nombre_completo ?? 'N/A' }}</td>
                                <td class="text-center">
                                    @php
                                        $estadoNombre = $transferencia->estado->nombre ?? 'N/A';
                                        $buttonClass = match($estadoNombre) {
                                            'Aprobada' => 'btn btn-success btn-sm rounded-pill text-white',
                                            'Activa' => 'btn btn-primary btn-sm rounded-pill text-white',
                                            'En Revisión' => 'btn btn-warning btn-sm rounded-pill text-dark',
                                            'Finalizada' => 'btn btn-secondary btn-sm rounded-pill text-white',
                                            'Cancelada' => 'btn btn-danger btn-sm rounded-pill text-white',
                                            'Borrador' => 'btn btn-light btn-sm rounded-pill text-dark',
                                            default => 'btn btn-dark btn-sm rounded-pill text-white'
                                        };
                                    @endphp
                                    <span class="badge {{ str_replace('btn ', '', $buttonClass) }} px-2 py-1" style="font-size: 11px;">{{ strtoupper($estadoNombre) }}</span>
                                </td>
                                <td class="text-center">
                                <x-ui.action-buttons
                                    :editRoute="route('transferencia.tecnologica.edit', $transferencia->id)"
                                    :toggleId="$transferencia->id"
                                    :extraRoute="route('transferencia.tecnologica.show', $transferencia->id)"
                                    extraIcon="fas fa-eye"
                                />
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $transferencias->firstItem() }} a {{ $transferencias->lastItem() }} de {{ $transferencias->total() }} resultados
                    </div>
                    <x-ui.pagination-modern :paginator="$transferencias" />
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-share-alt fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">No hay transferencias registradas</h5>
                    <p class="text-gray-500">Comience creando su primera transferencia tecnológica.</p>
                    <a href="{{ route('transferencia.tecnologica.create') }}" class="btn btn-success rounded-pill px-4">
                        <i class="fas fa-plus me-2"></i> NUEVA TRANSFERENCIA
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
