<?php

namespace App\Http\Controllers\Transferencia;

use App\Http\Controllers\Controller;
use App\Models\NivelTrl;
use App\Models\TransferenciaTecnologica;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NivelTrlController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $nivelesTrl = NivelTrl::activos()->ordenados()->get();
            
            // Obtener estadísticas por nivel TRL
            $estadisticas = [];
            foreach ($nivelesTrl as $nivel) {
                $estadisticas[$nivel->nivel] = TransferenciaTecnologica::where('nivel_trl', $nivel->nivel)->count();
            }

            return view('transferencia.nivel_trl.index', compact('nivelesTrl', 'estadisticas'));
        } catch (\Exception $e) {
            Log::error('Error en NivelTrlController@index: ' . $e->getMessage());
            return back()->with('error', 'Error al cargar los niveles TRL.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($nivel)
    {
        try {
            $nivelTrl = NivelTrl::where('nivel', $nivel)->where('activo', true)->firstOrFail();
            
            // Obtener transferencias de este nivel TRL
            $transferencias = TransferenciaTecnologica::where('nivel_trl', $nivel)
                ->with(['investigadorPrincipal', 'escuela', 'proyecto'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('transferencia.nivel_trl.show', compact('nivelTrl', 'transferencias'));
        } catch (\Exception $e) {
            Log::error('Error en NivelTrlController@show: ' . $e->getMessage());
            return back()->with('error', 'Nivel TRL no encontrado.');
        }
    }

    /**
     * API para obtener niveles TRL (AJAX)
     */
    public function apiIndex()
    {
        try {
            $niveles = NivelTrl::activos()->ordenados()->get();
            
            return response()->json([
                'success' => true,
                'data' => $niveles
            ]);
        } catch (\Exception $e) {
            Log::error('Error en NivelTrlController@apiIndex: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los niveles TRL.'
            ], 500);
        }
    }
}
