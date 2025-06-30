@extends('layouts.app')

@section('title', 'Proyectos de Innovación')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    .modal.show {
        display: block !important;
    }
    .modal-backdrop {
        opacity: 0.5;
    }
    .table th {
        background-color: #f8f9fa;
        border-top: none;
        font-weight: 600;
        font-size: 0.875rem;
        color: #495057;
    }
    .badge {
        font-size: 0.75rem;
    }
    .btn-group-sm > .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    .modal-xl {
        max-width: 1200px;
    }
    @media (max-width: 576px) {
        .modal-xl,
        .modal-lg {
            max-width: 95%;
            margin: 10px auto;
        }
    }

    /* ===== ESTILOS MEJORADOS PARA MODALES ===== */
    .livewire-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(5px);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideIn {
        from { 
            opacity: 0;
            transform: translateY(-50px) scale(0.95);
        }
        to { 
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-dialog {
        animation: slideIn 0.3s ease-out;
        max-width: 600px;
        width: 90%;
    }

    .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }

    /* Header mejorado con gradiente suave */
    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem 2rem;
        border-bottom: none;
        position: relative;
    }

    .modal-title {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        color: white !important;
    }

    .modal-title i {
        font-size: 1.3rem;
        margin-right: 0.75rem;
        opacity: 0.9;
    }

    /* Botón de cerrar mejorado */
    .btn-close-custom {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        background: rgba(255, 255, 255, 0.2) !important;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white !important;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .btn-close-custom:hover {
        background: rgba(255, 255, 255, 0.3) !important;
        transform: scale(1.1);
        color: white !important;
    }

    .btn-close-custom:active {
        transform: scale(0.95);
    }

    /* Body del modal */
    .modal-body {
        padding: 2rem;
        background: #f8fafc;
    }

    /* Alertas mejoradas */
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

    .alert-heading {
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
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 0.6; }
    }

    .development-text {
        color: #64748b;
        font-size: 1.1rem;
        font-weight: 500;
    }

    /* Footer mejorado */
    .modal-footer {
        background: white;
        border-top: 1px solid #e2e8f0;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
    }

    /* Botones mejorados */
    .btn-custom {
        padding: 0.75rem 2rem;
        border-radius: 10px;
        font-weight: 500;
        border: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-secondary-custom {
        background: #e2e8f0;
        color: #475569;
    }

    .btn-secondary-custom:hover {
        background: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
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

    /* Responsive */
    @media (max-width: 768px) {
        .modal-dialog {
            width: 95%;
            margin: 1rem;
        }
        
        .modal-header {
            padding: 1.25rem 1.5rem;
        }
        
        .btn-close-custom {
            top: 1.25rem;
            right: 1.25rem;
            width: 35px;
            height: 35px;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-footer {
            padding: 1.25rem 1.5rem;
            flex-direction: column;
        }
        
        .btn-custom {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
            <li class="breadcrumb-item">Innovación</li>
            <li class="breadcrumb-item active">Proyectos de Innovación</li>
        </ol>
    </nav>

    {{-- Header principal --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-1 text-primary">
                                <i class="fas fa-lightbulb me-2"></i>
                                Proyectos de Innovación
                            </h2>
                            <p class="text-muted mb-0">Gestión integral de proyectos en fase de innovación y desarrollo</p>
                        </div>
                        <div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('proyecto.registro') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-external-link-alt me-2"></i>
                                    Registro Público
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Componente Livewire --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    @livewire('proyectos-innovacion')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 para notificaciones elegantes -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Configuración global de SweetAlert2
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    // Manejo de modales para mejor UX
    document.addEventListener('livewire:init', () => {
        // Cerrar modales con la tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                // Verificar si hay algún modal abierto
                if (document.querySelector('.livewire-modal-overlay')) {
                    // Buscar el botón de cerrar y hacer click
                    const closeBtn = document.querySelector('.btn-close-custom');
                    if (closeBtn) {
                        closeBtn.click();
                    }
                }
            }
        });

        // Prevenir cierre accidental al hacer click fuera del modal
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('livewire-modal-overlay')) {
                e.preventDefault();
                // Opcional: mostrar confirmación para cerrar
            }
        });
    });

    // Funciones auxiliares para mejorar la UX
    function confirmarEliminacion(proyectoId, titulo) {
        Swal.fire({
            title: '¿Eliminar proyecto?',
            html: `¿Estás seguro de que quieres eliminar el proyecto:<br><strong>${titulo}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('eliminar-proyecto', { proyectoId: proyectoId });
            }
        });
    }

    // Auto-focus en campos de búsqueda
    document.addEventListener('DOMContentLoaded', function() {
        // Focus automático en el campo de búsqueda al cargar la página
        const searchInput = document.querySelector('input[wire\\:model\\.live*="search"]');
        if (searchInput) {
            setTimeout(() => {
                searchInput.focus();
            }, 500);
        }
    });

    // Atajos de teclado para mejor productividad
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K para enfocar búsqueda
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.querySelector('input[wire\\:model\\.live*="search"]');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }
        
        // Ctrl/Cmd + N para nuevo proyecto
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            const crearBtn = document.querySelector('[wire\\:click="abrirModalCrear"]');
            if (crearBtn) {
                crearBtn.click();
            }
        }
    });

    // Tooltips de Bootstrap si están disponibles
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });
</script>
@endpush