<div>
    {{-- Header Moderno --}}
    <div class="dashboard-header mb-4">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="h2 mb-0 fw-bold text-dark">Dashboard Gerencial</h1>
                <p class="text-muted mb-0">Análisis en tiempo real del POI - DITT UNHEVAL</p>
            </div>
            <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">
                <div class="d-inline-flex gap-2">
                    <select class="form-select form-select-sm" wire:model.live="filtroRango" style="width: auto;">
                        <option value="month">Este mes</option>
                        <option value="quarter">Este trimestre</option>
                        <option value="year">Este año</option>
                    </select>
                    <select class="form-select form-select-sm" wire:model.live="filtroArea" style="width: auto;">
                        <option value="">Todas las áreas</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id_area }}">{{ $area->nombre }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-primary" onclick="window.print()">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                    <button class="btn btn-sm btn-success" wire:click="$refresh">
                        <i class="bi bi-arrow-clockwise"></i> Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Navegación con Tabs Modernos --}}
    <div class="nav-tabs-modern mb-4">
        <ul class="nav nav-pills nav-fill gap-2">
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'general' ? 'active' : '' }}"
                   href="#" wire:click.prevent="cambiarVista('general')">
                    <i class="bi bi-speedometer2"></i>
                    <span class="d-none d-sm-inline ms-1">General</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'poi' ? 'active' : '' }}"
                   href="#" wire:click.prevent="cambiarVista('poi')">
                    <i class="bi bi-list-task"></i>
                    <span class="d-none d-sm-inline ms-1">POI</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'innovacion' ? 'active' : '' }}"
                   href="#" wire:click.prevent="cambiarVista('innovacion')">
                    <i class="bi bi-lightbulb"></i>
                    <span class="d-none d-sm-inline ms-1">Innovación</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'transferencia' ? 'active' : '' }}"
                   href="#" wire:click.prevent="cambiarVista('transferencia')">
                    <i class="bi bi-arrow-left-right"></i>
                    <span class="d-none d-sm-inline ms-1">Transferencia</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'pi' ? 'active' : '' }}"
                   href="#" wire:click.prevent="cambiarVista('pi')">
                    <i class="bi bi-shield-check"></i>
                    <span class="d-none d-sm-inline ms-1">Prop. Intelectual</span>
                </a>
            </li>
        </ul>
    </div>

    {{-- Vista General --}}
    <div class="{{ $vistaActiva != 'general' ? 'd-none' : '' }}">
        {{-- KPIs Principales --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="kpi-card">
                    <div class="kpi-icon bg-primary bg-opacity-10">
                        <i class="bi bi-folder-check text-primary"></i>
                    </div>
                    <div class="kpi-content">
                        <div class="kpi-value">{{ $kpisGenerales['proyectos_activos'] }}</div>
                        <div class="kpi-label">Proyectos Activos</div>
                        <div class="kpi-trend text-success">
                            <i class="bi bi-arrow-up"></i> 12% vs mes anterior
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="kpi-card">
                    <div class="kpi-icon bg-success bg-opacity-10">
                        <i class="bi bi-cash-stack text-success"></i>
                    </div>
                    <div class="kpi-content">
                        <div class="kpi-value">{{ $kpisGenerales['ejecucion_presupuestal'] }}%</div>
                        <div class="kpi-label">Ejecución Presupuestal</div>
                        <div class="progress progress-sm mt-2">
                            <div class="progress-bar bg-success" style="width: {{ $kpisGenerales['ejecucion_presupuestal'] }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="kpi-card">
                    <div class="kpi-icon bg-info bg-opacity-10">
                        <i class="bi bi-clipboard-check text-info"></i>
                    </div>
                    <div class="kpi-content">
                        <div class="kpi-value">{{ $kpisGenerales['cumplimiento_poi'] }}%</div>
                        <div class="kpi-label">Cumplimiento POI</div>
                        <div class="progress progress-sm mt-2">
                            <div class="progress-bar bg-info" style="width: {{ $kpisGenerales['cumplimiento_poi'] }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="kpi-card">
                    <div class="kpi-icon bg-warning bg-opacity-10">
                        <i class="bi bi-graph-up text-warning"></i>
                    </div>
                    <div class="kpi-content">
                        <div class="kpi-value">{{ $kpisGenerales['productividad_mes'] }}</div>
                        <div class="kpi-label">Proyectos Completados</div>
                        <div class="kpi-trend text-warning">
                            <i class="bi bi-dash"></i> Sin cambios
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gráficos Principales --}}
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">Tendencia de Actividad</h5>
                        <div class="chart-actions">
                            <button class="btn btn-sm btn-light" onclick="exportChart('tendenciaChart')">
                                <i class="bi bi-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="tendenciaChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">Estado de Proyectos</h5>
                    </div>
                    <div class="chart-body">
                        <canvas id="estadoProyectosChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vista POI --}}
    <div class="{{ $vistaActiva != 'poi' ? 'd-none' : '' }}">
        {{-- KPIs POI --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="mini-stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="bi bi-list-ul"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $kpisPoi['total'] }}</h3>
                        <p>Total Tareas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mini-stat-card">
                    <div class="stat-icon bg-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $kpisPoi['completadas'] }}</h3>
                        <p>Completadas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mini-stat-card">
                    <div class="stat-icon bg-info">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $kpisPoi['en_proceso'] }}</h3>
                        <p>En Proceso</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mini-stat-card">
                    <div class="stat-icon bg-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $kpisPoi['retrasadas'] }}</h3>
                        <p>Retrasadas</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gráfico de Distribución por Área --}}
        <div class="row g-3">
            <div class="col-12">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">Distribución de Tareas por Área</h5>
                    </div>
                    <div class="chart-body">
                        <canvas id="distribucionAreaChart" height="400"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vista Innovación --}}
    <div class="{{ $vistaActiva != 'innovacion' ? 'd-none' : '' }}">
        <div class="row g-3 mb-4">
            <div class="col-md-3">

            </div>
            <div class="col-md-3">
                <div class="stat-card-gradient gradient-green">
                    <div class="stat-value">{{ $kpisInnovacion['financiados']['cantidad'] ?? 0 }}</div>
                    <div class="stat-label">Financiamiento Externo</div>
                    <div class="stat-icon"><i class="bi bi-bank"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card-gradient gradient-purple">
                    <div class="stat-value">{{ ($kpisInnovacion['indiceCalidad'] ?? 0) }}%</div>
                    <div class="stat-label">Índice de Calidad</div>
                    <div class="stat-icon"><i class="bi bi-award"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card-gradient gradient-orange">
                    <div class="stat-value">{{ $kpisInnovacion['doi'] ?? 0 }}</div>
                    <div class="stat-label">Colaboraciones Int.</div>
                    <div class="stat-icon"><i class="bi bi-globe"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vista Transferencia --}}
    <div class="{{ $vistaActiva != 'transferencia' ? 'd-none' : '' }}">
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info"><i class="bi bi-diagram-3"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Transferencias</span>
                        <span class="info-box-number">{{ $kpisTransferencia['total_transferencias'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-success"><i class="bi bi-building"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Spin-Offs Activas</span>
                        <span class="info-box-number">{{ $kpisTransferencia['spin_offs_activas'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-warning"><i class="bi bi-file-earmark-text"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Contratos {{ date('Y') }}</span>
                        <span class="info-box-number">{{ $kpisTransferencia['contratos_anio'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-primary"><i class="bi bi-currency-dollar"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Valor Económico</span>
                        <span class="info-box-number">S/ {{ number_format($kpisTransferencia['valor_economico'], 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vista Propiedad Intelectual --}}
    <div class="{{ $vistaActiva != 'pi' ? 'd-none' : '' }}">
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="counter-card">
                    <div class="counter-value" data-target="{{ $kpisPi['portafolio'] ?? 0 }}">0</div>
                    <div class="counter-label">Portafolio PI</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="counter-card">
                    <div class="counter-value" data-target="{{ $kpisPi['tasaExito'] ?? 0 }}">0</div>
                    <div class="counter-label">Tasa de Éxito %</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="counter-card">
                    <div class="counter-value" data-target="{{ $kpisPi['valorCartera'] ?? 0 }}">0</div>
                    <div class="counter-label">Valor de Cartera</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="counter-card">
                    <div class="counter-value" data-target="{{ $kpisPi['asesorias'] ?? 0 }}">0</div>
                    <div class="counter-label">Asesorías</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Loading Overlay --}}
    <div wire:loading.flex class="loading-overlay">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Variables CSS */
:root {
    --primary-color: #4e73df;
    --success-color: #1cc88a;
    --info-color: #36b9cc;
    --warning-color: #f6c23e;
    --danger-color: #e74a3b;
    --light-bg: #f8f9fc;
    --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    --hover-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.2);
}

/* Dashboard Header */
.dashboard-header {
    padding: 1.5rem 0;
    border-bottom: 1px solid #e3e6f0;
    background: white;
    margin: -1.5rem -1.5rem 1.5rem;
    padding-left: 1.5rem;
    padding-right: 1.5rem;
}

/* Navegación Moderna */
.nav-tabs-modern .nav-pills {
    background: #f8f9fc;
    padding: 0.5rem;
    border-radius: 12px;
}

.nav-tabs-modern .nav-link {
    color: #858796;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    background: transparent;
}

.nav-tabs-modern .nav-link:hover {
    color: var(--primary-color);
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.nav-tabs-modern .nav-link.active {
    color: white;
    background: var(--primary-color);
    box-shadow: 0 4px 6px rgba(78, 115, 223, 0.25);
}

/* KPI Cards */
.kpi-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: var(--card-shadow);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.kpi-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--hover-shadow);
}

.kpi-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.kpi-content {
    flex: 1;
}

.kpi-value {
    font-size: 2rem;
    font-weight: 700;
    color: #2e3a4b;
    line-height: 1;
}

.kpi-label {
    color: #858796;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.kpi-trend {
    font-size: 0.75rem;
    margin-top: 0.5rem;
}

/* Chart Cards */
.chart-card {
    background: white;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    overflow: hidden;
}

.chart-header {
    padding: 1.25rem;
    border-bottom: 1px solid #e3e6f0;
    display: flex;
    justify-content: between;
    align-items: center;
}

.chart-title {
    margin: 0;
    font-size: 1.125rem;
    font-weight: 600;
    color: #2e3a4b;
}

.chart-actions {
    margin-left: auto;
}

.chart-body {
    padding: 1.25rem;
}

/* Mini Stat Cards */
.mini-stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.25rem;
    box-shadow: var(--card-shadow);
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
}

.mini-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--hover-shadow);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.stat-content h3 {
    margin: 0;
    font-size: 1.75rem;
    font-weight: 700;
    color: #2e3a4b;
}

.stat-content p {
    margin: 0;
    color: #858796;
    font-size: 0.875rem;
}

/* Gradient Stat Cards */
.stat-card-gradient {
    border-radius: 12px;
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
    color: white;
    min-height: 140px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.gradient-blue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.gradient-green {
    background: linear-gradient(135deg, #1cc88a 0%, #13b876 100%);
}

.gradient-purple {
    background: linear-gradient(135deg, #5a67d8 0%, #794acf 100%);
}

.gradient-orange {
    background: linear-gradient(135deg, #f6c23e 0%, #f39c12 100%);
}

.stat-value {
    font-size: 2.5rem;
    font-weight: 700;
    line-height: 1;
}

.stat-label {
    font-size: 0.875rem;
    opacity: 0.9;
    margin-top: 0.5rem;
}

.stat-icon {
    position: absolute;
    right: 1rem;
    bottom: 1rem;
    font-size: 3rem;
    opacity: 0.1;
}

/* Info Boxes */
.info-box {
    display: flex;
    align-items: center;
    background: white;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    overflow: hidden;
    transition: all 0.3s ease;
}

.info-box:hover {
    transform: translateY(-3px);
    box-shadow: var(--hover-shadow);
}

.info-box-icon {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.info-box-content {
    padding: 1.25rem;
    flex: 1;
}

.info-box-text {
    display: block;
    color: #858796;
    font-size: 0.875rem;
}

.info-box-number {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    color: #2e3a4b;
    margin-top: 0.25rem;
}

/* Counter Cards */
.counter-card {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    box-shadow: var(--card-shadow);
    transition: all 0.3s ease;
}

.counter-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--hover-shadow);
}

.counter-value {
    font-size: 3rem;
    font-weight: 700;
    color: var(--primary-color);
    line-height: 1;
}

.counter-label {
    color: #858796;
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

/* Progress */
.progress {
    height: 8px;
    border-radius: 4px;
    background: #e3e6f0;
}

.progress-sm {
    height: 6px;
}

.progress-bar {
    border-radius: 4px;
    transition: width 0.6s ease;
}

/* Loading Overlay */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.9);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.kpi-card, .chart-card, .mini-stat-card, .stat-card-gradient, .info-box, .counter-card {
    animation: fadeIn 0.5s ease-out;
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-header {
        text-align: center;
    }

    .nav-tabs-modern .nav-link {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }

    .kpi-value, .stat-value, .counter-value {
        font-size: 1.75rem;
    }

    .chart-body {
        padding: 0.75rem;
    }
}

/* Print Styles */
@media print {
    .btn, .form-select, .nav-tabs-modern {
        display: none !important;
    }

    .chart-card {
        page-break-inside: avoid;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Configuración global de Chart.js
Chart.defaults.font.family = "'Nunito', sans-serif";
Chart.defaults.color = '#858796';

// Variables para los gráficos
let tendenciaChart, estadoProyectosChart, distribucionAreaChart;

// Inicializar gráficos cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    inicializarGraficos();
    animarContadores();
});

// Escuchar cambios de vista
window.addEventListener('vista-cambiada', function(e) {
    setTimeout(() => {
        if (e.detail.vista === 'poi') {
            inicializarGraficoPOI();
        }
        animarContadores();
    }, 100);
});

// Función para inicializar gráficos
function inicializarGraficos() {
    // Datos desde Livewire
    const datosGraficos = @json($datosGraficos);

    // Gráfico de tendencia
    const ctxTendencia = document.getElementById('tendenciaChart');
    if (ctxTendencia && datosGraficos.tendencia_mensual) {
        tendenciaChart = new Chart(ctxTendencia.getContext('2d'), {
            type: 'line',
            data: {
                labels: datosGraficos.tendencia_mensual.map(item => item.mes),
                datasets: [{
                    label: 'Proyectos',
                    data: datosGraficos.tendencia_mensual.map(item => item.proyectos),
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Tareas Completadas',
                    data: datosGraficos.tendencia_mensual.map(item => item.tareas_completadas),
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Gráfico de estado de proyectos
    const ctxEstado = document.getElementById('estadoProyectosChart');
    if (ctxEstado && datosGraficos.estado_proyectos) {
        estadoProyectosChart = new Chart(ctxEstado.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: datosGraficos.estado_proyectos.map(item => item.estado),
                datasets: [{
                    data: datosGraficos.estado_proyectos.map(item => item.total),
                    backgroundColor: [
                        '#4e73df',
                        '#1cc88a',
                        '#36b9cc',
                        '#f6c23e',
                        '#e74a3b',
                        '#858796'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    }
}

// Función para inicializar gráfico POI
function inicializarGraficoPOI() {
    const datosGraficos = @json($datosGraficos);
    const ctxDistribucion = document.getElementById('distribucionAreaChart');

    if (ctxDistribucion && datosGraficos.distribucion_area) {
        if (distribucionAreaChart) {
            distribucionAreaChart.destroy();
        }

        distribucionAreaChart = new Chart(ctxDistribucion.getContext('2d'), {
            type: 'bar',
            data: {
                labels: datosGraficos.distribucion_area.map(item => item.area),
                datasets: [{
                    label: 'Total Tareas',
                    data: datosGraficos.distribucion_area.map(item => item.total),
                    backgroundColor: 'rgba(78, 115, 223, 0.8)',
                    borderColor: '#4e73df',
                    borderWidth: 1
                }, {
                    label: 'Completadas',
                    data: datosGraficos.distribucion_area.map(item => item.completadas),
                    backgroundColor: 'rgba(28, 200, 138, 0.8)',
                    borderColor: '#1cc88a',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
}

// Función para animar contadores
function animarContadores() {
    const counters = document.querySelectorAll('.counter-value');

    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 1000;
        const step = target / (duration / 16);
        let current = 0;

        const updateCounter = () => {
            current += step;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };

        updateCounter();
    });
}

// Función para exportar gráfico
function exportChart(chartId) {
    let chart;
    switch(chartId) {
        case 'tendenciaChart':
            chart = tendenciaChart;
            break;
        case 'estadoProyectosChart':
            chart = estadoProyectosChart;
            break;
        case 'distribucionAreaChart':
            chart = distribucionAreaChart;
            break;
    }

    if (chart) {
        const url = chart.toBase64Image();
        const link = document.createElement('a');
        link.download = chartId + '_' + new Date().toISOString().split('T')[0] + '.png';
        link.href = url;
        link.click();
    }
}

// Actualizar gráficos cuando Livewire actualiza
Livewire.on('datosActualizados', () => {
    setTimeout(() => {
        inicializarGraficos();
        if (document.querySelector('[wire\\:model="vistaActiva"]').value === 'poi') {
            inicializarGraficoPOI();
        }
        animarContadores();
    }, 100);
});
</script>
@endpush
