// Dashboard Charts JavaScript - Versión Simplificada
console.log("Cargando Dashboard Charts...");

// Variables globales
let charts = {};
let animatedElements = new Set();

// Función para verificar si Chart.js está disponible
function isChartJSAvailable() {
    return typeof Chart !== "undefined";
}

// Configuración global de Chart.js
function setupChartDefaults() {
    if (!isChartJSAvailable()) {
        console.error("Chart.js no está disponible");
        return false;
    }

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = "#6b7280";
    return true;
}

// Función para destruir gráfico de forma segura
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

// GRÁFICO DE TENDENCIA (General)
function createTrendChart() {
    const canvas = document.getElementById("tendenciaChart");
    if (!canvas) {
        console.warn("Canvas tendenciaChart no encontrado");
        return;
    }

    if (!isChartJSAvailable()) {
        console.error("Chart.js no disponible para tendenciaChart");
        return;
    }

    destroyChart("tendenciaChart");

    const data = [
        { mes: "Ene", proyectos: 2, tareas: 5 },
        { mes: "Feb", proyectos: 3, tareas: 8 },
        { mes: "Mar", proyectos: 4, tareas: 12 },
        { mes: "Abr", proyectos: 3, tareas: 10 },
        { mes: "May", proyectos: 5, tareas: 15 },
        { mes: "Jun", proyectos: 4, tareas: 13 },
    ];

    try {
        charts.tendenciaChart = new Chart(canvas.getContext("2d"), {
            type: "line",
            data: {
                labels: data.map((item) => item.mes),
                datasets: [
                    {
                        label: "Proyectos",
                        data: data.map((item) => item.proyectos),
                        borderColor: "#4f46e5",
                        backgroundColor: "rgba(79, 70, 229, 0.1)",
                        tension: 0.4,
                        fill: true,
                    },
                    {
                        label: "Tareas Completadas",
                        data: data.map((item) => item.tareas),
                        borderColor: "#10b981",
                        backgroundColor: "rgba(16, 185, 129, 0.1)",
                        tension: 0.4,
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: "top",
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                    },
                },
            },
        });
        console.log("Gráfico de tendencia creado exitosamente");
    } catch (error) {
        console.error("Error creando gráfico de tendencia:", error);
    }
}

// GRÁFICO DE ESTADO DE PROYECTOS (General)
function createProjectStatusChart() {
    const canvas = document.getElementById("estadoProyectosChart");
    if (!canvas) {
        console.warn("Canvas estadoProyectosChart no encontrado");
        return;
    }

    if (!isChartJSAvailable()) {
        console.error("Chart.js no disponible para estadoProyectosChart");
        return;
    }

    destroyChart("estadoProyectosChart");

    try {
        charts.estadoProyectosChart = new Chart(canvas.getContext("2d"), {
            type: "doughnut",
            data: {
                labels: ["Activos", "Completados", "En Pausa", "Cancelados"],
                datasets: [
                    {
                        data: [15, 8, 3, 1],
                        backgroundColor: [
                            "#10b981",
                            "#3b82f6",
                            "#f59e0b",
                            "#ef4444",
                        ],
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: "60%",
                plugins: {
                    legend: {
                        position: "bottom",
                    },
                },
            },
        });
        console.log("Gráfico de estado de proyectos creado exitosamente");
    } catch (error) {
        console.error("Error creando gráfico de estado de proyectos:", error);
    }
}

// GRÁFICO TRL (Transferencia)
function createTRLChart() {
    const canvas = document.getElementById("trlChart");
    if (!canvas) {
        console.warn("Canvas trlChart no encontrado");
        return;
    }

    if (!isChartJSAvailable()) {
        console.error("Chart.js no disponible para trlChart");
        return;
    }

    destroyChart("trlChart");

    const trlData = [0, 0, 1, 1, 0, 0, 0, 0, 1];

    try {
        charts.trlChart = new Chart(canvas.getContext("2d"), {
            type: "bar",
            data: {
                labels: [
                    "TRL 1",
                    "TRL 2",
                    "TRL 3",
                    "TRL 4",
                    "TRL 5",
                    "TRL 6",
                    "TRL 7",
                    "TRL 8",
                    "TRL 9",
                ],
                datasets: [
                    {
                        label: "Transferencias",
                        data: trlData,
                        backgroundColor: trlData.map((value) => {
                            return value > 0 ? "#4f46e5" : "#e5e7eb";
                        }),
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 2,
                        ticks: { stepSize: 1 },
                    },
                },
            },
        });
        console.log("Gráfico TRL creado exitosamente");
    } catch (error) {
        console.error("Error creando gráfico TRL:", error);
    }
}

// FUNCIÓN PRINCIPAL PARA INICIALIZAR GRÁFICOS
function initializeAllCharts() {
    console.log("Inicializando gráficos del dashboard...");

    if (!setupChartDefaults()) {
        console.error("No se pudo configurar Chart.js");
        return;
    }

    // Detectar vista activa
    const activeTab = document.querySelector(".nav-link.active");
    const vistaActiva = activeTab ? activeTab.textContent.trim() : "General";

    console.log("Vista activa:", vistaActiva);

    // Crear gráficos según la vista
    if (vistaActiva === "General" || vistaActiva.includes("General")) {
        createTrendChart();
        createProjectStatusChart();
    }

    if (
        vistaActiva === "Transferencia" ||
        vistaActiva.includes("Transferencia")
    ) {
        createTRLChart();
    }

    console.log("Inicialización de gráficos completada");
}

// ANIMACIÓN DE CONTADORES
function animateCounters() {
    const counters = document.querySelectorAll(".counter-value");

    counters.forEach((counter, index) => {
        const target = parseInt(counter.getAttribute("data-target")) || 0;
        const id = `counter-${index}`;

        if (animatedElements.has(id)) return;
        animatedElements.add(id);

        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                counter.textContent = target;
                clearInterval(timer);
            } else {
                counter.textContent = Math.floor(current);
            }
        }, 30);
    });
}

// FUNCIÓN DE EXPORTACIÓN
function exportChart(chartId) {
    if (charts[chartId]) {
        try {
            const url = charts[chartId].toBase64Image();
            const link = document.createElement("a");
            link.download = `${chartId}_${
                new Date().toISOString().split("T")[0]
            }.png`;
            link.href = url;
            link.click();
            console.log(`Gráfico ${chartId} exportado`);
        } catch (error) {
            console.error(`Error exportando gráfico ${chartId}:`, error);
        }
    } else {
        console.warn(`Gráfico ${chartId} no encontrado`);
    }
}

// INICIALIZACIÓN
document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM cargado - Dashboard Charts");
    console.log("Chart.js disponible:", isChartJSAvailable());

    // Esperar un poco para que Chart.js se cargue completamente
    setTimeout(function () {
        console.log("Iniciando gráficos después del timeout...");
        initializeAllCharts();
        animateCounters();
    }, 1500);
});

// Hacer funciones disponibles globalmente
window.initializeAllCharts = initializeAllCharts;
window.exportChart = exportChart;

console.log("Dashboard Charts JavaScript cargado completamente");
