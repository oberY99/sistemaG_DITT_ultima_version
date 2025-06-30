@extends('layouts.app')

@section('title', 'Proyectos de Innovación')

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
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        margin-bottom: 1.5rem;
    }

    .table {
        margin: 0;
        font-size: 0.95rem;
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
    }

    .table tbody tr {
        transition: var(--transition);
        border-left: 4px solid transparent;
    }

    .table tbody tr:hover {
        background: rgba(248, 250, 252, 0.4);
        transform: translateX(3px);
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        border-left-color: rgba(99, 102, 241, 0.4);
    }

    /* ===== CELDAS CON DISEÑO PROFESIONAL Y SUTIL ===== */

    /* Celda de código (primera columna) - Diseño profesional */
    .table tbody tr td:first-child {
        background: rgba(248, 250, 252, 0.4) !important;
        border-left: 2px solid rgba(99, 102, 241, 0.3);
        font-weight: 600;
        position: relative;
    }

    .table tbody tr td:first-child::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(180deg, rgba(99, 102, 241, 0.6), rgba(99, 102, 241, 0.2));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    /* Celda de nombre comercial (tercera columna) */
    .table tbody tr td:nth-child(3) {
        background: rgba(240, 253, 244, 0.3) !important;
        border-left: 2px solid rgba(34, 197, 94, 0.2);
        position: relative;
    }

    .table tbody tr td:nth-child(3)::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(180deg, rgba(34, 197, 94, 0.5), rgba(34, 197, 94, 0.2));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    /* Celda de escuela (cuarta columna) */
    .table tbody tr td:nth-child(4) {
        background: rgba(240, 249, 255, 0.3) !important;
        border-left: 2px solid rgba(14, 165, 233, 0.2);
        position: relative;
    }

    .table tbody tr td:nth-child(4)::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(180deg, rgba(14, 165, 233, 0.5), rgba(14, 165, 233, 0.2));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    /* Celda de estado (sexta columna) */
    .table tbody tr td:nth-child(6) {
        background: rgba(236, 253, 245, 0.3) !important;
        border-left: 2px solid rgba(16, 185, 129, 0.2);
        position: relative;
    }

    .table tbody tr td:nth-child(6)::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(180deg, rgba(16, 185, 129, 0.5), rgba(16, 185, 129, 0.2));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    /* ===== EFECTOS HOVER PROFESIONALES Y SUTILES ===== */
    .table tbody tr:hover td:first-child {
        background: rgba(238, 242, 255, 0.6) !important;
        border-left-color: rgba(99, 102, 241, 0.6) !important;
    }

    .table tbody tr:hover td:first-child::before {
        opacity: 1;
    }

    .table tbody tr:hover td:nth-child(3) {
        background: rgba(220, 252, 231, 0.6) !important;
        border-left-color: rgba(34, 197, 94, 0.6) !important;
    }

    .table tbody tr:hover td:nth-child(3)::before {
        opacity: 1;
    }

    .table tbody tr:hover td:nth-child(4) {
        background: rgba(224, 242, 254, 0.6) !important;
        border-left-color: rgba(14, 165, 233, 0.6) !important;
    }

    .table tbody tr:hover td:nth-child(4)::before {
        opacity: 1;
    }

    .table tbody tr:hover td:nth-child(6) {
        background: rgba(209, 250, 229, 0.6) !important;
        border-left-color: rgba(16, 185, 129, 0.6) !important;
    }

    .table tbody tr:hover td:nth-child(6)::before {
        opacity: 1;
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
        border-color: #4f46e5 !important;
        color: white !important;
    }

    .badge.bg-success {
        background: #22c55e !important;
        border-color: #16a34a !important;
        color: white !important;
    }

    .badge.bg-info {
        background: #0ea5e9 !important;
        border-color: #0284c7 !important;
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
        background: rgba(0, 0, 0, 0.75) !important;
        backdrop-filter: blur(8px) !important;
        z-index: 1055 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        overflow-y: auto !important;
        padding: 20px !important;
        animation: fadeInModalFast 0.15s ease-out !important; /* REDUCIDO de 0.4s a 0.15s */
    }

    /* ANIMACIONES MÁS RÁPIDAS */
    @keyframes fadeInModalFast {
        from { 
            opacity: 0;
            backdrop-filter: blur(0px);
        }
        to { 
            opacity: 1;
            backdrop-filter: blur(8px);
        }
    }

    .livewire-modal-overlay .modal-dialog {
        margin: 0 !important;
        max-height: 90vh !important;
        overflow-y: auto !important;
        width: 100% !important;
        max-width: 900px !important;
        animation: slideUpModalFast 0.15s ease-out !important; /* REDUCIDO de 0.4s a 0.15s */
    }

    @keyframes slideUpModalFast {
        from { 
            opacity: 0;
            transform: translateY(30px) scale(0.95); /* Reducido el desplazamiento */
        }
        to { 
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* ANIMACIÓN DE SALIDA MÁS RÁPIDA */
    .livewire-modal-overlay.closing {
        animation: fadeOutModalFast 0.1s ease-in !important; /* NUEVA animación de salida */
    }

    .livewire-modal-overlay.closing .modal-dialog {
        animation: slideDownModalFast 0.1s ease-in !important; /* NUEVA animación de salida */
    }

    @keyframes fadeOutModalFast {
        from { 
            opacity: 1;
            backdrop-filter: blur(8px);
        }
        to { 
            opacity: 0;
            backdrop-filter: blur(0px);
        }
    }

    @keyframes slideDownModalFast {
        from { 
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        to { 
            opacity: 0;
            transform: translateY(-20px) scale(0.98);
        }
    }

    .livewire-modal-overlay .modal-content {
        border: none !important;
        border-radius: var(--border-radius) !important;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25) !important;
        overflow: hidden !important;
    }

    .livewire-modal-overlay .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        border: none !important;
        padding: 2rem !important;
        position: relative;
    }

    .livewire-modal-overlay .modal-title {
        font-weight: 700 !important;
        font-size: 1.6rem !important;
        margin: 0 !important;
        color: white !important;
        display: flex;
        align-items: center;
    }

    .livewire-modal-overlay .modal-title i {
        font-size: 1.3rem;
        margin-right: 0.75rem;
        opacity: 0.9;
    }

    /* Botón de cerrar SÚPER RÁPIDO */
    .btn-close-custom {
        position: absolute !important;
        top: 1.5rem !important;
        right: 1.5rem !important;
        background: rgba(255, 255, 255, 0.2) !important;
        border: none !important;
        border-radius: 50% !important;
        width: 50px !important;
        height: 50px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: white !important;
        font-size: 1.3rem !important;
        cursor: pointer !important;
        transition: var(--modal-transition) !important; /* Transición más rápida */
        backdrop-filter: blur(10px) !important;
        opacity: 1 !important;
    }

    .btn-close-custom:hover {
        background: rgba(255, 255, 255, 0.3) !important;
        transform: scale(1.05) !important; /* Efecto más sutil */
        color: white !important;
    }

    .btn-close-custom:focus {
        outline: none !important;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3) !important;
    }

    .btn-close-custom:active {
        transform: scale(0.98) !important; /* Efecto más sutil */
    }

    .livewire-modal-overlay .modal-body {
        padding: 2.5rem !important;
        background: #f8fafc !important;
    }

    .livewire-modal-overlay .modal-footer {
        padding: 2rem 2.5rem !important;
        background: white !important;
        border-top: 1px solid var(--border-color) !important;
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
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
        animation: pulseIconFast 1.5s infinite; /* Animación más rápida */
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
        transition: var(--modal-transition) !important; /* Transición más rápida */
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
        transform: translateY(-1px); /* Efecto más sutil */
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); /* Sombra más sutil */
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary-custom:hover {
        transform: translateY(-1px); /* Efecto más sutil */
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3); /* Sombra más sutil */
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

    /* ===== RESPONSIVE CORREGIDO ===== */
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

        /* Responsive para modales - TAMBIÉN MÁS RÁPIDOS */
        .livewire-modal-overlay .modal-dialog {
            width: 95% !important;
            margin: 1rem !important;
        }
        
        .livewire-modal-overlay .modal-header {
            padding: 1.5rem !important;
        }
        
        .btn-close-custom {
            top: 1rem !important;
            right: 1rem !important;
            width: 40px !important;
            height: 40px !important;
            font-size: 1.1rem !important;
        }
        
        .livewire-modal-overlay .modal-body {
            padding: 1.5rem !important;
        }
        
        .livewire-modal-overlay .modal-footer {
            padding: 1.5rem !important;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .btn-custom {
            width: 100%;
            justify-content: center;
        }

        .livewire-modal-overlay .modal-title {
            font-size: 1.3rem !important;
        }

        /* Responsive para celdas específicas */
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
        50% { transform: scale(1.02); } /* Efecto más sutil */
    }

    .stats-card:hover {
        animation: pulseFast 1s infinite; /* Más rápido */
    }

    @keyframes floatFast {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-5px); } /* Movimiento más sutil */
    }

    .btn-new-project:hover {
        animation: floatFast 0.8s ease-in-out infinite; /* Más rápido */
    }

    /* Prevenir scroll del body cuando el modal está abierto */
    body.modal-open {
        overflow: hidden;
    }

    /* CLASE PARA ACELERAR EL CIERRE */
    .modal-closing {
        pointer-events: none;
        animation: fadeOutModalFast 0.1s ease-in forwards !important;
    }

    .modal-closing .modal-dialog {
        animation: slideDownModalFast 0.1s ease-in forwards !important;
    }

    /* ===== ESTILOS ADICIONALES PARA TABLA MEJORADA ===== */

    /* Indicador de estado activo */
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

    /* Efecto de brillo para badges */
    .badge:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    /* Separador visual entre columnas */
    .table td:not(:last-child) {
        border-right: 1px solid rgba(229, 231, 235, 0.3);
    }

    /* Estilo para filas alternadas más sutil */
    .table tbody tr:nth-child(even) {
        background-color: rgba(248, 250, 252, 0.3);
    }

    /* Mejora en la transición de hover para toda la fila */
    .table tbody tr:hover td {
        color: #374151;
        font-weight: 500;
    }

    /* Estilo especial para la primera fila (encabezado de datos) */
    .table tbody tr:first-child td {
        border-top: 2px solid var(--primary-color);
    }

    /* Efecto de sombra para el contenedor de la tabla */
    .table-responsive:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    /* Estilos para tooltips en badges (si los usas) */
    .badge[title]:hover {
        position: relative;
        cursor: help;
    }

    /* Mejora en el espaciado de elementos dentro de celdas */
    .table td > * {
        margin-bottom: 0;
    }

    .table td .badge + .badge {
        margin-left: 0.5rem;
    }

    /* Estilo para indicadores de ordenamiento */
    .table th a i {
        opacity: 0.5;
        transition: opacity 0.2s ease;
    }

    .table th a:hover i {
        opacity: 1;
    }

    /* Mejora en el contraste de texto para accesibilidad */
    .table td {
        color: #374151;
    }

    .table thead th {
        color: #1f2937;
    }

</style>
@endpush

@section('content')
@livewire('proyectos-innovacion')
@endsection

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
        
        // Eventos para el componente proyectos-innovacion
        Livewire.on('proyecto-creado', (data) => {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Proyecto creado correctamente',
                toast: true,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false,
                background: 'linear-gradient(135deg, #10b981, #059669)',
                color: 'white'
            });
        });

        // Efectos de hover mejorados
        document.addEventListener('mouseover', function(e) {
            if (e.target.matches('.btn-group-sm .btn')) {
                e.target.style.transform = 'translateY(-3px) scale(1.1)';
            }
        });

        document.addEventListener('mouseout', function(e) {
            if (e.target.matches('.btn-group-sm .btn')) {
                e.target.style.transform = 'translateY(0) scale(1)';
            }
        });
    }
});
</script>
@endpush