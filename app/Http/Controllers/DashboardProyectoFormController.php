<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class DashboardProyectoFormController extends Controller
{
    // Formulario de alta
    public function create()
    {
        return view('components.formulario-proyecto', [
            'proyecto' => null
        ]);
    }

    // Formulario de edición
    public function edit($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        return view('components.formulario-proyecto', [
            'proyecto' => $proyecto
        ]);
    }
}
