// Dashboard Simple - Versión mejorada
console.log("Dashboard Simple JS cargado");

// Variables globales
let charts = {};

// Verificar Chart.js
function checkChartJS() {
    if (typeof Chart !== "undefined") {
        console.log("✅ Chart.js está disponible");
        return true;
    } else {
        console.error("❌ Chart.js NO está disponible");
        return false;
    }
}

// Destruir gráfico si existe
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

// Crear gráfico de tendencia
function createTrendChart() {
    console.log("Creando gráfico de tendencia...");

    if (!checkChartJS()) {
        return;
    }

    const canvas = document.getElementById("tendenciaChart");
    if (!canvas) {
        console.warn("Canvas tendenciaChart no encontrado");
        return;
    }

    destroyChart("tendenciaChart");

    try {
        charts.tendenciaChart = new Chart(canvas.getContext("2d"), {
            type: "line",
            data: {
                labels: ["Ene", "Feb", "Mar", "Abr", "May", "Jun"],
                datasets: [
                    {
                        label: "Proyectos",
                        data: [2, 3, 4, 3, 5, 4],
                        borderColor: "#4f46e5",
                        backgroundColor: "rgba(79, 70, 229, 0.1)",
                        tension: 0.4,
                        fill: true,
                    },
                    {
                        label: "Tareas Completadas",
                        data: [5, 8, 12, 10, 15, 13],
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
        console.log("✅ Gráfico de tendencia creado exitosamente");
    } catch (error) {
        console.error("❌ Error creando gráfico de tendencia:", error);
    }
}

// Crear gráfico de estado de proyectos
function createProjectStatusChart() {
    console.log("Creando gráfico de estado de proyectos...");

    if (!checkChartJS()) {
        return;
    }

    const canvas = document.getElementById("estadoProyectosChart");
    if (!canvas) {
        console.warn("Canvas estadoProyectosChart no encontrado");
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
                        hoverOffset: 8,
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
        console.log("✅ Gráfico de estado de proyectos creado exitosamente");
    } catch (error) {
        console.error(
            "❌ Error creando gráfico de estado de proyectos:",
            error
        );
    }
}

// Crear gráfico TRL para transferencia
function createTRLChart() {
    console.log("Creando gráfico TRL...");

    if (!checkChartJS()) {
        return;
    }

    const canvas = document.getElementById("trlChart");
    if (!canvas) {
        console.warn("Canvas trlChart no encontrado");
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
        console.log("✅ Gráfico TRL creado exitosamente");
    } catch (error) {
        console.error("❌ Error creando gráfico TRL:", error);
    }
}

// Crear gráfico de distribución por área (POI)
function createAreaDistributionChart() {
    console.log("Creando gráfico de distribución por área...");

    if (!checkChartJS()) {
        return;
    }

    const canvas = document.getElementById("distribucionAreaChart");
    if (!canvas) {
        console.warn("Canvas distribucionAreaChart no encontrado");
        return;
    }

    destroyChart("distribucionAreaChart");

    try {
        charts.distribucionAreaChart = new Chart(canvas.getContext("2d"), {
            type: "bar",
            data: {
                labels: [
                    "Investigación",
                    "Desarrollo",
                    "Innovación",
                    "Transferencia",
                    "Formación",
                ],
                datasets: [
                    {
                        label: "Total",
                        data: [12, 10, 8, 6, 4],
                        backgroundColor: "#e5e7eb",
                    },
                    {
                        label: "Completadas",
                        data: [8, 6, 5, 4, 3],
                        backgroundColor: "#10b981",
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
        console.log("✅ Gráfico de distribución por área creado exitosamente");
    } catch (error) {
        console.error(
            "❌ Error creando gráfico de distribución por área:",
            error
        );
    }
}

// Crear todos los gráficos según la vista activa
function createAllCharts() {
    console.log("Creando gráficos según vista activa...");

    // Detectar vista activa
    const activeTab = document.querySelector(".nav-link.active");
    const vistaActiva = activeTab ? activeTab.textContent.trim() : "General";

    console.log("Vista activa detectada:", vistaActiva);

    // Crear gráficos según la vista
    if (vistaActiva === "General" || vistaActiva.includes("General")) {
        createTrendChart();
        createProjectStatusChart();
    }

    if (vistaActiva === "POI" || vistaActiva.includes("POI")) {
        createAreaDistributionChart();
    }

    if (
        vistaActiva === "Transferencia" ||
        vistaActiva.includes("Transferencia")
    ) {
        createTRLChart();
    }
}

// Función para manejar cambios de vista
function handleViewChange() {
    console.log("Cambio de vista detectado, recreando gráficos...");
    setTimeout(function () {
        createAllCharts();
    }, 300);
}

// Función para cambiar vista manualmente
function changeViewManually(clickedTab) {
    console.log("Cambiando vista manualmente...");

    // 1. Actualizar pestañas activas
    document.querySelectorAll(".nav-link").forEach((link) => {
        link.classList.remove("active");
    });
    clickedTab.classList.add("active");

    // 2. Determinar qué vista mostrar
    const tabText = clickedTab.textContent.trim();
    let targetView = "general";

    if (tabText.includes("POI")) targetView = "poi";
    else if (tabText.includes("Innovación")) targetView = "innovacion";
    else if (tabText.includes("Transferencia")) targetView = "transferencia";
    else if (tabText.includes("Prop. Intelectual")) targetView = "pi";

    console.log("Vista objetivo:", targetView);

    // 3. Buscar todas las vistas principales (divs que contienen las vistas)
    const mainContainer =
        document.querySelector(".nav-tabs-modern").parentElement;
    const allDivs = mainContainer.children;

    // Buscar los divs de vista (que tienen comentarios como {{-- Vista General --}})
    const viewDivs = [];
    for (let i = 0; i < allDivs.length; i++) {
        const div = allDivs[i];
        // Las vistas son divs que contienen KPIs o gráficos
        if (
            div.querySelector(
                ".kpi-card, .mini-stat-card, .info-box, .counter-card, .chart-card"
            )
        ) {
            viewDivs.push(div);
        }
    }

    console.log("Vistas encontradas:", viewDivs.length);

    // 4. Mapear vistas a índices
    const viewOrder = ["general", "poi", "innovacion", "transferencia", "pi"];
    const targetIndex = viewOrder.indexOf(targetView);

    // 5. Mostrar/ocultar vistas
    viewDivs.forEach((div, index) => {
        if (index === targetIndex) {
            div.classList.remove("d-none");
            console.log(`Mostrando vista ${targetView} (índice ${index})`);
        } else {
            div.classList.add("d-none");
            console.log(`Ocultando vista índice ${index}`);
        }
    });

    // 6. Recrear gráficos después de un delay
    setTimeout(function () {
        createAllCharts();
    }, 500);
}

// Función de exportación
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

// Inicialización
document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM cargado - Dashboard Simple");

    // Crear gráficos iniciales
    setTimeout(function () {
        checkChartJS();
        createAllCharts();
    }, 2000);

    // Escuchar clics en pestañas con manejo completo
    document.addEventListener("click", function (e) {
        const navLink = e.target.closest(".nav-link");
        if (navLink && !navLink.classList.contains("active")) {
            console.log(
                "Click en pestaña detectado:",
                navLink.textContent.trim()
            );

            // Prevenir comportamiento por defecto
            e.preventDefault();
            e.stopPropagation();

            // Cambiar vista manualmente
            changeViewManually(navLink);
        }
    });
});

// Escuchar eventos de Livewire si está disponible
if (typeof window.Livewire !== "undefined") {
    document.addEventListener("livewire:initialized", function () {
        console.log("Livewire inicializado");

        window.Livewire.on("vista-cambiada", function (event) {
            console.log("Evento vista-cambiada recibido:", event);
            handleViewChange();
        });
    });
}

// Función de prueba para cambiar vista
function testViewChange(targetView) {
    console.log("Test: Cambiando a vista", targetView);

    // Actualizar pestaña activa
    document.querySelectorAll(".nav-link").forEach((link) => {
        link.classList.remove("active");
        const text = link.textContent.trim();

        if (
            (targetView === "poi" && text.includes("POI")) ||
            (targetView === "transferencia" &&
                text.includes("Transferencia")) ||
            (targetView === "innovacion" && text.includes("Innovación")) ||
            (targetView === "pi" && text.includes("Prop. Intelectual")) ||
            (targetView === "general" && text.includes("General"))
        ) {
            link.classList.add("active");
        }
    });

    // Cambiar vista
    const mainContainer =
        document.querySelector(".nav-tabs-modern").parentElement;
    const allDivs = mainContainer.children;

    const viewDivs = [];
    for (let i = 0; i < allDivs.length; i++) {
        const div = allDivs[i];
        if (
            div.querySelector(
                ".kpi-card, .mini-stat-card, .info-box, .counter-card, .chart-card"
            )
        ) {
            viewDivs.push(div);
        }
    }

    const viewOrder = ["general", "poi", "innovacion", "transferencia", "pi"];
    const targetIndex = viewOrder.indexOf(targetView);

    viewDivs.forEach((div, index) => {
        if (index === targetIndex) {
            div.classList.remove("d-none");
        } else {
            div.classList.add("d-none");
        }
    });

    // Recrear gráficos
    setTimeout(function () {
        createAllCharts();
    }, 500);
}

// Hacer funciones disponibles globalmente
window.createAllCharts = createAllCharts;
window.exportChart = exportChart;
window.testViewChange = testViewChange;

console.log("Dashboard Simple JavaScript cargado completamente");
