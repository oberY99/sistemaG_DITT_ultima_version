<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class DashboardProyectoFormController extends Controller
{
    // Formulario de alta
    public function create()
    {
        $lineasInvestigacion = \App\Models\LineaInvestigacion::orderBy('nombre')->get();
        $escuelas = \App\Models\Escuela::orderBy('nombre')->get();
        $tiposProyecto = \App\Models\TipoProyecto::orderBy('nombre')->get();

        return view('components.wizards.proyecto-form', compact('lineasInvestigacion', 'escuelas', 'tiposProyecto'));
    }

    // Formulario de edición
    public function edit($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $lineasInvestigacion = \App\Models\LineaInvestigacion::orderBy('nombre')->get();
        $escuelas = \App\Models\Escuela::orderBy('nombre')->get();
        $tiposProyecto = \App\Models\TipoProyecto::orderBy('nombre')->get();

        return view('components.wizards.proyecto-form', compact('proyecto', 'lineasInvestigacion', 'escuelas', 'tiposProyecto'));
    }
}
