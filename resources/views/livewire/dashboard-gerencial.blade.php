<div>
    {{-- Header Moderno --}}
    <div class="dashboard-header mb-4">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="h2 mb-0 fw-bold text-dark">Dashboard Gerencial</h1>
                <p class="text-muted mb-0">AnÃ¡lisis en tiempo real del POI - DITT UNHEVAL</p>
            </div>
            <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">
                <div class="d-inline-flex gap-2">
                    <select class="form-select form-select-sm" wire:model.live="filtroRango" style="width: auto;">
                        <option value="month">Este mes</option>
                        <option value="quarter">Este trimestre</option>
                        <option value="year">Este aÃ±o</option>
                    </select>
                    <select class="form-select form-select-sm" wire:model.live="filtroArea" style="width: auto;">
                        <option value="">Todas las Ã¡reas</option>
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
                    <button class="btn btn-sm btn-info" wire:click="cambiarVista('poi')" style="margin-left: 5px;">
                        Test POI
                    </button>
                    <button class="btn btn-sm btn-warning" onclick="testViewChange('poi')" style="margin-left: 5px;">
                        JS POI
                    </button>
                    <button class="btn btn-sm btn-secondary" onclick="testViewChange('transferencia')"
                        style="margin-left: 5px;">
                        JS Transfer
                    </button>
                    <button class="btn btn-sm btn-success" onclick="forceViewChange('poi')" style="margin-left: 5px;">
                        Force POI
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- NavegaciÃ³n con Tabs Modernos --}}
    <div class="nav-tabs-modern mb-4">
        <ul class="nav nav-pills nav-fill gap-2">
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'general' ? 'active' : '' }}" href="#"
                    wire:click.prevent="cambiarVista('general')">
                    <i class="bi bi-speedometer2"></i>
                    <span class="d-none d-sm-inline ms-1">General</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'poi' ? 'active' : '' }}" href="#"
                    wire:click.prevent="cambiarVista('poi')">
                    <i class="bi bi-list-task"></i>
                    <span class="d-none d-sm-inline ms-1">POI</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'innovacion' ? 'active' : '' }}" href="#"
                    wire:click.prevent="cambiarVista('innovacion')">
                    <i class="bi bi-lightbulb"></i>
                    <span class="d-none d-sm-inline ms-1">InnovaciÃ³n</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'transferencia' ? 'active' : '' }}" href="#"
                    wire:click.prevent="cambiarVista('transferencia')">
                    <i class="bi bi-arrow-left-right"></i>
                    <span class="d-none d-sm-inline ms-1">Transferencia</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $vistaActiva == 'pi' ? 'active' : '' }}" href="#"
                    wire:click.prevent="cambiarVista('pi')">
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
                        <div class="kpi-label">EjecuciÃ³n Presupuestal</div>
                        <div class="progress progress-sm mt-2">
                            <div class="progress-bar bg-success"
                                style="width: {{ $kpisGenerales['ejecucion_presupuestal'] }}%"></div>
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
                            <div class="progress-bar bg-info" style="width: {{ $kpisGenerales['cumplimiento_poi'] }}%">
                            </div>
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

        {{-- GrÃ¡ficos Principales --}}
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

        {{-- GrÃ¡fico de DistribuciÃ³n por Ãrea --}}
        <div class="row g-3">
            <div class="col-12">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">DistribuciÃ³n de Tareas por Ãrea</h5>
                    </div>
                    <div class="chart-body">
                        <canvas id="distribucionAreaChart" height="400"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vista InnovaciÃ³n --}}
    <div class="{{ $vistaActiva != 'innovacion' ? 'd-none' : '' }}">
        {{-- KPIs de InnovaciÃ³n --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card-gradient gradient-blue">
                    <div class="stat-value counter-value" data-target="{{ $kpisGenerales['proyectos_activos'] ?? 0 }}">0
                    </div>
                    <div class="stat-label">Proyectos Activos</div>
                    <div class="stat-icon"><i class="bi bi-lightbulb"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card-gradient gradient-green">
                    <div class="stat-value counter-value" data-target="{{ $kpisInnovacion['financiados'] ?? 0 }}">0
                    </div>
                    <div class="stat-label">Financiamiento Externo</div>
                    <div class="stat-icon"><i class="bi bi-bank"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card-gradient gradient-purple">
                    <div class="stat-value counter-value" data-target="{{ $kpisInnovacion['indiceCalidad'] ?? 0 }}">0
                    </div>
                    <div class="stat-label">Ãndice de Calidad %</div>
                    <div class="stat-icon"><i class="bi bi-award"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card-gradient gradient-orange">
                    <div class="stat-value counter-value" data-target="{{ $kpisInnovacion['colaboraciones'] ?? 0 }}">0
                    </div>
                    <div class="stat-label">Colaboraciones Int.</div>
                    <div class="stat-icon"><i class="bi bi-globe"></i></div>
                </div>
            </div>
        </div>

        {{-- GrÃ¡ficos de InnovaciÃ³n --}}
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">
                            <i class="bi bi-graph-up me-2"></i>
                            Proyectos por Tipo de InnovaciÃ³n
                        </h5>
                        <div class="chart-actions">
                            <button class="btn btn-sm btn-light" onclick="exportChart('innovacionTipoChart')">
                                <i class="bi bi-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="innovacionTipoChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">Financiamiento por Fuente</h5>
                    </div>
                    <div class="chart-body">
                        <canvas id="financiamientoChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- MÃ©tricas Adicionales --}}
        <div class="row g-3 mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-gradient"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <h5 class="mb-0">
                            <i class="bi bi-rocket me-2"></i>
                            Indicadores de InnovaciÃ³n
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-primary counter-value"
                                        data-target="{{ $kpisPi['patentes_solicitadas'] ?? 0 }}">0</h3>
                                    <p class="mb-0">Patentes Solicitadas</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-success counter-value"
                                        data-target="{{ $kpisInnovacion['publicaciones'] ?? 0 }}">0</h3>
                                    <p class="mb-0">Publicaciones CientÃ­ficas</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-info counter-value"
                                        data-target="{{ $kpisInnovacion['prototipos'] ?? 0 }}">0</h3>
                                    <p class="mb-0">Prototipos Desarrollados</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-warning counter-value"
                                        data-target="{{ $kpisInnovacion['premios'] ?? 0 }}">0</h3>
                                    <p class="mb-0">Premios y Reconocimientos</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vista Transferencia --}}
    <div class="{{ $vistaActiva != 'transferencia' ? 'd-none' : '' }}">
        {{-- KPIs Principales de Transferencia --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info"><i class="bi bi-arrow-left-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Transferencias</span>
                        <span class="info-box-number">{{ $kpisTransferencia['total_transferencias'] ?? 0 }}</span>
                        <small class="text-muted">{{ $kpisTransferencia['activas'] ?? 0 }} activas,
                            {{ $kpisTransferencia['inactivas'] ?? 0 }} inactivas</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-success"><i class="bi bi-building"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Spin-Offs / Startups</span>
                        <span class="info-box-number">{{ $kpisTransferencia['spin_offs_total'] ?? 0 }}</span>
                        <small class="text-muted">{{ $kpisTransferencia['spin_offs_constituidas'] ?? 0 }}
                            constituidas</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-warning"><i class="bi bi-file-earmark-text"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Contratos {{ date('Y') }}</span>
                        <span class="info-box-number">{{ $kpisTransferencia['contratos_anio'] ?? 0 }}</span>
                        <small class="text-muted">Con proyecto vinculado:
                            {{ $kpisTransferencia['con_proyecto'] ?? 0 }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-primary"><i class="bi bi-currency-dollar"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Valor EconÃ³mico</span>
                        <span class="info-box-number">S/
                            {{ number_format($kpisTransferencia['valor_economico'] ?? 0, 2) }}</span>
                        <small class="text-muted">Empleos generados:
                            {{ $kpisTransferencia['empleos_generados'] ?? 0 }}</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gráfico Principal de Transferencias Realizadas (Como en la imagen) --}}
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="chart-card"
                    style="background: linear-gradient(135deg, #8B2635 0%, #A73D4A 100%); color: white;">
                    <div class="chart-header" style="border-bottom: 1px solid rgba(255,255,255,0.2);">
                        <h4 class="chart-title text-white text-center mb-0"
                            style="font-size: 1.5rem; font-weight: bold;">
                            TRANSFERENCIAS TECNOLÓGICAS REALIZADAS
                        </h4>
                    </div>
                    <div class="chart-body" style="padding: 2rem;">
                        <div class="row text-center mb-4">
                            <div class="col-md-4">
                                <div style="font-size: 2.5rem; font-weight: bold; color: #3b82f6;">{{ $kpisTransferencia['comercial'] ?? 0 }}</div>
                                <div style="font-size: 1rem; color: #fff; letter-spacing: 1px;">COMERCIAL</div>
                            </div>
                            <div class="col-md-4">
                                <div style="font-size: 2.5rem; font-weight: bold; color: #22c55e;">{{ $kpisTransferencia['no_comercial'] ?? 0 }}</div>
                                <div style="font-size: 1rem; color: #fff; letter-spacing: 1px;">NO COMERCIAL</div>
                            </div>
                            <div class="col-md-4">
                                <div style="font-size: 2.5rem; font-weight: bold; color: #f59e42;">{{ $kpisTransferencia['empresas_base_tecnologica'] ?? 0 }}</div>
                                <div style="font-size: 1rem; color: #fff; letter-spacing: 1px;">EMPRESAS DE BASE TECNOLÓGICA</div>
                            </div>
                        </div>
                        <div class="chart-container" style="position: relative; height: 400px;">
                            <canvas id="transferenciasRealizadasChart"></canvas>
                        </div>
                        {{-- Detalles adicionales como en la imagen --}}
                        <div class="row mt-4 text-center">
                            <div class="col-md-4">
                                <div class="transfer-detail">
                                    <h6 class="text-white-50">COMERCIAL</h6>
                                    <ul class="list-unstyled text-white small">
                                        @foreach(($kpisTransferencia['detalle']['Comercial'] ?? []) as $mod => $cant)
                                            <li>• {{ strtoupper($mod) }}: <b>{{ $cant }}</b></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="transfer-detail">
                                    <h6 class="text-white-50">NO COMERCIAL</h6>
                                    <ul class="list-unstyled text-white small">
                                        @foreach(($kpisTransferencia['detalle']['No Comercial'] ?? []) as $mod => $cant)
                                            <li>• {{ strtoupper($mod) }}: <b>{{ $cant }}</b></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="transfer-detail">
                                    <h6 class="text-white-50">hhhfEMPRESAS DE BASE TECNOLÓGICA</h6>
                                    <ul class="list-unstyled text-white small">
                                        @foreach(($kpisTransferencia['detalle']['Generación de Empresas de Base Tecnológica'] ?? []) as $mod => $cant)
                                            <li>• {{ strtoupper($mod) }}: <b>{{ $cant }}</b></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SecciÃ³n de Niveles TRL --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">
                            <i class="bi bi-bar-chart-line me-2"></i>
                            Niveles de Madurez TecnolÃ³gica (TRL)
                        </h5>
                        <div class="chart-actions">
                            <span class="badge bg-primary">{{ $kpisTransferencia['total_niveles'] ?? 0 }} Niveles</span>
                        </div>
                    </div>
                    <div class="chart-body">
                        <div class="trl-overview mb-3">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="trl-stat">
                                        <h3 class="text-primary">{{ $kpisTransferencia['total_niveles'] ?? 0 }}</h3>
                                        <small class="text-muted">Total Niveles</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="trl-stat">
                                        <h3 class="text-success">
                                            {{ $kpisTransferencia['transferencias_asociadas'] ?? 0 }}
                                        </h3>
                                        <small class="text-muted">Transferencias Asociadas</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- GrÃ¡fico TRL con Chart.js --}}
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="trlChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">Estado de Transferencias</h5>
                    </div>
                    <div class="chart-body">
                        <div class="transfer-stats">
                            <div class="stat-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="stat-label">
                                        <i class="bi bi-check-circle text-success me-2"></i>Activas
                                    </span>
                                    <span
                                        class="stat-value text-success">{{ $kpisTransferencia['activas'] ?? 0 }}</span>
                                </div>
                                <div class="progress mt-1" style="height: 4px;">
                                    <div class="progress-bar bg-success"
                                        style="width: {{ ($kpisTransferencia['total_transferencias'] ?? 0) > 0 ? (($kpisTransferencia['activas'] ?? 0) / $kpisTransferencia['total_transferencias']) * 100 : 0 }}%">
                                    </div>
                                </div>
                            </div>
                            <div class="stat-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="stat-label">
                                        <i class="bi bi-pause-circle text-warning me-2"></i>Inactivas
                                    </span>
                                    <span
                                        class="stat-value text-warning">{{ $kpisTransferencia['inactivas'] ?? 0 }}</span>
                                </div>
                                <div class="progress mt-1" style="height: 4px;">
                                    <div class="progress-bar bg-warning"
                                        style="width: {{ ($kpisTransferencia['total_transferencias'] ?? 0) > 0 ? (($kpisTransferencia['inactivas'] ?? 0) / $kpisTransferencia['total_transferencias']) * 100 : 0 }}%">
                                    </div>
                                </div>
                            </div>
                            <div class="stat-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="stat-label">
                                        <i class="bi bi-link-45deg text-info me-2"></i>Con Proyecto
                                    </span>
                                    <span
                                        class="stat-value text-info">{{ $kpisTransferencia['con_proyecto'] ?? 0 }}</span>
                                </div>
                                <div class="progress mt-1" style="height: 4px;">
                                    <div class="progress-bar bg-info" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                        {{-- GrÃ¡fico de estado con Chart.js --}}
                        <div class="chart-container" style="position: relative; height: 200px;">
                            <canvas id="transferStatusChart"></canvas>
                        </div>
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <span class="badge bg-success me-2">{{ $kpisTransferencia['activas'] ?? 0 }}
                                    Activas</span>
                                <span class="badge bg-warning">{{ $kpisTransferencia['inactivas'] ?? 0 }}
                                    Inactivas</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Resumen Simple de Transferencias --}}
        <div class="row g-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-graph-up me-2"></i>
                            Resumen de Transferencias TecnolÃ³gicas
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="p-3">
                                    <h3 class="text-primary">{{ $kpisTransferencia['total_transferencias'] ?? 0 }}</h3>
                                    <p class="mb-0">Total Transferencias</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3">
                                    <h3 class="text-success">{{ $kpisTransferencia['spin_offs_total'] ?? 0 }}</h3>
                                    <p class="mb-0">Spin-Offs / Startups</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3">
                                    <h3 class="text-info">{{ $kpisTransferencia['con_proyecto'] ?? 0 }}</h3>
                                    <p class="mb-0">Con Proyecto Vinculado</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vista Propiedad Intelectual --}}
    <div class="{{ $vistaActiva != 'pi' ? 'd-none' : '' }}">
        {{-- KPIs de Propiedad Intelectual --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="counter-card">
                    <div class="counter-value" data-target="{{ $kpisPi['portafolio'] ?? 0 }}">0</div>
                    <div class="counter-label">Portafolio PI</div>
                    <div class="counter-icon"><i class="bi bi-folder-check"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="counter-card">
                    <div class="counter-value" data-target="{{ $kpisPi['tasaExito'] ?? 0 }}">0</div>
                    <div class="counter-label">Tasa de Ã‰xito %</div>
                    <div class="counter-icon"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="counter-card">
                    <div class="counter-value" data-target="{{ $kpisPi['valorCartera'] ?? 0 }}">0</div>
                    <div class="counter-label">Valor de Cartera (S/)</div>
                    <div class="counter-icon"><i class="bi bi-currency-dollar"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="counter-card">
                    <div class="counter-value" data-target="{{ $kpisPi['asesorias'] ?? 0 }}">0</div>
                    <div class="counter-label">AsesorÃ­as</div>
                    <div class="counter-icon"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>

        {{-- GrÃ¡ficos de Propiedad Intelectual --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">
                            <i class="bi bi-shield-check me-2"></i>
                            Tipos de Propiedad Intelectual
                        </h5>
                        <div class="chart-actions">
                            <button class="btn btn-sm btn-light" onclick="exportChart('tiposPIChart')">
                                <i class="bi bi-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="tiposPIChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">Estado de Solicitudes</h5>
                    </div>
                    <div class="chart-body">
                        <canvas id="estadoSolicitudesChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Resumen de Propiedad Intelectual --}}
        <div class="row g-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-gradient"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <h5 class="mb-0">
                            <i class="bi bi-award me-2"></i>
                            Resumen de Propiedad Intelectual
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center p-3">
                                    <h3 class="text-primary counter-value" data-target="{{ $kpisPi['patentes'] ?? 0 }}">
                                        0</h3>
                                    <h6 class="text-uppercase text-muted mb-3">Patentes</h6>
                                    <ul class="list-unstyled text-start">
                                        <li><i class="bi bi-check2 text-success me-2"></i>InvenciÃ³n</li>
                                        <li><i class="bi bi-check2 text-success me-2"></i>Modelo de Utilidad</li>
                                        <li><i class="bi bi-check2 text-success me-2"></i>DiseÃ±o Industrial</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3">
                                    <h3 class="text-success counter-value" data-target="{{ $kpisPi['marcas'] ?? 0 }}">0
                                    </h3>
                                    <h6 class="text-uppercase text-muted mb-3">Marcas</h6>
                                    <ul class="list-unstyled text-start">
                                        <li><i class="bi bi-tag text-info me-2"></i>Marcas Comerciales</li>
                                        <li><i class="bi bi-tag text-info me-2"></i>Marcas de Servicio</li>
                                        <li><i class="bi bi-tag text-info me-2"></i>Nombres Comerciales</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3">
                                    <h3 class="text-info counter-value"
                                        data-target="{{ $kpisPi['derechos_autor'] ?? 0 }}">0</h3>
                                    <h6 class="text-uppercase text-muted mb-3">Derechos de Autor</h6>
                                    <ul class="list-unstyled text-start">
                                        <li><i class="bi bi-book text-warning me-2"></i>Software</li>
                                        <li><i class="bi bi-book text-warning me-2"></i>Publicaciones</li>
                                        <li><i class="bi bi-book text-warning me-2"></i>Material DidÃ¡ctico</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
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

        /* NavegaciÃ³n Moderna */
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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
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
            position: relative;
            overflow: hidden;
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

        .counter-icon {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 2rem;
            color: var(--primary-color);
            opacity: 0.3;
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
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .kpi-card,
        .chart-card,
        .mini-stat-card,
        .stat-card-gradient,
        .info-box,
        .counter-card {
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

            .kpi-value,
            .stat-value,
            .counter-value {
                font-size: 1.75rem;
            }

            .chart-body {
                padding: 0.75rem;
            }
        }

        /* KPI Cards Modernas */
        .kpi-card-modern {
            position: relative;
            border-radius: 20px;
            padding: 2rem;
            color: white;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.4s ease;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .kpi-card-modern:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .kpi-icon-modern {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            font-size: 2.5rem;
            opacity: 0.3;
        }

        .kpi-value-modern {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .kpi-label-modern {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .kpi-detail-modern {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .kpi-wave {
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: wave 3s ease-in-out infinite;
        }

        @keyframes wave {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
            }

            50% {
                transform: scale(1.1) rotate(180deg);
            }
        }

        /* Chart Cards Modernas */
        .chart-card-modern {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .chart-card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .chart-header-modern {
            padding: 1.5rem 2rem;
            background: linear-gradient(135deg, #f8f9fc 0%, #e3e6f0 100%);
            border-bottom: 1px solid #e3e6f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chart-title-modern {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2e3a4b;
            display: flex;
            align-items: center;
        }

        .chart-actions-modern {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .badge-modern {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .btn-export-modern {
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn-export-modern:hover {
            background: #2e59d9;
            transform: scale(1.1);
        }

        .chart-body-modern {
            padding: 2rem;
        }

        .chart-container-modern {
            position: relative;
            margin-top: 1rem;
        }

        /* Stats Modernas */
        .stat-modern {
            padding: 1rem;
            background: rgba(78, 115, 223, 0.1);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .stat-modern:hover {
            background: rgba(78, 115, 223, 0.2);
            transform: scale(1.05);
        }

        /* Transfer Legend */
        .transfer-legend-modern {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .legend-item-modern {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .legend-color-modern {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .legend-text-modern {
            font-size: 0.85rem;
            color: #5a5c69;
        }

        /* Impact Dashboard */
        .impact-dashboard-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 25px;
            color: white;
            overflow: hidden;
            position: relative;
        }

        .impact-header-modern {
            padding: 2rem 2rem 1rem;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .impact-title-modern {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .impact-subtitle-modern {
            font-size: 1rem;
            opacity: 0.9;
        }

        .impact-body-modern {
            padding: 1rem 2rem 2rem;
            position: relative;
            z-index: 2;
        }

        .impact-metric-modern {
            text-align: center;
            padding: 2rem 1rem;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .impact-metric-modern:hover {
            transform: translateY(-10px);
        }

        .impact-metric-modern.commercial {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
        }

        .impact-metric-modern.non-commercial {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .impact-metric-modern.startups {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .impact-number-modern {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .impact-label-modern {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .impact-details-modern {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .impact-item-modern {
            margin-bottom: 0.3rem;
        }

        .impact-icon-modern {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 2rem;
            opacity: 0.3;
        }

        /* Transfer Summary Card */
        .transfer-summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
            overflow: hidden;
            box-shadow: var(--hover-shadow);
        }

        .transfer-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .transfer-body {
            padding: 2rem 1.5rem;
        }

        .transfer-metric {
            padding: 1rem;
        }

        .metric-value {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .metric-label {
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .metric-details small {
            opacity: 0.8;
            font-size: 0.75rem;
        }

        /* TRL Stats */
        .trl-overview {
            background: #f8f9fc;
            border-radius: 8px;
            padding: 1rem;
        }

        .trl-stat h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }

        /* Transfer Stats */
        .transfer-stats .stat-item {
            padding: 0.75rem;
            background: #f8f9fc;
            border-radius: 8px;
            margin-bottom: 0.75rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #5a5c69;
        }

        .stat-value {
            font-weight: 600;
            font-size: 1.125rem;
        }

        /* Print Styles */
        @media print {

            .btn,
            .form-select,
            .nav-tabs-modern {
                display: none !important;
            }

            .chart-card,
            .transfer-summary-card {
                page-break-inside: avoid;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('js/dashboard-professional.js') }}?v={{ time() }}"></script>
    <script>
        // DATOS DESDE LIVEWIRE - Hacer disponibles globalmente
        window.dashboardData = @json($datosGraficos ?? []);
        window.transferKpis = @json($kpisTransferencia ?? []);
        window.poiKpis = @json($kpisPoi ?? []);
        window.generalKpis = @json($kpisGenerales ?? []);

        console.log('Dashboard Gerencial - Datos cargados');
        console.log('Dashboard Data:', window.dashboardData);
        console.log('Transfer KPIs:', window.transferKpis);

        // 🔍 DIAGNÓSTICO: Verificar estado de Livewire
        console.log('🔍 DIAGNÓSTICO DESPUÉS DE CACHE CLEAR:');
        console.log('  - Livewire disponible:', typeof window.Livewire !== 'undefined');
        console.log('  - Vista activa actual:', '{{ $vistaActiva }}');
        console.log('  - Elementos de navegación:', document.querySelectorAll('.nav-link').length);

        // ✅ Verificar datos específicos del gráfico principal
        if (window.transferKpis) {
            console.log('📈 DATOS REALES DEL GRÁFICO:');
            console.log('  - Comercial:', window.transferKpis.comercial || 0);
            console.log('  - No Comercial:', window.transferKpis.no_comercial || 0);
            console.log('  - Empresas Base Tecnológica:', window.transferKpis.empresas_base_tecnologica || 0);

            // Verificar que NO sean los valores ficticios
            if (window.transferKpis.comercial === 350 || window.transferKpis.no_comercial === 7523 || window.transferKpis.empresas_base_tecnologica === 35) {
                console.error('❌ PROBLEMA: Aún se están cargando valores ficticios!');
            } else {
                console.log('✅ CORRECTO: Se están cargando datos reales');
            }
        } else {
            console.error('❌ PROBLEMA: window.transferKpis no está definido');
        }

        // 🚨 SCRIPT DE EMERGENCIA: Manejo manual de vistas si Livewire falla
        function emergencyViewHandler() {
            console.log('🚨 Activando manejo manual de vistas...');

            document.querySelectorAll('.nav-link').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();

                    const text = this.textContent.trim();
                    let targetView = 'general';

                    if (text.includes('POI')) targetView = 'poi';
                    else if (text.includes('Innovación')) targetView = 'innovacion';
                    else if (text.includes('Transferencia')) targetView = 'transferencia';
                    else if (text.includes('Prop. Intelectual')) targetView = 'pi';

                    console.log('🔄 Cambiando vista manualmente a:', targetView);

                    // Actualizar pestañas activas
                    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');

                    // Mostrar/ocultar vistas
                    const views = {
                        'general': document.querySelector('div[class*="vistaActiva != \'general\'"]')?.parentElement,
                        'poi': document.querySelector('div[class*="vistaActiva != \'poi\'"]')?.parentElement,
                        'innovacion': document.querySelector('div[class*="vistaActiva != \'innovacion\'"]')?.parentElement,
                        'transferencia': document.querySelector('div[class*="vistaActiva != \'transferencia\'"]')?.parentElement,
                        'pi': document.querySelector('div[class*="vistaActiva != \'pi\'"]')?.parentElement
                    };

                    // Ocultar todas las vistas
                    Object.values(views).forEach(view => {
                        if (view) view.classList.add('d-none');
                    });

                    // Mostrar vista seleccionada
                    if (views[targetView]) {
                        views[targetView].classList.remove('d-none');
                    }

                    // Recrear gráficos si es necesario
                    if (typeof window.createAllProfessionalCharts === 'function') {
                        setTimeout(() => window.createAllProfessionalCharts(), 300);
                    }
                });
            });
        }

        // Escuchar eventos de Livewire
        document.addEventListener('livewire:initialized', function () {
            console.log('Livewire inicializado - Dashboard Gerencial');

            // Escuchar cambios de vista
            window.Livewire.on('vista-cambiada', function (event) {
                console.log('Vista cambiada a:', event.vista);
                setTimeout(function () {
                    if (typeof window.createAllProfessionalCharts === 'function') {
                        window.createAllProfessionalCharts();
                    }
                }, 500);
            });
        });

        // Manejo simplificado de pestañas - Dejamos que Livewire maneje el estado
        document.addEventListener('click', function (e) {
            const navLink = e.target.closest('.nav-link');
            if (navLink && navLink.hasAttribute('wire:click.prevent')) {
                console.log('🔄 Cambio de pestaña iniciado');

                // Actualizar gráficos después de que Livewire haya terminado
                window.Livewire.hook('morph.updated', () => {
                    if (typeof window.createAllProfessionalCharts === 'function') {
                        setTimeout(() => {
                            console.log('Actualizando gráficos...');
                            window.createAllProfessionalCharts();
                        }, 300);
                    }
                });
            }
        });

        // Función para cambiar vistas manualmente con JavaScript puro
        function cambiarVistaManual(targetView) {
            console.log('🔄 Cambiando vista manualmente a:', targetView);

            // Buscar todos los divs principales que contienen las vistas
            const vistaDivs = [];

            // Buscar divs que contengan elementos característicos de cada vista
            document.querySelectorAll('div').forEach(div => {
                const hasKpiCard = div.querySelector('.kpi-card');
                const hasMiniStatCard = div.querySelector('.mini-stat-card');
                const hasInfoBox = div.querySelector('.info-box');
                const hasCounterCard = div.querySelector('.counter-card');
                const hasStatCardGradient = div.querySelector('.stat-card-gradient');

                if (hasKpiCard || hasMiniStatCard || hasInfoBox || hasCounterCard || hasStatCardGradient) {
                    // Verificar que sea un div principal (no anidado)
                    const parent = div.parentElement;
                    if (parent && (parent.classList.contains('container-fluid') || parent.tagName === 'DIV')) {
                        vistaDivs.push(div);
                    }
                }
            });

            console.log('📋 Vistas encontradas:', vistaDivs.length);

            // Mapeo de vistas en el orden que aparecen en el HTML
            const viewOrder = ['general', 'poi', 'innovacion', 'transferencia', 'pi'];
            const targetIndex = viewOrder.indexOf(targetView);

            if (targetIndex === -1) {
                console.error('❌ Vista no encontrada:', targetView);
                return;
            }

            // Mostrar solo la vista objetivo
            vistaDivs.forEach((div, index) => {
                if (index === targetIndex) {
                    div.classList.remove('d-none');
                    div.style.display = 'block';
                    console.log(`✅ Mostrando vista ${targetView} (índice ${index})`);
                } else {
                    div.classList.add('d-none');
                    div.style.display = 'none';
                }
            });

            console.log('✅ Vista cambiada exitosamente a:', targetView);
        }

        // Función de EMERGENCIA - Cambio directo sin Livewire
        window.forceViewChange = function (targetView) {
            console.log('🚨 EMERGENCIA: Forzando cambio a vista:', targetView);

            // Actualizar pestañas activas
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                const text = link.textContent.trim().toLowerCase();

                if ((targetView === 'poi' && text.includes('poi')) ||
                    (targetView === 'transferencia' && text.includes('transferencia')) ||
                    (targetView === 'innovacion' && text.includes('innovación')) ||
                    (targetView === 'pi' && text.includes('intelectual')) ||
                    (targetView === 'general' && text.includes('general'))) {
                    link.classList.add('active');
                }
            });

            // Cambiar vista manualmente
            cambiarVistaManual(targetView);

            // Recrear gráficos
            setTimeout(function () {
                if (typeof window.createAllProfessionalCharts === 'function') {
                    window.createAllProfessionalCharts();
                }
            }, 500);
        }

        // Función de diagnóstico
        window.diagnosticarVistas = function () {
            console.log('🔍 DIAGNÓSTICO DE VISTAS:');

            const mainContainer = document.querySelector('.nav-tabs-modern').parentElement;
            const allChildren = Array.from(mainContainer.children);

            console.log('📋 Total elementos encontrados:', allChildren.length);

            allChildren.forEach((child, index) => {
                const hasContent = child.querySelector('.kpi-card, .mini-stat-card, .info-box, .counter-card, .stat-card-gradient, .chart-card');
                const isHidden = child.classList.contains('d-none');
                const display = window.getComputedStyle(child).display;

                console.log(`${index}: ${child.tagName} - Contenido: ${!!hasContent} - d-none: ${isHidden} - display: ${display}`);
            });
        };

        // Función para probar todas las vistas
        window.probarTodasLasVistas = function () {
            const vistas = ['general', 'poi', 'innovacion', 'transferencia', 'pi'];
            let index = 0;

            function siguienteVista() {
                if (index < vistas.length) {
                    console.log(`🧪 Probando vista: ${vistas[index]}`);
                    forceViewChange(vistas[index]);
                    index++;
                    setTimeout(siguienteVista, 2000);
                } else {
                    console.log('✅ Prueba de todas las vistas completada');
                }
            }

            siguienteVista();
        };

        console.log('Dashboard Gerencial JavaScript cargado');
        console.log('💡 Funciones disponibles:');
        console.log('  - diagnosticarVistas() - Ver estado de las vistas');
        console.log('  - forceViewChange("vista") - Cambiar vista manualmente');
        console.log('  - probarTodasLasVistas() - Probar todas las vistas automáticamente');

        // 🚨 ACTIVAR SCRIPT DE EMERGENCIA si Livewire no funciona
        setTimeout(function () {
            if (typeof window.Livewire === 'undefined') {
                console.warn('⚠️ Livewire no disponible, activando manejo manual');
                emergencyViewHandler();
            } else {
                console.log('✅ Livewire funcionando correctamente');
            }
        }, 3000);


        window.Livewire.on('datos-actualizados', function (event) {
            console.log('📊 Datos recibidos -  ULTIMA:', event);
            console.log('📊 Datos actualizados recibidos para todas las vistas');

            window.dashboardData = event.datosGraficos || {};
            window.transferKpis = event.kpisTransferencia || {};
            window.poiKpis = event.kpisPoi || {};
            window.generalKpis = event.kpisGenerales || {};
            // Agrega los demás si es necesario (kpisInnovacion, kpisPi)

            // Recrear gráficos con los datos frescos
            if (typeof window.createAllProfessionalCharts === 'function') {
                setTimeout(() => window.createAllProfessionalCharts(), 100);
            }
        });
    </script>
@endpush

</div>
