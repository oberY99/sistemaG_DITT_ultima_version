{{-- COMPONENTE LIVEWIRE MODERNO (IGUAL A INNOVACIÓN) --}}
<div>
  {{-- Controles superiores con estadísticas al mismo nivel --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-people-group text-primary"></i> Proyectos</h1>
      <p class="text-muted mb-0">Gestión de proyectos de innovación</p>
    </div>
    <div class="search-section-solo search-section">
      <div class="search-container">
        <i class="bi bi-search search-icon"></i>
        <input type="text" class="search-input" placeholder="Buscar por título, código, objetivo, nombre comercial o descripción..." wire:model.live="search" />
      </div>
      <a href="{{ route('proyectos.create') }}" class="btn-register" style="display:flex;align-items:center;gap:6px;">
        <i class="bi bi-plus-lg"></i>
        <span>Nuevo Proyecto</span>
      </a>
    </div>
  </div>

  {{-- KPIs --}}
  <div class="row g-3 mb-3">
    <div class="col-md-3">
      <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#eef2ff;color:#3b82f6"><i class="fas fa-diagram-project"></i></div>
        <div>
          <div class="fw-bold">{{ $total ?? ($proyectos->total() ?? 0) }}</div>
          <div class="text-muted small">Total proyectos</div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e0f2fe;color:#0284c7"><i class="fas fa-check-circle"></i></div>
        <div>
          <div class="fw-bold">{{ ($kpiActivos ?? 0) }}</div>
          <div class="text-muted small">Activos</div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fff7ed;color:#f59e0b"><i class="fas fa-hourglass-half"></i></div>
        <div>
          <div class="fw-bold">{{ ($kpiEnProceso ?? 0) }}</div>
          <div class="text-muted small">En proceso</div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm">
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#dcfce7;color:#16a34a"><i class="fas fa-flag-checkered"></i></div>
        <div>
          <div class="fw-bold">{{ ($kpiFinalizados ?? 0) }}</div>
          <div class="text-muted small">Finalizados</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Filtros --}}
  <div class="card mb-3">
    <div class="card-body">
      <div class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label">Estado</label>
          <select class="form-select" wire:model.live="filtroEstado">
            <option value="">Todos</option>
            @foreach(\App\Models\EstadoProyecto::orderBy('nombre')->get() as $ep)
              <option value="{{ $ep->id_estado_proyecto }}">{{ $ep->nombre }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Escuela</label>
          <select class="form-select" wire:model.live="filtroEscuela">
            <option value="">Todas</option>
            @foreach(\App\Models\Escuela::where('activo', true)->orderBy('nombre')->get() as $e)
              <option value="{{ $e->id_escuela }}">{{ $e->nombre }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Tipo</label>
          <select class="form-select" wire:model.live="filtroTipo">
            <option value="">Todos</option>
            @foreach(\App\Models\TipoProyecto::orderBy('nombre')->get() as $t)
              <option value="{{ $t->id_tipo_proyecto }}">{{ $t->nombre }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Desde</label>
          <input type="date" class="form-control" wire:model.live="filtroDesde" />
        </div>
        <div class="col-md-2">
          <label class="form-label">Hasta</label>
          <input type="date" class="form-control" wire:model.live="filtroHasta" />
        </div>
        <div class="col-md-2">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" id="soloAct" wire:model.live="soloActivos">
            <label class="form-check-label" for="soloAct">Solo activos</label>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Tabla de proyectos con mejor diseño --}}
  <div class="table-section">
  <div class="table-responsive">
    <table class="table table-hover" width="100%">
      <thead class="table-light">
        <tr>
          <th>
            <a href="#" wire:click.prevent="sortBy('codigo')">
              <span>Código</span>
              @if($sortField === 'codigo')
                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
              @else
                <i class="fas fa-sort text-muted"></i>
              @endif
            </a>
          </th>
          <th>
            <a href="#" wire:click.prevent="sortBy('titulo')">
              <span>Título del Proyecto</span>
              @if($sortField === 'titulo')
                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
              @else
                <i class="fas fa-sort text-muted"></i>
              @endif
            </a>
          </th>
          <th>Nombre Comercial</th>
          <th>
            <a href="#" wire:click.prevent="sortBy('fecha_inicio')">
              <span>Fecha Inicio</span>
              @if($sortField === 'fecha_inicio')
                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
              @else
                <i class="fas fa-sort text-muted"></i>
              @endif
            </a>
          </th>
          {{-- <th>Unidad</th> --}}
          <th>Estado</th>
          <th>
            <a href="#" wire:click.prevent="sortBy('presupuesto')">
              <span>Presupuesto</span>
              @if($sortField === 'presupuesto')
                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
              @else
                <i class="fas fa-sort text-muted"></i>
              @endif
            </a>
          </th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($proyectos as $proyecto)
          <tr wire:key="proyecto-{{ $proyecto->id_proyecto }}">
            <td>
              <span class="badge bg-primary">{{ $proyecto->codigo ?? 'N/A' }}</span>
            </td>
            <td>
              <div>
                <div class="fw-bold text-dark mb-2" style="font-size: 1.05rem; line-height: 1.4;">{{ Str::limit($proyecto->titulo ?? 'Sin título', 55) }}</div>
                @if($proyecto->objetivo)
                  <div class="text-muted small" style="line-height: 1.4;"><i class="fas fa-bullseye text-secondary me-1"></i> {{ Str::limit($proyecto->objetivo, 90) }}</div>
                @elseif($proyecto->descripcion)
                  <div class="text-muted small" style="line-height: 1.4;">{{ Str::limit($proyecto->descripcion, 90) }}</div>
                @endif
              </div>
            </td>
            <td>
              @if($proyecto->nombre_comercial)
                <span class="badge bg-info">{{ Str::limit($proyecto->nombre_comercial, 25) }}</span>
              @else
                <span class="text-muted">-</span>
              @endif
            </td>
            <td>{{ $proyecto->fecha_inicio ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') : 'N/A' }}</td>
            {{-- <td>
              @php $unidad = optional($proyecto->fase)->nombre; @endphp
              @if($unidad)
                <span class="badge bg-primary">{{ Str::limit($unidad, 28) }}</span>
              @else
                <span class="text-muted">-</span>
              @endif
            </td>*/
            --}}
            <td>
              @if($proyecto->estadoProyecto)
                <span class="badge bg-success">{{ Str::limit($proyecto->estadoProyecto->nombre, 15) }}</span>
              @else
                <span class="badge bg-warning">Sin estado</span>
              @endif
            </td>
            <td>
              @if($proyecto->presupuesto)
                <span class="badge bg-success">S/ {{ number_format($proyecto->presupuesto, 2) }}</span>
              @else
                <span class="text-muted">N/A</span>
              @endif
            </td>
            <td class="text-center">
              <div class="btn-group btn-group-sm" role="group">
                <a type="button" class="btn btn-outline-primary" href="{{ route('proyectos.show', $proyecto->id_proyecto) }}" title="Gestionar"><i class="bi bi-gear"></i></a>
                <a type="button" class="btn btn-outline-warning" href="{{ route('proyectos.edit', $proyecto->id_proyecto) }}" title="Editar"><i class="bi bi-pencil"></i></a>
                <button type="button" class="btn btn-danger" wire:click="confirmarEliminacionPermanente({{ $proyecto->id_proyecto }})" title="Eliminación permanente en cascada"><i class="bi bi-trash"></i></button>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8">
              <div class="empty-state">
                @if($search)
                  <span>No se encontraron proyectos para "{{ $search }}"</span>
                @else
                  <span>No hay proyectos registrados.</span>
                @endif
              </div>
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Paginación --}}
  @if($proyectos->hasPages())
    <div class="pagination-section">
      <div class="pagination-info"><i class="fas fa-info-circle me-2"></i> Mostrando {{ $proyectos->firstItem() ?? 0 }} al {{ $proyectos->lastItem() ?? 0 }} de {{ $proyectos->total() }} proyectos</div>
      <div>{{ $proyectos->links() }}</div>
    </div>
  @endif

  {{-- Modales existentes abajo se mantienen --}}

  {{-- MODAL DE CONFIRMACIÓN DE ELIMINACIÓN --}}
  @if($showDeleteModal && $selectedProyecto)
    <div class="livewire-modal-overlay">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">
              <i class="fas fa-trash-alt"></i> Confirmar Eliminación
            </h5>
            <button type="button" class="btn-close-custom" wire:click="cerrarModalEliminar"><i class="fas fa-times"></i></button>
          </div>
          <div class="modal-body text-center">
            <div class="mb-4">
              <i class="fas fa-trash-alt text-danger" style="font-size: 4rem; opacity: 0.7;"></i>
            </div>
            <h5 class="mb-3 text-dark">¿Eliminar este proyecto?</h5>
            <p class="text-muted mb-0">
              Esta acción no se puede deshacer. El proyecto será eliminado permanentemente.<br>
              <span class="fw-bold">{{ $selectedProyecto->titulo }}</span>
            </p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn-custom btn-secondary-custom" wire:click="cerrarModalEliminar">
              <i class="fas fa-times me-2"></i> Cancelar
            </button>
            <button type="button" class="btn-custom btn-danger" wire:click="eliminarProyecto">
              <i class="fas fa-trash me-2"></i> Eliminar
            </button>
          </div>
        </div>
      </div>
    </div>
  @endif

  {{-- MODALES --}}
  {{-- Modal de confirmación para eliminación permanente --}}
@if($showDeletePermanentModal)
    <div class="livewire-modal-overlay">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle"></i> Eliminación permanente
                    </h5>
                </div>
                <div class="modal-body">
                    <p>
                        ¿Estás seguro de que deseas <b>eliminar permanentemente</b> este proyecto y <b>TODAS</b> sus relaciones? <br>
                        <span class="text-danger">Esta acción no se puede deshacer.</span>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="$set('showDeletePermanentModal', false)">Cancelar</button>
                    <button type="button" class="btn btn-danger" wire:click="eliminarProyectoPermanentemente">Eliminar definitivo</button>
                </div>
            </div>
        </div>
    </div>
@endif

@if($showViewModal && $selectedProyecto)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye"></i>
                            Detalles del Proyecto
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalVer"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        {{-- Aquí puedes replicar la estructura de detalles de innovación --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Código del Proyecto</label>
                                    <div class="mt-1">
                                        <span class="badge bg-primary fs-6 px-3 py-2">{{ $selectedProyecto->codigo }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Estado</label>
                                    <div class="mt-1">
                                        @if($selectedProyecto->estadoProyecto)
                                            <span class="badge bg-success fs-6 px-3 py-2">
                                                {{ $selectedProyecto->estadoProyecto->nombre }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning fs-6 px-3 py-2">Sin estado</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Unidad</label>
                                    <div class="mt-1">
                                        <span class="badge bg-primary fs-6 px-3 py-2">{{ optional($selectedProyecto->fase)->nombre ?? '—' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Título del Proyecto</label>
                            <div class="mt-2">
                                <h5 class="text-dark fw-bold">{{ $selectedProyecto->titulo }}</h5>
                            </div>
                        </div>
                        @if($selectedProyecto->nombre_comercial)
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Nombre Comercial</label>
                                <div class="mt-2">
                                    <span class="badge bg-success fs-6 px-3 py-2">{{ $selectedProyecto->nombre_comercial }}</span>
                                </div>
                            </div>
                        @endif
                        @if($selectedProyecto->descripcion)
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Descripción</label>
                                <div class="mt-2">
                                    <span class="text-muted">{{ $selectedProyecto->descripcion }}</span>
                                </div>
                            </div>
                        @endif
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Escuelas</label>
                            <div class="mt-2">
                                @php $nombresEsc = $selectedProyecto->escuelas?->pluck('nombre')->filter()->values() ?? collect(); @endphp
                                <span class="text-muted">{{ $nombresEsc->isNotEmpty() ? $nombresEsc->implode(', ') : (optional($selectedProyecto->escuela)->nombre ?? '—') }}</span>
                            </div>
                        </div>
                        <div class="row">
                            @if($selectedProyecto->escuela)
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Escuela</label>
                                    <div class="mt-2">
                                        <span class="badge bg-info fs-6 px-3 py-2">{{ $selectedProyecto->escuela->abreviatura ?? $selectedProyecto->escuela->nombre }}</span>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Fecha de Inicio</label>
                                <div class="mt-2">
                                    <span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedProyecto->fecha_inicio ? \Carbon\Carbon::parse($selectedProyecto->fecha_inicio)->format('d/m/Y') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-secondary-custom" wire:click="cerrarModalVer">
                            <i class="fas fa-times me-2"></i>
                            Cerrar
                        </button>
                        <button type="button" class="btn-custom btn-primary-custom" wire:click="editarProyecto({{ $selectedProyecto->id_proyecto }})">
                            <i class="fas fa-edit me-2"></i>
                            Editar Proyecto
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- MODAL PARA CREAR --}}
    @if($showCreateModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus"></i> Nuevo Proyecto</h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalCrear"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('proyecto.store') }}">
                            @csrf
                            <input type="hidden" name="modo_simple" value="1">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label">Título *</label>
                                    <input type="text" name="titulo" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Escuela *</label>
                                    <select name="id_escuela" class="form-select" required>
                                        @foreach(\App\Models\Escuela::where('activo', true)->orderBy('nombre')->get() as $e)
                                            <option value="{{ $e->id_escuela }}">{{ $e->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre comercial</label>
                                    <input type="text" name="nombre_comercial" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha inicio *</label>
                                    <input type="date" name="fecha_inicio" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha fin</label>
                                    <input type="date" name="fecha_fin" class="form-control">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea name="descripcion" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Presupuesto (S/.)</label>
                                    <input type="number" step="0.01" min="0" name="presupuesto" class="form-control">
                                </div>
                            </div>
                            <div class="mt-4 d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" wire:click="cerrarModalCrear">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- MODAL PARA EDITAR --}}
    @if($showEditModal && $selectedProyecto)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-edit"></i> Editar Proyecto</h5>
                        <button type="button" class="btn-close-custom" wire:click="cerrarModalEditar"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('proyectos.update', $selectedProyecto->id_proyecto) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="modo_simple" value="1">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label">Título *</label>
                                    <input type="text" name="titulo" class="form-control" value="{{ $selectedProyecto->titulo }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Escuela *</label>
                                    <select name="id_escuela" class="form-select" required>
                                        @foreach(\App\Models\Escuela::where('activo', true)->orderBy('nombre')->get() as $e)
                                            <option value="{{ $e->id_escuela }}" @selected($selectedProyecto->id_escuela == $e->id_escuela)>{{ $e->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre comercial</label>
                                    <input type="text" name="nombre_comercial" class="form-control" value="{{ $selectedProyecto->nombre_comercial }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha inicio *</label>
                                    <input type="date" name="fecha_inicio" class="form-control" value="{{ optional($selectedProyecto->fecha_inicio)->format('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha fin</label>
                                    <input type="date" name="fecha_fin" class="form-control" value="{{ optional($selectedProyecto->fecha_fin)->format('Y-m-d') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea name="descripcion" class="form-control" rows="3">{{ $selectedProyecto->descripcion }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Presupuesto (S/.)</label>
                                    <input type="number" step="0.01" min="0" name="presupuesto" class="form-control" value="{{ $selectedProyecto->presupuesto }}">
                                </div>
                            </div>
                            <div class="mt-4 d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" wire:click="cerrarModalEditar">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Actualizar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Scripts para el componente --}}
@script
<script>
    // Escuchar el evento de limpieza de búsqueda
    $wire.on('search-cleared', () => {
        const searchInput = document.querySelector('input[wire\:model^="search"]');
        if (searchInput) {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input', { bubbles: true }));
        }
    });

    $wire.on('mostrar-alerta', (data) => {
        const evento = data[0];

        // Configuración de iconos y colores
        const config = {
            success: {
                icon: 'success',
                title: '¡Éxito!',
                background: 'linear-gradient(135deg, #10b981, #059669)',
                color: 'white'
            },
            error: {
                icon: 'error',
                title: 'Error',
                background: 'linear-gradient(135deg, #ef4444, #dc2626)',
                color: 'white'
            },
            info: {
                icon: 'info',
                title: 'Información',
                background: 'linear-gradient(135deg, #06b6d4, #0891b2)',
                color: 'white'
            }
        };

        const eventConfig = config[evento.tipo] || config.info;

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: eventConfig.icon,
                title: eventConfig.title,
                text: evento.mensaje,
                toast: true,
                position: 'top-end',
                timer: 4000,
                showConfirmButton: false,
                timerProgressBar: true,
                background: eventConfig.background,
                color: eventConfig.color,
                customClass: {
                    popup: 'border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.2);',
                    title: 'font-weight: 700;',
                    timerProgressBar: 'background: rgba(255,255,255,0.3);'
                }
            });
        } else {
            // Fallback mejorado si SweetAlert no está disponible
            const notification = document.createElement('div');
            notification.className = 'alert alert-' + (evento.tipo === 'success' ? 'success' : evento.tipo === 'error' ? 'danger' : 'info');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                max-width: 300px;
                border-radius: 12px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.2);
                animation: slideInRight 0.3s ease-out;
            `;
            notification.innerHTML = `
                <strong>${eventConfig.title}</strong><br>
                ${evento.mensaje}
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }, 4000);
        }
    });

    // Manejo de modales mejorado
    $wire.on('modal-opened', () => {
        document.body.style.overflow = 'hidden';
        document.body.style.paddingRight = '15px'; // Compensar scrollbar
    });

    $wire.on('modal-closed', () => {
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    });

    // Animaciones CSS adicionales
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
</script>
@endscript

