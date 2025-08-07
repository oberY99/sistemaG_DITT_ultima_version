@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Editar Spin-Off / Startup: {{ $spinOff->nombre_empresa }}</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('transferencia.tecnologica.spin-offs.update', $spinOff->id_spin_off) }}" method="POST">
                @method('PUT')
                @include('transferencia.spin_offs._form')
            </form>
        </div>
    </div>
</div>
@endsection

