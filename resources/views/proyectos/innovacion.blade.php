@extends('layouts.app')

@section('title', 'Proyectos de Innovación')

@push('styles')
<style>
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
    
    .livewire-modal-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background-color: rgba(0,0,0,0.5) !important;
        z-index: 1055 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        overflow-y: auto !important;
        padding: 20px !important;
    }
    
    .livewire-modal-overlay .modal-dialog {
        margin: 0 !important;
        max-height: 90vh !important;
        overflow-y: auto !important;
        width: 100% !important;
        max-width: 800px !important;
    }
</style>
@endpush

@section('content')
{{-- SIN HEADERS DUPLICADOS - Solo el componente Livewire --}}
@livewire('proyectos-innovacion')
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Proyectos de Innovación cargados');
    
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
                showConfirmButton: false
            });
        });
    }
});
</script>
@endpush