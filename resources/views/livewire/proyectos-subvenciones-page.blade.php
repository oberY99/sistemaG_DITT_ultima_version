@extends('layouts.app')

@section('title', 'Gestión de Subvenciones')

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
    
    /* ===== ESTILOS ESPECÍFICOS PARA SUBVENCIONES ===== */
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .stats-number {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stats-label {
        font-size: 0.9rem;
        opacity: 0.9;
        font-weight: 500;
    }

    .subvencion-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        margin-bottom: 1rem;
    }

    .subvencion-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .estado-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.8rem;
    }

    .estado-pendiente { background: #fef3c7; color: #92400e; }
    .estado-evaluacion { background: #dbeafe; color: #1e40af; }
    .estado-aprobada { background: #d1fae5; color: #065f46; }
    .estado-rechazada { background: #fee2e2; color: #991b1b; }
    .estado-cancelada { background: #f3f4f6; color: #374151; }
    .estado-ejecucion { background: #e0e7ff; color: #3730a3; }
    .estado-finalizada { background: #f0fdf4; color: #14532d; }
    .estado-activo { background: #d1fae5; color: #065f46; }

    .monto-highlight {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
    }

    .entidad-badge {
        background: #f1f5f9;
        color: #475569;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .filters-section {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e2e8f0;
    }

    @media (max-width: 576px) {
        .modal-xl,
        .modal-lg {
            max-width: 95%;
            margin: 10px auto;
        }
        .stats-card {
            margin-bottom: 1rem;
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

    .modal-header.bg-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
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

    .btn-danger-custom {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .btn-danger-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }

    /* Información detallada */
    .detail-section {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        border-left: 4px solid #667eea;
        margin-bottom: 1rem;
    }

    .detail-section .detail-icon {
        color: #667eea;
        font-size: 1.5rem;
        margin-right: 1rem;
    }

    .detail-section h6 {
        color: #475569;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .detail-section strong {
        color: #1e293b;
        font-size: 1.1rem;
    }

    /* Formularios mejorados */
    .form-floating > label {
        color: #6b7280;
        font-weight: 500;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
        
        .stats-card {
            text-align: center;
        }
        
        .stats-number {
            font-size: 2rem;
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
            <li class="breadcrumb-item active">Gestión de Subvenciones</li>
        </ol>
    </nav>

    {{-- Header principal --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3 mb-md-0">
                            <h2 class="mb-1 text-primary">
                                <i class="fas fa-hand-holding-usd me-2"></i>
                                Gestión de Subvenciones
                            </h2>
                            <p class="text-muted mb-0">Administra las subvenciones y financiación de proyectos de innovación</p>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('proyectos.innovacion') }}" class="btn btn-outline-primary">
                                <i class="fas fa-lightbulb me-2"></i>
                                Proyectos de Innovación
                            </a>
                            <button class="btn btn-success" onclick="exportarDatos()">
                                <i class="fas fa-download me-2"></i>
                                Exportar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Estadísticas rápidas --}}
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card">
                <div class="stats-number" id="total-subvenciones">0</div>
                <div class="stats-label">Total Subvenciones</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="stats-number" id="subvenciones-aprobadas">0</div>
                <div class="stats-label">Aprobadas</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <div class="stats-number" id="monto-total">S/. 0</div>
                <div class="stats-label">Monto Total</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                <div class="stats-number" id="subvenciones-activas">0</div>
                <div class="stats-label">En Proceso</div>
            </div>
        </div>
    </div>

    {{-- Componente Livewire --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    @livewire('proyectos-subvenciones')
                </div>
            </div>
        </div>
    </div>

    {{-- Información adicional --}}
    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-primary">
                        <i class="fas fa-info-circle me-2"></i>
                        Información sobre Subvenciones
                    </h5>
                    <p class="card-text text-muted">
                        Las subvenciones son instrumentos de financiación que apoyan el desarrollo de proyectos de innovación, 
                        investigación y transferencia tecnológica en nuestra institución.
                    </p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Seguimiento en tiempo real del estado</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Control de montos y fechas</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Gestión de documentación</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Reportes automáticos</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-primary">
                        <i class="fas fa-chart-line me-2"></i>
                        Estados de Subvenciones
                    </h5>
                    <p class="card-text text-muted">
                        Conoce los diferentes estados por los que puede pasar una subvención:
                    </p>
                    <div class="row">
                        <div class="col-6">
                            <span class="estado-badge estado-pendiente d-inline-block mb-2">Pendiente</span><br>
                            <span class="estado-badge estado-evaluacion d-inline-block mb-2">En Evaluación</span><br>
                            <span class="estado-badge estado-aprobada d-inline-block mb-2">Aprobada</span><br>
                            <span class="estado-badge estado-ejecucion d-inline-block mb-2">En Ejecución</span>
                        </div>
                        <div class="col-6">
                            <span class="estado-badge estado-finalizada d-inline-block mb-2">Finalizada</span><br>
                            <span class="estado-badge estado-rechazada d-inline-block mb-2">Rechazada</span><br>
                            <span class="estado-badge estado-cancelada d-inline-block mb-2">Cancelada</span><br>
                        </div>
                    </div>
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

        // Actualizar estadísticas cuando se carga la página
        updateEstadisticas();
    });

    // Funciones auxiliares para mejorar la UX
    function confirmarEliminacionSubvencion(subvencionId, nombre) {
        Swal.fire({
            title: '¿Eliminar subvención?',
            html: `¿Estás seguro de que quieres eliminar la subvención:<br><strong>${nombre}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('eliminar-subvencion', { subvencionId: subvencionId });
            }
        });
    }

    // Función para exportar datos
    function exportarDatos() {
        Swal.fire({
            title: 'Exportar Datos',
            text: 'Selecciona el formato de exportación:',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-file-excel"></i> Excel',
            cancelButtonText: '<i class="fas fa-file-pdf"></i> PDF',
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#ef4444',
            reverseButtons: true,
            showDenyButton: true,
            denyButtonText: 'Cancelar',
            denyButtonColor: '#6b7280'
        }).then((result) => {
            if (result.isConfirmed) {
                // Exportar a Excel
                Livewire.dispatch('exportar-excel');
                Toast.fire({
                    icon: 'info',
                    title: 'Preparando archivo Excel...'
                });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                // Exportar a PDF
                Livewire.dispatch('exportar-pdf');
                Toast.fire({
                    icon: 'info',
                    title: 'Generando archivo PDF...'
                });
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
        
        // Actualizar estadísticas
        updateEstadisticas();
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
        
        // Ctrl/Cmd + N para nueva subvención
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            const crearBtn = document.querySelector('[wire\\:click="abrirModalCrear"]');
            if (crearBtn) {
                crearBtn.click();
            }
        }
        
        // Ctrl/Cmd + E para exportar
        if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
            e.preventDefault();
            exportarDatos();
        }
    });

    // Función para actualizar estadísticas (simular datos dinámicos)
    function updateEstadisticas() {
        // Aquí podrías hacer una llamada AJAX para obtener estadísticas reales
        // Por ahora simularemos algunos datos
        setTimeout(() => {
            document.getElementById('total-subvenciones').textContent = Math.floor(Math.random() * 50) + 10;
            document.getElementById('subvenciones-aprobadas').textContent = Math.floor(Math.random() * 20) + 5;
            document.getElementById('monto-total').textContent = 'S/. ' + (Math.floor(Math.random() * 500000) + 100000).toLocaleString();
            document.getElementById('subvenciones-activas').textContent = Math.floor(Math.random() * 15) + 3;
        }, 1000);
    }

    // Escuchar eventos de Livewire para actualizar estadísticas
    document.addEventListener('livewire:init', () => {
        Livewire.on('subvencion-actualizada', () => {
            updateEstadisticas();
            Toast.fire({
                icon: 'success',
                title: 'Datos actualizados correctamente'
            });
        });
        
        Livewire.on('mostrar-alerta', (event) => {
            const data = event[0];
            Toast.fire({
                icon: data.tipo,
                title: data.mensaje
            });
        });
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

    // Animaciones suaves para las tarjetas de estadísticas
    document.addEventListener('DOMContentLoaded', function() {
        const statsCards = document.querySelectorAll('.stats-card');
        statsCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endpush