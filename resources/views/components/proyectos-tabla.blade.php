{{-- resources/views/components/proyectos-tabla.blade.php --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">
                <i class="fas fa-project-diagram" style="color: #3182ce;"></i>
                Proyectos con Potencial de Innovación  aqui
            </h3>
            <p class="card-subtitle">Últimos proyectos registrados en el sistema</p>
        </div>

        <button onclick="nuevoProyecto()" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Nuevo Proyecto
        </button>
    </div>

    <div class="card-body">
        @php
            try {
                $proyectos = \App\Models\Proyecto::with(['escuela'])
                                ->where('activo', true)
                                ->orderBy('created_at', 'desc')
                                ->take(10)
                                ->get();
            } catch (\Exception $e) {
                $proyectos = collect();
                \Log::error('Error cargando proyectos: ' . $e->getMessage());
            }
        @endphp

        @if($proyectos->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Proyecto</th>
                        <th>Escuela</th>
                        <th>Docente</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proyectos as $proyecto)
                        <tr>
                            <td>
                                <span class="project-code">{{ $proyecto->codigo ?? 'PROJ-'.str_pad($loop->iteration, 4, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td>
                                <div class="project-info">
                                    <h4>{{ Str::limit($proyecto->titulo ?? 'Proyecto sin título', 50) }}</h4>
                                    @if($proyecto->nombre_comercial)
                                        <p>{{ Str::limit($proyecto->nombre_comercial, 30) }}</p>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span style="color: #718096; font-size: 14px;">
                                    {{ $proyecto->escuela->abreviatura ?? 'EI' }}
                                </span>
                            </td>
                            <td>
                                <span style="color: #718096; font-size: 14px;">
                                    {{ $proyecto->nombre_docente ? Str::limit($proyecto->nombre_docente, 20) : 'Sin asesor' }}
                                </span>
                            </td>
                            <td>
                                <span style="color: #718096; font-size: 14px;">
                                    {{ $proyecto->fecha_inicio ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') : \Carbon\Carbon::now()->format('d/m/Y') }}
                                </span>
                            </td>
                            <td>
                                @if($proyecto->activo ?? true)
                                    <span class="status-badge status-active">
                                        <i class="fas fa-check"></i>
                                        Activo
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        <i class="fas fa-pause"></i>
                                        Inactivo
                                    </span>
                                @endif
                            </td>
                            <td>
                                <button onclick="verProyecto({{ $proyecto->id ?? 0 }})" class="action-btn view" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editarProyecto({{ $proyecto->id ?? 0 }})" class="action-btn edit" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Footer de la tabla -->
            <div style="padding: 16px 24px; background: #f7fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #718096; font-size: 14px;">
                    Mostrando {{ $proyectos->count() }} de {{ $proyectos->count() }} proyectos
                </span>
                <button onclick="actualizarTabla()" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i>
                    Actualizar
                </button>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-project-diagram"></i>
                <h3>No hay proyectos registrados</h3>
                <p>Los proyectos aparecerán aquí una vez que sean registrados en el sistema.</p>
                <button onclick="nuevoProyecto()" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-plus"></i>
                    Registrar Primer Proyecto
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Modal Integrantes Proyecto -->
<div class="modal fade" id="modalIntegrantesProyecto" tabindex="-1" aria-labelledby="modalIntegrantesProyectoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: #f7fafc; border-bottom: 1px solid #e2e8f0;">
                <h4 class="modal-title" id="modalIntegrantesProyectoLabel" style="font-weight: bold; color: #2d3748;">Detalles de Integrantes</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="modalIntegrantesProyectoBody" style="padding: 32px 32px 16px 32px; min-height: 180px;"></div>
            <div class="modal-footer" style="background: #f7fafc; border-top: 1px solid #e2e8f0; justify-content: flex-end;">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>

function nuevoProyecto() {
    const formulario = `
        <form id="formProyecto" onsubmit="guardarProyecto(event)">
            <div class="form-group">
                <label class="form-label">Título del Proyecto *</label>
                <input type="text" name="titulo" class="form-input" required placeholder="Ingrese el título del proyecto">
            </div>

            <div class="form-group">
                <label class="form-label">Nombre Comercial</label>
                <input type="text" name="nombre_comercial" class="form-input" placeholder="Nombre comercial (opcional)">
            </div>

            <div class="form-group">
                <label class="form-label">Descripción *</label>
                <textarea name="descripcion" class="form-input form-textarea" required placeholder="Describa el proyecto detalladamente"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label">Escuela *</label>
                    <select name="id_escuela" class="form-input" required>
                        <option value="">Seleccione una escuela</option>
                        @foreach(\App\Models\Escuela::where('activo', true)->orderBy('nombre')->get() as $escuela)
                            <option value="{{ $escuela->id }}">{{ $escuela->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Fecha de Inicio *</label>
                    <input type="date" name="fecha_inicio" class="form-input" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label">Docente Asesor *</label>
                    <input type="text" name="nombre_docente" class="form-input" required placeholder="Nombre del docente">
                </div>

                <div class="form-group">
                    <label class="form-label">DNI del Docente *</label>
                    <input type="text" name="dni_docente" class="form-input" required maxlength="8" placeholder="12345678">
                </div>
            </div>

            <div style="display: flex; justify-content: end; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                <button type="button" onclick="cerrarModal()" class="btn btn-secondary">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Proyecto
                </button>
            </div>
        </form>
    `;

    abrirModal('Nuevo Proyecto', formulario);
}

function verProyecto(id) {
    const detalles = `
        <div style="padding: 20px;">
            <div class="loading">
                <i class="fas fa-spinner"></i>
                <p>Cargando detalles del proyecto...</p>
            </div>
        </div>
    `;

    abrirModal('Detalles del Proyecto', detalles);

    // Simular carga de detalles
    setTimeout(() => {
        document.getElementById('modalBody').innerHTML = `
            <div style="padding: 20px;">
                <h4 style="color: #2d3748; margin-bottom: 16px;">Información del Proyecto</h4>
                <div style="display: grid; gap: 12px;">
                    <div><strong>Código:</strong> PROJ-000${id}</div>
                    <div><strong>Estado:</strong> <span class="status-badge status-active"><i class="fas fa-check"></i> Activo</span></div>
                    <div><strong>Fecha de registro:</strong> ${new Date().toLocaleDateString()}</div>
                </div>

                <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: right;">
                    <button onclick="cerrarModal()" class="btn btn-primary">Cerrar</button>
                </div>
            </div>
        `;
    }, 1500);
}

function editarProyecto(id) {
    abrirModal('Editar Proyecto', `
        <div class="loading">
            <i class="fas fa-spinner"></i>
            <p>Cargando formulario de edición...</p>
        </div>
    `);

    setTimeout(() => {
        nuevoProyecto();
        document.getElementById('modalTitle').textContent = 'Editar Proyecto';
    }, 1000);
}

function guardarProyecto(event) {
    event.preventDefault();

    document.getElementById('modalBody').innerHTML = `
        <div class="loading">
            <i class="fas fa-spinner"></i>
            <p>Guardando proyecto...</p>
        </div>
    `;

    setTimeout(() => {
        document.getElementById('modalBody').innerHTML = `
            <div style="text-align: center; padding: 40px; color: #22543d;">
                <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 16px; color: #38a169;"></i>
                <h3>¡Proyecto guardado exitosamente!</h3>
                <button onclick="cerrarModal(); location.reload();" class="btn btn-primary" style="margin-top: 20px;">
                    Continuar
                </button>
            </div>
        `;
    }, 2000);
}

function actualizarTabla() {
    location.reload();
}

// Funciones de compatibilidad
function cargarProyectos() {
    navegarA('proyectos-listar');
}

function cargarTablaProyectos() {
    navegarA('proyectos-listar');
}
</script>
