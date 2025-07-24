<div x-data="dashboardManager()" x-init="initDashboard()">
    {{-- Header del Dashboard con Controles --}}
    <div class="dashboard-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="dashboard-title">
                    <i class="fas fa-chart-area text-primary"></i>
                    Dashboard Gerencial Interactivo
                </h2>
                <p class="text-muted mb-0">Análisis en tiempo real de proyectos e innovación</p>
            </div>
            <div class="col-md-6">
                <div class="dashboard-controls d-flex justify-content-end align-items-center">
                    {{-- Selector de Período --}}
                    <div class="form-group mb-0 mr-3">
                        <select class="form-control form-control-sm" x-model="selectedPeriod" @change="updateDashboard()">
                            <option value="7">Últimos 7 días</option>
                            <option value="30" selected>Últimos 30 días</option>
                            <option value="90">Últimos 3 meses</option>
                            <option value="365">Último año</option>
                            <option value="all">Todo el tiempo</option>
                        </select>
                    </div>
                    {{-- Botón de Actualizar --}}
                    <button class="btn btn-outline-primary btn-sm mr-2" @click="refreshDashboard()" :disabled="loading">
                        <i class="fas fa-sync-alt" :class="{'fa-spin': loading}"></i>
                        <span x-show="!loading">Actualizar</span>
                        <span x-show="loading">Cargando...</span>
                    </button>
                    {{-- Botón de Exportar --}}
                    <div class="dropdown">
                        <button class="btn btn-success btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                            <i class="fas fa-download"></i> Exportar
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" @click="exportToPDF()">
                                <i class="fas fa-file-pdf text-danger"></i> Exportar PDF
                            </a>
                            <a class="dropdown-item" href="#" @click="exportToExcel()">
                                <i class="fas fa-file-excel text-success"></i> Exportar Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sección 1: KPIs Principales con Animaciones --}}
    <div class="row" id="kpis-section">
        <!-- Proyectos Activos -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card h-100 kpi-card" 
                 x-data="{ animated: false }" 
                 x-intersect="animated = true"
                 :class="{ 'kpi-animated': animated }">
                <div class="card-body position-relative">
                    <div class="kpi-background-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 font-weight-bold">Proyectos Activos</h6>
                        <div class="kpi-icon-container">
                            <i class="fas fa-tasks fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="kpi-value-container mt-3">
                        <h2 class="kpi-number mb-0" x-text="animateNumber({{ $proyectosActivos }}, animated)">0</h2>
                        <div class="kpi-trend">
                            <small class="text-muted">Proyectos en ejecución</small>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-primary" 
                                     :style="`width: ${animated ? '85' : '0'}%`" 
                                     style="transition: width 1.5s ease-in-out;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Presupuesto Total -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card h-100 kpi-card" 
                 x-data="{ animated: false }" 
                 x-intersect="animated = true"
                 :class="{ 'kpi-animated': animated }">
                <div class="card-body position-relative">
                    <div class="kpi-background-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 font-weight-bold">Presupuesto Total</h6>
                        <div class="kpi-icon-container">
                            <i class="fas fa-wallet fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="kpi-value-container mt-3">
                        <h2 class="kpi-number mb-0" x-text="formatCurrency({{ $presupuestoTotal }}, animated)">S/ 0.00</h2>
                        <div class="kpi-trend">
                            <small class="text-muted">Suma de presupuestos</small>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-success" 
                                     :style="`width: ${animated ? '92' : '0'}%`" 
                                     style="transition: width 1.5s ease-in-out;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financiamiento Externo -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card h-100 kpi-card" 
                 x-data="{ animated: false }" 
                 x-intersect="animated = true"
                 :class="{ 'kpi-animated': animated }">
                <div class="card-body position-relative">
                    <div class="kpi-background-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 font-weight-bold">Financiamiento Externo</h6>
                        <div class="kpi-icon-container">
                            <i class="fas fa-hand-holding-usd fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="kpi-value-container mt-3">
                        <h2 class="kpi-number mb-0" x-text="formatCurrency({{ $financiamientoExterno }}, animated)">S/ 0.00</h2>
                        <div class="kpi-trend">
                            <small class="text-muted">En subvenciones</small>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-info" 
                                     :style="`width: ${animated ? '78' : '0'}%`" 
                                     style="transition: width 1.5s ease-in-out;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Solicitudes de Patente -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card h-100 kpi-card" 
                 x-data="{ animated: false }" 
                 x-intersect="animated = true"
                 :class="{ 'kpi-animated': animated }">
                <div class="card-body position-relative">
                    <div class="kpi-background-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 font-weight-bold">Solicitudes de Patente</h6>
                        <div class="kpi-icon-container">
                            <i class="fas fa-file-alt fa-2x text-warning"></i>
                        </div>
                    </div>
                    <div class="kpi-value-container mt-3">
                        <h2 class="kpi-number mb-0" x-text="animateNumber({{ $solicitudesPatente }}, animated)">0</h2>
                        <div class="kpi-trend">
                            <small class="text-muted">Propiedad Intelectual</small>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-warning" 
                                     :style="`width: ${animated ? '65' : '0'}%`" 
                                     style="transition: width 1.5s ease-in-out;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sección 2: Gráficos Interactivos --}}
    <div class="row mt-4" id="charts-section">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line mr-2"></i>
                        Análisis Visual Interactivo
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        {{-- Gráfico de Proyectos por Estado --}}
                        <div class="col-lg-6 mb-4">
                            <div class="chart-container">
                                <h6 class="chart-title">Distribución por Estado</h6>
                                <div class="chart-wrapper">
                                    <canvas id="proyectosPorEstadoChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Gráfico de Proyectos por Escuela --}}
                        <div class="col-lg-6 mb-4">
                            <div class="chart-container">
                                <h6 class="chart-title">Proyectos por Escuela</h6>
                                <div class="chart-wrapper">
                                    <canvas id="proyectosPorEscuelaChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        {{-- Gráfico de Evolución Temporal --}}
                        <div class="col-lg-8 mb-4">
                            <div class="chart-container">
                                <h6 class="chart-title">Evolución Temporal de Proyectos</h6>
                                <div class="chart-wrapper">
                                    <canvas id="evolucionProyectosChart" width="600" height="300"></canvas>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Gráfico de Top Proyectos --}}
                        <div class="col-lg-4 mb-4">
                            <div class="chart-container">
                                <h6 class="chart-title">Top Proyectos por Presupuesto</h6>
                                <div class="chart-wrapper">
                                    <canvas id="topProyectosChart" width="300" height="300"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sección 3: Producción y Propiedad Intelectual (Histórico) --}}
    <div class="mt-4">
        <h5 class="mb-3" style="font-weight: 600; color: #374151;">Producción y Propiedad Intelectual (Histórico)</h5>
        <div class="row">
            {{-- Patentes Solicitadas --}}
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Patentes Solicitadas</h6>
                            <i class="fas fa-file-invoice fa-2x text-primary"></i>
                        </div>
                        <h2 class="mt-3 mb-0">{{ $patentesSolicitadasHistorico }}</h2>
                        <small class="text-muted">Total histórico</small>
                    </div>
                </div>
            </div>

            {{-- Patentes Concedidas --}}
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Patentes Concedidas</h6>
                            <i class="fas fa-award fa-2x text-success"></i>
                        </div>
                        <h2 class="mt-3 mb-0">{{ $patentesConcedidasHistorico }}</h2>
                        <small class="text-muted">Total histórico</small>
                    </div>
                </div>
            </div>

            {{-- Tasa de Éxito de Patentes --}}
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Tasa de Éxito de Patentes</h6>
                            <i class="fas fa-chart-line fa-2x text-info"></i>
                        </div>
                        <h2 class="mt-3 mb-0">{{ number_format($tasaExitoPatentes, 1) }}%</h2>
                        <small class="text-muted">Concedidas vs. Solicitadas</small>
                    </div>
                </div>
            </div>

            {{-- Registros de Software --}}
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Registros de Software</h6>
                            <i class="fas fa-laptop-code fa-2x text-dark"></i>
                        </div>
                        <h2 class="mt-3 mb-0">{{ $registrosSoftware }}</h2>
                        <small class="text-muted">Total histórico</small>
                    </div>
                </div>
            </div>
            
            {{-- Derechos de Autor --}}
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Derechos de Autor</h6>
                            <i class="fas fa-copyright fa-2x text-secondary"></i>
                        </div>
                        <h2 class="mt-3 mb-0">{{ $derechosAutor }}</h2>
                        <small class="text-muted">Total histórico</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sección 3: Impacto Financiero y de Mercado --}}
    <div class="mt-4">
        <h5 class="mb-3" style="font-weight: 600; color: #374151;">Impacto Financiero y de Mercado</h5>
        <div class="row">
            {{-- Ejecución Presupuestal --}}
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Ejecución Presupuestal</h6>
                            <i class="fas fa-percentage fa-2x text-danger"></i>
                        </div>
                        <h2 class="mt-3 mb-0">{{ number_format($ejecucionPresupuestal, 1) }}%</h2>
                        <small class="text-muted">Gasto vs. Presupuesto</small>
                    </div>
                </div>
            </div>

            {{-- Ingresos por Licenciamiento --}}
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Ingresos por Licenciamiento</h6>
                            <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                        </div>
                        <h2 class="mt-3 mb-0">S/ {{ number_format($ingresosPorLicenciamiento, 2) }}</h2>
                        <small class="text-muted">Regalías e ingresos</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Estilos CSS para el Dashboard Interactivo --}}
    <style>
        /* Variables CSS para el tema */
        :root {
            --primary-color: #4f46e5;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #06b6d4;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
        }

        /* Dashboard Header */
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 20px;
            color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .dashboard-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        /* KPI Cards */
        .kpi-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .kpi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .kpi-card.kpi-animated {
            animation: slideInUp 0.6s ease-out;
        }

        .kpi-background-icon {
            position: absolute;
            top: -10px;
            right: -10px;
            font-size: 4rem;
            opacity: 0.1;
            z-index: 1;
        }

        .kpi-icon-container {
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            padding: 10px;
            transition: all 0.3s ease;
        }

        .kpi-card:hover .kpi-icon-container {
            background: rgba(255,255,255,0.2);
            transform: scale(1.1);
        }

        .kpi-number {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .kpi-value-container {
            position: relative;
            z-index: 2;
        }

        /* Chart Containers */
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .chart-container:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .chart-title {
            font-weight: 600;
            color: #374151;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .chart-wrapper {
            position: relative;
            height: 250px;
        }

        /* Animations */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Dashboard Controls */
        .dashboard-controls .form-control {
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .dashboard-controls .form-control:focus {
            background: rgba(255,255,255,0.2);
            border-color: rgba(255,255,255,0.5);
            box-shadow: none;
        }

        .dashboard-controls .form-control option {
            background: #374151;
            color: white;
        }

        /* Loading States */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            border-radius: 15px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-title {
                font-size: 1.4rem;
            }
            
            .kpi-number {
                font-size: 1.8rem;
            }
            
            .dashboard-controls {
                flex-direction: column;
                align-items: stretch !important;
            }
            
            .dashboard-controls > * {
                margin-bottom: 10px;
                margin-right: 0 !important;
            }
        }
    </style>

    {{-- JavaScript para Alpine.js y Chart.js --}}
    <script>
        // Alpine.js Dashboard Manager
        function dashboardManager() {
            return {
                selectedPeriod: '30',
                loading: false,
                charts: {},
                
                initDashboard() {
                    this.loadChartLibrary();
                    this.$nextTick(() => {
                        this.initializeCharts();
                    });
                },
                
                loadChartLibrary() {
                    if (typeof Chart === 'undefined') {
                        const script = document.createElement('script');
                        script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                        script.onload = () => {
                            this.initializeCharts();
                        };
                        document.head.appendChild(script);
                    }
                },
                
                async initializeCharts() {
                    // Cargar datos reales de la base de datos
                    await this.loadRealData();
                },
                
                async loadRealData() {
                    this.loading = true;
                    
                    try {
                        const response = await fetch('/dashboard/datos-graficos', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                periodo: this.selectedPeriod,
                                fecha_inicio: this.getFechaInicio(),
                                fecha_fin: this.getFechaFin()
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            // 📊 ACTUALIZAR KPIs EJECUTIVOS
                            this.updateExecutiveKPIs(data.kpis_ejecutivos);
                            
                            // 📈 CREAR GRÁFICOS CON DATOS REALES
                            this.createExecutiveCharts(data.data);
                        } else {
                            console.error('Error en respuesta:', data.error);
                            this.createFallbackCharts();
                        }
                    } catch (error) {
                        console.error('Error cargando datos:', error);
                        this.createFallbackCharts();
                    } finally {
                        this.loading = false;
                    }
                },
                
                /**
                 * 📊 ACTUALIZAR KPIs EJECUTIVOS EN TIEMPO REAL
                 */
                updateExecutiveKPIs(kpis) {
                    try {
                        // Actualizar métricas de presupuesto
                        if (kpis.metricas_presupuesto) {
                            const presupuesto = kpis.metricas_presupuesto;
                            const presupuestoElement = document.querySelector('[data-kpi="presupuesto-asignado"]');
                            if (presupuestoElement) {
                                presupuestoElement.textContent = this.formatCurrency(presupuesto.presupuesto_asignado);
                            }
                        }
                        
                        // Actualizar alertas de seguimiento
                        if (kpis.alertas_seguimiento) {
                            const alertas = kpis.alertas_seguimiento;
                            const alertasElement = document.querySelector('[data-kpi="total-alertas"]');
                            if (alertasElement) {
                                alertasElement.textContent = alertas.total_alertas;
                            }
                        }
                    } catch (error) {
                        console.error('Error actualizando KPIs:', error);
                    }
                },
                
                /**
                 * 📈 CREAR GRÁFICOS EJECUTIVOS ALINEADOS CON FLUJOS REALES
                 */
                createExecutiveCharts(data) {
                    // Destruir gráficos existentes
                    this.destroyExistingCharts();
                    
                    // 📊 PROYECTOS POR FASE (FLUJO PRINCIPAL)
                    if (data.proyectos_fase) {
                        this.createDoughnutChart('proyectosPorEstadoChart', {
                            labels: data.proyectos_fase.labels || ['Innovación', 'Desarrollo', 'Transferencia', 'Comercialización'],
                            data: data.proyectos_fase.data || [0, 0, 0, 0],
                            colors: data.proyectos_fase.backgroundColor || ['#3B82F6', '#10B981', '#F59E0B', '#EF4444']
                        });
                    }
                    
                    // 💰 PROYECTOS FINANCIADOS (CRÍTICO PARA SEGUIMIENTO)
                    if (data.proyectos_financiados) {
                        this.createBarChart('proyectosPorEscuelaChart', {
                            labels: data.proyectos_financiados.labels || ['Subvencionados', 'Con Presupuesto'],
                            data: data.proyectos_financiados.data || [0, 0],
                            color: '#059669'
                        });
                    }
                    
                    // 📈 DISTRIBUCIÓN TRL (MADUREZ TECNOLÓGICA)
                    if (data.distribucion_trl) {
                        this.createLineChart('evolucionProyectosChart', {
                            labels: data.distribucion_trl.labels || [],
                            datasets: [{
                                label: 'Proyectos por Nivel TRL',
                                data: data.distribucion_trl.data || [],
                                color: '#8B5CF6'
                            }]
                        });
                    }
                    
                    // 🎓 IMPACTO POR ESCUELA
                    if (data.impacto_escuelas) {
                        this.createHorizontalBarChart('topProyectosChart', {
                            labels: data.impacto_escuelas.labels || [],
                            data: data.impacto_escuelas.proyectos || [],
                            color: '#10B981'
                        });
                    }
                },
                
                createFallbackCharts() {
                    // Datos de respaldo en caso de error
                    console.warn('Usando datos de respaldo para los gráficos ejecutivos');
                    
                    this.createDoughnutChart('proyectosPorEstadoChart', {
                        labels: ['Innovación', 'Desarrollo', 'Transferencia', 'Comercialización'],
                        data: [1, 1, 1, 1],
                        colors: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444']
                    });
                    
                    this.createBarChart('proyectosPorEscuelaChart', {
                        labels: ['Sin datos'],
                        data: [0],
                        color: '#e5e7eb'
                    });
                    
                    this.createLineChart('evolucionProyectosChart', {
                        labels: ['Sin datos'],
                        datasets: [{ label: 'Sin datos', data: [0], color: '#e5e7eb' }]
                    });
                    
                    this.createHorizontalBarChart('topProyectosChart', {
                        labels: ['Sin datos'],
                        data: [0],
                        color: '#e5e7eb'
                    });
                },
                
                getFechaInicio() {
                    const now = new Date();
                    switch(this.selectedPeriod) {
                        case '7':
                            return new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
                        case '30':
                            return new Date(now.getTime() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
                        case '90':
                            return new Date(now.getTime() - 90 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
                        case '365':
                            return new Date(now.getTime() - 365 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
                        case 'all':
                            return '2020-01-01';
                        default:
                            return new Date(now.getTime() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
                    }
                },
                
                getFechaFin() {
                    return new Date().toISOString().split('T')[0];
                },
                
                createDoughnutChart(canvasId, config) {
                    const ctx = document.getElementById(canvasId);
                    if (!ctx) return;
                    
                    this.charts[canvasId] = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: config.labels,
                            datasets: [{
                                data: config.data,
                                backgroundColor: config.colors,
                                borderWidth: 0,
                                hoverOffset: 10
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '60%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        usePointStyle: true,
                                        padding: 20
                                    }
                                }
                            }
                        }
                    });
                },
                
                createBarChart(canvasId, config) {
                    const ctx = document.getElementById(canvasId);
                    if (!ctx) return;
                    
                    this.charts[canvasId] = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: config.labels,
                            datasets: [{
                                data: config.data,
                                backgroundColor: config.color + '80',
                                borderColor: config.color,
                                borderWidth: 2,
                                borderRadius: 8,
                                borderSkipped: false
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
                                    beginAtZero: true,
                                    grid: {
                                        color: '#f3f4f6'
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
                },
                
                createLineChart(canvasId, config) {
                    const ctx = document.getElementById(canvasId);
                    if (!ctx) return;
                    
                    const datasets = config.datasets.map(dataset => ({
                        label: dataset.label,
                        data: dataset.data,
                        borderColor: dataset.color,
                        backgroundColor: dataset.color + '20',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: dataset.color,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }));
                    
                    this.charts[canvasId] = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: config.labels,
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        usePointStyle: true,
                                        padding: 20
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: '#f3f4f6'
                                    }
                                },
                                x: {
                                    grid: {
                                        color: '#f3f4f6'
                                    }
                                }
                            }
                        }
                    });
                },
                
                createHorizontalBarChart(canvasId, config) {
                    const ctx = document.getElementById(canvasId);
                    if (!ctx) return;
                    
                    this.charts[canvasId] = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: config.labels,
                            datasets: [{
                                data: config.data,
                                backgroundColor: config.color + '80',
                                borderColor: config.color,
                                borderWidth: 2,
                                borderRadius: 6
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    grid: {
                                        color: '#f3f4f6'
                                    }
                                },
                                y: {
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                },
                
                async updateDashboard() {
                    // Destruir gráficos existentes antes de crear nuevos
                    this.destroyExistingCharts();
                    
                    // Cargar nuevos datos y recrear gráficos
                    await this.loadRealData();
                },
                
                async refreshDashboard() {
                    await this.updateDashboard();
                },
                
                destroyExistingCharts() {
                    // Destruir todos los gráficos existentes para evitar memory leaks
                    Object.keys(this.charts).forEach(chartId => {
                        if (this.charts[chartId]) {
                            this.charts[chartId].destroy();
                            delete this.charts[chartId];
                        }
                    });
                },
                
                exportToPDF() {
                    console.log('Exportando a PDF...');
                    // Implementar exportación PDF
                },
                
                exportToExcel() {
                    console.log('Exportando a Excel...');
                    // Implementar exportación Excel
                },
                
                animateNumber(target, animated) {
                    if (!animated) return 0;
                    return target;
                },
                
                formatCurrency(amount, animated) {
                    if (!animated) return 'S/ 0.00';
                    return 'S/ ' + new Intl.NumberFormat('es-PE').format(amount);
                }
            }
        }
    </script>
</div>
