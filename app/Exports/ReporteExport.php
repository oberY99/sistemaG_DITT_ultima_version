<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class ReporteExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithCustomStartCell, WithEvents
{
    protected $datos;
    protected $columnas;
    protected $incluirRelaciones;
    protected $informacionAdicional;
    
    /**
     * Constructor que recibe los datos y columnas
     * @param array $datos Los datos a exportar
     * @param array $columnas Las columnas seleccionadas
     * @param bool $incluirRelaciones Si se incluyen datos de relaciones
     * @param array $informacionAdicional Información adicional (opcional)
     */
    public function __construct(array $datos, array $columnas, bool $incluirRelaciones = false, array $informacionAdicional = [])
    {
        $this->datos = $datos;
        $this->columnas = $columnas;
        $this->incluirRelaciones = $incluirRelaciones;
        $this->informacionAdicional = $informacionAdicional;
    }
    
    /**
     * Devuelve los datos para el Excel
     */
    public function array(): array
    {
        return $this->datos;
    }
    
    /**
     * Devuelve los encabezados para el Excel
     */
    public function headings(): array
    {
        // Transformar los nombres de columna para hacerlos más legibles
        return array_map(function($columna) {
            // Si contiene un punto, es una relación (por ejemplo 'escuela.nombre')
            if (strpos($columna, '.') !== false) {
                $partes = explode('.', $columna);
                $relacion = Str::title(str_replace('_', ' ', $partes[0]));
                $campo = Str::title(str_replace('_', ' ', $partes[1]));
                return "{$relacion}: {$campo}";
            }
            
            // Convertir snake_case a formato legible (ej: nombre_completo -> Nombre Completo)
            return Str::title(str_replace('_', ' ', $columna));
        }, $this->columnas);
    }
    
    /**
     * Aplicar estilos al Excel
     */
    public function styles(Worksheet $sheet)
    {
        // Estilo para el título del reporte
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '1F4E78'],
            ],
        ]);
        
        // Estilo para la información adicional
        $sheet->getStyle('A2:' . $sheet->getHighestColumn() . '4')->applyFromArray([
            'font' => [
                'size' => 10,
                'color' => ['rgb' => '5B5B5B'],
            ],
        ]);
        
        // Estilo para la fila de encabezados
        $startRow = $this->startCell()[1]; // Obtener la fila inicial de datos
        $sheet->getStyle('A'.$startRow.':' . $sheet->getHighestColumn() . $startRow)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
        ]);
        
        // Ajustar el ancho de las columnas automáticamente
        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Alternar colores para las filas de datos
        $highestRow = $sheet->getHighestRow();
        for ($row = $startRow + 1; $row <= $highestRow; $row++) {
            if ($row % 2 == 0) {
                $sheet->getStyle('A' . $row . ':' . $sheet->getHighestColumn() . $row)->applyFromArray([
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'E9EFF7'],
                    ],
                ]);
            }
        }
        
        // Aplicar bordes a todas las celdas con datos
        $sheet->getStyle('A'.$startRow.':' . $sheet->getHighestColumn() . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => 'BFBFBF'],
                ],
            ],
        ]);
    }
    
    /**
     * Personalizar ancho de columnas
     */
    public function columnWidths(): array
    {        
        // Establecer anchos personalizados para columnas específicas si es necesario
        return [
            'A' => 25, // Primera columna normalmente contiene identificadores
        ];
    }
    
    /**
     * Establecer el título de la hoja
     */
    public function title(): string
    {        
        // El título puede ser personalizado con información adicional
        if (isset($this->informacionAdicional['titulo'])) {
            return $this->informacionAdicional['titulo'];
        }
        
        // Por defecto, usar un título genérico
        return 'Reporte ' . Carbon::now()->format('d-m-Y');
    }
    
    /**
     * Establecer celda de inicio para los datos
     * para permitir cabeceras con información del reporte
     */
    public function startCell(): array
    {        
        // Comenzar en la fila 5 para dejar espacio para el título e información adicional
        return ['A', 5];
    }
    
    /**
     * Registrar eventos para personalización adicional
     */
    public function registerEvents(): array
    {        
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Agregar título del reporte
                $titulo = isset($this->informacionAdicional['titulo']) 
                        ? $this->informacionAdicional['titulo'] 
                        : 'Reporte Personalizado';
                        
                $sheet->setCellValue('A1', $titulo);
                
                // Agregar información adicional
                $sheet->setCellValue('A2', 'Fecha generación: ' . Carbon::now()->format('d/m/Y H:i:s'));
                
                if (isset($this->informacionAdicional['usuario'])) {
                    $sheet->setCellValue('A3', 'Generado por: ' . $this->informacionAdicional['usuario']);
                }
                
                // Si hay filtros aplicados, mostrarlos
                if (isset($this->informacionAdicional['filtros']) && !empty($this->informacionAdicional['filtros'])) {
                    $filtrosTexto = 'Filtros: ';
                    foreach ($this->informacionAdicional['filtros'] as $index => $filtro) {
                        $filtrosTexto .= ($index > 0 ? ', ' : '') . 
                                      $filtro['campo'] . ' ' . $filtro['operador'] . ' ' . $filtro['valor'];
                    }
                    $sheet->setCellValue('A4', $filtrosTexto);
                }
                
                // Ajustar altura de filas de encabezado
                $sheet->getRowDimension(1)->setRowHeight(25); // Título
                
                // Combinar celdas para el título y la información
                $lastColumn = $event->sheet->getHighestColumn();
                $sheet->mergeCells('A1:'.$lastColumn.'1');
                $sheet->mergeCells('A2:'.$lastColumn.'2');
                $sheet->mergeCells('A3:'.$lastColumn.'3');
                $sheet->mergeCells('A4:'.$lastColumn.'4');
            },
        ];
    }
}
