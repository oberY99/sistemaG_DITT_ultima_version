<?php

namespace App\Exports;

use App\Services\DashboardService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DashboardExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $filtros;

    public function __construct(array $filtros)
    {
        $this->filtros = $filtros;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Usamos el servicio para obtener los datos con los filtros aplicados
        // No paginamos, queremos todos los resultados para el export.
        return DashboardService::obtenerDetalleKpi(
            'total_proyectos', // Exportamos todos los proyectos que coincidan
            $this->filtros['fecha_inicio'] ?? null,
            $this->filtros['fecha_fin'] ?? null,
            $this->filtros['cross_filter_escuela'] ?? null,
            $this->filtros['cross_filter_estado'] ?? null
        )->with(['escuela', 'estadoProyecto', 'tipoProyecto'])->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Título del Proyecto',
            'Escuela',
            'Tipo de Proyecto',
            'Estado',
            'Fecha de Inicio',
            'Fecha de Fin',
            'Presupuesto',
            'Creado en',
        ];
    }

    /**
     * @param mixed $proyecto
     * @return array
     */
    public function map($proyecto): array
    {
        return [
            $proyecto->id_proyecto,
            $proyecto->titulo,
            $proyecto->escuela->nombre ?? 'N/A',
            $proyecto->tipoProyecto->nombre ?? 'N/A',
            $proyecto->estadoProyecto->nombre ?? 'N/A',
            $proyecto->fecha_inicio ? $proyecto->fecha_inicio->format('d/m/Y') : 'N/A',
            $proyecto->fecha_fin ? $proyecto->fecha_fin->format('d/m/Y') : 'N/A',
            $proyecto->presupuesto,
            $proyecto->created_at->format('d/m/Y H:i'),
        ];
    }
}
