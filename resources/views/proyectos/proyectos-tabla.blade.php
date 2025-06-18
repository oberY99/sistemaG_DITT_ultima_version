{{-- resources/views/components/proyectos-tabla.blade.php --}}
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h3 style="color: #1e293b; font-size: 20px; margin-bottom: 4px;">
                <i class="fas fa-project-diagram" style="color: #2596be; margin-right: 8px;"></i>
                Proyectos con Potencial de Innovación
            </h3>
            <p style="color: #64748b;">Últimos proyectos registrados en el sistema</p>
        </div>
        
        <button onclick="nuevoProyecto()" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Nuevo Proyecto
        </button>
    </div>

    {{-- Obtener proyectos --}}
    @php
        $proyectos = \App\Models\Proyecto::with(['escuela'])
                        ->where('activo', true)
                        ->orderBy('created_at', 'desc')
                        ->take(10)
                        ->get();
    @endphp

    @if($proyectos->count() > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #64748b;">Código</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #64748b;">Proyecto</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #64748b;">Escuela</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #64748b;">Docente</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #64748b;">Fecha</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #64748b;">Estado</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #64748b;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proyectos as $proyecto)
                        <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" 
                            onmouseover="this.style.background='#f8fafc'" 
                            onmouseout="this.style.background='white'">
                            
                            <td style="padding: 12px;">
                                <span style="background: #2596be; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">
                                    {{ $proyecto->codigo }}
                                </span>
                            </td>
                            
                            <td style="padding: 12px;">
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
                            
                            <td style="padding: 12px; color: #64748b;">
                                {{ $proyecto->escuela->abreviatura ?? 'Sin escuela' }}
                            </td>
                            
                            <td style="padding: 12px;">
                                @if($proyecto->nombre_docente)
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="width: 24px; height: 24px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 10px; font-weight: bold;">
                                            {{ strtoupper(substr($proyecto->nombre_docente, 0, 2)) }}
                                        </div>
                                        <span style="font-size: 14px;">{{ Str::limit($proyecto->nombre_docente, 20) }}</span>
                                    </div>
                                @else
                                    <span style="color: #94a3b8;">Sin asesor</span>
                                @endif
                            </td>
                            
                            <td style="padding: 12px; color: #64748b; font-size: 14px;">
                                {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}
                            </td>
                            
                            <td style="padding: 12px;">
                                @if($proyecto->activo)
                                    <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        ✓ Activo
                                    </span>
                                @else
                                    <span style="background: #fef2f2; color: #dc2626; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        ⏸ Inactivo
                                    </span>
                                @endif
                            </td>
                            
                            <td style="padding: 12px;">
                                <div style="display: flex; gap: 8px;">
                                    <button onclick="verProyecto({{ $proyecto->id }})" 
                                            style="background: #f1f5f9; border: none; padding: 6px; border-radius: 4px; cursor: pointer; color: #2596be;"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="editarProyecto({{ $proyecto->id }})" 
                                            style="background: #f1f5f9; border: none; padding: 6px; border-radius: 4px; cursor: pointer; color: #8b5cf6;"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #64748b;">
                    Mostrando {{ $proyectos->count() }} de {{ \App\Models\Proyecto::where('activo', true)->count() }} proyectos
                </span>
                <button onclick="actualizarTabla()" class="btn" style="background: #f1f5f9; color: #64748b;">
                    <i class="fas fa-sync-alt"></i>
                    Actualizar
                </button>
            </div>
        </div>
    @else
        <div style="text-align: center; padding: 60px 20px; color: #64748b;">
            <i class="fas fa-project-diagram" style="font-size: 48px; margin-bottom: 16px; opacity: 0.5;"></i>
            <h3>No hay proyectos registrados</h3>
            <p>Los proyectos aparecerán aquí una vez que sean registrados.</p>
            <button onclick="nuevoProyecto()" class="btn btn-primary" style="margin-top: 20px;">
                <i class="fas fa-plus"></i>
                Registrar Primer Proyecto
            </button>
        </div>
    @endif
</div>

{{-- Modal Simple --}}
<div id="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; width: 90%; max-width: 600px; max-height: 80vh; overflow-y: auto;">
        <div style="padding: 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h3 id="modal-title">Modal</h3>
            <button onclick="cerrarModal()" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #64748b;">×</button>
        </div>
        <div id="modal-body" style="padding: 20px;">
            <!-- Contenido dinámico -->
        </div>
    </div>
</div>

<script>
function nuevoProyecto() {
    document.getElementById('modal-title').textContent = 'Nuevo Proyecto';
    document.getElementById('modal-body').innerHTML = `
        @include('components.formulario-proyecto')
    `;
    document.getElementById('modal').style.display = 'block';
}

function verProyecto(id) {
    document.getElementById('modal-title').textContent = 'Detalles del Proyecto';
    document.getElementById('modal-body').innerHTML = '<div class="loading"><i class="fas fa-spinner"></i><p>Cargando...</p></div>';
    document.getElementById('modal').style.display = 'block';
    
    // Aquí harías la petición AJAX para obtener los detalles
    setTimeout(() => {
        document.getElementById('modal-body').innerHTML = '<p>Detalles del proyecto ID: ' + id + '</p>';
    }, 1000);
}

function editarProyecto(id) {
    document.getElementById('modal-title').textContent = 'Editar Proyecto';
    document.getElementById('modal-body').innerHTML = '<div class="loading"><i class="fas fa-spinner"></i><p>Cargando formulario...</p></div>';
    document.getElementById('modal').style.display = 'block';
    
    // Aquí harías la petición AJAX para obtener el formulario de edición
    setTimeout(() => {
        document.getElementById('modal-body').innerHTML = `
            @include('components.formulario-proyecto')
        `;
    }, 1000);
}

function cerrarModal() {
    document.getElementById('modal').style.display = 'none';
}

function actualizarTabla() {
    location.reload(); // Simple: recargar la página
}

// Cerrar modal al hacer clic fuera
document.getElementById('modal').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarModal();
    }
});
</script>