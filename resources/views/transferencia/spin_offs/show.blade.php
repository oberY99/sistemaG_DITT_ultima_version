@extends('layouts.app')

@section('title', 'Detalle de Spin-Off')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('transferencia.tecnologica.spin_offs.index') }}">Spin-offs</a></li>
                    <li class="breadcrumb-item active">Detalle</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-building text-primary"></i>
                {{ $spinOff->nombre_empresa }}
            </h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="btn-icon view" title="Volver"><i class="bi bi-arrow-left"></i></a>
            <a href="{{ route('transferencia.tecnologica.spin_offs.edit', $spinOff->id) }}" class="btn-icon edit" title="Editar"><i class="bi bi-pencil"></i></a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Información General</h6>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nombre Comercial</dt>
                        <dd class="col-sm-8">{{ $spinOff->nombre_empresa }}</dd>

                        <dt class="col-sm-4">RUC</dt>
                        <dd class="col-sm-8">{{ $spinOff->ruc ?? 'N/A' }}</dd>

                        <dt class="col-sm-4">Fecha de Creación</dt>
                        <dd class="col-sm-8">{{ optional($spinOff->fecha_creacion)->format('Y-m-d') ?? 'N/A' }}</dd>

                        <dt class="col-sm-4">Estado</dt>
                        <dd class="col-sm-8">
                            @php $badge = $spinOff->estado->color_badge ?? 'bg-secondary'; @endphp
                            <span class="badge {{ $badge }}">{{ $spinOff->estado->nombre ?? 'N/A' }}</span>
                        </dd>

                        <dt class="col-sm-4">Transferencia Vinculada</dt>
                        <dd class="col-sm-8">{{ $spinOff->transferencia->titulo ?? 'N/A' }}</dd>

                        <dt class="col-sm-4">Proyecto</dt>
                        <dd class="col-sm-8">{{ $spinOff->transferencia->proyecto->titulo ?? 'N/A' }}</dd>

                        <dt class="col-sm-4">Emprendedor Líder</dt>
                        <dd class="col-sm-8">{{ $spinOff->liderEmprendedor->nombre_completo ?? 'N/A' }}</dd>

                        <dt class="col-sm-4">Sector Industrial</dt>
                        <dd class="col-sm-8">{{ $spinOff->sector_industrial ?? ($spinOff->sector_economico ?? 'N/A') }}</dd>

                        <dt class="col-sm-4">Descripción</dt>
                        <dd class="col-sm-8">{{ $spinOff->descripcion ?? ($spinOff->descripcion_actividades ?? 'N/A') }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Acciones</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('transferencia.tecnologica.spin_offs.destroy', $spinOff->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este Spin-Off?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


