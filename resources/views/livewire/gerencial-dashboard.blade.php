<div>
    {{-- Sección 1: Resumen Ejecutivo --}}
    <div class="row">
        <!-- Proyectos Activos -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">Proyectos Activos</h6>
                        <i class="fas fa-tasks fa-2x text-primary"></i>
                    </div>
                    <h2 class="mt-3 mb-0">{{ $proyectosActivos }}</h2>
                    <small class="text-muted">Proyectos en ejecución</small>
                </div>
            </div>
        </div>

        <!-- Presupuesto Total -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">Presupuesto Total</h6>
                        <i class="fas fa-wallet fa-2x text-success"></i>
                    </div>
                    <h2 class="mt-3 mb-0">S/ {{ number_format($presupuestoTotal, 2) }}</h2>
                    <small class="text-muted">Suma de presupuestos</small>
                </div>
            </div>
        </div>

        <!-- Financiamiento Externo -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">Financiamiento Externo</h6>
                        <i class="fas fa-hand-holding-usd fa-2x text-info"></i>
                    </div>
                    <h2 class="mt-3 mb-0">S/ {{ number_format($financiamientoExterno, 2) }}</h2>
                    <small class="text-muted">En subvenciones</small>
                </div>
            </div>
        </div>

        <!-- Solicitudes de Patente -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">Solicitudes de Patente</h6>
                        <i class="fas fa-file-alt fa-2x text-warning"></i>
                    </div>
                    <h2 class="mt-3 mb-0">{{ $solicitudesPatente }}</h2>
                    <small class="text-muted">Propiedad Intelectual</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Sección 2: Producción y Propiedad Intelectual (Histórico) --}}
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
</div>
