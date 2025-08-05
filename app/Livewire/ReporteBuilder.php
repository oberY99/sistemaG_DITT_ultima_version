<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use App\Services\ReporteTablaMapper;
use App\Models\Reporte;
use App\Exports\ReporteExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReporteBuilder extends Component
{
    // Propiedades para la selección básica del modelo y columnas
    public $modeloSeleccionado = '';
    public $columnasDisponibles = [];
    public $columnasSeleccionadas = [];
    public $modelosDisponibles = [];
    public $resultados = [];
    public $totalRegistros = 0;
    public $filaExpandida = null;

    // Propiedades para relaciones
    public $relacionesDisponibles = [];
    public $relacionesSeleccionadas = [];
    public $relacionesParaSeleccion = [];
    public $columnasRelacion = [];

    // Propiedades para filtros
    public $filtros = [];
    public $operadoresDisponibles = [
        '=' => 'Igual a',
        '!=' => 'Diferente de',
        '>' => 'Mayor que',
        '>=' => 'Mayor o igual que',
        '<' => 'Menor que',
        '<=' => 'Menor o igual que',
        'LIKE' => 'Contiene',
        'NOT LIKE' => 'No contiene',
        'IS NULL' => 'Está vacío',
        'IS NOT NULL' => 'No está vacío',
        'IN' => 'Está en lista',
    ];

    // Propiedades para guardado de reportes
    public $tituloReporte = '';
    public $descripcionReporte = '';
    public $esPublico = false;
    public $reporteId = null;
    public $reportesGuardados = [];

    // Propiedades para paginación
    public $paginaActual = 1;
    public $porPagina = 10;

    // Propiedades para ordenamiento
    public $ordenarPor = null;
    public $ordenDireccion = 'asc';

    // Propiedades para visualización
    public $mostrarFormGuardar = false;
    public $cargandoReporte = false;
    public $mensajeExito = '';
    public $errorMensaje = '';

    // 🚀 NUEVAS PROPIEDADES PARA MEJORAS UX AVANZADAS
    public $vistaActual = 'constructor'; // constructor, vista_previa, resultados
    public $modoVisualizacion = 'tabla'; // tabla, tarjetas, grafico
    public $temaInterfaz = 'claro'; // claro, oscuro
    public $filtrosInteligentes = true;
    public $autocompletado = true;
    public $guardadoAutomatico = false;
    public $mostrarAyuda = false;
    public $historialAcciones = [];
    public $columnasOrdenadas = [];
    public $filtrosRapidos = [];
    public $configuracionAvanzada = [
        'mostrar_totales' => false,
        'agrupar_por' => null,
        'limite_registros' => 1000,
        'formato_fechas' => 'Y-m-d',
        'mostrar_indices' => true,
        'exportar_con_filtros' => true
    ];

    // Propiedades para analytics del reporte
    public $estadisticasReporte = [
        'tiempo_generacion' => 0,
        'registros_procesados' => 0,
        'consultas_ejecutadas' => 0,
        'memoria_utilizada' => 0
    ];

    /**
     * Se ejecuta cuando el componente se inicializa.
     * @param int|null $reporteId ID del reporte a cargar si existe
     */
    public function mount($reporteId = null)
    {
        // Inicializar el mapper de tablas que contiene la lógica de mapeo
        $mapper = new ReporteTablaMapper();
        $this->modelosDisponibles = $mapper->getModelosDisponibles();

        // Si se proporciona un ID de reporte, intentamos cargarlo
        if ($reporteId) {
            $this->cargarReporteGuardado($reporteId);
        } else {
            // Inicializar con un filtro vacío por defecto
            $this->agregarFiltro();
        }

        // Cargar los reportes guardados que pueden ser accedidos por el usuario
        $this->cargarReportesGuardados();
    }

    /**
     * Carga los reportes guardados accesibles para el usuario actual
     */
    public function cargarReportesGuardados()
    {
        // Obtener reportes propios y públicos
        $this->reportesGuardados = ReporteTablaMapper::obtenerReportesGuardados(Auth::id())
            ->toArray();
    }

    /**
     * Carga un reporte guardado por su ID
     * @param int $id ID del reporte a cargar
     */
    public function cargarReporteGuardado($id)
    {
        try {
            // Verificar si el reporte existe y si el usuario tiene acceso
            $reporte = Reporte::findOrFail($id);

            // Verificar si el usuario tiene acceso a este reporte
            if (!$reporte->es_publico && $reporte->usuario_id != Auth::id()) {
                throw new \Exception('No tiene acceso a este reporte.');
            }

            // Cargar la configuración del reporte
            $this->reporteId = $reporte->id;
            $this->tituloReporte = $reporte->titulo;
            $this->descripcionReporte = $reporte->descripcion;
            $this->esPublico = (bool)$reporte->es_publico;
            $this->modeloSeleccionado = $reporte->modelo;
            // Los casts del modelo se encargan de la conversión automática
            $this->filtros = $reporte->filtros ?: [];
            $this->ordenarPor = $reporte->orden_columna ?? null;
            $this->ordenDireccion = $reporte->orden_direccion ?? 'asc';

            // Si no hay filtros, agregar uno vacío por defecto
            if (empty($this->filtros)) {
                $this->agregarFiltro();
            }

            // Cargar columnas y relaciones disponibles
            $this->cargarColumnasYRelaciones();

            // Cargar las columnas y relaciones seleccionadas
            // Los casts del modelo se encargan de la conversión automática
            $this->columnasSeleccionadas = $reporte->columnas ?: [];

            // Extraer relaciones de las columnas seleccionadas
            $this->relacionesSeleccionadas = [];
            foreach ($this->columnasSeleccionadas as $columna) {
                if (strpos($columna, '.') !== false) {
                    $relacion = explode('.', $columna)[0];
                    if (!in_array($relacion, $this->relacionesSeleccionadas)) {
                        $this->relacionesSeleccionadas[] = $relacion;
                    }
                }
            }

            // Cargar columnas de relaciones
            if (!empty($this->relacionesSeleccionadas)) {
                $this->updatedRelacionesSeleccionadas($this->relacionesSeleccionadas);
            }

            // Generar el reporte
            $this->generarReporte();

            // Notificar al usuario que el reporte se cargó correctamente
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Reporte cargado correctamente.'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el reporte: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Se ejecuta automáticamente cuando la propiedad $modeloSeleccionado cambia.
     */
    public function updatedModeloSeleccionado($value)
    {
        // LOG: Cambio de modelo seleccionado
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] ReporteBuilder - updatedModeloSeleccionado', [
            'modelo_anterior' => $this->modeloSeleccionado,
            'modelo_nuevo' => $value
        ]);
        
        $this->resetearSelecciones();

        if ($value) {
            $this->cargarColumnasYRelaciones();
        } else {
            $this->resetearSelecciones();
        }
    }

    /**
     * Carga las columnas y relaciones disponibles para el modelo seleccionado
     */
    protected function cargarColumnasYRelaciones()
    {
        try {
            // Cargar columnas disponibles y relaciones usando métodos estáticos
            $this->columnasDisponibles = ReporteTablaMapper::getColumnasDisponibles($this->modeloSeleccionado);
            $this->relacionesDisponibles = ReporteTablaMapper::getRelacionesDisponibles($this->modeloSeleccionado);

            // SIEMPRE limpiar selecciones previas (excepto cuando se carga un reporte guardado)
            if (!$this->reporteId) {
                $this->columnasSeleccionadas = [];
                $this->relacionesSeleccionadas = [];
                $this->columnasRelacion = [];
                $this->resultados = [];
                $this->totalRegistros = 0;
                $this->filaExpandida = null;
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar columnas y relaciones: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Resetea todas las selecciones y resultados
     */
    protected function resetearSelecciones()
    {
        $this->columnasDisponibles = [];
        $this->columnasSeleccionadas = [];
        $this->relacionesDisponibles = [];
        $this->relacionesSeleccionadas = [];
        $this->columnasRelacion = [];
        $this->resultados = [];
        $this->totalRegistros = 0;
        $this->filaExpandida = null;
        $this->filtros = [['campo' => '', 'operador' => '=', 'valor' => '']];
        $this->ordenarPor = null;
        $this->ordenDireccion = 'asc';
    }

    /**
     * Evento que se dispara al cambiar una relación seleccionada
     */
    /**
     * Método que se ejecuta cuando se actualiza columnasSeleccionadas
     * 
     * NOTA: Esta función NO debe alterar columnasSeleccionadas directamente
     * Solo debe actualizar relacionesSeleccionadas si hay conflictos
     */
    public function updatedColumnasSeleccionadas($value)
    {
        // LOG: Registro de cambio en columnas seleccionadas
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] ReporteBuilder - updatedColumnasSeleccionadas', [
            'columnas_seleccionadas' => $this->columnasSeleccionadas,
            'nuevo_valor' => $value
        ]);

        // Defensive coding: Aseguramos que siempre sea un array limpio.
        $this->columnasSeleccionadas = array_values(is_array($this->columnasSeleccionadas) ? $this->columnasSeleccionadas : []);

        // LOG: Después de limpieza
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] ReporteBuilder - columnasSeleccionadas después de limpieza', [
            'columnas_finales' => $this->columnasSeleccionadas
        ]);

        // Lógica de UX eliminada. El ReporteTablaMapper ahora es responsable de manejar la precarga de relaciones.
    }

    /**
     * Método que se ejecuta cuando se actualiza relacionesSeleccionadas
     */
    public function updatedRelacionesSeleccionadas($value)
    {
        // LOG: Registro de cambio en relaciones seleccionadas
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] ReporteBuilder - updatedRelacionesSeleccionadas', [
            'relaciones_seleccionadas' => $this->relacionesSeleccionadas,
            'nuevo_valor' => $value,
            'tiene_resumen' => is_array($this->relacionesSeleccionadas) && in_array('resumen', $this->relacionesSeleccionadas)
        ]);

        // Sincronizamos la lista de relaciones para la UI con la selección actual.
        $this->relacionesParaSeleccion = $this->relacionesSeleccionadas;

        // Defensive coding: Aseguramos que siempre sea un array limpio.
        $this->relacionesSeleccionadas = array_values(is_array($this->relacionesSeleccionadas) ? $this->relacionesSeleccionadas : []);

        // LOG: Después de limpieza
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] ReporteBuilder - relacionesSeleccionadas después de limpieza', [
            'relaciones_finales' => $this->relacionesSeleccionadas,
            'para_seleccion' => $this->relacionesParaSeleccion
        ]);

        // Lógica de UX mejorada: Solo deseleccionar columnas individuales para relaciones de tipo colección (HasMany, etc.)
        // que se renderizan como tablas anidadas. Las relaciones HasOne/BelongsTo deben conservar sus columnas.
        $relacionesDisponibles = ReporteTablaMapper::obtenerRelaciones($this->modeloSeleccionado);

        foreach ($this->relacionesSeleccionadas as $relacion) {
            if (isset($relacionesDisponibles[$relacion])) {
                $tipoRelacion = $relacionesDisponibles[$relacion]['tipo'];

                // Solo para relaciones que son colecciones, eliminamos las columnas individuales para no duplicar datos
                if (in_array($tipoRelacion, ['HasMany', 'BelongsToMany', 'HasManyThrough'])) {
                    $this->columnasSeleccionadas = array_filter($this->columnasSeleccionadas, function ($columna) use ($relacion) {
                        return strpos($columna, $relacion . '.') !== 0;
                    });
                }
            }
        }

        // Lógica original: Cargar las columnas de las relaciones seleccionadas para la UI
        $this->columnasRelacion = []; // Limpiar para reconstruir
        if (!empty($this->relacionesSeleccionadas)) {
            foreach ($this->relacionesSeleccionadas as $relacion) {
                $this->columnasRelacion[$relacion] = ReporteTablaMapper::getColumnasRelacion($this->modeloSeleccionado, $relacion);
            }
        }
    }

    /**
     * Agrega un nuevo filtro vacío
     */
    public function agregarFiltro()
    {
        $this->filtros[] = ['campo' => '', 'operador' => '=', 'valor' => ''];
    }

    /**
     * Elimina un filtro específico por índice
     */
    public function eliminarFiltro($index)
    {
        if (isset($this->filtros[$index])) {
            unset($this->filtros[$index]);
            $this->filtros = array_values($this->filtros); // Reindexar el array
        }
    }

    /**
     * Guarda el reporte actual como un reporte personalizado
     */
    public function guardarReporte()
    {
        $this->validate([
            'tituloReporte' => 'required|string|max:255',
            'descripcionReporte' => 'nullable|string',
            'modeloSeleccionado' => 'required|string',
            'columnasSeleccionadas' => 'required|array|min:1',
        ]);

        try {
            // Filtrar filtros vacíos
            $filtrosValidos = array_filter($this->filtros, function($filtro) {
                return !empty($filtro['campo']);
            });

            // Preparar los datos del reporte
            $datosReporte = [
                'id' => $this->reporteId,
                'titulo' => $this->tituloReporte,
                'descripcion' => $this->descripcionReporte,
                'modelo' => $this->modeloSeleccionado,
                'columnas' => $this->columnasSeleccionadas,
                'filtros' => $filtrosValidos,
                'orden_columna' => $this->ordenarPor,
                'orden_direccion' => $this->ordenDireccion,
                'es_publico' => $this->esPublico,
                'usuario_id' => Auth::id()
            ];

            // Usar el método del servicio para guardar el reporte
            $reporte = ReporteTablaMapper::guardarConfiguracionReporte($datosReporte);

            // Actualizar el ID del reporte si es nuevo
            if (!$this->reporteId) {
                $this->reporteId = $reporte->id;
            }

            $mensaje = $this->reporteId ? 'Reporte actualizado correctamente.' : 'Reporte guardado correctamente.';

            // Actualizar la lista de reportes guardados
            $this->cargarReportesGuardados();

            // Cerrar el formulario de guardado y mostrar mensaje
            $this->mostrarFormGuardar = false;
            $this->mensajeExito = $mensaje;

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => $mensaje
            ]);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al guardar el reporte: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Elimina un reporte guardado
     */
    public function eliminarReporteGuardado($id)
    {
        try {
            $reporte = Reporte::findOrFail($id);

            // Verificar que el usuario tenga permiso para eliminar este reporte
            if (!$reporte->puedeModificar(Auth::id())) {
                throw new \Exception('No tiene permiso para eliminar este reporte.');
            }

            $reporte->delete();

            // Si el reporte eliminado es el que está actualmente cargado, resetear
            if ($this->reporteId == $id) {
                $this->reporteId = null;
                $this->tituloReporte = '';
                $this->descripcionReporte = '';
                $this->esPublico = false;
            }

            // Actualizar la lista de reportes guardados
            $this->cargarReportesGuardados();

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Reporte eliminado correctamente.'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar el reporte: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * 📈 Genera el reporte consultando la base de datos con las selecciones del usuario.
     * ✅ MEJORADO: Con analytics, estadísticas de rendimiento y registro de acciones
     */
    public function generarReporte()
    {
        // LOG: Inicio de generación de reporte
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] ReporteBuilder - generarReporte - Inicio', [
            'modelo_seleccionado' => $this->modeloSeleccionado,
            'columnas_seleccionadas' => $this->columnasSeleccionadas,
            'relaciones_seleccionadas' => $this->relacionesSeleccionadas,
            'filtros' => $this->filtros
        ]);
        // 🕰️ Iniciar medición de tiempo
        $tiempoInicio = microtime(true);

        // Limpiar errores previos
        $this->errorMensaje = '';
        $this->resultados = [];
        $this->totalRegistros = 0;

        // Validaciones
        if (empty($this->modeloSeleccionado)) {
            $this->errorMensaje = 'Por favor, seleccione un módulo para el reporte.';
            return;
        }
        if (empty($this->columnasSeleccionadas)) {
            $this->errorMensaje = 'Debe seleccionar al menos una columna para generar el reporte.';
            return;
        }

        $this->cargandoReporte = true;

        // 📊 Habilitar query log para analytics
        if ($this->configuracionAvanzada['mostrar_indices']) {
            DB::enableQueryLog();
        }

        try {
            // Filtrar filtros vacíos
            $filtrosValidos = array_filter($this->filtros, function($filtro) {
                return !empty($filtro['campo']);
            });

            // 📝 Registrar acción de generación
            $this->registrarAccion('generar_reporte', [
                'modelo' => $this->modeloSeleccionado,
                'columnas_count' => count($this->columnasSeleccionadas),
                'filtros_count' => count($filtrosValidos),
                'pagina' => $this->paginaActual
            ]);

            // Llamar al servicio para generar la consulta
            // LOG: Antes de generar consulta
            \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] ReporteBuilder - generarReporte - Antes de generarConsulta', [
                'columnas_seleccionadas' => $this->columnasSeleccionadas,
                'relaciones_seleccionadas' => $this->relacionesSeleccionadas
            ]);
            
            $resultado = ReporteTablaMapper::generarConsulta(
                $this->modeloSeleccionado,
                $this->columnasSeleccionadas,
                $filtrosValidos,
                $this->ordenarPor,
                $this->ordenDireccion,
                $this->paginaActual,
                $this->porPagina
            );

            // Asignar los resultados
            $this->resultados = $resultado['resultados'];
            $this->totalRegistros = $resultado['total'];

            // 📊 Actualizar estadísticas de rendimiento
            $this->actualizarEstadisticas($tiempoInicio, $this->totalRegistros);

            // 🎉 Cambiar a vista de resultados automáticamente
            if (!empty($this->resultados)) {
                $this->vistaActual = 'resultados';
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'success',
                    'mensaje' => "Reporte generado exitosamente: {$this->totalRegistros} registros encontrados en {$this->estadisticasReporte['tiempo_generacion']}ms"
                ]);
            } else {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'info',
                    'mensaje' => 'La consulta no arrojó resultados. Intente ajustar los filtros.'
                ]);
            }

        } catch (\Exception $e) {
            // 🚨 Registrar error en el historial
            $this->registrarAccion('error_reporte', [
                'error' => $e->getMessage(),
                'modelo' => $this->modeloSeleccionado
            ]);

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al generar el reporte: ' . $e->getMessage()
            ]);
        } finally {
            $this->cargandoReporte = false;

            // 📊 Deshabilitar query log
            if ($this->configuracionAvanzada['mostrar_indices']) {
                DB::disableQueryLog();
            }
        }
    }

    /**
     * Cambia la página actual de resultados
     */
    public function cambiarPagina($pagina)
    {
        $this->paginaActual = $pagina;
        $this->generarReporte();
    }

    /**
     * Cambia el ordenamiento de los resultados
     */
    public function ordenar($columna)
    {
        // Si ya estamos ordenando por esta columna, invertir dirección
        if ($this->ordenarPor === $columna) {
            $this->ordenDireccion = $this->ordenDireccion === 'asc' ? 'desc' : 'asc';
        } else {
            $this->ordenarPor = $columna;
            $this->ordenDireccion = 'asc';
        }

        // Regenerar el reporte con el nuevo orden
        $this->generarReporte();
    }

    /**
     * Prepara datos para exportación
     */
    public function prepararDatosExportacion()
    {
        // Filtrar filtros vacíos
        $filtrosValidos = array_filter($this->filtros, function ($filtro) {
            return !empty($filtro['campo']);
        });

        // Obtener todos los resultados sin paginación, activando el modo exportación
        $resultado = ReporteTablaMapper::generarConsulta(
            $this->modeloSeleccionado,
            $this->columnasSeleccionadas,
            $filtrosValidos,
            $this->ordenarPor,
            $this->ordenDireccion,
            1,    // Página inicial
            -1,   // Sin paginación para obtener todos los registros
            true  // ¡Activar modo exportación!
        );

        // Preparar encabezados legibles para las columnas que realmente existen en los datos exportados
        $columnasParaExportar = $this->columnasSeleccionadas;
        if (isset($resultado['resultados']) && $resultado['resultados']->isNotEmpty()) {
            $primerResultado = $resultado['resultados']->first();
            // Asegurarnos que el primer resultado sea un array para usar array_key_exists
            $primerResultadoArray = is_object($primerResultado) ? (array)$primerResultado : $primerResultado;

            $columnasParaExportar = array_filter($this->columnasSeleccionadas, function ($col) use ($primerResultadoArray) {
                return array_key_exists($col, $primerResultadoArray);
            });
        }
        $encabezados = ReporteTablaMapper::prepararEncabezados($columnasParaExportar);

        return [
            'datos' => $resultado['resultados'],
            'columnas' => $encabezados,
            'titulo' => $this->tituloReporte ?: 'Reporte ' . date('Y-m-d'),
            'filtros' => $filtrosValidos,
            'incluirRelaciones' => !empty($this->relacionesSeleccionadas)
        ];
    }

    /**
     * Obtiene encabezados legibles para las columnas seleccionadas
     * @deprecated Use ReporteTablaMapper::prepararEncabezados() instead
     */
    protected function obtenerEncabezadosLegibles()
    {
        return ReporteTablaMapper::prepararEncabezados($this->columnasSeleccionadas);
    }

    /**
     * Exporta el reporte a Excel usando PhpSpreadsheet directamente
     */
    public function exportarExcel()
    {
        try {
            $datos = $this->prepararDatosExportacion();

            // Crear una nueva instancia de Spreadsheet
                        $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Agregar título
            $sheet->setCellValue('A1', $datos['titulo']);
            $sheet->mergeCells('A1:' . chr(65 + count($datos['columnas']) - 1) . '1');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

            // Agregar información del usuario
            $sheet->setCellValue('A2', 'Generado por: ' . Auth::user()->name);
            $sheet->mergeCells('A2:' . chr(65 + count($datos['columnas']) - 1) . '2');

            // Agregar fecha de generación
            $sheet->setCellValue('A3', 'Fecha: ' . now()->format('Y-m-d H:i:s'));
            $sheet->mergeCells('A3:' . chr(65 + count($datos['columnas']) - 1) . '3');

            // Agregar encabezados
            $col = 'A';
            foreach ($datos['columnas'] as $encabezado) {
                $sheet->setCellValue($col . '5', $encabezado);
                $sheet->getStyle($col . '5')->getFont()->setBold(true);
                $sheet->getColumnDimension($col)->setAutoSize(true);
                $col++;
            }

            // Agregar datos
            $fila = 6;
            foreach ($datos['datos'] as $item) {
                $col = 'A';
                foreach (array_keys($datos['columnas']) as $campo) {
                    $value = '';
                    // Soporte para claves tipo 'relacion.campo'
                    if (strpos($campo, '.') !== false) {
                        $parts = explode('.', $campo);
                        $rel = $parts[0];
                        $attr = $parts[1];
                        if (isset($item[$rel]) && is_array($item[$rel]) && isset($item[$rel][$attr])) {
                            $value = $item[$rel][$attr];
                        } elseif (isset($item[$campo])) {
                            // Por si acaso el campo viene plano
                            $value = $item[$campo];
                        } else {
                            $value = '';
                        }
                    } else {
                        $value = $item[$campo] ?? '';
                    }
                    // Convertir arrays/objetos a string
                    if (is_array($value) || is_object($value)) {
                        $value = json_encode($value);
                    }
                    $sheet->setCellValue($col . $fila, $value);
                    // Aplicar ajuste de texto para que los saltos de línea (\n) funcionen
                    $sheet->getStyle($col . $fila)->getAlignment()->setWrapText(true);
                    $col++;
                }
                $fila++;
            }

            // Ajustar el ancho de las columnas
            foreach (range('A', $col) as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Crear el writer
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

            // Generar un nombre de archivo único
            $fileName = Str::slug($datos['titulo']) . '_' . now()->format('YmdHis') . '.xlsx';
            $filePath = storage_path('app/public/' . $fileName);

            // Guardar el archivo
            $writer->save($filePath);

            // Devolver el archivo para descarga
            return response()->download($filePath, $fileName)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al exportar a Excel: ' . $e->getMessage()
            ]);

            // Si estamos en modo de desarrollo, mostrar el error completo
            if (config('app.debug')) {
                throw $e;
            }

            return null;
        }
    }

    /**
     * Exporta el reporte a PDF
     */
    public function exportarPDF()
    {
        $datos = $this->prepararDatosExportacion();

        // Generar un nombre de archivo único
        $fileName = Str::slug($datos['titulo']) . '_' . now()->format('YmdHis') . '.pdf';

        // Generar el PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.pdf', [
            'datos' => $datos['datos'],
            'columnas' => $datos['columnas'],
            'titulo' => $datos['titulo'],
            'usuario' => Auth::user()->name,
            'filtros' => $datos['filtros']
        ]);

        // Establecer opciones de visualización para paisaje
        $pdf->setPaper('a4', 'landscape');

        // Retornar la respuesta de descarga
        return response()->streamDownload(function() use ($pdf) {
            echo $pdf->output();
        }, $fileName);
    }

    // 🚀 MÉTODOS AVANZADOS PARA MEJORAS UX

    /**
     * Cambia la vista actual del constructor
     */
    public function cambiarVista($vista)
    {
        $this->vistaActual = $vista;
        $this->registrarAccion('cambio_vista', ['vista' => $vista]);
    }

    /**
     * Cambia el modo de visualización de resultados
     */
    public function cambiarModoVisualizacion($modo)
    {
        $this->modoVisualizacion = $modo;
        $this->registrarAccion('cambio_modo', ['modo' => $modo]);
    }

    /**
     * Alterna el tema de la interfaz
     */
    public function alternarTema()
    {
        $this->temaInterfaz = $this->temaInterfaz === 'claro' ? 'oscuro' : 'claro';
        $this->registrarAccion('cambio_tema', ['tema' => $this->temaInterfaz]);
    }

    /**
     * Reordena columnas mediante drag & drop
     */
    public function reordenarColumnas($columnasOrdenadas)
    {
        $this->columnasSeleccionadas = $columnasOrdenadas;
        $this->registrarAccion('reorden_columnas', ['columnas' => $columnasOrdenadas]);
    }

    /**
     * Aplica filtro rápido predefinido
     */
    public function aplicarFiltroRapido($tipo)
    {
        switch ($tipo) {
            case 'activos':
                $this->filtros = [['campo' => 'activo', 'operador' => '=', 'valor' => '1']];
                break;
            case 'recientes':
                $this->filtros = [['campo' => 'created_at', 'operador' => '>=', 'valor' => now()->subDays(30)->format('Y-m-d')]];
                break;
            case 'este_mes':
                $this->filtros = [['campo' => 'created_at', 'operador' => '>=', 'valor' => now()->startOfMonth()->format('Y-m-d')]];
                break;
        }
        $this->generarReporte();
        $this->registrarAccion('filtro_rapido', ['tipo' => $tipo]);
    }

    /**
     * Duplica el reporte actual
     */
    public function duplicarReporte()
    {
        $this->reporteId = null;
        $this->tituloReporte = 'Copia de ' . $this->tituloReporte;
        $this->registrarAccion('duplicar_reporte');
    }

    /**
     * Exporta configuración del reporte como JSON
     */
    public function exportarConfiguracion()
    {
        $configuracion = [
            'modelo' => $this->modeloSeleccionado,
            'columnas' => $this->columnasSeleccionadas,
            'relaciones' => $this->relacionesSeleccionadas,
            'filtros' => $this->filtros,
            'ordenamiento' => [
                'columna' => $this->ordenarPor,
                'direccion' => $this->ordenDireccion
            ],
            'configuracion_avanzada' => $this->configuracionAvanzada
        ];

        $fileName = Str::slug($this->tituloReporte ?: 'reporte') . '_config_' . now()->format('YmdHis') . '.json';

        return response()->streamDownload(function() use ($configuracion) {
            echo json_encode($configuracion, JSON_PRETTY_PRINT);
        }, $fileName, ['Content-Type' => 'application/json']);
    }

    /**
     * Registra una acción en el historial
     */
    private function registrarAccion($accion, $datos = [])
    {
        $this->historialAcciones[] = [
            'accion' => $accion,
            'datos' => $datos,
            'timestamp' => now()->format('H:i:s')
        ];

        // Mantener solo las últimas 50 acciones
        if (count($this->historialAcciones) > 50) {
            array_shift($this->historialAcciones);
        }
    }

    /**
     * Obtiene sugerencias inteligentes para filtros
     */
    public function obtenerSugerenciasFiltros($campo)
    {
        if (!$this->filtrosInteligentes || !$this->modeloSeleccionado) {
            return [];
        }

        try {
            $modelo = $this->modeloSeleccionado;
            $tabla = (new $modelo)->getTable();

            // Obtener valores únicos más comunes para el campo
            $sugerencias = DB::table($tabla)
                ->select($campo)
                ->where($campo, '!=', '')
                ->whereNotNull($campo)
                ->groupBy($campo)
                ->orderByRaw('COUNT(*) DESC')
                ->limit(10)
                ->pluck($campo)
                ->toArray();

            return $sugerencias;
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Actualiza estadísticas del reporte
     */
    private function actualizarEstadisticas($tiempoInicio, $registros = 0)
    {
        $this->estadisticasReporte = [
            'tiempo_generacion' => round((microtime(true) - $tiempoInicio) * 1000, 2), // en ms
            'registros_procesados' => $registros,
            'consultas_ejecutadas' => DB::getQueryLog() ? count(DB::getQueryLog()) : 0,
            'memoria_utilizada' => round(memory_get_usage(true) / 1024 / 1024, 2) // en MB
        ];
    }

    /**
     * Renderiza el componente.
     */
    public function render()
    {
        return view('livewire.reporte-builder');
    }

    /**
     * Limpia la caché de los modelos disponibles para el constructor de reportes.
     */
    public function refrescarModelos()
    {
        // Intenta limpiar la caché utilizando varias claves comunes.
        // Esto es necesario porque el ReporteCacheService tiene su propia lógica de caché.
        Cache::forget('reporte_modelos_disponibles');
        Cache::forget('report_builder_models');
        Cache::forget('mapeador_tablas');
        Cache::forget('modelos_disponibles_reportes');

        // Dispara una alerta de éxito y recarga la página para aplicar los cambios.
        $this->dispatch('show-alert', [
            'type' => 'success',
            'title' => 'Caché Refrescada',
            'message' => 'La lista de modelos ha sido actualizada. La página se recargará en un momento.'
        ]);

        $this->js('setTimeout(() => { window.location.reload(); }, 1500)');
    }
}
