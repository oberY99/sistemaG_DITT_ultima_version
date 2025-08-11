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
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class SpinOffController extends Controller
{
    private function getFormData()
    {
        try {
            $transferencias = \App\Models\TransferenciaTecnologica::with('investigadorPrincipal')->orderBy('titulo')->get();
            $estados = EstadoSpinOff::orderBy('orden')->get();
            $investigadores = \App\Models\Persona::whereHas('tipoPersona', fn($q) => $q->whereIn('descripcion', ['Docente', 'Investigador']))
                ->orderBy('nombres')
                ->get();
            $escuelas = \App\Models\Escuela::orderBy('nombre')->get();
            
            return compact('transferencias', 'estados', 'investigadores', 'escuelas');
        } catch (\Exception $e) {
            \Log::error('Error en getFormData: ' . $e->getMessage());
            throw new \Exception('Error al cargar datos del formulario: ' . $e->getMessage());
        }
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
        
        // Debug: Verificar que tenemos datos
        if (empty($data['transferencias']) || empty($data['estados'])) {
            abort(500, 'No se pudieron cargar los datos necesarios para crear un Spin-Off');
        }
        
        return view('transferencia.spin_offs.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_transferencia' => 'required|exists:transferencias_tecnologicas,id',
            'nombre_empresa' => 'required|string|max:255|unique:spin_offs,nombre_empresa',
            'ruc' => 'nullable|string|max:11|unique:spin_offs,ruc',
            'fecha_creacion' => 'required|date',
            'id_lider_emprendedor' => 'required|exists:persona,id_persona',
            'estado_spin_off_id' => 'required|exists:estados_spin_off,id',
            'descripcion_actividades' => 'required|string',
            'sector_industrial' => 'required|string|max:255',
        ]);
        // Forzar integridad: el líder siempre es el investigador principal de la transferencia
        $transferencia = \App\Models\TransferenciaTecnologica::find($validated['id_transferencia']);
        if (!$transferencia || empty($transferencia->id_investigador_principal)) {
            return back()->withErrors(['id_transferencia' => 'La transferencia seleccionada no tiene un investigador principal asignado.'])->withInput();
        }
        $validated['id_lider_emprendedor'] = $transferencia->id_investigador_principal;

        // Alinear nombres de columnas con la BD real
        $toCreate = $validated;
        // descripcion_actividades -> descripcion (si existe)
        if (array_key_exists('descripcion_actividades', $toCreate)) {
            if (Schema::hasColumn('spin_offs', 'descripcion')) {
                $toCreate['descripcion'] = $toCreate['descripcion_actividades'];
            }
            unset($toCreate['descripcion_actividades']);
        }
        // sector_industrial: eliminar si la columna no existe en BD
        if (array_key_exists('sector_industrial', $toCreate) && !Schema::hasColumn('spin_offs', 'sector_industrial')) {
            unset($toCreate['sector_industrial']);
        }

        // Asegurar creado_por numérico
        $toCreate['creado_por'] = Auth::user()->id;

        SpinOff::create($toCreate);
        return redirect()->route('transferencia.tecnologica.spin_offs.index')->with('success', 'Spin-Off/Startup creada exitosamente.');
    }

    public function show($id)
    {
        $spinOff = SpinOff::with(['estado', 'transferencia.proyecto', 'liderEmprendedor'])->findOrFail($id);
            return view('transferencia.spin_offs.show', compact('spinOff'));
    }

    public function edit($id)
    {
            $spinOff = SpinOff::findOrFail($id);
        $data = $this->getFormData();
        if (!$data['transferencias']->contains('id', $spinOff->id_transferencia)) {
            $data['transferencias']->push($spinOff->transferencia);
        }
        return view('transferencia.spin_offs.edit', array_merge($data, ['spinOff' => $spinOff]));
    }

    public function update(Request $request, $id)
    {
        $spinOff = SpinOff::findOrFail($id);
        $validated = $request->validate([
            'id_transferencia' => ['required', Rule::exists('transferencias_tecnologicas', 'id')],
            'nombre_empresa' => ['required', 'string', 'max:255', Rule::unique('spin_offs','nombre_empresa')->ignore($spinOff->id, 'id')],
            'ruc' => ['nullable', 'string', 'max:11', Rule::unique('spin_offs','ruc')->ignore($spinOff->id, 'id')],
            'fecha_creacion' => 'required|date',
            'estado_spin_off_id' => 'required|exists:estados_spin_off,id',
            'descripcion_actividades' => 'required|string',
            'sector_industrial' => 'required|string|max:255',
        ]);
        // Forzar integridad del líder en actualización también
        $transferencia = \App\Models\TransferenciaTecnologica::find($validated['id_transferencia']);
        if (!$transferencia || empty($transferencia->id_investigador_principal)) {
            return back()->withErrors(['id_transferencia' => 'La transferencia seleccionada no tiene un investigador principal asignado.'])->withInput();
        }
        $validated['id_lider_emprendedor'] = $transferencia->id_investigador_principal;
        
        // Alinear nombres de columnas con la BD real para update
        $toUpdate = $validated;
        if (array_key_exists('descripcion_actividades', $toUpdate)) {
            if (Schema::hasColumn('spin_offs', 'descripcion')) {
                $toUpdate['descripcion'] = $toUpdate['descripcion_actividades'];
            }
            unset($toUpdate['descripcion_actividades']);
        }
        if (array_key_exists('sector_industrial', $toUpdate) && !Schema::hasColumn('spin_offs', 'sector_industrial')) {
            unset($toUpdate['sector_industrial']);
        }

        $spinOff->update($toUpdate);
        return redirect()->route('transferencia.tecnologica.spin_offs.show', $spinOff->id)->with('success', 'Spin-Off/Startup actualizada exitosamente.');
    }

    public function destroy($id)
    {
        try {
            $spinOff = SpinOff::findOrFail($id);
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
