<div class="table-responsive">
    <table class="table table-hover table-sm m-0">
        <thead>
            <tr>
                <th>Proyecto</th>
                <th class="text-right">Presupuesto</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topProyectos as $proyecto)
            <tr>
                <td>
                    <a href="{{ route('proyectos.show', $proyecto->id_proyecto) }}" title="{{ $proyecto->nombre }}" class="text-dark">
                        {{ Str::limit($proyecto->nombre, 35) }}
                    </a>
                </td>
                <td class="text-right">S/ {{ number_format($proyecto->presupuesto, 0) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="2" class="text-center text-muted">No hay proyectos para mostrar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
