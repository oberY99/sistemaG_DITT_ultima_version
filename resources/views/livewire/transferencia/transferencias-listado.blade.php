<div>
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-exchange-alt text-primary me-2"></i>
                Transferencias Tecnológicas
            </h4>
            <p class="text-muted mb-0">Gestión de procesos de transferencia de tecnología y conocimiento</p>
        </div>
        <button type="button" class="btn btn-primary" wire:click="nuevaTransferencia">
            <i class="fas fa-plus me-2"></i>Nueva Transferencia
        </button>
    </div>

    {{-- Filtros --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Buscar</label>
                    <input type="text" class="form-control" wire:model.live="buscar" 
                           placeholder="Buscar por título, descripción o investigador...">
                </div>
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
            </div>
            <div class="row mt-3">
                <div class="col-md-2">
                    <label class="form-label">Sector</label>
                    <select class="form-select" wire:model.live="filtroSector">
                        <option value="">Todos</option>
                        @foreach($sectores as $sector)
                            <option value="{{ $sector->id_sector }}">{{ $sector->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-10 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary" wire:click="limpiarFiltros">
                        <i class="fas fa-times me-1"></i>Limpiar Filtros
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de transferencias --}}
    <div class="card">
        <div class="card-body">
            @if($transferencias->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Título</th>
                                <th>Investigador Principal</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Modalidad</th>
                                <th>TRL</th>
                                <th>Fechas</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transferencias as $transferencia)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $transferencia->titulo }}</div>
                                        <small class="text-muted">
                                            {{ Str::limit($transferencia->descripcion, 80) }}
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
                                        @endif
                                        @if($transferencia->sectorAplicacion)
                                            <div class="mt-1">
                                                <small class="text-muted">
                                                    {{ $transferencia->sectorAplicacion->nombre }}
                                                </small>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $transferencia->estado_badge }}">
                                            {{ $transferencia->estado }}
                                        </span>
                                        @if($transferencia->progreso_porcentaje > 0)
                                            <div class="progress mt-1" style="height: 4px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: {{ $transferencia->progreso_porcentaje }}%">
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $transferencia->modalidad_badge }}">
                                            {{ $transferencia->modalidad }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-primary me-2">TRL {{ $transferencia->nivel_trl }}</span>
                                            @if($transferencia->nivelTrlActual)
                                                <i class="fas fa-info-circle text-muted" 
                                                   title="{{ $transferencia->nivelTrlActual->descripcion }}"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><strong>Inicio:</strong> {{ $transferencia->fecha_inicio?->format('d/m/Y') }}</div>
                                            @if($transferencia->fecha_fin)
                                                <div><strong>Fin:</strong> {{ $transferencia->fecha_fin->format('d/m/Y') }}</div>
                                            @endif
                                            @if($transferencia->duracion_meses)
                                                <div class="text-muted">{{ $transferencia->duracion_meses }} meses</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    wire:click="editarTransferencia({{ $transferencia->id_transferencia }})"
                                                    title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                    wire:click="confirmarEliminacion({{ $transferencia->id_transferencia }})"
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

                {{-- Paginación --}}
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $transferencias->firstItem() }} a {{ $transferencias->lastItem() }} 
                        de {{ $transferencias->total() }} resultados
                    </div>
                    {{ $transferencias->links() }}
                </div>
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
    </div>

    {{-- Modal de formulario --}}
    @if($mostrarModal)
        <div class="modal fade show" style="display: block;" tabindex="-1">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-exchange-alt me-2"></i>
                            {{ $editando ? 'Editar' : 'Nueva' }} Transferencia Tecnológica
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModal"></button>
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
                                <div class="col-md-4">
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
                                <div class="col-md-4">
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
                                <div class="col-md-4">
                                    <label class="form-label">Proyecto Asociado</label>
                                    <select class="form-select @error('id_proyecto') is-invalid @enderror" 
                                            wire:model="id_proyecto">
                                        <option value="">Sin proyecto asociado</option>
                                        @foreach($proyectos as $proyecto)
                                            <option value="{{ $proyecto->id }}">{{ $proyecto->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_proyecto') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                                        @foreach($nivelesTrl as $nivel)
                                            <option value="{{ $nivel->nivel }}">
                                                TRL {{ $nivel->nivel }} - {{ $nivel->nombre }}
                                            </option>
                                        @endforeach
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
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModal">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </button>
                        <button type="button" class="btn btn-primary" wire:click="guardar">
                            <i class="fas fa-save me-2"></i>
                            {{ $editando ? 'Actualizar' : 'Guardar' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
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
