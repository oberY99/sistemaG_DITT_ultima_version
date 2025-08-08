<?php

namespace App\Http\Controllers;

use App\Models\PoiTarea;
use App\Models\Area;
use App\Models\Usuario;
use App\Http\Requests\Poi\StoreTareaRequest;
use App\Http\Requests\Poi\UpdateTareaRequest;
use Illuminate\Http\Request;

class PoiTareaController extends Controller
{

    public function index()
    {
        return view('poi.index');
    }

    public function create()
    {
        $areas = \App\Models\Area::whereIn('nombre', [
            'Innovación',
            'Transferencia Tecnológica',
            'Propiedad Intelectual'
        ])->orderBy('orden')->get();
        $areasTematicas = \App\Models\Area::whereNotIn('nombre', [
            'Innovación',
            'Transferencia Tecnológica',
            'Propiedad Intelectual'
        ])->orderBy('nombre')->get();
        $usuarios = Usuario::active()->get();
        $usuarioLogueadoId = auth()->user()->id_usuario ?? null;
        return view('poi.create', compact('areas', 'areasTematicas', 'usuarios', 'usuarioLogueadoId'));
    }

    public function store(StoreTareaRequest $request)
    {
        $data = $request->validated();
        $data['area_tematica_id'] = $request->input('area_tematica_id');
        $tarea = PoiTarea::create($data);
        $tarea->calcularPorcentajeCumplimiento();
        $tarea->save();

        return redirect()->route('poi.index')
                         ->with('success', 'Tarea POI creada exitosamente.');
    }

    public function show(PoiTarea $poiTarea)
    {
        return view('poi.show', compact('poiTarea'));
    }

    public function edit(PoiTarea $poiTarea)
    {
        $areas = Area::whereIn('nombre', [
            'Innovación',
            'Transferencia Tecnológica',
            'Propiedad Intelectual'
        ])->orderBy('orden')->get();
        $areasTematicas = Area::whereNotIn('nombre', [
            'Innovación',
            'Transferencia Tecnológica',
            'Propiedad Intelectual'
        ])->orderBy('nombre')->get();
        $usuarios = Usuario::active()->get();
        $usuarioLogueadoId = auth()->user()->id_usuario ?? null;
        return view('poi.edit', compact('poiTarea', 'areas', 'areasTematicas', 'usuarios', 'usuarioLogueadoId'));
    }

    public function update(UpdateTareaRequest $request, PoiTarea $poiTarea)
    {
        $data = $request->validated();
        $data['area_tematica_id'] = $request->input('area_tematica_id');
        $poiTarea->update($data);
        $poiTarea->calcularPorcentajeCumplimiento();
        $poiTarea->save();

        return redirect()->route('poi.index')
                         ->with('success', 'Tarea POI actualizada exitosamente.');
    }

    public function destroy(PoiTarea $poiTarea)
    {
        $poiTarea->delete();
        return redirect()->route('poi.index')
                         ->with('success', 'Tarea POI eliminada exitosamente.');
    }

    // API para el componente Livewire
    public function apiTareas(Request $request)
    {
        $query = PoiTarea::with(['area', 'usuario.persona'])
            ->select('poi_tareas.*');

        // Búsqueda
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('tarea_operativa_poi_2025', 'like', "%{$search}%")
                  ->orWhere('descripcion', 'like', "%{$search}%")
                  ->orWhereHas('area', function($areaQuery) use ($search) {
                      $areaQuery->where('nombre', 'like', "%{$search}%");
                  })
                  ->orWhereHas('usuario.persona', function($userQuery) use ($search) {
                      $userQuery->where('nombres', 'like', "%{$search}%");
                  });
            });
        }

        // Filtros
        if ($request->filled('area_id')) {
            $query->where('area_id', $request->input('area_id'));
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        // Ordenamiento
        $sort_by = $request->input('sort_by', 'fecha_limite');
        $sort_direction = $request->input('sort_direction', 'asc');
        $query->orderBy($sort_by, $sort_direction);

        $tareas = $query->paginate(15);
        return response()->json($tareas);
    }
    public function dashboard()
    {
        \Log::info('Dashboard POI: Iniciando carga de tareas');
        $tareas = PoiTarea::with([
            'area',
            'areaTematica',
            'usuario.persona',
            'responsableSeguimiento.persona'
        ])
        ->where('activo', 1)
        ->orderByDesc('id')
        ->get();
        \Log::info('Dashboard POI: Tareas cargadas', ['total' => $tareas->count()]);
        \Log::debug('Dashboard POI: Datos de tareas', ['tareas' => $tareas]);

        // Si usas paginación en el dashboard, puedes cambiar get() por paginate(15)
        // $tareas = PoiTarea::with([...])->where('activo', 1)->orderByDesc('id')->paginate(15);

        return view('dashboard.poi', compact('tareas'));
    }
}
