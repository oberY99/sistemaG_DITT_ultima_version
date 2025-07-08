@extends('layouts.app')

@section('title', 'Proyectos Cumplimiento')

@push('styles')
<style>
/* ===== VARIABLES CSS ===== */
:root {
    /* ===== COLORES SUAVES Y MODERNOS PARA PLANTILLAS 2025 ===== */
    --primary-color: #4B5563;    /* Gris oscuro sobrio */
    --secondary-color: #9CA3AF;  /* Gris medio */
    --success-color: #65A30D;    /* Verde oliva suave */
    --warning-color: #D97706;    /* Amarillo cálido */
    --danger-color: #DC2626;     /* Rojo discreto */
    --info-color: #3B82F6;       /* Azul grisáceo */
    --dark-color: #1F2937;       /* Gris oscuro profundo */
    --light-color: #F9FAFB;      /* Blanco crema perfecto */
    --border-color: #D1D5DB;     /* Gris claro para bordes */
    --highlight-color: #8B5CF6;  /* Morado sutil para cabecera y botones */
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --border-radius: 8px;
    --transition: all 0.25s ease-in-out;
    --modal-transition: all 0.2s ease-in-out;
}

/* ===== CONTROLES SUPERIORES MEJORADOS ===== */
.controls-section {
    padding: 1.5rem 2rem;
    background: var(--light-color);
    border-bottom: 1px solid var(--border-color);
    box-shadow: var(--shadow);
}

.controls-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1rem;
}

/* ===== BUSCADOR EN SU PROPIA SECCIÓN ===== */
.search-section-solo {
    width: 50%;
    margin: 0 auto;
}

.btn-new-project {
    background: linear-gradient(135deg, var(--success-color), #4D7C0F);
    border: none;
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: var(--border-radius);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: var(--shadow);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    min-width: 150px;
    justify-content: center;
}

.btn-new-project:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-lg);
    background: linear-gradient(135deg, #4D7C0F, #3F6210);
    color: white;
}

.btn-new-project i {
    font-size: 1rem;
}

.perpage-selector {
    min-width: 120px;
    border-radius: var(--border-radius);
    border: 1px solid var(--border-color);
    padding: 0.6rem 1rem;
    font-weight: 500;
    transition: var(--transition);
    background: white;
}

.perpage-selector:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(75, 85, 99, 0.2);
    outline: none;
}

/* ===== BUSCADOR MÁS CORTO ===== */
.search-section {
    display: grid;
    grid-template-columns: 0.7fr auto;
    gap: 1rem;
    align-items: center;
}

.search-container {
    position: relative;
    width: 100%;
}

.search-input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 1rem;
    z-index: 10;
    color: var(--primary-color);
    font-size: 1rem;
}

.search-input {
    width: 100%;
    padding: 0.8rem 1rem 0.8rem 2.5rem;
    border: 1px solid var(--border-color);
    border-radius: 50px;
    font-size: 0.95rem;
    transition: var(--transition);
    background: white;
    box-shadow: var(--shadow);
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(75, 85, 99, 0.2);
    outline: none;
    transform: translateY(-1px);
}

.search-clear-btn {
    position: absolute;
    right: 0.5rem;
    background: var(--danger-color);
    color: white;
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    cursor: pointer;
}

.search-clear-btn:hover {
    background: #b91c1c;
    transform: scale(1.05);
}

/* ===== ESTADÍSTICAS AL MISMO NIVEL ===== */
.stats-card {
    background: linear-gradient(135deg, var(--info-color), #2563EB);
    color: white;
    padding: 1.2rem 1.5rem;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-lg);
    text-align: center;
    min-width: 180px;
    position: relative;
    overflow: hidden;
    align-self: center;
}

.stats-card::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -40%;
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.stats-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.2rem;
    position: relative;
    z-index: 2;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.stats-label {
    font-size: 0.85rem;
    opacity: 0.9;
    font-weight: 500;
    position: relative;
    z-index: 2;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

/* ===== TABLA CON ESPACIOS CORREGIDOS - MEJORADA ===== */
.table-section {
    background: white;
    margin: 0;
    padding: 1rem 2rem 0;
}

.table-responsive {
    border-radius: var(--border-radius);
    overflow-x: auto;
    box-shadow: var(--shadow-lg);
    margin-bottom: 1rem;
    -webkit-overflow-scrolling: touch;
}

.table {
    margin: 0;
    font-size: 0.9rem;
    min-width: 100%;
}

.table th {
    background: linear-gradient(135deg, var(--light-color), #F3F4F6);
    border: none;
    padding: 1.2rem 1rem;
    font-weight: 600;
    color: var(--dark-color);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.7rem;
    position: sticky;
    top: 0;
    z-index: 10;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.table th a {
    color: var(--dark-color);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: var(--transition);
    padding: 0.4rem;
    border-radius: 4px;
}

.table th a:hover {
    color: var(--primary-color);
    background: rgba(75, 85, 99, 0.05);
    transform: translateY(-1px);
}

.table td {
    padding: 1.2rem 1rem;
    border-bottom: 1px solid var(--border-color);
    vertical-align: middle;
    transition: var(--transition);
    cursor: pointer;
}

.table tbody tr {
    transition: var(--transition);
    border-left: 3px solid transparent;
}

.table tbody tr:hover td:first-child {
    background: rgba(243, 244, 246, 0.6);
    border-left-color: rgba(75, 85, 99, 0.4);
}

.table tbody tr:hover td:nth-child(3) {
    background: rgba(240, 249, 244, 0.6);
    border-left-color: rgba(101, 163, 13, 0.4);
}

.table tbody tr:hover td:nth-child(4) {
    background: rgba(239, 246, 255, 0.6);
    border-left-color: rgba(59, 130, 246, 0.4);
}

.table tbody tr:hover td:nth-child(6) {
    background: rgba(236, 253, 245, 0.6);
    border-left-color: rgba(34, 197, 94, 0.4);
}

.table tbody tr td:first-child::before,
.table tbody tr td:nth-child(3)::before,
.table tbody tr td:nth-child(4)::before,
.table tbody tr td:nth-child(6)::before {
    display: none;
}

.table tbody tr td:first-child {
    background: rgba(243, 244, 246, 0.3);
    border-left: 2px solid rgba(75, 85, 99, 0.2);
    font-weight: 500;
}

.table tbody tr td:nth-child(3) {
    background: rgba(240, 249, 244, 0.3);
    border-left: 2px solid rgba(101, 163, 13, 0.1);
}

.table tbody tr td:nth-child(4) {
    background: rgba(239, 246, 255, 0.3);
    border-left: 2px solid rgba(59, 130, 246, 0.1);
}

.table tbody tr td:nth-child(6) {
    background: rgba(236, 253, 245, 0.3);
    border-left: 2px solid rgba(34, 197, 94, 0.1);
}

/* ===== BADGES PROFESIONALES - COLORES SUTILES ===== */
.badge {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-weight: 500;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border: 1px solid;
    color: white;
    text-shadow: none;
    transition: var(--transition);
}

.badge.bg-primary {
    background: var(--primary-color);
    border-color: #374151;
    color: white;
}

.badge.bg-success {
    background: var(--success-color);
    border-color: #4D7C0F;
    color: white;
}

.badge.bg-info {
    background: var(--info-color);
    border-color: #2563EB;
    color: white;
}

.badge.bg-warning {
    background: var(--warning-color);
    border-color: #B45309;
    color: white;
}

.badge:contains("INICIADO"),
.badge:contains("ACTIVO") {
    background: #65A30D;
    border-color: #4D7C0F;
    color: white;
}

.badge:hover {
    transform: translateY(-1px);
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
    opacity: 0.95;
}

/* ===== BOTONES DE ACCIÓN MEJORADOS ===== */
.btn-group-sm {
    gap: 0.6rem;
    display: flex;
    justify-content: center;
}

.btn-group-sm .btn {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: 1px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    cursor: pointer;
    font-size: 0.9rem;
    padding: 0;
}

.btn-group-sm .btn:hover {
    transform: translateY(-1px) scale(1.05);
    box-shadow: var(--shadow-lg);
}

.btn-outline-primary {
    background: white;
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.btn-outline-primary:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.btn-outline-warning {
    background: white;
    border-color: var(--warning-color);
    color: var(--warning-color);
}

.btn-outline-warning:hover {
    background: var(--warning-color);
    color: white;
    border-color: var(--warning-color);
}

.btn-outline-danger {
    background: white;
    border-color: var(--danger-color);
    color: var(--danger-color);
}

.btn-outline-danger:hover {
    background: var(--danger-color);
    color: white;
    border-color: var(--danger-color);
}

/* ===== ESTADO VACÍO MEJORADO ===== */
.empty-state {
    text-align: center;
    padding: 3rem 1.5rem;
    color: #6B7280;
    background: var(--light-color);
    border-radius: var(--border-radius);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.2;
    color: var(--primary-color);
}

.empty-state h6 {
    font-size: 1.4rem;
    margin-bottom: 0.8rem;
    color: var(--dark-color);
    font-weight: 600;
}

.empty-state p {
    font-size: 0.95rem;
    margin-bottom: 1rem;
    max-width: 350px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.5;
}

/* ===== PAGINACIÓN AL FINAL DE TABLA ===== */
.pagination-section {
    background: white;
    padding: 1.2rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid var(--border-color);
    margin: 0 2rem;
    border-radius: 0 0 var(--border-radius) var(--border-radius);
    box-shadow: var(--shadow);
}

.pagination-info {
    color: #6B7280;
    font-weight: 500;
    font-size: 0.85rem;
}

.pagination {
    margin: 0;
}

.pagination .page-link {
    color: var(--primary-color);
    border: 1px solid var(--border-color);
    padding: 0.4rem 0.6rem;
    margin: 0 0.1rem;
    border-radius: 4px;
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
    color: #9CA3AF;
    background-color: #fff;
    border-color: #D1D5DB;
}

/* ===== MODALES SÚPER RÁPIDOS - OPTIMIZADOS ===== */
.livewire-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
    z-index: 1055;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
    padding: 15px;
    animation: fadeInModalFast 0.2s ease-out;
}

@keyframes fadeInModalFast {
    from { opacity: 0; backdrop-filter: blur(0px); }
    to { opacity: 1; backdrop-filter: blur(5px); }
}

.livewire-modal-overlay .modal-dialog {
    margin: 0;
    max-height: 85vh;
    overflow-y: auto;
    width: 100%;
    max-width: 800px;
    animation: slideUpModalFast 0.2s ease-out;
}

@keyframes slideUpModalFast {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.livewire-modal-overlay.closing {
    animation: fadeOutModalFast 0.15s ease-in;
}

.livewire-modal-overlay.closing .modal-dialog {
    animation: slideDownModalFast 0.15s ease-in;
}

@keyframes fadeOutModalFast {
    from { opacity: 1; backdrop-filter: blur(5px); }
    to { opacity: 0; backdrop-filter: blur(0px); }
}

@keyframes slideDownModalFast {
    from { opacity: 1; transform: translateY(0) scale(1); }
    to { opacity: 0; transform: translateY(-15px) scale(0.98); }
}

.livewire-modal-overlay .modal-content {
    border: 1px solid #E5E7EB !important;
    border-radius: var(--border-radius);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
    overflow: hidden;
    background: #ffffff !important;
}

.livewire-modal-overlay .modal-header {
    background: var(--highlight-color);
    color: white;
    border: none;
    padding: 1.5rem;
    position: relative;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.livewire-modal-overlay .modal-title {
    font-weight: 600;
    font-size: 1.4rem;
    margin: 0;
    color: white;
    display: flex;
    align-items: center;
}

.livewire-modal-overlay .modal-title i {
    font-size: 1.1rem;
    margin-right: 0.5rem;
    opacity: 0.8;
}

/* Botón de cerrar SÚPER RÁPIDO */
.btn-close-custom {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(255, 255, 255, 0.15);
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
    cursor: pointer;
    transition: var(--modal-transition);
    backdrop-filter: blur(5px);
    opacity: 0.9;
}

.btn-close-custom:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: scale(1.05);
    color: white;
}

.btn-close-custom:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.2);
}

.btn-close-custom:active {
    transform: scale(0.95);
}

.livewire-modal-overlay .modal-body {
    padding: 2rem;
    background: #ffffff !important;
    color: #1F2937 !important;
}

/* Añadir estilo para formulario dentro del modal */
.livewire-modal-overlay .modal-body .modal-form {
    display: grid;
    gap: 1rem;
}

.livewire-modal-overlay .modal-body .form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.livewire-modal-overlay .modal-body .form-label {
    font-weight: 500;
    color: var(--dark-color);
    font-size: 0.9rem;
}

.livewire-modal-overlay .modal-body .form-input {
    padding: 0.6rem 1rem;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    font-size: 0.95rem;
    transition: var(--transition);
    background: white;
    box-shadow: var(--shadow);
}

.livewire-modal-overlay .modal-body .form-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(75, 85, 99, 0.2);
    outline: none;
    transform: translateY(-1px);
}

/* ===== CORRECCIÓN ESPECÍFICA PARA BOTONES DE MODAL ===== */

.livewire-modal-overlay .modal-footer {
    padding: 1.5rem 2rem !important;
    background: #ffffff !important;
    border-top: 2px solid #E5E7EB !important;
    display: flex !important;
    justify-content: flex-end !important;
    gap: 1rem !important;
    position: relative !important;
    z-index: 1000 !important;
    box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.05) !important;
}

/* Botón Cancelar - Gris visible */
.btn-cancel {
    background: #6B7280 !important;
    color: white !important;
    padding: 0.8rem 1.8rem !important;
    border-radius: 6px !important;
    font-weight: 600 !important;
    font-size: 0.9rem !important;
    border: 2px solid #6B7280 !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    min-width: 120px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
}

.btn-cancel:hover {
    background: #4B5563 !important;
    border-color: #4B5563 !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15) !important;
    color: white !important;
}

.btn-cancel:active {
    transform: translateY(0) !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1) !important;
}

/* Botón Guardar - Verde destacado */
.btn-save {
    background: #059669 !important;
    color: white !important;
    padding: 0.8rem 1.8rem !important;
    border-radius: 6px !important;
    font-weight: 600 !important;
    font-size: 0.9rem !important;
    border: 2px solid #059669 !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    min-width: 120px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
}

.btn-save:hover {
    background: #047857 !important;
    border-color: #047857 !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 8px rgba(5, 150, 105, 0.3) !important;
    color: white !important;
}

.btn-save:active {
    transform: translateY(0) !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1) !important;
}

/* Botón Eliminar - Rojo para confirmaciones */
.btn-save.bg-danger {
    background: #DC2626 !important;
    border-color: #DC2626 !important;
}

.btn-save.bg-danger:hover {
    background: #B91C1C !important;
    border-color: #B91C1C !important;
    box-shadow: 0 4px 8px rgba(220, 38, 38, 0.3) !important;
}

/* Iconos en botones */
.btn-cancel i,
.btn-save i {
    margin-right: 0.5rem !important;
    font-size: 0.9rem !important;
}

/* ===== BOTONES ESTILO BOOTSTRAP MEJORADOS ===== */
.btn.btn-secondary {
    background: #6B7280 !important;
    border-color: #6B7280 !important;
    color: white !important;
    padding: 0.8rem 1.8rem !important;
    border-radius: 6px !important;
    font-weight: 600 !important;
    font-size: 0.9rem !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    min-width: 120px !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
    transition: all 0.2s ease !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.btn.btn-secondary:hover {
    background: #4B5563 !important;
    border-color: #4B5563 !important;
    color: white !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15) !important;
}

.btn.btn-primary {
    background: #059669 !important;
    border-color: #059669 !important;
    color: white !important;
    padding: 0.8rem 1.8rem !important;
    border-radius: 6px !important;
    font-weight: 600 !important;
    font-size: 0.9rem !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    min-width: 120px !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
    transition: all 0.2s ease !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.btn.btn-primary:hover {
    background: #047857 !important;
    border-color: #047857 !important;
    color: white !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 8px rgba(5, 150, 105, 0.3) !important;
}

/* ===== FORZAR VISIBILIDAD EN TODOS LOS CONTEXTOS ===== */
.modal-footer .btn,
.modal-footer button {
    visibility: visible !important;
    opacity: 1 !important;
    z-index: 1001 !important;
    position: relative !important;
}

/* ===== MEJORAR CONTRASTE Y ACCESIBILIDAD ===== */
.btn-cancel:focus,
.btn-save:focus,
.btn.btn-primary:focus,
.btn.btn-secondary:focus {
    outline: 3px solid rgba(59, 130, 246, 0.5) !important;
    outline-offset: 2px !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
}

/* ===== SELECTORES MODERNOS Y BONITOS ===== */
.form-select {
    appearance: none;
    width: 250px;
    padding: 0.6rem 1rem 0.6rem 1.5rem;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--dark-color);
    background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='%234B5563' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E") no-repeat right 0.8rem center/1rem 1rem;
    background-color: white;
    box-shadow: var(--shadow);
    transition: var(--transition);
    cursor: pointer;
}

.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(75, 85, 99, 0.2);
    outline: none;
    transform: translateY(-1px);
}

.form-select option {
    background: white;
    color: var(--dark-color);
    padding: 0.6rem;
    font-weight: 500;
}

.form-select:invalid {
    color: #9CA3AF;
}

.form-select:not(:placeholder-shown):invalid {
    color: var(--dark-color);
}

/* ===== RESPONSIVE CORREGIDO ===== */
@media (max-width: 768px) {
    .controls-section {
        padding: 1rem 1.5rem;
    }

    .controls-row {
        flex-direction: column;
        align-items: stretch;
        gap: 0.8rem;
        margin-bottom: 0.8rem;
    }

    .search-section-solo {
        width: 100%;
    }

    .btn-new-project {
        width: 100%;
        justify-content: center;
    }

    .table-section {
        padding: 0.8rem 1.5rem 0;
    }

    .table th {
        padding: 0.9rem 0.6rem;
    }

    .table td {
        padding: 0.9rem 0.6rem;
    }

    .btn-group-sm {
        flex-direction: column;
        gap: 0.3rem;
    }

    .btn-group-sm .btn {
        width: 100%;
        border-radius: 6px;
        height: 30px;
    }

    .pagination-section {
        margin: 0 1.5rem;
        padding: 0.9rem 1.5rem;
    }

    .pagination-info {
        font-size: 0.8rem;
    }

    .stats-card {
        min-width: auto;
        width: 100%;
        margin-top: 0.8rem;
    }

    .stats-number {
        font-size: 2rem;
    }

    .stats-label {
        font-size: 0.8rem;
    }

    .livewire-modal-overlay .modal-dialog {
        width: 90%;
        margin: 0.5rem;
    }
    
    .livewire-modal-overlay .modal-header {
        padding: 1rem;
    }
    
    .btn-close-custom {
        top: 0.8rem;
        right: 0.8rem;
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }
    
    .livewire-modal-overlay .modal-body {
        padding: 1.2rem;
    }
    
    .livewire-modal-overlay .modal-footer {
        padding: 1.2rem !important;
        flex-direction: column !important;
        gap: 0.8rem !important;
    }
    
    .btn-save, 
    .btn-cancel,
    .btn.btn-primary,
    .btn.btn-secondary {
        width: 100% !important;
        padding: 1rem 1.5rem !important;
        font-size: 1rem !important;
        min-height: 48px !important;
    }

    .livewire-modal-overlay .modal-title {
        font-size: 1.2rem;
    }

    .table tbody tr td:first-child,
    .table tbody tr td:nth-child(3),
    .table tbody tr td:nth-child(4),
    .table tbody tr td:nth-child(6) {
        border-left-width: 2px;
        border-radius: 3px;
    }

    .badge {
        font-size: 0.65rem;
        padding: 0.3rem 0.6rem;
    }

    .table tbody tr:hover {
        transform: translateX(3px);
    }

    .form-select {
        width: 100%;
        padding: 0.5rem 0.8rem 0.5rem 1.2rem;
        background-size: 0.9rem 0.9rem;
        font-size: 0.85rem;
    }

    .livewire-modal-overlay .modal-body .form-input {
        padding: 0.5rem 0.8rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .livewire-modal-overlay .modal-footer {
        padding: 1rem !important;
    }
    
    .btn-save, 
    .btn-cancel,
    .btn.btn-primary,
    .btn.btn-secondary {
        padding: 1.2rem 1.5rem !important;
        font-size: 1.1rem !important;
        min-height: 52px !important;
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
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-3px); }
}

.btn-new-project:hover {
    animation: floatFast 0.8s ease-in-out infinite;
}

body.modal-open {
    overflow: hidden;
}

.modal-closing {
    pointer-events: none;
    animation: fadeOutModalFast 0.15s ease-in forwards;
}

.modal-closing .modal-dialog {
    animation: slideDownModalFast 0.15s ease-in forwards;
}

/* ===== ESTILOS ADICIONALES PARA TABLA MEJORADA ===== */
.estado-activo {
    position: relative;
}

.estado-activo::after {
    content: '';
    position: absolute;
    top: 50%;
    right: 0.8rem;
    transform: translateY(-50%);
    width: 6px;
    height: 6px;
    background: #65A30D;
    border-radius: 50%;
    animation: pulso 2s infinite;
}

@keyframes pulso {
    0%, 100% { opacity: 1; transform: translateY(-50%) scale(1); }
    50% { opacity: 0.5; transform: translateY(-50%) scale(1.2); }
}

.badge:hover {
    transform: scale(1.03);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.table td:not(:last-child) {
    border-right: 1px solid rgba(209, 213, 219, 0.3);
}

.table tbody tr:nth-child(even) {
    background-color: rgba(243, 244, 246, 0.3);
}

.table tbody tr:hover td {
    color: var(--dark-color);
    font-weight: 500;
}

.table tbody tr:first-child td {
    border-top: 2px solid var(--primary-color);
}

.table-responsive:hover {
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    transform: translateY(-1px);
}

.badge[title]:hover {
    position: relative;
    cursor: help;
}

.table td > * {
    margin-bottom: 0;
}

.table td .badge + .badge {
    margin-left: 0.4rem;
}

.table th a i {
    opacity: 0.5;
    transition: opacity 0.2s ease;
}

.table th a:hover i {
    opacity: 1;
}

.table td {
    color: var(--dark-color);
}

.table thead th {
    color: #1F2937;
}

/* ===== ASEGURAR QUE NO HAY OVERRIDES ===== */
.livewire-modal-overlay * {
    box-sizing: border-box !important;
}

.livewire-modal-overlay .modal-footer button[type="button"],
.livewire-modal-overlay .modal-footer button[type="submit"] {
    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
}

/* ===== ICONOS CLARAMENTE VISIBLES ===== */
.fas.fa-times,
.fas.fa-save {
    color: inherit !important;
    opacity: 1 !important;
    font-weight: 900 !important;
}

/* ===== HOVER STATES MEJORADOS ===== */
.btn-cancel:hover,
.btn-save:hover,
.btn.btn-primary:hover,
.btn.btn-secondary:hover {
    cursor: pointer !important;
    text-decoration: none !important;
}

/* ===== PARA ASEGURAR COMPATIBILIDAD CON LIVEWIRE ===== */
[wire\:click] {
    cursor: pointer !important;
}

.livewire-modal-overlay [wire\:click] {
    pointer-events: auto !important;
}

/* ===== ESTADOS DE CARGA ===== */
.btn-save.loading,
.btn.btn-primary.loading {
    position: relative !important;
    color: transparent !important;
}

.btn-save.loading::after,
.btn.btn-primary.loading::after {
    content: "" !important;
    position: absolute !important;
    width: 16px !important;
    height: 16px !important;
    top: 50% !important;
    left: 50% !important;
    margin-left: -8px !important;
    margin-top: -8px !important;
    border: 2px solid white !important;
    border-radius: 50% !important;
    border-top-color: transparent !important;
    animation: spin 1s linear infinite !important;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
</style>
@endpush

@section('content')
@livewire('proyectos-informes')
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
        
        // Eventos para el componente proyectos-cumplimiento
        Livewire.on('cumplimiento-creado', (data) => {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Cumplimiento creado correctamente',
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