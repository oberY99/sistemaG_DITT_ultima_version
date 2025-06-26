{{-- Tabla de Equipos/Participantes agrupados por proyecto --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">
                <i class="fas fa-users" style="color: #3182ce;"></i>
                Equipos y Participantes por Proyecto
            </h3>
            <p class="card-subtitle">Listado de integrantes agrupados por proyecto</p>
        </div>
    </div>
    <div class="card-body">
        @if(isset($proyectos) && $proyectos->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Proyecto</th>
                        <th>Asesor</th>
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
                                    {{ $proyecto->asesor ?? 'Sin asignar' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-outline-secondary btn-sm" onclick="verIntegrantes({{ $¿proyecto->id ?? 0}})" title="Ver integrantes">
                                    <i class="fas fa-users"></i>
                                </button>



                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h3>No hay proyectos ni equipos registrados</h3>
                <p>Registra proyectos y agrega integrantes para verlos aquí.</p>
            </div>
        @endif
        <!-- Modal simple para mostrar integrantes -->
        <div class="modal fade" id="modalIntegrantes" tabindex="-1" aria-labelledby="modalIntegrantesLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="background: #f7fafc; border-bottom: 1px solid #e2e8f0;">
                        <h4 class="modal-title" id="modalIntegrantesLabel" style="font-weight: bold; color: #2d3748;">Detalles de Integrantes</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body" id="modalIntegrantesBody" style="padding: 32px 32px 16px 32px; min-height: 180px;">
                        <!-- Aquí se cargan los integrantes por JS -->
                    </div>
                    <div class="modal-footer" style="background: #f7fafc; border-top: 1px solid #e2e8f0; justify-content: flex-end;">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js">
    // Datos de integrantes por proyecto (incrusta en JS para demo, en real usar AJAX o dataset)
    const integrantesPorProyecto = {
        @foreach($proyectos as $proyecto)
            {{ $proyecto->id }}: [
                @foreach($proyecto->integrantes as $integrante)
                    {
                        nombre: @json($integrante->nombre),
                        rol: @json($integrante->rol),
                        email: @json($integrante->email),
                        telefono: @json($integrante->telefono)
                    },
                @endforeach
            ],
        @endforeach
    };

    window.verIntegrantes = function(id) {
        const integrantes = integrantesPorProyecto[id] || [];
        let html = '';
        if (integrantes.length > 0) {
            html += '<div style="margin-bottom: 20px;">';
            html += '<table class="table table-bordered table-striped table-sm">';
            html += '<thead style="background: #f7fafc;"><tr><th>Nombre</th></tr></thead><tbody>';
            integrantes.forEach(function(i) {
                html += `<tr><td>${i.nombre}</td></tr>`;
            });
            html += '</tbody></table>';
            html += '</div>';
        } else {
            html += '<div class="text-center text-muted">No hay integrantes registrados para este proyecto.</div>';
        }
        document.getElementById('modalIntegrantesBody').innerHTML = html;
        var modal = new bootstrap.Modal(document.getElementById('modalIntegrantes'));
        modal.show();
    }
</script>
</div>



<script>

    function actualizarTablaequipos() {
        location.reload();
    }

    // Funciones de compatibilidad
    function cargarEquipos() {
        navegarA('equipos-listar');
    }

    function cargarTablaEquipos() {
        navegarA('equipos-listar');
    }
</script>
