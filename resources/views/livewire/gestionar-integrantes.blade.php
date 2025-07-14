<div class="gestionar-integrantes">
    <!-- Formulario para agregar nuevo integrante -->
    <form wire:submit.prevent="agregarIntegrante" class="mb-4 border rounded bg-white shadow-sm">
        <div class="card-header bg-light py-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
            <h4 class="m-0 me-3 mb-2 mb-md-0">Agregar Nuevo Integrante</h4>
            <div class="d-flex align-items-center">
                <div class="input-group" style="width: 250px;">
                    <input type="text" id="dni-input-top" class="form-control border-start-0"
                        wire:model.debounce.500ms="nuevoIntegrante.dni" 
                        maxlength="8" 
                        placeholder="Ingrese 8 dígitos"
                        @if($dniEncontrado) disabled @endif>
                    <button class="btn btn-primary px-3" 
                            type="button" 
                            wire:click="buscarDni" 
                            title="Buscar persona por DNI"
                            @if($dniEncontrado) disabled @endif>
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body p-4">
            @if($errors->has('nuevoIntegrante.dni'))
                <div class="alert alert-danger py-2 mb-3">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ $errors->first('nuevoIntegrante.dni') }}
                </div>
            @endif

            @if($dniEncontrado || $dniYaAgregado)
            <div class="row gx-4 gy-3">
                <div class="col-md-4">
                    <label for="nombre-input" class="form-label fw-bold">Nombre <span class="text-danger">*</span></label>
                    <input type="text" 
                           id="nombre-input" 
                           class="form-control @if($errors->has('nuevoIntegrante.nombre')) is-invalid @endif" 
                           wire:model="nuevoIntegrante.nombre" 
                           @if($dniEncontrado) readonly @endif
                           placeholder="Nombre completo">
                    @if($errors->has('nuevoIntegrante.nombre'))
                        <div class="invalid-feedback d-block">{{ $errors->first('nuevoIntegrante.nombre') }}</div>
                    @endif
                </div>

                <div class="col-md-4">
                    <label for="correo-input" class="form-label fw-bold">Correo <span class="text-danger">*</span></label>
                    <input type="email" 
                           id="correo-input" 
                           class="form-control @if($errors->has('nuevoIntegrante.correo')) is-invalid @endif" 
                           wire:model="nuevoIntegrante.correo" 
                           @if($dniEncontrado) readonly @endif
                           placeholder="ejemplo@dominio.com">
                    @if($errors->has('nuevoIntegrante.correo'))
                        <div class="invalid-feedback d-block">{{ $errors->first('nuevoIntegrante.correo') }}</div>
                    @endif
                </div>

                <div class="col-md-4">
                    <label for="rol-select" class="form-label fw-bold">Rol <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <select id="rol-select"
                            class="form-select py-2 px-2 shadow-sm @if($errors->has('nuevoIntegrante.rol')) is-invalid @endif"
                            wire:model.defer="nuevoIntegrante.rol"
                            style="appearance: none; -webkit-appearance: none;">
                            @foreach($roles as $key => $rol)
                                <option value="{{ $key }}" @if($key === 'Estudiante') selected @endif>{{ $rol }}</option>
                            @endforeach
                        </select>
                        <span class="position-absolute end-0 top-50 translate-middle-y pe-3 text-secondary" style="pointer-events:none;">
                            <i class="fas fa-chevron-down"></i>
                        </span>
                        @if($errors->has('nuevoIntegrante.rol'))
                            <div class="invalid-feedback d-block">{{ $errors->first('nuevoIntegrante.rol') }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-success px-4" @if($dniYaAgregado) disabled @endif>
                    <i class="fas fa-user-plus me-2"></i> Agregar Integrante
                </button>
            </div>
            @endif

            @if($dniBuscado)
                @if($dniYaAgregado)
                    <div class="alert alert-danger d-flex align-items-center py-2 mt-3 mb-0">
                        <i class="fas fa-ban me-2"></i>
                        <div><strong>Ya existe un integrante con el DNI {{ $dniBuscado }}.</strong></div>
                    </div>
                @elseif($dniEncontrado)
                    <div class="alert alert-success d-flex align-items-center py-2 mt-3 mb-0">
                        <i class="fas fa-check-circle me-2"></i>
                        <div><strong>Persona encontrada: {{ $nuevoIntegrante['nombre'] }}.</strong> Puede agregarla a la lista.</div>
                    </div>
                @else
                    <div class="alert alert-warning d-flex align-items-center py-2 mt-3 mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div><strong>DNI no encontrado.</strong> Por favor, complete los datos manualmente para agregarlo.</div>
                    </div>
                @endif
            @endif
        </div> <!-- cierre de card-body -->
    </form>

    <!-- Lista de integrantes agregados -->
    <div class="mt-4">
        <h4 class="mb-3">Integrantes del Proyecto</h4>

        @if(count($integrantes) > 0)
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Integrantes Registrados</span>
                    <span class="badge bg-primary">{{ count($integrantes) }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 100px;">DNI</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th class="text-center" style="width: 120px;">Rol</th>
                                <th class="text-center" style="width: 50px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($integrantes as $index => $integrante)
                                <tr>
                                    <td class="text-center fw-bold">{{ $integrante['dni'] }}</td>
                                    <td>{{ $integrante['nombre'] }}</td>
                                    <td>
                                        <a href="mailto:{{ $integrante['correo'] }}" class="text-decoration-none">
                                            <i class="fas fa-envelope text-muted me-1 small"></i>{{ $integrante['correo'] }}
                                        </a>
                                    </td>
                                    <td class="text-center align-middle p-1">
                                        @php
                                            $rolCompleto = $integrante['rol'];
                                            $rolAbreviado = $rolCompleto;
                                            $claseBadge = 'bg-secondary';

                                            switch ($rolCompleto) {
                                                case 'Investigador Principal':
                                                    $rolAbreviado = 'Inv. P.';
                                                    $claseBadge = 'bg-primary';
                                                    break;
                                                case 'Responsable Técnico':
                                                    $rolAbreviado = 'Resp. T.';
                                                    $claseBadge = 'bg-success';
                                                    break;
                                                case 'Estudiante':
                                                    $rolAbreviado = 'Estud.';
                                                    break;
                                                case 'Docente':
                                                    $rolAbreviado = 'Doc.';
                                                    $claseBadge = 'bg-info';
                                                    break;
                                                case 'Investigador':
                                                    $rolAbreviado = 'Inv.';
                                                    $claseBadge = 'bg-primary';
                                                    break;
                                                case 'Externo':
                                                    $rolAbreviado = 'Ext.';
                                                    $claseBadge = 'bg-warning text-dark';
                                                    break;
                                            }
                                        @endphp
                                        <span class="badge {{ $claseBadge }} fw-normal" title="{{ $rolCompleto }}">{{ $rolAbreviado }}</span>
                                    </td>
                                    <td class="text-center align-middle p-1">
                                        <button class="btn btn-danger btn-sm d-flex align-items-center justify-content-center" 
                                                style="width: 32px; height: 32px; padding: 0;" 
                                                wire:click="eliminarIntegrante({{ $index }})" 
                                                title="Eliminar integrante">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                No hay integrantes registrados. Utilice el formulario superior para agregar integrantes al proyecto.
            </div>
        @endif
    </div>

    <!-- Botón para guardar los cambios -->
    <div class="d-flex justify-content-end mt-4">
        <button type="button" class="btn btn-primary" wire:click="guardar">
            <i class="fas fa-save me-2"></i> Guardar Cambios
        </button>
    </div>
</div>

@push('scripts')
<script>
    // Escuchar el evento para reiniciar el formulario
    document.addEventListener('livewire:initialized', () => {
        @this.on('integranteAgregado', () => {
            // Desplazarse al inicio del formulario
            const form = document.querySelector('.gestionar-integrantes');
            if (form) {
                form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
@endpush
