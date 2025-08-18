@php
use Carbon\Carbon;
@endphp

<div>
   <style>
        /* ===== ESTILOS MODERNOS PARA SUBVENCIONES ===== */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header-title {
            display: flex;
            flex-direction: column;
        }

        .header-title h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .header-title p {
            color: #6b7280;
            margin: 0;
            font-size: 0.875rem;
        }

        .search-section-solo {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 1;
            max-width: 800px;
        }

        .buttons-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .search-container {
            position: relative;
            flex: 1;
            min-width: 350px;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 1rem;
            z-index: 2;
        }

        .search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 2.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            background-color: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .search-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-input::placeholder {
            color: #9ca3af;
        }

        .btn-register {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 0.875rem 1.25rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            white-space: nowrap;
            cursor: pointer;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            min-width: 180px;
            justify-content: center;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
            color: white;
        }

        .btn-register-secondary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 0.875rem 1.25rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            white-space: nowrap;
            cursor: pointer;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            min-width: 170px;
            justify-content: center;
        }

        .btn-register-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }

        /* KPIs Cards */
        .kpi-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #f3f4f6;
            transition: all 0.3s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .kpi-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .kpi-icon.total {
            background: #eef2ff;
            color: #3b82f6;
        }

        .kpi-icon.activos {
            background: #dcfce7;
            color: #16a34a;
        }

        .kpi-icon.proceso {
            background: #fff7ed;
            color: #f59e0b;
        }

        .kpi-icon.finalizados {
            background: #e0f2fe;
            color: #0284c7;
        }

        .kpi-text h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: #1f2937;
        }

        .kpi-text p {
            font-size: 0.875rem;
            color: #6b7280;
            margin: 0;
        }

        /* Filtros Card */
        .filters-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #f3f4f6;
        }

        /* Tabla moderna */
        .table-section {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #f3f4f6;
        }

        .table {
            margin: 0;
        }

        .table thead th {
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #374151;
            padding: 1rem 0.75rem;
            border-top: none;
        }

        .table thead th a {
            color: #374151;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table thead th a:hover {
            color: #3b82f6;
        }

        .table tbody td {
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badges modernos */
        .badge-modern {
            padding: 0.375rem 0.75rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-codigo {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-activo {
            background: #dcfce7;
            color: #166534;
        }

        .badge-proceso {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-finalizado {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-suspendido {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-cancelado {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-monto {
            background: #ecfdf5;
            color: #065f46;
            font-weight: 600;
        }

        .badge-entidad {
            background: #f0f9ff;
            color: #0c4a6e;
            font-weight: 500;
        }

        /* Botones de acción modernos */
        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: white;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-right: 0.25rem;
            cursor: pointer;
        }

        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-action.view {
            border-color: #bfdbfe;
            color: #3b82f6;
        }

        .btn-action.view:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-action.edit {
            border-color: #fed7aa;
            color: #ea580c;
        }

        .btn-action.edit:hover {
            background: #ea580c;
            color: white;
        }

        .btn-action.delete {
            border-color: #fecaca;
            color: #dc2626;
        }

        .btn-action.delete:hover {
            background: #dc2626;
            color: white;
        }

        /* Estado vacío */
        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            color: #6b7280;
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            background: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .empty-state-icon i {
            font-size: 2rem;
            color: #9ca3af;
        }

        .empty-state h5 {
            color: #374151;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .empty-state p {
            color: #6b7280;
            margin: 0;
        }

        /* Paginación */
        .pagination-section {
            background: white;
            padding: 1rem 1.5rem;
            border-top: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 0 0 16px 16px;
        }

        .pagination-info {
            color: #6b7280;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Modales modernos */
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
            backdrop-filter: blur(4px);
        }

        .modal-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            max-width: 90vw;
            max-height: 85vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .modal-container.modal-xl { width: 900px; }
        .modal-container.modal-lg { width: 700px; }
        .modal-container.modal-md { width: 500px; }

        .modal-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .modal-header-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 1.5rem;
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
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            background-color: #f8fafc;
        }

        .btn-close-custom {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 1.25rem;
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease;
        }

        .btn-close-custom:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .search-section-solo {
                max-width: 700px;
            }
        }

        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .search-section-solo {
                flex-direction: column;
                gap: 0.75rem;
                max-width: none;
            }

            .buttons-container {
                flex-direction: row;
                gap: 0.5rem;
                justify-content: center;
            }

            .search-container {
                width: 100%;
                flex: none;
                min-width: auto;
            }

            .btn-register,
            .btn-register-secondary {
                flex: 1;
                min-width: auto;
            }

            .table-section {
                border-radius: 12px;
            }

            .table thead th,
            .table tbody td {
                padding: 0.75rem 0.5rem;
                font-size: 0.875rem;
            }

            .modal-container {
                width: 95vw !important;
                margin: 1rem;
                max-height: 90vh;
            }
        }

        @media (max-width: 480px) {
            .buttons-container {
                flex-direction: column;
                order: 1;
            }
            
            .search-container {
                order: 2;
            }

            .btn-register,
            .btn-register-secondary {
                width: 100%;
                flex: none;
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

    <!-- Header moderno -->
    <div class="header-section">
        <div class="header-title">
            <h1><i class="fas fa-hand-holding-usd text-primary"></i> Proyectos Subvencionados</h1>
            <p>Gestión de subvenciones y proyectos financiados</p>
        </div>
        <div class="search-section-solo">
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Buscar por código, nombre, proyecto, entidad..." wire:model.live.debounce.300ms="search" />
            </div>
            <div class="buttons-container">
                <button type="button" class="btn-register" wire:click="abrirModalCrear">
                    <i class="fas fa-hand-holding-usd me-2"></i>
                    <span>Nueva Subvención</span>
                </button>
                <a href="http://127.0.0.1:8000/proyectos/crear" class="btn-register-secondary">
                    <i class="fas fa-plus me-2"></i>
                    <span>Registrar Proyecto</span>
                </a>
            </div>
        </div>
    </div>

    <!-- KPIs -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-content">
                    <div class="kpi-icon total">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="kpi-text">
                        <h3>{{ $subvenciones->total() }}</h3>
                        <p>Total subvenciones</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-content">
                    <div class="kpi-icon activos">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="kpi-text">
                        <h3>{{ $subvenciones->where('estado_subvencion', 'Activo')->count() }}</h3>
                        <p>Activas</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-content">
                    <div class="kpi-icon proceso">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="kpi-text">
                        <h3>{{ $subvenciones->where('estado_subvencion', 'En Proceso')->count() }}</h3>
                        <p>En proceso</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-content">
                    <div class="kpi-icon finalizados">
                        <i class="fas fa-flag-checkered"></i>
                    </div>
                    <div class="kpi-text">
                        <h3>{{ $subvenciones->where('estado_subvencion', 'Finalizado')->count() }}</h3>
                        <p>Finalizadas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filters-card">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select class="form-select" wire:model.live="filtroEstado">
                    <option value="">Todos</option>
                    <option value="Activo">Activo</option>
                    <option value="En Proceso">En Proceso</option>
                    <option value="Finalizado">Finalizado</option>
                    <option value="Suspendido">Suspendido</option>
                    <option value="Cancelado">Cancelado</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Entidad Financiadora</label>
                <select class="form-select" wire:model.live="filtroEntidad">
                    <option value="">Todas</option>
                    <option value="UNHEVAL-DITT">UNHEVAL-DITT</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Monto mínimo</label>
                <input type="number" class="form-control" placeholder="0.00" wire:model.live="filtroMontoMin" />
            </div>
            <div class="col-md-2">
                <label class="form-label">Monto máximo</label>
                <input type="number" class="form-control" placeholder="999999.99" wire:model.live="filtroMontoMax" />
            </div>
            <div class="col-md-2">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" id="soloActivas" wire:model.live="soloActivas">
                    <label class="form-check-label" for="soloActivas">Solo activas</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla moderna -->
    @if($subvenciones->count() > 0)
        <div class="table-section">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('codigo_subvencion')">
                                    <span>Código</span>
                                    @if($sortField === 'codigo_subvencion')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('nombre_subvencion')">
                                    <span>Subvención</span>
                                    @if($sortField === 'nombre_subvencion')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Proyecto Asociado</th>
                            <th>Entidad Financiadora</th>
                            <th>
                                <a href="#" wire:click.prevent="sortBy('monto_subvencion')">
                                    <span>Monto</span>
                                    @if($sortField === 'monto_subvencion')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Estado</th>
                            <th>Fechas</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subvenciones as $subvencion)
                            <tr wire:key="subvencion-{{ $subvencion->id }}">
                                <td>
                                    <span class="badge-modern badge-codigo">{{ $subvencion->codigo_subvencion ?? 'SIN-CÓDIGO' }}</span>
                                </td>
                                <td>
                                    <div>
                                        <div class="fw-bold text-dark mb-1" style="font-size: 1rem; line-height: 1.4;">
                                            {{ Str::limit($subvencion->nombre_subvencion ?? 'Sin nombre', 45) }}
                                        </div>
                                        @if($subvencion->observaciones)
                                            <div class="text-muted small" style="line-height: 1.4;">
                                                <i class="fas fa-comment text-secondary me-1"></i>
                                                {{ Str::limit($subvencion->observaciones, 60) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($subvencion->proyecto)
                                        <div>
                                            <div class="fw-bold" style="color: #3b82f6;">{{ Str::limit($subvencion->proyecto->titulo, 35) }}</div>
                                            <small class="text-muted">{{ $subvencion->proyecto->codigo }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">Sin proyecto asociado</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-modern badge-entidad">{{ Str::limit($subvencion->entidad_financiadora ?? 'Sin entidad', 25) }}</span>
                                </td>
                                <td>
                                    <span class="badge-modern badge-monto">S/ {{ number_format($subvencion->monto_subvencion ?? 0, 2) }}</span>
                                </td>
                                <td>
                                    <span class="badge-modern badge-{{ 
                                        $subvencion->estado_subvencion === 'Activo' ? 'activo' : 
                                        ($subvencion->estado_subvencion === 'En Proceso' ? 'proceso' : 
                                        ($subvencion->estado_subvencion === 'Finalizado' ? 'finalizado' : 
                                        ($subvencion->estado_subvencion === 'Suspendido' ? 'suspendido' : 'cancelado'))) 
                                    }}">
                                        {{ $subvencion->estado_subvencion ?? 'Sin estado' }}
                                    </span>
                                </td>
                                <td>
                                    <small>
                                        <div><strong>Inicio:</strong> {{ $subvencion->fecha_inicio_subvencion ? Carbon::parse($subvencion->fecha_inicio_subvencion)->format('d/m/Y') : 'N/A' }}</div>
                                        <div><strong>Fin:</strong> {{ $subvencion->fecha_fin_subvencion ? Carbon::parse($subvencion->fecha_fin_subvencion)->format('d/m/Y') : 'N/A' }}</div>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <button class="btn-action view" wire:click="verSubvencion({{ $subvencion->id }})" title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action edit" wire:click="abrirModalEditar({{ $subvencion->id }})" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action delete" wire:click="confirmarEliminar({{ $subvencion->id }})" title="Eliminar">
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
                <div class="pagination-section">
                    <div class="pagination-info">
                        <i class="fas fa-info-circle"></i>
                        Mostrando {{ $subvenciones->firstItem() ?? 0 }} al {{ $subvenciones->lastItem() ?? 0 }}
                        de {{ $subvenciones->total() }} subvenciones
                    </div>
                    <div>{{ $subvenciones->links() }}</div>
                </div>
            @endif
        </div>
    @else
        <div class="table-section">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h5>No hay subvenciones registradas</h5>
                <p>
                    @if($search || $filtroEstado || $filtroEntidad)
                        No se encontraron resultados para los criterios de búsqueda.
                        <br><button wire:click="limpiarBusqueda" class="btn btn-link p-0 mt-2">Limpiar búsqueda</button>
                    @else
                        Comienza agregando tu primera subvención para proyectos.
                    @endif
                </p>
            </div>
        </div>
    @endif

    <!-- MODAL CREAR -->
    @if($showCreateModal)
        <div class="modal-overlay">
            <div class="modal-container modal-xl">
                <div class="modal-header-custom">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Nueva Subvención</h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalCrear">×</button>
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

    <!-- MODAL EDITAR -->
    @if($showEditModal && $selectedSubvencion)
        <div class="modal-overlay">
            <div class="modal-container modal-xl">
                <div class="modal-header-custom">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Editar Subvención</h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalEditar">×</button>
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

    <!-- MODAL VER -->
    @if($showViewModal && $selectedSubvencion)
        <div class="modal-overlay">
            <div class="modal-container modal-lg">
                <div class="modal-header-custom">
                    <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Detalles de la Subvención</h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalVer">×</button>
                </div>
                <div class="modal-body-custom">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Código</label>
                            <div class="mt-1">
                                <span class="badge-modern badge-codigo fs-6">{{ $selectedSubvencion->codigo_subvencion }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Estado</label>
                            <div class="mt-1">
                                <span class="badge-modern badge-activo fs-6">{{ $selectedSubvencion->estado_subvencion }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase">Nombre de la Subvención</label>
                        <div class="mt-2">
                            <h5 class="text-dark fw-bold">{{ $selectedSubvencion->nombre_subvencion }}</h5>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Entidad Financiadora</label>
                            <div class="mt-2">
                                <span class="badge-modern badge-entidad fs-6">{{ $selectedSubvencion->entidad_financiadora }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Monto</label>
                            <div class="mt-2">
                                <span class="badge-modern badge-monto fs-6">S/ {{ number_format($selectedSubvencion->monto_subvencion, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Fecha Inicio</label>
                            <div class="mt-2">
                                <span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedSubvencion->fecha_inicio_subvencion ? Carbon::parse($selectedSubvencion->fecha_inicio_subvencion)->format('d/m/Y') : 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Fecha Fin</label>
                            <div class="mt-2">
                                <span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedSubvencion->fecha_fin_subvencion ? Carbon::parse($selectedSubvencion->fecha_fin_subvencion)->format('d/m/Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    @if($selectedSubvencion->proyecto)
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Proyecto Asociado</label>
                            <div class="mt-2">
                                <div class="card border-primary">
                                    <div class="card-body py-3">
                                        <h6 class="mb-1 text-primary">{{ $selectedSubvencion->proyecto->titulo }}</h6>
                                        <small class="text-muted">{{ $selectedSubvencion->proyecto->codigo }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($selectedSubvencion->observaciones)
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Observaciones</label>
                            <div class="mt-2">
                                <p class="text-muted">{{ $selectedSubvencion->observaciones }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Creado</label>
                            <div class="mt-1">
                                <small class="text-muted">{{ $selectedSubvencion->created_at ? Carbon::parse($selectedSubvencion->created_at)->format('d/m/Y H:i') : 'N/A' }}</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Actualizado</label>
                            <div class="mt-1">
                                <small class="text-muted">{{ $selectedSubvencion->updated_at ? Carbon::parse($selectedSubvencion->updated_at)->format('d/m/Y H:i') : 'N/A' }}</small>
                            </div>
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

    <!-- MODAL ELIMINAR -->
    @if($showDeleteModal && $selectedSubvencion)
        <div class="modal-overlay">
            <div class="modal-container modal-md">
                <div class="modal-header-danger">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Confirmar Eliminación</h5>
                    <button type="button" class="btn-close-custom" wire:click="cerrarModalEliminar">×</button>
                </div>
                <div class="modal-body-custom text-center">
                    <div class="mb-4">
                        <i class="fas fa-trash-alt text-danger" style="font-size: 4rem; opacity: 0.7;"></i>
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

<script>
// Script para mejorar la experiencia del usuario
document.addEventListener('livewire:initialized', () => {
    // Auto-hide flash messages después de 5 segundos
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

    // Cerrar modales con tecla Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            // Verificar si hay modales abiertos y cerrarlos
            if (document.querySelector('.modal-overlay')) {
                @this.call('cerrarModalCrear');
                @this.call('cerrarModalEditar');
                @this.call('cerrarModalVer');
                @this.call('cerrarModalEliminar');
            }
        }
    });

    // Cerrar modales al hacer clic en el overlay (fondo)
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal-overlay')) {
            @this.call('cerrarModalCrear');
            @this.call('cerrarModalEditar');
            @this.call('cerrarModalVer');
            @this.call('cerrarModalEliminar');
        }
    });

    // Confirmar eliminación con doble clic
    let deleteClicks = 0;
    let deleteTimeout = null;
    
    document.addEventListener('click', (e) => {
        if (e.target.closest('.btn-action.delete')) {
            deleteClicks++;
            if (deleteClicks === 1) {
                deleteTimeout = setTimeout(() => {
                    deleteClicks = 0;
                }, 2000);
            } else if (deleteClicks === 2) {
                clearTimeout(deleteTimeout);
                deleteClicks = 0;
                // El clic ya ejecutará la función wire:click
            }
        }
    });

    // Animación suave para elementos que aparecen
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });

    // Observar elementos animables
    document.querySelectorAll('.kpi-card, .table-section, .filters-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });

    // Efectos hover mejorados para botones
    document.querySelectorAll('.btn-action').forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px) scale(1.05)';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Validación en tiempo real para formularios
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });

    // Formateo automático de montos
    document.querySelectorAll('input[wire\\:model*="monto"]').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                const value = parseFloat(this.value);
                if (!isNaN(value)) {
                    this.value = value.toFixed(2);
                }
            }
        });
    });

    // Tooltips mejorados
    document.querySelectorAll('[title]').forEach(element => {
        element.addEventListener('mouseenter', function(e) {
            if (!this.querySelector('.custom-tooltip')) {
                const tooltip = document.createElement('div');
                tooltip.className = 'custom-tooltip';
                tooltip.textContent = this.getAttribute('title');
                tooltip.style.cssText = `
                    position: absolute;
                    background: #1f2937;
                    color: white;
                    padding: 0.5rem 0.75rem;
                    border-radius: 6px;
                    font-size: 0.75rem;
                    z-index: 9999;
                    pointer-events: none;
                    opacity: 0;
                    transition: opacity 0.2s ease;
                    white-space: nowrap;
                `;
                
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
                tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
                
                setTimeout(() => tooltip.style.opacity = '1', 10);
                
                this.addEventListener('mouseleave', () => {
                    tooltip.style.opacity = '0';
                    setTimeout(() => tooltip.remove(), 200);
                }, { once: true });
            }
        });
    });

    console.log('🚀 Subvenciones: Sistema de gestión cargado correctamente');
});

// Función para mostrar notificaciones personalizadas
window.showNotification = function(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    `;
    
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
};
</script>