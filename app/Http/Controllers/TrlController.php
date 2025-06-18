<?php
// app/Http/Controllers/TrlController.php

namespace App\Http\Controllers;

use App\Models\Trl;
use Illuminate\Http\Request;

class TrlController extends Controller
{
    public function index()
    {
        $trls = Trl::activos()
            ->ordenadoPorNivel()
            ->get();
        
        return response()->json($trls);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nivel' => 'required|integer|between:1,9|unique:trl,nivel',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $trl = Trl::create($request->all());
        
        return response()->json($trl, 201);
    }

    public function show(Trl $trl)
    {
        return response()->json($trl);
    }

    public function update(Request $request, Trl $trl)
    {
        $request->validate([
            'nivel' => 'required|integer|between:1,9|unique:trl,nivel,' . $trl->id_trl . ',id_trl',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean',
        ]);

        $trl->update($request->all());
        
        return response()->json($trl);
    }

    public function destroy(Trl $trl)
    {
        $trl->update(['activo' => false]);
        
        return response()->json(['message' => 'TRL desactivado']);
    }
}