<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Proyecto;
use App\Models\Vinculacion;
use App\Models\InstitucionColaboradora;

class WizardProyectoController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->all();
        $validator = Validator::make($data, [
            // Proyecto
            'proyecto.titulo' => 'required|string|max:500',
            'proyecto.descripcion' => 'required|string',
            'proyecto.id_escuela' => 'required|exists:escuelas,id',
            'proyecto.nombre_docente' => 'required|string|max:255',
            'proyecto.dni_docente' => 'required|string|max:8',
            'proyecto.fecha_inicio' => 'required|date',
            'proyecto.fecha_fin' => 'nullable|date|after:proyecto.fecha_inicio',
            // Vinculación
            'vinculacion.oer' => 'required|array|min:1',
            'vinculacion.aer' => 'required|array|min:1',
            'vinculacion.ods' => 'required|array|min:1',
            // Instituciones
            'vinculacion.instituciones' => 'required|array|min:1',
            'vinculacion.instituciones.*.tipo' => 'required|string',
            'vinculacion.instituciones.*.nombre' => 'required|string',
            'vinculacion.instituciones.*.representante' => 'required|string',
            // ...agrega más validaciones según tu modelo
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $proyecto = Proyecto::create($data['proyecto']);
            $vinculacionData = $data['vinculacion'];
            $vinculacionData['id_proyecto'] = $proyecto->id;
            $vinculacion = Vinculacion::create($vinculacionData);
            foreach ($vinculacionData['instituciones'] as $institucion) {
                $institucion['id_vinculacion'] = $vinculacion->id;
                InstitucionColaboradora::create($institucion);
            }
            DB::commit();
            return response()->json(['success' => true, 'proyecto_id' => $proyecto->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
