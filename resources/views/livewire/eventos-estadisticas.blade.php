<div class="card shadow mb-4 border-0" x-data="{ selectedTab: 'resumen' }">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" 
        style="background: linear-gradient(135deg, #4e73df 0%, #36b9cc 100%); border-bottom: none;">
        <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-chart-pie me-2"></i> Análisis de Eventos
        </h6>
        <div class="d-flex align-items-center">
            <div class="btn-group me-2">
                <button wire:click="cambiarPeriodo('mensual')" 
                    class="btn btn-sm {{ $periodo === 'mensual' ? 'btn-light' : 'btn-outline-light' }}">
                    <i class="far fa-calendar me-1"></i> Mensual
                </button>
                <button wire:click="cambiarPeriodo('anual')" 
                    class="btn btn-sm {{ $periodo === 'anual' ? 'btn-light' : 'btn-outline-light' }}">
                    <i class="far fa-calendar-alt me-1"></i> Anual
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Navegación de tabs -->
        <div class="nav nav-tabs nav-fill mb-4">
            <button @click="selectedTab = 'resumen'" :class="{'active': selectedTab === 'resumen'}" class="nav-item nav-link" type="button">
                <i class="fas fa-tachometer-alt me-2"></i> Resumen
            </button>
            <button @click="selectedTab = 'tendencias'" :class="{'active': selectedTab === 'tendencias'}" class="nav-item nav-link" type="button">
                <i class="fas fa-chart-line me-2"></i> Tendencias
            </button>
            <button @click="selectedTab = 'distribucion'" :class="{'active': selectedTab === 'distribucion'}" class="nav-item nav-link" type="button">
                <i class="fas fa-chart-pie me-2"></i> Distribución
            </button>
        </div>
        
        <!-- Selector de periodo mejorado -->
        <div class="text-center mb-4">
            <div class="d-flex justify-content-center align-items-center">
                @if($periodo === 'mensual')
                    <button wire:click="cambiarMes(-1)" class="btn btn-sm btn-outline-primary rounded-circle me-3" style="width: 36px; height: 36px;">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    
                    <div class="position-relative" style="min-width: 180px;">
                        <div class="shadow-sm p-2 bg-white rounded text-center" style="border-left: 4px solid #4e73df;">
                            @php
                                $nombresMeses = [
                                    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                                    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                                    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                                ];
                            @endphp
                            <div class="small text-muted mb-1">Periodo seleccionado</div>
                            <h5 class="mb-0 font-weight-bold">{{ $nombresMeses[$mes] }} {{ $año }}</h5>
                        </div>
                    </div>
                    
                    <button wire:click="cambiarMes(1)" class="btn btn-sm btn-outline-primary rounded-circle ms-3" style="width: 36px; height: 36px;">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @else
                    <button wire:click="cambiarAño(-1)" class="btn btn-sm btn-outline-primary rounded-circle me-3" style="width: 36px; height: 36px;">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    
                    <div class="position-relative" style="min-width: 180px;">
                        <div class="shadow-sm p-2 bg-white rounded text-center" style="border-left: 4px solid #4e73df;">
                            <div class="small text-muted mb-1">Periodo seleccionado</div>
                            <h5 class="mb-0 font-weight-bold">{{ $año }}</h5>
                        </div>
                    </div>
                    
                    <button wire:click="cambiarAño(1)" class="btn btn-sm btn-outline-primary rounded-circle ms-3" style="width: 36px; height: 36px;">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>

        <!-- Resumen en tarjetas con Alpine.js -->
        <div x-show="selectedTab === 'resumen'">
            <div class="row mb-4">
                <!-- Tarjeta de Eventos -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 10px; overflow: hidden;">
                        <div style="height: 6px; background: linear-gradient(90deg, #4e73df 0%, #6f42c1 100%);"></div>
                        <div class="card-body py-3 position-relative">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="text-primary font-weight-bold text-uppercase mb-0">Total Eventos</h6>
                                <div class="rounded-circle bg-primary bg-opacity-10 p-2 d-flex">
                                    <i class="fas fa-calendar-check text-primary"></i>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-end">
                                <h2 class="display-4 mb-0 font-weight-bold">{{ $totales['eventos'] }}</h2>
                                <span class="ms-2 small text-success"><i class="fas fa-arrow-up me-1"></i>12%</span>
                            </div>
                            
                            <p class="text-muted small mt-2 mb-0">Desde {{ $periodo === 'mensual' ? 'el mes pasado' : 'el año pasado' }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Tarjeta de Participantes -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 10px; overflow: hidden;">
                        <div style="height: 6px; background: linear-gradient(90deg, #36b9cc 0%, #1cc88a 100%);"></div>
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="text-info font-weight-bold text-uppercase mb-0">Participantes</h6>
                                <div class="rounded-circle bg-info bg-opacity-10 p-2 d-flex">
                                    <i class="fas fa-users text-info"></i>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-end">
                                <h2 class="display-4 mb-0 font-weight-bold">{{ $totales['participantes'] }}</h2>
                                <span class="ms-2 small text-success"><i class="fas fa-arrow-up me-1"></i>8%</span>
                            </div>
                            
                            <p class="text-muted small mt-2 mb-0">Inscritos en eventos</p>
                        </div>
                    </div>
                </div>
                
                <!-- Tarjeta de Asistentes -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 10px; overflow: hidden;">
                        <div style="height: 6px; background: linear-gradient(90deg, #1cc88a 0%, #2ecc71 100%);"></div>
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="text-success font-weight-bold text-uppercase mb-0">Asistentes</h6>
                                <div class="rounded-circle bg-success bg-opacity-10 p-2 d-flex">
                                    <i class="fas fa-clipboard-check text-success"></i>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-end">
                                <h2 class="display-4 mb-0 font-weight-bold">{{ $totales['asistentes'] }}</h2>
                                <span class="ms-2 small text-success"><i class="fas fa-arrow-up me-1"></i>5%</span>
                            </div>
                            
                            <p class="text-muted small mt-2 mb-0">Asistencia confirmada</p>
                        </div>
                    </div>
                </div>
                
                <!-- Tarjeta de Tasa de Asistencia -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 10px; overflow: hidden;">
                        <div style="height: 6px; background: linear-gradient(90deg, #f6c23e 0%, #fd7e14 100%);"></div>
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="text-warning font-weight-bold text-uppercase mb-0">Tasa Asistencia</h6>
                                <div class="rounded-circle bg-warning bg-opacity-10 p-2 d-flex">
                                    <i class="fas fa-percentage text-warning"></i>
                                </div>
                            </div>
                            
                            <div class="mb-2">
                                <h2 class="display-4 mb-0 font-weight-bold">{{ $totales['tasa_asistencia'] }}%</h2>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <div class="progress w-100" style="height: 8px; border-radius: 4px;">
                                    <div class="progress-bar bg-warning" role="progressbar"
                                        style="width: {{ $totales['tasa_asistencia'] }}%; border-radius: 4px;" 
                                        aria-valuenow="{{ $totales['tasa_asistencia'] }}"
                                        aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="ms-2 small text-muted">Meta: 80%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráficos con tabs específicos -->
        <div x-show="selectedTab === 'tendencias'" class="animate__animated animate__fadeIn">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 10px; overflow: hidden;">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white border-bottom-0">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-chart-line me-2"></i>
                                Tendencias de Eventos por {{ $periodo === 'mensual' ? 'Día' : 'Mes' }}
                            </h6>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary btn-sm active" id="btnLinear">
                                    <i class="fas fa-chart-line"></i>
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="btnBar">
                                    <i class="fas fa-chart-bar"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body pt-0 pb-4">
                            <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                <span>Eventos creados: <span class="text-primary fw-bold">{{ array_sum($graficos['eventos_periodo']) }}</span></span>
                                <span>Promedio: <span class="text-success fw-bold">{{ number_format(array_sum($graficos['eventos_periodo']) / (count($graficos['eventos_periodo']) ?: 1), 1) }}</span> por {{ $periodo === 'mensual' ? 'día' : 'mes' }}</span>
                            </div>
                            <div class="chart-area" style="height: 320px;">
                                <canvas id="chartEventos"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Distribución -->
        <div x-show="selectedTab === 'distribucion'" class="animate__animated animate__fadeIn">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 10px; overflow: hidden;">
                        <div class="card-header py-3 bg-white border-bottom-0">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-chart-pie me-2"></i>
                                Asistencia vs. Ausencia
                            </h6>
                        </div>
                        <div class="card-body pt-0">
                            <div class="text-center small mb-3">
                                <span class="me-3"><i class="fas fa-circle text-primary"></i> Asistentes</span>
                                <span class="me-3"><i class="fas fa-circle text-danger"></i> No Asistentes</span>
                                <span><i class="fas fa-circle text-warning"></i> Pendientes</span>
                            </div>
                            <div class="chart-pie" style="height: 280px;">
                                <canvas id="chartAsistencia"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 10px; overflow: hidden;">
                        <div class="card-header py-3 bg-white border-bottom-0">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-th-large me-2"></i>
                                Eventos por Tipo
                            </h6>
                        </div>
                        <div class="card-body pt-0">
                            <div class="d-flex justify-content-end mb-3">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-secondary btn-sm active" id="btnShowAll">
                                        <i class="fas fa-border-all"></i> Todos
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm" id="btnShowTop5">
                                        <i class="fas fa-trophy"></i> Top 5
                                    </button>
                                </div>
                            </div>
                            <div class="chart-bar" style="height: 280px;">
                                <canvas id="chartTiposEvento"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proyectos y eventos -->
        <div x-show="selectedTab === 'proyectos'" class="animate__animated animate__fadeIn">
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 10px; overflow: hidden;">
                        <div class="card-header py-3 bg-white border-bottom-0">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-project-diagram me-2"></i>
                                Relación Proyectos-Eventos
                            </h6>
                        </div>
                        <div class="card-body pt-0">
                            <div class="alert alert-info border-0 shadow-sm bg-info bg-opacity-10">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="fas fa-info-circle fa-2x text-info"></i>
                                    </div>
                                    <div>
                                        <h5 class="alert-heading mb-1 text-info">Visualización Interactiva</h5>
                                        <p class="mb-0">Esta vista muestra la relación entre proyectos y eventos. Puede hacer clic en cualquier barra para ver los detalles específicos.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="chart-bar" style="height: 320px;">
                                <canvas id="chartProyectosEventos"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
<script>
    let chartEventos;
    let chartAsistencia;
    let chartTiposEvento;

    document.addEventListener('livewire:initialized', function() {
        inicializarGraficos();

        Livewire.on('refreshCharts', function() {
            destruirGraficos();
            inicializarGraficos();
        });
    });

    function inicializarGraficos() {
        // Gráfico de eventos por periodo
        const ctxEventos = document.getElementById('chartEventos').getContext('2d');
        chartEventos = new Chart(ctxEventos, {
            type: 'line',
            data: {
                labels: @json($graficos['labels_periodo']),
                datasets: [{
                    label: 'Eventos',
                    data: @json($graficos['eventos_periodo']),
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Gráfico de asistencia
        const ctxAsistencia = document.getElementById('chartAsistencia').getContext('2d');
        chartAsistencia = new Chart(ctxAsistencia, {
            type: 'doughnut',
            data: {
                labels: ['Asistentes', 'No Asistentes'],
                datasets: [{
                    data: [{{ $totales['asistentes'] }}, {{ $totales['participantes'] - $totales['asistentes'] }}],
                    backgroundColor: ['#4e73df', '#e74a3b'],
                    hoverBackgroundColor: ['#2e59d9', '#c0392b'],
                    hoverBorderColor: "rgba(234, 236, 244, 1)",
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Gráfico de tipos de evento
        const ctxTipos = document.getElementById('chartTiposEvento').getContext('2d');
        chartTiposEvento = new Chart(ctxTipos, {
            type: 'bar',
            data: {
                labels: @json($graficos['eventos_por_tipo_labels']),
                datasets: [{
                    label: 'Nº Eventos',
                    data: @json($graficos['eventos_por_tipo_data']),
                    backgroundColor: 'rgba(78, 115, 223, 0.8)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function destruirGraficos() {
        if (chartEventos) chartEventos.destroy();
        if (chartAsistencia) chartAsistencia.destroy();
        if (chartTiposEvento) chartTiposEvento.destroy();
    }

    document.addEventListener('livewire:update', function() {
        destruirGraficos();
        setTimeout(() => {
            inicializarGraficos();
        }, 300);
    });
</script>
@endpush
