@extends('layouts.app')

@section('title', 'Nuevo Spin-off')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}">Spin-offs</a>
                    </li>
                    <li class="breadcrumb-item active">Nuevo Spin-off</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus text-primary"></i>
                Nuevo Spin-off
            </h1>
        </div>
        <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Formulario -->
    <form action="{{ route('transferencia.tecnologica.spin_offs.store') }}" method="POST" id="formSpinOff">
        @csrf
        
        <div class="row">
            <!-- Información Principal -->
            <div class="col-lg-8">
                <!-- Información de la Empresa -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Información de la Empresa</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="nombre_empresa" class="form-label">Nombre de la Empresa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nombre_empresa') is-invalid @enderror" 
                                       id="nombre_empresa" name="nombre_empresa" value="{{ old('nombre_empresa') }}" 
                                       required maxlength="255">
                                @error('nombre_empresa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="ruc" class="form-label">RUC</label>
                                <input type="text" class="form-control @error('ruc') is-invalid @enderror" 
                                       id="ruc" name="ruc" value="{{ old('ruc') }}" maxlength="11" 
                                       pattern="[0-9]{11}" placeholder="20123456789">
                                <small class="form-text text-muted">Solo números, 11 dígitos</small>
                                @error('ruc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="razon_social" class="form-label">Razón Social</label>
                            <input type="text" class="form-control @error('razon_social') is-invalid @enderror" 
                                   id="razon_social" name="razon_social" value="{{ old('razon_social') }}" maxlength="255">
                            @error('razon_social')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="descripcion_negocio" class="form-label">Descripción del Negocio <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('descripcion_negocio') is-invalid @enderror" 
                                      id="descripcion_negocio" name="descripcion_negocio" rows="4" required>{{ old('descripcion_negocio') }}</textarea>
                            @error('descripcion_negocio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sector_economico" class="form-label">Sector Económico</label>
                                <select class="form-control @error('sector_economico') is-invalid @enderror" 
                                        id="sector_economico" name="sector_economico">
                                    <option value="">Seleccione un sector</option>
                                    <option value="tecnologia" {{ old('sector_economico') == 'tecnologia' ? 'selected' : '' }}>Tecnología</option>
                                    <option value="biotecnologia" {{ old('sector_economico') == 'biotecnologia' ? 'selected' : '' }}>Biotecnología</option>
                                    <option value="energia" {{ old('sector_economico') == 'energia' ? 'selected' : '' }}>Energía</option>
                                    <option value="salud" {{ old('sector_economico') == 'salud' ? 'selected' : '' }}>Salud</option>
                                    <option value="agricultura" {{ old('sector_economico') == 'agricultura' ? 'selected' : '' }}>Agricultura</option>
                                    <option value="manufactura" {{ old('sector_economico') == 'manufactura' ? 'selected' : '' }}>Manufactura</option>
                                    <option value="servicios" {{ old('sector_economico') == 'servicios' ? 'selected' : '' }}>Servicios</option>
                                    <option value="otro" {{ old('sector_economico') == 'otro' ? 'selected' : '' }}>Otro</option>
                                </select>
                                @error('sector_economico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fecha_constitucion" class="form-label">Fecha de Constitución</label>
                                <input type="date" class="form-control @error('fecha_constitucion') is-invalid @enderror" 
                                       id="fecha_constitucion" name="fecha_constitucion" value="{{ old('fecha_constitucion') }}">
                                @error('fecha_constitucion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                      id="direccion" name="direccion" rows="2">{{ old('direccion') }}</textarea>
                            @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                       id="telefono" name="telefono" value="{{ old('telefono') }}" maxlength="20">
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" maxlength="255">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="sitio_web" class="form-label">Sitio Web</label>
                            <input type="url" class="form-control @error('sitio_web') is-invalid @enderror" 
                                   id="sitio_web" name="sitio_web" value="{{ old('sitio_web') }}" 
                                   placeholder="https://www.ejemplo.com">
                            @error('sitio_web')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Información Financiera -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Información Financiera</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="capital_inicial" class="form-label">Capital Inicial</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">S/</span>
                                    </div>
                                    <input type="number" class="form-control @error('capital_inicial') is-invalid @enderror" 
                                           id="capital_inicial" name="capital_inicial" value="{{ old('capital_inicial') }}" 
                                           step="0.01" min="0">
                                </div>
                                @error('capital_inicial')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="facturacion_anual" class="form-label">Facturación Anual</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">S/</span>
                                    </div>
                                    <input type="number" class="form-control @error('facturacion_anual') is-invalid @enderror" 
                                           id="facturacion_anual" name="facturacion_anual" value="{{ old('facturacion_anual') }}" 
                                           step="0.01" min="0">
                                </div>
                                @error('facturacion_anual')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="empleos_generados" class="form-label">Empleos Generados</label>
                                <input type="number" class="form-control @error('empleos_generados') is-invalid @enderror" 
                                       id="empleos_generados" name="empleos_generados" value="{{ old('empleos_generados', 0) }}" 
                                       min="0">
                                @error('empleos_generados')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="inversion_recibida" class="form-label">Inversión Recibida</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">S/</span>
                                    </div>
                                    <input type="number" class="form-control @error('inversion_recibida') is-invalid @enderror" 
                                           id="inversion_recibida" name="inversion_recibida" value="{{ old('inversion_recibida') }}" 
                                           step="0.01" min="0">
                                </div>
                                @error('inversion_recibida')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información Técnica -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Información Técnica</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="tecnologia_base" class="form-label">Tecnología Base</label>
                            <textarea class="form-control @error('tecnologia_base') is-invalid @enderror" 
                                      id="tecnologia_base" name="tecnologia_base" rows="3">{{ old('tecnologia_base') }}</textarea>
                            @error('tecnologia_base')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="productos_servicios" class="form-label">Productos/Servicios</label>
                            <textarea class="form-control @error('productos_servicios') is-invalid @enderror" 
                                      id="productos_servicios" name="productos_servicios" rows="3">{{ old('productos_servicios') }}</textarea>
                            @error('productos_servicios')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="mercado_objetivo" class="form-label">Mercado Objetivo</label>
                            <textarea class="form-control @error('mercado_objetivo') is-invalid @enderror" 
                                      id="mercado_objetivo" name="mercado_objetivo" rows="3">{{ old('mercado_objetivo') }}</textarea>
                            @error('mercado_objetivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información Lateral -->
            <div class="col-lg-4">
                <!-- Estado y Desarrollo -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Estado y Desarrollo</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="estado_desarrollo" class="form-label">Estado de Desarrollo <span class="text-danger">*</span></label>
                            <select class="form-control @error('estado_desarrollo') is-invalid @enderror" 
                                    id="estado_desarrollo" name="estado_desarrollo" required>
                                <option value="">Seleccione un estado</option>
                                <option value="idea" {{ old('estado_desarrollo') == 'idea' ? 'selected' : '' }}>Idea</option>
                                <option value="prototipo" {{ old('estado_desarrollo') == 'prototipo' ? 'selected' : '' }}>Prototipo</option>
                                <option value="validacion" {{ old('estado_desarrollo') == 'validacion' ? 'selected' : '' }}>Validación</option>
                                <option value="constitucion" {{ old('estado_desarrollo') == 'constitucion' ? 'selected' : '' }}>Constitución</option>
                                <option value="operacion" {{ old('estado_desarrollo') == 'operacion' ? 'selected' : '' }}>Operación</option>
                                <option value="escalamiento" {{ old('estado_desarrollo') == 'escalamiento' ? 'selected' : '' }}>Escalamiento</option>
                                <option value="consolidado" {{ old('estado_desarrollo') == 'consolidado' ? 'selected' : '' }}>Consolidado</option>
                            </select>
                            @error('estado_desarrollo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="fecha_inicio" class="form-label">Fecha de Inicio <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                   id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio') }}" required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Asignaciones -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Asignaciones</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nombre_lider_emprendedor" class="form-label">Emprendedor Líder <span class="text-danger">*</span></label>
                            <input type="text" 
                                   id="nombre_lider_emprendedor" 
                                   class="form-control @error('id_lider_emprendedor') is-invalid @enderror" 
                                   value="Seleccione una transferencia primero" 
                                   readonly>
                            <input type="hidden" 
                                   name="id_lider_emprendedor" 
                                   id="id_lider_emprendedor" 
                                   value="{{ old('id_lider_emprendedor') }}">
                            @error('id_lider_emprendedor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="id_escuela" class="form-label">Escuela</label>
                            <select class="form-control @error('id_escuela') is-invalid @enderror" 
                                    id="id_escuela" name="id_escuela">
                                <option value="">Seleccione una escuela</option>
                                @foreach($escuelas as $escuela)
                                    <option value="{{ $escuela->id_escuela }}" {{ old('id_escuela') == $escuela->id_escuela ? 'selected' : '' }}>
                                        {{ $escuela->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_escuela')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="id_transferencia_tecnologica" class="form-label">Transferencia Tecnológica Relacionada <span class="text-danger">*</span></label>
                            <select class="form-control @error('id_transferencia') is-invalid @enderror" 
                                    id="id_transferencia_tecnologica" name="id_transferencia" required>
                                <option value="">Seleccione una transferencia</option>
                                @foreach($transferencias as $transferencia)
                                    <option value="{{ $transferencia->id }}" {{ old('id_transferencia') == $transferencia->id ? 'selected' : '' }}>
                                        {{ $transferencia->titulo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_transferencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="card shadow">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save"></i> Crear Spin-off
                        </button>
                        <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="btn btn-secondary btn-block mt-2">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación de RUC y otros campos que ya tenías...
    const rucInput = document.getElementById('ruc');
    if (rucInput) {
        rucInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 11);
        });
    }
    const nombreEmpresa = document.getElementById('nombre_empresa');
    const razonSocial = document.getElementById('razon_social');
    if (nombreEmpresa && razonSocial) {
        nombreEmpresa.addEventListener('blur', function() {
            if (!razonSocial.value.trim() && this.value.trim()) {
                razonSocial.value = this.value.trim() + ' S.A.C.';
            }
        });
    }
    const form = document.getElementById('formSpinOff');
    form.addEventListener('submit', function(e) {
        const fechaInicio = new Date(document.getElementById('fecha_inicio').value);
        const fechaConstitucion = document.getElementById('fecha_constitucion').value;
        if (fechaConstitucion) {
            const fechaConst = new Date(fechaConstitucion);
            if (fechaConst < fechaInicio) {
                e.preventDefault();
                Swal.fire({
                    title: 'Error de validación',
                    text: 'La fecha de constitución no puede ser anterior a la fecha de inicio.',
                    icon: 'error'
                });
                return false;
            }
        }
    });

    // --- LÓGICA DE AUTOCOMPLETADO DEL LÍDER ---
    const transferenciaSelect = document.getElementById('id_transferencia_tecnologica');
    const nombreLiderInput = document.getElementById('nombre_lider_emprendedor');
    const idLiderInput = document.getElementById('id_lider_emprendedor');

    function cargarResponsableTransferencia(transferenciaId) {
        // Si no hay ID, limpiar y salir
        if (!transferenciaId) {
            nombreLiderInput.value = 'Seleccione una transferencia primero';
            idLiderInput.value = '';
            return;
        }

        // Construir la URL de forma segura y llamar a la API
        const url = `/api/transferencia-tecnologica/${transferenciaId}/responsable`;
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la respuesta de la red. Código: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.responsable) {
                    // Actualizar el nombre visible y el ID oculto
                    nombreLiderInput.value = data.responsable.nombre_completo;
                    idLiderInput.value = data.responsable.id_persona;
                } else {
                    nombreLiderInput.value = 'Responsable no encontrado';
                    idLiderInput.value = '';
                }
            })
            .catch(error => {
                console.error('Error al cargar el responsable:', error);
                nombreLiderInput.value = 'Error al cargar datos';
                idLiderInput.value = '';
            });
    }

    // Escuchar el evento 'change' en el selector de transferencias
    transferenciaSelect.addEventListener('change', function() {
        cargarResponsableTransferencia(this.value);
    });

    // Cargar el responsable si ya hay una transferencia seleccionada al cargar la página 
    // (útil cuando hay un error de validación y la página se recarga con datos)
    if (transferenciaSelect.value) {
        cargarResponsableTransferencia(transferenciaSelect.value);
    }
});
</script>
@endpush
@endsection
