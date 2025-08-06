<?php

namespace App\Http\Controllers\Transferencia;

use App\Http\Controllers\Controller;
use App\Models\SpinOff;
use App\Models\TransferenciaTecnologica;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SpinOffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = SpinOff::with([
                'transferencia.investigadorPrincipal',
                'transferencia.escuela',
                'investigadorLider'
            ]);

            // Aplicar filtros
            if ($request->filled('estado')) {
                $query->where('estado_desarrollo', $request->estado);
            }

            if ($request->filled('buscar')) {
                $buscar = $request->buscar;
                $query->where(function($q) use ($buscar) {
                    $q->where('nombre_empresa', 'like', "%{$buscar}%")
                      ->orWhere('razon_social', 'like', "%{$buscar}%")
                      ->orWhere('ruc', 'like', "%{$buscar}%");
                });
            }

            // Aplicar seguridad por rol
            $user = Auth::user();
            if ($user->rol === 'director_escuela' || $user->rol === 'coordinador') {
                $query->whereHas('transferencia', function($q) use ($user) {
                    $q->where('id_escuela', $user->escuela_id);
                });
            } elseif ($user->rol === 'docente' || $user->rol === 'estudiante') {
                $query->where('id_investigador_lider', $user->persona_id);
            }

            $spinOffs = $query->orderBy('created_at', 'desc')->paginate(15);

            return view('transferencia.spin_offs.index', compact('spinOffs'));
        } catch (\Exception $e) {
            Log::error('Error en SpinOffController@index: ' . $e->getMessage());
            return back()->with('error', 'Error al cargar los spin-offs.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $transferencias = TransferenciaTecnologica::where('tipo_transferencia', 
                TransferenciaTecnologica::TIPO_EMPRESA_SPIN_OFF)
                ->with('investigadorPrincipal')
                ->orderBy('titulo')
                ->get();

            $investigadores = Persona::whereHas('tipoPersona', function($q) {
                $q->whereIn('nombre', ['Docente', 'Investigador']);
            })->orderBy('nombres')->get();

            return view('transferencia.spin_offs.create', compact(
                'transferencias',
                'investigadores'
            ));
        } catch (\Exception $e) {
            Log::error('Error en SpinOffController@create: ' . $e->getMessage());
            return back()->with('error', 'Error al cargar el formulario de creación.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_transferencia' => 'required|exists:transferencias_tecnologicas,id_transferencia',
            'nombre_empresa' => 'required|string|max:255',
            'descripcion_negocio' => 'required|string',
            'propuesta_valor' => 'required|string',
            'id_investigador_lider' => 'required|exists:persona,id_persona',
            'estado_desarrollo' => [
                'required',
                Rule::in([
                    SpinOff::ESTADO_IDEA,
                    SpinOff::ESTADO_PROTOTIPO,
                    SpinOff::ESTADO_VALIDACION,
                    SpinOff::ESTADO_CONSTITUCION,
                    SpinOff::ESTADO_OPERACION,
                    SpinOff::ESTADO_ESCALAMIENTO,
                    SpinOff::ESTADO_CONSOLIDADO
                ])
            ],
            'mercado_objetivo' => 'required|string',
            'ruc' => 'nullable|string|max:20|unique:spin_offs,ruc',
            'capital_inicial' => 'nullable|numeric|min:0',
            'porcentaje_participacion_universidad' => 'nullable|numeric|between:0,100',
            'porcentaje_participacion_investigador' => 'nullable|numeric|between:0,100'
        ]);

        try {
            DB::beginTransaction();

            $spinOff = SpinOff::create($request->all());

            DB::commit();

            Log::info('Spin-off creado', [
                'id' => $spinOff->id_spin_off,
                'nombre' => $spinOff->nombre_empresa,
                'usuario' => Auth::id()
            ]);

            return redirect()->route('transferencia.spin_offs.show', $spinOff->id_spin_off)
                ->with('success', 'Spin-off creado exitosamente.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al crear spin-off: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al crear el spin-off.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $spinOff = SpinOff::with([
                'transferencia.investigadorPrincipal',
                'transferencia.escuela',
                'transferencia.proyecto',
                'investigadorLider',
                'creadoPor',
                'actualizadoPor'
            ])->findOrFail($id);

            return view('transferencia.spin_offs.show', compact('spinOff'));
        } catch (\Exception $e) {
            Log::error('Error en SpinOffController@show: ' . $e->getMessage());
            return back()->with('error', 'Spin-off no encontrado.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $spinOff = SpinOff::findOrFail($id);

            $transferencias = TransferenciaTecnologica::where('tipo_transferencia', 
                TransferenciaTecnologica::TIPO_EMPRESA_SPIN_OFF)
                ->with('investigadorPrincipal')
                ->orderBy('titulo')
                ->get();

            $investigadores = Persona::whereHas('tipoPersona', function($q) {
                $q->whereIn('nombre', ['Docente', 'Investigador']);
            })->orderBy('nombres')->get();

            return view('transferencia.spin_offs.edit', compact(
                'spinOff',
                'transferencias',
                'investigadores'
            ));
        } catch (\Exception $e) {
            Log::error('Error en SpinOffController@edit: ' . $e->getMessage());
            return back()->with('error', 'Error al cargar el formulario de edición.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_empresa' => 'required|string|max:255',
            'descripcion_negocio' => 'required|string',
            'propuesta_valor' => 'required|string',
            'estado_desarrollo' => [
                'required',
                Rule::in([
                    SpinOff::ESTADO_IDEA,
                    SpinOff::ESTADO_PROTOTIPO,
                    SpinOff::ESTADO_VALIDACION,
                    SpinOff::ESTADO_CONSTITUCION,
                    SpinOff::ESTADO_OPERACION,
                    SpinOff::ESTADO_ESCALAMIENTO,
                    SpinOff::ESTADO_CONSOLIDADO
                ])
            ],
            'ruc' => 'nullable|string|max:20|unique:spin_offs,ruc,' . $id . ',id_spin_off',
            'capital_inicial' => 'nullable|numeric|min:0',
            'inversion_recibida' => 'nullable|numeric|min:0',
            'facturacion_anual' => 'nullable|numeric|min:0',
            'empleos_generados' => 'nullable|integer|min:0'
        ]);

        try {
            $spinOff = SpinOff::findOrFail($id);

            DB::beginTransaction();

            $spinOff->update($request->all());

            DB::commit();

            Log::info('Spin-off actualizado', [
                'id' => $spinOff->id_spin_off,
                'nombre' => $spinOff->nombre_empresa,
                'usuario' => Auth::id()
            ]);

            return redirect()->route('transferencia.spin_offs.show', $spinOff->id_spin_off)
                ->with('success', 'Spin-off actualizado exitosamente.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al actualizar spin-off: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al actualizar el spin-off.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $spinOff = SpinOff::findOrFail($id);

            DB::beginTransaction();

            $spinOff->delete();

            DB::commit();

            Log::info('Spin-off eliminado', [
                'id' => $id,
                'nombre' => $spinOff->nombre_empresa,
                'usuario' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Spin-off eliminado exitosamente.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al eliminar spin-off: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el spin-off.'
            ], 500);
        }
    }

    /**
     * API para obtener spin-offs (AJAX)
     */
    public function apiIndex(Request $request)
    {
        try {
            $query = SpinOff::with([
                'transferencia.investigadorPrincipal',
                'investigadorLider'
            ]);

            // Aplicar filtros de seguridad
            $user = Auth::user();
            if ($user->rol === 'director_escuela' || $user->rol === 'coordinador') {
                $query->whereHas('transferencia', function($q) use ($user) {
                    $q->where('id_escuela', $user->escuela_id);
                });
            } elseif ($user->rol === 'docente' || $user->rol === 'estudiante') {
                $query->where('id_investigador_lider', $user->persona_id);
            }

            $spinOffs = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $spinOffs
            ]);
        } catch (\Exception $e) {
            Log::error('Error en SpinOffController@apiIndex: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los spin-offs.'
            ], 500);
        }
    }
}
