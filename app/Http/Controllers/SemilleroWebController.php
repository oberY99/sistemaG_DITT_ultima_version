<?php

namespace App\Http\Controllers;

use App\Models\Semillero;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SemilleroWebController extends Controller
{
    public function index(Request $request)
    {
        $query = Semillero::query()->orderByDesc('created_at');
        if ($request->filled('buscar')) {
            $term = trim($request->get('buscar'));
            $query->where(function ($q) use ($term) {
                $q->where('nombre', 'like', "%{$term}%")
                  ->orWhere('codigo', 'like', "%{$term}%");
            });
        }
        if ($request->boolean('solo_activos')) {
            $query->where('activo', true);
        }
        if ($request->filled('estado')) {
            $estado = $request->get('estado');
            $query->where('activo', $estado === 'Activo');
        }
        if ($request->filled('coordinador')) {
            $coord = (int) $request->get('coordinador');
            $query->where('id_coordinador', $coord);
        }
        if ($request->filled('desde')) {
            $query->whereDate('fecha_creacion', '>=', $request->get('desde'));
        }
        if ($request->filled('hasta')) {
            $query->whereDate('fecha_creacion', '<=', $request->get('hasta'));
        }

        $semilleros = $query->with('coordinador')->paginate(10)->appends($request->query());

        // KPIs globales
        $kpiTotal = Semillero::count();
        $kpiActivos = Semillero::where('activo', true)->count();
        $kpiInactivos = $kpiTotal - $kpiActivos;
        $kpiConProyecto = Semillero::whereNotNull('id_proyecto')->count();

        $coordinadores = \App\Models\Persona::orderBy('nombres')->get(['id_persona','nombres']);

        return view('semilleros.index', compact('semilleros','kpiTotal','kpiActivos','kpiInactivos','kpiConProyecto','coordinadores'));
    }

    public function create()
    {
        $coordinadores = Persona::orderBy('nombres')->limit(50)->get(['id_persona','nombres']);
        return view('semilleros.create', compact('coordinadores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:100'],
            'descripcion' => ['nullable','string'],
            'mision' => ['nullable','string'],
            'vision' => ['nullable','string'],
            'email_contacto' => ['nullable','email','max:100'],
            'id_coordinador' => ['nullable','integer'],
            'fecha_creacion' => ['nullable','date'],
            'estado' => ['nullable','in:Activo,En pausa,Inactivo'],
            'areas' => ['nullable','array'],
            'areas.*' => ['integer'],
        ]);

        $data['codigo'] = Semillero::generarCodigo();
        // Documento de constitución: asignar solo si existe, si no, dejar NULL
        try {
            if (Schema::hasTable('documento') && Schema::hasColumn('semillero', 'id_documento_constitucion')) {
                $docId = DB::table('documento')->value('id_documento');
                if ($docId) {
                    $data['id_documento_constitucion'] = (int)$docId;
                } else {
                    $data['id_documento_constitucion'] = null;
                }
            }
        } catch (\Throwable $e) {
            $data['id_documento_constitucion'] = null;
        }
        // Activación basada en estado seleccionado (si existe la columna)
        $data['activo'] = ($data['estado'] ?? 'Activo') === 'Activo';

        $areas = $data['areas'] ?? [];
        unset($data['areas']);
        $semillero = Semillero::create($data);
        if (!empty($areas)) {
            $semillero->areas()->sync($areas);
        }

        return redirect()->route('proyectos.semilleros')->with('success', 'Semillero creado correctamente');
    }

    public function edit(int $id)
    {
        try {
            $semillero = Semillero::findOrFail($id);
            $coordinadores = Persona::orderBy('nombres')->limit(50)->get(['id_persona','nombres']);
            // KPIs básicos
            $kpiCursos = DB::table('semillero_curso')->where('id_semillero', $id)->count();
            $kpiActividades = DB::table('semillero_actividad')->where('id_semillero', $id)->count();
            $kpiInformes = Schema::hasTable('informes') && Schema::hasColumn('informes','id_semillero')
                ? (int) DB::table('informes')->where('id_semillero', $id)->count()
                : 0;
            $kpiResultados = $semillero->resultados()->count();

            $resultados = $semillero->resultados()->orderByDesc('fecha')->get();
            // Seguimiento mensual de documentos (filtro opcional)
            $mes = request('mes');
            $documentosQuery = $semillero->documentos()->orderByDesc('fecha')->orderByDesc('created_at');
            if (!empty($mes) && is_string($mes)) {
                try {
                    [$y, $m] = explode('-', $mes);
                    $documentosQuery->whereYear('fecha', (int) $y)->whereMonth('fecha', (int) $m);
                } catch (\Throwable $e) {
                    // ignorar formato inválido de mes
                }
            }
            $documentos = $documentosQuery->get();
            $kpiMes = [
                'total' => $documentos->count(),
                'completados' => $documentos->where('estado', 'Completado')->count(),
                'promedio_avance' => $documentos->count() ? round($documentos->avg('avance'), 1) : 0,
            ];

            // Mostrar solo activos por defecto
            $integrantes = \App\Models\SemilleroIntegrante::with('persona')
                ->where('id_semillero', $semillero->id_semillero)
                ->where('activo', true)
                ->orderByDesc('created_at')
                ->get();

            return view('semilleros.edit', compact('semillero', 'coordinadores', 'kpiCursos', 'kpiActividades', 'kpiInformes', 'kpiResultados', 'resultados', 'documentos', 'integrantes', 'kpiMes', 'mes'));
        } catch (\Throwable $e) {
            Log::error('Error al cargar edición de semillero', [
                'semillero_id' => $id,
                'message' => $e->getMessage(),
            ]);
            return response('Error al cargar edición de semillero: '.$e->getMessage(), 500);
        }
    }

    public function update(Request $request, int $id)
    {
        $semillero = Semillero::findOrFail($id);
        $data = $request->validate([
            'nombre' => ['required','string','max:100'],
            'descripcion' => ['nullable','string'],
            'mision' => ['nullable','string'],
            'vision' => ['nullable','string'],
            'email_contacto' => ['nullable','email','max:100'],
            'id_coordinador' => ['nullable','integer'],
            'fecha_creacion' => ['nullable','date'],
            'estado' => ['nullable','in:Activo,En pausa,Inactivo'],
            'areas' => ['nullable','array'],
            'areas.*' => ['integer'],
            'id_proyecto' => ['nullable','integer'],
        ]);

        $areas = $data['areas'] ?? [];
        unset($data['areas']);
        $semillero->update($data);
        $semillero->areas()->sync($areas);

        return redirect()->route('proyectos.semilleros')->with('success', 'Semillero actualizado');
    }

    public function vincularProyecto(Request $request, int $id)
    {
        $semillero = Semillero::findOrFail($id);
        $data = $request->validate(['id_proyecto' => ['required','integer']]);
        $semillero->update(['id_proyecto' => $data['id_proyecto']]);
        return redirect()->back()->with('success', 'Semillero vinculado al proyecto');
    }

    public function desvincularProyecto(int $id)
    {
        $semillero = Semillero::findOrFail($id);
        $semillero->update(['id_proyecto' => null]);
        return redirect()->back()->with('success', 'Proyecto desvinculado');
    }

    public function buscarProyectos(Request $request)
    {
        $q = trim((string)$request->get('q',''));
        if ($q === '') return response()->json([]);
        $proyectos = \App\Models\Proyecto::withoutGlobalScopes()
            ->where('activo', true)
            ->where(function($qq) use ($q){
                $qq->where('titulo', 'like', "%$q%")
                   ->orWhere('codigo', 'like', "%$q%")
                   ->orWhere('nombre_comercial', 'like', "%$q%")
                   ->orWhere('descripcion', 'like', "%$q%");
            })
            ->orderBy('created_at','desc')
            ->limit(10)
            ->get(['id_proyecto','codigo','titulo']);
        return response()->json($proyectos);
    }

    public function updateEntregableInline(Request $request, int $id, int $docId)
    {
        $semillero = Semillero::findOrFail($id);
        $doc = $semillero->documentos()->where('id', $docId)->firstOrFail();
        $data = $request->validate([
            'campo' => ['required','in:titulo,fecha,entregable,estado,avance,prioridad,etiquetas'],
            'valor' => ['nullable','string'],
        ]);
        $campo = $data['campo'];
        $valor = $data['valor'];
        if ($campo === 'avance') { $valor = max(0, min(100, (int)$valor)); }
        if ($campo === 'fecha' && $valor === '') { $valor = null; }
        $doc->update([$campo => $valor]);
        return response()->json(['success' => true]);
    }

    public function toggle(int $id)
    {
        $s = Semillero::findOrFail($id);
        $s->update(['activo' => !$s->activo]);
        return redirect()->back()->with('success', 'Estado actualizado');
    }

    // Resultados (logros)
    public function addResultado(Request $request, int $id)
    {
        $semillero = Semillero::findOrFail($id);
        $data = $request->validate([
            'titulo' => ['required','string','max:150'],
            'tipo' => ['required','in:Publicación,Prototipo,Divulgación,Otro'],
            'fecha' => ['nullable','date'],
            'evidencia_url' => ['nullable','url','max:255'],
            'descripcion' => ['nullable','string']
        ]);
        $data['id_semillero'] = $semillero->id_semillero;
        \App\Models\SemilleroResultado::create($data);
        return redirect()->back()->with('success', 'Resultado agregado');
    }

    public function deleteResultado(int $id, int $resultadoId)
    {
        $semillero = Semillero::findOrFail($id);
        $res = $semillero->resultados()->where('id', $resultadoId)->first();
        if ($res) { $res->delete(); }
        return redirect()->back()->with('success', 'Resultado eliminado');
    }

    public function uploadDocumento(Request $request, int $id)
    {
        $semillero = Semillero::findOrFail($id);
        $data = $request->validate([
            'archivo' => ['required','file','mimes:pdf','max:5120'], // Solo PDF, 5MB
            'fecha' => ['nullable','date'],
            'titulo' => ['nullable','string','max:150'],
            'entregable' => ['nullable','string','max:100'],
            'estado' => ['nullable','in:Pendiente,En proceso,Completado,Observado'],
            'avance' => ['nullable','integer','between:0,100'],
            'prioridad' => ['nullable','in:Baja,Media,Alta'],
            'etiquetas' => ['nullable','string','max:500'],
            'id_integrante' => ['nullable','integer'],
            'id_proyecto' => ['nullable','integer'],
            'tipo' => ['nullable','string','max:50'],
        ]);

        $file = $data['archivo'];
        $path = $file->store('semilleros/'.$semillero->id_semillero, 'public');

        \App\Models\SemilleroDocumento::create([
            'id_semillero' => $semillero->id_semillero,
            'fecha' => $data['fecha'] ?? null,
            'titulo' => $data['titulo'] ?? null,
            'entregable' => $data['entregable'] ?? null,
            'estado' => $data['estado'] ?? 'Pendiente',
            'avance' => $data['avance'] ?? 0,
            'prioridad' => $data['prioridad'] ?? 'Media',
            'etiquetas' => $data['etiquetas'] ?? null,
            'id_integrante' => $data['id_integrante'] ?? null,
            'id_proyecto' => $data['id_proyecto'] ?? null,
            'tipo' => $data['tipo'] ?? null,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return redirect()->back()->with('success', 'Documento subido');
    }

    public function deleteDocumento(int $id, int $docId)
    {
        $semillero = Semillero::findOrFail($id);
        $doc = $semillero->documentos()->where('id', $docId)->first();
        if ($doc) {
            try { Storage::disk('public')->delete($doc->path); } catch (\Throwable $e) {}
            $doc->delete();
        }
        return redirect()->back()->with('success', 'Documento eliminado');
    }

    public function verDocumento(int $id, int $docId)
    {
        $semillero = Semillero::findOrFail($id);
        $doc = $semillero->documentos()->where('id', $docId)->firstOrFail();
        $path = storage_path('app/public/' . $doc->path);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.($doc->original_name ?? basename($doc->path)).'"'
        ]);
    }

    public function addIntegrante(Request $request, int $id)
    {
        $semillero = Semillero::findOrFail($id);
        // Normalizar DNI: si viene "Nombre (12345678)" limpiar a solo dígitos
        $dniRaw = (string) $request->input('dni', '');
        if ($dniRaw !== '') {
            $dniClean = preg_replace('/\D+/', '', $dniRaw);
            $request->merge(['dni' => $dniClean]);
        }
        $data = $request->validate([
            'dni' => ['nullable','string','max:20'],
            'persona_id' => ['nullable','integer'],
            'rol' => ['nullable','string','max:50'],
        ]);
        if (empty($data['dni']) && empty($data['persona_id'])) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Selecciona una persona de la lista o escribe un DNI.'], 422);
            }
            return redirect()->back()->with('error', 'Selecciona una persona de la lista o escribe un DNI.');
        }
        \Illuminate\Support\Facades\Log::info('Semillero addIntegrante request', [
            'id' => $id,
            'payload' => $data,
        ]);

        $persona = null;
        if (!empty($data['persona_id'])) {
            $persona = Persona::find($data['persona_id']);
        } elseif (!empty($data['dni'])) {
            $q = trim((string) $data['dni']);
            $qSan = str_replace([' ', '-', '.'], '', $q);
            if ($q !== '') {
                if (is_numeric($qSan)) {
                    // Buscar por DNI (permite coincidencias parciales por si el usuario no escribe completo)
                    $persona = Persona::where('nro_doc', 'like', "%$qSan%")
                        ->orderBy('nombres')
                        ->first();
                }
                // Si no es un DNI o no hubo match por DNI, intentar por nombre
                if (!$persona) {
                    $persona = Persona::where('nombres', 'like', "%$q%")
                        ->orderBy('nombres')
                        ->first();
                }
            }
        }

        if (!$persona) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Persona no encontrada'], 422);
            }
            return redirect()->back()->with('error', 'Persona no encontrada. Selecciona de la lista o escribe un DNI/nombre válido.');
        }

        // Armamos los valores por defecto solo con columnas que existan en BD
        // No duplicar datos de persona: solo guardar la referencia y rol/estado
        $defaults = [
            'activo' => true,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('semillero_integrante', 'rol')) {
            $defaults['rol'] = $data['rol'] ?? 'Miembro';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('semillero_integrante', 'fecha_inicio')) {
            $defaults['fecha_inicio'] = now()->toDateString();
        }

        // Construir atributos de creación respetando columnas existentes
        $createAttrs = [
            'id_semillero' => $semillero->id_semillero,
            'id_persona' => $persona->id_persona,
            'activo' => true,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('semillero_integrante', 'fecha_ingreso')) {
            $createAttrs['fecha_ingreso'] = now()->toDateString();
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('semillero_integrante', 'fecha_inicio')) {
            $createAttrs['fecha_inicio'] = now()->toDateString();
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('semillero_integrante', 'rol')) {
            $createAttrs['rol'] = $data['rol'] ?? 'Miembro';
        }

        // Algunos esquemas antiguos obligan id_rol_proyecto; si existe la columna, poner valor seguro por defecto
        if (\Illuminate\Support\Facades\Schema::hasColumn('semillero_integrante', 'id_rol_proyecto') && !isset($createAttrs['id_rol_proyecto'])) {
            $createAttrs['id_rol_proyecto'] = 1; // 1: Miembro genérico
        }

        $integrante = \App\Models\SemilleroIntegrante::firstOrCreate([
            'id_semillero' => $semillero->id_semillero,
            'id_persona' => $persona->id_persona,
        ], $createAttrs);
        \Illuminate\Support\Facades\Log::info('Semillero integrante agregado/obtenido', [
            'semillero_id' => $semillero->id_semillero,
            'integrante_id' => $integrante->id_semillero_integrante,
        ]);
        if ($request->ajax()) {
            $dni = $persona->nro_doc;
            $nombre = $persona->nombres;
            $correo = $persona->correo;
            return response()->json([
                'success' => true,
                'integrante' => [
                    'id' => $integrante->id_semillero_integrante,
                    'dni' => $dni,
                    'nombre' => $nombre,
                    'correo' => $correo,
                    'rol' => $integrante->rol,
                    'fecha_inicio' => optional($integrante->fecha_inicio)->format('d/m/Y'),
                    'activo' => (bool) $integrante->activo,
                ]
            ]);
        }
        return redirect()->back()->with('success', 'Integrante agregado');
    }

    public function toggleIntegrante(int $id, int $integranteId)
    {
        $semillero = Semillero::findOrFail($id);
        $integrante = \App\Models\SemilleroIntegrante::where('id_semillero', $semillero->id_semillero)
            ->where('id_semillero_integrante', $integranteId)
            ->firstOrFail();
        $nuevoEstado = !$integrante->activo;
        $updates = ['activo' => $nuevoEstado];
        if (!$nuevoEstado && \Illuminate\Support\Facades\Schema::hasColumn('semillero_integrante', 'fecha_salida')) {
            $updates['fecha_salida'] = now()->toDateString();
        }
        if ($nuevoEstado) {
            // Reingreso: opcionalmente limpiar fecha_salida
            if (\Illuminate\Support\Facades\Schema::hasColumn('semillero_integrante', 'fecha_salida')) {
                $updates['fecha_salida'] = null;
            }
        }
        $integrante->update($updates);
        return redirect()->back()->with('success', 'Estado del integrante actualizado');
    }

    public function deleteIntegrante(int $id, int $integranteId)
    {
        $semillero = Semillero::findOrFail($id);
        $integrante = \App\Models\SemilleroIntegrante::where('id_semillero', $semillero->id_semillero)
            ->where('id_semillero_integrante', $integranteId)
            ->first();
        if ($integrante) {
            // Borrado duro + limpieza de documentos asociados si existieran
            try {
                foreach ($integrante->documentos as $doc) {
                    try { Storage::disk('public')->delete($doc->path); } catch (\Throwable $e) {}
                    $doc->delete();
                }
            } catch (\Throwable $e) {}
            $integrante->delete();
        }
        return redirect()->back()->with('success', 'Integrante eliminado');
    }

    public function uploadIntegranteDocumento(Request $request, int $id, int $integranteId)
    {
        $semillero = Semillero::findOrFail($id);
        $integrante = \App\Models\SemilleroIntegrante::where('id_semillero', $semillero->id_semillero)
            ->where('id_semillero_integrante', $integranteId)
            ->firstOrFail();

        $data = $request->validate([
            'archivo' => ['required','file','max:5120'],
            'titulo' => ['nullable','string','max:150'],
            'tipo' => ['nullable','string','max:50'],
        ]);

        $file = $data['archivo'];
        $path = $file->store('semilleros/'.$semillero->id_semillero.'/integrantes/'.$integrante->id_semillero_integrante, 'public');

        \App\Models\SemilleroIntegranteDocumento::create([
            'id_semillero_integrante' => $integrante->id_semillero_integrante,
            'titulo' => $data['titulo'] ?? null,
            'tipo' => $data['tipo'] ?? null,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return redirect()->back()->with('success', 'Documento del integrante subido');
    }

    public function deleteIntegranteDocumento(int $id, int $integranteId, int $docId)
    {
        $semillero = Semillero::findOrFail($id);
        $integrante = \App\Models\SemilleroIntegrante::where('id_semillero', $semillero->id_semillero)
            ->where('id_semillero_integrante', $integranteId)
            ->firstOrFail();
        $doc = $integrante->documentos()->where('id', $docId)->first();
        if ($doc) {
            try { Storage::disk('public')->delete($doc->path); } catch (\Throwable $e) {}
            $doc->delete();
        }
        return redirect()->back()->with('success', 'Documento del integrante eliminado');
    }
}
