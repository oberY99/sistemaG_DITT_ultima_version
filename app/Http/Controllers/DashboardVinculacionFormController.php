<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class DashboardVinculacionFormController extends Controller
{
    public function create(Request $request)
    {
        $proyecto_id = $request->input('proyecto_id');
        return view('components.formulario-vinculacion', [
            'proyecto_id' => $proyecto_id,
            'vinculacion' => null
        ]);
    }

    // Nuevo método para edición: precarga datos de vinculación e instituciones
    public function edit($proyecto_id)
    {
        $vinculacion = \App\Models\Vinculacion::with(['vinculacionOer', 'vinculacionOds', 'instituciones.representante'])
            ->where('id_proyecto', $proyecto_id)
            ->first();
        return view('components.formulario-vinculacion', [
            'proyecto_id' => $proyecto_id,
            'vinculacion' => $vinculacion
        ]);
    }
}
