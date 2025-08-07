@php
use Carbon\Carbon;
@endphp

<!-- COMPONENTE LIVEWIRE SIMPLE - CUMPLIMIENTO DE PROYECTOS -->
<div>
    <!-- Controles superiores -->
    <div class="controls-section">
        <div class="controls-row">
            <div class="d-flex align-items-center gap-4">
                <!-- Botón Crear -->
                <button type="button" class="btn-new-project" wire:click="abrirModalCrear">
                    <i class="fas fa-plus"></i>
                    Nuevo Cumplimiento
                </button>
            </div>
            
            <!-- Buscador -->
            <div class="search-section-solo">
                <div class="search-container">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input
                            type="text"
                            class="search-input"
                            placeholder="Buscar por proyecto, ID, estado..."
                            wire:model.live.debounce.300ms="search">
                        @if($search)
                            <button class="search-clear-btn" type="button" wire:click="limpiarBusqueda">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Estadísticas -->
            <div class="stats-card">
                <div class="stats-number">{{ $estadisticas['total'] ?? 0 }}</div>
                <div class="stats-label">Proyectos en Cumplimiento</div>
            </div>
        </div>
        
        <!-- Filtros por Año -->
        <div class="filters-section mt-3">
            <select wire:model.live="filtroAno" class="form-select" style="width: 200px;">
                <option value="">Todos los años</option>
                @for($year = date('Y'); $year >= date('Y') - 5; $year--)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endfor
            </select>
            
            <select wire:model.live="filtroEstado" class="form-select ms-3" style="width: 200px;">
                <option value="">Todos los estados</option>
                <option value="Pendiente">Pendiente</option>
                <option value="En Progreso">En Progreso</option>
                <option value="Completado">Completado</option>
                <option value="Retrasado">Retrasado</option>
                <option value="En Riesgo">En Riesgo</option>
            </select>

            @if($filtroAno || $filtroEstado)
                <button wire:click="limpiarFiltros" class="btn btn-outline-secondary btn-sm ms-2">
                    <i class="fas fa-filter-circle-xmark me-1"></i>
                    Limpiar Filtros
                </button>
            @endif
        </div>
    </div>

    <!-- Cronograma de Cumplimiento por Meses -->
    @if($proyectosAgrupados && $proyectosAgrupados->count() > 0)
        <div class="cronograma-container">
            <div class="table-responsive">
                <table class="table table-hover cronograma-table">
                    <thead>
                        <tr>
                            <th class="proyecto-col">PROYECTO</th>
                            <th class="mes-col">ENE</th>
                            <th class="mes-col">FEB</th>
                            <th class="mes-col">MAR</th>
                            <th class="mes-col">ABR</th>
                            <th class="mes-col">MAY</th>
                            <th class="mes-col">JUN</th>
                            <th class="mes-col">JUL</th>
                            <th class="mes-col">AGO</th>
                            <th class="mes-col">SEP</th>
                            <th class="mes-col">OCT</th>
                            <th class="mes-col">NOV</th>
                            <th class="mes-col">DIC</th>
                            <th class="acciones-col">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proyectosAgrupados as $proyecto)
                            <tr>
                                <td class="proyecto-info">
                                    <div class="fw-bold text-dark">
                                        {{ Str::limit($proyecto['titulo'], 30) }}
                                    </div>
                                    <small class="text-muted">ID: {{ $proyecto['id'] }}</small>
                                </td>
                                
                                @for($mes = 1; $mes <= 12; $mes++)
                                    <td class="mes-celda">
                                        @if(isset($proyecto['meses'][$mes]))
                                            @php
                                                $cumplimiento = $proyecto['meses'][$mes];
                                                $porcentaje = $cumplimiento['porcentaje_avance'];
                                                $estado = $cumplimiento['estado'];
                                                
                                                // Usar if-else en lugar de match para compatibilidad
                                                if($estado === 'Completado') {
                                                    $claseEstado = 'completado';
                                                } elseif($estado === 'En Progreso') {
                                                    $claseEstado = 'en-progreso';
                                                } elseif($estado === 'Retrasado') {
                                                    $claseEstado = 'retrasado';
                                                } elseif($estado === 'En Riesgo') {
                                                    $claseEstado = 'en-riesgo';
                                                } else {
                                                    $claseEstado = 'pendiente';
                                                }
                                            @endphp
                                            <div class="cumplimiento-celda {{ $claseEstado }}" 
                                                 title="{{ $estado }} - {{ $porcentaje }}%"
                                                 wire:click="verCumplimiento({{ $cumplimiento['id'] }})">
                                                <div class="porcentaje">{{ $porcentaje }}%</div>
                                                <div class="estado-mini">{{ substr($estado, 0, 3) }}</div>
                                            </div>
                                        @else
                                            <div class="cumplimiento-vacio">
                                                <span class="texto-vacio">---</span>
                                            </div>
                                        @endif
                                    </td>
                                @endfor
                                
                                <td class="acciones-celda">
                                    <div class="btn-group-sm" role="group">
                                        <button 
                                            type="button"
                                            class="btn btn-outline-success btn-sm"
                                            wire:click="agregarCumplimiento({{ $proyecto['id'] }})"
                                            title="Agregar Cumplimiento">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Leyenda -->
        <div class="leyenda mt-3">
            <span class="leyenda-item">
                <div class="color-muestra completado"></div> Completado
            </span>
            <span class="leyenda-item">
                <div class="color-muestra en-progreso"></div> En Progreso
            </span>
            <span class="leyenda-item">
                <div class="color-muestra retrasado"></div> Retrasado
            </span>
            <span class="leyenda-item">
                <div class="color-muestra en-riesgo"></div> En Riesgo
            </span>
            <span class="leyenda-item">
                <div class="color-muestra pendiente"></div> Pendiente
            </span>
        </div>
    @else
        <!-- Estado vacío -->
        <div class="empty-state">
            <i class="fas fa-calendar-check"></i>
            <h6>No hay registros de cumplimiento</h6>
            <p class="text-muted">
                @if($search || $filtroAno || $filtroEstado)
                    No se encontraron registros que coincidan con los criterios de búsqueda.
                    <br>
                    <button wire:click="limpiarBusqueda" class="btn btn-link p-0">
                        Limpiar búsqueda y filtros
                    </button>
                @else
                    Comienza agregando tu primer registro haciendo clic en "Nuevo Cumplimiento".
                @endif
            </p>
        </div>
    @endif

    <!-- ===== MODAL CREAR/EDITAR CUMPLIMIENTO SIMPLIFICADO ===== -->
    @if($showCreateModal || $showEditModal)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-{{ $showCreateModal ? 'plus-circle' : 'edit' }}"></i>
                            {{ $showCreateModal ? 'Nuevo' : 'Editar' }} Cumplimiento
                        </h5>
                        <button wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="{{ $showCreateModal ? 'guardarCumplimiento' : 'actualizarCumplimiento' }}">
                        <div class="modal-body modal-form">
                            <div class="row">
                                <!-- Proyecto -->
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <select 
                                            wire:model.live="id_proyecto_subvencionado" 
                                            class="form-select @error('id_proyecto_subvencionado') is-invalid @enderror" 
                                            id="id_proyecto_subvencionado"
                                            required
                                        >
                                            <option value="">Seleccionar proyecto</option>
                                            @foreach($proyectosDisponibles as $proyecto)
                                                <option value="{{ $proyecto->id_proyecto }}">
                                                    {{ $proyecto->titulo }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="id_proyecto_subvencionado">Proyecto *</label>
                                        @error('id_proyecto_subvencionado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Porcentaje de Cumplimiento -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="number" 
                                            wire:model.live="porcentaje_avance" 
                                            class="form-control @error('porcentaje_avance') is-invalid @enderror" 
                                            id="porcentaje_avance" 
                                            placeholder="0"
                                            min="0"
                                            max="100"
                                            required
                                        >
                                        <label for="porcentaje_avance">Porcentaje de Cumplimiento (%)*</label>
                                        @error('porcentaje_avance')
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
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="En Progreso">En Progreso</option>
                                            <option value="Completado">Completado</option>
                                            <option value="Retrasado">Retrasado</option>
                                            <option value="En Riesgo">En Riesgo</option>
                                        </select>
                                        <label for="estado">Estado *</label>
                                        @error('estado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Fecha Vencimiento -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="date" 
                                            wire:model.live="fecha_vencimiento" 
                                            class="form-control @error('fecha_vencimiento') is-invalid @enderror" 
                                            id="fecha_vencimiento"
                                            required
                                        >
                                        <label for="fecha_vencimiento">Fecha de Vencimiento *</label>
                                        @error('fecha_vencimiento')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Mes del Cumplimiento (Auto-calculado) -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input 
                                            type="text" 
                                            class="form-control" 
                                            value="{{ $mes_cumplimiento ? $this->obtenerNombreMes($mes_cumplimiento) : 'Se calculará automáticamente' }}"
                                            readonly
                                        >
                                        <label>Mes del Cumplimiento</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click="{{ $showCreateModal ? 'cerrarModalCrear' : 'cerrarModalEditar' }}" class="btn-cancel">
                                <i class="fas fa-times me-2"></i> Cancelar
                            </button>
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save me-2"></i> {{ $showCreateModal ? 'Guardar' : 'Actualizar' }} Cumplimiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL VER CUMPLIMIENTO ===== -->
    @if($showViewModal && $selectedCumplimiento)
        <div class="livewire-modal-overlay">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye"></i>
                            Detalles del Cumplimiento
                        </h5>
                        <button wire:click="cerrarModalVer" class="btn-close-custom">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">ID:</label>
                                <div><span class="badge bg-primary fs-6 px-3 py-2">CUMP-{{ $selectedCumplimiento->id }}</span></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Mes:</label>
                                <div><span class="badge bg-info fs-6 px-3 py-2">{{ $this->obtenerNombreMes(Carbon::parse($selectedCumplimiento->fecha_vencimiento)->month) }}</span></div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Proyecto:</label>
                            <h6 class="text-dark">ID: {{ $selectedCumplimiento->id_proyecto_subvencionado }}</h6>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Porcentaje de Cumplimiento:</label>
                            <h5 class="text-dark fw-bold">{{ $selectedCumplimiento->porcentaje_avance ?? 0 }}%</h5>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Estado:</label>
                            <div>
                                <span class="badge {{ $selectedCumplimiento->estado === 'Completado' ? 'bg-success' : ($selectedCumplimiento->estado === 'En Riesgo' ? 'bg-warning' : 'bg-info') }} fs-6 px-3 py-2">
                                    {{ $selectedCumplimiento->estado }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Fecha de Vencimiento:</label>
                            <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedCumplimiento->fecha_vencimiento ? Carbon::parse($selectedCumplimiento->fecha_vencimiento)->format('d/m/Y') : 'N/A' }}</span></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Última Actualización:</label>
                            <div><span class="badge bg-secondary fs-6 px-3 py-2">{{ $selectedCumplimiento->updated_at ? Carbon::parse($selectedCumplimiento->updated_at)->format('d/m/Y H:i') : 'N/A' }}</span></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalVer" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cerrar
                        </button>
                        <button wire:click="editarCumplimiento({{ $selectedCumplimiento->id }})" class="btn-save">
                            <i class="fas fa-edit me-2"></i> Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ===== MODAL CONFIRMAR ELIMINAR ===== -->
    @if($showDeleteModal && $selectedCumplimiento)
        <div class="livewire-modal-overlay">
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
                        <h5 class="mb-3 text-dark">¿Eliminar este cumplimiento?</h5>
                        <p class="text-muted mb-0">
                            Esta acción no se puede deshacer. El registro será eliminado permanentemente.<br>
                            <span class="fw-bold">Proyecto ID: {{ $selectedCumplimiento->id_proyecto_subvencionado }}</span>
                            <br><small class="text-muted">{{ $this->obtenerNombreMes(Carbon::parse($selectedCumplimiento->fecha_vencimiento)->month) }} - {{ $selectedCumplimiento->porcentaje_avance }}%</small>
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="cerrarModalEliminar" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Cancelar
                        </button>
                        <button wire:click="eliminarCumplimiento" class="btn-save bg-danger">
                            <i class="fas fa-trash me-2"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
/* Estilos para el cronograma */
.cronograma-container {
    margin-top: 20px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.cronograma-table {
    margin-bottom: 0;
    font-size: 12px;
}

.cronograma-table th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    text-align: center;
    font-weight: 600;
    padding: 12px 8px;
}

.cronograma-table th.proyecto-col {
    width: 200px;
    text-align: left;
}

.cronograma-table th.mes-col {
    width: 80px;
}

.cronograma-table th.acciones-col {
    width: 100px;
}

.proyecto-info {
    padding: 12px;
    border-right: 1px solid #dee2e6;
}

.mes-celda {
    text-align: center;
    padding: 4px;
    border-right: 1px solid #dee2e6;
    vertical-align: middle;
}

.cumplimiento-celda {
    background-color: #f8f9fa;
    border-radius: 4px;
    padding: 8px 4px;
    margin: 2px;
    cursor: pointer;
    transition: all 0.2s ease;
    min-height: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.cumplimiento-celda:hover {
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.cumplimiento-celda.completado {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.cumplimiento-celda.en-progreso {
    background-color: #d1ecf1;
    border: 1px solid #bee5eb;
    color: #0c5460;
}

.cumplimiento-celda.retrasado {
    background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
}

.cumplimiento-celda.en-riesgo {
    background-color: #fff3cd;
    border: 1px solid #ffeaa7;
    color: #856404;
}

.cumplimiento-celda.pendiente {
    background-color: #e2e3e5;
    border: 1px solid #d6d8db;
    color: #6c757d;
}

.cumplimiento-vacio {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 50px;
}

.texto-vacio {
    color: #6c757d;
    font-size: 14px;
}

.porcentaje {
    font-weight: bold;
    font-size: 12px;
}

.estado-mini {
    font-size: 9px;
    opacity: 0.8;
}

.acciones-celda {
    text-align: center;
    padding: 8px;
}

/* Leyenda */
.leyenda {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    padding: 15px;
    background-color: #f8f9fa;
    border-radius: 8px;
    margin-top: 15px;
}

.leyenda-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
}

.color-muestra {
    width: 20px;
    height: 20px;
    border-radius: 4px;
    border: 1px solid #dee2e6;
}

.color-muestra.completado {
    background-color: #d4edda;
}

.color-muestra.en-progreso {
    background-color: #d1ecf1;
}

.color-muestra.retrasado {
    background-color: #f8d7da;
}

.color-muestra.en-riesgo {
    background-color: #fff3cd;
}

.color-muestra.pendiente {
    background-color: #e2e3e5;
}

/* Responsive */
@media (max-width: 768px) {
    .cronograma-table {
        font-size: 10px;
    }
    
    .cronograma-table th.mes-col {
        width: 60px;
    }
    
    .cumplimiento-celda {
        min-height: 40px;
        padding: 4px 2px;
    }
    
    .porcentaje {
        font-size: 10px;
    }
    
    .estado-mini {
        font-size: 8px;
    }
}
</style>