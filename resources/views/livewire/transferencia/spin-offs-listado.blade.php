<div>
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-rocket text-success me-2"></i>
                Spin-offs y Startups
            </h4>
            <p class="text-muted mb-0">Gestión de empresas derivadas de la investigación universitaria</p>
        </div>
        <button type="button" class="btn btn-register" wire:click="nuevoSpinOff">
            <i class="fas fa-plus me-2"></i>Nuevo Spin-off
        </button>
    </div>

    {{-- Filtros --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Buscar</label>
                    <input type="text" class="form-control" wire:model.live="buscar" 
                           placeholder="Buscar por empresa, RUC, sector o emprendedor...">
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
                    <label class="form-label">Tipo</label>
                    <select class="form-select" wire:model.live="filtroTipoEmpresa">
                        <option value="">Todos</option>
                        @foreach($tiposEmpresa as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Participación UNHEVAL</label>
                    <select class="form-select" wire:model.live="filtroParticipacionUniversidad">
                        <option value="">Todas</option>
                        @foreach($participacionOptions as $opcion)
                            <option value="{{ $opcion }}">{{ $opcion }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary" wire:click="limpiarFiltros">
                        <i class="fas fa-times me-1"></i>Limpiar Filtros
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de spin-offs --}}
    <div class="card">
        <div class="card-body">
            @if($spinoffs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Empresa</th>
                                <th>Emprendedor Líder</th>
                                <th>Tipo/Sector</th>
                                <th>Estado</th>
                                <th>Participación UNHEVAL</th>
                                <th>Información Financiera</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($spinoffs as $spinoff)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $spinoff->nombre_empresa }}</div>
                                        @if($spinoff->razon_social && $spinoff->razon_social !== $spinoff->nombre_empresa)
                                            <div class="small text-muted">{{ $spinoff->razon_social }}</div>
                                        @endif
                                        @if($spinoff->ruc)
                                            <div class="small">
                                                <span class="badge bg-light text-dark">RUC: {{ $spinoff->ruc }}</span>
                                            </div>
                                        @endif
                                        @if($spinoff->transferencia)
                                            <div class="mt-1">
                                                <span class="badge bg-info">
                                                    <i class="fas fa-link me-1"></i>
                                                    {{ Str::limit($spinoff->transferencia->titulo, 30) }}
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($spinoff->emprendedorLider)
                                            <div class="fw-bold">
                                                {{ $spinoff->emprendedorLider->nombres }} 
                                                {{ $spinoff->emprendedorLider->apellidos }}
                                            </div>
                                            @if($spinoff->emprendedorLider->email)
                                                <small class="text-muted">{{ $spinoff->emprendedorLider->email }}</small>
                                            @endif
                                        @else
                                            <span class="text-muted">No asignado</span>
                                        @endif
                                        @if($spinoff->telefono)
                                            <div class="small">
                                                <i class="fas fa-phone me-1"></i>{{ $spinoff->telefono }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $spinoff->tipo_empresa === 'Spin-off' ? 'success' : 'primary' }}">
                                            {{ $spinoff->tipo_empresa }}
                                        </span>
                                        <div class="small text-muted mt-1">{{ $spinoff->sector_economico }}</div>
                                        @if($spinoff->fecha_constitucion)
                                            <div class="small text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $spinoff->fecha_constitucion->format('d/m/Y') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $estadoBadge = match($spinoff->estado) {
                                                'En Formación' => 'warning',
                                                'Constituida' => 'info',
                                                'Operativa' => 'success',
                                                'Inactiva' => 'secondary',
                                                'Disuelta' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $estadoBadge }}">
                                            {{ $spinoff->estado }}
                                        </span>
                                        @if($spinoff->numero_empleados > 0)
                                            <div class="small text-muted mt-1">
                                                <i class="fas fa-users me-1"></i>
                                                {{ $spinoff->numero_empleados }} empleados
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $spinoff->participacion_universidad === 'Sí' ? 'success' : 'secondary' }}">
                                            {{ $spinoff->participacion_universidad }}
                                        </span>
                                        @if($spinoff->participacion_universidad === 'Sí' && $spinoff->porcentaje_participacion)
                                            <div class="small text-muted mt-1">
                                                {{ $spinoff->porcentaje_participacion }}% participación
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($spinoff->capital_inicial)
                                            <div class="small">
                                                <strong>Capital:</strong> S/ {{ number_format($spinoff->capital_inicial, 2) }}
                                            </div>
                                        @endif
                                        @if($spinoff->ingresos_anuales)
                                            <div class="small">
                                                <strong>Ingresos:</strong> S/ {{ number_format($spinoff->ingresos_anuales, 2) }}
                                            </div>
                                        @endif
                                        @if($spinoff->email)
                                            <div class="small">
                                                <i class="fas fa-envelope me-1"></i>
                                                <a href="mailto:{{ $spinoff->email }}" class="text-decoration-none">
                                                    {{ $spinoff->email }}
                                                </a>
                                            </div>
                                        @endif
                                        @if($spinoff->sitio_web)
                                            <div class="small">
                                                <i class="fas fa-globe me-1"></i>
                                                <a href="{{ $spinoff->sitio_web }}" target="_blank" class="text-decoration-none">
                                                    Sitio Web
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-warning" 
                                                    wire:click="editarSpinOff({{ $spinoff->id_spinoff }})"
                                                    title="Editar"><i class="bi bi-pencil"></i></button>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    wire:click="confirmarEliminacion({{ $spinoff->id_spinoff }})"
                                                    title="Eliminar"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">Mostrando {{ $spinoffs->firstItem() }} a {{ $spinoffs->lastItem() }} de {{ $spinoffs->total() }} resultados</div>
                    <div class="pagination-modern">
                        @if($spinoffs->onFirstPage())
                            <span class="nav" aria-disabled="true">«</span>
                        @else
                            <a class="nav" wire:click.prevent="gotoPage({{ $spinoffs->currentPage()-1 }})" href="#">«</a>
                        @endif
                        @foreach ($spinoffs->getUrlRange(1, $spinoffs->lastPage()) as $page => $url)
                            @if ($page == $spinoffs->currentPage())
                                <span class="page is-active">{{ $page }}</span>
                            @elseif($page === 1 || $page === $spinoffs->lastPage() || abs($page - $spinoffs->currentPage()) <= 1)
                                <a class="page" wire:click.prevent="gotoPage({{ $page }})" href="#">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if($spinoffs->hasMorePages())
                            <a class="nav" wire:click.prevent="gotoPage({{ $spinoffs->currentPage()+1 }})" href="#">»</a>
                        @else
                            <span class="nav" aria-disabled="true">»</span>
                        @endif
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-rocket fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No se encontraron spin-offs</h5>
                    <p class="text-muted">
                        @if($buscar || $filtroEstado || $filtroTipoEmpresa || $filtroParticipacionUniversidad)
                            Intenta ajustar los filtros de búsqueda.
                        @else
                            Comienza creando un nuevo spin-off o startup.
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
                            <i class="fas fa-rocket me-2"></i>
                            {{ $editando ? 'Editar' : 'Nuevo' }} Spin-off/Startup
                        </h5>
                        <button type="button" class="btn-close" wire:click="cerrarModal"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="guardar">
                            {{-- Información de la Empresa --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-building me-2"></i>Información de la Empresa
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre de la Empresa <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nombre_empresa') is-invalid @enderror" 
                                           wire:model="nombre_empresa" placeholder="Nombre comercial de la empresa">
                                    @error('nombre_empresa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Razón Social</label>
                                    <input type="text" class="form-control @error('razon_social') is-invalid @enderror" 
                                           wire:model="razon_social" placeholder="Razón social (si es diferente)">
                                    @error('razon_social') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">RUC</label>
                                    <input type="text" class="form-control @error('ruc') is-invalid @enderror" 
                                           wire:model="ruc" placeholder="20123456789" maxlength="11">
                                    @error('ruc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tipo de Empresa <span class="text-danger">*</span></label>
                                    <select class="form-select @error('tipo_empresa') is-invalid @enderror" 
                                            wire:model="tipo_empresa">
                                        @foreach($tiposEmpresa as $tipo)
                                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                                        @endforeach
                                    </select>
                                    @error('tipo_empresa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Sector Económico <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('sector_economico') is-invalid @enderror" 
                                           wire:model="sector_economico" placeholder="Ej: Tecnología, Salud, Agricultura">
                                    @error('sector_economico') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción del Negocio <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('descripcion_negocio') is-invalid @enderror" 
                                              wire:model="descripcion_negocio" rows="3" 
                                              placeholder="Descripción detallada del modelo de negocio"></textarea>
                                    @error('descripcion_negocio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Información del Emprendedor y Transferencia --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-user-tie me-2"></i>Emprendedor y Transferencia
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Emprendedor Líder <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_emprendedor_lider') is-invalid @enderror" 
                                            wire:model="id_emprendedor_lider">
                                        <option value="">Seleccionar emprendedor...</option>
                                        @foreach($emprendedores as $emprendedor)
                                            <option value="{{ $emprendedor->id_persona }}">
                                                {{ $emprendedor->apellidos }}, {{ $emprendedor->nombres }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_emprendedor_lider') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Transferencia Tecnológica Asociada</label>
                                    <select class="form-select @error('id_transferencia') is-invalid @enderror" 
                                            wire:model="id_transferencia">
                                        <option value="">Sin transferencia asociada</option>
                                        @foreach($transferencias as $transferencia)
                                            <option value="{{ $transferencia->id_transferencia }}">
                                                {{ $transferencia->titulo }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_transferencia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Participación Universitaria --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-university me-2"></i>Participación Universitaria
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Participación de UNHEVAL <span class="text-danger">*</span></label>
                                    <select class="form-select @error('participacion_universidad') is-invalid @enderror" 
                                            wire:model="participacion_universidad">
                                        @foreach($participacionOptions as $opcion)
                                            <option value="{{ $opcion }}">{{ $opcion }}</option>
                                        @endforeach
                                    </select>
                                    @error('participacion_universidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Porcentaje de Participación (%)</label>
                                    <input type="number" class="form-control @error('porcentaje_participacion') is-invalid @enderror" 
                                           wire:model="porcentaje_participacion" min="0" max="100" step="0.01" 
                                           placeholder="0.00">
                                    @error('porcentaje_participacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Información Financiera y Operativa --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-chart-line me-2"></i>Información Financiera y Operativa
                                    </h6>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Fecha de Constitución</label>
                                    <input type="date" class="form-control @error('fecha_constitucion') is-invalid @enderror" 
                                           wire:model="fecha_constitucion">
                                    @error('fecha_constitucion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Capital Inicial (S/)</label>
                                    <input type="number" class="form-control @error('capital_inicial') is-invalid @enderror" 
                                           wire:model="capital_inicial" step="0.01" min="0" placeholder="0.00">
                                    @error('capital_inicial') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Estado <span class="text-danger">*</span></label>
                                    <select class="form-select @error('estado') is-invalid @enderror" 
                                            wire:model="estado">
                                        @foreach($estadosDisponibles as $estado)
                                            <option value="{{ $estado }}">{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                    @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Número de Empleados</label>
                                    <input type="number" class="form-control @error('numero_empleados') is-invalid @enderror" 
                                           wire:model="numero_empleados" min="0" placeholder="0">
                                    @error('numero_empleados') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Ingresos Anuales (S/)</label>
                                    <input type="number" class="form-control @error('ingresos_anuales') is-invalid @enderror" 
                                           wire:model="ingresos_anuales" step="0.01" min="0" placeholder="0.00">
                                    @error('ingresos_anuales') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Información de Contacto --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-address-card me-2"></i>Información de Contacto
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Dirección</label>
                                    <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                              wire:model="direccion" rows="2" 
                                              placeholder="Dirección completa de la empresa"></textarea>
                                    @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Observaciones</label>
                                    <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                              wire:model="observaciones" rows="2" 
                                              placeholder="Observaciones adicionales"></textarea>
                                    @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                           wire:model="telefono" placeholder="+51 123 456 789">
                                    @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           wire:model="email" placeholder="contacto@empresa.com">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Sitio Web</label>
                                    <input type="url" class="form-control @error('sitio_web') is-invalid @enderror" 
                                           wire:model="sitio_web" placeholder="https://www.empresa.com">
                                    @error('sitio_web') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" wire:model="activo" id="activo">
                                        <label class="form-check-label" for="activo">
                                            Spin-off activo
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
                        <button type="button" class="btn btn-success" wire:click="guardar">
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
