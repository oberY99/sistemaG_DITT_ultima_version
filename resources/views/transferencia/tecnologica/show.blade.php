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
        <div>
            <a href="{{ route('transferencia.tecnologica.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
            <a href="{{ route('transferencia.tecnologica.edit', $transferencia->id) }}" class="btn btn-primary"><i class="fas fa-edit"></i> Editar</a>
        </div>
    </div>

    <!-- Contenido Principal -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h4 class="m-0 font-weight-bold text-primary">{{ $transferencia->titulo }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Columna Izquierda -->
                <div class="col-md-8">
                    <dl class="row">
                        <dt class="col-sm-3">Resumen:</dt>
                        <dd class="col-sm-9">{{ $transferencia->resumen ?? 'No disponible.' }}</dd>

                        <dt class="col-sm-3">Problema que Soluciona:</dt>
                        <dd class="col-sm-9">{{ $transferencia->problema_soluciona ?? 'No especificado.' }}</dd>

                        <dt class="col-sm-3">Descripción de la Tecnología:</dt>
                        <dd class="col-sm-9">{{ $transferencia->descripcion_tecnologia ?? 'No especificado.' }}</dd>

                        <dt class="col-sm-3">Antecedentes:</dt>
                        <dd class="col-sm-9">{{ $transferencia->antecedentes ?? 'No especificado.' }}</dd>

                        <dt class="col-sm-3">Tipo de Transferencia:</dt>
                        <dd class="col-sm-9"><span class="badge bg-info text-white">{{ $transferencia->tipoTransferencia->nombre ?? 'N/A' }}</span></dd>

                        <dt class="col-sm-3">Sector de Aplicación:</dt>
                        <dd class="col-sm-9">{{ $transferencia->sectorAplicacion->nombre ?? 'N/A' }}</dd>
                    </dl>
                </div>

                <!-- Columna Derecha -->
                <div class="col-md-4">
                    <dl>
                        <dt>Investigador Principal:</dt>
                        <dd>{{ $transferencia->investigadorPrincipal->nombre_completo ?? 'No asignado' }}</dd>

                        <dt>Proyecto Relacionado:</dt>
                        <dd>{{ $transferencia->proyecto->titulo ?? 'No asignado' }}</dd>

                        <dt>Estado de Desarrollo:</dt>
                        <dd><span class="badge bg-secondary text-white">{{ $transferencia->estadoDesarrollo->nombre ?? 'N/A' }}</span></dd>

                        <dt>Estado de la Transferencia:</dt>
                        <dd><span class="badge bg-success text-white">{{ $transferencia->estado->nombre ?? 'N/A' }}</span></dd>
                    </dl>
                </div>
            </div>

            <hr>

            <!-- Sección de Propiedad Intelectual y Fechas -->
            <div class="row">
                <div class="col-md-6">
                    <h5>Propiedad Intelectual</h5>
                    <dl class="row">
                        <dt class="col-sm-5">Estado de Protección:</dt>
                        <dd class="col-sm-7"><span class="badge bg-primary text-white">{{ $transferencia->propiedadIntelectual->nombre ?? 'N/A' }}</span></dd>
                        
                        @if($transferencia->solicitudPi)
                        <dt class="col-sm-5">Solicitud Vinculada:</dt>
                        <dd class="col-sm-7">
                            {{ $transferencia->solicitudPi->tipo_pi }} - 
                            <a href="#">{{ $transferencia->solicitudPi->numero_expediente ?? 'Ver Detalle' }}</a>
                        </dd>
                        <dt class="col-sm-5">Fecha Solicitud (PI):</dt>
                        <dd class="col-sm-7">{{ $transferencia->solicitudPi->fecha_solicitud->format('d/m/Y') }}</dd>
                        @endif
                    </dl>
                </div>
                <div class="col-md-6">
                    <h5>Fechas Clave (Transferencia)</h5>
                    <dl class="row">
                        <dt class="col-sm-5">Fecha de Registro:</dt>
                        <dd class="col-sm-7">{{ $transferencia->fecha_solicitud ? $transferencia->fecha_solicitud->format('d/m/Y') : 'N/A' }}</dd>

                        <dt class="col-sm-5">Fecha de Aprobación:</dt>
                        <dd class="col-sm-7">{{ $transferencia->fecha_aprobacion ? $transferencia->fecha_aprobacion->format('d/m/Y') : 'Pendiente' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="card-footer text-muted">
            Creado el: {{ $transferencia->created_at->format('d/m/Y H:i') }} | Última actualización: {{ $transferencia->updated_at->format('d/m/Y H:i') }}
        </div>
    </div>
</div>
@endsection
