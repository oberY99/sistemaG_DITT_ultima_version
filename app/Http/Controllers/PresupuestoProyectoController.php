<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

class PresupuestoProyectoController extends Controller
{
    /**
     * Muestra la lista de proyectos con sus presupuestos asociados.
     */
    public function index()
    {
        // Consulta todos los proyectos para mostrar sus presupuestos
        $proyectos = Proyecto::all();
        return view('presupuestos.index', compact('proyectos'));
    }
}
