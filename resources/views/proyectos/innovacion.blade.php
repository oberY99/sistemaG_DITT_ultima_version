@extends('layouts.app')

@section('title', 'Proyectos de Innovación')

@push('styles')
<style>
    /* ===== VARIABLES CSS ===== */
    :root {
        --primary-color: #4f46e5;
        --secondary-color: #6366f1;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --info-color: #06b6d4;
        --dark-color: #1f2937;
        --light-color: #f8fafc;
        --border-color: #e5e7eb;
        --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --border-radius: 12px;
        --transition: all 0.3s ease;
    }

    /* ===== CONTROLES SUPERIORES MEJORADOS ===== */
    .controls-section {
        padding: 2rem 2.5rem; /* Menos padding vertical */
        background: var(--light-color);
        border-bottom: 1px solid var(--border-color);
    }

    .controls-row {
        display: flex;
        justify-content: space-between;
        align-items: center; /* Alineación central para que estén al mismo nivel */
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 1.5rem; /* Menos margen */
    }

    /* ===== BUSCADOR EN SU PROPIA SECCIÓN ===== */
    .search-section-solo {
        width: 60%; /* Buscador ocupa 60% del ancho */
        margin: 0 auto; /* Centrado */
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
        grid-template-columns: 0.6fr auto; /* Buscador más corto - solo 60% del ancho */
        gap: 1.5rem; /* Menos gap para que esté más cerca */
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
        padding: 1.5rem 2rem; /* Padding balanceado */
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-lg);
        text-align: center;
        min-width: 200px; /* Ancho mínimo */
        position: relative;
        overflow: hidden;
        align-self: center; /* Alineación central */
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
        font-size: 2.8rem; /* Número grande pero proporcionado */
        font-weight: 800; /* Más bold */
        margin-bottom: 0.3rem;
        position: relative;
        z-index: 2;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .stats-label {
        font-size: 0.9rem; /* Texto proporcionado */
        opacity: 0.95;
        font-weight: 600; /* Más bold */
        position: relative;
        z-index: 2;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ===== TABLA CON ESPACIOS CORREGIDOS ===== */
    .table-section {
        background: white;
        margin: 0;
        padding: 1rem 2.5rem 0; /* Agregar padding lateral y quitar padding inferior */
    }

    .table-responsive {
        border-radius: var(--border-radius); /* Agregar border radius */
        overflow: hidden;
        box-shadow: var(--shadow-lg); /* Sombra más prominente */
        margin-bottom: 1.5rem; /* Espacio antes de paginación */
    }

    .table {
        margin: 0;
        font-size: 0.95rem;
    }

    .table th {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border: none;
        padding: 1.8rem 1.5rem; /* Menos padding vertical */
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
        padding: 1.8rem 1.5rem; /* Menos padding vertical */
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
        transition: var(--transition);
    }

    .table tbody tr {
        transition: var(--transition);
        border-left: 4px solid transparent;
    }

    .table tbody tr:hover {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.03), rgba(99, 102, 241, 0.03));
        transform: translateX(8px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border-left-color: var(--primary-color);
    }

    /* ===== BADGES SÚPER MODERNOS ===== */
    .badge {
        padding: 0.6rem 1.2rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: var(--shadow);
        border: none;
    }

    .badge.bg-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
    }

    .badge.bg-success {
        background: linear-gradient(135deg, var(--success-color), #059669) !important;
    }

    .badge.bg-info {
        background: linear-gradient(135deg, var(--info-color), #0891b2) !important;
    }

    .badge.bg-warning {
        background: linear-gradient(135deg, var(--warning-color), #d97706) !important;
        color: white !important;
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
        background: white; /* Fondo blanco en lugar de gradiente */
        padding: 1.5rem 2.5rem; /* Menos padding */
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 2px solid var(--border-color); /* Border más grueso */
        margin: 0 2.5rem; /* Margen lateral para alinear con tabla */
        border-radius: 0 0 var(--border-radius) var(--border-radius); /* Solo bordes inferiores redondeados */
        box-shadow: var(--shadow); /* Sombra sutil */
    }

    .pagination-info {
        color: #6b7280;
        font-weight: 600;
        font-size: 0.9rem; /* Texto más pequeño */
    }

    /* Estilos para los enlaces de paginación de Laravel */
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

    /* ===== MODALES SÚPER MEJORADOS ===== */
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
        animation: fadeIn 0.4s ease-out !important;
    }

    @keyframes fadeIn {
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
        animation: slideUp 0.4s ease-out !important;
    }

    @keyframes slideUp {
        from { 
            opacity: 0;
            transform: translateY(50px) scale(0.9);
        }
        to { 
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-content {
        border: none !important;
        border-radius: var(--border-radius) !important;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25) !important;
        overflow: hidden !important;
    }

    .modal-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
        color: white !important;
        border: none !important;
        padding: 2.5rem !important;
    }

    .modal-title {
        font-weight: 700 !important;
        font-size: 1.6rem !important;
        margin: 0 !important;
    }

    .btn-close {
        background: rgba(255, 255, 255, 0.2) !important;
        border-radius: 50% !important;
        padding: 1rem !important;
        opacity: 1 !important;
        width: 50px !important;
        height: 50px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .btn-close:hover {
        background: rgba(255, 255, 255, 0.3) !important;
        transform: scale(1.1) !important;
    }

    .modal-body {
        padding: 2.5rem !important;
        background: white !important;
    }

    .modal-footer {
        padding: 2rem 2.5rem !important;
        background: var(--light-color) !important;
        border-top: 1px solid var(--border-color) !important;
    }

    /* ===== RESPONSIVE CORREGIDO ===== */
    @media (max-width: 768px) {
        .controls-section {
            padding: 1.5rem; /* Menos padding en móvil */
        }

        .controls-row {
            flex-direction: column;
            align-items: stretch;
            gap: 1.2rem; /* Menos gap */
            margin-bottom: 1rem; /* Menos margen */
        }

        .search-section-solo {
            width: 100%; /* Ancho completo en móvil */
        }

        .btn-new-project {
            width: 100%;
            justify-content: center;
        }

        .table-section {
            padding: 1rem 1.5rem 0; /* Menos padding lateral */
        }

        .table th {
            padding: 1.2rem 0.8rem; /* Menos padding */
        }

        .table td {
            padding: 1.2rem 0.8rem; /* Menos padding */
        }

        .btn-group-sm {
            flex-direction: column;
            gap: 0.4rem;
        }

        .btn-group-sm .btn {
            width: 100%;
            border-radius: 8px;
            height: 35px; /* Más pequeño */
        }

        .pagination-section {
            margin: 0 1.5rem; /* Ajustar margen en móvil */
            padding: 1.2rem 1.5rem; /* Menos padding */
        }

        .pagination-info {
            font-size: 0.8rem; /* Texto más pequeño en móvil */
        }

        .stats-card {
            min-width: auto; /* Quitar ancho mínimo en móvil */
            width: 100%; /* Ancho completo en móvil */
            margin-top: 1rem; /* Espacio arriba en móvil */
        }

        .stats-number {
            font-size: 2.2rem; /* Número más pequeño en móvil */
        }

        .stats-label {
            font-size: 0.85rem; /* Texto más pequeño en móvil */
        }
    }

    /* ===== ANIMACIONES ADICIONALES ===== */
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .stats-card:hover {
        animation: pulse 2s infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .btn-new-project:hover {
        animation: float 1s ease-in-out infinite;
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