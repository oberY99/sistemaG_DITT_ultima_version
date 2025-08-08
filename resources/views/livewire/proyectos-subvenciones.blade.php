@php
use Carbon\Carbon;
@endphp

<div>
    <style>
        /* Estilos para centrar modales perfectamente */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1050;
        }
        
        .modal-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            max-width: 90vw;
            max-height: 85vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        
        .modal-container.modal-xl {
            width: 800px;
        }
        
        .modal-container.modal-lg {
            width: 700px;
        }
        
        .modal-container.modal-md {
            width: 500px;
        }
        
        .modal-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }
        
        .modal-header-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }
        
        .modal-body-custom {
            padding: 1.5rem;
            overflow-y: auto;
            flex: 1;
        }
        
        .modal-footer-custom {
            padding: 1rem 1.5rem;
            border-top: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
            background-color: #f8f9fa;
        }
        
        .btn-close-custom {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background-color 0.2s ease;
            z-index: 1;
        }
        
        .btn-close-custom:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .btn-close-custom:focus {
            outline: none;
            background-color: rgba(255, 255, 255, 0.3);
        }

        /* Estilo para el estado vacío como en la imagen 2 */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 400px;
            text-align: center;
            color: #6c757d;
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            background-color: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .empty-state-icon i {
            font-size: 2.5rem;
            color: #adb5bd;
        }

        .empty-state h5 {
            color: #495057;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .empty-state p {
            color: #6c757d;
            margin-bottom: 0;
            font-size: 0.875rem;
        }

        /* Estilos adicionales para el layout */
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
        
        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            margin-right: 2px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .modal-container {
                width: 95vw !important;
                margin: 1rem;
                max-height: 90vh;
            }
            
            .modal-container.modal-xl,
            .modal-container.modal-lg,
            .modal-container.modal-md {
                width: 95vw !important;
            }
        }
        
        @media (max-width: 480px) {
            .modal-header-custom,
            .modal-header-danger {
                padding: 0.75rem 1rem;
            }
            
            .modal-body-custom {
                padding: 1rem;
            }
            
            .modal-footer-custom {
                padding: 0.75rem 1rem;
            }
            
            .btn-close-custom {
                top: 10px;
                right: 10px;
                width: 25px;
                height: 25px;
                font-size: 16px;
            }
        }
    </style>

    <!-- Mensajes Flash -->
    <div id="flash-messages" class="position-fixed top-0 end-0 p-3" style="z-index: 1060;">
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
    <div class="row mb-3">
        <div class="col-md-4">
            <button type="button" class="btn btn-primary" wire:click="abrirModalCrear">
                <i class="fas fa-plus"></i> Nueva Subvención
            </button>
        </div>
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Buscar..." wire:model.live.debounce.300ms="search">
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body py-2">
                    <h5 class="card-title mb-0">{{ $subvenciones->total() }}</h5>
                    <small class="text-muted">Subvenciones</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros activos -->
    @if($filtroEstado || $filtroEntidad)
        <div class="alert alert-info">
            <strong>Filtros activos:</strong>
            @if($filtroEstado)
                <span class="badge bg-primary me-2">
                    Estado: {{ $filtroEstado }}
                    <i wire:click="$set('filtroEstado', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                </span>
            @endif
            @if($filtroEntidad)
                <span class="badge bg-secondary me-2">
                    Entidad: {{ $filtroEntidad }}
                    <i wire:click="$set('filtroEntidad', '')" class="fas fa-times ms-1" style="cursor: pointer;"></i>
                </span>
            @endif
            <button wire:click="limpiarFiltros" class="btn btn-sm btn-outline-secondary">Limpiar Filtros</button>
        </div>
    @endif

    <!-- Tabla -->
    @if($subvenciones->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('codigo_subvencion')" class="text-white text-decoration-none">
                                Código
                                @if($sortField === 'codigo_subvencion')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('nombre_subvencion')" class="text-white text-decoration-none">
                                Nombre
                                @if($sortField === 'nombre_subvencion')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>Proyecto</th>
                        <th>Entidad</th>
                        <th>
                            <a href="#" wire:click.prevent="sortBy('monto_subvencion')" class="text-white text-decoration-none">
                                Monto
                                @if($sortField === 'monto_subvencion')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>Estado</th>
                        <th>Fechas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subvenciones as $subvencion)
                        <tr>
                            <td><span class="badge bg-primary">{{ $subvencion->codigo_subvencion }}</span></td>
                            <td>
                                <strong>{{ Str::limit($subvencion->nombre_subvencion, 40) }}</strong>
                                @if($subvencion->observaciones)
                                    <br><small class="text-muted">{{ Str::limit($subvencion->observaciones, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($subvencion->proyecto)
                                    <strong>{{ Str::limit($subvencion->proyecto->titulo, 30) }}</strong>
                                    <br><small class="text-muted">{{ $subvencion->proyecto->codigo }}</small>
                                @else
                                    <span class="text-muted">Sin proyecto</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($subvencion->entidad_financiadora, 30) }}</td>
                            <td><strong class="text-success">S/. {{ number_format($subvencion->monto_subvencion, 2) }}</strong></td>
                            <td>
                                <span class="badge {{ 
                                    $subvencion->estado_subvencion === 'Activo' ? 'bg-success' : 
                                    ($subvencion->estado_subvencion === 'Finalizado' ? 'bg-primary' : 
                                    ($subvencion->estado_subvencion === 'Suspendido' ? 'bg-warning' : 
                                    ($subvencion->estado_subvencion === 'Cancelado' ? 'bg-danger' : 'bg-secondary'))) 
                                }}">{{ $subvencion->estado_subvencion }}</span>
                            </td>
                            <td>
                                <small>
                                    <strong>Inicio:</strong> {{ $subvencion->fecha_inicio_subvencion ? Carbon::parse($subvencion->fecha_inicio_subvencion)->format('d/m/Y') : 'N/A' }}<br>
                                    <strong>Fin:</strong> {{ $subvencion->fecha_fin_subvencion ? Carbon::parse($subvencion->fecha_fin_subvencion)->format('d/m/Y') : 'N/A' }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" wire:click="verSubvencion({{ $subvencion->id }})" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-outline-warning" wire:click="abrirModalEditar({{ $subvencion->id }})" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-outline-danger" wire:click="confirmarEliminar({{ $subvencion->id }})" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if($subvenciones->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <small class="text-muted">
                        Mostrando {{ $subvenciones->firstItem() ?? 0 }} al {{ $subvenciones->lastItem() ?? 0 }}
                        de {{ $subvenciones->total() }} registros
                    </small>
                </div>
                <div>{{ $subvenciones->links() }}</div>
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-hand-holding-usd fa-4x text-muted mb-3"></i>
            <h5>No hay subvenciones registradas</h5>
            <p class="text-muted">
                @if($search || $filtroEstado || $filtroEntidad)
                    No se encontraron resultados para los criterios de búsqueda.
                    <br><button wire:click="limpiarBusqueda" class="btn btn-link">Limpiar búsqueda</button>
                @else
                    Comienza agregando tu primera subvención.
                @endif
            </p>
        </div>
    @endif

    <!-- MODAL CREAR - TAMAÑO OPTIMIZADO -->
    @if($showCreateModal)
        <div class="modal-overlay">
            <div class="modal-container modal-xl">
                <div class="modal-header-custom">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Nueva Subvención</h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalCrear" title="Cerrar">
                        ×
                    </button>
                </div>
                <form wire:submit.prevent="guardarSubvencion">
                    <div class="modal-body-custom">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Código *</label>
                                <input type="text" class="form-control @error('codigo_subvencion') is-invalid @enderror" 
                                       wire:model="codigo_subvencion" readonly>
                                @error('codigo_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="form-label">Nombre de la Subvención *</label>
                                <input type="text" class="form-control @error('nombre_subvencion') is-invalid @enderror" 
                                       wire:model="nombre_subvencion" required>
                                @error('nombre_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Entidad Financiadora *</label>
                                <select class="form-select @error('entidad_financiadora') is-invalid @enderror" 
                                        wire:model="entidad_financiadora" required>
                                    <option value="">Seleccione una entidad</option>
                                    <option value="UNHEVAL-DITT">UNHEVAL-DITT</option>
                                    <option value="Otros">Otros</option>
                                </select>
                                @error('entidad_financiadora')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Monto (S/.) *</label>
                                <input type="number" step="0.01" class="form-control @error('monto_subvencion') is-invalid @enderror" 
                                       wire:model="monto_subvencion" required>
                                @error('monto_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Proyecto Asociado</label>
                                <select class="form-select @error('id_proyecto_selected') is-invalid @enderror" 
                                        wire:model="id_proyecto_selected" wire:change="seleccionarProyecto">
                                    <option value="">Sin proyecto asociado</option>
                                    @foreach($proyectosDisponibles as $proyecto)
                                        <option value="{{ $proyecto->id_proyecto }}">
                                            {{ $proyecto->codigo }} - {{ Str::limit($proyecto->titulo, 40) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_proyecto_selected')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Solo proyectos en Fase 1</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado *</label>
                                <select class="form-select @error('estado_subvencion') is-invalid @enderror" 
                                        wire:model="estado_subvencion" required>
                                    @foreach($estadosSubvencion as $key => $valor)
                                        <option value="{{ $key }}">{{ $valor }}</option>
                                    @endforeach
                                </select>
                                @error('estado_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Inicio *</label>
                                <input type="date" class="form-control @error('fecha_inicio_subvencion') is-invalid @enderror" 
                                       wire:model="fecha_inicio_subvencion" required>
                                @error('fecha_inicio_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Fin</label>
                                <input type="date" class="form-control @error('fecha_fin_subvencion') is-invalid @enderror" 
                                       wire:model="fecha_fin_subvencion">
                                @error('fecha_fin_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Observaciones</label>
                                <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                          wire:model="observaciones" rows="3"></textarea>
                                @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalCrear">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Guardar Subvención
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL EDITAR - TAMAÑO OPTIMIZADO -->
    @if($showEditModal && $selectedSubvencion)
        <div class="modal-overlay">
            <div class="modal-container modal-xl">
                <div class="modal-header-custom">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Editar Subvención</h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalEditar" title="Cerrar">
                        ×
                    </button>
                </div>
                <form wire:submit.prevent="actualizarSubvencion">
                    <div class="modal-body-custom">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Código</label>
                                <input type="text" class="form-control" wire:model="codigo_subvencion" readonly>
                            </div>
                            
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Nombre de la Subvención *</label>
                                <input type="text" class="form-control @error('nombre_subvencion') is-invalid @enderror" 
                                       wire:model="nombre_subvencion" required>
                                @error('nombre_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Entidad Financiadora *</label>
                                <select class="form-select @error('entidad_financiadora') is-invalid @enderror" 
                                        wire:model="entidad_financiadora" required>
                                    <option value="">Seleccione una entidad</option>
                                    <option value="UNHEVAL-DITT">UNHEVAL-DITT</option>
                                    <option value="Otros">Otros</option>
                                </select>
                                @error('entidad_financiadora')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Monto (S/.) *</label>
                                <input type="number" step="0.01" class="form-control @error('monto_subvencion') is-invalid @enderror" 
                                       wire:model="monto_subvencion" required>
                                @error('monto_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Proyecto Asociado</label>
                                <select class="form-select @error('id_proyecto_selected') is-invalid @enderror" 
                                        wire:model="id_proyecto_selected" wire:change="seleccionarProyecto">
                                    <option value="">Sin proyecto asociado</option>
                                    @foreach($proyectosDisponibles as $proyecto)
                                        <option value="{{ $proyecto->id_proyecto }}">
                                            {{ $proyecto->codigo }} - {{ Str::limit($proyecto->titulo, 40) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_proyecto_selected')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Solo proyectos en Fase 1</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado *</label>
                                <select class="form-select @error('estado_subvencion') is-invalid @enderror" 
                                        wire:model="estado_subvencion" required>
                                    @foreach($estadosSubvencion as $key => $valor)
                                        <option value="{{ $key }}">{{ $valor }}</option>
                                    @endforeach
                                </select>
                                @error('estado_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Inicio *</label>
                                <input type="date" class="form-control @error('fecha_inicio_subvencion') is-invalid @enderror" 
                                       wire:model="fecha_inicio_subvencion" required>
                                @error('fecha_inicio_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Fin</label>
                                <input type="date" class="form-control @error('fecha_fin_subvencion') is-invalid @enderror" 
                                       wire:model="fecha_fin_subvencion">
                                @error('fecha_fin_subvencion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Observaciones</label>
                                <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                          wire:model="observaciones" rows="3"></textarea>
                                @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn btn-secondary" wire:click="cerrarModalEditar">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Actualizar Subvención
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL VER - TAMAÑO OPTIMIZADO -->
    @if($showViewModal && $selectedSubvencion)
        <div class="modal-overlay">
            <div class="modal-container modal-lg">
                <div class="modal-header-custom">
                    <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Detalles de la Subvención</h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalVer" title="Cerrar">
                        ×
                    </button>
                </div>
                <div class="modal-body-custom">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Código:</strong><br>
                            <span class="badge bg-primary fs-6">{{ $selectedSubvencion->codigo_subvencion }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Estado:</strong><br>
                            <span class="badge bg-success fs-6">{{ $selectedSubvencion->estado_subvencion }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Nombre:</strong><br>
                        <h6>{{ $selectedSubvencion->nombre_subvencion }}</h6>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Entidad Financiadora:</strong><br>
                            {{ $selectedSubvencion->entidad_financiadora }}
                        </div>
                        <div class="col-md-6">
                            <strong>Monto:</strong><br>
                            <span class="text-success fw-bold">S/. {{ number_format($selectedSubvencion->monto_subvencion, 2) }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Fecha Inicio:</strong><br>
                            {{ $selectedSubvencion->fecha_inicio_subvencion ? Carbon::parse($selectedSubvencion->fecha_inicio_subvencion)->format('d/m/Y') : 'N/A' }}
                        </div>
                        <div class="col-md-6">
                            <strong>Fecha Fin:</strong><br>
                            {{ $selectedSubvencion->fecha_fin_subvencion ? Carbon::parse($selectedSubvencion->fecha_fin_subvencion)->format('d/m/Y') : 'N/A' }}
                        </div>
                    </div>

                    @if($selectedSubvencion->proyecto)
                        <div class="mb-3">
                            <strong>Proyecto Asociado:</strong><br>
                            <div class="card">
                                <div class="card-body py-2">
                                    <h6 class="mb-1">{{ $selectedSubvencion->proyecto->titulo }}</h6>
                                    <small class="text-muted">{{ $selectedSubvencion->proyecto->codigo }}</small>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($selectedSubvencion->observaciones)
                        <div class="mb-3">
                            <strong>Observaciones:</strong><br>
                            {{ $selectedSubvencion->observaciones }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Creado:</strong><br>
                            <small class="text-muted">{{ $selectedSubvencion->created_at ? Carbon::parse($selectedSubvencion->created_at)->format('d/m/Y H:i') : 'N/A' }}</small>
                        </div>
                        <div class="col-md-6">
                            <strong>Actualizado:</strong><br>
                            <small class="text-muted">{{ $selectedSubvencion->updated_at ? Carbon::parse($selectedSubvencion->updated_at)->format('d/m/Y H:i') : 'N/A' }}</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn btn-secondary" wire:click="cerrarModalVer">Cerrar</button>
                    <button type="button" class="btn btn-primary" wire:click="abrirModalEditar({{ $selectedSubvencion->id }})">
                        <i class="fas fa-edit me-2"></i>Editar
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL ELIMINAR - TAMAÑO OPTIMIZADO -->
    @if($showDeleteModal && $selectedSubvencion)
        <div class="modal-overlay">
            <div class="modal-container modal-md">
                <div class="modal-header-danger">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Confirmar Eliminación</h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalEliminar" title="Cerrar">
                        ×
                    </button>
                </div>
                <div class="modal-body-custom text-center">
                    <div class="mb-4">
                        <i class="fas fa-trash-alt text-danger" style="font-size: 3rem; opacity: 0.7;"></i>
                    </div>
                    <h5 class="mb-3">¿Eliminar esta subvención?</h5>
                    <p class="text-muted mb-0">
                        Esta acción no se puede deshacer. La subvención será eliminada permanentemente.<br><br>
                        <strong>{{ $selectedSubvencion->codigo_subvencion }} - {{ $selectedSubvencion->nombre_subvencion }}</strong>
                    </p>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn btn-secondary" wire:click="cerrarModalEliminar">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-danger" wire:click="eliminarSubvencion">
                        <i class="fas fa-trash me-2"></i>Eliminar Subvención
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>