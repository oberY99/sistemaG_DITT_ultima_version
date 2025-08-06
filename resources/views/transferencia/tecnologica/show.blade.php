@extends('layouts.app')

@section('title', 'Detalle de Transferencia Tecnológica')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('transferencia-tecnologica.index') }}">Transferencia Tecnológica</a>
                    </li>
                    <li class="breadcrumb-item active">Detalle</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-eye text-primary"></i>
                Detalle de Transferencia Tecnológica
            </h1>
        </div>
        <div>
            <a href="{{ route('transferencia-tecnologica.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Listado
            </a>
            <a href="{{ route('transferencia-tecnologica.edit', $transferencia->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Editar
            </a>
        </div>
    </div>

    <!-- Contenido -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ $transferencia->titulo }}</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="text-dark">Resumen</h5>
                    <p>{{ $transferencia->resumen ?? 'No disponible.' }}</p>
                    
                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Tipo de Transferencia:</h6>
                            <p>{{ $transferencia->tipoTransferencia->nombre ?? 'No especificado' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Sector de Aplicación:</h6>
                            <p>{{ $transferencia->sectorAplicacion->nombre ?? 'No especificado' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 border-left">
                    <h5 class="text-dark">Detalles de Asignación</h5>
                    <hr>
                    <dl>
                        <dt>Investigador Principal:</dt>
                        <dd>{{ $transferencia->investigadorPrincipal->nombres ?? '' }} {{ $transferencia->investigadorPrincipal->apellidos ?? 'No asignado' }}</dd>

                        <dt>Proyecto Relacionado:</dt>
                        <dd>{{ $transferencia->proyecto->titulo ?? 'Ninguno' }}</dd>

                        <dt>Fecha de Creación:</dt>
                        <dd>{{ $transferencia->created_at->format('d/m/Y H:i') }}</dd>

                        <dt>Última Actualización:</dt>
                        <dd>{{ $transferencia->updated_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('title', 'Detalle de Transferencia - ' . $transferencia->codigo_transferencia)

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
                    <li class="breadcrumb-item active">{{ $transferencia->codigo_transferencia }}</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-share-alt text-primary"></i>
                {{ $transferencia->titulo }}
            </h1>
            <p class="text-muted mb-0">{{ $transferencia->codigo_transferencia }}</p>
        </div>
        <div class="btn-group">
            @if(in_array(auth()->user()->rol, ['admin', 'super_admin', 'director_escuela', 'coordinador', 'docente']))
            <a href="{{ route('transferencia.tecnologica.edit', $transferencia->id_transferencia) }}" 
               class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
            </a>
            @endif
            <a href="{{ route('transferencia.tecnologica.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <!-- Estado y tipo -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-left-{{ $transferencia->estado_color }} shadow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <h6 class="text-primary font-weight-bold">Estado</h6>
                            <span class="badge badge-{{ $transferencia->estado_color }} badge-lg">
                                {{ $transferencia->estado_display }}
                            </span>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-primary font-weight-bold">Tipo</h6>
                            <span class="badge badge-info badge-lg">{{ $transferencia->tipo_display }}</span>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-primary font-weight-bold">Nivel TRL</h6>
                            @if($transferencia->nivel_trl)
                                <span class="badge badge-{{ $transferencia->nivelTrl->color ?? 'secondary' }} badge-lg">
                                    TRL {{ $transferencia->nivel_trl }}
                                </span>
                            @else
                                <span class="text-muted">No definido</span>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-primary font-weight-bold">Fecha de Creación</h6>
                            <span class="text-dark">{{ $transferencia->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información Principal -->
        <div class="col-lg-8">
            <!-- Descripción -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Descripción</h6>
                </div>
                <div class="card-body">
                    <p class="mb-3">{{ $transferencia->descripcion }}</p>
                    
                    @if($transferencia->resumen_ejecutivo)
                    <h6 class="font-weight-bold text-secondary">Resumen Ejecutivo</h6>
                    <p class="text-muted">{{ $transferencia->resumen_ejecutivo }}</p>
                    @endif

                    @if($transferencia->ventajas_competitivas)
                    <h6 class="font-weight-bold text-secondary">Ventajas Competitivas</h6>
                    <p class="text-muted">{{ $transferencia->ventajas_competitivas }}</p>
                    @endif

                    @if($transferencia->mercado_objetivo)
                    <h6 class="font-weight-bold text-secondary">Mercado Objetivo</h6>
                    <p class="text-muted">{{ $transferencia->mercado_objetivo }}</p>
                    @endif
                </div>
            </div>

            <!-- Áreas de Conocimiento y Sectores -->
            @if($transferencia->areas_conocimiento || $transferencia->sectores_aplicacion)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Áreas y Sectores</h6>
                </div>
                <div class="card-body">
                    @if($transferencia->areas_conocimiento)
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-secondary">Áreas de Conocimiento</h6>
                        <div class="d-flex flex-wrap">
                            @foreach($transferencia->areas_conocimiento as $area)
                                <span class="badge badge-primary mr-1 mb-1">{{ $area }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($transferencia->sectores_aplicacion)
                    <div>
                        <h6 class="font-weight-bold text-secondary">Sectores de Aplicación</h6>
                        <div class="d-flex flex-wrap">
                            @foreach($transferencia->sectores_aplicacion as $sector)
                                <span class="badge badge-success mr-1 mb-1">{{ $sector }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Propiedad Intelectual -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Propiedad Intelectual</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-secondary">Estado de Protección</h6>
                            <span class="badge badge-{{ $transferencia->tieneProteccionIP() ? 'success' : 'warning' }}">
                                {{ ucfirst(str_replace('_', ' ', $transferencia->estado_propiedad_intelectual)) }}
                            </span>
                        </div>
                        @if($transferencia->numero_patente)
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-secondary">Número de Patente</h6>
                            <p class="mb-0">{{ $transferencia->numero_patente }}</p>
                        </div>
                        @endif
                    </div>
                    
                    @if($transferencia->fecha_solicitud_patente || $transferencia->fecha_concesion_patente)
                    <div class="row mt-3">
                        @if($transferencia->fecha_solicitud_patente)
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-secondary">Fecha de Solicitud</h6>
                            <p class="mb-0">{{ $transferencia->fecha_solicitud_patente->format('d/m/Y') }}</p>
                        </div>
                        @endif
                        @if($transferencia->fecha_concesion_patente)
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-secondary">Fecha de Concesión</h6>
                            <p class="mb-0">{{ $transferencia->fecha_concesion_patente->format('d/m/Y') }}</p>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Información Económica -->
            @if($transferencia->valor_estimado || $transferencia->ingresos_generados)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Información Económica</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($transferencia->valor_estimado)
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-secondary">Valor Estimado</h6>
                            <p class="h5 text-success mb-0">
                                {{ $transferencia->moneda }} {{ number_format($transferencia->valor_estimado, 2) }}
                            </p>
                        </div>
                        @endif
                        @if($transferencia->ingresos_generados > 0)
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-secondary">Ingresos Generados</h6>
                            <p class="h5 text-primary mb-0">
                                {{ $transferencia->moneda }} {{ number_format($transferencia->ingresos_generados, 2) }}
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Información Lateral -->
        <div class="col-lg-4">
            <!-- Información del Investigador -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Investigador Principal</h6>
                </div>
                <div class="card-body">
                    @if($transferencia->investigadorPrincipal)
                    <div class="text-center">
                        <h5 class="mb-1">
                            {{ $transferencia->investigadorPrincipal->nombres }}
                            {{ $transferencia->investigadorPrincipal->apellidos }}
                        </h5>
                        @if($transferencia->investigadorPrincipal->email)
                        <p class="text-muted mb-1">
                            <i class="fas fa-envelope"></i> {{ $transferencia->investigadorPrincipal->email }}
                        </p>
                        @endif
                        @if($transferencia->investigadorPrincipal->telefono)
                        <p class="text-muted mb-0">
                            <i class="fas fa-phone"></i> {{ $transferencia->investigadorPrincipal->telefono }}
                        </p>
                        @endif
                    </div>
                    @else
                    <p class="text-muted text-center">No asignado</p>
                    @endif
                </div>
            </div>

            <!-- Información de la Escuela -->
            @if($transferencia->escuela)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Escuela</h6>
                </div>
                <div class="card-body">
                    <h6 class="mb-0">{{ $transferencia->escuela->nombre }}</h6>
                </div>
            </div>
            @endif

            <!-- Proyecto Relacionado -->
            @if($transferencia->proyecto)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Proyecto Relacionado</h6>
                </div>
                <div class="card-body">
                    <h6 class="mb-1">{{ $transferencia->proyecto->titulo }}</h6>
                    <p class="text-muted mb-0">{{ $transferencia->proyecto->id_proyecto }}</p>
                </div>
            </div>
            @endif

            <!-- Nivel TRL Detalle -->
            @if($transferencia->nivelTrl)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Nivel TRL {{ $transferencia->nivel_trl }}</h6>
                </div>
                <div class="card-body">
                    <h6 class="mb-2">{{ $transferencia->nivelTrl->nombre }}</h6>
                    <p class="text-muted small mb-0">{{ $transferencia->nivelTrl->descripcion }}</p>
                </div>
            </div>
            @endif

            <!-- Confidencialidad y Ética -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aspectos Legales</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <span class="font-weight-bold">Confidencialidad:</span>
                        <span class="badge badge-{{ $transferencia->requiere_confidencialidad ? 'warning' : 'success' }}">
                            {{ $transferencia->requiere_confidencialidad ? 'Requerida' : 'No requerida' }}
                        </span>
                    </div>
                    <div>
                        <span class="font-weight-bold">Conflicto de Interés:</span>
                        <span class="badge badge-{{ $transferencia->conflicto_interes_declarado ? 'danger' : 'success' }}">
                            {{ $transferencia->conflicto_interes_declarado ? 'Declarado' : 'No declarado' }}
                        </span>
                    </div>
                    @if($transferencia->observaciones_eticas)
                    <div class="mt-2">
                        <span class="font-weight-bold">Observaciones:</span>
                        <p class="text-muted small mb-0">{{ $transferencia->observaciones_eticas }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Metadatos -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Información del Sistema</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <span class="font-weight-bold">Creado por:</span>
                        <p class="mb-0">{{ $transferencia->creadoPor->username ?? 'Sistema' }}</p>
                    </div>
                    <div class="mb-2">
                        <span class="font-weight-bold">Fecha de creación:</span>
                        <p class="mb-0">{{ $transferencia->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($transferencia->updated_at != $transferencia->created_at)
                    <div class="mb-2">
                        <span class="font-weight-bold">Última actualización:</span>
                        <p class="mb-0">{{ $transferencia->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                    @if($transferencia->actualizadoPor)
                    <div>
                        <span class="font-weight-bold">Actualizado por:</span>
                        <p class="mb-0">{{ $transferencia->actualizadoPor->username }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Contratos y Spin-offs relacionados -->
    @if($transferencia->contratos->count() > 0 || $transferencia->spinOffs->count() > 0)
    <div class="row">
        <!-- Contratos -->
        @if($transferencia->contratos->count() > 0)
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Contratos Relacionados</h6>
                </div>
                <div class="card-body">
                    @foreach($transferencia->contratos as $contrato)
                    <div class="border-bottom pb-2 mb-2">
                        <h6 class="mb-1">{{ $contrato->titulo_contrato }}</h6>
                        <p class="text-muted small mb-1">{{ $contrato->numero_contrato }}</p>
                        <span class="badge badge-{{ $contrato->estado_color }}">{{ $contrato->estado_display }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Spin-offs -->
        @if($transferencia->spinOffs->count() > 0)
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Spin-offs Relacionados</h6>
                </div>
                <div class="card-body">
                    @foreach($transferencia->spinOffs as $spinOff)
                    <div class="border-bottom pb-2 mb-2">
                        <h6 class="mb-1">{{ $spinOff->nombre_empresa }}</h6>
                        @if($spinOff->ruc)
                        <p class="text-muted small mb-1">RUC: {{ $spinOff->ruc }}</p>
                        @endif
                        <span class="badge badge-{{ $spinOff->estado_color }}">{{ $spinOff->estado_display }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
