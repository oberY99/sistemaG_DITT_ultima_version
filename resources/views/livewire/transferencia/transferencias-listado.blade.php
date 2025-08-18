<div>
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-share-alt text-primary"></i> Transferencia Tecnológica</h1>
            <p class="text-muted mb-0">Gestión de transferencias de tecnología y conocimiento</p>
        </div>
        <div class="search-section-solo search-section">
            <div class="search-container">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Buscar transferencias por título o investigador" wire:model.live="buscar" />
            </div>
            <button type="button" class="btn-register" wire:click="nuevaTransferencia" style="display:flex;align-items:center;gap:6px;">
                <i class="bi bi-plus-lg"></i>
                <span>Nueva Transferencia</span>
            </button>
        </div>
    </div>

    {{-- KPIs --}}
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
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fff7ed;color:#f59e0b"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiActivos }}</div>
                    <div class="text-muted small">Activos</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiInactivos }}</div>
                    <div class="text-muted small">Inactivos</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#f0fdf4;color:#16a34a"><i class="bi bi-arrow-repeat"></i></div>
                <div>
                    <div class="fw-bold">{{ $kpiConProyecto }}</div>
                    <div class="text-muted small">Con proyecto vinculado</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select class="form-select" wire:model.live="filtroEstado">
                        <option value="">Todos</option>
                        @foreach($estadosDisponibles as $estado)
                            <option value="{{ $estado }}">{{ $estado }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Modalidad</label>
                    <select class="form-select" wire:model.live="filtroModalidad">
                        <option value="">Todas</option>
                        @foreach($modalidadesDisponibles as $modalidad)
                            <option value="{{ $modalidad }}">{{ $modalidad }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipo</label>
                    <select class="form-select" wire:model.live="filtroTipoTransferencia">
                        <option value="">Todos</option>
                        @foreach($tiposTransferencia as $tipo)
                            <option value="{{ $tipo->id_tipo }}">{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Nivel TRL</label>
                    <select class="form-select" wire:model.live="filtroNivelTrl">
                        <option value="">Todos</option>
                        @foreach($nivelesTrl as $nivel)
                            <option value="{{ $nivel->nivel }}">TRL {{ $nivel->nivel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sector</label>
                    <select class="form-select" wire:model.live="filtroSector">
                        <option value="">Todos</option>
                        @foreach($sectores as $sector)
                            <option value="{{ $sector->id_sector }}">{{ $sector->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex flex-column">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" id="soloActivos" wire:model.live="soloActivos">
                            <label class="form-check-label" for="soloActivos">Solo activos</label>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" wire:click="limpiarFiltros">
                            <i class="bi bi-funnel"></i> Limpiar filtros
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de transferencias --}}
    <div class="table-section">
        <div class="table-responsive">
            @if($transferencias->count() > 0)
                <table class="table table-hover" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th>Título</th>
                            <th>Investigador Principal</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Modalidad</th>
                            <th>TRL</th>
                            <th>Fechas</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transferencias as $transferencia)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $transferencia->titulo }}</div>
                                    <small class="text-muted">
                                        {{ Str::limit($transferencia->resumen, 80) }}
                                    </small>
                                    @if($transferencia->proyecto)
                                        <div class="mt-1">
                                            <span class="badge bg-info">
                                                <i class="fas fa-project-diagram me-1"></i>
                                                {{ $transferencia->proyecto->nombre }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($transferencia->investigadorPrincipal)
                                        <div class="fw-bold">
                                            {{ $transferencia->investigadorPrincipal->nombres }} 
                                            {{ $transferencia->investigadorPrincipal->apellidos }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $transferencia->investigadorPrincipal->email }}
                                        </small>
                                    @else
                                        <span class="text-muted">No asignado</span>
                                    @endif
                                </td>
                                <td>
                                    @if($transferencia->tipoTransferencia)
                                        <span class="badge bg-secondary">
                                            {{ $transferencia->tipoTransferencia->nombre }}
                                        </span>
                                        <div class="mt-1">
                                            <small class="text-muted">
                                                {{ $transferencia->sectorAplicacion->nombre ?? 'Sin sector' }}
                                            </small>
                                        </div>
                                    @else
                                        <span class="text-muted">Sin tipo</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $transferencia->estado }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $transferencia->modalidad }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">TRL {{ $transferencia->nivel_trl }}</span>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><strong>Inicio:</strong> {{ $transferencia->fecha_inicio?->format('d/m/Y') }}</div>
                                        @if($transferencia->fecha_fin)
                                            <div><strong>Fin:</strong> {{ $transferencia->fecha_fin->format('d/m/Y') }}</div>
                                        @endif
                                        @if($transferencia->presupuesto)
                                            <div class="text-muted">S/ {{ number_format($transferencia->presupuesto, 2) }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                    <x-ui.action-buttons
                                            :editRoute="route('transferencia.tecnologica.edit', $transferencia->id)"
                                            :deleteId="$transferencia->id"
                                            :extraRoute="route('transferencia.tecnologica.show', $transferencia->id)"
                                            extraIcon="fas fa-eye"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No se encontraron transferencias tecnológicas</h5>
                    <p class="text-muted">
                        @if($buscar || $filtroEstado || $filtroModalidad || $filtroTipoTransferencia || $filtroSector || $filtroNivelTrl)
                            Intenta ajustar los filtros de búsqueda.
                        @else
                            Comienza creando una nueva transferencia tecnológica.
                        @endif
                    </p>
                </div>
            @endif
        </div>
        
        @if($transferencias->count() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">Mostrando {{ $transferencias->firstItem() }} a {{ $transferencias->lastItem() }} de {{ $transferencias->total() }}</div>
                {{ $transferencias->links() }}
            </div>
        @endif
    </div>

    {{-- Modal de formulario --}}
    @if($mostrarModal)
        <div class="livewire-modal-overlay" x-data x-transition.opacity>
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-exchange-alt me-2"></i>
                            {{ $editando ? 'Editar' : 'Nueva' }} Transferencia Tecnológica
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModal">✕</button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="guardar">
                            {{-- Información Básica --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-info-circle me-2"></i>Información Básica
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Título <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                                           wire:model="titulo" placeholder="Título de la transferencia">
                                    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Investigador Principal <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_investigador_principal') is-invalid @enderror" 
                                            wire:model="id_investigador_principal">
                                        <option value="">Seleccionar investigador...</option>
                                        @foreach($investigadores as $investigador)
                                            <option value="{{ $investigador->id_persona }}">
                                                {{ $investigador->apellidos }}, {{ $investigador->nombres }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_investigador_principal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Proyecto Asociado</label>
                                    <select class="form-select @error('id_proyecto') is-invalid @enderror" 
                                            wire:model="id_proyecto">
                                        <option value="">Sin proyecto asociado</option>
                                        @foreach($proyectos as $proyecto)
                                            <option value="{{ $proyecto->id_proyecto }}">{{ $proyecto->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_proyecto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo de Transferencia <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_tipo_transferencia') is-invalid @enderror" 
                                            wire:model="id_tipo_transferencia">
                                        <option value="">Seleccionar tipo...</option>
                                        @foreach($tiposTransferencia as $tipo)
                                            <option value="{{ $tipo->id_tipo }}">{{ $tipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_tipo_transferencia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Sector de Aplicación <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_sector_aplicacion') is-invalid @enderror" 
                                            wire:model="id_sector_aplicacion">
                                        <option value="">Seleccionar sector...</option>
                                        @foreach($sectores as $sector)
                                            <option value="{{ $sector->id_sector }}">{{ $sector->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_sector_aplicacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                              wire:model="descripcion" rows="3" 
                                              placeholder="Descripción detallada de la transferencia tecnológica"></textarea>
                                    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Detalles Técnicos --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-cogs me-2"></i>Detalles Técnicos
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Resumen Ejecutivo</label>
                                    <textarea class="form-control @error('resumen') is-invalid @enderror" 
                                              wire:model="resumen" rows="3" 
                                              placeholder="Resumen ejecutivo (máx. 1000 caracteres)"></textarea>
                                    @error('resumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Objetivos</label>
                                    <textarea class="form-control @error('objetivos') is-invalid @enderror" 
                                              wire:model="objetivos" rows="3" 
                                              placeholder="Objetivos de la transferencia"></textarea>
                                    @error('objetivos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Metodología</label>
                                    <textarea class="form-control @error('metodologia') is-invalid @enderror" 
                                              wire:model="metodologia" rows="3" 
                                              placeholder="Metodología a emplear"></textarea>
                                    @error('metodologia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Resultados Esperados</label>
                                    <textarea class="form-control @error('resultados_esperados') is-invalid @enderror" 
                                              wire:model="resultados_esperados" rows="3" 
                                              placeholder="Resultados esperados"></textarea>
                                    @error('resultados_esperados') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Impacto Esperado</label>
                                    <textarea class="form-control @error('impacto_esperado') is-invalid @enderror" 
                                              wire:model="impacto_esperado" rows="3" 
                                              placeholder="Impacto esperado de la transferencia"></textarea>
                                    @error('impacto_esperado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Palabras Clave</label>
                                    <input type="text" class="form-control" 
                                           wire:model="palabras_clave_input" 
                                           placeholder="Separar por comas (ej: innovación, tecnología, desarrollo)">
                                    <div class="form-text">Separar las palabras clave con comas</div>
                                </div>
                            </div>

                            {{-- Configuración y Estado --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-sliders-h me-2"></i>Configuración y Estado
                                    </h6>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Nivel TRL <span class="text-danger">*</span></label>
                                    <select class="form-select @error('nivel_trl') is-invalid @enderror" 
                                            wire:model="nivel_trl">
                                        @for($i = 1; $i <= 9; $i++)
                                            <option value="{{ $i }}">TRL {{ $i }}</option>
                                        @endfor
                                    </select>
                                    @error('nivel_trl') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Estado <span class="text-danger">*</span></label>
                                    <select class="form-select @error('estado') is-invalid @enderror" 
                                            wire:model="estado">
                                        @foreach($estadosDisponibles as $estado)
                                            <option value="{{ $estado }}">{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                    @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Modalidad <span class="text-danger">*</span></label>
                                    <select class="form-select @error('modalidad') is-invalid @enderror" 
                                            wire:model="modalidad">
                                        @foreach($modalidadesDisponibles as $modalidad)
                                            <option value="{{ $modalidad }}">{{ $modalidad }}</option>
                                        @endforeach
                                    </select>
                                    @error('modalidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Presupuesto (S/)</label>
                                    <input type="number" class="form-control @error('presupuesto') is-invalid @enderror" 
                                           wire:model="presupuesto" step="0.01" min="0" 
                                           placeholder="0.00">
                                    @error('presupuesto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Inicio <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                           wire:model="fecha_inicio">
                                    @error('fecha_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Fin</label>
                                    <input type="date" class="form-control @error('fecha_fin') is-invalid @enderror" 
                                           wire:model="fecha_fin">
                                    @error('fecha_fin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Observaciones</label>
                                    <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                              wire:model="observaciones" rows="3" 
                                              placeholder="Observaciones adicionales"></textarea>
                                    @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" wire:model="activo" id="activo">
                                        <label class="form-check-label" for="activo">
                                            Transferencia activa
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-cancel" wire:click="cerrarModal">Cancelar</button>
                        <button type="button" class="btn btn-save" wire:click="guardar" wire:loading.attr="disabled">
                            <span wire:loading.remove>{{ $editando ? 'Actualizar' : 'Guardar' }}</span>
                            <span wire:loading>
                                <i class="spinner-border spinner-border-sm me-2" role="status"></i>
                                Guardando...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Scripts para confirmación --}}
    @push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('confirmar-eliminacion', (data) => {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: data.mensaje,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.dispatch('confirmarEliminacion', { id: data.id });
                    }
                });
            });
        });
    </script>
    @endpush
</div>