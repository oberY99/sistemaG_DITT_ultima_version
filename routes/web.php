<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardGerencialController;

// Ruta para obtener tareas POI vía AJAX
Route::post('/dashboard/tareas-poi-ajax', [DashboardGerencialController::class, 'tareasPoiAjax'])
    ->name('dashboard.tareasPoiAjax')
    ->middleware('auth');

// Ruta para obtener tareas POI filtradas (AJAX dashboard)
Route::get('/dashboard/gerencial/poi-tareas', [DashboardGerencialController::class, 'tareasPoiAjax'])->name('dashboard.gerencial.poi-tareas');
use App\Http\Controllers\Transferencia\TransferenciaTecnologicaController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\VinculacionController;
use App\Http\Controllers\EquipoProyectoController;
use App\Http\Controllers\OerController;
use App\Livewire\ProyectosInnovacion;
use App\Livewire\ProyectosSubvenciones;
use App\Livewire\ProyectosCumplimiento;
use App\Livewire\ProyectosListado;
use App\Livewire\EventosCalendario;
use Illuminate\Support\Facades\Log;

// ============================================================================
// RUTAS PÚBLICAS (Sin autenticación)
// ============================================================================

// Ruta principal - redirige según autenticación
Route::get('/', function () {
    return Auth::check() ? redirect('/inicio') : redirect('/login');
});

// Ruta de depuración para ver la estructura de la tabla proyecto
Route::get('/debug/proyecto-schema', function() {
    try {
        $columns = \Schema::getColumnListing('proyecto');
        $proyecto = \App\Models\Proyecto::first();
        return response()->json([
            'columns' => $columns,
            'first_project' => $proyecto ? $proyecto->toArray() : null
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
})->middleware('auth');

// Ruta de depuración para ver el contenido de un archivo
Route::get('/debug-layout', function () {
    $path = resource_path('views/layouts/app.blade.php');
    if (!File::exists($path)) {
        return 'File not found: ' . $path;
    }
    return '<pre>' . e(File::get($path)) . '</pre>';
});

// Rutas de autenticación
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/inicio');
    }

    return back()->withErrors(['username' => 'Credenciales incorrectas']);
});

Route::post('/logout', function (Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// Rutas públicas de registro de proyectos
Route::get('/registro-proyecto', [ProyectoController::class, 'create'])->name('proyecto.registro');
Route::post('/registro-proyecto', [ProyectoController::class, 'store'])->name('proyecto.store');

// Rutas públicas de vinculación
Route::get('/proyecto/{id}/vinculacion', [VinculacionController::class, 'create'])->name('vinculacion.create');
Route::post('/proyecto/{id}/vinculacion', [VinculacionController::class, 'store'])->name('vinculacion.store');

// API pública
Route::post('/api/persona/registro-rapido', [PersonaController::class, 'registroRapido'])->name('api.persona.registro');

// ============================================================================
// RUTAS PROTEGIDAS (Requieren autenticación)
// ============================================================================

    // Ruta de inicio (solo requiere autenticación)
    Route::get('/inicio', function () {
        try {
            $proyectosCount = \App\Models\Proyecto::where('activo', true)->count();
            $proyectos = \App\Models\Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
                ->where('activo', true)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            return view('inicio', compact('proyectosCount', 'proyectos'));
        } catch (\Exception $e) {
            // Si hay error con los modelos, mostrar vista básica
            return view('inicio', ['proyectosCount' => 0, 'proyectos' => collect()]);
        }
    })->name('inicio')->middleware('auth');


// ✅ RUTAS PRINCIPALES PROTEGIDAS ✅
Route::middleware(['auth'])->group(function () {

    // RUTA PARA LISTADO DE PROYECTOS
    Route::get('/proyectos/listado', function () {
        return view('proyectos.listado');
    })->name('proyectos.listado');

    // RUTAS PARA GESTIÓN DE PERSONAS
    Route::get('/personas/listado', function() {
        return view('personas.listado');
    })->name('personas.listado');

    Route::get('/personas/estudiantes', function() {
        return view('personas.estudiantes');
    })->name('personas.estudiantes');

    // RUTAS PARA GESTIÓN DE USUARIOS
    Route::get('/usuarios/listado', function() {
        $u = Auth::user();
        $username = strtolower((string)($u->username ?? ''));
        $roleId = (int)($u->id_rol_usuario ?? 0);
        if (!in_array($username, ['ober','ever'], true) && $roleId !== 5) {
            abort(403);
        }
        return view('usuarios.listado');
    })->name('usuarios.listado');

    Route::get('/personas/docentes', function() {
        return view('personas.docentes');
    })->name('personas.docentes');

    Route::get('/personas/administrativos', function() {
        return view('personas.administrativos');
    })->name('personas.administrativos');

    Route::get('/proyectos/innovacion', function () {
        return view('proyectos.innovacion');
    })->name('proyectos.innovacion');

    Route::get('/proyectos/subvenciones', function () {
        return view('proyectos.subvenciones');
    })->name('proyectos.subvenciones');

    Route::get('/proyectos/cumplimiento', function () {
        return view('proyectos.cumplimiento');
    })->name('proyectos.cumplimiento');

    Route::get('/proyectos/informes', function () {
        return view('proyectos.informes');
    })->name('proyectos.informes');

    Route::get('/configuracion/roles', function () {
        return view('configuracion.roles');
    })->name('configuracion.roles');

    Route::get('/proyectos/semilleros', [App\Http\Controllers\SemilleroWebController::class, 'index'])->name('proyectos.semilleros');
    Route::get('/proyectos/semilleros/crear', [App\Http\Controllers\SemilleroWebController::class, 'create'])->name('proyectos.semilleros.create');
    Route::post('/proyectos/semilleros', [App\Http\Controllers\SemilleroWebController::class, 'store'])->name('proyectos.semilleros.store');
    Route::get('/proyectos/semilleros/{id}', function($id){
        return view('proyectos.semilleros-show', ['id' => (int)$id]);
    })->whereNumber('id')->name('proyectos.semilleros.show');
    Route::get('/proyectos/semilleros/{id}/editar', [App\Http\Controllers\SemilleroWebController::class, 'edit'])->name('proyectos.semilleros.edit');
    Route::put('/proyectos/semilleros/{id}', [App\Http\Controllers\SemilleroWebController::class, 'update'])->name('proyectos.semilleros.update');
    Route::post('/proyectos/semilleros/{id}/toggle', [App\Http\Controllers\SemilleroWebController::class, 'toggle'])->name('proyectos.semilleros.toggle');
    Route::post('/proyectos/semilleros/{id}/resultado', [App\Http\Controllers\SemilleroWebController::class, 'addResultado'])->name('proyectos.semilleros.resultado.add');
    Route::delete('/proyectos/semilleros/{id}/resultado/{resultadoId}', [App\Http\Controllers\SemilleroWebController::class, 'deleteResultado'])->name('proyectos.semilleros.resultado.delete');
    Route::post('/proyectos/semilleros/{id}/documento', [App\Http\Controllers\SemilleroWebController::class, 'uploadDocumento'])->name('proyectos.semilleros.documento.upload');
    Route::delete('/proyectos/semilleros/{id}/documento/{docId}', [App\Http\Controllers\SemilleroWebController::class, 'deleteDocumento'])->name('proyectos.semilleros.documento.delete');
    Route::get('/proyectos/semilleros/{id}/documento/{docId}/ver', [App\Http\Controllers\SemilleroWebController::class, 'verDocumento'])->name('proyectos.semilleros.documento.view');
    Route::post('/proyectos/semilleros/{id}/vincular-proyecto', [App\Http\Controllers\SemilleroWebController::class, 'vincularProyecto'])->name('proyectos.semilleros.vincular');
    Route::post('/proyectos/semilleros/{id}/desvincular-proyecto', [App\Http\Controllers\SemilleroWebController::class, 'desvincularProyecto'])->name('proyectos.semilleros.desvincular');
    Route::get('/api/proyectos/buscar', [App\Http\Controllers\SemilleroWebController::class, 'buscarProyectos'])->name('api.proyectos.buscar');
    Route::post('/proyectos/semilleros/{id}/entregable/{docId}/inline', [App\Http\Controllers\SemilleroWebController::class, 'updateEntregableInline'])->name('proyectos.semilleros.entregable.inline');
    Route::post('/proyectos/semilleros/{id}/integrante', [App\Http\Controllers\SemilleroWebController::class, 'addIntegrante'])->name('proyectos.semilleros.integrante.add');
    Route::post('/proyectos/semilleros/{id}/integrante/{integranteId}/toggle', [App\Http\Controllers\SemilleroWebController::class, 'toggleIntegrante'])->name('proyectos.semilleros.integrante.toggle');
    Route::delete('/proyectos/semilleros/{id}/integrante/{integranteId}', [App\Http\Controllers\SemilleroWebController::class, 'deleteIntegrante'])->name('proyectos.semilleros.integrante.delete');
    Route::post('/proyectos/semilleros/{id}/integrante/{integranteId}/documento', [App\Http\Controllers\SemilleroWebController::class, 'uploadIntegranteDocumento'])->name('proyectos.semilleros.integrante.documento.upload');
    Route::delete('/proyectos/semilleros/{id}/integrante/{integranteId}/documento/{docId}', [App\Http\Controllers\SemilleroWebController::class, 'deleteIntegranteDocumento'])->name('proyectos.semilleros.integrante.documento.delete');

    // Nuevo: Cursos y Actividades Formativas
    Route::get('/proyectos/cursos', function () {
        return view('proyectos.cursos');
    })->name('proyectos.cursos');

    // Nueva vista de gestión integral del curso
    Route::get('/proyectos/cursos/{id}', function($id){
        return view('proyectos.cursos-show', ['id' => (int)$id]);
    })->whereNumber('id')->name('proyectos.cursos.show');

    // Visualización de documentos de curso (PDF)
    Route::get('/proyectos/cursos/{curso}/materiales/{doc}/ver', function($curso, $doc) {
        $documento = \App\Models\CursoDocumento::where('id_curso', $curso)->findOrFail($doc);
        $fullPath = storage_path('app/public/'.$documento->path);
        if (!file_exists($fullPath)) {
            abort(404);
        }
        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($fullPath).'"'
        ]);
    })->whereNumber('curso')->whereNumber('doc')->name('cursos.materiales.documento.view');

    // Páginas dedicadas para crear (igual lógica que Semilleros: vista aparte)
    Route::get('/proyectos/cursos/crear', function(){
        return view('proyectos.cursos-create');
    })->name('proyectos.cursos.create');
    // Página dedicada para editar curso
    Route::get('/proyectos/cursos/{id}/editar', function($id){
        return view('proyectos.cursos-edit', ['id' => (int)$id]);
    })->whereNumber('id')->name('proyectos.cursos.edit');

    Route::get('/proyectos/actividades', function () {
        return view('proyectos.actividades');
    })->name('proyectos.actividades');

    Route::get('/proyectos/actividades/crear', function(){
        return view('proyectos.actividades-create');
    })->name('proyectos.actividades.create');

    // Página de gestión integral de la actividad
    Route::get('/proyectos/actividades/{id}', function($id){
        return view('proyectos.actividades-show', ['id' => (int)$id]);
    })->whereNumber('id')->name('proyectos.actividades.show');

    // Visualización de documentos de actividad (PDF)
    Route::get('/proyectos/actividades/{actividad}/materiales/{doc}/ver', function($actividad, $doc) {
        $documento = \App\Models\ActividadDocumento::where('id_actividad_formativa', $actividad)->findOrFail($doc);
        $fullPath = storage_path('app/public/'.$documento->path);
        if (!file_exists($fullPath)) abort(404);
        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($fullPath).'"'
        ]);
    })->whereNumber('actividad')->whereNumber('doc')->name('actividades.materiales.documento.view');

    // Visualización de documentos de proyecto (PDF)
    Route::get('/proyectos/{proyecto}/documentos/{doc}/ver', function($proyecto, $doc) {
        $documento = \App\Models\ProyectoDocumento::where('id_proyecto', $proyecto)->findOrFail($doc);
        $fullPath = storage_path('app/public/' . $documento->path);
        if (!file_exists($fullPath)) abort(404);
        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($fullPath).'"'
        ]);
    })->whereNumber('proyecto')->whereNumber('doc')->name('proyectos.documentos.documento.view');
    // Página dedicada para editar actividad
    Route::get('/proyectos/actividades/{id}/editar', function($id){
        return view('proyectos.actividades-edit', ['id' => (int)$id]);
    })->whereNumber('id')->name('proyectos.actividades.edit');

    // PI - Plantilla DOI
    Route::get('/pi/doi', function(){
        return view('pi.doi');
    })->name('pi.doi');

    // API para Semilleros
    Route::prefix('api')->group(function () {
        Route::apiResource('semilleros', \App\Http\Controllers\Semillero\SemilleroController::class);
    });

    // Ruta para equipos de proyectos

    // Ruta para reportes
    Route::get('/reportes/analytics', function () {
        return view('reportes.analytics');
    })->name('reportes.analytics');

    // Ruta de compatibilidad para dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    // Módulo de Transferencia Tecnológica (Corregido y centralizado)
    Route::prefix('transferencia-tecnologica')->name('transferencia.')->group(function () {
        // Módulo Principal de Transferencias
        Route::resource('tecnologicas', TransferenciaTecnologicaController::class)->names('tecnologica');

        // Módulo de Spin-Offs (Ver rutas específicas más abajo)

        // Módulo de Niveles TRL (Solo lectura por ahora)
        Route::resource('nivel-trl', \App\Http\Controllers\Transferencia\NivelTrlController::class)->only(['index', 'show'])->names('nivel_trl');

        // Módulo de Contratos
        Route::resource('contratos', \App\Http\Controllers\Transferencia\ContratoTransferenciaController::class);

        Route::get('/trl', App\Livewire\Transferencia\NivelesTrlListado::class)->name('trl');
    });

    // ===============================
    // RUTAS DE PROYECTOS
    // ===============================

    Route::prefix('proyectos')->name('proyectos.')->group(function () {
        Route::get('/', [ProyectoController::class, 'index'])->name('index');
        Route::get('/listar', [ProyectoController::class, 'index'])->name('listar');
        // Vista interna simple para crear/editar en pantalla completa
        Route::get('/crear', [ProyectoController::class, 'createInternal'])->name('create');
        Route::post('/', [ProyectoController::class, 'store'])->name('store');
        Route::get('/{proyecto}', [ProyectoController::class, 'show'])->name('show');
        Route::get('/{proyecto}/editar', function($proyecto){
            $p = \App\Models\Proyecto::findOrFail($proyecto);
            return view('proyectos.edit', ['proyecto' => $p]);
        })->name('edit');
        Route::put('/{proyecto}', [ProyectoController::class, 'update'])->name('update');
        Route::delete('/{proyecto}', [ProyectoController::class, 'destroy'])->name('destroy');

        // Wizard de proyectos
        Route::get('/wizard', function () {
            return view('livewire.wizard-proyecto');
        })->name('wizard');
    });

    // Endpoint JSON: sublíneas por línea (con búsqueda opcional ?q=)
    Route::get('/lineas/{linea}/sublineas', function($linea){
        $q = request('q');
        $query = \App\Models\SublineaInvestigacion::where('activo', 1)
            ->where('id_linea_investigacion', $linea)
            ->orderBy('nombre');
        if ($q) { $query->where('nombre', 'like', "%{$q}%"); }
        return response()->json(
            $query->get(['id','nombre'])
        );
    })->name('lineas.sublineas');

    // ===============================
    // RUTAS DE VINCULACIONES
    // ===============================

    Route::get('/vinculaciones', [VinculacionController::class, 'index'])->name('vinculacion.index');

    // Ruta para obtener los AERs de un OER específico (para Select2 en el wizard)
    Route::get('/oers/{oer}/aers', [OerController::class, 'getAers']);

    // ===============================
    // RUTAS DE ADMINISTRACIÓN
    // ===============================

    Route::prefix('admin')->name('admin.')->middleware('can:admin.user_management')->group(function () {
        Route::resource('usuarios', UsuarioController::class);
    });

    // ===============================
    // RUTAS DE PRESUPUESTOS
    // ===============================

    Route::get('/presupuestos', function () {
        try {
            if (class_exists('\App\Http\Controllers\PresupuestoProyectoController')) {
                return app(\App\Http\Controllers\PresupuestoProyectoController::class)->index();
            }
            return view('presupuestos.index'); // Vista básica si no existe el controlador
        } catch (\Exception $e) {
            return view('presupuestos.index');
        }
    })->name('presupuestos.index');

    // ===============================
    // API INTERNA (Protegida)
    // ===============================

    // API de dashboard/inicio
    Route::get('/api/dashboard/data', function () {
        try {
            if (class_exists('\App\Http\Controllers\DashboardController')) {
                return app(\App\Http\Controllers\DashboardController::class)->datosEnTiempoReal();
            }
            return response()->json(['message' => 'Controller not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Dashboard data error'], 500);
        }
    })->name('dashboard.data');

    // API de proyectos
    Route::prefix('api/proyectos')->group(function () {
        // Obtener todos los proyectos
        Route::get('/', function() {
            try {
                $proyectos = \App\Models\Proyecto::with(['escuela'])
                    ->where('activo', true)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

                return response()->json([
                    'success' => true,
                    'proyectos' => $proyectos
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al obtener proyectos: ' . $e->getMessage()
                ], 500);
            }
        });

        // Crear proyecto
        Route::post('/crear', function(Illuminate\Http\Request $request) {
            try {
                $validatedData = $request->validate([
                    'titulo' => 'required|string|max:500',
                    'nombre_comercial' => 'nullable|string|max:255',
                    'descripcion' => 'required|string',
                    'id_escuela' => 'required|exists:escuelas,id',
                    'nombre_docente' => 'required|string|max:255',
                    'dni_docente' => 'required|string|max:8',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'nullable|date|after:fecha_inicio',
                    'presupuesto' => 'nullable|numeric|min:0'
                ]);

                $validatedData['codigo'] = 'PROJ' . date('Y') . str_pad(\App\Models\Proyecto::count() + 1, 4, '0', STR_PAD_LEFT);
                $validatedData['activo'] = true;

                $proyecto = \App\Models\Proyecto::create($validatedData);

                return response()->json([
                    'success' => true,
                    'message' => 'Proyecto creado correctamente',
                    'proyecto' => $proyecto
                ]);
            } catch (\Exception $e) {
                Log::error('Error creando proyecto: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error al crear el proyecto: ' . $e->getMessage()
                ], 500);
            }
        });

        // Obtener proyecto específico
        Route::get('/{id}', function($id) {
            try {
                $proyecto = \App\Models\Proyecto::with(['escuela'])->findOrFail($id);
                return response()->json(['success' => true, 'proyecto' => $proyecto]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Proyecto no encontrado'], 404);
            }
        });

        // Actualizar proyecto
        Route::put('/{id}', function(Illuminate\Http\Request $request, $id) {
            try {
                $proyecto = \App\Models\Proyecto::findOrFail($id);

                $validatedData = $request->validate([
                    'titulo' => 'required|string|max:500',
                    'nombre_comercial' => 'nullable|string|max:255',
                    'descripcion' => 'required|string',
                    'id_escuela' => 'required|exists:escuelas,id',
                    'nombre_docente' => 'required|string|max:255',
                    'dni_docente' => 'required|string|max:8',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'nullable|date|after:fecha_inicio',
                    'presupuesto' => 'nullable|numeric|min:0'
                ]);

                $proyecto->update($validatedData);

                return response()->json([
                    'success' => true,
                    'message' => 'Proyecto actualizado correctamente',
                    'proyecto' => $proyecto->fresh()
                ]);
            } catch (\Exception $e) {
                Log::error('Error actualizando proyecto: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar el proyecto'
                ], 500);
            }
        });
    });

    // API ligera: buscar personas por DNI o nombre (para autocompletar)
    Route::get('/api/personas/buscar', function (Illuminate\Http\Request $request) {
        $q = trim((string)$request->get('q', ''));
        if ($q === '') return response()->json([]);
        $personas = \App\Models\Persona::query()
            ->when(is_numeric($q), fn($qq) => $qq->where('nro_doc', 'like', "%$q%"))
            ->orWhere('nombres', 'like', "%$q%")
            ->orderBy('nombres')
            ->limit(10)
            ->get(['id_persona','nro_doc','nombres']);
        return response()->json($personas);
    })->name('api.personas.buscar');

    // ✅ API PARA SUBVENCIONES - CORREGIDA ✅
    Route::prefix('api/subvenciones')->group(function () {
        // Obtener todas las subvenciones
        Route::get('/', function() {
            try {
                if (class_exists('\App\Models\Subvenciones')) {
                    $subvenciones = \App\Models\Subvenciones::with(['proyecto.escuela'])
                        ->where('activo', true)
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

                    return response()->json([
                        'success' => true,
                        'subvenciones' => $subvenciones
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Modelo Subvenciones no existe aún'
                ], 404);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al obtener subvenciones: ' . $e->getMessage()
                ], 500);
            }
        });

        // Estadísticas de subvenciones
        Route::get('/estadisticas', function() {
            try {
                if (class_exists('\App\Models\Subvenciones') && method_exists('\App\Models\Subvenciones', 'obtenerEstadisticas')) {
                    $estadisticas = \App\Models\Subvenciones::obtenerEstadisticas();
                    return response()->json([
                        'success' => true,
                        'estadisticas' => $estadisticas
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Método obtenerEstadisticas no existe'
                ], 404);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
                ], 500);
            }
        });
    });

    // ===============================
    // RUTAS AJAX PARA CONTENIDO
    // ===============================

    // Contenido de proyectos-tabla
    Route::get('/proyectos-tabla', function(Illuminate\Http\Request $request){
        try {
            $proyectos = \App\Models\Proyecto::with('integrantes')->get();
            return view('components.proyectos-tabla', compact('proyectos'))->render();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cargar proyectos'], 500);
        }
    });

    // Ruta para la gestión de equipos y participantes
    Route::get('/equipos-tabla', function () {
        return view('equipos.listado');
    })->name('equipos.listado');

    // Contenido de presupuestos-tabla
    Route::get('/presupuestos-tabla', function () {
        try {
            $proyectos = \App\Models\Proyecto::all();
            return view('components.presupuestos-tabla', compact('proyectos'))->render();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cargar presupuestos'], 500);
        }
    });

    // ✅ CONTENIDO DE SUBVENCIONES-TABLA - CORREGIDO ✅
    Route::get('/subvenciones-tabla', function () {
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                $subvenciones = \App\Models\Subvenciones::with(['proyecto.escuela'])->where('activo', true)->get();
                return view('components.subvenciones-tabla', compact('subvenciones'))->render();
            }
            return response()->json(['error' => 'Modelo Subvenciones no existe'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cargar subvenciones: ' . $e->getMessage()], 500);
        }
    });

    // Contenido de inicio
    Route::get('/inicio-content', function () {
        try {
            $proyectosCount = \App\Models\Proyecto::where('activo', true)->count();
            $proyectos = \App\Models\Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
                ->where('activo', true)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('inicio', compact('proyectosCount', 'proyectos'))->render();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cargar contenido de inicio'], 500);
        }
    });

    // Contenido de proyectos
    Route::get('/proyectos-content', function () {
        try {
            return view('components.proyectos-tabla')->render();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cargar contenido de proyectos'], 500);
        }
    });

    // ✅ RUTAS DE CONTENIDO ESPECÍFICAS - CORREGIDAS ✅
    Route::get('/proyectos-innovacion-content', function () {
        try {
            $proyectos = \App\Models\Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
                ->where('activo', true)
                ->orderBy('created_at', 'desc')
                ->get();
            return view('proyectos-innovacion-page', compact('proyectos'))->render();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cargar proyectos de innovación'], 500);
        }
    })->name('proyectos.innovacion.content');

    Route::get('/subvenciones-content', function () {
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                $subvenciones = \App\Models\Subvenciones::with(['proyecto.escuela'])
                    ->where('activo', true)
                    ->orderBy('created_at', 'desc')
                    ->get();
                return view('proyectos.subvenciones', compact('subvenciones'))->render();
            }
            // Si no existe el modelo aún, devolver vista vacía
            return view('proyectos.subvenciones')->render();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cargar contenido de subvenciones'], 500);
        }
    })->name('proyectos.subvenciones.content');

    // ===============================
    // RUTAS DEL WIZARD
    // ===============================

    Route::post('/wizard', function(Illuminate\Http\Request $request) {
        try {
            if (class_exists('\App\Http\Controllers\WizardProyectoController')) {
                return app(\App\Http\Controllers\WizardProyectoController::class)->store($request);
            }
            return response()->json(['error' => 'Controller not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error en wizard'], 500);
        }
    })->name('wizard.store');

    Route::put('/wizard/{proyecto}', function(Illuminate\Http\Request $request, $proyecto) {
        try {
            if (class_exists('\App\Http\Controllers\WizardProyectoController')) {
                return app(\App\Http\Controllers\WizardProyectoController::class)->update($request, $proyecto);
            }
            return response()->json(['error' => 'Controller not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error actualizando wizard'], 500);
        }
    })->name('wizard.update');

    // ===============================
    // FORMULARIOS DE DASHBOARD
    // ===============================

    Route::get('/dashboard-form-proyecto', function() {
        try {
            if (class_exists('\App\Http\Controllers\DashboardProyectoFormController')) {
                return app(\App\Http\Controllers\DashboardProyectoFormController::class)->create();
            }
            return view('dashboard.form-proyecto');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar formulario');
        }
    });

    Route::get('/dashboard-form-proyecto/{id}', function($id) {
        try {
            if (class_exists('\App\Http\Controllers\DashboardProyectoFormController')) {
                return app(\App\Http\Controllers\DashboardProyectoFormController::class)->edit($id);
            }
            return view('dashboard.form-proyecto', ['id' => $id]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar formulario');
        }
    });

    Route::get('/dashboard-form-vinculacion/{id_proyecto}/create', function($id_proyecto) {
        try {
            if (class_exists('\App\Http\Controllers\DashboardVinculacionFormController')) {
                return app(\App\Http\Controllers\DashboardVinculacionFormController::class)->create($id_proyecto);
            }
            // Si el controlador no existe, pasamos el id a la vista por si es necesario.
            return view('dashboard.form-vinculacion', ['id_proyecto' => $id_proyecto]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar formulario de vinculación');
        }
    });

    Route::get('/dashboard-form-vinculacion/{proyecto_id}', function($proyecto_id) {
        try {
            if (class_exists('\App\Http\Controllers\DashboardVinculacionFormController')) {
                return app(\App\Http\Controllers\DashboardVinculacionFormController::class)->edit($proyecto_id);
            }
            return view('dashboard.form-vinculacion', ['proyecto_id' => $proyecto_id]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar formulario');
        }
    });

    Route::patch('/dashboard-vinculacion/{proyecto_id}', [VinculacionController::class, 'update'])->name('dashboard.vinculacion.update');

    // ===============================
    // RUTAS DE REPORTES PERSONALIZADOS
    // ===============================
    Route::get('/reportes/personalizado', [\App\Http\Controllers\ReporteController::class, 'builder'])->name('reportes.builder');
    Route::post('/reportes/exportar-excel', [\App\Http\Controllers\ReporteController::class, 'exportarExcel'])->name('reportes.exportarExcel');

    // ===============================
    // RUTAS DEL MÓDULO DE EVENTOS
    // ===============================
    Route::get('/eventos', [\App\Http\Controllers\EventosPageController::class, 'index'])->name('eventos.index');
    Route::get('/eventos/dashboard', [\App\Http\Controllers\EventosPageController::class, 'dashboard'])->name('eventos.dashboard');
    Route::resource('/evento', \App\Http\Controllers\Evento\EventoController::class);

        // ===============================
    // RUTAS DEL DASHBOARD GERENCIAL POI
    // ===============================
    Route::get('/dashboard/gerencial', [\App\Http\Controllers\DashboardGerencialController::class, 'index'])->name('dashboard.gerencial');
    Route::get('/dashboard/gerencial/transferencia', function() {
        return view('dashboard.gerencial-livewire');
    })->name('dashboard.gerencial.transferencia');

    Route::get('/dashboard/transferencia', function() {
        return view('dashboard.transferencia-simple');
    })->name('dashboard.transferencia.simple');
    Route::post('/dashboard/gerencial/filtrar', [\App\Http\Controllers\DashboardGerencialController::class, 'filtrarDatos'])->name('dashboard.gerencial.filtrar');
    Route::post('/dashboard/gerencial/drilldown', [\App\Http\Controllers\DashboardGerencialController::class, 'getDrilldownData'])->name('dashboard.gerencial.drilldown');
    Route::post('/dashboard/datos-graficos', [\App\Http\Controllers\DashboardGerencialController::class, 'obtenerDatosGraficos'])->name('dashboard.datos.graficos');
    Route::post('/dashboard/gerencial/exportar-excel', [\App\Http\Controllers\DashboardGerencialController::class, 'exportarExcel'])->name('dashboard.gerencial.exportarExcel');
    Route::post('/dashboard/tareas-poi-ajax', [\App\Http\Controllers\DashboardGerencialController::class, 'tareasPoiAjax'])->name('dashboard.tareasPoiAjax');
    // Indicadores por Área Temática (POI)
    Route::get('/dashboard/poi/indicadores-tematicas', [\App\Http\Controllers\DashboardGerencialController::class, 'indicadoresTematicasPoi'])->name('dashboard.poi.indicadores.tematicas');
    // Endpoints de indicadores por módulo
    Route::get('/dashboard/indicadores/general', [\App\Http\Controllers\DashboardGerencialController::class, 'indicadoresGeneral'])->name('dashboard.indicadores.general');
    Route::get('/dashboard/indicadores/innovacion', [\App\Http\Controllers\DashboardGerencialController::class, 'indicadoresInnovacion'])->name('dashboard.indicadores.innovacion');
    Route::get('/dashboard/indicadores/pi', [\App\Http\Controllers\DashboardGerencialController::class, 'indicadoresPI'])->name('dashboard.indicadores.pi');
    Route::get('/dashboard/indicadores/transferencia', [\App\Http\Controllers\DashboardGerencialController::class, 'indicadoresTransferencia'])->name('dashboard.indicadores.transferencia');

    // RUTAS NUEVAS PARA POI
    Route::prefix('poi')->name('poi.')->middleware('auth')->group(function () {
        Route::get('/', [\App\Http\Controllers\PoiTareaController::class, 'index'])->name('index');
        Route::get('/crear', [\App\Http\Controllers\PoiTareaController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\PoiTareaController::class, 'store'])->name('store');
        Route::get('/{poiTarea}', [\App\Http\Controllers\PoiTareaController::class, 'show'])->name('show');
        Route::get('/{poiTarea}/editar', [\App\Http\Controllers\PoiTareaController::class, 'edit'])->name('edit');
        Route::put('/{poiTarea}', [\App\Http\Controllers\PoiTareaController::class, 'update'])->name('update');
        Route::delete('/{poiTarea}', [\App\Http\Controllers\PoiTareaController::class, 'destroy'])->name('destroy');
    });

    Route::get('/dashboard/poi', function() {
        $areasInternas = \App\Models\Area::whereIn('nombre', [
            'Innovación',
            'Transferencia Tecnológica',
            'Propiedad Intelectual'
        ])->activas()->ordenadas()->get();
        $areasTematicas = \App\Models\Area::whereNotIn('nombre', [
            'Innovación',
            'Transferencia Tecnológica',
            'Propiedad Intelectual'
        ])->activas()->orderBy('nombre')->get();

        // KPIs generales solo de áreas internas
        $estadisticasGenerales = [
            'total_tareas_poi' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->count(),
            'tareas_completadas' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->where('estado', 'completado')->count(),
            'tareas_en_progreso' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->where('estado', 'en_progreso')->count(),
            'tareas_retrasadas' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->where('fecha_limite', '<', now())->where('estado', '!=', 'completado')->count(),
            'promedio_cumplimiento_general' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->avg('porcentaje_cumplimiento') ?? 0,
        ];

        // Tareas importantes (solo áreas internas)
        $tareasImportantes = [
            'retrasadas' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))
                ->where('fecha_limite', '<', now())
                ->where('estado', '!=', 'completado')
                ->with(['area', 'usuario.persona'])
                ->orderBy('fecha_limite')
                ->limit(5)
                ->get(),
            'proximas_vencer' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))
                ->whereBetween('fecha_limite', [now(), now()->addDays(7)])
                ->where('estado', '!=', 'completado')
                ->with(['area', 'usuario.persona'])
                ->orderBy('fecha_limite')
                ->limit(5)
                ->get()
        ];

        // Datos para gráficos avanzados
        $coloresInternas = ['#007bff', '#28a745', '#ffc107'];
        $coloresTematicas = ['#6f42c1', '#fd7e14', '#20c997', '#e83e8c', '#17a2b8', '#343a40', '#6610f2', '#dc3545'];
        // Gráfico de barras apiladas: asegurar datos
        $barrasApiladas = [
            'labels' => $areasInternas->pluck('nombre')->toArray(),
            'datasets' => []
        ];
        $hayDatosBarras = false;
        foreach ($areasTematicas as $i => $tematica) {
            $data = [];
            foreach ($areasInternas as $areaInterna) {
                $count = \App\Models\PoiTarea::where('area_id', $areaInterna->id)
                    ->where('area_tematica_id', $tematica->id)
                    ->count();
                $data[] = $count;
                if ($count > 0) $hayDatosBarras = true;
            }
            $barrasApiladas['datasets'][] = [
                'label' => $tematica->nombre,
                'backgroundColor' => $coloresTematicas[$i % count($coloresTematicas)],
                'data' => $data
            ];
        }
        if (!$hayDatosBarras) {
            $barrasApiladas = [
                'labels' => ['Sin datos'],
                'datasets' => [[
                    'label' => 'Sin datos',
                    'backgroundColor' => '#e0e0e0',
                    'data' => [0]
                ]]
            ];
        }
        // Gráfico de dona por área interna
        $donaInternasData = $areasInternas->map(function($area) { return $area->getTotalTareasPoi(); })->toArray();
        $donaInternas = [
            'labels' => $areasInternas->pluck('nombre')->toArray(),
            'datasets' => [[
                'data' => $donaInternasData,
                'backgroundColor' => $coloresInternas
            ]]
        ];
        if (array_sum($donaInternasData) == 0) {
            $donaInternas = [
                'labels' => ['Sin datos'],
                'datasets' => [[
                    'data' => [1],
                    'backgroundColor' => ['#e0e0e0']
                ]]
            ];
        }
        // Gráfico de dona por área temática
        $donaTematicasData = $areasTematicas->map(function($area) { return \App\Models\PoiTarea::where('area_tematica_id', $area->id)->count(); })->toArray();
        $donaTematicas = [
            'labels' => $areasTematicas->pluck('nombre')->toArray(),
            'datasets' => [[
                'data' => $donaTematicasData,
                'backgroundColor' => $coloresTematicas
            ]]
        ];
        if (array_sum($donaTematicasData) == 0) {
            $donaTematicas = [
                'labels' => ['Sin datos'],
                'datasets' => [[
                    'data' => [1],
                    'backgroundColor' => ['#e0e0e0']
                ]]
            ];
        }
        // Gráficos principales para el dashboard
        $graficosAvanzadosPoi = [
            'barras_apiladas' => $barrasApiladas,
            'dona_internas' => $donaInternas,
            'dona_tematicas' => $donaTematicas
        ];

        // Gráfico de barras horizontal por área
        $graficosAvanzadosPoi['por_area'] = $areasInternas->map(function($area, $i) use ($coloresInternas) {
            $pendiente = \App\Models\PoiTarea::where('area_id', $area->id)->where('estado', 'pendiente')->count();
            $en_proceso = \App\Models\PoiTarea::where('area_id', $area->id)->where('estado', 'en_proceso')->count();
            $completada = \App\Models\PoiTarea::where('area_id', $area->id)->where('estado', 'completado')->count();
            $retrasada = \App\Models\PoiTarea::where('area_id', $area->id)->where('estado', 'retrasada')->count();
            return [
                'area' => $area->nombre,
                'pendiente' => $pendiente,
                'en_proceso' => $en_proceso,
                'completada' => $completada,
                'retrasada' => $retrasada,
                'color' => $coloresInternas[$i % count($coloresInternas)]
            ];
        })->toArray();

        // Gráfico polar por estado
        $graficosAvanzadosPoi['por_estado'] = [
            'pendiente' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->where('estado', 'pendiente')->count(),
            'en_proceso' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->where('estado', 'en_proceso')->count(),
            'completada' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->where('estado', 'completado')->count(),
            'retrasada' => \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))->where('estado', 'retrasada')->count()
        ];

        // Gráfico de línea por mes (tareas completadas)
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
            7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        $graficosAvanzadosPoi['por_mes'] = [];
        foreach ($meses as $num => $nombre) {
            $completadas = \App\Models\PoiTarea::whereIn('area_id', $areasInternas->pluck('id'))
                ->where('estado', 'completado')
                ->whereMonth('fecha_limite', $num)
                ->count();
            $graficosAvanzadosPoi['por_mes'][] = [
                'mes' => $nombre,
                'completadas' => $completadas
            ];
        }

        // Datos para tabla cruzada: áreas internas x áreas temáticas
        $tablaCruzada = [];
        foreach ($areasInternas as $areaInterna) {
            $fila = ['area_interna' => $areaInterna->nombre, 'totales' => []];
            foreach ($areasTematicas as $areaTematica) {
                $tareas = \App\Models\PoiTarea::where('area_id', $areaInterna->id)
                    ->where('area_tematica_id', $areaTematica->id)
                    ->get();
                $total = $tareas->count();
                $avance = $tareas->avg('porcentaje_cumplimiento') ?? 0;
                $fila['totales'][] = [
                    'area_tematica' => $areaTematica->nombre,
                    'total' => $total,
                    'avance' => round($avance, 1)
                ];
            }
            $tablaCruzada[] = $fila;
        }

        // Datos para cuadros comparativos (cards)
        $cuadrosPorArea = $areasInternas->map(function ($area) {
            $total = $area->getTotalTareasPoi();
            $completadas = $area->getTareasCompletadas();
            $avance = round($area->getPromedioAvance(), 1);
            return [
                'nombre' => $area->nombre,
                'total' => $total,
                'completadas' => $completadas,
                'avance' => $avance
            ];
        });
        $cuadrosPorTematica = $areasTematicas->map(function ($area) {
            $total = \App\Models\PoiTarea::where('area_tematica_id', $area->id)->count();
            $completadas = \App\Models\PoiTarea::where('area_tematica_id', $area->id)->where('estado', 'completado')->count();
            $avance = \App\Models\PoiTarea::where('area_tematica_id', $area->id)->avg('porcentaje_cumplimiento') ?? 0;
            return [
                'nombre' => $area->nombre,
                'total' => $total,
                'completadas' => $completadas,
                'avance' => round($avance, 1)
            ];
        });

        // LOGS DE DEPURACIÓN (ubicados correctamente antes del return)
        Log::info('DASHBOARD_POI: areasInternas', ['ids' => $areasInternas->pluck('id')->toArray(), 'nombres' => $areasInternas->pluck('nombre')->toArray()]);
        Log::info('DASHBOARD_POI: areasTematicas', ['ids' => $areasTematicas->pluck('id')->toArray(), 'nombres' => $areasTematicas->pluck('nombre')->toArray()]);
        Log::info('DASHBOARD_POI: estadisticasGenerales', $estadisticasGenerales);
        Log::info('DASHBOARD_POI: por_area', $graficosAvanzadosPoi['por_area']);
        Log::info('DASHBOARD_POI: por_estado', $graficosAvanzadosPoi['por_estado']);
        Log::info('DASHBOARD_POI: por_mes', $graficosAvanzadosPoi['por_mes']);
        Log::info('DASHBOARD_POI: graficosAvanzadosPoi', $graficosAvanzadosPoi);
        // Validación extra para frontend
        if (empty($graficosAvanzadosPoi['por_area']) || empty($graficosAvanzadosPoi['por_estado']) || empty($graficosAvanzadosPoi['por_mes'])) {
            Log::warning('DASHBOARD_POI: Algún gráfico está vacío', [
                'por_area' => $graficosAvanzadosPoi['por_area'],
                'por_estado' => $graficosAvanzadosPoi['por_estado'],
                'por_mes' => $graficosAvanzadosPoi['por_mes']
            ]);
        }
        if (!isset($graficosAvanzadosPoi) || !is_array($graficosAvanzadosPoi)) {
            Log::error('DASHBOARD_POI: graficosAvanzadosPoi no está definido o no es array', ['graficosAvanzadosPoi' => $graficosAvanzadosPoi]);
        }
        // Log resumen para Blade
        Log::info('DASHBOARD_POI: resumen para Blade', [
            'graficosAvanzadosPoi' => $graficosAvanzadosPoi,
            'keys' => array_keys($graficosAvanzadosPoi)
        ]);
        return view('dashboard.gerencial.index', compact(
            'areasInternas',
            'areasTematicas',
            'estadisticasGenerales',
            'tablaCruzada',
            'cuadrosPorArea',
            'cuadrosPorTematica',
            'tareasImportantes',
            'graficosAvanzadosPoi'
        ));
    })->name('dashboard.poi');

    // ===============================
    // RUTAS DE PRUEBA - MEJORADAS
    // ===============================

    Route::get('/presupuestos', [\App\Http\Controllers\PresupuestoProyectoController::class, 'index'])->name('presupuestos.index');

    // ✅ RUTAS DE PRUEBA ✅
    Route::get('/probar-vinculacion', function () {
        try {
            $proyecto = \App\Models\Proyecto::first();
            if (!$proyecto) {
                return response()->json(['message' => 'No hay proyectos disponibles para probar'], 404);
            }
            return view('proyectos.test-vinculacion', compact('proyecto'));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al probar vinculación: ' . $e->getMessage()], 500);
        }
    });

    Route::get('/probar-subvenciones', function () {
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                $subvenciones = \App\Models\Subvenciones::with('proyecto')->take(5)->get();

                if (method_exists('\App\Models\Subvenciones', 'obtenerEstadisticas')) {
                    $estadisticas = \App\Models\Subvenciones::obtenerEstadisticas();
                } else {
                    $estadisticas = ['total' => 0, 'message' => 'Método obtenerEstadisticas no existe'];
                }

                return view('proyectos.test-subvenciones', compact('subvenciones', 'estadisticas'));
            }

            return response()->json([
                'error' => 'Modelo Subvenciones no existe',
                'message' => 'El modelo Subvenciones aún no está implementado.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al probar subvenciones: ' . $e->getMessage(),
                'message' => 'Posiblemente el modelo Subvenciones no existe aún.'
            ]);
        }
    });

    // ===============================
    // RUTAS DE TRANSFERENCIA TECNOLÓGICA (SECCIÓN OBSOLETA, REEMPLAZADA POR Route::resource)
    // ===============================

    // Transferencia Tecnológica Principal
    Route::get('/transferencia-tecnologica', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'index'])->name('transferencia.tecnologica.index');
    Route::get('/transferencia-tecnologica/crear', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'create'])->name('transferencia.tecnologica.create');
    Route::post('/transferencia-tecnologica', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'store'])->name('transferencia.tecnologica.store');

    // Using explicit route model binding with a closure to find the transferencia
    Route::bind('transferencia', function ($value) {
        return \App\Models\TransferenciaTecnologica::findOrFail($value);
    });

    Route::get('/transferencia-tecnologica/{transferencia}', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'show'])
        ->whereNumber('transferencia')
        ->name('transferencia.tecnologica.show');
    Route::get('/transferencia-tecnologica/{transferencia}/editar', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'edit'])
        ->whereNumber('transferencia')
        ->name('transferencia.tecnologica.edit');
    Route::put('/transferencia-tecnologica/{transferencia}', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'update'])
        ->whereNumber('transferencia')
        ->name('transferencia.tecnologica.update');
    Route::delete('/transferencia-tecnologica/{transferencia}', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'destroy'])
        ->whereNumber('transferencia')
        ->name('transferencia.tecnologica.destroy');

    // Spin-offs
    Route::get('/transferencia-tecnologica/spin-offs', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'index'])->name('transferencia.tecnologica.spin_offs.index');
    Route::get('/transferencia-tecnologica/spin-offs/crear', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'create'])->name('transferencia.tecnologica.spin_offs.create');
    Route::post('/transferencia-tecnologica/spin-offs', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'store'])->name('transferencia.tecnologica.spin_offs.store');
    Route::get('/transferencia-tecnologica/spin-offs/{id}', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'show'])->name('transferencia.tecnologica.spin_offs.show');
    Route::get('/transferencia-tecnologica/spin-offs/{id}/editar', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'edit'])->name('transferencia.tecnologica.spin_offs.edit');
    Route::put('/transferencia-tecnologica/spin-offs/{id}', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'update'])->name('transferencia.tecnologica.spin_offs.update');
    Route::delete('/transferencia-tecnologica/spin-offs/{id}', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'destroy'])->name('transferencia.tecnologica.spin_offs.destroy');

    // Niveles TRL
    Route::get('/transferencia-tecnologica/nivel-trl', [\App\Http\Controllers\Transferencia\NivelTrlController::class, 'index'])->name('transferencia.tecnologica.nivel_trl.index');
    Route::get('/transferencia-tecnologica/nivel-trl/{nivel}', [\App\Http\Controllers\Transferencia\NivelTrlController::class, 'show'])->name('transferencia.tecnologica.nivel_trl.show');

    // Contratos
    Route::get('/transferencia-tecnologica/contratos', [\App\Http\Controllers\Transferencia\ContratoTransferenciaController::class, 'index'])->name('transferencia.tecnologica.contratos.index');
    Route::get('/transferencia-tecnologica/contratos/crear', [\App\Http\Controllers\Transferencia\ContratoTransferenciaController::class, 'create'])->name('transferencia.tecnologica.contratos.create');
    Route::post('/transferencia-tecnologica/contratos', [\App\Http\Controllers\Transferencia\ContratoTransferenciaController::class, 'store'])->name('transferencia.tecnologica.contratos.store');
    Route::get('/transferencia-tecnologica/contratos/{id}', [\App\Http\Controllers\Transferencia\ContratoTransferenciaController::class, 'show'])->name('transferencia.tecnologica.contratos.show');
    Route::get('/transferencia-tecnologica/contratos/{id}/editar', [\App\Http\Controllers\Transferencia\ContratoTransferenciaController::class, 'edit'])->name('transferencia.tecnologica.contratos.edit');
    Route::put('/transferencia-tecnologica/contratos/{id}', [\App\Http\Controllers\Transferencia\ContratoTransferenciaController::class, 'update'])->name('transferencia.tecnologica.contratos.update');
    Route::delete('/transferencia-tecnologica/contratos/{id}', [\App\Http\Controllers\Transferencia\ContratoTransferenciaController::class, 'destroy'])->name('transferencia.tecnologica.contratos.destroy');

    // APIs para AJAX
    Route::get('/transferencia-tecnologica/api/transferencias', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'apiIndex'])->name('transferencia.tecnologica.api.transferencias');
    Route::get('/transferencia-tecnologica/api/spin-offs-data', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'apiIndex'])->name('transferencia.tecnologica.api.spin_offs_data');
    Route::get('/transferencia-tecnologica/api/contratos-data', [\App\Http\Controllers\Transferencia\ContratoTransferenciaController::class, 'apiIndex'])->name('transferencia.tecnologica.api.contratos_data');
    Route::get('/transferencia-tecnologica/api/niveles-trl', [\App\Http\Controllers\Transferencia\NivelTrlController::class, 'apiIndex'])->name('transferencia.tecnologica.api.niveles_trl');
    Route::get('/transferencia-tecnologica/api/transferencia/integrantes/{proyectoId}', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'getIntegrantesPorProyecto'])->name('transferencia.tecnologica.api.transferencia.integrantes.porProyecto');
    Route::get('/transferencia-tecnologica/api/proyectos/{id}/investigadores', [\App\Http\Controllers\Transferencia\TransferenciaTecnologicaController::class, 'getInvestigadoresPorProyecto'])->name('transferencia.tecnologica.api.proyectos.investigadores');
    Route::get('/api/transferencia-tecnologica/{id}/responsable', [\App\Http\Controllers\Transferencia\SpinOffController::class, 'getResponsableTransferencia'])->name('api.transferencia.responsable');


    // Rutas de navegación para el menú
    //Route::get('/spin-offs', function () {
    //    return redirect()->route('transferencia.tecnologica.spin_offs.index');
    //});

    Route::get('/nivel-trl', function () {
        return redirect()->route(route: 'transferencia.tecnologica.nivel_trl.index');
    });

});
