@extends('layouts.app')

@section('title', 'Editar Spin-Off')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}">Spin-Offs</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('transferencia.tecnologica.spin_offs.show', $spinOff->id) }}">
                            {{ Str::limit($spinOff->nombre_empresa, 30) }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Editar</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit text-warning"></i>
                Editar Spin-Off
            </h1>
        </div>
        <div>
            <a href="{{ route('transferencia.tecnologica.spin_offs.show', $spinOff->id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <!-- Formulario -->
    <form action="{{ route('transferencia.tecnologica.spin_offs.update', $spinOff->id) }}" method="POST" id="formSpinOff">
        @csrf
        @method('PUT')
        
        <div class="card shadow mb-4">
            <div class="card-body">
                @include('transferencia.spin_offs._form')
            </div>
        </div>
    </form>
</div>
@endsection

