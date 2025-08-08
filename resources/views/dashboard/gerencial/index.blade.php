@extends('layouts.app')

@section('title', 'Dashboard Gerencial - POI DITT')

@section('content')
<div class="dashboard-gerencial-container">
    {{-- DEBUG: Visualización de datos crudos para depuración --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-info mb-3">
                <div class="card-header bg-info text-white">Datos crudos enviados al dashboard (debug)</div>
                <div class="card-body">
                    <pre id="debugGraficosPoi" style="font-size:13px;max-height:350px;overflow:auto;background:#f8f9fa;border-radius:6px;padding:10px;"></pre>
                </div>
            </div>
        </div>
    </div>
    {{-- Header del Dashboard --}}
    <div class="dashboard-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-chart-line text-primary"></i>
                    Dashboard Gerencial POI - DITT UNHEVAL
                </h1>
                <p class="text-muted">Programa Operativo Institucional 2025</p>
            </div>
            <div class="col-md-4 text-right">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="actualizarDashboard()">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" onclick="exportarDatos()">
                        <i class="fas fa-download"></i> Exportar
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Indicadores KPI Generales --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Tareas POI
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $estadisticasGenerales['total_tareas_poi'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Tareas Completadas
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $estadisticasGenerales['tareas_completadas'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Promedio Cumplimiento
                            </div>
                            <div class="row no-gutters align-items-center justify-content-center">
                                <div class="col-auto">
                                    <canvas id="gaugeCumplimiento" width="100" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Tareas Retrasadas
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $estadisticasGenerales['tareas_retrasadas'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Indicadores por Temática (Mejorado) --}}
    <div class="row mb-4">
        <div class="col-12 mb-3">
            <h4 class="text-gray-800">
                <i class="fas fa-layer-group text-info"></i>
                Indicadores por Temática
            </h4>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow border-0 border-left-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h5 class="card-title text-info mb-1">
                                <i class="fas fa-lightbulb"></i>
                                Innovación
                            </h5>
                            <div class="text-muted small mb-2">Avance promedio</div>
                            <div class="h4 text-dark font-weight-bold mb-0">
                                {{ $tematicas['innovacion']['avance'] ?? '32.3' }}%
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="circular-progress-small"
                                 data-percentage="{{ $tematicas['innovacion']['avance'] ?? 32.3 }}"
                                 style="--color: #17a2b8;">
                                <span>{{ $tematicas['innovacion']['avance'] ?? '32.3' }}%</span>
                            </div>
                        </div>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-info" role="progressbar"
                             style="width: {{ $tematicas['innovacion']['avance'] ?? 32.3 }}%">
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted">Tareas</small>
                            <div class="font-weight-bold">{{ $tematicas['innovacion']['total'] ?? 0 }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Completadas</small>
                            <div class="font-weight-bold text-success">{{ $tematicas['innovacion']['completadas'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow border-0 border-left-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h5 class="card-title text-warning mb-1">
                                <i class="fas fa-exchange-alt"></i>
                                Transferencia Tecnológica
                            </h5>
                            <div class="text-muted small mb-2">Avance promedio</div>
                            <div class="h4 text-dark font-weight-bold mb-0">
                                {{ $tematicas['transferencia']['avance'] ?? '37.5' }}%
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="circular-progress-small"
                                 data-percentage="{{ $tematicas['transferencia']['avance'] ?? 37.5 }}"
                                 style="--color: #ffc107;">
                                <span>{{ $tematicas['transferencia']['avance'] ?? '37.5' }}%</span>
                            </div>
                        </div>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-warning" role="progressbar"
                             style="width: {{ $tematicas['transferencia']['avance'] ?? 37.5 }}%">
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted">Tareas</small>
                            <div class="font-weight-bold">{{ $tematicas['transferencia']['total'] ?? 0 }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Completadas</small>
                            <div class="font-weight-bold text-success">{{ $tematicas['transferencia']['completadas'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow border-0 border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h5 class="card-title text-success mb-1">
                                <i class="fas fa-shield-alt"></i>
                                Propiedad Intelectual
                            </h5>
                            <div class="text-muted small mb-2">Avance promedio</div>
                            <div class="h4 text-dark font-weight-bold mb-0">
                                {{ $tematicas['propiedad']['avance'] ?? '83.3' }}%
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="circular-progress-small"
                                 data-percentage="{{ $tematicas['propiedad']['avance'] ?? 83.3 }}"
                                 style="--color: #28a745;">
                                <span>{{ $tematicas['propiedad']['avance'] ?? '83.3' }}%</span>
                            </div>
                        </div>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar"
                             style="width: {{ $tematicas['propiedad']['avance'] ?? 83.3 }}%">
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted">Tareas</small>
                            <div class="font-weight-bold">{{ $tematicas['propiedad']['total'] ?? 0 }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Completadas</small>
                            <div class="font-weight-bold text-success">{{ $tematicas['propiedad']['completadas'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sección de Tareas POI --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-tasks"></i> Tareas POI
                    </h6>
                    <div>
                        <button class="btn btn-sm btn-primary" onclick="cargarTareasPoi()" title="Actualizar">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="tareasPoiContainer">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-info-circle"></i> Presiona el botón de actualizar para cargar las tareas POI
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cuadros por Área (Mejorado) --}}
    <div class="row mb-4">
        <div class="col-12 mb-3">
            <h4 class="text-gray-800">
                <i class="fas fa-building text-primary"></i>
                Indicadores por Área Académica
            </h4>
        </div>

        @if(isset($cuadrosPorArea) && count($cuadrosPorArea) > 0)
            @foreach($cuadrosPorArea as $i => $cuadro)
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h6 class="card-title font-weight-bold text-dark mb-2">
                                        <i class="fas fa-layer-group text-primary mr-2"></i>
                                        {{ $cuadro['nombre'] }}
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        <span class="badge badge-light border" style="font-size:0.85em;">
                                            <i class="fas fa-tasks"></i> {{ $cuadro['total'] }} tareas
                                        </span>
                                        <span class="badge badge-success" style="font-size:0.85em;">
                                            <i class="fas fa-check"></i> {{ $cuadro['completadas'] }} completadas
                                        </span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="gauge-container">
                                        <canvas id="gauge-area-{{ $i }}" width="80" height="40"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="progress mb-2" style="height: 10px;">
                                <div class="progress-bar {{ $cuadro['avance'] >= 75 ? 'bg-success' : ($cuadro['avance'] >= 50 ? 'bg-info' : ($cuadro['avance'] >= 25 ? 'bg-warning' : 'bg-danger')) }}"
                                     role="progressbar"
                                     style="width: {{ $cuadro['avance'] }}%;">
                                    <small class="text-white font-weight-bold">{{ $cuadro['avance'] }}%</small>
                                </div>
                            </div>
                            <div class="text-center">
                                <small class="text-muted">Avance promedio</small>
                                <div class="h5 font-weight-bold">
                                    {{ $cuadro['avance'] }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i>
                    No hay datos de áreas disponibles en este momento.
                </div>
            </div>
        @endif
    </div>

    {{-- Cuadros por Temática Detallada --}}
    @if(isset($cuadrosPorTematica) && count($cuadrosPorTematica) > 0)
    <div class="row mb-4">
        <div class="col-12 mb-3">
            <h4 class="text-gray-800">
                <i class="fas fa-tags text-secondary"></i>
                Detalle por Temática Específica
            </h4>
        </div>
        @foreach($cuadrosPorTematica as $i => $cuadro)
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <h6 class="card-title font-weight-bold text-dark mb-2">
                            <i class="fas fa-tags text-secondary mr-2"></i>
                            {{ $cuadro['nombre'] }}
                        </h6>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">Tareas:</span>
                                <span class="badge badge-light">{{ $cuadro['total'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">Completadas:</span>
                                <span class="badge badge-success">{{ $cuadro['completadas'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">Avance:</span>
                                <span class="badge {{ $cuadro['avance'] >= 80 ? 'badge-success' : ($cuadro['avance'] >= 40 ? 'badge-warning' : 'badge-danger') }}">
                                    {{ $cuadro['avance'] }}%
                                </span>
                            </div>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar {{ $cuadro['avance'] >= 80 ? 'bg-success' : ($cuadro['avance'] >= 40 ? 'bg-warning' : 'bg-danger') }}"
                                 role="progressbar"
                                 style="width: {{ $cuadro['avance'] }}%;">
                                <small class="text-white font-weight-bold">{{ $cuadro['avance'] }}%</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    {{-- Tabla de Tareas con Filtros --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list text-primary"></i>
                        Listado de Tareas POI
                    </h5>
                    <div class="d-flex gap-2">
                        <select id="filtroArea" class="form-control form-control-sm" style="width: auto;">
                            <option value="">Todas las áreas</option>
                            @if(isset($areas))
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                                @endforeach
                            @endif
                        </select>
                        <select id="filtroEstado" class="form-control form-control-sm" style="width: auto;">
                            <option value="">Todos los estados</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="en_proceso">En Proceso</option>
                            <option value="completada">Completada</option>
                            <option value="retrasada">Retrasada</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Área</th>
                                    <th>Temática</th>
                                    <th>Tarea</th>
                                    <th>Responsable</th>
                                    <th>Estado</th>
                                    <th>Avance</th>
                                    <th>Fecha Límite</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyTareasPoi">
                                <tr>
                                    <td colspan='7' class='text-center text-muted py-4'>
                                        <i class='fas fa-spinner fa-spin'></i> Cargando tareas...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Gráficos Mejorados --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Avance por Área</h6>
                    <button class="btn btn-sm btn-outline-primary" onclick="exportarGrafico('areaChart')">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="areaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Estado de Tareas</h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar">
                        <canvas id="estadoChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Progreso de Tareas a lo Largo del Tiempo</h6>
                    <button class="btn btn-sm btn-outline-primary" onclick="exportarGrafico('trendChart')">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal para detalles de área --}}
<div class="modal fade" id="areaDetalleModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de Área</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="areaDetalleContent">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin fa-3x"></i>
                    <p>Cargando...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Mostrar datos crudos en el dashboard para depuración visual
document.addEventListener('DOMContentLoaded', function() {
    const debugDiv = document.getElementById('debugGraficosPoi');
    if (debugDiv) {
        if (!graficos || Object.keys(graficos).length === 0) {
            debugDiv.textContent = '⚠️ No se recibieron datos crudos para los gráficos (null o vacío).';
            debugDiv.style.color = '#dc3545';
        } else {
            debugDiv.textContent = JSON.stringify(graficos, null, 2);
            debugDiv.style.color = '#212529';
        }
    }
});
// Variables globales para los gráficos
let areaChart, estadoChart, trendChart;
const graficos = @json($graficosAvanzadosPoi ?? []);
console.log('Graficos recibidos:', graficos);
if (graficos.por_area) console.log('por_area:', graficos.por_area);
if (graficos.por_estado) console.log('por_estado:', graficos.por_estado);
if (graficos.por_mes) console.log('por_mes:', graficos.por_mes);

// Inicializar dashboard al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM completamente cargado, iniciando funciones...');
    
    // Inicializar manejadores de eventos
    const filtroArea = document.getElementById('filtroArea');
    const filtroEstado = document.getElementById('filtroEstado');
    
    if (filtroArea) filtroArea.addEventListener('change', actualizarTablaTareas);
    if (filtroEstado) filtroEstado.addEventListener('change', actualizarTablaTareas);
    
    // Inicializar gráficos
    console.log('Inicializando gráficos...');
    try {
        inicializarGraficos();
        inicializarGaugesAreas();
    } catch (error) {
        console.error('Error al inicializar gráficos:', error);
    }
    
    // Cargar tareas POI
    console.log('Cargando tareas POI...');
    try {
        cargarTareasPoi();
    } catch (error) {
        console.error('Error al cargar tareas POI:', error);
    }
});

// Actualizar tabla de tareas
function actualizarTablaTareas() {
    const filtroArea = document.getElementById('filtroArea');
    const filtroEstado = document.getElementById('filtroEstado');
    const tbody = document.getElementById('tbodyTareasPoi');

    if (!filtroArea || !filtroEstado || !tbody) {
        console.error('Elementos no encontrados en el DOM');
        return;
    }

    const areaId = filtroArea.value;
    const estado = filtroEstado.value;

    tbody.innerHTML = `<tr><td colspan='7' class='text-center text-muted py-4'><i class='fas fa-spinner fa-spin'></i> Cargando tareas...</td></tr>`;

    fetch(`{{ url('/dashboard/gerencial/poi-tareas') }}?area_id=${areaId}&estado=${estado}`)
        .then(r => r.json())
        .then(res => {
            if (res.data && res.data.length > 0) {
                tbody.innerHTML = res.data.map(t => `
                    <tr style="cursor:pointer;" onclick="window.location.href='/poi/${t.id}'">
                        <td>${t.area?.nombre ?? '-'}</td>
                        <td>${t.area_tematica_nombre ?? '-'}</td>
                        <td><a href="/poi/${t.id}" class="text-decoration-none text-primary">${t.tarea_operativa_poi_2025 ?? '-'}</a></td>
                        <td>${t.usuario?.persona?.nombres ?? 'Sin asignar'}</td>
                        <td><span class="badge badge-${t.estado === 'completada' ? 'success' : t.estado === 'retrasada' ? 'danger' : t.estado === 'en_proceso' ? 'info' : 'secondary'}">${t.estado?.replace('_',' ') ?? '-'}</span></td>
                        <td><span class="badge badge-light text-dark">${t.porcentaje_cumplimiento ?? 0}%</span></td>
                        <td>${t.fecha_limite ? new Date(t.fecha_limite).toLocaleDateString() : '-'}</td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = `<tr><td colspan='7' class='text-center text-muted py-4'><i class='fas fa-tasks'></i> Sin tareas para mostrar</td></tr>`;
            }
        })
        .catch(() => {
            tbody.innerHTML = `<tr><td colspan='7' class='text-center text-danger py-4'><i class='fas fa-exclamation-triangle'></i> Error al cargar tareas</td></tr>`;
        });
}

// Inicializar mini-gauges para cada área
function inicializarGaugesAreas() {
    @if(isset($cuadrosPorArea))
        @foreach($cuadrosPorArea as $i => $cuadro)
        try {
            const canvas = document.getElementById('gauge-area-{{ $i }}');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                const avance = {{ $cuadro['avance'] }};

                ctx.clearRect(0, 0, canvas.width, canvas.height);

                const centerX = 40;
                const centerY = 35;
                const radius = 30;

                ctx.beginPath();
                ctx.arc(centerX, centerY, radius, Math.PI, 0, false);
                ctx.lineWidth = 8;
                ctx.strokeStyle = '#e9ecef';
                ctx.stroke();

                ctx.beginPath();
                ctx.arc(centerX, centerY, radius, Math.PI, Math.PI + Math.PI * (avance/100), false);
                ctx.lineWidth = 8;
                ctx.strokeStyle = avance >= 75 ? '#28a745' : (avance >= 50 ? '#17a2b8' : (avance >= 25 ? '#ffc107' : '#dc3545'));
                ctx.stroke();

                ctx.fillStyle = '#495057';
                ctx.font = 'bold 10px Arial';
                ctx.textAlign = 'center';
                ctx.fillText(avance + '%', centerX, centerY + 4);
            }
        } catch(e) {
            console.error('Error inicializando gauge área {{ $i }}:', e);
        }
        @endforeach
    @endif
}

// Inicializar gráficos principales
function inicializarGraficos() {
    // Gráfico de barras apiladas - Avance por área
    const areaCanvas = document.getElementById('areaChart');
    console.log('areaCanvas:', areaCanvas);
    if (!areaCanvas) {
        console.error('No se encontró el canvas areaChart en el DOM');
    }
    if (graficos.por_area && Array.isArray(graficos.por_area)) {
        console.log('Datos para gráfico de área:', graficos.por_area);
        if (graficos.por_area.length === 0 || graficos.por_area.every(a => a.pendiente === 0 && a.en_proceso === 0 && a.completada === 0 && a.retrasada === 0)) {
            areaCanvas.style.display = 'none';
            let msgDiv = document.getElementById('areaChartMsg');
            if (!msgDiv) {
                msgDiv = document.createElement('div');
                msgDiv.id = 'areaChartMsg';
                msgDiv.className = 'alert alert-warning mt-2';
                areaCanvas.parentElement.appendChild(msgDiv);
            }
            msgDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Todos los datos de avance por área son cero o vacíos. El gráfico puede aparecer en blanco.';
        }
        areaCanvas.height = 320;
        const areaCtx = areaCanvas.getContext('2d');
        areaChart = new Chart(areaCtx, {
            type: 'bar',
            data: {
                labels: graficos.por_area.map(item => item.area),
                datasets: [
                    {
                        label: 'Pendiente',
                        data: graficos.por_area.map(item => item.pendiente),
                        backgroundColor: '#ffc107',
                        borderWidth: 1,
                        borderRadius: 8,
                    },
                    {
                        label: 'En Proceso',
                        data: graficos.por_area.map(item => item.en_proceso),
                        backgroundColor: '#17a2b8',
                        borderWidth: 1,
                        borderRadius: 8,
                    },
                    {
                        label: 'Completada',
                        data: graficos.por_area.map(item => item.completada),
                        backgroundColor: '#28a745',
                        borderWidth: 1,
                        borderRadius: 8,
                    },
                    {
                        label: 'Retrasada',
                        data: graficos.por_area.map(item => item.retrasada),
                        backgroundColor: '#dc3545',
                        borderWidth: 1,
                        borderRadius: 8,
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { usePointStyle: true }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.x} tareas`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        title: { display: true, text: 'Número de Tareas' }
                    },
                    y: {
                        stacked: true,
                        title: { display: true, text: 'Áreas' }
                    }
                }
            }
        });
        // Mostrar canvas si hay datos
        if (!(graficos.por_area.length === 0 || graficos.por_area.every(a => a.pendiente === 0 && a.en_proceso === 0 && a.completada === 0 && a.retrasada === 0))) {
            areaCanvas.style.display = '';
            let msgDiv = document.getElementById('areaChartMsg');
            if (msgDiv) msgDiv.style.display = 'none';
        }
    } else {
        areaCanvas.style.display = 'none';
        let msgDiv = document.getElementById('areaChartMsg');
        if (!msgDiv) {
            msgDiv = document.createElement('div');
            msgDiv.id = 'areaChartMsg';
            msgDiv.className = 'text-center text-muted py-4';
            areaCanvas.parentElement.appendChild(msgDiv);
        }
        msgDiv.innerHTML = '<i class="fas fa-chart-bar"></i><br>Sin datos para mostrar';
    }

    // Gráfico polar - Estado de tareas
    const estadoCanvas = document.getElementById('estadoChart');
    console.log('estadoCanvas:', estadoCanvas);
    if (!estadoCanvas) {
        console.error('No se encontró el canvas estadoChart en el DOM');
    }
    if (graficos.por_estado && typeof graficos.por_estado === 'object') {
        console.log('Datos para gráfico de estado:', graficos.por_estado);
        if (Object.values(graficos.por_estado).every(v => v === 0)) {
            estadoCanvas.style.display = 'none';
            let msgDiv = document.getElementById('estadoChartMsg');
            if (!msgDiv) {
                msgDiv = document.createElement('div');
                msgDiv.id = 'estadoChartMsg';
                msgDiv.className = 'alert alert-warning mt-2';
                estadoCanvas.parentElement.appendChild(msgDiv);
            }
            msgDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Todos los datos de estado de tareas son cero. El gráfico puede aparecer en blanco.';
        }
        estadoCanvas.height = 220;
        const estadoCtx = estadoCanvas.getContext('2d');
        estadoChart = new Chart(estadoCtx, {
            type: 'polarArea',
            data: {
                labels: Object.keys(graficos.por_estado).map(estado =>
                    estado.charAt(0).toUpperCase() + estado.slice(1).replace('_', ' ')
                ),
                datasets: [{
                    data: Object.values(graficos.por_estado),
                    backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#dc3545'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 15, usePointStyle: true }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((context.parsed / total) * 100);
                                return `${context.label}: ${context.parsed} (${percentage}%)`;
                            }
                        }
                    }
                },
                onClick: (event, elements) => {
                    if (elements.length > 0) {
                        const index = elements[0].index;
                        const status = Object.keys(graficos.por_estado)[index];
                        document.getElementById('filtroEstado').value = status;
                        actualizarTablaTareas();
                    }
                }
            }
        });
        // Mostrar canvas si hay datos
        if (!Object.values(graficos.por_estado).every(v => v === 0)) {
            estadoCanvas.style.display = '';
            let msgDiv = document.getElementById('estadoChartMsg');
            if (msgDiv) msgDiv.style.display = 'none';
        }
    } else {
        estadoCanvas.style.display = 'none';
        let msgDiv = document.getElementById('estadoChartMsg');
        if (!msgDiv) {
            msgDiv = document.createElement('div');
            msgDiv.id = 'estadoChartMsg';
            msgDiv.className = 'text-center text-muted py-4';
            estadoCanvas.parentElement.appendChild(msgDiv);
        }
        msgDiv.innerHTML = '<i class="fas fa-chart-pie"></i><br>Sin datos para mostrar';
    }

    // Gráfico de líneas - Tendencia de tareas completadas
    const trendCanvas = document.getElementById('trendChart');
    console.log('trendCanvas:', trendCanvas);
    if (!trendCanvas) {
        console.error('No se encontró el canvas trendChart en el DOM');
    }
    if (graficos.por_mes && Array.isArray(graficos.por_mes)) {
        console.log('Datos para gráfico de mes:', graficos.por_mes);
        if (graficos.por_mes.length === 0 || graficos.por_mes.every(m => m.completadas === 0)) {
            trendCanvas.style.display = 'none';
            let msgDiv = document.getElementById('trendChartMsg');
            if (!msgDiv) {
                msgDiv = document.createElement('div');
                msgDiv.id = 'trendChartMsg';
                msgDiv.className = 'alert alert-warning mt-2';
                trendCanvas.parentElement.appendChild(msgDiv);
            }
            msgDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Todos los datos de tareas completadas por mes son cero o vacíos. El gráfico puede aparecer en blanco.';
        }
        trendCanvas.height = 320;
        const trendCtx = trendCanvas.getContext('2d');
        trendChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: graficos.por_mes.map(item => item.mes),
                datasets: [{
                    label: 'Tareas Completadas',
                    data: graficos.por_mes.map(item => item.completadas),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.2)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#28a745',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Tareas Completadas: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    x: { title: { display: true, text: 'Mes' } },
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Número de Tareas Completadas' }
                    }
                }
            }
        });
        // Mostrar canvas si hay datos
        if (!(graficos.por_mes.length === 0 || graficos.por_mes.every(m => m.completadas === 0))) {
            trendCanvas.style.display = '';
            let msgDiv = document.getElementById('trendChartMsg');
            if (msgDiv) msgDiv.style.display = 'none';
        }
    } else {
        trendCanvas.style.display = 'none';
        let msgDiv = document.getElementById('trendChartMsg');
        if (!msgDiv) {
            msgDiv = document.createElement('div');
            msgDiv.id = 'trendChartMsg';
            msgDiv.className = 'text-center text-muted py-4';
            trendCanvas.parentElement.appendChild(msgDiv);
        }
        msgDiv.innerHTML = '<i class="fas fa-chart-line"></i><br>Sin datos para mostrar';
    }

    // Gráfico de gauge - Promedio Cumplimiento
    const gaugeCanvas = document.getElementById('gaugeCumplimiento');
    if (gaugeCanvas) {
        const gaugeCtx = gaugeCanvas.getContext('2d');
        const promedio = {{ $estadisticasGenerales['promedio_cumplimiento_general'] ?? 0 }};
        new Chart(gaugeCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [promedio, 100 - promedio],
                    backgroundColor: [
                        promedio >= 75 ? '#28a745' : (promedio >= 50 ? '#17a2b8' : (promedio >= 25 ? '#ffc107' : '#dc3545')),
                        '#e9ecef'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                circumference: 180,
                rotation: -90,
                cutout: '80%',
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: false },
                    title: {
                        display: true,
                        text: `${promedio}%`,
                        position: 'bottom',
                        font: { size: 16, weight: 'bold' },
                        color: '#495057'
                    }
                }
            }
        });
    }
}

// Inicializar progress circular pequeño
function inicializarCircularProgress() {
    document.querySelectorAll('.circular-progress-small').forEach(function(element) {
        const percentage = parseFloat(element.getAttribute('data-percentage')) || 0;
        const color = element.style.getPropertyValue('--color') || '#007bff';

        const gradient = `conic-gradient(${color} ${percentage * 3.6}deg, #e9ecef 0deg)`;
        element.style.background = gradient;
        element.style.borderRadius = '50%';
        element.style.width = '50px';
        element.style.height = '50px';
        element.style.display = 'flex';
        element.style.alignItems = 'center';
        element.style.justifyContent = 'center';
        element.style.fontSize = '10px';
        element.style.fontWeight = 'bold';
        element.style.color = '#fff';
        element.style.textShadow = '1px 1px 2px rgba(0,0,0,0.5)';
    });
}

// Abrir modal de detalle de área
function abrirAreaDetalle(areaId) {
    $('#areaDetalleModal').modal('show');
    const content = document.getElementById('areaDetalleContent');
    content.innerHTML = `
        <div class="text-center py-4">
            <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
            <p class="mt-2">Cargando detalles del área...</p>
        </div>
    `;

    fetch(`{{ url('/dashboard/gerencial/drilldown') }}?area_id=${areaId}&tipo=tareas`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                let tablaHTML = `
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <h6 class="text-primary">
                                <i class="fas fa-building"></i>
                                ${data.data.area_nombre || 'Área'}
                            </h6>
                            <p class="text-muted small mb-0">
                                Total de tareas: ${data.data.total_tareas || 0} |
                                Completadas: ${data.data.completadas || 0} |
                                Avance promedio: ${data.data.avance_promedio || 0}%
                            </p>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-primary" role="progressbar"
                                     style="width: ${data.data.avance_promedio || 0}%">
                                    ${data.data.avance_promedio || 0}%
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Tarea</th>
                                    <th>Responsable</th>
                                    <th>Estado</th>
                                    <th>Avance</th>
                                    <th>Fecha Límite</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                if (data.data.tareas && data.data.tareas.length > 0) {
                    data.data.tareas.forEach(tarea => {
                        tablaHTML += `
                            <tr>
                                <td><div class="text-truncate" style="max-width: 200px;" title="${tarea.nombre || '-'}">${tarea.nombre || '-'}</div></td>
                                <td>${tarea.responsable || 'Sin asignar'}</td>
                                <td><span class="badge badge-${tarea.estado === 'completada' ? 'success' : tarea.estado === 'retrasada' ? 'danger' : tarea.estado === 'en_proceso' ? 'info' : 'secondary'}">${tarea.estado_label || tarea.estado || 'Sin estado'}</span></td>
                                <td><div class="progress" style="height: 15px; min-width: 60px;"><div class="progress-bar" role="progressbar" style="width: ${tarea.avance || 0}%"><small>${tarea.avance || 0}%</small></div></div></td>
                                <td><small>${tarea.fecha_limite ? new Date(tarea.fecha_limite).toLocaleDateString() : '-'}</small></td>
                                <td><a href="/poi/${tarea.id || '#'}" class="btn btn-sm btn-outline-primary" title="Ver detalle"><i class="fas fa-eye"></i></a></td>
                            </tr>
                        `;
                    });
                } else {
                    tablaHTML += `<tr><td colspan="6" class="text-center text-muted py-3"><i class="fas fa-inbox"></i><br>No hay tareas registradas para esta área</td></tr>`;
                }

                tablaHTML += `</tbody></table></div>`;
                content.innerHTML = tablaHTML;
            } else {
                content.innerHTML = `<div class="alert alert-warning text-center"><i class="fas fa-exclamation-triangle"></i><br>No se pudieron cargar los detalles del área</div>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            content.innerHTML = `<div class="alert alert-danger text-center"><i class="fas fa-exclamation-circle"></i><br>Error al cargar los datos del área</div>`;
        });
}

// Actualizar dashboard
function actualizarDashboard() {
    const btn = event.target;
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Actualizando...';
    btn.disabled = true;

    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Exportar datos
function exportarDatos() {
    const btn = event.target;
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando...';
    btn.disabled = true;

    setTimeout(() => {
        window.open('{{ url("/dashboard/gerencial/exportar-excel") }}', '_blank');
        btn.innerHTML = originalHTML;
        btn.disabled = false;
    }, 1000);
}

// Cargar tareas POI vía AJAX
function cargarTareasPoi() {
    console.log('[DEBUG] 1. Iniciando función cargarTareasPoi()');
    
    // Mostrar loading
    const tareasContainer = document.getElementById('tareasPoiContainer');
    console.log('[DEBUG] 2. Contenedor de tareas:', tareasContainer ? 'Encontrado' : 'No encontrado');
    
    if (tareasContainer) {
        tareasContainer.innerHTML = `
            <div class="text-center py-4">
                <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                <p class="mt-2">Cargando tareas POI...</p>
                <div class="debug-info small text-muted mt-2">
                    <div>Estado: <span id="debugStatus">Iniciando...</span></div>
                    <div>URL: <span id="debugUrl"></span></div>
                </div>
            </div>
        `;
        
        // Actualizar información de depuración
        const debugStatus = document.getElementById('debugStatus');
        const debugUrl = document.getElementById('debugUrl');
        if (debugUrl) debugUrl.textContent = '{{ route("dashboard.tareasPoiAjax") }}';
    }

    // Crear formulario para el envío del token CSRF
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    console.log('[DEBUG] 3. Token CSRF añadido al formulario');

    const url = '{{ route("dashboard.tareasPoiAjax") }}';
    console.log('[DEBUG] 4. URL de la petición:', url);

    // Mostrar información de la petición
    if (debugStatus) debugStatus.textContent = 'Preparando petición...';

    // Hacer la petición AJAX
    console.log('[DEBUG] 5. Iniciando petición fetch...');
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-Debug': 'true'
        },
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => {
        console.log('[DEBUG] 6. Respuesta recibida. Estado:', response.status, response.statusText);
        if (debugStatus) debugStatus.textContent = `Respuesta recibida: ${response.status} ${response.statusText}`;
        
        if (!response.ok) {
            console.log('[DEBUG] 7.1. Error en la respuesta');
            return response.text()
                .then(text => {
                    console.log('[DEBUG] 7.2. Contenido de la respuesta de error:', text);
                    try {
                        const data = JSON.parse(text);
                        throw new Error(data.message || 'Error en la respuesta del servidor');
                    } catch (e) {
                        throw new Error(`Error HTTP ${response.status}: ${text || response.statusText}`);
                    }
                });
        }
        console.log('[DEBUG] 7.3. Parseando respuesta JSON...');
        return response.json();
    })
    .then(data => {
        console.log('[DEBUG] 8. Datos recibidos:', data);
        if (debugStatus) debugStatus.textContent = 'Procesando datos...';
        
        if (data && data.success && data.data) {
            console.log('[DEBUG] 9. Datos válidos, actualizando interfaz...');
            actualizarListadoTareas(data.data);
        } else {
            throw new Error(data?.message || 'No se recibieron datos válidos del servidor');
        }
    })
    .catch(error => {
        console.error('[ERROR] 10. Error al cargar tareas POI:', error);
        if (debugStatus) {
            debugStatus.textContent = `Error: ${error.message}`;
            debugStatus.className += ' text-danger';
        }
        mostrarError('Error al cargar las tareas POI: ' + error.message);
    });
}

// Actualizar el listado de tareas en el DOM
function actualizarListadoTareas(tareas) {
    console.log('[DEBUG] actualizarListadoTareas: Iniciando con', tareas?.length || 0, 'tareas');
    console.log('[DEBUG] Datos recibidos:', tareas);
    
    const tareasContainer = document.getElementById('tareasPoiContainer');
    console.log('[DEBUG] Contenedor de tareas:', tareasContainer ? 'Encontrado' : 'No encontrado');
    
    if (!tareasContainer) {
        console.error('[ERROR] No se encontró el contenedor de tareas');
        return;
    }

    if (tareas.length === 0) {
        tareasContainer.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No hay tareas POI disponibles.
            </div>
        `;
        return;
    }

    let html = `
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Área</th>
                        <th>Tarea</th>
                        <th>Responsable</th>
                        <th>Avance</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
    `;

    tareas.forEach(tarea => {
        html += `
            <tr>
                <td>${tarea.area?.nombre || 'Sin área'}</td>
                <td>${tarea.tarea_operativa_poi_2025 || 'Sin descripción'}</td>
                <td>${tarea.usuario?.persona?.nombres || 'Sin asignar'}</td>
                <td>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar" role="progressbar" 
                             style="width: ${tarea.porcentaje_cumplimiento || 0}%"
                             aria-valuenow="${tarea.porcentaje_cumplimiento || 0}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            ${tarea.porcentaje_cumplimiento || 0}%
                        </div>
                    </div>
                </td>
                <td>
                    <span class="badge badge-${tarea.estado === 'completada' ? 'success' : tarea.estado === 'en_progreso' ? 'primary' : 'warning'}">
                        ${tarea.estado || 'pendiente'}
                    </span>
                </td>
            </tr>
        `;
    });

    html += `
                </tbody>
            </table>
        </div>
    `;

    tareasContainer.innerHTML = html;
}

// Mostrar mensaje de error
function mostrarError(mensaje) {
    console.error('[ERROR] Mostrando error:', mensaje);
    const tareasContainer = document.getElementById('tareasPoiContainer');
    console.log('[DEBUG] Contenedor para mensaje de error:', tareasContainer ? 'Encontrado' : 'No encontrado');
    
    if (tareasContainer) {
        tareasContainer.innerHTML = `
            <div class="alert alert-danger">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Error al cargar las tareas</h5>
                        <p class="mb-0">${mensaje}</p>
                        <div class="mt-2 small text-muted">
                            <div>Hora: ${new Date().toLocaleTimeString()}</div>
                            <div>URL: ${window.location.href}</div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
}

// Exportar gráfico
function exportarGrafico(chartId) {
    const chart = chartId === 'areaChart' ? areaChart : chartId === 'estadoChart' ? estadoChart : trendChart;
    if (chart) {
        const url = chart.toBase64Image();
        const link = document.createElement('a');
        link.download = `grafico_${chartId}_${new Date().toISOString().split('T')[0]}.png`;
        link.href = url;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}
</script>

<style>
.dashboard-gerencial-container {
    padding: 20px;
    background-color: #f8f9fa;
    min-height: 100vh;
}

.area-card {
    cursor: pointer;
    transition: all 0.3s ease;
}

.area-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.circular-progress-small {
    position: relative;
    transition: all 0.3s ease;
}

.circular-progress-small:hover {
    transform: scale(1.1);
}

.chart-area, .chart-bar {
    position: relative;
    min-height: 220px;
    height: auto;
}

.gauge-container canvas {
    display: block;
    margin: 0 auto;
}

.card {
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.card:hover {
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    transform: translateY(-2px);
}

.border-left-primary { border-left: 4px solid #4e73df !important; }
.border-left-success { border-left: 4px solid #1cc88a !important; }
.border-left-info { border-left: 4px solid #36b9cc !important; }
.border-left-warning { border-left: 4px solid #f6c23e !important; }

.progress {
    background-color: #e9ecef;
    border-radius: 0.5rem;
}

.progress-bar {
    border-radius: 0.5rem;
    transition: width 0.6s ease;
}

.badge {
    font-size: 0.8em;
    padding: 0.4em 0.6em;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,123,255,.075);
    cursor: pointer;
}

.btn-group .btn {
    margin-right: 0.25rem;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.modal-xl {
    max-width: 90%;
}

@media (max-width: 768px) {
    .dashboard-gerencial-container { padding: 10px; }
    .card-body { padding: 1rem; }
    .gauge-container canvas { width: 60px !important; height: 30px !important; }
    .circular-progress-small { width: 40px !important; height: 40px !important; font-size: 8px !important; }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card { animation: fadeInUp 0.5s ease-out; }

@media (max-width: 576px) {
    .dashboard-header h1 { font-size: 1.5rem; }
    .btn-group { flex-direction: column; width: 100%; }
    .btn-group .btn { margin-bottom: 0.25rem; margin-right: 0; }
}
</style>

{{-- Script de prueba mejorado --}}
<script>
// Función para verificar si un elemento existe en el DOM
function verificarElemento(id, descripcion = '') {
    const elemento = document.getElementById(id);
    const existe = elemento !== null;
    const tipo = elemento ? elemento.tagName : 'NO ENCONTRADO';
    const visibilidad = elemento ? 
        (window.getComputedStyle(elemento).display === 'none' ? 'OCULTO' : 'VISIBLE') : 'N/A';
    
    console.log(`[VERIFICACIÓN] ${descripcion || id}:`, 
        existe ? 'ENCONTRADO' : 'NO ENCONTRADO',
        `(Tipo: ${tipo}, Visibilidad: ${visibilidad})`);
    
    return elemento;
}

// Verificar si hay errores de JavaScript
window.onerror = function(message, source, lineno, colno, error) {
    console.error('[ERROR GLOBAL]', message, 'en', source, 'línea', lineno);
    return true; // Previene el reporte de errores por defecto
};

// Mostrar información del navegador
console.log('[DEBUG] Navegador:', navigator.userAgent);
console.log('[DEBUG] URL actual:', window.location.href);
console.log('[DEBUG] Script de prueba cargado correctamente');

// Verificar si jQuery está cargado
console.log('[DEBUG] jQuery:', typeof jQuery !== 'undefined' ? 'Cargado' : 'No cargado');

// Verificar elementos importantes al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    console.log('[DEBUG] Evento DOMContentLoaded disparado');
    
    // Verificar elementos clave
    verificarElemento('tareasPoiContainer', 'Contenedor de tareas POI');
    verificarElemento('debugStatus', 'Estado de depuración');
    verificarElemento('debugUrl', 'URL de la API');
    
    // Verificar funciones importantes
    console.log('[VERIFICACIÓN] Función cargarTareasPoi:', 
        typeof cargarTareasPoi === 'function' ? 'DEFINIDA' : 'NO DEFINIDA');
    
    console.log('[VERIFICACIÓN] Función mostrarError:', 
        typeof mostrarError === 'function' ? 'DEFINIDA' : 'NO DEFINIDA');
    
    // Intentar cargar las tareas después de un breve retraso
    setTimeout(function() {
        console.log('[DEBUG] Intentando cargar tareas POI...');
        
        if (typeof cargarTareasPoi === 'function') {
            console.log('[DEBUG] Llamando a cargarTareasPoi()...');
            try {
                // Crear un div de depuración si no existe
                let debugDiv = document.getElementById('debugInfo');
                if (!debugDiv) {
                    debugDiv = document.createElement('div');
                    debugDiv.id = 'debugInfo';
                    debugDiv.style.position = 'fixed';
                    debugDiv.style.bottom = '10px';
                    debugDiv.style.right = '10px';
                    debugDiv.style.background = 'rgba(0,0,0,0.8)';
                    debugDiv.style.color = '#fff';
                    debugDiv.style.padding = '10px';
                    debugDiv.style.borderRadius = '5px';
                    debugDiv.style.zIndex = '9999';
                    debugDiv.style.fontSize = '12px';
                    debugDiv.style.maxWidth = '300px';
                    debugDiv.style.maxHeight = '200px';
                    debugDiv.style.overflow = 'auto';
                    document.body.appendChild(debugDiv);
                }
                
                // Función para agregar mensajes al div de depuración
                window.debugLog = function(message) {
                    if (debugDiv) {
                        const p = document.createElement('p');
                        p.textContent = `[${new Date().toLocaleTimeString()}] ${message}`;
                        p.style.margin = '2px 0';
                        p.style.padding = '2px 0';
                        p.style.borderBottom = '1px solid #444';
                        debugDiv.insertBefore(p, debugDiv.firstChild);
                        
                        // Mantener un máximo de 10 mensajes
                        if (debugDiv.children.length > 10) {
                            debugDiv.removeChild(debugDiv.lastChild);
                        }
                    }
                    console.log('[DEBUG] ' + message);
                };
                
                window.debugLog('Iniciando carga de tareas POI...');
                cargarTareasPoi();
            } catch (error) {
                console.error('[ERROR] Error al llamar a cargarTareasPoi:', error);
                if (typeof mostrarError === 'function') {
                    mostrarError('Error al iniciar la carga de tareas: ' + error.message);
                }
            }
        } else {
            console.error('[ERROR] La función cargarTareasPoi no está definida');
            if (typeof mostrarError === 'function') {
                mostrarError('Error: La función para cargar tareas no está disponible');
            }
        }
    }, 1000);
});
</script>
@endsection
