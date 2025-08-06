@php
use Carbon\Carbon;
@endphp

<div>
    <!-- Mensajes Flash -->
    <div id="flash-messages" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;">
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

    <!-- Controles superiores -->
    <div class="controls-section">
        <div class="controls-row">
            <div class="d-flex align-items-center gap-4">
                <button type="button" class="btn-new-project" wire:click="abrirModalCrear">
                    <i class="fas fa-plus"></i>
                    Nuevo Informe
                </button>
            </div>
            
            <div class="search-section-solo">
                <div class="search-container">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input
                            type="text"
                            class="search-input"
                            placeholder="Buscar por proyecto, mes, estado..."
                            wire:model.live.debounce.300ms="search">
                        @if($search)
                            <button class="search-clear-btn" type="button" wire:click="limpiarBusqueda">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="stats-card">
                <div class="stats-number">{{ $informes->total() }}</div>
                <div class="stats-label">Informes de Proyectos</div>
            </div>
        </div>
        
        @if($filtroEstado)
            <div class="filters-active">
                <strong>Filtros activos:</strong>
                @if($filtroEstado)
                    <span class="badge bg-primary me-2">
                        Estado: {{ $filtroEstado }}
                        <i wire:click="$set('filtroEstado', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                    </span>
                @endif
                <button wire:click="limpiarFiltros" class="btn btn-outline-secondary btn-sm ms-2">
                    <i class="fas fa-filter-circle-xmark me-1"></i>
                    Limpiar Filtros
                </button>
            </div>
        @endif
    </div>

    <!-- Tabla de informes -->
    @if($informes->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('id')">
                                ID
                                @if($sortField === 'id')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('mes')">
                                Mes
                                @if($sortField === 'mes')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>Proyecto</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        <th>Gasto</th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('fecha_informe')">
                                Fecha Informe
                                @if($sortField === 'fecha_informe')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($informes as $informe)
                        <tr>
                            <td>
                                <span class="badge bg-primary">INF-{{ $informe->id }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $informe->mes }}
                                </div>
                                @if($informe->informes_tecnicos || $informe->informes_financieros)
                                    <small class="text-muted">
                                        @if($informe->informes_tecnicos) Téc: {{ Str::limit($informe->informes_tecnicos, 30) }} @endif
                                        @if($informe->informes_financieros) | Fin: {{ Str::limit($informe->informes_financieros, 30) }} @endif
                                    </small>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $informe->proyecto->titulo ?? 'Sin proyecto' }}
                                </div>
                            </td>
                            <td>
                                {{ $informe->responsable ?? '-' }}
                            </td>
                            <td>
                                @if($informe->estado)
                                    <span class="badge {{ $informe->estado === 'Listo' ? 'bg-success' : ($informe->estado === 'Borrador' ? 'bg-warning' : 'bg-info') }}">
                                        {{ $informe->estado }}
                                    </span>
                                @else
                                    <span class="badge bg-warning">Sin estado</span>
                                @endif
                            </td>
                            <td>
                                {{ $informe->gasto ? 'S/. ' . number_format($informe->gasto, 2) : '-' }}
                            </td>
                            <td>
                                {{ $informe->fecha_informe ? Carbon::parse($informe->fecha_informe)->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                <div class="btn-group-sm" role="group">
                                    <button 
                                        type="button"
                                        class="btn btn-outline-primary"
                                        wire:click="verInforme({{ $informe->id }})"
                                        title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($informe->enlace_drive_principal)
                                        <button 
                                            type="button"
                                            class="btn btn-outline-info"
                                            wire:click="verPDF({{ $informe->id }})"
                                            title="Ver PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </button>
                                    @endif
                                    <button 
                                        type="button"
                                        class="btn btn-outline-warning"
                                        wire:click="editarInforme({{ $informe->id }})"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button 
                                        type="button"
                                        class="btn btn-outline-danger"
                                        wire:click="confirmarEliminar({{ $informe->id }}, '{{ addslashes($informe->mes ?? 'Sin mes') }}')"
                                        title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($informes->hasPages())
            <div class="pagination-section">
                <div class="pagination-info">
                    Mostrando {{ $informes->firstItem() ?? 0 }} al {{ $informes->lastItem() ?? 0 }}
                    de {{ $informes->total() }} registros
                </div>
                {{ $informes->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-lightbulb"></i>
            <h6>No hay registros de informes</h6>
            <p class="text-muted">
                @if($search || $filtroEstado)
                    No se encontraron registros que coincidan con los criterios de búsqueda.
                    <br>
                    <button wire:click="limpiarBusqueda" class="btn btn-link p-0">
                        Limpiar búsqueda y filtros
                    </button>
                @else
                    Comienza agregando tu primer registro haciendo clic en "Nuevo Informe".
                @endif
            </p>
        </div>
    @endif

    <!-- ===== MODAL CREAR INFORME ===== -->
    @if($showCreateModal)
        <div class="modal fade show d-block livewire-modal-overlay" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle"></i>
                            Nuevo Informe
                        </h5>
                        <button wire:click="cerrarModalCrear" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="guardarInforme">
                        <div class="modal-body modal-form">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="row">
                                <!-- Cumplimiento -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="id_cumplimiento" 
                                            class="form-select @error('id_cumplimiento') is-invalid @enderror" 
                                            id="id_cumplimiento"
                                            required
                                        >
                                            <option value="">Seleccionar cumplimiento</option>
                                            @foreach($cumplimientosDisponibles as $cumplimiento)
                                                <option value="{{ $cumplimiento->id }}">
                                                    {{ $cumplimiento->nombre_completo }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="id_cumplimiento">Cumplimiento *</label>
                                        @error('id_cumplimiento')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Proyecto (Oculto - se llena automáticamente) -->
                                <input type="hidden" wire:model="id_proyecto">

                                <!-- Mes -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="mes" 
                                            class="form-select @error('mes') is-invalid @enderror" 
                                            id="mes"
                                            required
                                        >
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
                                        <label for="mes">Mes *</label>
                                        @error('mes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Estado -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="estado" 
                                            class="form-select @error('estado') is-invalid @enderror" 
                                            id="estado"
                                            required
                                        >
                                            <option value="">Seleccionar estado</option>
                                            <option value="Borrador">Borrador</option>
                                            <option value="En Progreso">En Progreso</option>
                                            <option value="Listo">Listo</option>
                                            <option value="Enviado">Enviado</option>
                                        </select>
                                        <label for="estado">Estado *</label>
                                        @error('estado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Informes Técnicos -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="informes_tecnicos" 
                                            class="form-control @error('informes_tecnicos') is-invalid @enderror" 
                                            id="informes_tecnicos" 
                                            placeholder="Informes técnicos"
                                            style="height: 100px"
                                        ></textarea>
                                        <label for="informes_tecnicos">Informes Técnicos</label>
                                        @error('informes_tecnicos')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Informes Financieros -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="informes_financieros" 
                                            class="form-control @error('informes_financieros') is-invalid @enderror" 
                                            id="informes_financieros" 
                                            placeholder="Informes financieros"
                                            style="height: 100px"
                                        ></textarea>
                                        <label for="informes_financieros">Informes Financieros</label>
                                        @error('informes_financieros')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Responsable -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="text" 
                                            wire:model.live="responsable" 
                                            class="form-control @error('responsable') is-invalid @enderror" 
                                            id="responsable" 
                                            placeholder="Responsable"
                                        >
                                        <label for="responsable">Responsable</label>
                                        @error('responsable')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Gasto -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="number" 
                                            step="0.01"
                                            wire:model.live="gasto" 
                                            class="form-control @error('gasto') is-invalid @enderror" 
                                            id="gasto" 
                                            placeholder="0.00"
                                        >
                                        <label for="gasto">Gasto (S/.)</label>
                                        @error('gasto')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Informe -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_informe" 
                                            class="form-control @error('fecha_informe') is-invalid @enderror" 
                                            id="fecha_informe"
                                        >
                                        <label for="fecha_informe">Fecha del Informe</label>
                                        @error('fecha_informe')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Enlace Drive Principal -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="file" 
                                            wire:model="enlace_drive_principal" 
                                            class="form-control @error('enlace_drive_principal') is-invalid @enderror" 
                                            id="enlace_drive_principal" 
                                            accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png"
                                        >
                                        <label for="enlace_drive_principal">Documento Principal (máx. 4MB)</label>
                                        @error('enlace_drive_principal')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if($enlace_drive_principal && is_object($enlace_drive_principal))
                                            <small class="text-success">Archivo seleccionado: {{ $enlace_drive_principal->getClientOriginalName() }}</small>
                                        @endif
                                    </div>
                                </div>

                                <!-- Documentos Anexos -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="file" 
                                            wire:model="documentos_anexos" 
                                            class="form-control @error('documentos_anexos') is-invalid @enderror" 
                                            id="documentos_anexos" 
                                            accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png"
                                            multiple
                                        >
                                        <label for="documentos_anexos">Documentos Anexos - máx. 4MB c/u (múltiples)</label>
                                        @error('documentos_anexos')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if($documentos_anexos && is_array($documentos_anexos) && count($documentos_anexos) > 0)
                                            <small class="text-success">{{ count($documentos_anexos) }} archivo(s) seleccionado(s)</small>
                                        @endif
                                    </div>
                                </div>

                                <!-- Comentarios -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="comentarios" 
                                            class="form-control @error('comentarios') is-invalid @enderror" 
                                            id="comentarios" 
                                            placeholder="Comentarios"
                                            style="height: 80px"
                                        ></textarea>
                                        <label for="comentarios">Comentarios</label>
                                        @error('comentarios')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click="cerrarModalCrear" class="btn btn-secondary me-2">
                                <i class="fas fa-times me-2"></i> Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Guardar Informe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL EDITAR INFORME ===== -->
    @if($showEditModal)
        <div class="modal fade show d-block livewire-modal-overlay" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit"></i>
                            Editar Informe
                        </h5>
                        <button wire:click="cerrarModalEditar" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="actualizarInforme">
                        <div class="modal-body modal-form">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="row">
                                <!-- Cumplimiento -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="id_cumplimiento" 
                                            class="form-select @error('id_cumplimiento') is-invalid @enderror" 
                                            id="id_cumplimiento_edit"
                                            required
                                        >
                                            <option value="">Seleccionar cumplimiento</option>
                                            @foreach($cumplimientosDisponibles as $cumplimiento)
                                                <option value="{{ $cumplimiento->id }}">
                                                    {{ $cumplimiento->nombre_completo }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="id_cumplimiento_edit">Cumplimiento *</label>
                                        @error('id_cumplimiento')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Proyecto (Oculto - se llena automáticamente) -->
                                <input type="hidden" wire:model="id_proyecto">

                                <!-- Mes -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="mes" 
                                            class="form-select @error('mes') is-invalid @enderror" 
                                            id="mes_edit"
                                            required
                                        >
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
                                        <label for="mes_edit">Mes *</label>
                                        @error('mes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Estado -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="estado" 
                                            class="form-select @error('estado') is-invalid @enderror" 
                                            id="estado_edit"
                                            required
                                        >
                                            <option value="">Seleccionar estado</option>
                                            <option value="Borrador">Borrador</option>
                                            <option value="En Progreso">En Progreso</option>
                                            <option value="Listo">Listo</option>
                                            <option value="Enviado">Enviado</option>
                                        </select>
                                        <label for="estado_edit">Estado *</label>
                                        @error('estado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Informes Técnicos -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="informes_tecnicos" 
                                            class="form-control @error('informes_tecnicos') is-invalid @enderror" 
                                            id="informes_tecnicos_edit" 
                                            placeholder="Informes técnicos"
                                            style="height: 100px"
                                        ></textarea>
                                        <label for="informes_tecnicos_edit">Informes Técnicos</label>
                                        @error('informes_tecnicos')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Informes Financieros -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="informes_financieros" 
                                            class="form-control @error('informes_financieros') is-invalid @enderror" 
                                            id="informes_financieros_edit" 
                                            placeholder="Informes financieros"
                                            style="height: 100px"
                                        ></textarea>
                                        <label for="informes_financieros_edit">Informes Financieros</label>
                                        @error('informes_financieros')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Responsable -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="text" 
                                            wire:model.live="responsable" 
                                            class="form-control @error('responsable') is-invalid @enderror" 
                                            id="responsable_edit" 
                                            placeholder="Responsable"
                                        >
                                        <label for="responsable_edit">Responsable</label>
                                        @error('responsable')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Gasto -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="number" 
                                            step="0.01"
                                            wire:model.live="gasto" 
                                            class="form-control @error('gasto') is-invalid @enderror" 
                                            id="gasto_edit" 
                                            placeholder="0.00"
                                        >
                                        <label for="gasto_edit">Gasto (S/.)</label>
                                        @error('gasto')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Informe -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_informe" 
                                            class="form-control @error('fecha_informe') is-invalid @enderror" 
                                            id="fecha_informe_edit"
                                        >
                                        <label for="fecha_informe_edit">Fecha del Informe</label>
                                        @error('fecha_informe')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Enlace Drive Principal -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="file" 
                                            wire:model="enlace_drive_principal" 
                                            class="form-control @error('enlace_drive_principal') is-invalid @enderror" 
                                            id="enlace_drive_principal_edit" 
                                            accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png"
                                        >
                                        <label for="enlace_drive_principal_edit">Documento Principal</label>
                                        @error('enlace_drive_principal')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if($enlace_drive_principal && is_object($enlace_drive_principal))
                                            <small class="text-success">Archivo seleccionado: {{ $enlace_drive_principal->getClientOriginalName() }}</small>
                                        @endif
                                    </div>
                                </div>

                                <!-- Documentos Anexos -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="file" 
                                            wire:model="documentos_anexos" 
                                            class="form-control @error('documentos_anexos') is-invalid @enderror" 
                                            id="documentos_anexos_edit" 
                                            accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png"
                                            multiple
                                        >
                                        <label for="documentos_anexos_edit">Documentos Anexos (múltiples)</label>
                                        @error('documentos_anexos')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if($documentos_anexos && is_array($documentos_anexos) && count($documentos_anexos) > 0)
                                            <small class="text-success">{{ count($documentos_anexos) }} archivo(s) seleccionado(s)</small>
                                        @endif
                                    </div>
                                </div>

                                <!-- Comentarios -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <textarea 
                                            wire:model.live="comentarios" 
                                            class="form-control @error('comentarios') is-invalid @enderror" 
                                            id="comentarios_edit" 
                                            placeholder="Comentarios"
                                            style="height: 80px"
                                        ></textarea>
                                        <label for="comentarios_edit">Comentarios</label>
                                        @error('comentarios')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click="cerrarModalEditar" class="btn btn-secondary me-2">
                                <i class="fas fa-times me-2"></i> Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Actualizar Informe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL VER INFORME ===== -->
    @if($showViewModal && $selectedInforme)
        <div class="modal fade show d-block livewire-modal-overlay" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye"></i>
                            Detalles del Informe
                        </h5>
                        <button wire:click="cerrarModalVer" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">ID:</label>
                                <div><span class="badge bg-primary fs-6 px-3 py-2">INF-{{ $selectedInforme->id }}</span></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Mes:</label>
                                <div><span class="badge bg-info fs-6 px-3 py-2">{{ $selectedInforme->mes }}</span></div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Proyecto:</label>
                                <h6 class="text-dark">{{ $selectedInforme->proyecto->titulo ?? 'Sin proyecto' }}</h6>
                            </div>
                        </div>
                        
                        @if($selectedInforme->informes_tecnicos)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Informes Técnicos:</label>
                                <p class="text-muted">{{ $selectedInforme->informes_tecnicos }}</p>
                            </div>
                        @endif

                        @if($selectedInforme->informes_financieros)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Informes Financieros:</label>
                                <p class="text-muted">{{ $selectedInforme->informes_financieros }}</p>
                            </div>
                        @endif

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Responsable:</label>
                                <div>{{ $selectedInforme->responsable ?? 'No asignado' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Gasto:</label>
                                <div>{{ $selectedInforme->gasto ? 'S/. ' . number_format($selectedInforme->gasto, 2) : 'No especificado' }}</div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Estado:</label>
                                <div>
                                    <span class="badge {{ $selectedInforme->estado === 'Listo' ? 'bg-success' : ($selectedInforme->estado === 'Borrador' ? 'bg-warning' : 'bg-info') }} fs-6 px-3 py-2">
                                        {{ $selectedInforme->estado }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Fecha del Informe:</label>
                                <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedInforme->fecha_informe ? Carbon::parse($selectedInforme->fecha_informe)->format('d/m/Y') : 'N/A' }}</span></div>
                            </div>
                        </div>

                        @if($selectedInforme->enlace_drive_principal)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Documento Principal:</label>
                                <div>
                                    <a href="{{ asset('storage/' . $selectedInforme->enlace_drive_principal) }}" 
                                       target="_blank" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-download me-1"></i> Descargar Documento
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($selectedInforme->documentos_anexos)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Documentos Anexos:</label>
                                <div>
                                    @foreach(explode(',', $selectedInforme->documentos_anexos) as $anexo)
                                        <a href="{{ asset('storage/' . $anexo) }}" 
                                           target="_blank" 
                                           class="btn btn-outline-secondary btn-sm me-2 mb-2">
                                            <i class="fas fa-paperclip me-1"></i> {{ basename($anexo) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($selectedInforme->comentarios)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Comentarios:</label>
                                <p class="text-muted">{{ $selectedInforme->comentarios }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalVer" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cerrar
                        </button>
                        <button wire:click="editarInforme({{ $selectedInforme->id }})" class="btn-save">
                            <i class="fas fa-edit me-2"></i> Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL VER PDF ===== -->
    @if($showPdfModal && $selectedInforme && $selectedInforme->enlace_drive_principal)
        <div class="modal fade show d-block livewire-modal-overlay" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-file-pdf"></i>
                            Visualizar Documento Principal
                        </h5>
                        <button wire:click="cerrarModalVer" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <iframe 
                            src="{{ asset('storage/' . $selectedInforme->enlace_drive_principal) }}" 
                            width="100%" 
                            height="600px" 
                            style="border: none;"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalVer" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL CONFIRMAR ELIMINAR ===== -->
    @if($showDeleteModal && $selectedInforme)
        <div class="modal fade show d-block livewire-modal-overlay" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle"></i>
                            Confirmar Eliminación
                        </h5>
                        <button wire:click="cerrarModalEliminar" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-trash-alt text-danger" style="font-size: 4rem; opacity: 0.7;"></i>
                        </div>
                        <h5 class="mb-3 text-dark">¿Eliminar este informe?</h5>
                        <p class="text-muted mb-0">
                            Esta acción no se puede deshacer. El registro será eliminado permanentemente.<br>
                            <span class="fw-bold">{{ $selectedInforme->mes ?? 'Sin mes' }} - {{ $selectedInforme->proyecto->titulo ?? 'Sin proyecto' }}</span>
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEliminar" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="eliminarInforme" class="btn-save bg-danger">
                            <i class="fas fa-trash me-2"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('error', message => {
                const flashMessages = document.getElementById('flash-messages');
                const alert = document.createElement('div');
                alert.className = 'alert alert-danger alert-dismissible fade show';
                alert.role = 'alert';
                alert.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                flashMessages.appendChild(alert);
                setTimeout(() => alert.remove(), 5000);
            });
        });
    </script>
@endpush