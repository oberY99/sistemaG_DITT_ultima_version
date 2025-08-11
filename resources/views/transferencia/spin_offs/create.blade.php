@extends('layouts.app')

@section('title', 'Nuevo Spin-off')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('transferencia.tecnologica.spin_offs.index') }}">Spin-offs</a></li>
                    <li class="breadcrumb-item active">Nuevo Spin-off</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-plus text-primary"></i> Nuevo Spin-off</h1>
        </div>
        <a href="{{ route('transferencia.tecnologica.spin_offs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Formulario -->
    <form action="{{ route('transferencia.tecnologica.spin_offs.store') }}" method="POST" id="formSpinOff">
        @csrf
        
        <div class="card shadow mb-4">
            <div class="card-body">
                @include('transferencia.spin_offs._form')
            </div>
        </div>
    </form>
</div>
@endsection
