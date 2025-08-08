@extends('layouts.app')

@section('title', 'Dashboard Gerencial - POI DITT')

@section('content')
<div class="dashboard-gerencial-container">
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
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                        {{ number_format($estadisticasGenerales['promedio_cumplimiento_general'] ?? 0, 1) }}%
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-info" role="progressbar"
                                             style="width: {{ $estadisticasGenerales['promedio_cumplimiento_general'] ?? 0 }}%">
                                        </div>
                                    </div>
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

    {{-- Botones Flotantes por Área --}}
    {{--
    <div class="areas-flotantes mb-4">
        <div class="row">
            @foreach($indicadoresPorArea as $area)
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card area-card shadow-sm border-0"
                     style="border-left: 4px solid {{ $area['color_primario'] }} !important;"
                     onclick="abrirAreaDetalle({{ $area['id'] }})">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-1" style="color: {{ $area['color_primario'] }}">
                                    <i class="{{ $area['icono'] }}"></i>
                                    {{ $area['nombre'] }}
                                </h5>
                                <p class="card-text text-muted small mb-2">{{ $area['codigo'] }}</p>
                                <div class="small">
                                    <strong>{{ $area['tareas_completadas'] }}/{{ $area['total_tareas'] }}</strong> tareas
                                    <span class="text-muted">| {{ $area['promedio_avance'] }}% avance</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="circular-progress" data-percentage="{{ $area['porcentaje_completado'] }}"
                                     style="--progress-color: {{ $area['color_primario'] }}">
                                    <span>{{ $area['porcentaje_completado'] }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    --}}

    {{-- Mejorar KPIs con colores llamativos, badges grandes, barra de progreso y porcentaje --}}
    <div class="row mb-4">
        @foreach($cuadrosPorArea as $i => $cuadro)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm text-dark" style="background: #fff; border: 1px solid #e0e0e0;">
                    <div class="card-body">
                        <h5 class="card-title font-weight-bold">
                            <i class="fas fa-layer-group mr-2"></i> {{ $cuadro['nombre'] }}
                        </h5>
                        <p class="mb-1">Tareas: <span class="badge badge-light" style="font-size:1.2em;">{{ $cuadro['total'] }}</span></p>
                        <p class="mb-1">Completadas: <span class="badge badge-success" style="font-size:1.2em;">{{ $cuadro['completadas'] }}</span></p>
                        <p class="mb-1">Avance promedio:
                            <span class="badge {{ $cuadro['avance'] >= 80 ? 'badge-success' : ($cuadro['avance'] >= 40 ? 'badge-warning' : 'badge-danger') }}" style="font-size:1.2em;">{{ $cuadro['avance'] }}%</span>
                        </p>
                        <div class="progress" style="height: 18px;">
                            <div class="progress-bar {{ $cuadro['avance'] >= 80 ? 'bg-success' : ($cuadro['avance'] >= 40 ? 'bg-warning' : 'bg-danger') }}" role="progressbar" style="width: {{ $cuadro['avance'] }}%; font-size:1.1em;">
                                {{ $cuadro['avance'] }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="row mb-4">
        @foreach($cuadrosPorTematica as $i => $cuadro)
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-dark" style="background: #fff; border: 1px solid #e0e0e0;">
                    <div class="card-body">
                        <h6 class="card-title font-weight-bold">
                            <i class="fas fa-tags mr-2"></i> {{ $cuadro['nombre'] }}
                        </h6>
                        <p class="mb-1">Tareas: <span class="badge badge-light" style="font-size:1.1em;">{{ $cuadro['total'] }}</span></p>
                        <p class="mb-1">Completadas: <span class="badge badge-success" style="font-size:1.1em;">{{ $cuadro['completadas'] }}</span></p>
                        <p class="mb-1">Avance:
                            <span class="badge {{ $cuadro['avance'] >= 80 ? 'badge-success' : ($cuadro['avance'] >= 40 ? 'badge-warning' : 'badge-danger') }}" style="font-size:1.1em;">{{ $cuadro['avance'] }}%</span>
                        </p>
                        <div class="progress" style="height: 14px;">
                            <div class="progress-bar {{ $cuadro['avance'] >= 80 ? 'bg-success' : ($cuadro['avance'] >= 40 ? 'bg-warning' : 'bg-danger') }}" role="progressbar" style="width: {{ $cuadro['avance'] }}%; font-size:1em;">
                                {{ $cuadro['avance'] }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>


<script>
function actualizarTablaTareas() {
    const filtroArea = document.getElementById('filtroArea');
    const filtroEstado = document.getElementById('filtroEstado');
    const tbody = document.getElementById('tbodyTareasPoi');
    if (!filtroArea || !filtroEstado || !tbody) {
        console.error('Filtros o tabla de tareas no encontrados en el DOM');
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
                        <td><a href="/poi/${t.id}" style="text-decoration:none;color:#007bff;">${t.tarea_operativa_poi_2025 ?? '-'}</a></td>
                        <td>${t.usuario?.persona?.nombres ?? 'Sin asignar'}</td>
                        <td><span class="badge bg-${t.estado === 'completada' ? 'success' : t.estado === 'retrasada' ? 'danger' : t.estado === 'en_proceso' ? 'info' : 'secondary'}">${t.estado?.replace('_',' ') ?? '-'}</span></td>
                        <td><span class="badge bg-light text-dark">${t.porcentaje_cumplimiento ?? 0}%</span></td>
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
document.addEventListener('DOMContentLoaded', function() {
    actualizarTablaTareas();
    const filtroArea = document.getElementById('filtroArea');
    const filtroEstado = document.getElementById('filtroEstado');
    if (filtroArea) {
        filtroArea.addEventListener('change', actualizarTablaTareas);
    } else {
        console.error('Elemento filtroArea no encontrado en el DOM');
    }
    if (filtroEstado) {
        filtroEstado.addEventListener('change', actualizarTablaTareas);
    } else {
        console.error('Elemento filtroEstado no encontrado en el DOM');
    }
});
</script>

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
// Variables globales para los gráficos
let areaChart, estadoChart;
const graficos = @json($graficosAvanzadosPoi);

// Inicializar dashboard al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    inicializarGraficos();
    inicializarCircularProgress();
});

// Inicializar gráficos
function inicializarGraficos() {
    // Gráfico de dona - Avance por área
    const areaCanvas = document.getElementById('areaChart');
    if (graficos.por_area && Array.isArray(graficos.por_area) && graficos.por_area.length > 0) {
        areaCanvas.height = 220;
        const areaCtx = areaCanvas.getContext('2d');
        areaChart = new Chart(areaCtx, {
            type: 'doughnut',
            data: {
                labels: graficos.por_area.map(item => item.area),
                datasets: [{
                    data: graficos.por_area.map(item => item.promedio_avance),
                    backgroundColor: graficos.por_area.map(item => item.color),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed + '% de avance';
                            }
                        }
                    }
                }
            }
        });
    } else {
        areaCanvas.parentElement.innerHTML = '<div class="text-center text-muted">Sin datos para mostrar</div>';
    }

    // Gráfico de barras - Estado de tareas (si hay datos)
    const estadoCanvas = document.getElementById('estadoChart');
    if (graficos.por_estado && Object.keys(graficos.por_estado).length > 0) {
        estadoCanvas.height = 220;
        const estadoCtx = estadoCanvas.getContext('2d');
        estadoChart = new Chart(estadoCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(graficos.por_estado).map(estado =>
                    estado.charAt(0).toUpperCase() + estado.slice(1).replace('_', ' ')
                ),
                datasets: [{
                    data: Object.values(graficos.por_estado),
                    backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#dc3545'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    } else {
        estadoCanvas.parentElement.innerHTML = '<div class="text-center text-muted">Sin datos para mostrar</div>';
    }
}

// Inicializar progress circular
function inicializarCircularProgress() {
    document.querySelectorAll('.circular-progress').forEach(function(element) {
        const percentage = element.getAttribute('data-percentage');
        element.style.background = `conic-gradient(var(--progress-color) ${percentage * 3.6}deg, #e9ecef 0deg)`;
    });
}

// Barras apiladas
try {
    const barrasCanvas = document.getElementById('barrasApiladasChart');
    if (graficos.barras_apiladas && Array.isArray(graficos.barras_apiladas.labels) && graficos.barras_apiladas.labels.length > 0 && Array.isArray(graficos.barras_apiladas.datasets) && graficos.barras_apiladas.datasets.length > 0) {
        barrasCanvas.height = 320;
        const ctxBarras = barrasCanvas.getContext('2d');
        new Chart(ctxBarras, {
            type: 'bar',
            data: {
                labels: graficos.barras_apiladas.labels,
                datasets: graficos.barras_apiladas.datasets
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { enabled: true }
                },
                scales: {
                    x: { stacked: true },
                    y: { stacked: true, beginAtZero: true }
                },
                animation: { duration: 1200 },
                onComplete: function() {
                    if (graficos.barras_apiladas.labels.length === 1 && graficos.barras_apiladas.labels[0] === 'Sin datos') {
                        document.getElementById('msgBarras').style.display = 'block';
                    }
                }
            }
        });
    } else {
        barrasCanvas.parentElement.innerHTML = '<div class="text-center text-muted">Sin datos para mostrar</div>';
    }
} catch (e) {
    document.getElementById('msgBarras').style.display = 'block';
    console.error('Error gráfico barras apiladas:', e);
}

// Dona internas
try {
    const donaInternasCanvas = document.getElementById('donaInternasChart');
    if (graficos.dona_internas && Array.isArray(graficos.dona_internas.labels) && graficos.dona_internas.labels.length > 0 && graficos.dona_internas.datasets && Array.isArray(graficos.dona_internas.datasets) && graficos.dona_internas.datasets.length > 0) {
        donaInternasCanvas.height = 180;
        const ctxDonaInternas = donaInternasCanvas.getContext('2d');
        new Chart(ctxDonaInternas, {
            type: 'doughnut',
            data: graficos.dona_internas,
            options: {
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { enabled: true }
                },
                animation: { duration: 1200 },
                onComplete: function() {
                    if (graficos.dona_internas.labels.length === 1 && graficos.dona_internas.labels[0] === 'Sin datos') {
                        document.getElementById('msgDonaInternas').style.display = 'block';
                    }
                }
            }
        });
    } else {
        donaInternasCanvas.parentElement.innerHTML = '<div class="text-center text-muted">Sin datos para mostrar</div>';
    }
} catch (e) {
    document.getElementById('msgDonaInternas').style.display = 'block';
    console.error('Error gráfico dona internas:', e);
}

// Dona temáticas
try {
    const donaTematicasCanvas = document.getElementById('donaTematicasChart');
    if (graficos.dona_tematicas && Array.isArray(graficos.dona_tematicas.labels) && graficos.dona_tematicas.labels.length > 0 && graficos.dona_tematicas.datasets && Array.isArray(graficos.dona_tematicas.datasets) && graficos.dona_tematicas.datasets.length > 0) {
        donaTematicasCanvas.height = 180;
        const ctxDonaTematicas = donaTematicasCanvas.getContext('2d');
        new Chart(ctxDonaTematicas, {
            type: 'doughnut',
            data: graficos.dona_tematicas,
            options: {
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { enabled: true }
                },
                animation: { duration: 1200 },
                onComplete: function() {
                    if (graficos.dona_tematicas.labels.length === 1 && graficos.dona_tematicas.labels[0] === 'Sin datos') {
                        document.getElementById('msgDonaTematicas').style.display = 'block';
                    }
                }
            }
        });
    } else {
        donaTematicasCanvas.parentElement.innerHTML = '<div class="text-center text-muted">Sin datos para mostrar</div>';
    }
} catch (e) {
    document.getElementById('msgDonaTematicas').style.display = 'block';
    console.error('Error gráfico dona temáticas:', e);
}

// Abrir modal de detalle de área
function abrirAreaDetalle(areaId) {
    $('#areaDetalleModal').modal('show');

    fetch(`/dashboard/gerencial/drilldown?area_id=${areaId}&tipo=tareas`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Aquí cargarías el contenido del modal con los datos del área
                document.getElementById('areaDetalleContent').innerHTML = `
                    <h6>Tareas del área</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tarea</th>
                                    <th>Responsable</th>
                                    <th>Estado</th>
                                    <th>Avance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Aquí irían los datos de las tareas -->
                            </tbody>
                        </table>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Actualizar dashboard
function actualizarDashboard() {
    location.reload();
}

// Exportar datos
function exportarDatos() {
    window.open('/dashboard/gerencial/exportar-excel', '_blank');
}

// Exportar gráfico
function exportarGrafico(chartId) {
    const chart = chartId === 'areaChart' ? areaChart : estadoChart;
    const url = chart.toBase64Image();
    const link = document.createElement('a');
    link.download = `${chartId}.png`;
    link.href = url;
    link.click();
}
</script>

<style>
.dashboard-gerencial-container {
    padding: 20px;
}

.area-card {
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}

.area-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
}

.circular-progress {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    color: white;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

.chart-area, .chart-bar {
    position: relative;
    min-height: 220px;
    height: 220px;
}

canvas {
    display: block;
    width: 100% !important;
    height: 100% !important;
    max-width: 100%;
    max-height: 100%;
}
</style>
@endsection
