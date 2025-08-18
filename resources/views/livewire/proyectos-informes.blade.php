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

    <!-- Controles superiores mejorados -->
    <div class="controls-section">
        <div class="controls-row">
            <!-- Botón nuevo informe -->
            <div class="d-flex align-items-center gap-4">
                <button type="button" class="btn btn-success btn-lg shadow-sm" wire:click="abrirModalCrear">
                    <i class="fas fa-plus me-2"></i> Nuevo Informe
                </button>
            </div>

            <!-- Sección de búsqueda mejorada -->
            <div class="search-section">
                <div class="search-container">
                    <div class="search-input-group">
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
                </div>
                
                <!-- Filtros mejorados -->
                <div class="filter-group">
                    <select class="form-select filter-select" 
                            wire:model.live="filtroCumplimiento"
                            title="Filtrar por cumplimiento">
                        <option value="">Todos los cumplimientos</option>
                        @foreach($cumplimientosDisponibles as $cumplimiento)
                            <option value="{{ $cumplimiento->id }}">
                                {{ Str::limit($cumplimiento->nombre_completo, 35) }}
                            </option>
                        @endforeach
                    </select>
                    
                    <select class="form-select filter-select" 
                            wire:model.live="filtroEstado"
                            title="Filtrar por estado">
                        <option value="">Todos los estados</option>
                        <option value="Borrador">Borrador</option>
                        <option value="En Progreso">En Progreso</option>
                        <option value="Listo">Listo</option>
                        <option value="Enviado">Enviado</option>
                    </select>
                    
                    <button class="btn btn-outline-secondary btn-sm" 
                            wire:click="limpiarFiltros"
                            title="Limpiar todos los filtros">
                        <i class="fas fa-undo me-1"></i> Limpiar Filtros
                    </button>
                </div>
            </div>

            <!-- Card de estadísticas -->
            <div class="stats-card">
                <div class="stats-number">{{ $informes->total() }}</div>
                <div class="stats-label">Informes Registrados</div>
            </div>
        </div>
    </div>
    <!-- Tabla de informes -->
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">
                        <a href="#" wire:click.prevent="sortBy('id')">
                            ID
                            @if($sortField === 'id')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 120px;">
                        <a href="#" wire:click.prevent="sortBy('mes')">
                            Mes
                            @if($sortField === 'mes')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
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
                    <th style="width: 150px;">Acciones</th>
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
                        <td>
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
                                    @if($search || $filtroEstado || $filtroProyecto || $filtroCumplimiento)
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

    <!-- Paginación -->
    @if($informes->hasPages())
        <div class="pagination-section">
            <div class="pagination-info">
                <i class="fas fa-info-circle me-2"></i>
                Mostrando {{ $informes->firstItem() ?? 0 }} al {{ $informes->lastItem() ?? 0 }}
                de {{ $informes->total() }} informes
            </div>
            <div>
                {{ $informes->links() }}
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
                               

                                <!-- Cumplimiento -->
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
                                <!-- Mes -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mes *</label>
                                    <select class="form-select @error('mes') is-invalid @enderror" 
                                            wire:model.live="mes" required>
                                        <option value="">Seleccionar mes</option>
                                        <option value="ENERO">Enero</option>
                                        <option value="FEBRERO">Febrero</option>
                                        <option value="MARZO">Marzo</option>
                                        <option value="ABRIL">Abril</option>
                                        <option value="MAYO">Mayo</option>
                                        <option value="JUNIO">Junio</option>
                                        <option value="JULIO">Julio</option>
                                        <option value="AGOSTO">Agosto</option>
                                        <option value="SEPTIEMBRE">Septiembre</option>
                                        <option value="OCTUBRE">Octubre</option>
                                        <option value="NOVIEMBRE">Noviembre</option>
                                        <option value="DICIEMBRE">Diciembre</option>
                                    </select>
                                    @error('mes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Estado -->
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
                                <!-- Responsable -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Responsable</label>
                                    <input type="text" class="form-control @error('responsable') is-invalid @enderror" 
                                           wire:model.live="responsable">
                                    @error('responsable')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Gasto -->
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
                                <!-- Fecha -->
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
                                <!-- Documento Técnico -->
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

                                <!-- Anexo Financiero -->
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

                            <!-- Comentarios -->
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
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>ID:</strong> <span class="badge bg-primary">{{ $selectedInforme->id }}</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Mes:</strong> <span class="badge bg-info">{{ $selectedInforme->mes }}</span>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Proyecto:</strong>
                                <div>{{ $selectedInforme->proyecto->titulo ?? 'Sin proyecto' }}</div>
                            </div>
                            <div class="col-md-6">
                                <strong>Cumplimiento:</strong>
                                <div>{{ $selectedInforme->cumplimiento->titulo ?? 'Sin cumplimiento' }}</div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Responsable:</strong> {{ $selectedInforme->responsable ?? 'No asignado' }}
                            </div>
                            <div class="col-md-6">
                                <strong>Gasto:</strong> {{ $selectedInforme->gasto ? 'S/. ' . number_format($selectedInforme->gasto, 2) : 'No especificado' }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Estado:</strong>
                                <span class="badge {{ 
                                    $selectedInforme->estado === 'Listo' ? 'bg-success' : 
                                    ($selectedInforme->estado === 'En Progreso' ? 'bg-primary' : 
                                    ($selectedInforme->estado === 'Enviado' ? 'bg-info' : 'bg-warning')) 
                                }}">
                                    {{ $selectedInforme->estado }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong>Fecha:</strong> {{ $selectedInforme->fecha_informe ? Carbon::parse($selectedInforme->fecha_informe)->format('d/m/Y') : 'N/A' }}
                            </div>
                        </div>

                        @if($selectedInforme->informes_tecnicos || $selectedInforme->informes_financieros)
                            <div class="row mb-3">
                                <div class="col-12">
                                    <strong>Documentos:</strong>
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
                            </div>
                        @endif

                        @if($selectedInforme->comentarios)
                            <div class="mb-3">
                                <strong>Comentarios:</strong>
                                <p class="text-muted mt-1">{{ $selectedInforme->comentarios }}</p>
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

    <!-- Modal Ver PDF Documento Técnico -->
    @if($showPdfDocumentoModal && $selectedInforme && $selectedInforme->informes_tecnicos)
        <div class="livewire-modal-overlay">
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
                        <iframe src="{{ asset('storage/' . $selectedInforme->informes_tecnicos) }}" 
                                width="100%" height="600px" style="border: none;"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">
                            <i class="fas fa-times me-2"></i>Cerrar
                        </button>
                        <a href="{{ asset('storage/' . $selectedInforme->informes_tecnicos) }}" 
                           target="_blank" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Descargar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Ver PDF Anexo Financiero -->
    @if($showPdfAnexoModal && $selectedInforme && $selectedInforme->informes_financieros)
        <div class="livewire-modal-overlay">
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
                        <iframe src="{{ asset('storage/' . $selectedInforme->informes_financieros) }}" 
                                width="100%" height="600px" style="border: none;"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">
                            <i class="fas fa-times me-2"></i>Cerrar
                        </button>
                        <a href="{{ asset('storage/' . $selectedInforme->informes_financieros) }}" 
                           target="_blank" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Descargar
                        </a>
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
                        <h5 class="mb-3">¿Eliminar este informe?</h5>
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
/* ===== ESTILOS PARA MODALES ===== */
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
    overflow-y: auto;
    padding: 1rem;
}

.modal-dialog {
    max-width: 500px;
    width: 100%;
    margin: 0;
    display: flex;
    align-items: center;
    min-height: 100%;
}

.modal-dialog.modal-lg { max-width: 800px; }
.modal-dialog.modal-xl { max-width: 1200px; }

.modal-content {
    width: 100%;
    background: white;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    max-height: 90vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.modal-header {
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}

.modal-header.bg-danger {
    background: #dc3545;
    color: white;
}

.modal-title {
    margin: 0;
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
    flex-shrink: 0;
}

.btn-close-custom {
    background: none;
    border: none;
    font-size: 1.2rem;
    color: #6c757d;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 4px;
    transition: all 0.2s;
}

.btn-close-custom:hover {
    background: rgba(0, 0, 0, 0.1);
    color: #000;
}

.bg-danger .btn-close-custom {
    color: white;
}

.bg-danger .btn-close-custom:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* ===== ESTILOS PARA CONTROLES Y BÚSQUEDA ===== */
.controls-section {
    background: #fff;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border: 1px solid #e9ecef;
}

.controls-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    flex-wrap: wrap;
}

/* Sección de búsqueda mejorada */
.search-section {
    flex: 1;
    min-width: 400px;
    max-width: 800px;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.search-container {
    position: relative;
    width: 100%;
}

.search-input-group {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
}

.search-icon {
    position: absolute;
    left: 1rem;
    color: #6c757d;
    font-size: 1rem;
    z-index: 2;
}

.search-input {
    width: 100%;
    padding: 0.875rem 1rem 0.875rem 2.75rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background-color: #fff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
}

.search-input:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    background-color: #fff;
}

.search-input::placeholder {
    color: #adb5bd;
    font-style: italic;
}

.search-clear-btn {
    position: absolute;
    right: 0.75rem;
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
    transition: all 0.2s ease;
    z-index: 2;
}

.search-clear-btn:hover {
    background-color: #f8f9fa;
    color: #dc3545;
}

/* Grupo de filtros */
.filter-group {
    display: flex;
    gap: 0.75rem;
    align-items: center;
    flex-wrap: wrap;
    width: 100%;
}

.filter-select {
    min-width: 180px;
    max-width: 250px;
    padding: 0.625rem 0.75rem;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    font-size: 0.875rem;
    transition: all 0.3s ease;
    background-color: #fff;
}

.filter-select:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
}

.filter-select:hover {
    border-color: #adb5bd;
}

.search-input:hover {
    border-color: #adb5bd;
}

/* Botón de limpiar filtros */
.btn-outline-secondary {
    padding: 0.625rem 1rem;
    border: 2px solid #6c757d;
    color: #6c757d;
    background: #fff;
    border-radius: 6px;
    transition: all 0.3s ease;
    font-size: 0.875rem;
    font-weight: 500;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: #fff;
    transform: translateY(-1px);
}

/* Card de estadísticas */
.stats-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.25rem;
    border-radius: 10px;
    text-align: center;
    min-width: 150px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.stats-number {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 0.25rem;
}

.stats-label {
    font-size: 0.875rem;
    opacity: 0.9;
    font-weight: 500;
}

/* ===== ESTILOS PARA TABLA ===== */
.table th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    padding: 0.75rem 0.5rem;
}

.table td {
    padding: 0.75rem 0.5rem;
    vertical-align: middle;
}

.table-responsive {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border: 1px solid #e9ecef;
}

/* ===== ESTILOS PARA ESTADOS VACÍOS ===== */
.empty-state {
    padding: 3rem 1rem;
    text-align: center;
}

.empty-state i {
    opacity: 0.5;
}

.empty-state h5 {
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #adb5bd;
    margin-bottom: 0;
}

/* ===== ESTILOS PARA PAGINACIÓN ===== */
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
    display: flex;
    align-items: center;
}

/* ===== ANIMACIONES ===== */
.search-input-group {
    animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Estado de carga para el buscador */
.search-input.loading {
    background-image: linear-gradient(90deg, #f0f0f0 0px, #e8e8e8 40px, #f0f0f0 80px);
    background-size: 600px;
    animation: loading 1.2s ease-in-out infinite;
}

@keyframes loading {
    0% { background-position: -600px 0; }
    100% { background-position: 600px 0; }
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 1200px) {
    .search-section {
        min-width: 350px;
    }
    
    .filter-group {
        gap: 0.5rem;
    }
    
    .filter-select {
        min-width: 160px;
    }
}

@media (max-width: 992px) {
    .controls-row {
        flex-direction: column;
        align-items: stretch;
        gap: 1.5rem;
    }
    
    .search-section {
        min-width: auto;
        max-width: none;
        order: 2;
    }
    
    .stats-card {
        order: 3;
        align-self: center;
    }
    
    .d-flex.align-items-center.gap-4 {
        order: 1;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .modal-dialog {
        max-width: 95vw;
        padding: 0.5rem;
    }
    
    .modal-content {
        max-height: 95vh;
    }
    
    .modal-header, .modal-body, .modal-footer {
        padding: 1rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .controls-section {
        padding: 1rem;
        margin-bottom: 1rem;
    }
    
    .search-input {
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        font-size: 0.875rem;
    }
    
    .search-icon {
        left: 0.875rem;
        font-size: 0.875rem;
    }
    
    .filter-group {
        flex-direction: column;
        align-items: stretch;
        gap: 0.75rem;
    }
    
    .filter-select {
        width: 100%;
        min-width: auto;
        max-width: none;
    }
    
    .btn-outline-secondary {
        width: 100%;
        justify-content: center;
    }
    
    .stats-card {
        padding: 1rem;
    }
    
    .stats-number {
        font-size: 1.5rem;
    }
    
    .pagination-section {
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
}

@media (max-width: 576px) {
    .search-input {
        padding: 0.625rem 0.875rem 0.625rem 2.25rem;
        font-size: 0.875rem;
    }
    
    .search-icon {
        left: 0.75rem;
    }
    
    .search-clear-btn {
        right: 0.5rem;
        padding: 0.375rem;
    }
    
    .controls-section {
        padding: 0.75rem;
    }
    
    .modal-dialog {
        padding: 0.25rem;
    }
}

/* ===== ESTILOS ADICIONALES PARA MEJORAR LA EXPERIENCIA ===== */
.btn-group-sm .btn {
    transition: all 0.2s ease;
}

.btn-group-sm .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.badge {
    font-weight: 500;
    letter-spacing: 0.02em;
}

.table tbody tr {
    transition: background-color 0.2s ease;
}

.table tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.02);
}

/* Mejoras para formularios en modales */
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
}

.invalid-feedback {
    display: block;
    font-size: 0.875rem;
    color: #dc3545;
    margin-top: 0.25rem;
}

.text-success {
    color: #198754 !important;
}

/* Estilo para mensajes flash */
#flash-messages .alert {
    border: none;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
}

#flash-messages .alert-success {
    background-color: rgba(25, 135, 84, 0.9);
    color: white;
}

#flash-messages .alert-danger {
    background-color: rgba(220, 53, 69, 0.9);
    color: white;
}

/* Mejoras para botones de documentos */
.btn-outline-info:hover, .btn-outline-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('livewire:initialized', () => {
    // Cerrar modales con Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (@json($showCreateModal)) @this.call('cerrarModalCrear');
            if (@json($showEditModal)) @this.call('cerrarModalEditar');
            if (@json($showViewModal)) @this.call('cerrarModalVer');
            if (@json($showDeleteModal)) @this.call('cerrarModalEliminar');
            if (@json($showPdfDocumentoModal)) @this.call('cerrarModalVer');
            if (@json($showPdfAnexoModal)) @this.call('cerrarModalVer');
        }
    });

    // Cerrar modales al hacer clic en el overlay
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('livewire-modal-overlay')) {
            if (@json($showCreateModal)) @this.call('cerrarModalCrear');
            if (@json($showEditModal)) @this.call('cerrarModalEditar');
            if (@json($showViewModal)) @this.call('cerrarModalVer');
            if (@json($showDeleteModal)) @this.call('cerrarModalEliminar');
            if (@json($showPdfDocumentoModal)) @this.call('cerrarModalVer');
            if (@json($showPdfAnexoModal)) @this.call('cerrarModalVer');
        }
    });

    // Auto-hide flash messages
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if (alert.querySelector('.btn-close')) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        });
    }, 5000);
});
</script>
@endpush