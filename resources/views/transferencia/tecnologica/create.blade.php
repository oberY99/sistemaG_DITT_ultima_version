@extends('layouts.app')

@section('title', 'Nueva Transferencia Tecnológica')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('transferencia.tecnologica.index') }}">Transferencia Tecnológica</a>
                    </li>
                    <li class="breadcrumb-item active">Nueva Transferencia</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus text-primary"></i>
                Nueva Transferencia Tecnológica
            </h1>
        </div>
        <a href="{{ route('transferencia.tecnologica.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Formulario -->
    <form action="{{ route('transferencia-tecnologica.store') }}" method="POST" data-ajax="false">
        @csrf
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información de la Transferencia</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Título -->
                    <div class="col-md-12 mb-3">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                               id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Resumen -->
                    <div class="col-md-12 mb-3">
                        <label for="resumen" class="form-label">Resumen <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('resumen') is-invalid @enderror" 
                                  id="resumen" name="resumen" rows="4" required>{{ old('resumen') }}</textarea>
                        @error('resumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tipo de Transferencia -->
                    <div class="col-md-6 mb-3">
                        <label for="id_tipo_transferencia" class="form-label">Tipo de Transferencia <span class="text-danger">*</span></label>
                        <select class="form-control @error('id_tipo_transferencia') is-invalid @enderror" 
                                id="id_tipo_transferencia" name="id_tipo_transferencia" required>
                            <option value="">Seleccione un tipo</option>
                            @foreach($tiposTransferencia as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('id_tipo_transferencia') == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tipo_transferencia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Sector de Aplicación -->
                    <div class="col-md-6 mb-3">
                        <label for="id_sector_aplicacion" class="form-label">Sector de Aplicación <span class="text-danger">*</span></label>
                        <select class="form-control @error('id_sector_aplicacion') is-invalid @enderror" 
                                id="id_sector_aplicacion" name="id_sector_aplicacion" required>
                            <option value="">Seleccione un sector</option>
                            @foreach($sectoresAplicacion as $sector)
                                <option value="{{ $sector->id }}" {{ old('id_sector_aplicacion') == $sector->id ? 'selected' : '' }}>
                                    {{ $sector->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_sector_aplicacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Proyecto Relacionado -->
                    <div class="col-md-6 mb-3">
                        <label for="id_proyecto" class="form-label">Proyecto Relacionado <span class="text-danger">*</span></label>
                        <select class="form-control @error('id_proyecto') is-invalid @enderror" 
                                id="id_proyecto" name="id_proyecto" required>
                            <option value="">Seleccione un proyecto</option>
                            @foreach($proyectos as $proyecto)
                                <option value="{{ $proyecto->id_proyecto }}" {{ old('id_proyecto') == $proyecto->id_proyecto ? 'selected' : '' }}>{{ $proyecto->titulo }}</option>
                            @endforeach
                        </select>
                        @error('id_proyecto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Investigador Principal -->
                    <div class="col-md-6 mb-3">
                        <label for="id_investigador_principal" class="form-label">Investigador <span class="text-danger">*</span></label>
                        <select class="form-control @error('id_investigador_principal') is-invalid @enderror" 
                                id="id_investigador_principal" name="id_investigador_principal" required>
                            <option value="">Seleccione primero un proyecto</option>
                            {{-- Esta lista se llenará dinámicamente --}}
                        </select>
                        @error('id_investigador_principal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('transferencia.tecnologica.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Crear Transferencia
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const proyectoSelect = document.getElementById('id_proyecto');
        const investigadorSelect = document.getElementById('id_investigador_principal');

        proyectoSelect.addEventListener('change', function() {
            console.log('Evento change detectado en proyecto.');
            const proyectoId = this.value;
            console.log('ID de Proyecto seleccionado:', proyectoId);

            investigadorSelect.innerHTML = '<option value="">Cargando...</option>';

            if (!proyectoId) {
                investigadorSelect.innerHTML = '<option value="">Seleccione primero un proyecto</option>';
                console.log('No hay proyecto seleccionado, abortando.');
                return;
            }

            let url = `/transferencia/api/transferencia/integrantes/${proyectoId}`;
            console.log('URL de la API que se va a consultar:', url);

            fetch(url)
                .then(response => {
                    console.log('Respuesta recibida del servidor. Estado:', response.status);
                    if (!response.ok) {
                        throw new Error('La respuesta de la red no fue OK. Estado: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Datos JSON recibidos:', data);
                    investigadorSelect.innerHTML = '<option value="">Seleccione un investigador</option>';
                    if (data.length > 0) {
                        data.forEach(function(integrante) {
                            const option = document.createElement('option');
                            option.value = integrante.id;
                            option.textContent = integrante.nombre;
                            investigadorSelect.appendChild(option);
                        });
                    } else {
                        investigadorSelect.innerHTML = '<option value="">No hay investigadores para este proyecto</option>';
                    }
                })
                .catch(error => {
                    console.error('Error crítico en fetch:', error);
                    investigadorSelect.innerHTML = '<option value="">Error al cargar datos</option>';
                });
        });

        // Si hay un valor previo (en caso de error de validación), disparamos el evento para cargar los integrantes
        if (proyectoSelect.value) {
            proyectoSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
