<?php

namespace App\Http\Controllers\Semillero;

use App\Http\Controllers\Controller;
use App\Http\Requests\Semillero\StoreSemilleroRequest;
use App\Http\Requests\Semillero\UpdateSemilleroRequest;
use App\Models\Semillero;
use Illuminate\Http\Request;

class SemilleroController extends Controller
{
    public function index()
    {
        $semilleros = Semillero::query()->latest()->paginate(15);
        return response()->json($semilleros);
    }

    public function store(StoreSemilleroRequest $request)
    {
        $data = $request->validated();
        $data['codigo'] = Semillero::generarCodigo();
        $semillero = Semillero::create($data);
        return response()->json(['success' => true, 'semillero' => $semillero]);
    }

    public function show(Semillero $semillero)
    {
        return response()->json($semillero->load(['integrantes', 'proyectos']));
    }

    public function update(UpdateSemilleroRequest $request, Semillero $semillero)
    {
        $semillero->update($request->validated());
        return response()->json(['success' => true, 'semillero' => $semillero->fresh()]);
    }

    public function destroy(Semillero $semillero)
    {
        $semillero->update(['activo' => false]);
        return response()->json(['success' => true]);
    }
}
