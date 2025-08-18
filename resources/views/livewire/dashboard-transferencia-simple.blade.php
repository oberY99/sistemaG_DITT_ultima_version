<div class="container-fluid">
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-arrow-left-right me-2"></i>
                        Dashboard de Transferencia Tecnológica
                    </h4>
                </div>
            </div>
        </div>
    </div>

    {{-- KPIs Principales --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-diagram-3 text-primary" style="font-size: 2rem;"></i>
                    <h3 class="mt-2">{{ $kpisTransferencia['total_transferencias'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Transferencias</p>
                    <small class="text-success">{{ $kpisTransferencia['activas'] ?? 0 }} activas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-building text-success" style="font-size: 2rem;"></i>
                    <h3 class="mt-2">{{ $kpisTransferencia['spin_offs_total'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Spin-Offs / Startups</p>
                    <small class="text-info">{{ $kpisTransferencia['spin_offs_constituidas'] ?? 0 }} constituidas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-file-earmark-text text-warning" style="font-size: 2rem;"></i>
                    <h3 class="mt-2">{{ $kpisTransferencia['contratos_anio'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Contratos {{ date('Y') }}</p>
                    <small class="text-primary">{{ $kpisTransferencia['con_proyecto'] ?? 0 }} con proyecto</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-currency-dollar text-info" style="font-size: 2rem;"></i>
                    <h3 class="mt-2">S/ {{ number_format($kpisTransferencia['valor_economico'] ?? 0, 2) }}</h3>
                    <p class="text-muted mb-0">Valor Económico</p>
                    <small class="text-secondary">{{ $kpisTransferencia['empleos_generados'] ?? 0 }} empleos</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Información de Niveles TRL --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-bar-chart-line me-2"></i>
                        Niveles de Madurez Tecnológica (TRL)
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <h4 class="text-primary">{{ $kpisTransferencia['total_niveles'] ?? 9 }}</h4>
                            <small class="text-muted">Total Niveles</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">{{ $kpisTransferencia['transferencias_asociadas'] ?? 0 }}</h4>
                            <small class="text-muted">Transferencias Asociadas</small>
                        </div>
                    </div>

                    {{-- Lista simple de niveles TRL --}}
                    <div class="list-group list-group-flush">
                        @foreach($datosTRL as $trl)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $trl['nivel'] }}</strong>
                                <br>
                                <small class="text-muted">{{ $trl['nombre'] }}</small>
                            </div>
                            <span class="badge bg-{{ $trl['transferencias'] > 0 ? 'success' : 'secondary' }} rounded-pill">
                                {{ $trl['transferencias'] }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Estado de Transferencias</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>
                                <i class="bi bi-check-circle text-success me-2"></i>Activas
                            </span>
                            <span class="fw-bold">{{ $kpisTransferencia['activas'] ?? 0 }}</span>
                        </div>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ $kpisTransferencia['total_transferencias'] > 0 ? ($kpisTransferencia['activas'] / $kpisTransferencia['total_transferencias']) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>
                                <i class="bi bi-pause-circle text-warning me-2"></i>Inactivas
                            </span>
                            <span class="fw-bold">{{ $kpisTransferencia['inactivas'] ?? 0 }}</span>
                        </div>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: {{ $kpisTransferencia['total_transferencias'] > 0 ? ($kpisTransferencia['inactivas'] / $kpisTransferencia['total_transferencias']) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <h4 class="text-primary">{{ $kpisTransferencia['total_transferencias'] ?? 0 }}</h4>
                        <small class="text-muted">Total de Transferencias</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Resumen Final --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i>
                        Resumen de Transferencias Tecnológicas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-4">
                                <h2 class="text-primary mb-2">{{ $kpisTransferencia['total_transferencias'] ?? 0 }}</h2>
                                <h6 class="text-uppercase text-muted mb-3">Total Registradas</h6>
                                <ul class="list-unstyled text-start">
                                    <li><i class="bi bi-check2 text-success me-2"></i>Licencias</li>
                                    <li><i class="bi bi-check2 text-success me-2"></i>Consultorías</li>
                                    <li><i class="bi bi-check2 text-success me-2"></i>Asesoramiento</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4">
                                <h2 class="text-success mb-2">{{ $kpisTransferencia['spin_offs_total'] ?? 0 }}</h2>
                                <h6 class="text-uppercase text-muted mb-3">Empresas de Base Tecnológica</h6>
                                <ul class="list-unstyled text-start">
                                    <li><i class="bi bi-building text-info me-2"></i>Spin-offs: {{ $kpisTransferencia['spin_offs_constituidas'] ?? 0 }}</li>
                                    <li><i class="bi bi-rocket text-warning me-2"></i>Startups: {{ $kpisTransferencia['spin_offs_en_operacion'] ?? 0 }}</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4">
                                <h2 class="text-info mb-2">{{ $kpisTransferencia['con_proyecto'] ?? 0 }}</h2>
                                <h6 class="text-uppercase text-muted mb-3">Con Proyecto Vinculado</h6>
                                <ul class="list-unstyled text-start">
                                    <li><i class="bi bi-link-45deg text-primary me-2"></i>Proyectos activos</li>
                                    <li><i class="bi bi-graph-up text-success me-2"></i>En desarrollo</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.progress {
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
}

.list-group-item {
    border: none;
    border-bottom: 1px solid #f0f0f0;
}

.list-group-item:last-child {
    border-bottom: none;
}
</style>
