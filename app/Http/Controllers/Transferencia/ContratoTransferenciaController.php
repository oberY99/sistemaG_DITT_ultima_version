<?php

namespace App\Http\Controllers\Transferencia;

use App\Http\Controllers\Controller;
use App\Models\ContratoTransferencia;
use App\Models\TransferenciaTecnologica;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class ContratoTransferenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = ContratoTransferencia::with([
                'transferencia.investigadorPrincipal',
                'transferencia.escuela'
            ]);

            // Aplicar filtros
            if ($request->filled('tipo')) {
                $query->where('tipo_contrato', $request->tipo);
            }

            if ($request->filled('estado')) {
                $query->where('estado_contrato', $request->estado);
            }

            if ($request->filled('buscar')) {
                $buscar = $request->buscar;
                $query->where(function($q) use ($buscar) {
                    $q->where('numero_contrato', 'like', "%{$buscar}%")
                      ->orWhere('titulo_contrato', 'like', "%{$buscar}%")
                      ->orWhere('nombre_contraparte', 'like', "%{$buscar}%");
                });
            }

            // Aplicar seguridad por rol
            $user = Auth::user();
            if ($user->rol === 'director_escuela' || $user->rol === 'coordinador') {
                $query->whereHas('transferencia', function($q) use ($user) {
                    $q->where('id_escuela', $user->escuela_id);
                });
            } elseif ($user->rol === 'docente' || $user->rol === 'estudiante') {
                $query->whereHas('transferencia', function($q) use ($user) {
                    $q->where('id_investigador_principal', $user->persona_id);
                });
            }

            $contratos = $query->orderBy('created_at', 'desc')->paginate(15);

            return view('transferencia.contratos.index', compact('contratos'));
        } catch (\Exception $e) {
            Log::error('Error en ContratoTransferenciaController@index: ' . $e->getMessage());
            return back()->with('error', 'Error al cargar los contratos.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $transferencias = TransferenciaTecnologica::with('investigadorPrincipal')
                ->orderBy('titulo')
                ->get();

            return view('transferencia.contratos.create', compact('transferencias'));
        } catch (\Exception $e) {
            Log::error('Error en ContratoTransferenciaController@create: ' . $e->getMessage());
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
            'numero_contrato' => 'required|string|max:100|unique:contratos_transferencia,numero_contrato',
            'titulo_contrato' => 'required|string|max:500',
            'descripcion_contrato' => 'required|string',
            'nombre_contraparte' => 'required|string|max:255',
            'tipo_contraparte' => 'required|string|max:100',
            'tipo_contrato' => [
                'required',
                Rule::in([
                    ContratoTransferencia::TIPO_LICENCIA_EXCLUSIVA,
                    ContratoTransferencia::TIPO_LICENCIA_NO_EXCLUSIVA,
                    ContratoTransferencia::TIPO_CONSULTORIA,
                    ContratoTransferencia::TIPO_ASESORIA,
                    ContratoTransferencia::TIPO_COLABORACION,
                    ContratoTransferencia::TIPO_CAPACITACION,
                    ContratoTransferencia::TIPO_SPIN_OFF_ACUERDO
                ])
            ],
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'valor_total' => 'required|numeric|min:0',
            'modalidad_pago' => [
                'required',
                Rule::in([
                    ContratoTransferencia::PAGO_UNICO,
                    ContratoTransferencia::PAGO_CUOTAS,
                    ContratoTransferencia::PAGO_REGALIAS,
                    ContratoTransferencia::PAGO_MIXTO
                ])
            ],
            'porcentaje_universidad' => 'nullable|numeric|between:0,100',
            'porcentaje_investigador' => 'nullable|numeric|between:0,100',
            'incluye_confidencialidad' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            $contrato = ContratoTransferencia::create($request->all());

            DB::commit();

            Log::info('Contrato de transferencia creado', [
                'id' => $contrato->id_contrato,
                'numero' => $contrato->numero_contrato,
                'usuario' => Auth::id()
            ]);

            return redirect()->route('transferencia.contratos.show', $contrato->id_contrato)
                ->with('success', 'Contrato creado exitosamente.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al crear contrato: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al crear el contrato.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $contrato = ContratoTransferencia::with([
                'transferencia.investigadorPrincipal',
                'transferencia.escuela',
                'transferencia.proyecto',
                'creadoPor',
                'actualizadoPor'
            ])->findOrFail($id);

            return view('transferencia.contratos.show', compact('contrato'));
        } catch (\Exception $e) {
            Log::error('Error en ContratoTransferenciaController@show: ' . $e->getMessage());
            return back()->with('error', 'Contrato no encontrado.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $contrato = ContratoTransferencia::findOrFail($id);

            $transferencias = TransferenciaTecnologica::with('investigadorPrincipal')
                ->orderBy('titulo')
                ->get();

            return view('transferencia.contratos.edit', compact('contrato', 'transferencias'));
        } catch (\Exception $e) {
            Log::error('Error en ContratoTransferenciaController@edit: ' . $e->getMessage());
            return back()->with('error', 'Error al cargar el formulario de edición.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'numero_contrato' => 'required|string|max:100|unique:contratos_transferencia,numero_contrato,' . $id . ',id_contrato',
            'titulo_contrato' => 'required|string|max:500',
            'descripcion_contrato' => 'required|string',
            'estado_contrato' => [
                'required',
                Rule::in([
                    ContratoTransferencia::ESTADO_BORRADOR,
                    ContratoTransferencia::ESTADO_EN_REVISION,
                    ContratoTransferencia::ESTADO_EN_NEGOCIACION,
                    ContratoTransferencia::ESTADO_FIRMADO,
                    ContratoTransferencia::ESTADO_VIGENTE,
                    ContratoTransferencia::ESTADO_VENCIDO,
                    ContratoTransferencia::ESTADO_RENOVADO,
                    ContratoTransferencia::ESTADO_TERMINADO,
                    ContratoTransferencia::ESTADO_CANCELADO
                ])
            ],
            'valor_total' => 'required|numeric|min:0',
            'fecha_firma' => 'nullable|date',
            'fecha_ultima_revision' => 'nullable|date'
        ]);

        try {
            $contrato = ContratoTransferencia::findOrFail($id);

            DB::beginTransaction();

            $contrato->update($request->all());

            DB::commit();

            Log::info('Contrato actualizado', [
                'id' => $contrato->id_contrato,
                'numero' => $contrato->numero_contrato,
                'usuario' => Auth::id()
            ]);

            return redirect()->route('transferencia.contratos.show', $contrato->id_contrato)
                ->with('success', 'Contrato actualizado exitosamente.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al actualizar contrato: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al actualizar el contrato.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $contrato = ContratoTransferencia::findOrFail($id);

            DB::beginTransaction();

            $contrato->delete();

            DB::commit();

            Log::info('Contrato eliminado', [
                'id' => $id,
                'numero' => $contrato->numero_contrato,
                'usuario' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Contrato eliminado exitosamente.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al eliminar contrato: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el contrato.'
            ], 500);
        }
    }

    /**
     * API para obtener contratos (AJAX)
     */
    public function apiIndex(Request $request)
    {
        try {
            $query = ContratoTransferencia::with([
                'transferencia.investigadorPrincipal'
            ]);

            // Aplicar filtros de seguridad
            $user = Auth::user();
            if ($user->rol === 'director_escuela' || $user->rol === 'coordinador') {
                $query->whereHas('transferencia', function($q) use ($user) {
                    $q->where('id_escuela', $user->escuela_id);
                });
            } elseif ($user->rol === 'docente' || $user->rol === 'estudiante') {
                $query->whereHas('transferencia', function($q) use ($user) {
                    $q->where('id_investigador_principal', $user->persona_id);
                });
            }

            $contratos = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $contratos
            ]);
        } catch (\Exception $e) {
            Log::error('Error en ContratoTransferenciaController@apiIndex: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los contratos.'
            ], 500);
        }
    }
}
