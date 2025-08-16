<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Consulta base
        $query = \App\Models\Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
            ->where('activo', true);

        // Filtro por escuela
        if ($request->filled('escuela')) {
            $query->where('id_escuela', $request->input('escuela'));
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('id_estado_proyecto', $request->input('estado'));
        }

        // Filtro por búsqueda general (título, código, docente)
        if ($request->filled('busqueda')) {
            $busqueda = $request->input('busqueda');
            $query->where(function($q) use ($busqueda) {
                $q->where('titulo', 'like', "%$busqueda%")
                  ->orWhere('codigo', 'like', "%$busqueda%")
                  ->orWhereHas('escuela', function($sq) use ($busqueda) {
                      $sq->where('nombre', 'like', "%$busqueda%")
                         ->orWhere('abreviatura', 'like', "%$busqueda%") ;
                  })
                  ->orWhereHas('docenteEscuela.persona', function($sq) use ($busqueda) {
                      $sq->where('nombres', 'like', "%$busqueda%")
                         ->orWhere('apellidos', 'like', "%$busqueda%") ;
                  });
            });
        }

        $proyectos = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->except('page'));

        // Listado de escuelas y estados para los filtros
        $escuelas = \App\Models\Escuela::where('activo', true)->orderBy('nombre')->get();
        $estados = \App\Models\EstadoProyecto::orderBy('nombre')->get();

        return view('proyectos.listado', compact('proyectos', 'escuelas', 'estados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtener líneas y sublíneas de investigación activas
        $lineasInvestigacion = \App\Models\LineaInvestigacion::where('activo', 1)->orderBy('nombre')->get();
        $sublineasInvestigacion = \App\Models\SublineaInvestigacion::select(['id as id_sublinea_investigacion', 'nombre', 'id_linea_investigacion'])->where('activo', 1)->orderBy('nombre')->get();
        $escuelas = \App\Models\Escuela::where('activo', 1)->orderBy('nombre')->get();
        $tiposProyecto = \App\Models\TipoProyecto::orderBy('nombre')->get();

        $oficinas = \App\Models\Oficina::orderBy('nombre', 'asc')->get(); // Ahora usa oficina_dep
        return view('proyectos.registro', compact('lineasInvestigacion', 'sublineasInvestigacion', 'escuelas', 'tiposProyecto', 'oficinas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación principal
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'id_linea_investigacion' => 'required|exists:linea_investigacion,id_linea_investigacion',
            'nombre_comercial' => 'nullable|string|max:255',
            'id_escuela' => 'required|exists:escuela,id_escuela',
            'id_tipo_proyecto' => 'required|exists:tipo_proyecto,id_tipo_proyecto',
            'id_trl' => 'nullable|exists:trl,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'presupuesto' => 'nullable|numeric|min:0',
            'problema' => 'required|string',
            'objetivo' => 'required|string',
            'beneficiario' => 'required|string',
            'solucion' => 'required|string',
            'descripcion' => 'required|string',
            'id_asesor' => 'required|exists:asesor,asesor_id',
            'integrantes' => 'required|array|min:1',
            'integrantes.*.dni' => 'required|digits:8',
            'integrantes.*.nombres' => 'required|string',
            'integrantes.*.id_rol_proyecto' => 'required|exists:rol_proyecto,id_rol_proyecto',
        ], [
            'titulo.required' => 'El título del proyecto es obligatorio',
            'id_linea_investigacion.required' => 'Debe seleccionar una línea de investigación',
            'id_escuela.required' => 'Debe seleccionar una escuela',
            'id_tipo_proyecto.required' => 'Debe seleccionar un tipo de proyecto',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
            'problema.required' => 'El problema es obligatorio',
            'beneficiario.required' => 'El beneficiario directo es obligatorio',
            'solucion.required' => 'La solución propuesta es obligatoria',
            'descripcion.required' => 'La descripción es obligatoria',
            'id_asesor.required' => 'Debe seleccionar un docente asesor',
            'integrantes.required' => 'Debe agregar al menos un integrante',
        ]);

        // Validación avanzada: unicidad de integrantes (DNI único por proyecto)
        $dnis = array_column($request->input('integrantes', []), 'dni');
        if (count($dnis) !== count(array_unique($dnis))) {
            return response()->json([
                'errors' => [
                    'integrantes' => ['No puede haber integrantes con el mismo DNI en el proyecto.']
                ]
            ], 422);
        }
        // Validar que el asesor no esté como integrante
        $asesorDni = \App\Models\Asesor::find($validated['id_asesor'])?->persona?->nro_doc;
        if ($asesorDni && in_array($asesorDni, $dnis)) {
            return response()->json([
                'errors' => [
                    'id_asesor' => ['El asesor no puede ser también integrante.']
                ]
            ], 422);
        }
        // Validación condicional: TRL obligatorio si tipo de proyecto requiere
        $tipoProyecto = \App\Models\TipoProyecto::find($validated['id_tipo_proyecto']);
        if ($tipoProyecto && $tipoProyecto->requiere_trl && !$validated['id_trl']) {
            return response()->json([
                'errors' => [
                    'id_trl' => ['Debe seleccionar un TRL para este tipo de proyecto.']
                ]
            ], 422);
        }
        try {
            \DB::beginTransaction();
            // Crear proyecto
            $proyecto = new \App\Models\Proyecto();
            $proyecto->fill($validated);
            $proyecto->save();
            // Sincronizar integrantes
            $integrantesData = $request->input('integrantes', []);
            $integrantesIds = [];
            foreach ($integrantesData as $integrante) {
                // Buscar o crear persona
                $persona = \App\Models\Persona::firstOrCreate(
                    ['nro_doc' => $integrante['dni']],
                    ['nombres' => $integrante['nombres']]
                );
                // Crear integrante
                $integranteModel = new \App\Models\Integrante([
                    'id_proyecto' => $proyecto->id_proyecto,
                    'id_persona' => $persona->id_persona,
                    'id_rol_proyecto' => $integrante['id_rol_proyecto'],
                ]);
                $integranteModel->save();
                $integrantesIds[] = $integranteModel->id;
            }
            // Asignar asesor
            $proyecto->id_asesor = $validated['id_asesor'];
            $proyecto->save();
            \DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Proyecto registrado exitosamente',
                'redirect' => route('proyectos.index'),
                'proyecto_id' => $proyecto->id_proyecto,
                'id' => $proyecto->id_proyecto
            ]);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el proyecto: ' . $e->getMessage(),
                'errors' => ['general' => [$e->getMessage()]]
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Depuración: Ver todos los datos del request
        \Log::info('Datos del formulario de actualización:', [
            'all' => $request->all(),
            'objetivo' => $request->input('objetivo')
        ]);

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'id_linea_investigacion' => 'required|exists:linea_investigacion,id_linea_investigacion',
            'nombre_comercial' => 'nullable|string|max:255',
            'id_escuela' => 'required|exists:escuela,id_escuela',
            'id_tipo_proyecto' => 'required|exists:tipo_proyecto,id_tipo_proyecto',
            'id_trl' => 'nullable|exists:trl,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'presupuesto' => 'nullable|numeric|min:0',
            'problema' => 'required|string',
            'objetivo' => 'required|string',
            'beneficiario' => 'required|string',
            'solucion' => 'required|string',
            'descripcion' => 'required|string',
            'id_asesor' => 'required|exists:asesor,asesor_id',
            'integrantes' => 'required|array|min:1',
            'integrantes.*.dni' => 'required|digits:8',
            'integrantes.*.nombres' => 'required|string',
            'integrantes.*.id_rol_proyecto' => 'required|exists:rol_proyecto,id_rol_proyecto',
        ]);
        $dnis = array_column($request->input('integrantes', []), 'dni');
        if (count($dnis) !== count(array_unique($dnis))) {
            return response()->json([
                'errors' => [
                    'integrantes' => ['No puede haber integrantes con el mismo DNI en el proyecto.']
                ]
            ], 422);
        }
        $asesorDni = \App\Models\Asesor::find($validated['id_asesor'])?->persona?->nro_doc;
        if ($asesorDni && in_array($asesorDni, $dnis)) {
            return response()->json([
                'errors' => [
                    'id_asesor' => ['El asesor no puede ser también integrante.']
                ]
            ], 422);
        }
        $tipoProyecto = \App\Models\TipoProyecto::find($validated['id_tipo_proyecto']);
        if ($tipoProyecto && $tipoProyecto->requiere_trl && !$validated['id_trl']) {
            return response()->json([
                'errors' => [
                    'id_trl' => ['Debe seleccionar un TRL para este tipo de proyecto.']
                ]
            ], 422);
        }
        try {
            \DB::beginTransaction();
            $proyecto = \App\Models\Proyecto::findOrFail($id);
            
            // Actualizar todos los campos validados
            $proyecto->fill($validated);
            
            // Asegurarse de que el campo 'objetivo' se actualice correctamente
            if ($request->has('objetivo')) {
                $proyecto->objetivo = $request->input('objetivo', $proyecto->objetivo);
            } else {
                // Si no viene en el request, mantener el valor actual
                $proyecto->objetivo = $proyecto->objetivo;
            }


            
            // Guardar los cambios
            $proyecto->save();
            
            // Depuración: Ver los datos que se están guardando
            \Log::info('Datos guardados en la base de datos:', [
                'id_proyecto' => $proyecto->id_proyecto,
                'objetivo' => $proyecto->objetivo,
                'updated_at' => now()
            ]);
            // Sincronizar integrantes (eliminar los que ya no están, agregar nuevos, actualizar existentes)
            $integrantesData = $request->input('integrantes', []);
            $integrantesIds = [];
            foreach ($integrantesData as $integrante) {
                $persona = \App\Models\Persona::firstOrCreate(
                    ['nro_doc' => $integrante['dni']],
                    ['nombres' => $integrante['nombres']]
                );
                $integranteModel = \App\Models\Integrante::updateOrCreate(
                    [
                        'id_proyecto' => $proyecto->id_proyecto,
                        'id_persona' => $persona->id_persona,
                    ],
                    [
                        'id_rol_proyecto' => $integrante['id_rol_proyecto'],
                    ]
                );
                $integrantesIds[] = $integranteModel->id;
            }
            // Eliminar integrantes que ya no están
            \App\Models\Integrante::where('id_proyecto', $proyecto->id_proyecto)
                ->whereNotIn('id', $integrantesIds)
                ->delete();
            // Asignar asesor
            $proyecto->id_asesor = $validated['id_asesor'];
            $proyecto->save();
            \DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Proyecto actualizado exitosamente',
                'redirect' => route('proyectos.index'),
                'proyecto_id' => $proyecto->id_proyecto,
                'id' => $proyecto->id_proyecto
            ]);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el proyecto: ' . $e->getMessage(),
                'errors' => ['general' => [$e->getMessage()]]
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
