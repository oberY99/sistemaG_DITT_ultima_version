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
                if (document.querySelector('.modal.show')) {
                    Livewire.dispatch('cerrar-todos-modales');
                }
            }
        });

        // Prevenir cierre accidental al hacer click fuera del modal
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal') && e.target.classList.contains('show')) {
                e.preventDefault();
                // Opcional: mostrar confirmación para cerrar
                // Swal.fire({
                //     title: '¿Cerrar modal?',
                //     text: '¿Estás seguro de que quieres cerrar este formulario?',
                //     icon: 'question',
                //     showCancelButton: true,
                //     confirmButtonText: 'Sí, cerrar',
                //     cancelButtonText: 'Cancelar'
                // }).then((result) => {
                //     if (result.isConfirmed) {
                //         Livewire.dispatch('cerrar-todos-modales');
                //     }
                // });
            }
        });

        // Loading states mejorados
        Livewire.hook('morph.updating', () => {
            // Opcional: mostrar loading global
        });

        Livewire.hook('morph.updated', () => {
            // Opcional: ocultar loading global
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