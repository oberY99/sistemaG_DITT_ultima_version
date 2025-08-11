
{{-- resources/views/components/tabla_proyectos.blade.php --}}
<div class="proyectos-section" id="proyectos-section">
    <div class="proyectos-header">
        <div>
            <h3 class="proyectos-title">
                <i class="fas fa-project-diagram" style="color: #2596be;"></i>
                Proyectos con Potencial de Innovación hola
            </h3>
            <p style="color: #64748b; margin-top: 4px;">Últimos proyectos registrados en el sistema</p>
        </div>
        
        <div class="proyectos-stats">
            <div class="proyectos-stat">
                <div class="proyectos-stat-value">{{ $totalProyectos }}</div>
                <div class="proyectos-stat-label">Total</div>
            </div>
            <div class="proyectos-stat">
                <div class="proyectos-stat-value">{{ $proyectosHoy }}</div>
                <div class="proyectos-stat-label">Hoy</div>
            </div>
            <div class="proyectos-stat">
                <div class="proyectos-stat-value">{{ $proyectosSemana }}</div>
                <div class="proyectos-stat-label">Esta Semana</div>
            </div>
        </div>
    </div>

    <div id="proyectos-loading" style="display: none; padding: 40px; text-align: center;">
        <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #2596be;"></i>
        <p style="margin-top: 12px; color: #64748b;">Cargando proyectos...</p>
    </div>

    @if($proyectos->count() > 0)
        <div id="proyectos-table-container">
            <table class="proyectos-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Proyecto</th>
                        <th>Escuela</th>
                        <th>Docente Asesor</th>
                        <th>Fecha Inicio</th>
                        <th>Presupuesto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proyectos as $proyecto)
                        <tr data-proyecto-id="{{ $proyecto->id }}">
                            <td>
                                <span class="proyecto-codigo">{{ $proyecto->codigo }}</span>
                            </td>
                            <td>
                                <div>
                                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">
                                        {{ Str::limit($proyecto->titulo, 40) }}
                                    </div>
                                    @if($proyecto->nombre_comercial)
                                        <div style="font-size: 12px; color: #64748b;">
                                            {{ Str::limit($proyecto->nombre_comercial, 30) }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 14px; color: #64748b;">
                                    @if($proyecto->escuela)
                                        {{ $proyecto->escuela->abreviatura ?? $proyecto->escuela->nombre }}
                                    @else
                                        Sin escuela
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($proyecto->nombre_docente)
                                    <div class="proyecto-docente">
                                        <div class="docente-avatar">
                                            {{ strtoupper(substr($proyecto->nombre_docente ?? 'D', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 500; color: #1e293b; font-size: 14px;">
                                                {{ Str::limit($proyecto->nombre_docente, 25) }}
                                            </div>
                                            @if($proyecto->dni_docente)
                                                <div style="font-size: 11px; color: #64748b;">
                                                    DNI: {{ $proyecto->dni_docente }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span style="color: #94a3b8; font-style: italic;">Sin asesor</span>
                                @endif
                            </td>
                            <td>
                                <div class="fecha-texto">
                                    {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}
                                </div>
                                <div style="font-size: 11px; color: #94a3b8;">
                                    {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->diffForHumans() }}
                                </div>
                            </td>
                            <td>
                                @if($proyecto->presupuesto && $proyecto->presupuesto > 0)
                                    <div style="font-weight: 600; color: #059669;">
                                        S/. {{ number_format($proyecto->presupuesto, 2) }}
                                    </div>
                                @else
                                    <span style="color: #94a3b8;">No definido</span>
                                @endif
                            </td>
                            <td>
                                @if($proyecto->activo)
                                    <span class="estado-badge estado-activo">
                                        <i class="fas fa-check"></i> Activo
                                    </span>
                                @else
                                    <span class="estado-badge estado-inactivo">
                                        <i class="fas fa-pause"></i> Inactivo
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <button onclick="verDetalleProyecto({{ $proyecto->id }})" 
                                            class="btn-icon" 
                                            title="Ver detalles"
                                            style="padding: 6px; background: #f1f5f9; border: none; border-radius: 6px; color: #2596be; cursor: pointer;">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="editarProyecto({{ $proyecto->id }})" 
                                            class="btn-icon" 
                                            title="Editar proyecto"
                                            style="padding: 6px; background: #f1f5f9; border: none; border-radius: 6px; color: #8b5cf6; cursor: pointer;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-project-diagram"></i>
            <h3>No hay proyectos registrados</h3>
            <p>Los proyectos aparecerán aquí una vez que sean registrados en el sistema.</p>
            <div style="margin-top: 24px;">
                <button onclick="mostrarFormularioProyecto()" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Registrar Primer Proyecto
                </button>
            </div>
        </div>
    @endif

    <!-- Footer de la tabla -->
    <div style="padding: 16px 24px; background: #f8fafc; border-top: 1px solid #f1f5f9; text-align: center;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="color: #64748b; font-size: 14px;">
                Mostrando {{ $proyectos->count() }} de {{ $totalProyectos }} proyectos
            </div>
            <div style="display: flex; gap: 12px;">
                <button onclick="mostrarFormularioProyecto()" class="btn btn-success rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i>
                    NUEVO PROYECTO
                </button>
                @if($proyectos->count() > 0)
                    <button onclick="actualizarTablaProyectos()" class="btn" style="background: #f1f5f9; color: #64748b;">
                        <i class="fas fa-sync-alt"></i>
                        Actualizar
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal para formulario de proyecto -->
<div id="modalProyecto" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Nuevo Proyecto</h3>
            <button onclick="cerrarModalProyecto()" class="btn-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Aquí se cargará el formulario dinámicamente -->
        </div>
    </div>
</div>

<style>
/* Estilos para el modal */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.modal-overlay.active {
    opacity: 1;
    visibility: visible;
}

.modal-content {
    background: white;
    border-radius: 16px;
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    transform: scale(0.9) translateY(20px);
    transition: all 0.3s ease;
}

.modal-overlay.active .modal-content {
    transform: scale(1) translateY(0);
}

.modal-header {
    padding: 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    color: #1e293b;
    font-weight: 600;
}

.btn-close {
    background: none;
    border: none;
    padding: 8px;
    border-radius: 6px;
    cursor: pointer;
    color: #64748b;
    transition: all 0.2s ease;
}

.btn-close:hover {
    background: #f1f5f9;
    color: #ef4444;
}

.modal-body {
    padding: 24px;
}

.btn-icon:hover {
    transform: scale(1.1);
    transition: all 0.2s ease;
}
</style>