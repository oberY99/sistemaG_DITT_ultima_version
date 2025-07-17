<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ReporteExport;
use App\Models\ReportePersonalizado;
use App\Services\ReporteTablaMapper;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PDF;

class ReporteController extends Controller
{
    /**
     * Muestra la página del constructor de reportes personalizados
     */
    public function builder()
    {
        return view('reportes.builder');
    }
    
    /**
     * Obtiene la estructura de columnas disponibles para un modelo
     */
    public function obtenerColumnas(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'modelo' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'detalles' => $validator->errors()
            ], 422);
        }
        
        $modelo = $request->modelo;
        $columnas = ReporteTablaMapper::obtenerColumnasDisponibles($modelo);
        
        return response()->json(['columnas' => $columnas]);
    }

    /**
     * Guarda un reporte personalizado para el usuario actual
     */
    public function guardarReporte(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'modelo_base' => 'required|string',
            'columnas_seleccionadas' => 'required|array',
            'filtros' => 'nullable|array',
            'ordenamiento' => 'nullable|array',
            'es_publico' => 'nullable|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'detalles' => $validator->errors()
            ], 422);
        }
        
        try {
            // Crear o actualizar el reporte personalizado
            $reporte = null;
            if ($request->id_reporte) {
                $reporte = ReportePersonalizado::find($request->id_reporte);
                
                // Verificar que el reporte pertenece al usuario actual
                if (!$reporte || $reporte->id_usuario !== Auth::id()) {
                    return response()->json(['error' => 'No tienes permiso para modificar este reporte'], 403);
                }
                
                $reporte->update([
                    'nombre' => $request->nombre,
                    'descripcion' => $request->descripcion,
                    'modelo_base' => $request->modelo_base,
                    'columnas_seleccionadas' => $request->columnas_seleccionadas,
                    'filtros' => $request->filtros,
                    'ordenamiento' => $request->ordenamiento,
                    'es_publico' => $request->es_publico ?? false
                ]);
            } else {
                $reporte = ReportePersonalizado::create([
                    'id_usuario' => Auth::id(),
                    'nombre' => $request->nombre,
                    'descripcion' => $request->descripcion,
                    'modelo_base' => $request->modelo_base,
                    'columnas_seleccionadas' => $request->columnas_seleccionadas,
                    'filtros' => $request->filtros,
                    'ordenamiento' => $request->ordenamiento,
                    'es_publico' => $request->es_publico ?? false
                ]);
            }
            
            return response()->json([
                'success' => true,
                'mensaje' => 'Reporte guardado correctamente',
                'reporte' => $reporte
            ]);
            
        } catch (\Exception $e) {
            Log::error("Error al guardar reporte personalizado: " . $e->getMessage());
            return response()->json([
                'error' => 'Error al guardar el reporte',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene los reportes personalizados accesibles por el usuario actual
     */
    public function obtenerReportes(Request $request)
    {
        try {
            $reportes = ReportePersonalizado::accesiblesPorUsuario()
                ->with('usuario:id,name,email')
                ->get()
                ->map(function ($reporte) {
                    return [
                        'id' => $reporte->id_reporte,
                        'nombre' => $reporte->nombre,
                        'descripcion' => $reporte->descripcion,
                        'modelo_base' => $reporte->modelo_base,
                        'es_publico' => $reporte->es_publico,
                        'es_propio' => $reporte->id_usuario === Auth::id(),
                        'creado_por' => $reporte->usuario->name,
                        'fecha_creacion' => $reporte->created_at->format('d/m/Y'),
                        'fecha_actualizacion' => $reporte->updated_at->format('d/m/Y')
                    ];
                });
                
            return response()->json(['reportes' => $reportes]);
            
        } catch (\Exception $e) {
            Log::error("Error al obtener reportes personalizados: " . $e->getMessage());
            return response()->json([
                'error' => 'Error al obtener reportes',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Elimina un reporte personalizado
     */
    public function eliminarReporte(Request $request, $id)
    {
        try {
            $reporte = ReportePersonalizado::find($id);
            
            if (!$reporte) {
                return response()->json(['error' => 'Reporte no encontrado'], 404);
            }
            
            // Solo el propietario o admin puede eliminar
            if ($reporte->id_usuario !== Auth::id() && !Auth::user()->hasRole(['admin', 'super_admin'])) {
                return response()->json(['error' => 'No tienes permiso para eliminar este reporte'], 403);
            }
            
            // Soft delete
            $reporte->update(['activo' => false]);
            
            return response()->json([
                'success' => true,
                'mensaje' => 'Reporte eliminado correctamente'
            ]);
            
        } catch (\Exception $e) {
            Log::error("Error al eliminar reporte personalizado: " . $e->getMessage());
            return response()->json([
                'error' => 'Error al eliminar el reporte',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Exportar datos a Excel según los parámetros recibidos
     */
    public function exportarExcel(Request $request)
    {
        // Validar la solicitud
        $validator = Validator::make($request->all(), [
            'modelo' => 'required|string',
            'columnas' => 'required|array',
            'datos' => 'required|json',
            'incluir_relaciones' => 'boolean',
            'filtros' => 'nullable|json'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        // Obtener datos
        $modelo = $request->modelo;
        $columnas = $request->columnas;
        $datos = json_decode($request->datos, true);
        $incluirRelaciones = $request->boolean('incluir_relaciones', false);
        $filtros = $request->filtros ? json_decode($request->filtros, true) : null;
        
        // Generar nombre de archivo
        $timestamp = now()->format('YmdHis');
        $filename = "reporte_{$modelo}_{$timestamp}.xlsx";
        
        // Exportar a Excel
        return Excel::download(
            new ReporteExport($datos, $columnas, $incluirRelaciones),
            $filename
        );
    }
    
    /**
     * Exportar datos a PDF según los parámetros recibidos
     */
    public function exportarPDF(Request $request)
    {
        try {
            // Validar la solicitud
            $request->validate([
                'datos' => 'required|array',
                'columnas' => 'required|array',
                'titulo' => 'nullable|string|max:255',
                'filtros' => 'nullable|array'
            ]);
            
            // Obtener y decodificar los datos si vienen como JSON
            $datos = $request->input('datos');
            if (is_string($datos)) {
                $datos = json_decode($datos, true);
            }
            
            $columnas = $request->input('columnas');
            $titulo = $request->input('titulo', 'Reporte Personalizado');
            $filtros = $request->input('filtros', []);
            
            // Asegurarse de que los datos sean un array
            if (!is_array($datos)) {
                $datos = [];
            }
            
            // Transformar las columnas para que los encabezados sean legibles
            $encabezados = [];
            $columnasFinales = [];
            
            foreach ($columnas as $columna) {
                // Si es una columna de relación (contiene un punto), formatearla apropiadamente
                if (strpos($columna, '.') !== false) {
                    $partes = explode('.', $columna);
                    $relacion = str_replace('_', ' ', $partes[0]);
                    $campo = str_replace('_', ' ', $partes[1]);
                    $encabezados[$columna] = ucwords($relacion) . ': ' . ucwords($campo);
                } else {
                    $encabezados[$columna] = ucwords(str_replace('_', ' ', $columna));
                }
                $columnasFinales[] = $columna;
            }
            
            // Generar el PDF usando el facade proporcionado por barryvdh/laravel-dompdf
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.pdf', [
                'datos' => $datos,
                'columnas' => $encabezados,
                'columnas_keys' => $columnasFinales, // Pasar las claves originales
                'titulo' => $titulo,
                'usuario' => auth()->user()->name,
                'filtros' => $filtros
            ]);
            
            // Establecer opciones de visualización
            $pdf->setPaper('a4', 'landscape');
            
            // Descargar el PDF
            return $pdf->download($titulo . '_' . now()->format('Ymd_His') . '.pdf');
            
        } catch (\Exception $e) {
            // Registrar el error para depuración
            \Log::error('Error al generar PDF: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            // Devolver un mensaje de error
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cargar un reporte personalizado específico
     */
    public function cargarReporte($id)
    {
        try {
            $reporte = ReportePersonalizado::accesiblesPorUsuario()->find($id);
            
            if (!$reporte) {
                return response()->json(['error' => 'Reporte no encontrado o no tienes acceso'], 404);
            }
            
            return response()->json([
                'success' => true,
                'reporte' => $reporte
            ]);
            
        } catch (\Exception $e) {
            Log::error("Error al cargar reporte personalizado: " . $e->getMessage());
            return response()->json([
                'error' => 'Error al cargar el reporte',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }
}
