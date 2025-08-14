<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Vinculacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;


class VinculacionController extends Controller
{
    public function create($proyecto_id)
    {
        try {
            $proyecto = Proyecto::with('vinculacion', 'escuela')->findOrFail($proyecto_id);
            $vinculacionExistente = $proyecto->vinculacion;
            $oers = \App\Models\Oer::orderBy('nombre')->get();
            $aers = \App\Models\Aer::orderBy('nombre')->get();
            $ods = \App\Models\Ods::orderBy('nombre')->get();
            // === Variables para el modal de registro rápido (idéntico a registro.blade.php) ===
            $escuelas = \App\Models\Escuela::where('activo', true)->orderBy('nombre', 'asc')->get();
            $oficinas = \App\Models\Oficina::orderBy('nombre', 'asc')->get();
            $cargos = \App\Models\CargoAdministrativo::orderBy('nombre')->get();
            $generos = collect([
                (object)[ 'id_genero' => 1, 'nombre' => 'Masculino' ],
                (object)[ 'id_genero' => 2, 'nombre' => 'Femenino' ],
                (object)[ 'id_genero' => 3, 'nombre' => 'Otro' ],
                (object)[ 'id_genero' => 4, 'nombre' => 'No seleccionado' ],
            ]);
            $tiposPersona = collect([
                (object)[ 'id_tipo_persona' => 1, 'tipo' => 'Estudiante' ],
                (object)[ 'id_tipo_persona' => 2, 'tipo' => 'Docente' ],
                (object)[ 'id_tipo_persona' => 3, 'tipo' => 'Administrativo' ],
                (object)[ 'id_tipo_persona' => 4, 'tipo' => 'Externo' ],
            ]);
            return view('proyectos.vinculacion', compact('proyecto', 'vinculacionExistente', 'oers', 'aers', 'ods', 'escuelas', 'oficinas', 'cargos', 'generos', 'tiposPersona'));
        } catch (\Exception $e) {
            return view('proyectos.vinculacion', [
                'proyecto' => null,
                'vinculacionExistente' => null,
                'oers' => collect([]),
                'aers' => collect([]),
                'ods' => collect([]),
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function store(Request $request, $proyecto_id)
    {
        // --- LOG INICIAL: Imprime todo el request recibido ---
        \Log::info('REQUEST COMPLETO VINCULACION', $request->all());
        if (!$request->has('oer')) {
            \Log::warning('NO LLEGA OER EN REQUEST', $request->all());
        }
        if (!$request->has('ods')) {
            \Log::warning('NO LLEGA ODS EN REQUEST', $request->all());
        }
        if (!$request->has('instituciones')) {
            \Log::warning('NO LLEGA INSTITUCIONES EN REQUEST', $request->all());
        }

        try {
            \Log::info('ANTES VALIDACION', $request->all());
            // Validar primero los campos obligatorios
            $validated = $request->validate([
                'oer' => 'required|array|min:1',
                'oer.*.id_oer' => 'required|integer|exists:oer,id_oer',
                'oer.*.aer' => 'required|array|min:1',
                'oer.*.aer.*' => 'required|integer|exists:aer,id_aer',
                'ods' => 'required|array|min:1',
                'ods.*' => 'required|integer|exists:ods,id_ods',
            ]);

            // Validar instituciones solo si existen y no están vacías
            if ($request->has('instituciones') && !empty(array_filter($request->instituciones))) {
                $institucionesValidation = $request->validate([
                    'instituciones' => 'array',
                    'instituciones.*.tipo' => 'required|string|in:privada,publica,sin_fines_lucro',
                    'instituciones.*.nombre_institucion' => 'required|string|max:255',
                    'instituciones.*.nombre_representante' => 'nullable|string|max:255',
                    'instituciones.*.dni_representante' => 'nullable|string|max:15',
                    'instituciones.*.cargo_representante' => 'nullable|string|max:255',
'instituciones.*.correo_representante' => 'nullable|string|max:255',
                ]);

                // Combinar las validaciones
                $validated = array_merge($validated, $institucionesValidation);
            } else {
                // Si no hay instituciones, establecer como array vacío
                $validated['instituciones'] = [];
            }

            \Log::info('VALIDADO: OER', $validated['oer'] ?? []);
            \Log::info('VALIDADO: ODS', $validated['ods'] ?? []);
            \Log::info('VALIDADO: INSTITUCIONES', $validated['instituciones'] ?? []);

            try {
                DB::beginTransaction();

                $proyecto = Proyecto::findOrFail($proyecto_id);
                $vinculacion = Vinculacion::create([
                    'id_proyecto' => $proyecto->id_proyecto,
                ]);

                \Log::info('ANTES DE GUARDAR OER Y AER');
                // OER y AER
                foreach ($validated['oer'] as $oerData) {
                    \Log::info('GUARDANDO OER', $oerData);
                    $vOer = $vinculacion->vinculacionOer()->create([
                        'id_oer' => $oerData['id_oer'],
                    ]);
                    \Log::info('GUARDANDO AER PARA OER', $oerData['aer']);
                    foreach ($oerData['aer'] as $id_aer) {
                        $vOer->vinculacionOerAer()->create([
                            'id_aer' => $id_aer,
                        ]);
                    }
                }

                \Log::info('ANTES DE GUARDAR ODS');
                // ODS
                foreach ($validated['ods'] as $id_ods) {
                    \Log::info('GUARDANDO ODS', ['id_ods' => $id_ods]);
                    $vinculacion->vinculacionOds()->create([
                        'id_ods' => $id_ods,
                    ]);
                }

                \Log::info('ANTES DE GUARDAR INSTITUCIONES');
            // Instituciones colaboradoras (opcional)
            if (isset($validated['instituciones']) && is_array($validated['instituciones']) && count($validated['instituciones']) > 0) {
                foreach ($validated['instituciones'] as $inst) {
                    \Log::info('GUARDANDO INSTITUCION', $inst);
                    $vinculacion->institucionesColaboradoras()->create([
                        'tipo' => $inst['tipo'],
                        'nombre_institucion' => $inst['nombre_institucion'],
                        'nombre_representante' => $inst['nombre_representante'] ?? null,
                        'dni_representante' => $inst['dni_representante'] ?? null,
                        'cargo_representante' => $inst['cargo_representante'] ?? null,
                        'correo_representante' => $inst['correo_representante'] ?? null,
                    ]);
                }
            } else {
                \Log::info('NO HAY INSTITUCIONES PARA GUARDAR');
            }

                \Log::info('ANTES DEL COMMIT');
                DB::commit();
                \Log::info('VINCULACION EXITOSA', ['proyecto_id' => $proyecto->id_proyecto]);

                // --- Notificación por correo a los integrantes ---
                try {
                    $integrantes = \DB::table('integrantes')->where('proyecto_id', $proyecto->id_proyecto)->get();
                    foreach ($integrantes as $integrante) {
                        $persona = \DB::table('persona')->where('nro_doc', $integrante->dni)->first();
                        if ($persona && $persona->correo) {
                            \Mail::to($persona->correo)->send(new \App\Mail\VinculacionRegistrada(
                                $integrante->nombre,
                                $proyecto->titulo,
                                'Se ha registrado una nueva vinculación para el proyecto ' . $proyecto->titulo . '. Puedes revisar los detalles en el sistema.'
                            ));
                        }
                    }
                } catch (\Exception $e) {
                    \Log::error('Error enviando correo a integrantes', ['error' => $e->getMessage()]);
                }

                // Respuesta: JSON para peticiones AJAX; redirect normal para formularios tradicionales
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Vinculación registrada con éxito.',
                        'redirect' => route('proyectos.show', $proyecto->id_proyecto)
                    ]);
                }
                return redirect()->route('proyectos.show', $proyecto->id_proyecto)
                                 ->with('success', 'Vinculación registrada con éxito.');

            } catch (Exception $e) {
                DB::rollBack();
                // Devolver una respuesta JSON en caso de error para que el frontend la pueda procesar
                return response()->json([
                    'success' => false,
                    'message' => 'Error al registrar la vinculación: ' . $e->getMessage(),
                    'errors' => ['general' => [$e->getMessage()]] // Formato consistente con errores de validación
                ], 500); // Usar un código de estado de error del servidor
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('VALIDACION FALLIDA VINCULACION', [
                'errors' => $e->validator->errors()->toArray(),
                'input' => $request->all()
            ]);
            // Log de los campos individuales
            \Log::error('OER en input:', ['oer' => $request->input('oer')]);
            \Log::error('ODS en input:', ['ods' => $request->input('ods')]);
            \Log::error('Instituciones en input:', ['instituciones' => $request->input('instituciones')]);
            throw $e;
        }
    }

    public function show($proyecto_id)
    {
        try {
            $proyecto = Proyecto::with(['vinculacion.vinculacionOer.aer', 'vinculacion.vinculacionOds', 'vinculacion.instituciones', 'escuela'])->findOrFail($proyecto_id);
            if (!$proyecto->vinculacion) {
                return redirect()->route('vinculacion.create', $proyecto_id)
                                ->with('info', 'Este proyecto aún no tiene vinculación registrada.');
            }
            $vinculacion = $proyecto->vinculacion;
            return view('proyectos.vinculacion-detalle', compact('proyecto', 'vinculacion'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al cargar la vinculación: ' . $e->getMessage()]);
        }
    }

    public function edit($proyecto_id)
    {
        try {
            $proyecto = Proyecto::with(['vinculacion.vinculacionOer.aer', 'vinculacion.vinculacionOds', 'vinculacion.instituciones', 'escuela'])->findOrFail($proyecto_id);
            if (!$proyecto->vinculacion) {
                return redirect()->route('vinculacion.create', $proyecto_id)
                                ->with('info', 'Este proyecto no tiene vinculación registrada. Créela aquí.');
            }
            $vinculacionExistente = $proyecto->vinculacion;
            return view('proyectos.vinculacion', compact('proyecto', 'vinculacionExistente'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al cargar la vinculación para editar: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, $proyecto_id)
    {
        // Validar primero los campos obligatorios
        $validated = $request->validate([
            'oer' => 'required|array|min:1',
            'oer.*.id_oer' => 'required|integer|exists:oer,id_oer',
            'oer.*.aer' => 'required|array|min:1',
            'oer.*.aer.*' => 'required|integer|exists:aer,id_aer',
            'ods' => 'required|array|min:1',
            'ods.*' => 'required|integer|exists:ods,id_ods',
        ]);

        // Validar instituciones solo si existen y no están vacías
        if ($request->has('instituciones') && !empty(array_filter($request->instituciones))) {
            $institucionesValidation = $request->validate([
                'instituciones' => 'array',
                'instituciones.*.tipo' => 'required|string|in:privada,publica,sin_fines_lucro',
                'instituciones.*.nombre_institucion' => 'required|string|max:255',
                'instituciones.*.id_representante' => 'nullable|integer|exists:persona,id_persona',
                'instituciones.*.nombre_representante' => 'nullable|string|max:255',
                'instituciones.*.dni_representante' => 'nullable|string|max:15',
                'instituciones.*.cargo_representante' => 'nullable|string|max:255',
'instituciones.*.correo_representante' => 'nullable|string|max:255',
            ]);

            // Combinar las validaciones
            $validated = array_merge($validated, $institucionesValidation);
        } else {
            // Si no hay instituciones, establecer como array vacío
            $validated['instituciones'] = [];
        }

        try {
            DB::beginTransaction();
            $proyecto = Proyecto::findOrFail($proyecto_id);
            $vinculacion = $proyecto->vinculacion;
            if (!$vinculacion) {
                return back()->withErrors(['error' => 'No existe vinculación para este proyecto']);
            }
            // Eliminar detalles previos
            $vinculacion->vinculacionOer()->each(function($oer) {
                $oer->aer()->delete();
            });
            $vinculacion->vinculacionOer()->delete();
            $vinculacion->vinculacionOds()->delete();
            $vinculacion->institucionesColaboradoras()->delete();
            // Guardar nuevos OER/AER
            foreach ($validated['oer'] as $oerData) {
                $vOer = $vinculacion->vinculacionOer()->create([
                    'id_oer' => $oerData['id_oer'],
                ]);
                foreach ($oerData['aer'] as $id_aer) {
                    $vOer->vinculacionOerAer()->create([
                        'id_aer' => $id_aer,
                    ]);
                }
            }
            // Guardar nuevos ODS
            foreach ($validated['ods'] as $id_ods) {
                $vinculacion->vinculacionOds()->create([
                    'id_ods' => $id_ods,
                ]);
            }
            // Guardar nuevas instituciones
            foreach ($validated['instituciones'] as $inst) {
                // Buscar o crear persona representante
                $persona = \App\Models\Persona::firstOrCreate(
                    ['nro_doc' => $inst['dni_representante']],
                    ['nombres' => $inst['nombre_representante']]
                );
                $vinculacion->institucionesColaboradoras()->create([
                    'tipo' => $inst['tipo'],
                    'nombre_institucion' => $inst['nombre_institucion'],
                    'id_representante' => $persona->id_persona,
                    'nombre_representante' => $inst['nombre_representante'],
                    'dni_representante' => $inst['dni_representante'],
                    'cargo_representante' => $inst['cargo_representante'],
                ]);
            }
            DB::commit();
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Vinculación actualizada con éxito.',
                    'redirect' => route('proyectos.show', $proyecto->id_proyecto)
                ]);
            }
            return redirect()->route('proyectos.show', $proyecto->id_proyecto)
                             ->with('success', 'Vinculación actualizada con éxito.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la vinculación: ' . $e->getMessage(),
                'errors' => ['general' => [$e->getMessage()]]
            ], 500);
        }
    }

    public function destroy($proyecto_id)
    {
        try {
            $proyecto = Proyecto::findOrFail($proyecto_id);
            $vinculacion = $proyecto->vinculacion;

            if (!$vinculacion) {
                return back()->withErrors(['error' => 'No se encontró vinculación para este proyecto']);
            }

            // Realizar un borrado físico en lugar de un borrado lógico
            $vinculacion->delete();

            return redirect()->route('proyectos.index')
                            ->with('success', 'Vinculación eliminada exitosamente para el proyecto ' . $proyecto->codigo);

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al eliminar la vinculación: ' . $e->getMessage()]);
        }
    }

    public function index()
    {
        $vinculaciones = Vinculacion::with([
            'proyecto',
            'vinculacionOer.oer',
            'vinculacionOer.aer.aer',
            'vinculacionOds.ods',
            'instituciones'
        ])->latest()->get();

        return view('vinculaciones.index', compact('vinculaciones'));
    }
}
// ...
