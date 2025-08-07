@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Niveles de Madurez Tecnológica (TRL)</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Niveles TRL</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nivel</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th class="text-center">Nº de Transferencias</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($nivelesTrl as $nivel)
                            <tr>
                                <td class="text-center"><span class="badge bg-primary text-white" style="font-size: 1rem;">{{ $nivel->nivel }}</span></td>
                                <td>{{ $nivel->nombre }}</td>
                                <td>{{ $nivel->descripcion }}</td>
                                <td class="text-center">{{ $estadisticas[$nivel->nivel] ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No hay niveles TRL definidos.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

