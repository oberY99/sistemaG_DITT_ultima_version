@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Dashboard POI</h1>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tarea Operativa</th>
                <th>Descripción</th>
                <th>Área</th>
                <th>Temática</th>
                <th>Usuario</th>
                <th>Nombre Usuario</th>
                <th>Responsable Seguimiento</th>
                <th>Nombre Responsable</th>
                <th>Meta Anual</th>
                <th>Resultado Actual</th>
                <th>% Cumplimiento</th>
                <th>Estado</th>
                <th>Prioridad</th>
                <th>Observaciones</th>
                <th>Última Actualización</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tareas as $tarea)
                <tr>
                    <td>{{ $tarea->id }}</td>
                    <td>{{ $tarea->tarea_operativa_poi_2025 }}</td>
                    <td>{{ $tarea->descripcion }}</td>
                    <td>{{ $tarea->area->nombre ?? '' }}</td>
                    <td>{{ $tarea->areaTematica->nombre ?? '' }}</td>
                    <td>{{ $tarea->usuario->username ?? '' }}</td>
                    <td>{{ $tarea->usuario->persona->nombres ?? '' }}</td>
                    <td>{{ $tarea->responsableSeguimiento->username ?? '' }}</td>
                    <td>{{ $tarea->responsableSeguimiento->persona->nombres ?? '' }}</td>
                    <td>{{ $tarea->meta_anual }}</td>
                    <td>{{ $tarea->resultado_actual }}</td>
                    <td>{{ $tarea->porcentaje_cumplimiento }}</td>
                    <td>{{ $tarea->estado }}</td>
                    <td>{{ $tarea->prioridad }}</td>
                    <td>{{ $tarea->observaciones }}</td>
                    <td>{{ $tarea->ultima_actualizacion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
