{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Gestión de Proyectos')
@section('page-subtitle', 'Administra todos los proyectos')

@section('content')
<div class="card">
    <div class="card-header">
        <div><!---prueba git -->
            <h3 class="card-title">
                <i class="fas fa-project-diagram" style="color: #3182ce;"></i>
                Proyectos con Potencial de Innovación
            </h3>
            <p class="card-subtitle">Últimos proyectos registrados en el sistema</p>
        </div>

        <button onclick="nuevoProyecto()" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Nuevo Proyecto
        </button>
    </div>

    <div class="card-body">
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

            {{-- Paginador personalizado --}}
            @if ($proyectos->lastPage() > 1)
                <style>
                    .custom-pagination {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        gap: 6px;
                        margin-top: 30px;
                        margin-bottom: 10px;
                    }
                    .custom-pagination a, .custom-pagination span {
                        min-width: 36px;
                        height: 36px;
                        padding: 0 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border-radius: 20px;
                        background: #f7fafc;
                        color: #3182ce;
                        font-weight: 600;
                        font-size: 16px;
                        border: none;
                        transition: background 0.2s, color 0.2s;
                        text-decoration: none;
                        box-shadow: 0 2px 8px rgba(49,130,206,0.06);
                    }
                    .custom-pagination a:hover {
                        background: #3182ce;
                        color: #fff;
                    }
                    .custom-pagination .active {
                        background: #3182ce;
                        color: #fff;
                        pointer-events: none;
                        font-weight: 700;
                    }
                    .custom-pagination .disabled {
                        color: #a0aec0;
                        background: #e2e8f0;
                        pointer-events: none;
                    }
                </style>
                <nav aria-label="Paginación de proyectos" class="custom-pagination">
                    {{-- Previous Page Link --}}
                    @if ($proyectos->onFirstPage())
                        <span class="disabled">&laquo;</span>
                    @else
                        <a href="{{ $proyectos->previousPageUrl() }}" rel="prev">&laquo;</a>
                    @endif

                    {{-- Pagination Elements --}}
                    @for ($i = 1; $i <= $proyectos->lastPage(); $i++)
                        @if ($i == $proyectos->currentPage())
                            <span class="active">{{ $i }}</span>
                        @else
                            <a href="{{ $proyectos->url($i) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Next Page Link --}}
                    @if ($proyectos->hasMorePages())
                        <a href="{{ $proyectos->nextPageUrl() }}" rel="next">&raquo;</a>
                    @else
                        <span class="disabled">&raquo;</span>
                    @endif
                </nav>
            @endif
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

<script>
function nuevoProyecto() {
    fetch('/dashboard-form-proyecto')
        .then(response => response.text())
        .then(html => {
            abrirModal('Nuevo Proyecto', html);
        });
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
    abrirModal('Editar Proyecto', `<div class='loading'><i class='fas fa-spinner'></i><p>Cargando formulario de edición...</p></div>`);
    fetch(`/dashboard-form-proyecto/${id}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('modalBody').innerHTML = html;
        });
}

function guardarProyecto(event) {
    event.preventDefault();

    document.getElementById('modalBody').innerHTML = `
        <div class="loading">
            <i class="fas fa-spinner"></i>
            <p>Guardando proyecto...</p>
        </div>
    `;

    // Simular guardado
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
</script>
@endsection
