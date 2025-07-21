<div x-data="{ 
    showModal: false,
    confirmarEliminacion: false,
    estudianteIdAEliminar: null
 }"
 @mostrar-alerta-confirmacion.window="
    confirmarEliminacion = true;
    estudianteIdAEliminar = $event.detail;
    Swal.fire({
        title: '¿Estás seguro?',
        text: '¡El estado del estudiante será modificado!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: 'var(--primary-color, #3085d6)',
        cancelButtonColor: 'var(--danger-color, #d33)',
        confirmButtonText: 'Sí, modificar!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            @this.dispatch('cambiarEstadoEstudiante', { estudianteId: estudianteIdAEliminar })
        }
    });
 "
 @modal-opened.window="showModal = true"
 @modal-closed.window="showModal = false">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-user-graduate me-2" style="color: var(--primary-color);"></i>
                        Gestión de Estudiantes
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('personas.listado') }}">Personas</a></li>
                        <li class="breadcrumb-item active">Estudiantes</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card card-modern">
                <div class="card-header card-header-modern">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title-modern">
                            <i class="fas fa-users-cog me-2"></i>
                            Listado de Estudiantes
                        </h5>
                        <button class="btn btn-new-modern" wire:click="solicitarCreacion">
                            <i class="fas fa-user-plus me-2"></i>Nuevo Estudiante
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="controls-section-modern">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input wire:model.live.debounce.300ms="busqueda" type="text" class="form-modern" 
                                           placeholder="🔍 Buscar por nombre, documento, correo o código...">
                                    @if($busqueda)
                                        <button class="btn-clear" wire:click="limpiarBusqueda" type="button"><i class="fas fa-times"></i></button>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select wire:model.live="filtroActivo" class="form-modern">
                                    <option value="">📊 Todos los estados</option>
                                    <option value="1">✅ Activos</option>
                                    <option value="0">❌ Inactivos</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-center justify-content-end">
                                <span class="badge-total-modern">Total: {{ $estudiantes->total() }}</span>
                            </div>
                        </div>
                    </div>

                    @include('livewire.estudiantes-tabla')

                    <div class="pagination-section-modern">
                        {{ $estudiantes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para el Wizard -->
    <div class="modal-backdrop" x-show="showModal" x-cloak></div>
    <div class="modal-dialog-centered" x-show="showModal" x-cloak>
        <div class="modal-content modal-xl">
            @livewire('wizard-estudiante')
        </div>
    </div>
</div>
