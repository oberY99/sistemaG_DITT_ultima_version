{{-- resources/views/inicio.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Principal - Sistema DITT')

@section('content')
{{-- Header único y limpio del dashboard --}}

@livewire('dashboard-gerencial')

<style>
/* Estilos específicos para hover effects en las tarjetas de acción */
.action-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15) !important;
}

/* Animación para las tarjetas de estadísticas */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
}

/* Efectos hover para botones */
button:hover, .btn:hover {
    transform: translateY(-1px);
}

/* Responsivo para móviles */
@media (max-width: 768px) {
    .card-body {
        padding: 15px !important;
    }

    table {
        font-size: 12px;
    }

    th, td {
        padding: 8px !important;
    }

    .container-fluid {
        padding: 10px !important;
    }
}

/* Animaciones suaves */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.6s ease-out;
}
</style>

@push('scripts')
<script>
// Inicialización del dashboard
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Dashboard Principal cargado correctamente - IDs corregidos');

    // Animaciones de entrada para las tarjetas
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });

    // Efectos hover mejorados
    const actionCards = document.querySelectorAll('.action-card');
    actionCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 15px 35px rgba(0,0,0,0.1)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
});
</script>
@endpush
@endsection
