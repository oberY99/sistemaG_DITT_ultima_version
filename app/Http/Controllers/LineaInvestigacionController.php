<?php
// app/Http/Controllers/LineaInvestigacionController.php

namespace App\Http\Controllers;

use App\Models\LineaInvestigacion;
use Illuminate\Http\Request;

class LineaInvestigacionController extends Controller
{
    public function index()
    {
        $lineasInvestigacion = LineaInvestigacion::activos()
            ->orderBy('nombre')
            ->get();
        
        return response()->json($lineasInvestigacion);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $lineaInvestigacion = LineaInvestigacion::create($request->all());
        
        return response()->json($lineaInvestigacion, 201);
    }

    public function show(LineaInvestigacion $lineaInvestigacion)
    {
        return response()->json($lineaInvestigacion);
    }

    public function update(Request $request, LineaInvestigacion $lineaInvestigacion)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean',
        ]);

        $lineaInvestigacion->update($request->all());
        
        return response()->json($lineaInvestigacion);
    }

    public function destroy(LineaInvestigacion $lineaInvestigacion)
    {
        $lineaInvestigacion->update(['activo' => false]);
        
        return response()->json(['message' => 'Línea de investigación desactivada']);
    }
}