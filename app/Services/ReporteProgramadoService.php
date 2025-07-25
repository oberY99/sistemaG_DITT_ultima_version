<?php

namespace App\Services;

use App\Models\ReportePersonalizado;
use App\Models\ReporteProgramado;
use App\Services\ReporteTablaMapper;
use App\Services\ReporteCacheService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
// Nota: Maatwebsite\Excel se cargará dinámicamente cuando esté disponible

class ReporteProgramadoService
{
    /**
     * Ejecuta todos los reportes programados que deben ejecutarse
     */
    public static function ejecutarReportesProgramados(): void
    {
        $reportesPendientes = ReporteProgramado::where('activo', true)
            ->where('proxima_ejecucion', '<=', now())
            ->with(['reporte', 'usuario'])
            ->get();

        Log::info("Ejecutando reportes programados", ['cantidad' => $reportesPendientes->count()]);

        foreach ($reportesPendientes as $reporteProgramado) {
            try {
                self::ejecutarReporteProgramado($reporteProgramado);
            } catch (\Exception $e) {
                Log::error("Error ejecutando reporte programado ID: {$reporteProgramado->id}", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                // Marcar como fallido y programar reintento
                $reporteProgramado->update([
                    'ultimo_estado' => 'fallido',
                    'ultimo_error' => $e->getMessage(),
                    'intentos_fallidos' => $reporteProgramado->intentos_fallidos + 1,
                    'proxima_ejecucion' => self::calcularProximaEjecucion($reporteProgramado, true)
                ]);
            }
        }
    }

    /**
     * Ejecuta un reporte programado específico
     */
    private static function ejecutarReporteProgramado(ReporteProgramado $reporteProgramado): void
    {
        $reporte = $reporteProgramado->reporte;
        $usuario = $reporteProgramado->usuario;

        Log::info("Ejecutando reporte programado", [
            'reporte_id' => $reporte->id_reporte,
            'usuario_id' => $usuario->id_usuario,
            'frecuencia' => $reporteProgramado->frecuencia
        ]);

        // Generar datos del reporte
        $datosReporte = self::generarDatosReporte($reporte);

        // Crear archivo según formato
        $archivo = self::crearArchivoReporte($reporte, $datosReporte, $reporteProgramado->formato);

        // Enviar por email si está configurado
        if ($reporteProgramado->enviar_email && $usuario->persona->correo) {
            self::enviarReportePorEmail($reporteProgramado, $archivo, $usuario);
        }

        // Guardar en almacenamiento si está configurado
        if ($reporteProgramado->guardar_archivo) {
            self::guardarArchivoReporte($reporteProgramado, $archivo);
        }

        // Actualizar estado y programar siguiente ejecución
        $reporteProgramado->update([
            'ultima_ejecucion' => now(),
            'ultimo_estado' => 'exitoso',
            'ultimo_error' => null,
            'intentos_fallidos' => 0,
            'proxima_ejecucion' => self::calcularProximaEjecucion($reporteProgramado),
            'total_ejecuciones' => $reporteProgramado->total_ejecuciones + 1
        ]);

        Log::info("Reporte programado ejecutado exitosamente", [
            'reporte_id' => $reporte->id_reporte,
            'proxima_ejecucion' => $reporteProgramado->proxima_ejecucion
        ]);
    }

    /**
     * Genera los datos del reporte usando el mapper
     */
    private static function generarDatosReporte(ReportePersonalizado $reporte): array
    {
        $cacheKey = "scheduled_report:{$reporte->id_reporte}:" . now()->format('Y-m-d-H');
        
        return ReporteCacheService::remember($cacheKey, function() use ($reporte) {
            return ReporteTablaMapper::generarConsulta(
                $reporte->modelo_base,
                $reporte->columnas_seleccionadas ?? [],
                $reporte->filtros ?? [],
                $reporte->ordenamiento['columna'] ?? null,
                $reporte->ordenamiento['direccion'] ?? 'asc',
                1,
                10000 // Límite alto para reportes programados
            );
        }, 3600);
    }

    /**
     * Crea el archivo del reporte en el formato especificado
     */
    private static function crearArchivoReporte(ReportePersonalizado $reporte, array $datos, string $formato): string
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $nombreArchivo = "reporte_{$reporte->id_reporte}_{$timestamp}";

        switch (strtolower($formato)) {
            case 'excel':
                $nombreArchivo .= '.xlsx';
                $rutaArchivo = storage_path("app/reportes_programados/{$nombreArchivo}");
                
                // Intentar usar Excel, con fallback robusto
                $excelCreado = false;
                
                try {
                    // Verificar si Maatwebsite Excel está disponible
                    if (interface_exists('\Maatwebsite\Excel\Concerns\FromCollection') && 
                        class_exists('\App\Exports\ReporteExport')) {
                        
                        // Usar el helper de Laravel para resolver la facade
                        $excel = resolve('excel');
                        $export = new \App\Exports\ReporteExport($datos['datos'], $reporte->columnas_seleccionadas);
                        
                        $excel->store($export, "reportes_programados/{$nombreArchivo}");
                        $excelCreado = true;
                        
                        Log::info("Reporte Excel creado exitosamente: {$nombreArchivo}");
                    }
                } catch (\Throwable $e) {
                    Log::warning("Error al crear Excel con Maatwebsite: {$e->getMessage()}");
                }
                
                // Si no se pudo crear con Excel, usar fallback
                if (!$excelCreado) {
                    self::crearExcelBasico($datos['datos'], $reporte->columnas_seleccionadas, $rutaArchivo);
                    Log::info("Reporte CSV creado como fallback: {$nombreArchivo}");
                }
                break;

            case 'pdf':
                $nombreArchivo .= '.pdf';
                $rutaArchivo = storage_path("app/reportes_programados/{$nombreArchivo}");
                
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.pdf', [
                    'datos' => $datos['datos'],
                    'columnas' => ReporteTablaMapper::prepararEncabezados($reporte->columnas_seleccionadas),
                    'titulo' => $reporte->nombre,
                    'usuario' => 'Sistema Automatizado',
                    'filtros' => $reporte->filtros ?? []
                ]);
                
                $pdf->save($rutaArchivo);
                break;

            case 'csv':
                $nombreArchivo .= '.csv';
                $rutaArchivo = storage_path("app/reportes_programados/{$nombreArchivo}");
                
                self::crearArchivoCSV($datos['datos'], $reporte->columnas_seleccionadas, $rutaArchivo);
                break;

            default:
                throw new \InvalidArgumentException("Formato no soportado: {$formato}");
        }

        return $rutaArchivo;
    }

    /**
     * Crea un archivo CSV manualmente
     */
    private static function crearArchivoCSV(array $datos, array $columnas, string $rutaArchivo): void
    {
        $handle = fopen($rutaArchivo, 'w');
        
        // Escribir encabezados
        $encabezados = ReporteTablaMapper::prepararEncabezados($columnas);
        fputcsv($handle, array_values($encabezados));
        
        // Escribir datos
        foreach ($datos as $fila) {
            $filaCSV = [];
            foreach ($columnas as $columna) {
                $filaCSV[] = self::obtenerValorColumna($fila, $columna);
            }
            fputcsv($handle, $filaCSV);
        }
        
        fclose($handle);
    }

    /**
     * Crea un archivo Excel básico cuando Maatwebsite/Excel no está disponible
     */
    private static function crearExcelBasico(array $datos, array $columnas, string $rutaArchivo): void
    {
        // Crear un CSV que Excel puede abrir
        $handle = fopen($rutaArchivo, 'w');
        
        // Escribir BOM para UTF-8
        fwrite($handle, "\xEF\xBB\xBF");
        
        // Encabezados
        $encabezados = ReporteTablaMapper::prepararEncabezados($columnas);
        fputcsv($handle, array_values($encabezados), ';'); // Usar ; como separador para Excel
        
        // Datos
        foreach ($datos as $fila) {
            $filaExcel = [];
            foreach ($columnas as $columna) {
                $valor = self::obtenerValorColumna($fila, $columna);
                $filaExcel[] = $valor;
            }
            fputcsv($handle, $filaExcel, ';');
        }
        
        fclose($handle);
        
        // Renombrar a .xlsx para que Excel lo reconozca
        $xlsxPath = str_replace('.xlsx', '_temp.csv', $rutaArchivo);
        rename($rutaArchivo, $xlsxPath);
        rename($xlsxPath, $rutaArchivo);
    }

    /**
     * Obtiene el valor de una columna, manejando relaciones
     */
    private static function obtenerValorColumna($fila, string $columna)
    {
        if (strpos($columna, '.') !== false) {
            $partes = explode('.', $columna);
            $valor = $fila;
            
            foreach ($partes as $parte) {
                $valor = $valor[$parte] ?? null;
                if ($valor === null) break;
            }
            
            return $valor;
        }
        
        return $fila[$columna] ?? '';
    }

    /**
     * Envía el reporte por email
     */
    private static function enviarReportePorEmail(ReporteProgramado $reporteProgramado, string $rutaArchivo, $usuario): void
    {
        $reporte = $reporteProgramado->reporte;
        
        Mail::send('emails.reporte_programado', [
            'usuario' => $usuario,
            'reporte' => $reporte,
            'fecha_generacion' => now()->format('d/m/Y H:i:s')
        ], function ($message) use ($usuario, $reporte, $rutaArchivo) {
            $message->to($usuario->persona->correo, $usuario->persona->nombres)
                    ->subject("Reporte Programado: {$reporte->nombre}")
                    ->attach($rutaArchivo);
        });
    }

    /**
     * Guarda el archivo en el almacenamiento permanente
     */
    private static function guardarArchivoReporte(ReporteProgramado $reporteProgramado, string $rutaArchivo): void
    {
        $nombreArchivo = basename($rutaArchivo);
        $rutaDestino = "reportes_guardados/{$reporteProgramado->id}/{$nombreArchivo}";
        
        Storage::put($rutaDestino, file_get_contents($rutaArchivo));
        
        // Limpiar archivo temporal
        unlink($rutaArchivo);
    }

    /**
     * Calcula la próxima ejecución según la frecuencia
     */
    private static function calcularProximaEjecucion(ReporteProgramado $reporteProgramado, bool $esReintento = false): Carbon
    {
        $base = $esReintento ? now()->addMinutes(30) : now(); // Reintento en 30 min
        
        if ($esReintento) {
            return $base;
        }

        switch ($reporteProgramado->frecuencia) {
            case 'diario':
                return $base->addDay();
            case 'semanal':
                return $base->addWeek();
            case 'mensual':
                return $base->addMonth();
            case 'trimestral':
                return $base->addMonths(3);
            case 'anual':
                return $base->addYear();
            default:
                return $base->addDay();
        }
    }

    /**
     * Crea un nuevo reporte programado
     */
    public static function crearReporteProgramado(array $datos): ReporteProgramado
    {
        $reporteProgramado = ReporteProgramado::create([
            'id_reporte' => $datos['id_reporte'],
            'id_usuario' => $datos['id_usuario'],
            'frecuencia' => $datos['frecuencia'],
            'formato' => $datos['formato'] ?? 'excel',
            'enviar_email' => $datos['enviar_email'] ?? false,
            'guardar_archivo' => $datos['guardar_archivo'] ?? true,
            'activo' => true,
            'proxima_ejecucion' => self::calcularProximaEjecucionInicial($datos['frecuencia']),
            'total_ejecuciones' => 0,
            'intentos_fallidos' => 0
        ]);

        Log::info("Reporte programado creado", [
            'id' => $reporteProgramado->id,
            'reporte_id' => $datos['id_reporte'],
            'frecuencia' => $datos['frecuencia'],
            'proxima_ejecucion' => $reporteProgramado->proxima_ejecucion
        ]);

        return $reporteProgramado;
    }

    /**
     * Calcula la primera ejecución de un reporte programado
     */
    private static function calcularProximaEjecucionInicial(string $frecuencia): Carbon
    {
        switch ($frecuencia) {
            case 'diario':
                return now()->addDay()->setTime(8, 0); // 8:00 AM del día siguiente
            case 'semanal':
                return now()->next(Carbon::MONDAY)->setTime(8, 0); // Lunes a las 8:00 AM
            case 'mensual':
                return now()->addMonth()->startOfMonth()->setTime(8, 0); // Primer día del mes siguiente
            case 'trimestral':
                return now()->addMonths(3)->startOfMonth()->setTime(8, 0);
            case 'anual':
                return now()->addYear()->startOfYear()->setTime(8, 0);
            default:
                return now()->addDay()->setTime(8, 0);
        }
    }

    /**
     * Obtiene estadísticas de reportes programados
     */
    public static function obtenerEstadisticas(): array
    {
        return [
            'total_programados' => ReporteProgramado::where('activo', true)->count(),
            'ejecutados_hoy' => ReporteProgramado::where('ultima_ejecucion', '>=', now()->startOfDay())->count(),
            'fallidos_hoy' => ReporteProgramado::where('ultimo_estado', 'fallido')
                ->where('ultima_ejecucion', '>=', now()->startOfDay())->count(),
            'proximos_24h' => ReporteProgramado::where('activo', true)
                ->where('proxima_ejecucion', '<=', now()->addDay())->count(),
            'por_frecuencia' => ReporteProgramado::where('activo', true)
                ->selectRaw('frecuencia, COUNT(*) as total')
                ->groupBy('frecuencia')
                ->pluck('total', 'frecuencia')
                ->toArray()
        ];
    }

    /**
     * Limpia archivos antiguos de reportes programados
     */
    public static function limpiarArchivosAntiguos(int $diasAntiguedad = 30): void
    {
        $fechaLimite = now()->subDays($diasAntiguedad);
        $directorios = ['reportes_programados', 'reportes_guardados'];
        
        foreach ($directorios as $directorio) {
            $archivos = Storage::allFiles($directorio);
            $eliminados = 0;
            
            foreach ($archivos as $archivo) {
                $fechaArchivo = Carbon::createFromTimestamp(Storage::lastModified($archivo));
                
                if ($fechaArchivo->lt($fechaLimite)) {
                    Storage::delete($archivo);
                    $eliminados++;
                }
            }
            
            Log::info("Limpieza de archivos completada", [
                'directorio' => $directorio,
                'archivos_eliminados' => $eliminados
            ]);
        }
    }
}
