<div>
    <!-- Pestañas de Navegación con Estilo de Botones (Pills) -->
    <ul class="nav nav-pills justify-content-center mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'resumen' ? 'active' : '' }}" href="#" wire:click.prevent="changeTab('resumen')">Resumen Ejecutivo</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'produccion' ? 'active' : '' }}" href="#" wire:click.prevent="changeTab('produccion')">Producción Intelectual</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'impacto' ? 'active' : '' }}" href="#" wire:click.prevent="changeTab('impacto')">Impacto Financiero</a>
        </li>
    </ul>

    <!-- Contenido de las Pestañas -->
    <div wire:loading.class="opacity-50">

        <!-- Pestaña 1: Resumen Ejecutivo -->
        <div class="{{ $activeTab === 'resumen' ? 'd-block' : 'd-none' }}">
            <div class="row">
                <!-- Proyectos Activos -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Proyectos en Ejecución</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $proyectosActivos }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-tasks fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Presupuesto Total -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Presupuesto Total</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">S/ {{ number_format($presupuestoTotal, 2) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financiamiento Externo -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Financiamiento Externo</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">S/ {{ number_format($financiamientoExterno, 2) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Solicitudes de Patente -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Solicitudes de Patente (En Trámite)</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $solicitudesPatente }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-lightbulb fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos y Tabla -->
            <div class="row">
                <!-- Gráfico de Proyectos por Facultad -->
                <div class="col-xl-6 col-lg-5">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Distribución de Proyectos por Facultad</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-pie pt-4 pb-2">
                                <canvas id="graficoProyectosFacultad"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Tabla Comparativa por Facultad -->
                <div class="col-xl-6 col-lg-7">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Análisis Comparativo por Facultad</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Facultad</th>
                                            <th>Nº Proyectos</th>
                                            <th>Presupuesto</th>
                                            <th>Patentes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($datosProyectosPorFacultad['labels'] ?? [] as $index => $facultad)
                                            <tr>
                                                <td>{{ $facultad }}</td>
                                                <td>{{ $datosProyectosPorFacultad['values'][$index] }}</td>
                                                <td>S/ 0.00</td> <!-- Placeholder -->
                                                <td>0</td> <!-- Placeholder -->
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">No hay datos para mostrar.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña 2: Producción y Propiedad Intelectual -->
        <div class="{{ $activeTab === 'produccion' ? 'd-block' : 'd-none' }}">
            <div class="row">
                <!-- Patentes Solicitadas (Histórico) -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-secondary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Patentes Solicitadas (Total)</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $patentesSolicitadasHistorico }}</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-file-alt fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Patentes Concedidas (Histórico) -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Patentes Concedidas (Total)</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $patentesConcedidasHistorico }}</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tasa de Éxito de Patentes -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tasa de Éxito de Patentes</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($tasaExitoPatentes, 2) }}%</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-percentage fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registros de Software -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Registros de Software</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $registrosSoftware }}</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-laptop-code fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- Gráfico de Patentes por Estado -->
                <div class="col-xl-6 col-lg-7">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Estado de Patentes (Histórico)</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-bar">
                                <canvas id="graficoPatentes"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña 3: Impacto Financiero -->
        <div class="{{ $activeTab === 'impacto' ? 'd-block' : 'd-none' }}">
            <div class="row">
                <!-- Ejecución Presupuestal -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Ejecución Presupuestal</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($ejecucionPresupuestal, 2) }}%</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-chart-line fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ingresos por Licenciamiento -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Ingresos por Licenciamiento</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">S/ {{ number_format($ingresosPorLicenciamiento, 2) }}</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-handshake fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:load', function () {
            // Inicializar gráficos con los datos iniciales
            initializeCharts(@json($datosPatentesPorEstado), @json($datosProyectosPorFacultad));

            // Re-inicializar gráficos cuando Livewire actualice el componente
            Livewire.hook('message.processed', (message, component) => {
                if (component.id === '{{ $_instance->getId() }}') {
                    initializeCharts(@json($datosPatentesPorEstado), @json($datosProyectosPorFacultad));
                }
            });
        });

        function initializeCharts(patentesData, facultadesData) {
            // Destruir gráficos existentes para evitar duplicados
            if (window.graficoPatentes instanceof Chart) {
                window.graficoPatentes.destroy();
            }
            if (window.graficoProyectosFacultad instanceof Chart) {
                window.graficoProyectosFacultad.destroy();
            }

            // Gráfico: Patentes por Estado
            if (document.getElementById('graficoPatentes') && patentesData && patentesData.labels) {
                const ctxPatentes = document.getElementById('graficoPatentes').getContext('2d');
                window.graficoPatentes = new Chart(ctxPatentes, {
                    type: 'bar',
                    data: patentesData,
                    options: {
                        responsive: true,
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                        plugins: { legend: { display: false } }
                    }
                });
            }

            // Gráfico: Proyectos por Facultad
            if (document.getElementById('graficoProyectosFacultad') && facultadesData && facultadesData.labels) {
                const ctxFacultades = document.getElementById('graficoProyectosFacultad').getContext('2d');
                window.graficoProyectosFacultad = new Chart(ctxFacultades, {
                    type: 'pie',
                    data: {
                        labels: facultadesData.labels || [],
                        datasets: [{
                            data: facultadesData.values || [],
                            backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#5a5c69'],
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { position: 'right' } }
                    }
                });
            }
        }
    </script>
    @endpush
</div>
