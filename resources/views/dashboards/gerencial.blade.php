@extends('layouts.app')

@section('title', 'Dashboard Gerencial')

@section('styles')
{{-- Estilos para el Date Range Picker --}}
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<style>
    .card-dashboard {
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        overflow: hidden;
        height: 100%;
    }
    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
    }
    .kpi-card {
        text-align: center;
        padding: 1.5rem;
    }
    .kpi-card h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0;
        color: #fff;
    }
    .kpi-card p {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.8);
        margin-top: 0.5rem;
    }
    .card-header-custom {
        color: white;
        border-bottom: 0;
        font-weight: 600;
        padding: 1rem 1.5rem;
        text-align: center;
    }
    .card-body-kpi {
        padding: 1.5rem;
        text-align: center;
    }
    .card-header-kpi-1 { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .card-header-kpi-2 { background: linear-gradient(135deg, #28a745 0%, #21D4FD 100%); }
    .card-header-kpi-3 { background: linear-gradient(135deg, #f97794 0%, #623aa2 100%); }
    .card-header-kpi-4 { background: linear-gradient(135deg, #13547a 0%, #80d0c7 100%); }

    .loading-overlay {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background-color: rgba(255, 255, 255, 0.8);
        display: flex; align-items: center; justify-content: center;
        z-index: 10; border-radius: 8px; display: none;
    }
    .chart-container { position: relative; height: 300px; }
    .filter-section { background-color: #fff; border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    #daterange { background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%; text-align: center; }

    :root {
    /* ===== COLORES SUAVES Y MODERNOS PARA PLANTILLAS 2025 ===== */
    --primary-color: #6366f1;    /* Azul suave y moderno (antes #4f46e5) */
    --secondary-color: #a855f7;  /* Púrpura suave (antes #6366f1) */
    --success-color: #22c55e;    /* Verde menta suave (antes #10b981) */
    --warning-color: #f59e0b;    /* Amarillo suave (mantiene buen contraste) */
    --danger-color: #f87171;     /* Rojo coral suave (antes #ef4444) */
    --info-color: #0ea5e9;       /* Azul cielo suave (antes #06b6d4) */
    --dark-color: #374151;       /* Gris carbón suave (antes #1f2937) */
    --light-color: #f8fafc;      /* Mantiene - es perfecto */
    --border-color: #e5e7eb;     /* Mantiene - es perfecto */
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --border-radius: 12px;
    --transition: all 0.2s ease;
    --modal-transition: all 0.15s ease;
}

/* ===== CONTROLES SUPERIORES MEJORADOS ===== */
.controls-section {
    padding: 2rem 2.5rem;
    background: var(--light-color);
    border-bottom: 1px solid var(--border-color);
}

.controls-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

/* ===== BUSCADOR EN SU PROPIA SECCIÓN ===== */
.search-section-solo {
    width: 60%;
    margin: 0 auto;
}

.btn-new-project {
    background: linear-gradient(135deg, var(--success-color), #059669);
    border: none;
    color: white;
    padding: 1rem 2.5rem;
    border-radius: 50px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    box-shadow: var(--shadow);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.8rem;
    font-size: 0.9rem;
    min-width: 180px;
    justify-content: center;
}

.btn-new-project:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
    background: linear-gradient(135deg, #059669, #047857);
    color: white;
}

.btn-new-project i {
    font-size: 1.2rem;
}

.perpage-selector {
    min-width: 140px;
    border-radius: 10px;
    border: 2px solid var(--border-color);
    padding: 0.8rem 1.2rem;
    font-weight: 500;
    transition: var(--transition);
    background: white;
}

.perpage-selector:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    outline: none;
}

/* ===== BUSCADOR MÁS CORTO ===== */
.search-section {
    display: grid;
    grid-template-columns: 0.6fr auto;
    gap: 1.5rem;
    align-items: start;
}

.search-container {
    position: relative;
}

.search-input-group {
    position: relative;
    display: flex;
    align-items: center;
}

/* Estilos personalizados para el daterangepicker - Optimizado para UX/UI profesional */
.daterangepicker {
    display: flex !important;
    flex-direction: row !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 8px !important;
    border: none !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
    font-family: var(--font-family) !important;
    background-color: #fff !important;
}

.daterangepicker:before, .daterangepicker:after {
    display: none !important;
}

/* Contenedor de cada calendario */
.daterangepicker .drp-calendar {
    max-width: 280px !important;
    padding: 16px 12px !important;
    margin: 0 !important;
    border: none !important;
}

/* Separador entre calendarios */
.daterangepicker .drp-calendar.left {
    border-right: 1px solid #f0f0f0 !important;
}

/* Estilos para la tabla del calendario */
.daterangepicker .calendar-table {
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
}

/* Encabezado del mes */
.daterangepicker .month {
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #333 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
}

/* Días de la semana */
.daterangepicker th.week {
    display: none !important;
}

.daterangepicker th {
    font-size: 11px !important;
    font-weight: 600 !important;
    color: #666 !important;
    padding: 3px 0 !important;
}

/* Celdas de días */
.daterangepicker td {
    width: 34px !important;
    height: 34px !important;
    font-size: 13px !important;
    font-weight: normal !important;
    border-radius: 50% !important;
    color: #333 !important;
}

/* Día actual */
.daterangepicker td.today {
    background-color: #f8f9fa !important;
    font-weight: bold !important;
}

/* Días en rango */
.daterangepicker td.in-range {
    background-color: rgba(22, 163, 74, 0.1) !important;
    color: #333 !important;
    border-radius: 0 !important;
}

/* Día de inicio y fin */
.daterangepicker td.start-date,
.daterangepicker td.end-date {
    background-color: #16a34a !important;
    color: white !important;
}

/* Hover en días disponibles */
.daterangepicker td.available:hover {
    background-color: #f0fdf4 !important;
    color: #333 !important;
}

/* Botones de navegación */
.daterangepicker .calendar-table .next,
.daterangepicker .calendar-table .prev {
    top: 10px !important;
}

.daterangepicker .calendar-table .next span,
.daterangepicker .calendar-table .prev span {
    border-width: 2px !important;
    border-color: #16a34a !important;
    transform: scale(0.7) !important;
}

/* Ocultar sección de botones */
.daterangepicker .drp-buttons {
    display: none !important;
}

/* Estilos para el campo de entrada */
#daterange-input {
    cursor: pointer !important;
    background: white !important;
    border: 1px solid #e2e8f0 !important;
    font-weight: 500 !important;
    color: #333 !important;
    transition: all 0.2s ease !important;
}

#daterange-input:hover {
    border-color: #cbd5e1 !important;
    background-color: #f8fafc !important;
}

#daterange-input:active,
#daterange-input:focus {
    border-color: #16a34a !important;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.2) !important;
}

#daterange-input span {
    font-weight: 600 !important;
}

.search-icon {
    position: absolute;
    left: 1.5rem;
    z-index: 10;
    color: var(--primary-color);
    font-size: 1.2rem;
}

.search-input {
    width: 100%;
    padding: 1.3rem 1.5rem 1.3rem 4rem;
    border: 2px solid var(--border-color);
    border-radius: 50px;
    font-size: 1rem;
    transition: var(--transition);
    background: white;
    box-shadow: var(--shadow);
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    outline: none;
    transform: translateY(-2px);
}

.search-clear-btn {
    position: absolute;
    right: 0.8rem;
    background: var(--danger-color);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    cursor: pointer;
}

.search-clear-btn:hover {
    background: #dc2626;
    transform: scale(1.1);
}

/* ===== ESTADÍSTICAS AL MISMO NIVEL ===== */
.stats-card {
    background: linear-gradient(135deg, var(--info-color), #0891b2);
    color: white;
    padding: 1.5rem 2rem;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-lg);
    text-align: center;
    min-width: 200px;
    position: relative;
    overflow: hidden;
    align-self: center;
}

.stats-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 120px;
    height: 120px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.stats-number {
    font-size: 2.8rem;
    font-weight: 800;
    margin-bottom: 0.3rem;
    position: relative;
    z-index: 2;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.stats-label {
    font-size: 0.9rem;
    opacity: 0.95;
    font-weight: 600;
    position: relative;
    z-index: 2;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ===== TABLA CON ESPACIOS CORREGIDOS - MEJORADA ===== */
.table-section {
    background: white;
    margin: 0;
    padding: 1rem 2.5rem 0;
}

.table-responsive {
    border-radius: var(--border-radius);
    overflow-x: auto; /* Agrega scroll horizontal cuando sea necesario */
    box-shadow: var(--shadow-lg);
    margin-bottom: 1.5rem;
    -webkit-overflow-scrolling: touch; /* Mejora el scroll en dispositivos móviles */
}

.table {
    margin: 0;
    font-size: 0.95rem;
    min-width: 100%; /* Asegura que la tabla ocupe el ancho completo */
}

.table th {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border: none;
    padding: 1.8rem 1.5rem;
    font-weight: 700;
    color: var(--dark-color);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.75rem;
    position: sticky;
    top: 0;
    z-index: 10;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.table th a {
    color: var(--dark-color);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    transition: var(--transition);
    padding: 0.5rem;
    border-radius: 8px;
}

.table th a:hover {
    color: var(--primary-color);
    background: rgba(79, 70, 229, 0.05);
    transform: translateY(-1px);
}

.table td {
    padding: 1.8rem 1.5rem;
    border-bottom: 1px solid #f8fafc;
    vertical-align: middle;
    transition: var(--transition);
    cursor: pointer; /* Cambio a puntero para todas las celdas */
}

.table tbody tr {
    transition: var(--transition);
    /*border-left: 4px solid transparent;*/
}

/* Restaurar fondo original al pasar el mouse sobre cada celda */
.table tbody tr:hover td:first-child {
    background: rgba(238, 242, 255, 0.6) !important; /* Color original de la primera columna */
    /*border-left-color: rgba(99, 102, 241, 0.6) !important;*/
}

.table tbody tr:hover td:nth-child(3) {
    background: rgba(220, 252, 231, 0.6) !important; /* Color original de la tercera columna */
    /*border-left-color: rgba(34, 197, 94, 0.6) !important;*/
}

.table tbody tr:hover td:nth-child(4) {
    background: rgba(224, 242, 254, 0.6) !important; /* Color original de la cuarta columna */
    /*border-left-color: rgba(14, 165, 233, 0.6) !important;*/
}

.table tbody tr:hover td:nth-child(6) {
    background: rgba(209, 250, 229, 0.6) !important; /* Color original de la sexta columna */
    /*border-left-color: rgba(16, 185, 129, 0.6) !important;*/
}

/* Quitar gradientes de pseudoclases (mantener como estaba) */
.table tbody tr td:first-child::before,
.table tbody tr td:nth-child(3)::before,
.table tbody tr td:nth-child(4)::before,
.table tbody tr td:nth-child(6)::before {
    display: none !important;
}

/* ===== CELDAS CON DISEÑO PROFESIONAL Y SUTIL ===== */
.table tbody tr td:first-child {
    background: rgba(248, 250, 252, 0.4) !important;
    /*border-left: 2px solid rgba(99, 102, 241, 0.3);*/
    font-weight: 600;
    position: relative;
}

.table tbody tr td:nth-child(3) {
    background: rgba(240, 253, 244, 0.3) !important;
    /*border-left: 2px solid rgba(34, 197, 94, 0.2);*/
    position: relative;
}

.table tbody tr td:nth-child(4) {
    background: rgba(240, 249, 255, 0.3) !important;
    /*border-left: 2px solid rgba(14, 165, 233, 0.2);*/
    position: relative;
}

.table tbody tr td:nth-child(6) {
    background: rgba(236, 253, 245, 0.3) !important;
    /*border-left: 2px solid rgba(16, 185, 129, 0.2);*/
    position: relative;
}

/* ===== BADGES PROFESIONALES - COLORES SUTILES ===== */
.badge {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid;
    color: white !important;
    text-shadow: none;
    transition: all 0.2s ease;
}

.badge.bg-primary {
    background: #6366f1 !important;
    /*border-color: #4f46e5 !important;*/
    color: white !important;
}

.badge.bg-success {
    background: #22c55e !important;
    /*border-color: #16a34a !important;*/
    color: white !important;
}

.badge.bg-info {
    background: #0ea5e9 !important;
    /*border-color: #0284c7 !important;*/
    color: white !important;
}

.badge.bg-warning {
    background: #f59e0b !important;
    border-color: #d97706 !important;
    color: white !important;
}

/* Estados específicos con colores profesionales */
.badge:contains("INICIADO"),
.badge:contains("ACTIVO") {
    background: #10b981 !important;
    border-color: #059669 !important;
    color: white !important;
}

/* Efecto hover sutil para badges */
.badge:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    opacity: 0.9;
}

/* ===== BOTONES DE ACCIÓN MEJORADOS ===== */
.btn-group-sm {
    gap: 0.8rem;
    display: flex !important;
    justify-content: center;
}

.btn-group-sm .btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    border: 2px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    cursor: pointer;
    font-size: 1rem;
    padding: 0;
}

.btn-group-sm .btn:hover {
    transform: translateY(-3px) scale(1.1);
    box-shadow: var(--shadow-lg);
}

.btn-outline-primary {
    background: white;
    border-color: var(--primary-color) !important;
    color: var(--primary-color) !important;
}

.btn-outline-primary:hover {
    background: var(--primary-color) !important;
    color: white !important;
    border-color: var(--primary-color) !important;
}

.btn-outline-warning {
    background: white;
    border-color: var(--warning-color) !important;
    color: var(--warning-color) !important;
}

.btn-outline-warning:hover {
    background: var(--warning-color) !important;
    color: white !important;
    border-color: var(--warning-color) !important;
}

.btn-outline-danger {
    background: white;
    border-color: var(--danger-color) !important;
    color: var(--danger-color) !important;
}

.btn-outline-danger:hover {
    background: var(--danger-color) !important;
    color: white !important;
    border-color: var(--danger-color) !important;
}

/* ===== ESTADO VACÍO MEJORADO ===== */
.empty-state {
    text-align: center;
    padding: 5rem 2rem;
    color: #6b7280;
}

.empty-state i {
    font-size: 5rem;
    margin-bottom: 2rem;
    opacity: 0.3;
    color: var(--primary-color);
}

.empty-state h6 {
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    color: var(--dark-color);
    font-weight: 600;
}

.empty-state p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

/* ===== PAGINACIÓN AL FINAL DE TABLA ===== */
.pagination-section {
    background: white;
    padding: 1.5rem 2.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid var(--border-color);
    margin: 0 2.5rem;
    border-radius: 0 0 var(--border-radius) var(--border-radius);
    box-shadow: var(--shadow);
}

.pagination-info {
    color: #6b7280;
    font-weight: 600;
    font-size: 0.9rem;
}

.pagination {
    margin: 0;
}

.pagination .page-link {
    color: var(--primary-color);
    border: 1px solid var(--border-color);
    padding: 0.5rem 0.8rem;
    margin: 0 0.2rem;
    border-radius: 8px;
    text-decoration: none;
    transition: var(--transition);
}

.pagination .page-link:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    transform: translateY(-1px);
}

.pagination .page-item.active .page-link {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.pagination .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #fff;
    border-color: #dee2e6;
}

/* ===== MODALES SÚPER RÁPIDOS - OPTIMIZADOS ===== */

.livewire-modal-overlay {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    background: rgba(0, 0, 0, 0.6) !important; /* Fondo más sutil */
    backdrop-filter: blur(4px) !important; /* Blur mínimo */
    z-index: 1055 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    overflow-y: auto !important;
    padding: 20px !important;
    animation: fadeInSimple 0.2s ease !important;
}

@keyframes fadeInSimple {
    from { opacity: 0; }
    to { opacity: 1; }
}

.livewire-modal-overlay .modal-dialog {
    margin: 0 !important;
    max-height: 90vh !important;
    overflow-y: auto !important;
    width: 100% !important;
    max-width: 900px !important;
    animation: slideUpSimple 0.2s ease !important;
}

@keyframes slideUpSimple {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== CONTENIDO DEL MODAL SIMPLE ===== */
.livewire-modal-overlay .modal-content {
    border: 2px solid rgba(99, 102, 241, 0.2) !important; /* Borde sutil */
    border-radius: 16px !important; /* Menos redondeado */
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important; /* Sombra simple */
    overflow: hidden !important;
    background: #ffffff !important; /* Fondo blanco sólido */
}

/* ===== HEADER SIMPLE ===== */
.livewire-modal-overlay .modal-header {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%) !important; /* Gradiente simple */
    color: white !important;
    border: none !important;
    padding: 1.5rem 2rem !important; /* Menos padding */
    position: relative;
}

.livewire-modal-overlay .modal-title {
    font-weight: 600 !important; /* Menos bold */
    font-size: 1.4rem !important; /* Tamaño más moderado */
    margin: 0 !important;
    color: white !important;
    display: flex;
    align-items: center;
}

.livewire-modal-overlay .modal-title i {
    font-size: 1.2rem;
    margin-right: 0.75rem;
    opacity: 0.9;
}

/* ===== BOTÓN CERRAR SIMPLE ===== */
.btn-close-custom {
    position: absolute !important;
    top: 1rem !important;
    right: 1rem !important;
    background: rgba(255, 255, 255, 0.9) !important; /* Fondo blanco simple */
    border: 1px solid rgba(0, 0, 0, 0.1) !important; /* Borde muy sutil */
    border-radius: 8px !important; /* Menos redondeado */
    width: 32px !important; /* Más pequeño */
    height: 32px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #6b7280 !important; /* Color gris suave */
    font-size: 1rem !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    opacity: 1 !important;
    z-index: 10 !important;
}

.btn-close-custom:hover {
    background: #f3f4f6 !important;
    color: #374151 !important;
    transform: none !important; /* Sin efectos raros */
}

.btn-close-custom:active {
    transform: scale(0.95) !important;
}

/* ===== BODY SIMPLE ===== */
.livewire-modal-overlay .modal-body {
    padding: 2rem !important;
    background: #ffffff !important; /* Fondo blanco simple */
}

/* ===== FOOTER SIMPLE ===== */
.livewire-modal-overlay .modal-footer {
    padding: 1.5rem 2rem !important;
    background: #f8fafc !important; /* Fondo gris muy claro */
    border-top: 1px solid #e5e7eb !important;
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

/* ===== BOTONES SIMPLES ===== */
.btn {
    border-radius: 8px !important; /* Menos redondeado */
    font-weight: 500 !important; /* Menos bold */
    font-size: 0.9rem !important;
    padding: 0.6rem 1.5rem !important; /* Menos padding */
    border: 1px solid transparent !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0.5rem !important;
    min-width: 120px !important;
}

/* Botón Cancelar Simple */
.btn-secondary {
    background: #ffffff !important;
    border: 1px solid #d1d5db !important;
    color: #6b7280 !important;
}

.btn-secondary:hover {
    background: #f9fafb !important;
    border-color: #9ca3af !important;
    color: #374151 !important;
    transform: none !important; /* Sin efectos */
}

/* Botón Principal Simple */
.btn-primary {
    background: #6366f1 !important; /* Color sólido */
    border: 1px solid #6366f1 !important;
    color: white !important;
}

.btn-primary:hover {
    background: #5b21b6 !important;
    border-color: #5b21b6 !important;
    color: white !important;
    transform: none !important; /* Sin efectos */
}

/* ===== FORMULARIOS SIMPLES ===== */
.form-floating > .form-control,
.form-floating > .form-select {
    height: 3.5rem !important; /* Menos altura */
    border: 1px solid #d1d5db !important; /* Borde simple */
    border-radius: 8px !important; /* Menos redondeado */
    background: #ffffff !important; /* Fondo blanco simple */
    font-size: 0.9rem !important;
    font-weight: 400 !important; /* Peso normal */
    transition: all 0.2s ease !important;
}

.form-floating > .form-control:focus,
.form-floating > .form-select:focus {
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important; /* Sombra simple */
    outline: none !important;
    transform: none !important; /* Sin movimiento */
}

.form-floating > label {
    color: #6b7280 !important;
    font-weight: 500 !important;
    font-size: 0.85rem !important;
}

.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label,
.form-floating > .form-select:focus ~ label,
.form-floating > .form-select:not([value=""]) ~ label {
    color: #6366f1 !important;
}

/* ===== SECCIONES SIMPLES ===== */
h6.text-primary {
    color: #374151 !important; /* Color más suave */
    font-weight: 600 !important;
    border-bottom: 2px solid #e5e7eb !important; /* Borde simple */
    padding-bottom: 0.5rem !important;
    margin-bottom: 1.5rem !important;
    font-size: 1rem !important;
    display: flex;
    align-items: center;
}

h6.text-primary i {
    color: #6366f1 !important; /* Color simple */
    margin-right: 0.75rem;
}

/* Alertas personalizadas para modales */
.alert-custom {
    border: none;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
    border-left: 4px solid #2196f3;
}

.alert-custom.warning {
    background: linear-gradient(135deg, #fff3e0 0%, #fce4ec 100%);
    border-left-color: #ff9800;
}

.alert-custom .alert-icon {
    font-size: 1.5rem;
    margin-right: 1rem;
    color: #2196f3;
}

.alert-custom.warning .alert-icon {
    color: #ff9800;
}

.alert-custom .alert-heading {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1565c0;
    margin-bottom: 0.5rem;
}

.alert-custom.warning .alert-heading {
    color: #e65100;
}

/* Sección de desarrollo */
.development-section {
    text-align: center;
    padding: 2rem 1rem;
    background: white;
    border-radius: 12px;
    margin-top: 1rem;
}

.development-icon {
    font-size: 3.5rem;
    color: #cbd5e1;
    margin-bottom: 1rem;
    animation: pulseIconFast 1.5s infinite;
}

@keyframes pulseIconFast {
    0%, 100% { opacity: 0.3; }
    50% { opacity: 0.6; }
}

.development-text {
    color: #64748b;
    font-size: 1.1rem;
    font-weight: 500;
}

/* Botones personalizados para modales - MÁS RÁPIDOS */
.btn-custom {
    padding: 0.75rem 2rem;
    border-radius: 10px;
    font-weight: 500;
    border: none;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: var(--modal-transition) !important;
    text-decoration: none;
    cursor: pointer;
}

.btn-secondary-custom {
    background: #e2e8f0;
    color: #475569;
}

.btn-secondary-custom:hover {
    background: #cbd5e1;
    color: #475569;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.btn-primary-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary-custom:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    color: white;
}

/* Información del proyecto */
.project-info {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    border-left: 4px solid #667eea;
    margin-top: 1rem;
}

.project-info .project-icon {
    color: #667eea;
    font-size: 1.5rem;
    margin-right: 1rem;
}

.project-info h6 {
    color: #475569;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.project-info strong {
    color: #1e293b;
    font-size: 1.1rem;
}

/* ===== RESPONSIVE SIMPLE ===== */
@media (max-width: 768px) {
    .controls-section {
        padding: 1.5rem;
    }

    .controls-row {
        flex-direction: column;
        align-items: stretch;
        gap: 1.2rem;
        margin-bottom: 1rem;
    }

    .search-section-solo {
        width: 100%;
    }

    .btn-new-project {
        width: 100%;
        justify-content: center;
    }

    .table-section {
        padding: 1rem 1.5rem 0;
    }

    .table th {
        padding: 1.2rem 0.8rem;
    }

    .table td {
        padding: 1.2rem 0.8rem;
    }

    .btn-group-sm {
        flex-direction: column;
        gap: 0.4rem;
    }

    .btn-group-sm .btn {
        width: 100%;
        border-radius: 8px;
        height: 35px;
    }

    .pagination-section {
        margin: 0 1.5rem;
        padding: 1.2rem 1.5rem;
    }

    .pagination-info {
        font-size: 0.8rem;
    }

    .stats-card {
        min-width: auto;
        width: 100%;
        margin-top: 1rem;
    }

    .stats-number {
        font-size: 2.2rem;
    }

    .stats-label {
        font-size: 0.85rem;
    }

    .livewire-modal-overlay .modal-dialog {
        width: 95% !important;
        margin: 1rem !important;
    }

    .livewire-modal-overlay .modal-header {
        padding: 1.25rem !important;
    }

    .btn-close-custom {
        top: 0.75rem !important;
        right: 0.75rem !important;
        width: 28px !important;
        height: 28px !important;
        font-size: 0.9rem !important;
    }

    .livewire-modal-overlay .modal-body {
        padding: 1.5rem !important;
    }

    .livewire-modal-overlay .modal-footer {
        padding: 1.25rem !important;
        flex-direction: column !important;
        gap: 0.75rem !important;
    }

    .btn {
        width: 100% !important;
        justify-content: center !important;
    }

    .livewire-modal-overlay .modal-title {
        font-size: 1.2rem !important;
    }

    .form-floating > .form-control,
    .form-floating > .form-select {
        height: 3rem !important;
    }

    .table tbody tr td:first-child,
    .table tbody tr td:nth-child(3),
    .table tbody tr td:nth-child(4),
    .table tbody tr td:nth-child(6) {
        border-left-width: 2px;
        border-radius: 4px;
    }

    .badge {
        font-size: 0.7rem;
        padding: 0.4rem 0.8rem;
    }

    .table tbody tr:hover {
        transform: translateX(4px);
    }
}

/* ===== ANIMACIONES ADICIONALES MÁS RÁPIDAS ===== */
@keyframes pulseFast {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.02); }
}

.stats-card:hover {
    animation: pulseFast 1s infinite;
}

@keyframes floatFast {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
}

.btn-new-project:hover {
    animation: floatFast 0.8s ease-in-out infinite;
}

/* ===== ELIMINAR EFECTOS INNECESARIOS ===== */
.modal-content {
    animation: none !important; /* Sin animación de respiración */
}

/* Animaciones de cierre simples */
.livewire-modal-overlay.closing {
    animation: fadeOutSimple 0.15s ease !important;
}

@keyframes fadeOutSimple {
    from { opacity: 1; }
    to { opacity: 0; }
}

/* Prevenir scroll del body cuando el modal está abierto */
body.modal-open {
    overflow: hidden;
}

/* CLASE PARA ACELERAR EL CIERRE */
.modal-closing {
    pointer-events: none;
    animation: fadeOutSimple 0.1s ease-in forwards !important;
}

.modal-closing .modal-dialog {
    animation: fadeOutSimple 0.1s ease-in forwards !important;
}

/* ===== ESTILOS ADICIONALES PARA TABLA MEJORADA ===== */
.estado-activo {
    position: relative;
}

.estado-activo::after {
    content: '';
    position: absolute;
    top: 50%;
    right: 1rem;
    transform: translateY(-50%);
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    animation: pulso 2s infinite;
}

@keyframes pulso {
    0%, 100% {
        opacity: 1;
        transform: translateY(-50%) scale(1);
    }
    50% {
        opacity: 0.5;
        transform: translateY(-50%) scale(1.2);
    }
}

.badge:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.table td:not(:last-child) {
    /*border-right: 1px solid rgba(229, 231, 235, 0.3);*/
}

.table tbody tr:nth-child(even) {
    background-color: rgba(248, 250, 252, 0.3);
}

.table tbody tr:hover td {
    color: #374151;
    font-weight: 500;
}

.table tbody tr:first-child td {
    /*border-top: 2px solid var(--primary-color);*/
}

.table-responsive:hover {
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.badge[title]:hover {
    position: relative;
    cursor: help;
}

.table td > * {
    margin-bottom: 0;
}

.table td .badge + .badge {
    margin-left: 0.5rem;
}

.table th a i {
    opacity: 0.5;
    transition: opacity 0.2s ease;
}

.table th a:hover i {
    opacity: 1;
}

.table td {
    color: #374151;
}

.table thead th {
    color: #1f2937;
}

</style>
@endsection

{{-- Modal para Drill-Down --}}
<div class="modal fade" id="drilldown-modal" tabindex="-1" role="dialog" aria-labelledby="drilldownModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="drilldownModalLabel">Detalle de Proyectos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="drilldown-content" class="table-responsive">
                    {{-- Aquí se cargará la tabla con los datos del drill-down --}}
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-1"><i class="fas fa-chart-line mr-2"></i> Dashboard Gerencial</h1>
            <div id="dashboard-error-alert" class="alert alert-danger alert-dismissible fade show" role="alert" style="display: none;">
                <strong>¡Error!</strong> <span id="dashboard-error-message"></span>
                <button type="button" class="close" onclick="document.getElementById('dashboard-error-alert').style.display='none';" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <p class="text-muted mb-4">Análisis estratégico de proyectos, presupuestos y distribución por escuelas y estados.</p>
        </div>
    </div>

    <!-- Tarjetas KPI (Livewire) -->
    @livewire('gerencial-dashboard')

    <!-- Filtros -->
    <div class="card card-dashboard mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter mr-2"></i> Filtros</h5>
        </div>
        <div class="card-body">
            <form id="filtros-form">
                <div class="row g-3 align-items-center">
                    <!-- Filtro de Fecha Inicio -->
                    <div class="col-md-3">
                        <label for="fecha_inicio_filtro" class="form-label">Fecha Inicio</label>
                        <input type="date" id="fecha_inicio_filtro" class="form-control">
                    </div>
                    <!-- Filtro de Fecha Fin -->
                    <div class="col-md-3">
                        <label for="fecha_fin_filtro" class="form-label">Fecha Fin</label>
                        <input type="date" id="fecha_fin_filtro" class="form-control">
                    </div>
                    <!-- Filtro por Facultad -->
                    <div class="col-md-3">
                        <label for="facultad_filtro" class="form-label">Facultad</label>
                        <select id="facultad_filtro" class="form-select">
                            <option value="all">Todas las Facultades</option>
                            @foreach($facultades as $facultad)
                                <option value="{{ $facultad->id_facultad }}">{{ $facultad->nombre }}</option>
                            @endforeach
                            <option value="NA">Interdisciplinarios / Externos</option>
                        </select>
                    </div>
                    <!-- Botones -->
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-primary me-2" id="btn-aplicar-filtros">Aplicar</button>
                        <button type="button" class="btn btn-secondary" id="btn-limpiar-filtros">Limpiar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Contenedor para los filtros activos de los gráficos -->
    <div id="cross-filter-container" class="mb-3"></div>

    <!-- Sección de Gráficos -->
    <div class="row mb-4">
        <div class="col-xl-6 mb-4">
            <div class="card card-dashboard">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-bar mr-2"></i> Proyectos por Escuela</h5></div>
                <div class="card-body">
                    <div class="chart-container">
                        <div class="loading-overlay" id="loading-escuelas"><div class="spinner-border text-primary"></div></div>
                        <canvas id="proyectosPorEscuelaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 mb-4">
            <div class="card card-dashboard">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-pie mr-2"></i> Distribución por Estado</h5></div>
                <div class="card-body">
                    <div class="chart-container">
                         <div class="loading-overlay" id="loading-estados"><div class="spinner-border text-primary"></div></div>
                        <canvas id="proyectosPorEstadoChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-xl-8 mb-4">
            <div class="card card-dashboard">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-line mr-2"></i> Evolución de Proyectos</h5></div>
                <div class="card-body">
                    <div class="chart-container">
                        <div class="loading-overlay" id="loading-evolucion"><div class="spinner-border text-primary"></div></div>
                        <canvas id="evolucionProyectosChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-4">
            <div class="card card-dashboard">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-trophy mr-2"></i> Top 5 Proyectos por Presupuesto</h5></div>
                <div class="card-body" id="top-proyectos-container">
                     @include('dashboards.partials.top-proyectos', ['topProyectos' => $topProyectos])
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Proyectos -->
    <div class="card card-dashboard">
        <div class="card-header"><h5 class="mb-0"><i class="fas fa-list-alt mr-2"></i> Detalle de Proyectos</h5></div>
        <div class="card-body">
            <div id="tabla-proyectos-container" class="table-responsive">
                @include('dashboards.partials.tabla-proyectos', ['proyectos' => $proyectos])
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .kpi-clickable {
            cursor: pointer;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .kpi-clickable:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        #drilldown-modal .modal-dialog {
            max-width: 90%; /* Ancho mayor para la tabla */
        }

        /* Estilos para un Date Range Picker más compacto y moderno */
        .daterangepicker {
            font-size: 0.85rem; /* Reduce el tamaño de la fuente general */
            border-radius: 0.5rem; /* Bordes redondeados */
            border: 1px solid #eee;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background: #fff;
            min-width: 530px; /* Ancho mínimo para asegurar la disposición horizontal */
        }
        .daterangepicker .drp-calendars {
            display: flex !important; /* Se usa !important para anular estilos en línea de la librería */
            flex-wrap: nowrap !important;
        }
        .daterangepicker .drp-calendar {
            flex: 1;
            max-width: 260px; /* Limita el ancho de cada calendario */
            padding: 0.5rem;
        }
        .daterangepicker .calendar-table th,
        .daterangepicker .calendar-table td {
            width: 28px;
            height: 28px;
            line-height: 28px;
            font-size: 0.8rem;
        }
        .daterangepicker .drp-buttons {
            padding: 0.5rem;
        }
    </style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let charts = {};
    let crossFilters = { escuela: { value: null, label: '' }, estado: { value: null, label: '' } };

    /**
     * Inicializa los componentes de la UI como el Date Range Picker.
     */
    function initUIComponents() {
        const defaultStart = moment().subtract(30, 'days');
        const defaultEnd = moment();

        const start = '{{ $fechaInicio }}' ? moment('{{ $fechaInicio }}', 'YYYY-MM-DD') : defaultStart;
        const end = '{{ $fechaFin }}' ? moment('{{ $fechaFin }}', 'YYYY-MM-DD') : defaultEnd;

        function cb(start, end) {
            // Formato profesional y elegante para el texto visible
            $('#daterange-input span').html(start.format('DD MMM') + ' - ' + end.format('DD MMM, YYYY'));
            // Mantener el formato ISO para los campos ocultos que se envían al servidor
            $('#fecha_inicio').val(start.format('YYYY-MM-DD'));
            $('#fecha_fin').val(end.format('YYYY-MM-DD'));
        }

        $('#daterange-input').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY',
                daysOfWeek: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
                monthNames: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                firstDay: 1
            },
            startDate: start,
            endDate: end,
            showDropdowns: false,
            showWeekNumbers: false,
            showCustomRangeLabel: false,
            alwaysShowCalendars: true,
            autoApply: true,
            opens: 'left',
            drops: 'down',
            parentEl: '#daterange-container',
            isInvalidDate: function() { return false; },
            singleDatePicker: false,
            timePicker: false,
            timePicker24Hour: false,
            timePickerIncrement: 1,
            timePickerSeconds: false,
            ranges: {},
            showISOWeekNumbers: false,
            showDropdowns: false,
            autoUpdateInput: true,
            linkedCalendars: false
        });

        // Llamada inicial para establecer el texto
        cb(start, end);
    }

    /**
     * Inicializa los listeners de eventos para los botones y filtros.
     */
    function initEventListeners() {
        document.getElementById('btn-aplicar-filtros').addEventListener('click', function() {
            const fechaInicio = document.getElementById('fecha_inicio_filtro').value;
            const fechaFin = document.getElementById('fecha_fin_filtro').value;
            const facultadId = document.getElementById('facultad_filtro').value;

            // Emitir evento para el componente Livewire de KPIs
            Livewire.emit('filtersUpdated', fechaInicio, fechaFin, facultadId);

            // Llamar a la función existente para actualizar los gráficos (si es necesario)
            // filtrarDatos(); // Descomentar si la lógica de gráficos debe mantenerse separada
        });

        document.getElementById('btn-limpiar-filtros').addEventListener('click', function() {
            document.getElementById('fecha_inicio_filtro').value = '';
            document.getElementById('fecha_fin_filtro').value = '';
            document.getElementById('facultad_filtro').value = 'all';

            // Emitir evento con valores por defecto para limpiar los filtros en Livewire
            Livewire.emit('filtersUpdated', null, null, 'all');
        });
        // Listener para cuando se aplica un nuevo rango de fechas
        $('#daterange-input').on('apply.daterangepicker', function(ev, picker) {
            cb(picker.startDate, picker.endDate);
            filtrarDatos();
        });

        // Asegurar que el calendario tenga la prioridad visual correcta al mostrarse.
        $('#daterange-input').on('show.daterangepicker', function () {
            $('.daterangepicker').css('z-index', 3000);
        });

        // Listeners para los filtros de select
        $('#filtro-escuela, #filtro-estado').on('change', function() {
            filtrarDatos();
        });

        // Botón para limpiar todos los filtros y recargar
        $('#reset-filtros').on('click', function() {
            initUIComponents(); // Reinicializa el daterangepicker a sus valores por defecto
            $('#filtro-escuela').val('');
            $('#filtro-estado').val('');
            resetCrossFilters();
            filtrarDatos();
        });

        // Lógica para la exportación a Excel
        $('#exportar-excel').on('click', function() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('dashboard.gerencial.exportarExcel') }}';
            form.style.display = 'none';

            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = '{{ csrf_token() }}';
            form.appendChild(tokenInput);

            const fechaInicioInput = document.createElement('input');
            fechaInicioInput.type = 'hidden';
            fechaInicioInput.name = 'fecha_inicio';
            fechaInicioInput.value = $('#fecha_inicio').val();
            form.appendChild(fechaInicioInput);

            const fechaFinInput = document.createElement('input');
            fechaFinInput.type = 'hidden';
            fechaFinInput.name = 'fecha_fin';
            fechaFinInput.value = $('#fecha_fin').val();
            form.appendChild(fechaFinInput);

            const crossFiltersInput = document.createElement('input');
            crossFiltersInput.type = 'hidden';
            crossFiltersInput.name = 'cross_filters';
            crossFiltersInput.value = JSON.stringify(crossFilters);
            form.appendChild(crossFiltersInput);

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        });



        // Lógica para el Drill-Down
        $('#kpi-container').on('click', '.kpi-clickable', function() {
            const kpiId = $(this).data('kpi');
            const kpiTitle = $(this).find('p').text(); // Obtener el título del KPI

            // Actualizar el título del modal y llamar a la función centralizada
            $('#drilldownModalLabel').text(`Detalle: ${kpiTitle}`);
            fetchDrilldownData(kpiId, 1);
        });

        // Paginación del Drill-Down
        $('#drilldown-content').on('click', '.pagination a', function(event) {
            event.preventDefault();
            const page = new URL(this.href).searchParams.get('page');
            const kpiId = $('#drilldown-modal').data('kpiId');
            fetchDrilldownData(kpiId, page);
        });
    }

    /**
     * Muestra u oculta el overlay de carga en un contenedor.
     */
    function toggleLoading(containerId, show) {
        const overlay = $(`#${containerId}`).closest('.card-body, .card').find('.loading-overlay');
        show ? overlay.show() : overlay.hide();
    }

    /**
     * Función central para obtener y renderizar todos los datos del dashboard.
     */
    function filtrarDatos() {
        const containerIds = ['proyectosPorEscuelaChart', 'proyectosPorEstadoChart', 'evolucionProyectosChart', 'tabla-proyectos-container', 'top-proyectos-container', 'kpi-container'];
        containerIds.forEach(id => toggleLoading(id, true));

        // Obtenemos directamente los valores de los inputs de fecha
        const fechaInicio = document.getElementById('fecha_inicio').value;
        const fechaFin = document.getElementById('fecha_fin').value;

        const payload = {
            fecha_inicio: fechaInicio,
            fecha_fin: fechaFin,
            filtro_escuela: $('#filtro-escuela').val() || null,
            filtro_estado: $('#filtro-estado').val() || null,
            cross_filter_escuela: crossFilters.escuela.value || null,
            cross_filter_estado: crossFilters.estado.value || null
        };

        console.log('Enviando datos al servidor:', payload);

        fetch('{{ route('dashboard.gerencial.filtrar') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Error en la solicitud');
            }
            return data;
        })
        .then(data => {
            console.log('Datos recibidos del servidor:', data);

            if (data.graficos) {
                if (data.graficos.proyectosPorEscuela) {
                    updateOrCreateChart('proyectosPorEscuelaChart', 'pie', data.graficos.proyectosPorEscuela, 'Proyectos por Escuela', handleChartClick, 'escuela');
                }
                if (data.graficos.proyectosPorEstado) {
                    updateOrCreateChart('proyectosPorEstadoChart', 'doughnut', data.graficos.proyectosPorEstado, 'Distribución por Estado', handleChartClick, 'estado');
                }
                if (data.graficos.evolucionProyectos) {
                    updateOrCreateChart('evolucionProyectosChart', 'line', data.graficos.evolucionProyectos, 'Evolución de Proyectos');
                }
            }

            if (data.kpis_html) $('#kpi-container').html(data.kpis_html);
            if (data.tabla_proyectos_html) $('#tabla-proyectos-container').html(data.tabla_proyectos_html);
            if (data.top_proyectos_html) $('#top-proyectos-container').html(data.top_proyectos_html);

            // Ocultar mensaje de error si existe
            $('#dashboard-error-alert').hide();
        })
        .catch(error => {
            console.error('Error al filtrar datos:', error);
            const errorMessage = error.message || 'No se pudieron cargar los datos del dashboard. Por favor, intente nuevamente.';

            // Mostrar mensaje de error en la interfaz
            const $errorAlert = $('#dashboard-error-alert');
            $('#dashboard-error-message').html(`<strong>Error:</strong> ${errorMessage}`);
            $errorAlert.show().addClass('show');

            // Ocultar después de 10 segundos
            setTimeout(() => {
                $errorAlert.removeClass('show');
                setTimeout(() => $errorAlert.hide(), 300);
            }, 10000);
        })
        .finally(() => {
            containerIds.forEach(id => toggleLoading(id, false));
        });
    }

/**
 * Actualiza un gráfico existente o lo crea si no existe.
 */
function updateOrCreateChart(chartId, type, data, label, onClickHandler = null, filterKey = null) {
        try {
            // Validar datos de entrada
            if (!data || !data.labels || !data.values) {
                console.error(`Datos inválidos para el gráfico ${chartId}:`, data);
                return;
            }

            const canvas = document.getElementById(chartId);
            if (!canvas) {
                console.error(`No se encontró el elemento canvas con ID: ${chartId}`);
                return;
            }

            const ctx = canvas.getContext('2d');
            if (!ctx) {
                console.error('No se pudo obtener el contexto 2D del canvas');
                return;
            }

            // Función para generar colores por defecto
            function getDefaultColors(count, type) {
                const colors = [
                    '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
                    '#5a5c69', '#858796', '#5a5c69', '#e74a3b', '#f6c23e'
                ];

                if (type === 'line') {
                    return colors[0]; // Un solo color para líneas
                }

                return colors.slice(0, count);
            }

            // Configuración base del gráfico
            const chartConfig = {
                type: type,
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: label,
                        data: data.values,
                        backgroundColor: data.colors || getDefaultColors(data.values.length, type),
                        borderColor: type === 'line' ? '#4e73df' : '#fff',
                        borderWidth: type === 'line' ? 2 : 1,
                        fill: type === 'line' ? false : true,
                        tension: type === 'line' ? 0.4 : 0.1,
                        pointRadius: type === 'line' ? 4 : 0,
                        pointHoverRadius: type === 'line' ? 6 : 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 800,
                        easing: 'easeInOutQuart'
                    },
                    plugins: {
                        legend: {
                            display: type !== 'line',
                            position: type === 'line' ? 'top' : 'right',
                            labels: {
                                padding: 15,
                                boxWidth: 12,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: {
                                size: 13,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 12,
                            cornerRadius: 6,
                            displayColors: type !== 'line',
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== undefined) {
                                        label += context.parsed.y;
                                    } else if (context.parsed !== undefined) {
                                        label += context.parsed;
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: type === 'line' ? {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                precision: 0,
                                font: {
                                    size: 12
                                },
                                padding: 10
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                },
                                padding: 10
                            }
                        }
                    } : {},
                    onClick: onClickHandler ? (event, elements) => {
                        if (elements && elements.length > 0) {
                            const chart = elements[0].element.$context.chart;
                            const index = elements[0].index;
                            const label = chart.data.labels[index];
                            const value = chart.data.datasets[0].data[index];
                            onClickHandler(filterKey, label, value);
                        }
                    } : null,
                    onHover: (event, chartElement) => {
                        if (event.native) {
                            event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
                        }
                    }
                }
            };

            // Actualizar o crear el gráfico
            const chart = Chart.getChart(canvas);
            if (chart) {
                chart.destroy();
            }
            new Chart(ctx, chartConfig);
        } catch (error) {
            console.error('Error al actualizar o crear el gráfico:', error);
        }
    }

    /**
     * Maneja el clic en un gráfico.
     */
    function handleChartClick(filterKey, label, value) {
        if (crossFilters[filterKey].value === label) {
            crossFilters[filterKey] = { value: null, label: '' };
        } else {
            crossFilters[filterKey] = { value: label, label: label };
        }
        updateCrossFilterBadges();
        filtrarDatos();
    }

    function resetCrossFilters() {
        crossFilters = { escuela: { value: null, label: '' }, estado: { value: null, label: '' } };
        updateCrossFilterBadges();
    }

    function updateCrossFilterBadges() {
        const container = $('#cross-filter-container');
        container.empty();
        Object.keys(crossFilters).forEach(key => {
            if (crossFilters[key].value) {
                const badge = `
                    <span class="badge badge-pill badge-info p-2 mr-2">
                        ${key.charAt(0).toUpperCase() + key.slice(1)}: ${crossFilters[key].label}
                        <button type="button" class="close ml-2" aria-label="Close" onclick="removeCrossFilter('${key}')">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </span>
                `;
                container.append(badge);
            }
        });
    }

    window.removeCrossFilter = function(key) {
        crossFilters[key] = { value: null, label: '' };
        updateCrossFilterBadges();
        filtrarDatos();
    }

    function fetchDrilldownData(kpiId, page = 1) {
        const modalElement = document.getElementById('drilldown-modal');
        const contentDiv = $('#drilldown-content');

        // 1. Obtener o crear la instancia del modal usando el método oficial de B5.
        const drilldownModal = bootstrap.Modal.getOrCreateInstance(modalElement);

        // 2. Configurar el contenido de carga y mostrar el modal.
        modalElement.dataset.kpiId = kpiId;
        contentDiv.html('<div class="d-flex justify-content-center align-items-center p-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div><strong class="ms-3">Cargando detalles...</strong></div>');
        drilldownModal.show();

        // 3. Configurar el listener de limpieza. Se usa .one() para que se ejecute una sola vez por cada apertura.
        $(modalElement).one('hidden.bs.modal', function () {
            // El método .dispose() es la forma correcta y oficial de B5 para limpiar un modal.
            // Elimina el backdrop, los eventos y restaura el scroll del body automáticamente.
            const modalInstance = bootstrap.Modal.getInstance(this);
            if (modalInstance) {
                modalInstance.dispose();
            }
        });

        // --- VALIDACIÓN DE FECHAS --- //
        const fechaInicioRaw = $('#fecha_inicio').val();
        const fechaFinRaw = $('#fecha_fin').val();

        const fechaInicioMoment = moment(fechaInicioRaw, 'YYYY-MM-DD');
        const fechaFinMoment = moment(fechaFinRaw, 'YYYY-MM-DD');

        const payload = {
            kpi_id: kpiId,
            // Si la fecha es válida, la enviamos en el formato correcto. Si no, enviamos null.
            fecha_inicio: fechaInicioMoment.isValid() ? fechaInicioMoment.format('YYYY-MM-DD') : null,
            fecha_fin: fechaFinMoment.isValid() ? fechaFinMoment.format('YYYY-MM-DD') : null,
            cross_filters: crossFilters
        };

        // 2. Realizar la petición fetch
        fetch(`{{ route('dashboard.gerencial.drilldown') }}?page=${page}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(response => {
            if (!response.ok) {
                // Si la respuesta no es OK, lanzamos un error para ser capturado por .catch
                return response.json().then(err => {
                    // Si el backend nos da un JSON con el error, lo mostramos.
                    console.error('Error en drill-down (backend):', err);
                    throw new Error(`Error ${response.status}: ${err.message || response.statusText}`);
                }).catch(() => {
                    // Si no hay JSON, lanzamos el error genérico.
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                });
            }
            return response.text();
        })
        .then(html => {
            // 3. Si la petición es exitosa, reemplazamos el spinner con el contenido
            contentDiv.html(html);
        })
        .catch(error => {
            // 4. Si hay un error, mostramos un mensaje claro en el modal
            console.error('Error en drill-down (catch):', error);
            const errorHtml = `
                <div class="alert alert-danger m-4">
                    <h5 class="alert-heading">&#128680; Error al Cargar los Datos</h5>
                    <p>No se pudo obtener el detalle para este KPI. Por favor, intente de nuevo más tarde.</p>
                    <hr>
                    <p class="mb-0">Si el problema persiste, contacte a soporte.</p>
                </div>`;
            contentDiv.html(errorHtml);
        });
    }

    // --- INICIALIZACIÓN --- //
    initUIComponents();
    initEventListeners();
    filtrarDatos(); // Carga inicial de datos
});
</script>
@endpush
