@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Listado de Vinculaciones</h1>
    <p class="mb-4">A continuación se muestran todas las vinculaciones de proyectos registradas en el sistema.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Vinculaciones</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID Vinculación</th>
                            <th>Proyecto</th>
                            <th>OER/AER Vinculados</th>
                            <th>ODS Vinculados</th>
                            <th>Instituciones Colaboradoras</th>
                            <th>Fecha de Creación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vinculaciones as $vinculacion)
                            <tr>
                                <td>{{ $vinculacion->id_vinculacion }}</td>
                                <td>
                                    @if ($vinculacion->proyecto)
                                        <a href="{{ route('proyectos.show', $vinculacion->proyecto->id_proyecto) }}">{{ $vinculacion->proyecto->codigo }} - {{ $vinculacion->proyecto->titulo }}</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    <ul>
                                        @foreach ($vinculacion->vinculacionOer as $vOer)
                                            <li><strong>{{ $vOer->oer->nombre }}:</strong>
                                                <ul>
                                                    @foreach ($vOer->aer as $vAer)
                                                        <li>{{ $vAer->aer->nombre }}</li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        @foreach ($vinculacion->vinculacionOds as $vOds)
                                            <li>{{ $vOds->ods->nombre }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        @foreach ($vinculacion->instituciones as $institucion)
                                            <li>{{ $institucion->nombre_institucion }} ({{ $institucion->tipo }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{{ $vinculacion->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay vinculaciones registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
