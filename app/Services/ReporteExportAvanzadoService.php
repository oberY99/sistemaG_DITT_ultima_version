<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteExportAvanzadoService
{
    /**
     * Exporta a Google Sheets
     */
    public static function exportarGoogleSheets(array $datos, array $columnas, string $titulo): array
    {
        try {
            // Crear spreadsheet temporal
            $spreadsheet = self::crearSpreadsheetAvanzado($datos, $columnas, $titulo);
            $tempFile = tempnam(sys_get_temp_dir(), 'reporte_') . '.xlsx';

            $writer = new Xlsx($spreadsheet);
            $writer->save($tempFile);

            // Subir a Google Drive (requiere configuración OAuth)
            $response = self::subirGoogleDrive($tempFile, $titulo . '.xlsx');

            unlink($tempFile);

            return [
                'success' => true,
                'url' => $response['webViewLink'] ?? null,
                'id' => $response['id'] ?? null
            ];

        } catch (\Exception $e) {
            Log::error("Error exportando a Google Sheets: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Exporta con integración PowerBI/Tableau
     */
    public static function exportarParaBI(array $datos, array $columnas, string $formato = 'json'): string
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $nombreArchivo = "bi_export_{$timestamp}";

        switch ($formato) {
            case 'json':
                $contenido = json_encode([
                    'metadata' => [
                        'exported_at' => now()->toISOString(),
                        'total_records' => count($datos),
                        'columns' => $columnas
                    ],
                    'data' => $datos
                ], JSON_PRETTY_PRINT);
                $nombreArchivo .= '.json';
                break;

            case 'csv':
                $contenido = self::generarCSVAvanzado($datos, $columnas);
                $nombreArchivo .= '.csv';
                break;

            case 'parquet':
                // Para Parquet necesitaríamos una librería específica
                throw new \Exception('Formato Parquet no implementado aún');

            default:
                throw new \InvalidArgumentException("Formato no soportado: {$formato}");
        }

        $rutaArchivo = "exports/bi/{$nombreArchivo}";
        Storage::put($rutaArchivo, $contenido);

        return Storage::url($rutaArchivo);
    }

    /**
     * Crea PDF con watermark personalizado
     */
    public static function exportarPDFConWatermark(array $datos, array $columnas, string $titulo, array $opciones = []): string
    {
        $watermark = $opciones['watermark'] ?? 'CONFIDENCIAL';
        $logoPath = $opciones['logo'] ?? null;
        $footerText = $opciones['footer'] ?? 'Generado por Sistema de Gestión';

        $pdf = Pdf::loadView('reportes.pdf-avanzado', [
            'datos' => $datos,
            'columnas' => ReporteTablaMapper::prepararEncabezados($columnas),
            'titulo' => $titulo,
            'watermark' => $watermark,
            'logo' => $logoPath,
            'footer' => $footerText,
            'fecha_generacion' => now()->format('d/m/Y H:i:s'),
            'usuario' => Auth::user()->persona->nombres ?? 'Sistema'
        ]);

        $pdf->setPaper('a4', 'landscape');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isPhpEnabled' => true,
            'defaultFont' => 'Arial'
        ]);

        $nombreArchivo = "reporte_" . now()->format('Y-m-d_H-i-s') . ".pdf";
        $rutaArchivo = "exports/pdf/{$nombreArchivo}";

        Storage::put($rutaArchivo, $pdf->output());

        return Storage::url($rutaArchivo);
    }

    /**
     * Crea API endpoint para integración externa
     */
    public static function crearEndpointAPI(array $configuracion): array
    {
        $token = bin2hex(random_bytes(32));
        $endpoint = [
            'token' => $token,
            'url' => route('api.reporte.dinamico', ['token' => $token]),
            'configuracion' => $configuracion,
            'created_at' => now(),
            'expires_at' => now()->addDays(30)
        ];

        // Guardar configuración del endpoint
        Storage::put("api_endpoints/{$token}.json", json_encode($endpoint));

        return $endpoint;
    }

    /**
     * Exporta con formato Excel avanzado
     */
    private static function crearSpreadsheetAvanzado(array $datos, array $columnas, string $titulo): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Configurar título
        $sheet->setCellValue('A1', $titulo);
        $sheet->mergeCells('A1:' . chr(65 + count($columnas) - 1) . '1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Configurar encabezados
        $encabezados = ReporteTablaMapper::prepararEncabezados($columnas);
        $col = 0;
        foreach ($encabezados as $encabezado) {
            $sheet->setCellValue(chr(65 + $col) . '3', $encabezado);
            $col++;
        }

        // Estilo de encabezados
        $headerRange = 'A3:' . chr(65 + count($columnas) - 1) . '3';
        $sheet->getStyle($headerRange)->getFill()
              ->setFillType(Fill::FILL_SOLID)
              ->getStartColor()->setRGB('4472C4');
        $sheet->getStyle($headerRange)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
        $sheet->getStyle($headerRange)->getFont()->setBold(true);

        // Datos
        $fila = 4;
        foreach ($datos as $registro) {
            $col = 0;
            foreach ($columnas as $columna) {
                $valor = data_get($registro, $columna, '');
                $sheet->setCellValue(chr(65 + $col) . $fila, $valor);
                $col++;
            }
            $fila++;
        }

        // Autoajustar columnas
        foreach (range('A', chr(65 + count($columnas) - 1)) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Bordes
        $dataRange = 'A3:' . chr(65 + count($columnas) - 1) . ($fila - 1);
        $sheet->getStyle($dataRange)->getBorders()->getAllBorders()
              ->setBorderStyle(Border::BORDER_THIN);

        return $spreadsheet;
    }

    /**
     * Genera CSV con formato avanzado
     */
    private static function generarCSVAvanzado(array $datos, array $columnas): string
    {
        $output = fopen('php://temp', 'r+');

        // Encabezados
        $encabezados = ReporteTablaMapper::prepararEncabezados($columnas);
        fputcsv($output, array_values($encabezados));

        // Datos
        foreach ($datos as $registro) {
            $fila = [];
            foreach ($columnas as $columna) {
                $valor = data_get($registro, $columna, '');
                // Limpiar y formatear valor
                if (is_array($valor)) {
                    $valor = json_encode($valor);
                } elseif (is_bool($valor)) {
                    $valor = $valor ? 'Sí' : 'No';
                } elseif ($valor instanceof \DateTime) {
                    $valor = $valor->format('d/m/Y H:i:s');
                }
                $fila[] = $valor;
            }
            fputcsv($output, $fila);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }

    /**
     * Sube archivo a Google Drive
     */
    private static function subirGoogleDrive(string $rutaArchivo, string $nombre): array
    {
        // Esto requiere configuración OAuth2 con Google
        $accessToken = self::obtenerTokenGoogle();

        $response = Http::withToken($accessToken)
            ->attach('file', file_get_contents($rutaArchivo), $nombre)
            ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart', [
                'name' => $nombre,
                'parents' => [config('services.google.drive_folder_id')]
            ]);

        return $response->json();
    }

    /**
     * Obtiene token de Google (implementar según configuración OAuth)
     */
    private static function obtenerTokenGoogle(): string
    {
        // Implementar lógica de OAuth2 con Google
        return config('services.google.access_token');
    }

    /**
     * Crea reporte con gráficos embebidos
     */
    public static function exportarConGraficos(array $datos, array $columnas, array $configuracionGraficos): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Datos básicos
        self::agregarDatosBasicos($sheet, $datos, $columnas);

        // Crear gráficos
        foreach ($configuracionGraficos as $config) {
            self::crearGrafico($sheet, $config, $datos);
        }

        $nombreArchivo = "reporte_con_graficos_" . now()->format('Y-m-d_H-i-s') . ".xlsx";
        $rutaArchivo = storage_path("app/exports/{$nombreArchivo}");

        $writer = new Xlsx($spreadsheet);
        $writer->setIncludeCharts(true);
        $writer->save($rutaArchivo);

        return $rutaArchivo;
    }

    /**
     * Agrega datos básicos al sheet
     */
    private static function agregarDatosBasicos($sheet, array $datos, array $columnas): void
    {
        $encabezados = ReporteTablaMapper::prepararEncabezados($columnas);

        // Encabezados
        $col = 1;
        foreach ($encabezados as $encabezado) {
            $sheet->setCellValueByColumnAndRow($col, 1, $encabezado);
            $col++;
        }

        // Datos
        $fila = 2;
        foreach ($datos as $registro) {
            $col = 1;
            foreach ($columnas as $columna) {
                $valor = data_get($registro, $columna, '');
                $sheet->setCellValueByColumnAndRow($col, $fila, $valor);
                $col++;
            }
            $fila++;
        }
    }

    /**
     * Crea gráfico en el sheet
     */
    private static function crearGrafico($sheet, array $config, array $datos): void
    {
        // Implementar creación de gráficos usando PhpSpreadsheet
        // Esto es un ejemplo básico - se puede expandir según necesidades

        $chart = new \PhpOffice\PhpSpreadsheet\Chart\Chart(
            'chart_' . uniqid(),
            null,
            null,
            null,
            null,
            null,
            null,
            null
        );

        $sheet->addChart($chart);
    }

    /**
     * Obtiene estadísticas de exportación
     */
    public static function obtenerEstadisticasExportacion(): array
    {
        $archivos = Storage::files('exports');
        $totalArchivos = count($archivos);
        $tamanosArchivos = array_map(fn($archivo) => Storage::size($archivo), $archivos);
        $tamanoTotal = array_sum($tamanosArchivos);

        return [
            'total_archivos' => $totalArchivos,
            'tamano_total' => self::formatearBytes($tamanoTotal),
            'tamano_promedio' => $totalArchivos > 0 ? self::formatearBytes($tamanoTotal / $totalArchivos) : '0 B',
            'archivos_por_tipo' => self::contarArchivosPorTipo($archivos),
            'espacio_disponible' => self::formatearBytes(disk_free_space(storage_path('app/exports')))
        ];
    }

    /**
     * Cuenta archivos por tipo
     */
    private static function contarArchivosPorTipo(array $archivos): array
    {
        $tipos = [];
        foreach ($archivos as $archivo) {
            $extension = pathinfo($archivo, PATHINFO_EXTENSION);
            $tipos[$extension] = ($tipos[$extension] ?? 0) + 1;
        }
        return $tipos;
    }

    /**
     * Formatea bytes a formato legible
     */
    private static function formatearBytes(int $bytes): string
    {
        $unidades = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($unidades) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $unidades[$pow];
    }
}
