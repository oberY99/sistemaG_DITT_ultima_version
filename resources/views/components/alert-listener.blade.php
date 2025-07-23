@push('scripts')
    {{-- SweetAlert2 CDN global (solo se carga una vez si ya está en el layout) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Listener global para mostrar alertas Livewire personalizadas
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Livewire !== 'undefined') {
                Livewire.on('mostrar-alerta', function(data) {
                    // Soporta ambos formatos: data como objeto o array
                    let evento = Array.isArray(data) ? data[0] : data;
                    const config = {
                        success: {
                            icon: 'success',
                            title: '¡Éxito!',
                            background: 'linear-gradient(135deg, #10b981, #059669)',
                            color: 'white'
                        },
                        error: {
                            icon: 'error',
                            title: 'Error',
                            background: 'linear-gradient(135deg, #ef4444, #dc2626)',
                            color: 'white'
                        },
                        info: {
                            icon: 'info',
                            title: 'Información',
                            background: 'linear-gradient(135deg, #06b6d4, #0891b2)',
                            color: 'white'
                        },
                        warning: {
                            icon: 'warning',
                            title: 'Advertencia',
                            background: 'linear-gradient(135deg, #f59e0b, #d97706)',
                            color: 'white'
                        }
                    };
                    const eventConfig = config[evento.tipo] || config.info;
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: eventConfig.icon,
                            title: eventConfig.title,
                            text: evento.mensaje,
                            toast: true,
                            position: 'top-end',
                            timer: 4000,
                            showConfirmButton: false,
                            timerProgressBar: true,
                            background: eventConfig.background,
                            color: eventConfig.color,
                            customClass: {
                                popup: 'border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.2);',
                                title: 'font-weight: 700;',
                                timerProgressBar: 'background: rgba(255,255,255,0.3);'
                            }
                        });
                    }
                });
            }
            // Animaciones para fallback si se requiere
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOutRight {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
@endpush
