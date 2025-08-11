{{-- resources/views/inicio.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Principal - Sistema DITT')

@section('content')
{{-- Header único y limpio del dashboard --}}
<div class="container-fluid" style="padding: 20px;">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 12px; color: white; margin-bottom: 30px;">
                <div>
                    <h1 class="mb-2" style="font-size: 2.5rem; font-weight: bold;">
                        <i class="fas fa-tachometer-alt me-3"></i>
                        Dashboard Principal
                    </h1>
                    <p class="mb-0" style="font-size: 1.1rem; opacity: 0.9;">
                        Administra todos los proyectos de innovación y transferencia tecnológica
                    </p>
                </div>
                <div class="text-end">
                    <div class="badge bg-white bg-opacity-25 text-white p-3" style="font-size: 1rem;">
                        <i class="fas fa-calendar me-2"></i>
                        {{ date('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tarjetas de estadísticas principales --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <!-- Total de Proyectos -->
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
            <div class="card-body" style="padding: 25px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -10px; right: -10px; font-size: 100px; opacity: 0.1;">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div style="position: relative; z-index: 2;">
                    <h3 style="margin: 0; font-size: 32px; font-weight: bold;">
                        {{ $proyectosCount ?? 0 }}
                    </h3>
                    <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 16px;">
                        Proyectos Activos
                    </p>
                    <small style="opacity: 0.7;">
                        <i class="fas fa-chart-line"></i>
                         {{ isset($proyectos) ? (is_iterable($proyectos) ? collect($proyectos)->where('created_at', '>=', now()->startOfMonth())->count() : 0) : 0 }} este mes
                    </small>
                </div>
            </div>
        </div>

        <!-- Proyectos en Progreso -->
        <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
            <div class="card-body" style="padding: 25px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -10px; right: -10px; font-size: 100px; opacity: 0.1;">
                    <i class="fas fa-cogs"></i>
                </div>
                <div style="position: relative; z-index: 2;">
                    <h3 style="margin: 0; font-size: 32px; font-weight: bold;">
                        {{ isset($proyectos) ? $proyectos->whereIn('id_estado_proyecto', [1, 2])->count() : 0 }}
                    </h3>
                    <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 16px;">
                        En Progreso
                    </p>
                    <small style="opacity: 0.7;">
                        <i class="fas fa-clock"></i>
                        Proyectos activos
                    </small>
                </div>
            </div>
        </div>

        <!-- Innovación -->
        <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
            <div class="card-body" style="padding: 25px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -10px; right: -10px; font-size: 100px; opacity: 0.1;">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div style="position: relative; z-index: 2;">
                    <h3 style="margin: 0; font-size: 32px; font-weight: bold;">
                        {{ isset($proyectos) ? $proyectos->where('id_tipo_proyecto', 1)->count() : 0 }}
                    </h3>
                    <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 16px;">
                        Innovación
                    </p>
                    <small style="opacity: 0.7;">
                        <i class="fas fa-rocket"></i>
                        Proyectos I+D+i
                    </small>
                </div>
            </div>
        </div>

        <!-- Usuario Activo -->
        <div class="card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
            <div class="card-body" style="padding: 25px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -10px; right: -10px; font-size: 100px; opacity: 0.1;">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div style="position: relative; z-index: 2;">
                    <h3 style="margin: 0; font-size: 24px; font-weight: bold;">
                        {{ Auth::user()->username ?? 'Usuario' }}
                    </h3>
                    <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 16px;">
                        Sesión Activa
                    </p>
                    <small style="opacity: 0.7;">
                        <i class="fas fa-clock"></i>
                        {{ date('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Widgets de Eventos y Notificaciones -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <!-- Widget de Próximos Eventos -->
        <div>
            @livewire('eventos-widget')
        </div>
        
        <!-- Widget de Notificaciones (placeholder para futuras mejoras) -->
        <div class="card h-100" style="border: none; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, #20bf55 0%, #01baef 100%); color: white; border-bottom: none;">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bell me-2"></i> Últimas Notificaciones
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <div class="list-group-item p-3 d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge rounded-circle p-2" style="background-color: #20bf55;">
                                <i class="fas fa-check"></i>
                            </span>
                        </div>
                        <div>
                            <h6 class="mb-1">Módulo de eventos actualizado</h6>
                            <small class="text-muted">Sistema actualizado con nuevas funcionalidades</small>
                        </div>
                        <small class="text-muted ms-auto">Ahora</small>
                    </div>
                    <div class="list-group-item p-3 d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge rounded-circle p-2" style="background-color: #4e73df;">
                                <i class="fas fa-info"></i>
                            </span>
                        </div>
                        <div>
                            <h6 class="mb-1">Dashboard de estadísticas disponible</h6>
                            <small class="text-muted">Nuevas visualizaciones y gráficos</small>
                        </div>
                        <small class="text-muted ms-auto">1h</small>
                    </div>
                </div>
            </div>
            <div class="card-footer text-center bg-light p-2">
                <a href="#" class="btn btn-link text-primary">Ver todas las notificaciones</a>
            </div>
        </div>
    </div>
    
    <!-- Acciones Rápidas -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
        <a href="{{ route('proyectos.create') }}" class="card action-card text-decoration-none" style="border: 2px dashed #007bff; background: #f8f9ff; cursor: pointer; transition: all 0.3s ease; padding: 0;">
            <div class="card-body" style="padding: 20px; text-align: center;">
                <i class="fas fa-plus-circle" style="font-size: 32px; color: #007bff; margin-bottom: 10px;"></i>
                <h5 style="color: #007bff; margin: 0;">Nuevo Proyecto</h5>
                <small style="color: #6c757d;">Registrar proyecto</small>
            </div>
        </a>

        <a href="{{ route('proyectos.innovacion') }}" class="card action-card text-decoration-none" style="border: 2px dashed #28a745; background: #f8fff9; cursor: pointer; transition: all 0.3s ease; padding: 0;">
            <div class="card-body" style="padding: 20px; text-align: center;">
                <i class="fas fa-lightbulb" style="font-size: 32px; color: #28a745; margin-bottom: 10px;"></i>
                <h5 style="color: #28a745; margin: 0;">Innovación</h5>
                <small style="color: #6c757d;">Gestionar I+D+i</small>
            </div>
        </a>

        <a href="{{ route('proyectos.listar') }}" class="card action-card text-decoration-none" style="border: 2px dashed #ffc107; background: #fffef8; cursor: pointer; transition: all 0.3s ease; padding: 0;">
            <div class="card-body" style="padding: 20px; text-align: center;">
                <i class="fas fa-folder-open" style="font-size: 32px; color: #ffc107; margin-bottom: 10px;"></i>
                <h5 style="color: #ffc107; margin: 0;">Ver Proyectos</h5>
                <small style="color: #6c757d;">Lista completa</small>
            </div>
        </a>

        <a href="{{ route('reportes.analytics') }}" class="card action-card text-decoration-none" style="border: 2px dashed #dc3545; background: #fff8f8; cursor: pointer; transition: all 0.3s ease; padding: 0;">
            <div class="card-body" style="padding: 20px; text-align: center;">
                <i class="fas fa-chart-bar" style="font-size: 32px; color: #dc3545; margin-bottom: 10px;"></i>
                <h5 style="color: #dc3545; margin: 0;">Reportes</h5>
                <small style="color: #6c757d;">Analytics</small>
            </div>
        </a>

        <a href="{{ route('reportes.builder') }}" class="card action-card text-decoration-none" style="border: 2px dashed #28a745; background: #f8fff8; cursor: pointer; transition: all 0.3s ease; padding: 0;">
            <div class="card-body" style="padding: 20px; text-align: center;">
                <i class="fas fa-file-excel" style="font-size: 32px; color: #28a745; margin-bottom: 10px;"></i>
                <h5 style="color: #28a745; margin: 0;">Reportes Personalizados</h5>
                <!-- <small style="color: #6c757d;">A tu medida</small> -->
            </div>
        </a>
    </div>

    <!-- Tabla de Proyectos Recientes -->
    <div class="card" style="box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-bottom: none;">
            <div style="display: flex; justify-content: between; align-items: center;">
                 <div>
                     <h3 class="card-title" style="margin: 0; color: white;">
                         <i class="fas fa-folder-open"></i>
                         Proyectos Recientes
                     </h3>
                     <p style="margin: 5px 0 0 0; opacity: 0.8; font-size: 14px;">
                         Últimos proyectos registrados en el sistema
                     </p>
                 </div>
                @if(isset($proyectos) && (is_countable($proyectos) ? count($proyectos) : (method_exists($proyectos,'count') ? $proyectos->count() : 0)) > 0)
                    <span class="badge" style="background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 20px;">
                        {{ $proyectos->count() }} proyectos
                    </span>
                @endif
            </div>
        </div>

        <div class="card-body" style="padding: 0;">
            @if(isset($proyectos) && $proyectos->count() > 0)
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #495057; border-bottom: 2px solid #dee2e6;">
                                    <i class="fas fa-hashtag" style="color: #6c757d;"></i> Código
                                </th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #495057; border-bottom: 2px solid #dee2e6;">
                                    <i class="fas fa-file-alt" style="color: #6c757d;"></i> Título del Proyecto
                                </th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #495057; border-bottom: 2px solid #dee2e6;">
                                    <i class="fas fa-graduation-cap" style="color: #6c757d;"></i> Escuela
                                </th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #495057; border-bottom: 2px solid #dee2e6;">
                                    <i class="fas fa-chalkboard-teacher" style="color: #6c757d;"></i> Docente
                                </th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #495057; border-bottom: 2px solid #dee2e6;">
                                    <i class="fas fa-calendar" style="color: #6c757d;"></i> Fecha
                                </th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #495057; border-bottom: 2px solid #dee2e6;">
                                    <i class="fas fa-flag" style="color: #6c757d;"></i> Estado
                                </th>
                                <th style="padding: 15px; text-align: center; font-weight: 600; color: #495057; border-bottom: 2px solid #dee2e6;">
                                    <i class="fas fa-cogs" style="color: #6c757d;"></i> Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proyectos as $index => $proyecto)
                            <tr style="border-bottom: 1px solid #e9ecef; transition: background-color 0.2s ease;"
                                onmouseover="this.style.backgroundColor='#f8f9fa'"
                                onmouseout="this.style.backgroundColor='transparent'">
                                <td style="padding: 15px; vertical-align: middle;">
                                    <code style="background: #e9ecef; padding: 4px 8px; border-radius: 4px; font-size: 12px; color: #495057;">
                                        {{ $proyecto->codigo ?? 'DITT-' . str_pad($proyecto->getKey(), 4, '0', STR_PAD_LEFT) }}
                                    </code>
                                </td>
                                <td style="padding: 15px; vertical-align: middle;">
                                    <div>
                                        <strong style="color: #212529; font-size: 14px;">
                                            {{ Str::limit($proyecto->titulo ?? 'Sin título', 40) }}
                                        </strong>
                                        @if($proyecto->nombre_comercial)
                                            <br>
                                            <small style="color: #6c757d; font-style: italic;">
                                                {{ Str::limit($proyecto->nombre_comercial, 30) }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 15px; vertical-align: middle;">
                                    <span style="background: #007bff; color: white; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                        {{ $proyecto->escuela->nombre ?? 'N/A' }}
                                    </span>
                                </td>
                                <td style="padding: 15px; vertical-align: middle;">
                                    <div>
                                        <strong style="color: #212529; font-size: 13px;">
                                            {{ $proyecto->nombre_docente ?? 'N/A' }}
                                        </strong>
                                        @if($proyecto->dni_docente)
                                            <br>
                                            <small style="color: #6c757d;">
                                                DNI: {{ $proyecto->dni_docente }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 15px; vertical-align: middle;">
                                    <div style="font-size: 13px;">
                                        <i class="fas fa-calendar-plus" style="color: #28a745; margin-right: 5px;"></i>
                                        {{ $proyecto->created_at ? $proyecto->created_at->format('d/m/Y') : 'N/A' }}
                                        @if($proyecto->fecha_inicio)
                                            <br>
                                            <small style="color: #6c757d;">
                                                <i class="fas fa-play" style="color: #007bff; margin-right: 3px;"></i>
                                                Inicio: {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 15px; vertical-align: middle;">
                                    @if($proyecto->estadoProyecto)
                                        <span style="background: #28a745; color: white; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            <i class="fas fa-check-circle"></i> {{ $proyecto->estadoProyecto->nombre }}
                                        </span>
                                    @else
                                        <span style="background: #6c757d; color: white; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            <i class="fas fa-question-circle"></i> Sin estado
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 15px; text-align: center; vertical-align: middle;">
                                    <div style="display: flex; gap: 5px; justify-content: center;">
                                        {{-- OPCIÓN 1: Usando getKey() que funciona con cualquier clave primaria --}}
                                        @php
                                            $projectId = $proyecto->getKey();
                                        @endphp

                                        @if($projectId)
                                            <a href="{{ route('proyectos.show', $projectId) }}"
                                               style="background: #17a2b8; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; transition: all 0.2s ease; text-decoration: none; display: inline-block;"
                                               onmouseover="this.style.background='#138496'"
                                               onmouseout="this.style.background='#17a2b8'"
                                               title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('proyectos.edit', $projectId) }}"
                                               style="background: #ffc107; color: #212529; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; transition: all 0.2s ease; text-decoration: none; display: inline-block;"
                                               onmouseover="this.style.background='#e0a800'"
                                               onmouseout="this.style.background='#ffc107'"
                                               title="Editar proyecto">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @else
                                            {{-- OPCIÓN 2: Botones deshabilitados si no hay ID --}}
                                            <span style="background: #6c757d; color: white; padding: 6px 10px; border-radius: 4px; font-size: 12px; opacity: 0.5;" title="No disponible">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                            <span style="background: #6c757d; color: white; padding: 6px 10px; border-radius: 4px; font-size: 12px; opacity: 0.5;" title="No disponible">
                                                <i class="fas fa-edit"></i>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Footer de la tabla -->
                <div style="background: #f8f9fa; padding: 15px; border-top: 1px solid #dee2e6; text-align: center;">
                    <a href="{{ route('proyectos.listar') }}"
                       class="btn btn-primary"
                       style="text-decoration: none;">
                        <i class="fas fa-list"></i> Ver todos los proyectos
                    </a>
                </div>
            @else
                <!-- Estado vacío -->
                <div style="text-align: center; padding: 60px 20px; color: #6c757d;">
                    <div style="margin-bottom: 20px;">
                        <i class="fas fa-folder-open" style="font-size: 64px; color: #dee2e6;"></i>
                    </div>
                    <h4 style="color: #495057; margin-bottom: 10px;">No hay proyectos registrados</h4>
                    <p style="margin-bottom: 30px; font-size: 16px;">
                        Comienza creando tu primer proyecto en el sistema DITT
                    </p>
                    <a href="{{ route('proyectos.create') }}"
                       class="btn btn-primary btn-lg"
                       style="text-decoration: none;">
                        <i class="fas fa-plus"></i> Crear Primer Proyecto
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Información del sistema (solo en desarrollo) -->
    @if(config('app.debug'))
    <div class="card" style="margin-top: 30px; border: 2px solid #17a2b8; background: #e7f6fd;">
        <div class="card-header" style="background: #17a2b8; color: white;">
            <h5 style="margin: 0;">
                <i class="fas fa-cog"></i>
                Información del Sistema (Modo Desarrollo)
            </h5>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <strong>Fecha/Hora:</strong><br>
                    <small>{{ date('d/m/Y H:i:s') }}</small>
                </div>
                <div>
                    <strong>Ruta Actual:</strong><br>
                    <small>{{ Route::currentRouteName() }}</small>
                </div>
                <div>
                    <strong>Usuario:</strong><br>
                    <small>{{ Auth::user()->username ?? 'No autenticado' }}</small>
                </div>
                <div>
                    <strong>Vista:</strong><br>
                    <small>resources/views/inicio.blade.php</small>
                </div>
                <div>
                    <strong>Layout:</strong><br>
                    <small>layouts/app</small>
                </div>
                <div>
                    <strong>Laravel:</strong><br>
                    <small>{{ app()->version() }}</small>
                </div>
                @if(isset($proyectos) && $proyectos->count() > 0)
                    <div>
                        <strong>ID Ejemplo:</strong><br>
                        <small>{{ $proyectos->first()->getKey() ?? 'No disponible' }}</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<style>
/* Estilos específicos para hover effects en las tarjetas de acción */
.action-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15) !important;
}

/* Animación para las tarjetas de estadísticas */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
}

/* Efectos hover para botones */
button:hover, .btn:hover {
    transform: translateY(-1px);
}

/* Responsivo para móviles */
@media (max-width: 768px) {
    .card-body {
        padding: 15px !important;
    }

    table {
        font-size: 12px;
    }

    th, td {
        padding: 8px !important;
    }

    .container-fluid {
        padding: 10px !important;
    }
}

/* Animaciones suaves */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.6s ease-out;
}
</style>

@push('scripts')
<script>
// Inicialización del dashboard
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Dashboard Principal cargado correctamente - IDs corregidos');

    // Animaciones de entrada para las tarjetas
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });

    // Efectos hover mejorados
    const actionCards = document.querySelectorAll('.action-card');
    actionCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 15px 35px rgba(0,0,0,0.1)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
});
</script>
@endpush
@endsection
