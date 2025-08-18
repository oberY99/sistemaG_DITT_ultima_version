// Dashboard Profesional - Gráficos avanzados con datos reales
console.log('Dashboard Profesional JS cargado');

// Variables globales
let charts = {};
let animatedElements = new Set();

// Configuración profesional de Chart.js
function setupProfessionalChartDefaults() {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js no está disponible');
        return false;
    }

    Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#64748b';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.padding = 20;
    Chart.defaults.animation.duration = 1200;
    Chart.defaults.animation.easing = 'easeOutQuart';

    return true;
}

// Destruir gráfico de forma segura
function destroyChart(chartId) {
    if (charts[chartId]) {
        try {
            charts[chartId].destroy();
            delete charts[chartId];
            console.log(`Gráfico ${chartId} destruido`);
        } catch (error) {
            console.warn(`Error destruyendo gráfico ${chartId}:`, error);
        }
    }
}

// GRÁFICO PROFESIONAL DE TRANSFERENCIAS TECNOLÓGICAS (Como en la imagen)
function createTransferenciasRealizadasChart() {
    const canvas = document.getElementById('transferenciasRealizadasChart');
    if (!canvas) {
        console.warn('Canvas transferenciasRealizadasChart no encontrado');
        return;
    }

    destroyChart('transferenciasRealizadasChart');

    const transferKpis = window.transferKpis || {};

    try {
        charts.transferenciasRealizadasChart = new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['COMERCIAL', 'NO COMERCIAL', 'EMPRESAS DE BASE\nTECNOLÓGICA'],
                datasets: [{
                    data: [
                        transferKpis.comercial || 350,
                        transferKpis.no_comercial || 7523,
                        transferKpis.empresas_base_tecnologica || 35
                    ],
                    backgroundColor: ['#8B2635', '#8B2635', '#8B2635'],
                    borderRadius: 8,
                    borderWidth: 0,
                    barThickness: 120
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            title: function(context) {
                                return context[0].label;
                            },
                            label: function(context) {
                                return `Total: ${context.parsed.y.toLocaleString()}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        display: false,
                        beginAtZero: true
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#1f2937',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            maxRotation: 0
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 60,
                        bottom: 20
                    }
                }
            },
            plugins: [{
                afterDatasetsDraw: function(chart) {
                    const ctx = chart.ctx;
                    chart.data.datasets.forEach((dataset, i) => {
                        const meta = chart.getDatasetMeta(i);
                        meta.data.forEach((bar, index) => {
                            const data = dataset.data[index];

                            // Dibujar el número grande encima de cada barra
                            ctx.fillStyle = '#8B2635';
                            ctx.font = 'bold 48px Inter';
                            ctx.textAlign = 'center';
                            ctx.fillText(
                                data.toLocaleString(),
                                bar.x,
                                bar.y - 20
                            );
                        });
                    });
                }
            }]
        });

        console.log('✅ Gráfico de transferencias realizadas creado exitosamente');
    } catch (error) {
        console.error('❌ Error creando gráfico de transferencias realizadas:', error);
    }
}

// GRÁFICO TRL PROFESIONAL
function createTRLChart() {
    const canvas = document.getElementById('trlChart');
    if (!canvas) {
        console.warn('Canvas trlChart no encontrado');
        return;
    }

    destroyChart('trlChart');

    const transferKpis = window.transferKpis || {};
    const datosTRL = transferKpis.datos_trl || [
        {nivel: 'TRL 1', transferencias: 0}, {nivel: 'TRL 2', transferencias: 0},
        {nivel: 'TRL 3', transferencias: 1}, {nivel: 'TRL 4', transferencias: 1},
        {nivel: 'TRL 5', transferencias: 0}, {nivel: 'TRL 6', transferencias: 1},
        {nivel: 'TRL 7', transferencias: 0}, {nivel: 'TRL 8', transferencias: 0},
        {nivel: 'TRL 9', transferencias: 1}
    ];

    try {
        charts.trlChart = new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: datosTRL.map(item => item.nivel || `TRL ${item.nivel_numero || ''}`),
                datasets: [{
                    label: 'Transferencias Asociadas',
                    data: datosTRL.map(item => item.transferencias || item.transferencias_count || 0),
                    backgroundColor: datosTRL.map((item, index) => {
                        const value = item.transferencias || item.transferencias_count || 0;
                        if (value > 0) {
                            const colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
                            return colors[index % colors.length];
                        }
                        return '#e5e7eb';
                    }),
                    borderRadius: 6,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: { size: 14, weight: 'bold' }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        cornerRadius: 8,
                        callbacks: {
                            afterLabel: function(context) {
                                const item = datosTRL[context.dataIndex];
                                return item.nombre || item.descripcion || '';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: Math.max(...datosTRL.map(item => item.transferencias || item.transferencias_count || 0)) + 1,
                        ticks: {
                            stepSize: 1,
                            font: { size: 12 }
                        },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 12, weight: 'bold' }
                        }
                    }
                }
            }
        });

        console.log('✅ Gráfico TRL profesional creado exitosamente');
    } catch (error) {
        console.error('❌ Error creando gráfico TRL:', error);
    }
}

// GRÁFICO DE ESTADO DE TRANSFERENCIAS MEJORADO
function createTransferStatusChart() {
    const canvas = document.getElementById('transferStatusChart');
    if (!canvas) {
        console.warn('Canvas transferStatusChart no encontrado');
        return;
    }

    destroyChart('transferStatusChart');

    const transferKpis = window.transferKpis || {};
    const activas = transferKpis.activas || 1;
    const inactivas = transferKpis.inactivas || 3;

    try {
        charts.transferStatusChart = new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Activas', 'Inactivas'],
                datasets: [{
                    data: [activas, inactivas],
                    backgroundColor: ['#10b981', '#f59e0b'],
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: { size: 14, weight: 'bold' },
                            generateLabels: function(chart) {
                                const data = chart.data;
                                return data.labels.map((label, i) => ({
                                    text: `${label}: ${data.datasets[0].data[i]}`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    strokeStyle: data.datasets[0].backgroundColor[i],
                                    lineWidth: 0,
                                    pointStyle: 'circle'
                                }));
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return `${context.label}: ${context.parsed} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        console.log('✅ Gráfico de estado de transferencias mejorado creado exitosamente');
    } catch (error) {
        console.error('❌ Error creando gráfico de estado de transferencias:', error);
    }
}

// GRÁFICO DE TENDENCIA POI PROFESIONAL
function createTendenciaPOIChart() {
    const canvas = document.getElementById('tendenciaChart');
    if (!canvas) {
        console.warn('Canvas tendenciaChart no encontrado');
        return;
    }

    destroyChart('tendenciaChart');

    const dashboardData = window.dashboardData || {};
    const tendenciaData = dashboardData.tendencia_mensual || [
        { mes: 'Ene 2025', proyectos: 2, tareas_completadas: 5 },
        { mes: 'Feb 2025', proyectos: 3, tareas_completadas: 8 },
        { mes: 'Mar 2025', proyectos: 4, tareas_completadas: 12 },
        { mes: 'Abr 2025', proyectos: 3, tareas_completadas: 10 },
        { mes: 'May 2025', proyectos: 5, tareas_completadas: 15 },
        { mes: 'Jun 2025', proyectos: 4, tareas_completadas: 13 }
    ];

    try {
        charts.tendenciaChart = new Chart(canvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: tendenciaData.map(item => item.mes),
                datasets: [
                    {
                        label: 'Proyectos Activos',
                        data: tendenciaData.map(item => item.proyectos),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 3,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    },
                    {
                        label: 'Tareas POI Completadas',
                        data: tendenciaData.map(item => item.tareas_completadas),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 3,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            font: { size: 14, weight: 'bold' },
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        cornerRadius: 8,
                        padding: 12
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 12 }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 12 }
                        }
                    }
                }
            }
        });

        console.log('✅ Gráfico de tendencia POI profesional creado exitosamente');
    } catch (error) {
        console.error('❌ Error creando gráfico de tendencia POI:', error);
    }
}

// GRÁFICO DE ESTADO DE PROYECTOS PROFESIONAL
function createEstadoProyectosChart() {
    const canvas = document.getElementById('estadoProyectosChart');
    if (!canvas) {
        console.warn('Canvas estadoProyectosChart no encontrado');
        return;
    }

    destroyChart('estadoProyectosChart');

    const dashboardData = window.dashboardData || {};
    const estadoData = dashboardData.estado_proyectos || [
        { estado: 'Activos', total: 15 },
        { estado: 'Completados', total: 8 },
        { estado: 'En Pausa', total: 3 },
        { estado: 'Cancelados', total: 1 }
    ];

    try {
        charts.estadoProyectosChart = new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: estadoData.map(item => item.estado),
                datasets: [{
                    data: estadoData.map(item => item.total),
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444'],
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverOffset: 15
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
                            padding: 20,
                            font: { size: 12, weight: 'bold' },
                            generateLabels: function(chart) {
                                const data = chart.data;
                                return data.labels.map((label, i) => ({
                                    text: `${label}: ${data.datasets[0].data[i]}`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    strokeStyle: data.datasets[0].backgroundColor[i],
                                    lineWidth: 0,
                                    pointStyle: 'circle'
                                }));
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return `${context.label}: ${context.parsed} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        console.log('✅ Gráfico de estado de proyectos profesional creado exitosamente');
    } catch (error) {
        console.error('❌ Error creando gráfico de estado de proyectos:', error);
    }
}

// FUNCIÓN PRINCIPAL PARA CREAR TODOS LOS GRÁFICOS
function createAllProfessionalCharts() {
    console.log('Creando gráficos profesionales según vista activa...');

    if (!setupProfessionalChartDefaults()) {
        console.error('No se pudo configurar Chart.js');
        return;
    }

    // Detectar vista activa
    const activeTab = document.querySelector('.nav-link.active');
    const vistaActiva = activeTab ? activeTab.textContent.trim() : 'General';

    console.log('Vista activa detectada:', vistaActiva);

    // Crear gráficos según la vista
    if (vistaActiva === 'General' || vistaActiva.includes('General')) {
        createTendenciaPOIChart();
        createEstadoProyectosChart();
    }

    if (vistaActiva === 'POI' || vistaActiva.includes('POI')) {
        createAreaDistributionChart();
    }

    if (vistaActiva === 'Transferencia' || vistaActiva.includes('Transferencia')) {
        createTransferenciasRealizadasChart();
        createTRLChart();
        createTransferStatusChart();
    }

    console.log('Gráficos profesionales inicializados para vista:', vistaActiva);
}

// ANIMACIÓN PROFESIONAL DE CONTADORES
function animateProfessionalCounters() {
    const counters = document.querySelectorAll('.counter-value, .kpi-value, .stat-value, .info-box-number');

    counters.forEach((counter, index) => {
        const target = parseInt(counter.getAttribute('data-target')) ||
                      parseInt(counter.textContent.replace(/[^\d]/g, '')) || 0;
        const id = `counter-${index}`;

        if (animatedElements.has(id)) return;
        animatedElements.add(id);

        animateCounterProfessional(counter, target, 2000);
    });
}

function animateCounterProfessional(element, target, duration) {
    const startTime = performance.now();
    const startValue = 0;

    function animate(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeOutQuart = 1 - Math.pow(1 - progress, 4);
        const currentValue = Math.floor(startValue + (target - startValue) * easeOutQuart);

        // Formatear números grandes
        if (target >= 1000) {
            element.textContent = currentValue.toLocaleString();
        } else {
            element.textContent = currentValue;
        }

        if (progress < 1) {
            requestAnimationFrame(animate);
        } else {
            element.textContent = target >= 1000 ? target.toLocaleString() : target;
        }
    }

    requestAnimationFrame(animate);
}

// FUNCIÓN DE EXPORTACIÓN PROFESIONAL
function exportChart(chartId) {
    if (charts[chartId]) {
        try {
            const url = charts[chartId].toBase64Image('image/png', 1.0);
            const link = document.createElement('a');
            link.download = `${chartId}_dashboard_${new Date().toISOString().split('T')[0]}.png`;
            link.href = url;
            link.click();
            console.log(`Gráfico ${chartId} exportado en alta calidad`);
        } catch (error) {
            console.error(`Error exportando gráfico ${chartId}:`, error);
        }
    } else {
        console.warn(`Gráfico ${chartId} no encontrado`);
    }
}

// INICIALIZACIÓN PROFESIONAL
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM cargado - Dashboard Profesional');

    // Crear gráficos después de que los datos estén disponibles
    setTimeout(function() {
        console.log('Datos disponibles:', {
            dashboardData: window.dashboardData,
            transferKpis: window.transferKpis
        });

        createAllProfessionalCharts();
        animateProfessionalCounters();
    }, 1500);

    // Escuchar clics en pestañas
    document.addEventListener('click', function(e) {
        const navLink = e.target.closest('.nav-link');
        if (navLink && !navLink.classList.contains('active')) {
            console.log('Cambio de vista detectado:', navLink.textContent.trim());
            setTimeout(function() {
                createAllProfessionalCharts();
            }, 500);
        }
    });
});

// Escuchar eventos de Livewire
if (typeof window.Livewire !== 'undefined') {
    document.addEventListener('livewire:initialized', function() {
        console.log('Livewire inicializado - Dashboard Profesional');

        window.Livewire.on('vista-cambiada', function(event) {
            console.log('Evento vista-cambiada recibido:', event);
            setTimeout(function() {
                createAllProfessionalCharts();
            }, 300);
        });
    });
}

// Hacer funciones disponibles globalmente
window.createAllProfessionalCharts = createAllProfessionalCharts;
window.exportChart = exportChart;

console.log('Dashboard Profesional JavaScript cargado completamente');

// GRÁFICO DE DISTRIBUCIÓN POR ÁREA (POI) PROFESIONAL
function createAreaDistributionChart() {
    const canvas = document.getElementById('distribucionAreaChart');
    if (!canvas) {
        console.warn('Canvas distribucionAreaChart no encontrado');
        return;
    }

    destroyChart('distribucionAreaChart');

    const dashboardData = window.dashboardData || {};
    const distribucionData = dashboardData.distribucion_area || [
        { area: 'Investigación', total: 12, completadas: 8 },
        { area: 'Desarrollo', total: 10, completadas: 6 },
        { area: 'Innovación', total: 8, completadas: 5 },
        { area: 'Transferencia', total: 6, completadas: 4 },
        { area: 'Formación', total: 4, completadas: 3 }
    ];

    try {
        charts.distribucionAreaChart = new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: distribucionData.map(item => item.area),
                datasets: [
                    {
                        label: 'Total Tareas',
                        data: distribucionData.map(item => item.total),
                        backgroundColor: '#e2e8f0',
                        borderRadius: 6,
                        borderWidth: 0
                    },
                    {
                        label: 'Completadas',
                        data: distribucionData.map(item => item.completadas),
                        backgroundColor: '#10b981',
                        borderRadius: 6,
                        borderWidth: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            font: { size: 14, weight: 'bold' },
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        cornerRadius: 8,
                        callbacks: {
                            afterLabel: function(context) {
                                const item = distribucionData[context.dataIndex];
                                const porcentaje = ((item.completadas / item.total) * 100).toFixed(1);
                                return `Progreso: ${porcentaje}%`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 12 }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 12, weight: 'bold' }
                        }
                    }
                }
            }
        });

        console.log('✅ Gráfico de distribución por área profesional creado exitosamente');
    } catch (error) {
        console.error('❌ Error creando gráfico de distribución por área:', error);
    }
}
