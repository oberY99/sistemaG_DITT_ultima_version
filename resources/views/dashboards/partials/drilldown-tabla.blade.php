@if($proyectos->isEmpty())
    <div class="alert alert-info text-center">
        No se encontraron proyectos para los criterios seleccionados.
    </div>
@else
    <p>Mostrando {{ $proyectos->firstItem() }} a {{ $proyectos->lastItem() }} de {{ $proyectos->total() }} proyectos.</p>
    <table class="table table-hover table-sm">
        <thead class="thead-light">
            <tr>
                <th>Título del Proyecto</th>
                <th>Escuela</th>
                <th>Estado</th>
                <th>Fecha de Inicio</th>
                <th>Presupuesto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proyectos as $proyecto)
                <tr>
                    <td>{{ $proyecto->titulo }}</td>
                    <td>{{ $proyecto->escuela ? $proyecto->escuela->nombre : 'N/A' }}</td>
                    <td>
                        <span class="badge" style="background-color: {{ optional($proyecto->estadoProyecto)->color ?? '#6c757d' }}; color: white;">
                            {{ optional($proyecto->estadoProyecto)->nombre ?? 'N/A' }}
                        </span>
                    </td>
                    <td>{{ $proyecto->fecha_inicio ? $proyecto->fecha_inicio->format('d/m/Y') : 'N/A' }}</td>
                    <td class="text-right">S/ {{ number_format($proyecto->presupuesto, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{-- Renderizar los links de paginación --}}
        {{ $proyectos->links('pagination::bootstrap-4') }}
    </div>
@endif
