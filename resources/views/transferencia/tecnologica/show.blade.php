@extends('layouts.app')

@section('title', 'Detalle de Transferencia Tecnológica')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('transferencia.tecnologica.index') }}">Transferencia Tecnológica</a></li>
                    <li class="breadcrumb-item active">Detalle</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-eye text-primary"></i> Detalle de Transferencia
            </h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transferencia.tecnologica.index') }}" class="btn-icon view" title="Volver"><i class="bi bi-arrow-left"></i></a>
            <a href="{{ route('transferencia.tecnologica.edit', $transferencia->id) }}" class="btn-icon edit" title="Editar"><i class="bi bi-pencil"></i></a>
        </div>
    </div>

    <!-- Contenido Principal -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h4 class="m-0 font-weight-bold text-primary">{{ $transferencia->titulo }}</h4>
        </div>
        <div class="card-body">
            <!-- SECCIÓN 1: Información General -->
            <h5 class="mb-3 text-primary">1. Información General</h5>
            <dl class="row mb-4">
                <dt class="col-sm-3">Resumen:</dt>
                <dd class="col-sm-9">{{ $transferencia->resumen ?? 'No disponible.' }}</dd>

                <dt class="col-sm-3">Investigador Principal:</dt>
                <dd class="col-sm-9">{{ $transferencia->investigadorPrincipal->nombre_completo ?? 'No asignado' }}</dd>

                <dt class="col-sm-3">Proyecto Relacionado:</dt>
                <dd class="col-sm-9">{{ $transferencia->proyecto->titulo ?? 'No asignado' }}</dd>
            </dl>
            <hr>

            <!-- SECCIÓN 2: Detalles de la Tecnología -->
            <h5 class="mb-3 text-primary">2. Detalles de la Tecnología</h5>
            <dl class="row mb-4">
                <dt class="col-sm-3">Problema que Soluciona:</dt>
                <dd class="col-sm-9">{{ $transferencia->problema_soluciona ?? 'No especificado.' }}</dd>

                <dt class="col-sm-3">Descripción de la Tecnología:</dt>
                <dd class="col-sm-9">{{ $transferencia->descripcion_tecnologia ?? 'No especificado.' }}</dd>

                <dt class="col-sm-3">Antecedentes:</dt>
                <dd class="col-sm-9">{{ $transferencia->antecedentes ?? 'No especificado.' }}</dd>
            </dl>
            <hr>

            <!-- SECCIÓN 3: Clasificación y Madurez -->
            <h5 class="mb-3 text-primary">3. Clasificación y Madurez</h5>
            <dl class="row mb-4">
                <dt class="col-sm-3">Tipo de Transferencia:</dt>
                <dd class="col-sm-9"><span class="badge bg-info text-white">{{ $transferencia->tipoTransferencia->nombre ?? 'N/A' }}</span></dd>
                
                <dt class="col-sm-3">Modalidad:</dt>
                <dd class="col-sm-9">{{ $transferencia->modalidad ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Sector de Aplicación:</dt>
                <dd class="col-sm-9">{{ $transferencia->sectorAplicacion->nombre ?? 'N/A' }}</dd>
                
                <dt class="col-sm-3">Nivel de Madurez (TRL):</dt>
                <dd class="col-sm-9">
                    @php
                        $trl = $transferencia->nivel_trl;
                        $trlClass = 'bg-secondary';
                        if ($trl >= 1 && $trl <= 3) $trlClass = 'bg-danger';
                        elseif ($trl >= 4 && $trl <= 6) $trlClass = 'bg-warning text-dark';
                        elseif ($trl >= 7 && $trl <= 9) $trlClass = 'bg-success';
                    @endphp
                    <span class="badge {{ $trlClass }}">TRL {{ $trl ?? 'N/A' }}</span>
                </dd>
                
                <dt class="col-sm-3">Estado de Desarrollo:</dt>
                <dd class="col-sm-9">{{ $transferencia->estadoDesarrollo->nombre ?? 'N/A' }}</dd>
            </dl>
            <hr>

            <!-- SECCIÓN 4: Propiedad Intelectual, Fechas y Estado Final -->
            <h5 class="mb-3 text-primary">4. Propiedad Intelectual, Fechas y Estado</h5>
            <div class="row">
                <div class="col-md-6">
                    <h6>Propiedad Intelectual</h6>
                    <dl class="row">
                        <dt class="col-sm-5">Protección:</dt>
                        <dd class="col-sm-7">{{ $transferencia->propiedadIntelectual->nombre ?? 'N/A' }}</dd>
                        
                        @if($transferencia->solicitudPi)
                        <dt class="col-sm-5">Solicitud Vinculada:</dt>
                        <dd class="col-sm-7">
                            {{-- Enlace deshabilitado temporalmente hasta que se cree la ruta/vista --}}
                            <span class="text-muted">{{ $transferencia->solicitudPi->tipo_pi }} - {{ $transferencia->solicitudPi->numero_expediente ?? 'N/A' }}</span>
                        </dd>
                        <dt class="col-sm-5">Fecha Solicitud (PI):</dt>
                        <dd class="col-sm-7">{{ $transferencia->solicitudPi->fecha_solicitud ? $transferencia->solicitudPi->fecha_solicitud->format('d/m/Y') : 'N/A' }}</dd>
                        @endif
                    </dl>
                </div>
                <div class="col-md-6">
                    <h6>Estado y Fechas de la Transferencia</h6>
                    <dl class="row">
                        <dt class="col-sm-5">Estado Actual:</dt>
                        <dd class="col-sm-7">
                            @php
                                $estadoNombre = $transferencia->estado->nombre ?? 'N/A';
                                $badgeClass = '';
                                switch ($estadoNombre) {
                                    case 'Aprobada': $badgeClass = 'bg-success'; break;
                                    case 'Activa': $badgeClass = 'bg-primary'; break;
                                    case 'En Revisión': $badgeClass = 'bg-warning text-dark'; break;
                                    case 'Finalizada': $badgeClass = 'bg-secondary'; break;
                                    case 'Cancelada': $badgeClass = 'bg-danger'; break;
                                    case 'Borrador': $badgeClass = 'bg-light text-dark'; break;
                                    default: $badgeClass = 'bg-dark';
                                }
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $estadoNombre }}</span>
                        </dd>

                        <dt class="col-sm-5">Fecha de Registro:</dt>
                        <dd class="col-sm-7">{{ optional($transferencia->fecha_solicitud)->format('d/m/Y') ?? 'N/A' }}</dd>

                        <dt class="col-sm-5">Fecha de Aprobación:</dt>
                        <dd class="col-sm-7">{{ optional($transferencia->fecha_aprobacion)->format('d/m/Y') ?? 'Pendiente' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="card-footer text-muted small d-flex justify-content-between">
            <span>Creado por: <strong>{{ $transferencia->creador->name ?? 'Sistema' }}</strong></span>
            <span>Creado el: {{ $transferencia->created_at->format('d/m/Y H:i') }} | Última actualización: {{ $transferencia->updated_at->format('d/m/Y H:i') }}</span>
        </div>
    </div>
</div>
@endsection
