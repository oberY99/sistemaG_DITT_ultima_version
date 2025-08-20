@php
use Carbon\Carbon;
@endphp

<div>
    <!-- Mensajes Flash -->
    <div id="flash-messages" class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

<!-- Controles superiores con estadísticas al mismo nivel -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-file-alt text-primary"></i> Informes</h1>
            <p class="text-muted mb-0">Gestión de informes de proyectos</p>
        </div>
        <div class="search-section-solo search-section">
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" 
                    class="search-input" 
                    placeholder="Buscar por proyecto, mes, estado, responsable..."
                    wire:model.live.debounce.300ms="search"
                    autocomplete="off">
                @if($search)
                    <button class="search-clear-btn" 
                            type="button" 
                            wire:click="limpiarBusqueda"
                            title="Limpiar búsqueda">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
            <div class="button-group">
                <button type="button" class="btn btn-success btn-md shadow-sm" wire:click="abrirModalCrear">
                    <i class="fas fa-plus me-2"></i> Informe
                </button>
                <a href="{{ route('proyectos.cumplimiento') }}" class="btn btn-register-secondary btn-md shadow-sm">
                    <i class="fas fa-hand-holding-usd me-2"></i> Cumplimiento
                </a>
            </div>
        </div>
    </div>

    <!-- KPIs -->
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div>
                    <div class="fw-bold">{{ $informes->total() }}</div>
                    <div class="text-muted small">Total Informes</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Cumplimiento</label>
                    <select class="form-select" 
                            wire:model.live="filtroCumplimiento"
                            title="Filtrar por cumplimiento">
                        <option value="">Todos los cumplimientos</option>
                        @foreach($cumplimientosDisponibles as $cumplimiento)
                            <option value="{{ $cumplimiento->id }}">
                                {{ Str::limit($cumplimiento->nombre_completo, 35) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" 
                            wire:model.live="filtroEstado"
                            title="Filtrar por estado">
                        <option value="">Todos los estados</option>
                        <option value="Borrador">Borrador</option>
                        <option value="En Progreso">En Progreso</option>
                        <option value="Listo">Listo</option>
                        <option value="Enviado">Enviado</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary btn-sm w-100" 
                            wire:click="limpiarFiltros"
                            title="Limpiar todos los filtros">
                        <i class="fas fa-undo me-1"></i> Limpiar Filtros
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de informes -->
    <div class="table-section">
        <div class="table-responsive">
            <table class="table table-hover" width="100%">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">
                            <a href="#" wire:click.prevent="sortBy('id')">
                                <span>ID</span>
                                @if($sortField === 'id')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th style="width: 120px;">
                            <a href="#" wire:click.prevent="sortBy('mes')">
                                <span>Mes</span>
                                @if($sortField === 'mes')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>Proyecto</th>
                        <th>Cumplimiento</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        <th>Gasto</th>
                        <th>Fecha</th>
                        <th>Documentos</th>
                        <th style="width: 150px;" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($informes as $informe)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $informe->id }}</span>
                            </td>
                            <td>
                                <strong class="text-primary">{{ $informe->mes }}</strong>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ Str::limit($informe->proyecto->titulo ?? 'Sin proyecto', 40) }}
                                </div>
                            </td>
                            <td>
                                <div class="text-dark">
                                    {{ Str::limit($informe->cumplimiento->titulo ?? 'Sin cumplimiento', 40) }}
                                </div>
                            </td>
                            <td>{{ $informe->responsable ?? '-' }}</td>
                            <td>
                                <span class="badge {{ 
                                    $informe->estado === 'Listo' ? 'bg-success' : 
                                    ($informe->estado === 'En Progreso' ? 'bg-primary' : 
                                    ($informe->estado === 'Enviado' ? 'bg-info' : 'bg-warning')) 
                                }}">
                                    {{ $informe->estado }}
                                </span>
                            </td>
                            <td>
                                {{ $informe->gasto ? 'S/. ' . number_format($informe->gasto, 2) : '-' }}
                            </td>
                            <td>
                                {{ $informe->fecha_informe ? Carbon::parse($informe->fecha_informe)->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    @if($informe->informes_tecnicos)
                                        <button type="button" class="btn btn-outline-info btn-sm" 
                                                wire:click="verDocumentoPDF({{ $informe->id }})" 
                                                title="Ver Documento Técnico">
                                            <i class="fas fa-file-pdf"></i>
                                        </button>
                                    @endif
                                    @if($informe->informes_financieros)
                                        <button type="button" class="btn btn-outline-success btn-sm" 
                                                wire:click="verAnexoPDF({{ $informe->id }})" 
                                                title="Ver Anexo Financiero">
                                            <i class="fas fa-file-invoice-dollar"></i>
                                        </button>
                                    @endif
                                    @if(!$informe->informes_tecnicos && !$informe->informes_financieros)
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary" 
                                            wire:click="verInforme({{ $informe->id }})" 
                                            title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" 
                                            wire:click="editarInforme({{ $informe->id }})" 
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" 
                                            wire:click="confirmarEliminar({{ $informe->id }})" 
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="empty-state">
                                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                    <h5>No hay informes registrados</h5>
                                    <p class="text-muted">
                                        @if($search || $filtroEstado || $filtroCumplimiento)
                                            No se encontraron resultados para los filtros aplicados
                                        @else
                                            Comienza agregando tu primer informe
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Paginación Manual Corregida -->
    @if($informes->hasPages())
        <div class="pagination-section">
            <div class="pagination-info">
                <i class="fas fa-info-circle me-2"></i>
                Mostrando {{ $informes->firstItem() ?? 0 }} al {{ $informes->lastItem() ?? 0 }}
                de {{ $informes->total() }} informes
            </div>
            <div class="pagination-wrapper">
                <button wire:click="setPage(1)" class="btn btn-sm btn-outline-primary {{ $informes->currentPage() === 1 ? 'disabled' : '' }}" wire:loading.attr="disabled">Primera</button>
                <button wire:click="previousPage" class="btn btn-sm btn-outline-primary {{ $informes->onFirstPage() ? 'disabled' : '' }}" wire:loading.attr="disabled">Anterior</button>
                @for ($i = max(1, $informes->currentPage() - 2); $i <= min($informes->lastPage(), $informes->currentPage() + 2); $i++)
                    <button wire:click="setPage({{ $i }})" class="btn btn-sm btn-outline-primary {{ $informes->currentPage() === $i ? 'active' : '' }}" wire:loading.attr="disabled">{{ $i }}</button>
                @endfor
                <button wire:click="nextPage" class="btn btn-sm btn-outline-primary {{ $informes->onLastPage() ? 'disabled' : '' }}" wire:loading.attr="disabled">Siguiente</button>
                <button wire:click="setPage({{ $informes->lastPage() }})" class="btn btn-sm btn-outline-primary {{ $informes->currentPage() === $informes->lastPage() ? 'disabled' : '' }}" wire:loading.attr="disabled">Última</button>
            </div>
        </div>
    @endif

    <!-- Modal Crear/Editar Informe -->
    @if($showCreateModal || $showEditModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-{{ $showCreateModal ? 'plus' : 'edit' }}-circle"></i>
                            {{ $showCreateModal ? 'Nuevo Informe' : 'Editar Informe' }}
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="{{ $showCreateModal ? 'guardarInforme' : 'actualizarInforme' }}">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Cumplimiento *</label>
                                    <select class="form-select @error('id_cumplimiento') is-invalid @enderror" 
                                            wire:model.live="id_cumplimiento" required>
                                        <option value="">Seleccionar cumplimiento</option>
                                        @foreach($cumplimientosDisponibles as $cumplimiento)
                                            <option value="{{ $cumplimiento->id }}">{{ $cumplimiento->nombre_completo }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_cumplimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mes *</label>
                                    <select class="form-select @error('mes') is-invalid @enderror" wire:model.live="mes" required>
                                        <option value="">Seleccionar mes</option>
                                        @php
                                            $meses = [
                                                'ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO',
                                                'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'
                                            ];
                                        @endphp
                                        @foreach($meses as $mes)
                                            <option value="{{ $mes }}">{{ $mes }}</option>
                                        @endforeach
                                    </select>
                                    @error('mes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Estado *</label>
                                    <select class="form-select @error('estado') is-invalid @enderror" 
                                            wire:model.live="estado" required>
                                        <option value="">Seleccionar estado</option>
                                        <option value="Borrador">Borrador</option>
                                        <option value="En Progreso">En Progreso</option>
                                        <option value="Listo">Listo</option>
                                        <option value="Enviado">Enviado</option>
                                    </select>
                                    @error('estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Responsable</label>
                                    <input type="text" class="form-control @error('responsable') is-invalid @enderror" 
                                           wire:model.live="responsable">
                                    @error('responsable')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gasto (S/.)</label>
                                    <input type="number" step="0.01" class="form-control @error('gasto') is-invalid @enderror" 
                                           wire:model.live="gasto" min="0">
                                    @error('gasto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha del Informe *</label>
                                    <input type="date" class="form-control @error('fecha_informe') is-invalid @enderror" 
                                           wire:model.live="fecha_informe" required>
                                    @error('fecha_informe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Documento Técnico (PDF)</label>
                                    @if($showEditModal && $archivo_tecnico_actual)
                                        <div class="mb-2">
                                            <span class="text-muted">Archivo actual: </span>
                                            <a href="{{ asset('storage/' . $archivo_tecnico_actual) }}" target="_blank" class="text-primary">
                                                {{ basename($archivo_tecnico_actual) }}
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm ms-2" wire:click="eliminarArchivoTecnico">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('informes_tecnicos') is-invalid @enderror" 
                                           wire:model="informes_tecnicos" accept="application/pdf">
                                    @error('informes_tecnicos')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($informes_tecnicos && is_object($informes_tecnicos))
                                        <small class="text-success">
                                            <i class="fas fa-check me-1"></i>{{ $informes_tecnicos->getClientOriginalName() }}
                                        </small>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Anexo Financiero (PDF)</label>
                                    @if($showEditModal && $archivo_financiero_actual)
                                        <div class="mb-2">
                                            <span class="text-muted">Archivo actual: </span>
                                            <a href="{{ asset('storage/' . $archivo_financiero_actual) }}" target="_blank" class="text-primary">
                                                {{ basename($archivo_financiero_actual) }}
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm ms-2" wire:click="eliminarArchivoFinanciero">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('informes_financieros') is-invalid @enderror" 
                                           wire:model="informes_financieros" accept="application/pdf">
                                    @error('informes_financieros')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($informes_financieros && is_object($informes_financieros))
                                        <small class="text-success">
                                            <i class="fas fa-check me-1"></i>{{ $informes_financieros->getClientOriginalName() }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comentarios</label>
                                <textarea class="form-control @error('comentarios') is-invalid @enderror" 
                                          wire:model.live="comentarios" rows="3"></textarea>
                                @error('comentarios')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" 
                                        wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}">
                                    <i class="fas fa-times me-2"></i>Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>{{ $showCreateModal ? 'Guardar' : 'Actualizar' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Ver Informe -->
    @if($showViewModal && $selectedInforme)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye"></i> Detalles del Informe
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalVer">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">ID</label>
                                    <div class="mt-1">
                                        <span class="badge bg-primary fs-6 px-3 py-2">{{ $selectedInforme->id }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Mes</label>
                                    <div class="mt-1">
                                        <span class="badge bg-info fs-6 px-3 py-2">{{ $selectedInforme->mes }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Proyecto</label>
                            <div class="mt-2">
                                <h5 class="text-dark fw-bold">{{ $selectedInforme->proyecto->titulo ?? 'Sin proyecto' }}</h5>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Cumplimiento</label>
                            <div class="mt-2">
                                <span class="text-muted">{{ $selectedInforme->cumplimiento->titulo ?? 'Sin cumplimiento' }}</span>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Responsable</label>
                                <div class="mt-2">
                                    <span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedInforme->responsable ?? 'No asignado' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Gasto</label>
                                <div class="mt-2">
                                    <span class="badge bg-success fs-6 px-3 py-2">{{ $selectedInforme->gasto ? 'S/. ' . number_format($selectedInforme->gasto, 2) : 'No especificado' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Estado</label>
                                <div class="mt-1">
                                    <span class="badge {{ 
                                        $selectedInforme->estado === 'Listo' ? 'bg-success' : 
                                        ($selectedInforme->estado === 'En Progreso' ? 'bg-primary' : 
                                        ($selectedInforme->estado === 'Enviado' ? 'bg-info' : 'bg-warning')) 
                                    }} fs-6 px-3 py-2">
                                        {{ $selectedInforme->estado }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Fecha</label>
                                <div class="mt-2">
                                    <span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedInforme->fecha_informe ? Carbon::parse($selectedInforme->fecha_informe)->format('d/m/Y') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        @if($selectedInforme->informes_tecnicos || $selectedInforme->informes_financieros)
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Documentos</label>
                                <div class="mt-2">
                                    @if($selectedInforme->informes_tecnicos)
                                        <a href="{{ asset('storage/' . $selectedInforme->informes_tecnicos) }}" 
                                           target="_blank" class="btn btn-outline-primary btn-sm me-2">
                                            <i class="fas fa-file-pdf me-1"></i>Documento Técnico
                                        </a>
                                    @endif
                                    @if($selectedInforme->informes_financieros)
                                        <a href="{{ asset('storage/' . $selectedInforme->informes_financieros) }}" 
                                           target="_blank" class="btn btn-outline-success btn-sm">
                                            <i class="fas fa-file-invoice-dollar me-1"></i>Anexo Financiero
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if($selectedInforme->comentarios)
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Comentarios</label>
                                <div class="mt-2">
                                    <p class="text-muted">{{ $selectedInforme->comentarios }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">
                            <i class="fas fa-times me-2"></i>Cerrar
                        </button>
                        <button type="button" class="btn btn-warning" wire:click="editarInforme({{ $selectedInforme->id }})">
                            <i class="fas fa-edit me-2"></i>Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Ver PDF Documento Técnico CORREGIDO -->
    @if($showPdfDocumentoModal && $selectedInforme)
        <div class="livewire-modal-overlay" id="modal-pdf-documento">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-file-pdf"></i> Documento Técnico
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalVer">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body p-0">
                        @if($selectedInforme->informes_tecnicos)
                            <iframe src="{{ asset('storage/' . $selectedInforme->informes_tecnicos) }}" 
                                    width="100%" height="600px" style="border: none;"></iframe>
                        @else
                            <div class="p-4 text-center">
                                <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                                <h5>Archivo no encontrado</h5>
                                <p class="text-muted">El documento técnico no está disponible.</p>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">
                            <i class="fas fa-times me-2"></i>Cerrar
                        </button>
                        @if($selectedInforme->informes_tecnicos)
                            <a href="{{ asset('storage/' . $selectedInforme->informes_tecnicos) }}" 
                               target="_blank" class="btn btn-primary">
                                <i class="fas fa-download me-2"></i>Descargar
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Ver PDF Anexo Financiero CORREGIDO -->
    @if($showPdfAnexoModal && $selectedInforme)
        <div class="livewire-modal-overlay" id="modal-pdf-anexo">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-file-invoice-dollar"></i> Anexo Financiero
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalVer">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body p-0">
                        @if($selectedInforme->informes_financieros)
                            <iframe src="{{ asset('storage/' . $selectedInforme->informes_financieros) }}" 
                                    width="100%" height="600px" style="border: none;"></iframe>
                        @else
                            <div class="p-4 text-center">
                                <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                                <h5>Archivo no encontrado</h5>
                                <p class="text-muted">El anexo financiero no está disponible.</p>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">
                            <i class="fas fa-times me-2"></i>Cerrar
                        </button>
                        @if($selectedInforme->informes_financieros)
                            <a href="{{ asset('storage/' . $selectedInforme->informes_financieros) }}" 
                               target="_blank" class="btn btn-primary">
                                <i class="fas fa-download me-2"></i>Descargar
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Confirmar Eliminación -->
    @if($showDeleteModal && $selectedInforme)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-exclamation-triangle"></i> Confirmar Eliminación
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalEliminar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-trash-alt text-danger" style="font-size: 4rem; opacity: 0.7;"></i>
                        </div>
                        <h5 class="mb-3 text-dark">¿Eliminar este informe?</h5>
                        <p class="text-muted">
                            Esta acción no se puede deshacer. El informe y sus archivos serán eliminados permanentemente.
                            <br><strong>{{ $selectedInforme->mes }} - {{ $selectedInforme->proyecto->titulo ?? 'Sin proyecto' }}</strong>
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalEliminar">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </button>
                        <button type="button" class="btn btn-danger" wire:click="eliminarInforme">
                            <i class="fas fa-trash me-2"></i>Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    /* Estilos adaptados del diseño moderno */
    .search-section-solo {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .search-section-solo .search-container {
        position: relative;
        margin-right: 0.5rem;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }

    .search-input {
        padding: 0.625rem 2rem 0.625rem 2.5rem;
        border: 2px solid #e9ecef;
        border-radius: 6px;
        font-size: 0.95rem;
        width: 250px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .search-clear-btn {
        position: absolute;
        right: 0.5rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6c757d;
        cursor: pointer;
        padding: 0.375rem;
        border-radius: 50%;
        transition: color 0.3s ease;
    }

    .search-clear-btn:hover {
        color: #dc3545;
    }

    .button-group {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .btn-md {
        padding: 0.5rem 1.75rem;
        font-size: 0.9rem;
        min-width: 140px;
        white-space: normal;
        text-align: center;
    }

    .btn-register-secondary {
        background-color: #6c757d;
        color: #fff;
        border: none;
        padding: 0.5rem 1.75rem;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 140px;
        transition: background-color 0.3s ease;
    }

    .btn-register-secondary:hover {
        background-color: #5a6268;
        color: #fff;
    }

    .btn-success {
        background-color: #28a745;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .table-section {
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .table-light th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }

    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
    }

    /* PAGINACIÓN CORREGIDA */
    .pagination-section {
        background: #fff;
        border-radius: 8px;
        padding: 1rem 1.5rem;
        margin-top: 1rem;
        border: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pagination-info {
        color: #6c757d;
        font-size: 0.875rem;
        white-space: nowrap;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        flex: 1;
    }

    .pagination-wrapper .pagination {
        margin: 0;
    }

    .pagination-wrapper .page-link {
        color: #007bff;
        border: 1px solid #dee2e6;
        padding: 0.5rem 0.75rem;
        margin: 0 0.125rem;
        border-radius: 0.375rem;
        transition: all 0.3s ease;
    }

    .pagination-wrapper .page-link:hover {
        background-color: #e9ecef;
        border-color: #adb5bd;
    }

    .pagination-wrapper .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }

    .pagination-wrapper .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
    }

    .livewire-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1050;
    }

    .modal-dialog {
        max-width: 500px;
        width: 100%;
        margin: 0;
    }

    .modal-dialog.modal-lg { max-width: 800px; }
    .modal-dialog.modal-xl { max-width: 1200px; }

    .modal-content {
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        max-height: 90vh;
        overflow: hidden;
    }

    .modal-header {
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }

    .modal-header.bg-danger {
        background: #dc3545;
        color: white;
    }

    .modal-title {
        font-size: 1.25rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-body {
        padding: 1.5rem;
        overflow-y: auto;
        flex: 1;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .btn-close-custom {
        background: none;
        border: none;
        font-size: 1.2rem;
        color: #6c757d;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .btn-close-custom:hover {
        color: #000;
    }

    .bg-danger .btn-close-custom {
        color: white;
    }

    .bg-danger .btn-close-custom:hover {
        color: #fff;
    }

    @media (max-width: 768px) {
        .search-input {
            width: 180px;
        }
        .button-group {
            flex-direction: column;
        }
        .btn-md {
            width: 100%;
            margin-bottom: 0.25rem;
            min-width: 0;
        }
        .modal-dialog {
            max-width: 95vw;
        }
        .pagination-section {
            flex-direction: column;
            text-align: center;
        }
        .pagination-info {
            order: 2;
            margin-top: 0.5rem;
        }
        .pagination-wrapper {
            order: 1;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // *** FUNCIÓN PARA INICIALIZAR EVENT LISTENERS ***
    function initializeEventListeners() {
        console.log('Inicializando event listeners...');
    }

    // *** FUNCIÓN PARA MANEJAR CLICKS EN MODALES ***
    function handleModalClick(e) {
        const modal = e.target.closest('.livewire-modal-overlay');
        if (modal && e.target === modal) {
            const wireId = modal.closest('[wire\\:id]')?.getAttribute('wire:id');
            if (wireId) {
                const component = Livewire.find(wireId);
                if (component) {
                    if (component.get('showCreateModal')) {
                        component.call('cerrarModalCrear');
                    } else if (component.get('showEditModal')) {
                        component.call('cerrarModalEditar');
                    } else if (component.get('showViewModal')) {
                        component.call('cerrarModalVer');
                    } else if (component.get('showDeleteModal')) {
                        component.call('cerrarModalEliminar');
                    } else if (component.get('showPdfDocumentoModal')) {
                        component.call('cerrarModalVer');
                    } else if (component.get('showPdfAnexoModal')) {
                        component.call('cerrarModalVer');
                    }
                }
            }
        }
    }

    // *** FUNCIÓN PARA MANEJAR TECLA ESCAPE ***
    function handleEscapeKey(e) {
        if (e.key === 'Escape') {
            const activeModal = document.querySelector('.livewire-modal-overlay');
            if (activeModal) {
                const wireId = activeModal.closest('[wire\\:id]')?.getAttribute('wire:id');
                if (wireId) {
                    const livewireComponent = Livewire.find(wireId);
                    if (livewireComponent) {
                        if (livewireComponent.get('showCreateModal')) {
                            livewireComponent.call('cerrarModalCrear');
                        } else if (livewireComponent.get('showEditModal')) {
                            livewireComponent.call('cerrarModalEditar');
                        } else if (livewireComponent.get('showViewModal')) {
                            livewireComponent.call('cerrarModalVer');
                        } else if (livewireComponent.get('showDeleteModal')) {
                            livewireComponent.call('cerrarModalEliminar');
                        } else if (livewireComponent.get('showPdfDocumentoModal')) {
                            livewireComponent.call('cerrarModalVer');
                        } else if (livewireComponent.get('showPdfAnexoModal')) {
                            livewireComponent.call('cerrarModalVer');
                        }
                    }
                }
            }
        }
    }

    // *** FUNCIÓN PARA OCULTAR MENSAJES FLASH ***
    function hideFlashMessages() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if (alert.style.opacity !== '0') {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 500);
            }
        });
    }

    // *** INICIALIZACIÓN ***
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM cargado, configurando listeners...');
        document.addEventListener('click', handleModalClick);
        document.addEventListener('keydown', handleEscapeKey);
    });

    // *** LIVEWIRE HOOKS ***
    document.addEventListener('livewire:init', function() {
        console.log('Livewire inicializado');
    });

    // *** MANEJAR ACTUALIZACIONES DE LIVEWIRE ***
    Livewire.hook('morph.updated', ({ component }) => {
        console.log('Componente actualizado - botones deberían funcionar');
    });

    // *** MANEJAR MENSAJES FLASH ***
    Livewire.hook('request.finished', () => {
        setTimeout(hideFlashMessages, 5000);
    });

    // *** MANEJAR REFRESCO DE COMPONENTE ***
    document.addEventListener('livewire:load', function () {
        Livewire.on('refresh-component', () => {
            console.log('Refrescando componente Livewire...');
            Livewire.restart();
        });
    });

    // *** DEBUGGING: VERIFICAR CLICKS ***
    document.addEventListener('click', function(e) {
        if (e.target.matches('[wire\\:click]') || e.target.closest('[wire\\:click]')) {
            const wireClick = e.target.getAttribute('wire:click') || e.target.closest('[wire\\:click]').getAttribute('wire:click');
            console.log('Botón clickeado:', wireClick);
        }
    });
</script>
@endpush