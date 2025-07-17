<div class="col-xl-3 col-md-6 mb-4">
    <div class="card card-dashboard kpi-clickable" data-kpi="total_proyectos" data-kpi-title="Total Proyectos">
        <div class="card-header card-header-custom card-header-kpi-1">
            <h5 class="mb-0"><i class="fas fa-project-diagram mr-2"></i> Total Proyectos</h5>
        </div>
        <div class="card-body kpi-card bg-kpi-1">
            <h2 id="kpi-total-proyectos">{{ number_format($kpis['total_proyectos']) }}</h2>
            <p>En el período seleccionado</p>
        </div>
    </div>
</div>
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card card-dashboard kpi-clickable" data-kpi="proyectos_completados" data-kpi-title="Proyectos Completados">
        <div class="card-header card-header-custom card-header-kpi-2">
            <h5 class="mb-0"><i class="fas fa-check-circle mr-2"></i> Proyectos Completados</h5>
        </div>
        <div class="card-body kpi-card bg-kpi-2">
            <h2 id="kpi-proyectos-completados">{{ number_format($kpis['proyectos_completados']) }}</h2>
            <p>Finalizados con éxito</p>
        </div>
    </div>
</div>
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card card-dashboard kpi-clickable" data-kpi="tasa_finalizacion" data-kpi-title="Tasa de Finalización">
        <div class="card-header card-header-custom card-header-kpi-3">
            <h5 class="mb-0"><i class="fas fa-percentage mr-2"></i> Tasa de Finalización</h5>
        </div>
        <div class="card-body kpi-card bg-kpi-3">
            <h2 id="kpi-tasa-finalizacion">{{ $kpis['tasa_finalizacion'] }}%</h2>
            <p>De los proyectos totales</p>
        </div>
    </div>
</div>
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card card-dashboard kpi-clickable" data-kpi="presupuesto_total" data-kpi-title="Presupuesto Total">
        <div class="card-header card-header-custom card-header-kpi-4">
            <h5 class="mb-0"><i class="fas fa-money-bill-wave mr-2"></i> Presupuesto Total</h5>
        </div>
        <div class="card-body kpi-card bg-kpi-4">
            <h2 id="kpi-presupuesto">S/ {{ number_format($kpis['presupuesto_total'], 0) }}</h2>
            <p>Asignado en el período</p>
        </div>
    </div>
</div>
