<div class="card">
    <div class="card-header">
        <h5 class="card-title">Presupuestos por Proyecto</h5>
        <p class="card-subtitle">Listado de presupuestos agrupados por proyecto</p>
    </div>
    <div class="card-body">
        @if(isset($proyectos) && $proyectos->count() > 0)
            <table class="table table-bordered table-hover table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>ID Proyecto</th>
                        <th>Nombre Proyecto</th>
                        <th>Monto Presupuesto</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proyectos as $proyecto)
                        <tr>
                            <td><span class="project-code">{{ $proyecto->codigo }}</span></td>
                            <td>
                                <span class="badge badge-primary" style="font-size: 15px;">{{ $proyecto->titulo }}</span>
                            </td>
                            <td>
                                <span class="badge badge-success" style="font-size: 15px;">${{ number_format($proyecto->presupuesto, 2) }}</span>
                            </td>
                            <td>
                                {{ $proyecto->descripcion ?? 'Sin descripción' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info">No hay proyectos registrados.</div>
        @endif
    </div>
</div>
