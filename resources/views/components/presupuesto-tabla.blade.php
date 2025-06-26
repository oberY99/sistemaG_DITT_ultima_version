{{-- Tabla de Presupuesto por Proyecto --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">
                <i class="fas fa-coins" style="color: #3182ce;"></i>
                Presupuesto y Recursos por Proyecto
            </h3>
            <p class="card-subtitle">Listado de presupuesto y recursos por proyecto</p>
        </div>
    </div>
    <div class="card-body">
        @if(isset($proyectos) && $proyectos->count() > 0)
            <table class="table table-bordered table-hover table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>ID Proyecto</th>
                        <th>Nombre Proyecto</th>
                        <th>Presupuesto</th>
                        <th>Recursos</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proyectos as $proyecto)
                        <tr>
                            <td>{{ $proyecto->id_proyecto }}</td>
                            <td>
                                <span class="badge badge-primary" style="font-size: 15px;">{{ $proyecto->titulo }}</span>
                            </td>
                            <td>
                                @if(!is_null($proyecto->presupuesto))
                                    <span class="badge badge-success" style="font-size: 15px;">S/ {{ number_format($proyecto->presupuesto, 2) }}</span>
                                @else
                                    <span class="text-muted">No registrado</span>
                                @endif
                            </td>
                            <td>
                                @if(isset($proyecto->recursos) && $proyecto->recursos)
                                    {{ $proyecto->recursos }}
                                @else
                                    <span class="text-muted">No especificados</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <i class="fas fa-coins"></i>
                <h3>No hay proyectos registrados</h3>
                <p>Registra proyectos para ver aquí su presupuesto y recursos.</p>
            </div>
        @endif
    </div>
</div>
