@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@push('styles')
<style>
/* ===== VARIABLES CSS ===== */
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

.btn-new-user {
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

.btn-new-user:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
    background: linear-gradient(135deg, #059669, #047857);
    color: white;
}

.btn-new-user i {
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

.user-info .user-icon {
    color: #667eea;
    font-size: 1.5rem;
    margin-right: 1rem;
}

.user-info h6 {
    color: #475569;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.user-info strong {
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

    .btn-new-user {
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

.btn-new-user:hover {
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
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejo de modales con Livewire
    if (typeof Livewire !== 'undefined') {
        Livewire.on('modal-opened', () => {
            document.body.style.overflow = 'hidden';
        });

        Livewire.on('modal-closed', () => {
            document.body.style.overflow = '';
        });
        // Eventos para el componente usuarios-listado
        Livewire.on('usuario-creado', (data) => {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Usuario creado correctamente',
                toast: true,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false,
                background: 'linear-gradient(135deg, #10b981, #059669)',
            });
        });

        Livewire.on('usuario-actualizado', (data) => {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Usuario actualizado correctamente',
                toast: true,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false,
                background: 'linear-gradient(135deg, #10b981, #059669)',
            });
        });

        Livewire.on('usuario-eliminado', (data) => {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Usuario eliminado correctamente',
                toast: true,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false,
                background: 'linear-gradient(135deg, #10b981, #059669)',
            });
        });
    }
});
</script>
@endpush

@section('content')
<div class="container-fluid py-4">
    @livewire('usuarios-listado')
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ejemplo de integración con eventos Livewire para notificaciones
        if (typeof Livewire !== 'undefined') {
            Livewire.on('usuario-eliminado', () => {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'Usuario eliminado correctamente',
                    toast: true,
                    position: 'top-end',
                    timer: 3000,
                    showConfirmButton: false
                });
            });
        }
    });
    </script>
@endpush
