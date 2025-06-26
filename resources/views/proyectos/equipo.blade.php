@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="card-title">Equipo del Proyecto: {{ $proyecto->titulo }}</h4>
                            <p class="card-subtitle mb-0">Integrantes registrados en el proyecto.</p>
                        </div>
                        <a href="{{ route('proyectos.listado') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>DNI</th>
                                    <th>NOMBRE</th>
                                    <th>VÍNCULO</th>
                                    <th>FECHA DE ALTA</th>
                                    <th>ROL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($proyecto->integrantes as $integrante)
                                    <tr>
                                        <td>{{ $integrante->dni }}</td>
                                        <td>{{ $integrante->nombre }}</td>
                                        <td>{{ $integrante->vinculo }}</td>
                                        <td>{{ $integrante->fecha_alta ? \Carbon\Carbon::parse($integrante->fecha_alta)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $integrante->rol }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No hay integrantes registrados en este proyecto.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
