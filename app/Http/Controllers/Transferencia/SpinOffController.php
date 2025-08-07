<?php

namespace App\Http\Controllers\Transferencia;

use App\Http\Controllers\Controller;
use App\Models\EstadoSpinOff;
use App\Models\SpinOff;
use App\Models\TransferenciaTecnologica;
use App\Models\TipoTransferencia;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SpinOffController extends Controller
{
    private function getFormData()
    {
        $transferencias = \App\Models\TransferenciaTecnologica::with('investigadorPrincipal')->orderBy('titulo')->get();
        $estados = EstadoSpinOff::orderBy('orden')->get();
        $investigadores = \App\Models\Persona::whereHas('tipoPersona', fn($q) => $q->whereIn('descripcion', ['Docente', 'Investigador']))
            ->orderBy('nombres')
            ->get();
        $escuelas = \App\Models\Escuela::orderBy('nombre')->get();
        return compact('transferencias', 'estados', 'investigadores', 'escuelas');
    }

    public function index(Request $request)
    {
        $query = SpinOff::query();

        if ($request->filled('estado_spin_off_id')) {
            $query->where('estado_spin_off_id', $request->estado_spin_off_id);
            }

            if ($request->filled('buscar')) {
                $buscar = $request->buscar;
            $query->where(fn($q) => $q->where('nombre_empresa', 'like', "%{$buscar}%")
                ->orWhere('ruc', 'like', "%{$buscar}%"));
        }

        // --- KPIs ---
        $kpis = [
            'total' => SpinOff::count(),
            'constituidas' => SpinOff::whereHas('estado', fn($q) => $q->where('nombre', 'Constitución'))->count(),
            'operativas' => SpinOff::whereHas('estado', fn($q) => $q->where('nombre', 'Operación'))->count(),
            'empleos' => 0 // Columna empleos_generados no existe en la tabla spin_offs
        ];
        
        $spinOffs = $query->with(['estado', 'transferencia', 'liderEmprendedor'])->latest()->paginate(15);
        $estados = EstadoSpinOff::orderBy('orden')->get();

        return view('transferencia.spin_offs.index', compact('spinOffs', 'estados', 'kpis'));
    }

    public function create()
    {
        $data = $this->getFormData();
        return view('transferencia.spin_offs.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:transferencias_tecnologicas,id|unique:spin_offs,id',
            'nombre_empresa' => 'required|string|max:255|unique:spin_offs,nombre_empresa',
            'ruc' => 'nullable|string|max:11|unique:spin_offs,ruc',
            'fecha_creacion' => 'required|date',
            'id_lider_emprendedor' => 'required|exists:persona,id_persona',
            'estado_spin_off_id' => 'required|exists:estados_spin_off,id',
            'descripcion_actividades' => 'required|string',
            'sector_industrial' => 'required|string|max:255',
        ]);
        
        $validated['creado_por'] = Auth::id();

        SpinOff::create($validated);
        return redirect()->route('transferencia.tecnologica.spin_offs.index')->with('success', 'Spin-Off/Startup creada exitosamente.');
    }

    public function show(SpinOff $spinOff)
    {
        $spinOff->load(['estado', 'transferencia.proyecto', 'liderEmprendedor']);
            return view('transferencia.spin_offs.show', compact('spinOff'));
    }

    public function edit(SpinOff $spinOff)
    {
        $data = $this->getFormData();
        if (!$data['transferencias']->contains('id_transferencia', $spinOff->id_transferencia)) {
            $data['transferencias']->push($spinOff->transferencia);
        }
        return view('transferencia.spin_offs.edit', array_merge($data, ['spinOff' => $spinOff]));
    }

    public function update(Request $request, SpinOff $spinOff)
    {
        $validated = $request->validate([
            'id_transferencia' => ['required', Rule::exists('transferencias_tecnologicas', 'id_transferencia'), Rule::unique('spin_offs')->ignore($spinOff->id_spin_off, 'id_spin_off')],
            'nombre_empresa' => ['required', 'string', 'max:255', Rule::unique('spin_offs')->ignore($spinOff->id_spin_off, 'id_spin_off')],
            'ruc' => ['nullable', 'string', 'max:11', Rule::unique('spin_offs')->ignore($spinOff->id_spin_off, 'id_spin_off')],
            'fecha_creacion' => 'required|date',
            'id_lider_emprendedor' => 'required|exists:personas,id_persona',
            'estado_spin_off_id' => 'required|exists:estados_spin_off,id',
            'descripcion_actividades' => 'required|string',
            'sector_industrial' => 'required|string|max:255',
        ]);
        
        $spinOff->update($validated);
        return redirect()->route('transferencia.tecnologica.spin_offs.show', $spinOff)->with('success', 'Spin-Off/Startup actualizada exitosamente.');
    }

    public function destroy(SpinOff $spinOff)
    {
        try {
            $spinOff->delete();
            return redirect()->route('transferencia.tecnologica.spin_offs.index')->with('success', 'Spin-Off/Startup eliminada exitosamente.');
        } catch (\Exception $e) {
            Log::error("Error al eliminar Spin-Off: " . $e->getMessage());
            return back()->with('error', 'Ocurrió un error al eliminar.');
        }
    }

    // API para obtener el investigador principal de una transferencia tecnológica
    public function getResponsableTransferencia($id)
    {
        $transferencia = \App\Models\TransferenciaTecnologica::with('investigadorPrincipal')->find($id);
        if (!$transferencia || !$transferencia->investigadorPrincipal) {
            return response()->json(['success' => false, 'error' => 'No se encontró responsable.']);
        }
        return response()->json([
            'success' => true,
            'responsable' => [
                'id_persona' => $transferencia->investigadorPrincipal->id_persona,
                'nombre_completo' => $transferencia->investigadorPrincipal->nombres . ' ' . $transferencia->investigadorPrincipal->apellidos,
            ]
        ]);
    }
}
