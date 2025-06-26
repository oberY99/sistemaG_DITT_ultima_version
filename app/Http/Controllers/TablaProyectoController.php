<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Escuela;
use App\Models\TipoProyecto;
use App\Models\EstadoProyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class TablaProyectoController extends Controller
{
    /**
     * Mostrar dashboard principal con tabla y estadísticas
     */
    public function index(Request $request)
    {
        try {
            // Filtros
            $query = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto'])
                ->where('activo', true);

            if ($request->filled('escuela')) {
                $query->where('id_escuela', $request->input('escuela'));
            }
            if ($request->filled('estado')) {
                $query->where('id_estado_proyecto', $request->input('estado'));
            }
            if ($request->filled('busqueda')) {
                $busqueda = $request->input('busqueda');
                $query->where(function($q) use ($busqueda) {
                    $q->where('titulo', 'like', "%$busqueda%")
                      ->orWhere('codigo', 'like', "%$busqueda%")
                      ->orWhereHas('escuela', function($sq) use ($busqueda) {
                          $sq->where('nombre', 'like', "%$busqueda%")
                             ->orWhere('abreviatura', 'like', "%$busqueda%") ;
                      })
                      ->orWhereHas('tipoProyecto', function($sq) use ($busqueda) {
                          $sq->where('nombre', 'like', "%$busqueda%") ;
                      });
                });
            }

            $proyectos = $query->orderBy('created_at', 'desc')
                ->paginate(10)
                ->appends($request->except('page'));

            // Listas para filtros
            $escuelas = Escuela::where('activo', true)->orderBy('nombre')->get();
            $estados = EstadoProyecto::orderBy('nombre')->get();

            // Estadísticas para los cards (opcional)
            $stats = [
                'total' => Proyecto::where('activo', true)->count(),
                'en_proceso' => $this->contarProyectosPorEstado(['proceso', 'desarrollo']),
                'finalizados' => $this->contarProyectosPorEstado(['finalizado', 'completado']),
                'presupuesto_total' => Proyecto::where('activo', true)->sum('presupuesto')
            ];

            return view('tabla-proyectos.index', compact('proyectos', 'escuelas', 'estados', 'stats'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al cargar dashboard: ' . $e->getMessage()]);
        }
    }

    /**
     * Mostrar detalles de un proyecto específico
     */
    public function show($id)
    {
        try {
            $proyecto = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto'])
                               ->findOrFail($id);

            return view('tabla-proyectos.show', compact('proyecto'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al cargar proyecto: ' . $e->getMessage()]);
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        try {
            $proyecto = Proyecto::findOrFail($id);
            
            // Obtener datos para selects
            $escuelas = Escuela::where('activo', true)->orderBy('nombre', 'asc')->get();
            $tiposProyecto = $this->obtenerTiposProyecto();
            $estadosProyecto = $this->obtenerEstadosProyecto();

            return view('tabla-proyectos.edit', compact('proyecto', 'escuelas', 'tiposProyecto', 'estadosProyecto'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al cargar proyecto: ' . $e->getMessage()]);
        }
    }

    /**
     * Actualizar proyecto existente
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'descripcion' => 'required|string',
            'resumen_ejecutivo' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'presupuesto' => 'nullable|numeric|min:0',
            'id_escuela' => 'required|exists:escuela,id_escuela',
            'id_tipo_proyecto' => 'nullable|exists:tipo_proyecto,id_tipo_proyecto',
            'id_estado_proyecto' => 'nullable|exists:estado_proyecto,id_estado_proyecto',
            'dni_docente' => 'required|string|max:20',
            'nombre_docente' => 'required|string|max:255',
            'correo_docente' => 'required|email|max:255',
        ], [
            'titulo.required' => 'El título del proyecto es obligatorio',
            'descripcion.required' => 'La descripción del proyecto es obligatoria',
            'resumen_ejecutivo.required' => 'El resumen ejecutivo es obligatorio',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
            'fecha_fin.after' => 'La fecha de fin debe ser posterior a la fecha de inicio',
            'id_escuela.required' => 'Debe seleccionar una escuela',
            'id_escuela.exists' => 'La escuela seleccionada no es válida',
            'presupuesto.numeric' => 'El presupuesto debe ser un número válido',
            'dni_docente.required' => 'El DNI del docente es obligatorio',
            'nombre_docente.required' => 'El nombre completo del docente es obligatorio',
            'correo_docente.required' => 'El correo del docente es obligatorio',
            'correo_docente.email' => 'El correo del docente debe ser válido'
        ]);

        try {
            DB::beginTransaction();

            $proyecto = Proyecto::findOrFail($id);
            $proyecto->fill($validated);
            $proyecto->save();

            DB::commit();

            return redirect()->route('tabla-proyectos.index')
                           ->with('success', 'Proyecto actualizado exitosamente');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Eliminar proyecto (soft delete)
     */
    public function destroy($id)
    {
        try {
            $proyecto = Proyecto::findOrFail($id);
            $proyecto->activo = false;
            $proyecto->save();

            return redirect()->route('tabla-proyectos.index')
                           ->with('success', 'Proyecto eliminado exitosamente');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al eliminar: ' . $e->getMessage()]);
        }
    }

    /**
     * Buscar proyectos (AJAX)
     */
    public function search(Request $request)
    {
        try {
            $term = $request->get('term');
            
            $proyectos = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto'])
                                ->activos()
                                ->where(function($query) use ($term) {
                                    $query->where('titulo', 'like', "%{$term}%")
                                          ->orWhere('codigo', 'like', "%{$term}%")
                                          ->orWhere('nombre_comercial', 'like', "%{$term}%")
                                          ->orWhere('nombre_docente', 'like', "%{$term}%");
                                })
                                ->limit(10)
                                ->get();

            return response()->json([
                'success' => true,
                'data' => $proyectos
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en búsqueda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar proyectos a Excel
     */
    public function exportar(Request $request)
    {
        try {
            $proyectos = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto'])
                                ->activos()
                                ->get();

            // Aquí puedes implementar la exportación usando Laravel Excel
            // Por ahora retornamos JSON para pruebas
            return response()->json([
                'success' => true,
                'message' => 'Función de exportación lista para implementar',
                'total' => $proyectos->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Filtrar proyectos por parámetros
     */
    public function filtrar(Request $request)
    {
        try {
            $query = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto'])->activos();

            // Filtros opcionales
            if ($request->filled('escuela')) {
                $query->where('id_escuela', $request->escuela);
            }

            if ($request->filled('estado')) {
                $query->where('id_estado_proyecto', $request->estado);
            }

            if ($request->filled('tipo')) {
                $query->where('id_tipo_proyecto', $request->tipo);
            }

            if ($request->filled('fecha_desde')) {
                $query->whereDate('fecha_inicio', '>=', $request->fecha_desde);
            }

            if ($request->filled('fecha_hasta')) {
                $query->whereDate('fecha_inicio', '<=', $request->fecha_hasta);
            }

            $proyectos = $query->orderBy('created_at', 'desc')->paginate(15);

            // Estadísticas filtradas
            $stats = [
                'total' => $query->count(),
                'en_proceso' => $this->contarProyectosPorEstado(['proceso', 'desarrollo']),
                'finalizados' => $this->contarProyectosPorEstado(['finalizado', 'completado']),
                'presupuesto_total' => $query->sum('presupuesto')
            ];

            return view('tabla-proyectos.index', compact('proyectos', 'stats'));

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al filtrar: ' . $e->getMessage()]);
        }
    }

    // ========== MÉTODOS PRIVADOS AUXILIARES ==========

    /**
     * Contar proyectos por estado
     */
    private function contarProyectosPorEstado($estados)
    {
        try {
            return Proyecto::activos()
                          ->whereHas('estadoProyecto', function($q) use ($estados) {
                              foreach ($estados as $estado) {
                                  $q->orWhere('nombre', 'like', "%{$estado}%");
                              }
                          })
                          ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Obtener tipos de proyecto de forma segura
     */
    private function obtenerTiposProyecto()
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('tipo_proyecto')) {
                return TipoProyecto::where('activo', true)->get();
            }
        } catch (\Exception $e) {
            // Si no existe la tabla, continuar
        }
        
        return collect([]);
    }

    /**
     * Obtener estados de proyecto de forma segura
     */
    private function obtenerEstadosProyecto()
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('estado_proyecto')) {
                return EstadoProyecto::where('activo', true)->get();
            }
        } catch (\Exception $e) {
            // Si no existe la tabla, continuar
        }
        
        return collect([]);
    }

    /**
     * Obtener resumen estadístico
     */
    public function estadisticas()
    {
        try {
            $stats = [
                'total_proyectos' => Proyecto::activos()->count(),
                'proyectos_por_escuela' => Proyecto::activos()
                                                  ->with('escuela')
                                                  ->get()
                                                  ->groupBy('escuela.nombre')
                                                  ->map->count(),
                'presupuesto_promedio' => Proyecto::activos()->avg('presupuesto'),
                'proyecto_mas_reciente' => Proyecto::activos()
                                                  ->latest('created_at')
                                                  ->first(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }
}