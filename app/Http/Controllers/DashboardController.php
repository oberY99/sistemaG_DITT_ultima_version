<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Proyecto;
use App\Models\Escuela;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Estadísticas de usuarios (tu código existente)
            $totalUsuarios = Usuario::count();
            $usuariosActivos = Usuario::where('estado', true)->count();
            $usuariosInactivos = Usuario::where('estado', false)->count();
            
            // Usuarios recientes para mostrar actividad (tu código existente)
            $usuariosRecientes = Usuario::with('persona')
                                       ->orderBy('created_at', 'desc')
                                       ->limit(5)
                                       ->get();

            // 🚀 NUEVAS ESTADÍSTICAS DE PROYECTOS
            $totalProyectos = Proyecto::where('activo', true)->count();
            $proyectosEsteMes = Proyecto::whereMonth('created_at', now()->month)
                                      ->whereYear('created_at', now()->year)
                                      ->where('activo', true)
                                      ->count();
            
            $proyectosRecientes = Proyecto::with(['escuela'])
                                        ->where('activo', true)
                                        ->orderBy('created_at', 'desc')
                                        ->limit(10)
                                        ->get();

            // Estadísticas adicionales
            $estadisticas = [
                'usuarios_activos' => $usuariosActivos,
                'usuarios_inactivos' => $usuariosInactivos,
                'proyectos_este_mes' => $proyectosEsteMes,
                'total_escuelas' => Escuela::where('activo', true)->count(),
                'proyectos_por_escuela' => $this->getProyectosPorEscuela(),
            ];

            return view('dashboard', compact(
                'totalUsuarios', 
                'usuariosActivos', 
                'usuariosInactivos',
                'usuariosRecientes',
                'totalProyectos',
                'proyectosEsteMes',
                'proyectosRecientes',
                'estadisticas'
            ));

        } catch (\Exception $e) {
            Log::error('Error en dashboard: ' . $e->getMessage());
            
            // Valores por defecto en caso de error
            return view('dashboard', [
                'totalUsuarios' => 0,
                'usuariosActivos' => 0,
                'usuariosInactivos' => 0,
                'usuariosRecientes' => collect(),
                'totalProyectos' => 0,
                'proyectosEsteMes' => 0,
                'proyectosRecientes' => collect(),
                'estadisticas' => [
                    'usuarios_activos' => 0,
                    'usuarios_inactivos' => 0,
                    'proyectos_este_mes' => 0,
                    'total_escuelas' => 0,
                    'proyectos_por_escuela' => [],
                ]
            ]);
        }
    }

    /**
     * Obtener estadísticas de proyectos por escuela
     */
    private function getProyectosPorEscuela()
    {
        try {
            return DB::table('proyectos')
                ->join('escuelas', 'proyectos.id_escuela', '=', 'escuelas.id')
                ->select('escuelas.nombre', 'escuelas.abreviatura', DB::raw('count(proyectos.id) as total'))
                ->where('proyectos.activo', true)
                ->where('escuelas.activo', true)
                ->groupBy('escuelas.id', 'escuelas.nombre', 'escuelas.abreviatura')
                ->orderBy('total', 'desc')
                ->get();
        } catch (\Exception $e) {
            Log::error('Error obteniendo proyectos por escuela: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * API para obtener datos del dashboard (AJAX)
     */
    public function getDashboardData()
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'totalUsuarios' => Usuario::count(),
                    'usuariosActivos' => Usuario::where('estado', true)->count(),
                    'totalProyectos' => Proyecto::where('activo', true)->count(),
                    'proyectosEsteMes' => Proyecto::whereMonth('created_at', now()->month)
                                                ->whereYear('created_at', now()->year)
                                                ->where('activo', true)
                                                ->count(),
                    'timestamp' => now()->format('Y-m-d H:i:s')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos del dashboard'
            ], 500);
        }
    }
}