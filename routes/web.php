<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\VinculacionController;
use App\Http\Controllers\EquipoProyectoController;
use App\Livewire\ProyectosListado;

// ============================================================================
// RUTAS PÚBLICAS (Sin autenticación)
// ============================================================================

// Ruta principal - redirige según autenticación
Route::get('/debug-layout', function () {
    $path = resource_path('views/layouts/app.blade.php');
    if (!File::exists($path)) {
        return 'File not found: ' . $path;
    }
    return '<pre>' . e(File::get($path)) . '</pre>';
});

Route::get('/', function () {
    return Auth::check() ? redirect('/inicio') : redirect('/login');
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

// Rutas de gestión de proyectos
Route::get('/proyectos/equipos', [EquipoProyectoController::class, 'index'])->name('proyectos.equipos');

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
    $proyectosCount = \App\Models\Proyecto::where('activo', true)->count();
    $proyectosRecientes = \App\Models\Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
        ->where('activo', true)
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    return view('inicio', compact('proyectosCount', 'proyectosRecientes'));
})->name('inicio')->middleware('auth');

// ✅ RUTAS PRINCIPALES SOLO CON AUTH (SIN ROLE) ✅
Route::middleware(['auth'])->group(function () {


    Route::get('/proyectos/listado', function () {
        return view('proyectos.listado');
    })->name('proyectos.listado');
    /*// ✅ RUTA PARA LISTADO DE PROYECTOS nuevo✅
    Route::middleware(['auth'])->group(function () {
        Route::get('/proyectos/listado', ProyectosListado::class)->name('proyectos.listado');
    });
    */

    /*// ✅ RUTA PARA LISTADO DE PROYECTOS ✅
    Route::get('/proyectos/listado', function (){
        return view('proyectos.listado');
    })->name('proyectos.listado');
    */

    // Ruta requerida por las vistas - PROYECTOS INNOVACIÓN
    Route::get('/proyectos/innovacion', function () {
        return view('proyectos.innovacion');
    })->name('proyectos.innovacion');

    // ✅ RUTA PARA SUBVENCIONES DE PROYECTOS ✅
    Route::get('/proyectos/subvenciones', function () {
        return view('proyectos.subvenciones');
    })->name('proyectos.subvenciones');

    // Nueva ruta para Proyectos de Innovación
    Route::get('/proyectos-innovacion-content', function () {
        $proyectos = \App\Models\Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
            ->where('activo', true)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('proyectos-innovacion-page', compact('proyectos'))->render();
    })->name('proyectos.innovacion.content');

    // ✅ RUTA PARA CONTENIDO DE SUBVENCIONES ✅
    Route::get('/subvenciones-content', function () {
        try {
            $subvenciones = \App\Models\Subvenciones::with(['proyecto.escuela'])
                ->where('activo', true)
                ->orderBy('created_at', 'desc')
                ->get();
            return view('proyectos.subvenciones', compact('subvenciones'))->render();
        } catch (\Exception $e) {
            // Si no existe el modelo aún, devolver vista vacía
            return view('proyectos.subvenciones')->render();
        }
    })->name('proyectos.subvenciones.content');

    // Ruta requerida por las vistas
    Route::get('/reportes/analytics', function () {
        return view('reportes.analytics');
    })->name('reportes.analytics');

    // Ruta de compatibilidad para dashboard
    Route::get('/dashboard', function () {
        return redirect('/inicio');
    })->name('dashboard');

    // ===============================
    // RUTAS DE PROYECTOS
    // ===============================

    Route::prefix('proyectos')->name('proyectos.')->group(function () {
        // Listado de proyectos - AGREGADA LA RUTA QUE FALTABA
        Route::get('/', [ProyectoController::class, 'index'])->name('index');
        Route::get('/listar', [ProyectoController::class, 'index'])->name('listar'); // AGREGADA

        Route::get('/crear', [ProyectoController::class, 'create'])->name('create');
        Route::post('/', [ProyectoController::class, 'store'])->name('store');
        Route::get('/{proyecto}', [ProyectoController::class, 'show'])->name('show');
        Route::get('/{proyecto}/editar', [ProyectoController::class, 'edit'])->name('edit');
        Route::put('/{proyecto}', [ProyectoController::class, 'update'])->name('update');
        Route::delete('/{proyecto}', [ProyectoController::class, 'destroy'])->name('destroy');

        // Wizard de proyectos
        Route::get('/wizard', function () {
            return view('livewire.wizard-proyecto');
        })->name('wizard');
    });

    // ===============================
    // RUTAS DE VINCULACIONES
    // ===============================

    Route::get('/vinculaciones', [VinculacionController::class, 'index'])->name('vinculacion.index');

    // ===============================
    // RUTAS DE ADMINISTRACIÓN
    // ===============================

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('usuarios', UsuarioController::class);
    });

    // ===============================
    // API INTERNA (Protegida)
    // ===============================

    // API de dashboard/inicio
    Route::get('/api/dashboard/data', [DashboardController::class, 'getDashboardData'])->name('dashboard.data');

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
                    'message' => 'Error al obtener proyectos'
                ], 500);
            }
        });

        // Crear proyecto
        Route::post('/crear', function(Illuminate\Http\Request $request) {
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

            try {
                $validatedData['codigo'] = 'PROJ' . date('Y') . str_pad(\App\Models\Proyecto::count() + 1, 4, '0', STR_PAD_LEFT);
                $validatedData['activo'] = true;

                $proyecto = \App\Models\Proyecto::create($validatedData);

                return response()->json([
                    'success' => true,
                    'message' => 'Proyecto creado correctamente',
                    'proyecto' => $proyecto
                ]);
            } catch (\Exception $e) {
                \Log::error('Error creando proyecto: ' . $e->getMessage());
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
                \Log::error('Error actualizando proyecto: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar el proyecto'
                ], 500);
            }
        });
    });

    // ✅ API PARA SUBVENCIONES ✅
    Route::prefix('api/subvenciones')->group(function () {
        // Obtener todas las subvenciones
        Route::get('/', function() {
            try {
                $subvenciones = \App\Models\Subvenciones::with(['proyecto.escuela'])
                    ->where('activo', true)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

                return response()->json([
                    'success' => true,
                    'subvenciones' => $subvenciones
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al obtener subvenciones'
                ], 500);
            }
        });

        // Estadísticas de subvenciones
        Route::get('/estadisticas', function() {
            try {
                $estadisticas = \App\Models\Subvenciones::obtenerEstadisticas();
                return response()->json([
                    'success' => true,
                    'estadisticas' => $estadisticas
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al obtener estadísticas'
                ], 500);
            }
        });
    });

    // ===============================
    // RUTAS AJAX PARA CONTENIDO
    // ===============================
    Route::get('proyectos-tabla', function(Illuminate\Http\Request $request){
        $proyectos = \App\Models\Proyecto::with('integrantes')->get();
        return view('components.proyectos-tabla', compact('proyectos'))->render();
    });

    // Contenido de equipos-tabla
    Route::get('/equipos-tabla', function () {
        $proyectos = \App\Models\Proyecto::with('integrantes')->get();
        return view('components.equipos-tabla', compact('proyectos'))->render();
    });

    // Contenido de presupuestos-tabla
    Route::get('/presupuestos-tabla', function () {
        $proyectos = \App\Models\Proyecto::all();
        return view('components.presupuestos-tabla', compact('proyectos'))->render();
    });

    // ✅ CONTENIDO DE SUBVENCIONES-TABLA ✅
    Route::get('/subvenciones-tabla', function () {
        try {
            $subvenciones = \App\Models\Subvenciones::with(['proyecto.escuela'])->where('activo', true)->get();
            return view('components.subvenciones-tabla', compact('subvenciones'))->render();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cargar subvenciones'], 500);
        }
    });

    // Contenido de inicio
    Route::get('/inicio-content', function () {
        $proyectosCount = \App\Models\Proyecto::where('activo', true)->count();
        $proyectos = \App\Models\Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
            ->where('activo', true)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('inicio', compact('proyectosCount', 'proyectos'))->render();
    });

    // Contenido de proyectos
    Route::get('/proyectos-content', function () {
        return view('components.proyectos-tabla')->render();
    });

    // ===============================
    // RUTAS DEL WIZARD
    // ===============================

    Route::post('/wizard', [\App\Http\Controllers\WizardProyectoController::class, 'store'])->name('wizard.store');
    Route::put('/wizard/{proyecto}', [\App\Http\Controllers\WizardProyectoController::class, 'update'])->name('wizard.update');

    // ===============================
    // FORMULARIOS DE DASHBOARD
    // ===============================

    Route::get('/dashboard-form-proyecto', [\App\Http\Controllers\DashboardProyectoFormController::class, 'create']);
    Route::get('/dashboard-form-proyecto/{id}', [\App\Http\Controllers\DashboardProyectoFormController::class, 'edit']);
    Route::get('/dashboard-form-vinculacion', [\App\Http\Controllers\DashboardVinculacionFormController::class, 'create']);
    Route::get('/dashboard-form-vinculacion/{proyecto_id}', [\App\Http\Controllers\DashboardVinculacionFormController::class, 'edit']);
    Route::patch('/dashboard-vinculacion/{proyecto_id}', [\App\Http\Controllers\VinculacionController::class, 'update'])->name('dashboard.vinculacion.update');

    // ===============================
    // RUTAS ADICIONALES PROTEGIDAS
    // ===============================

    Route::get('/presupuestos', [\App\Http\Controllers\PresupuestoProyectoController::class, 'index'])->name('presupuestos.index');

    // ✅ RUTAS DE PRUEBA ✅
    Route::get('/probar-vinculacion', function () {
        $proyecto = \App\Models\Proyecto::first();
        return view('proyectos.test-vinculacion', compact('proyecto'));
    });

    Route::get('/probar-subvenciones', function () {
        try {
            $subvenciones = \App\Models\Subvenciones::with('proyecto')->take(5)->get();
            $estadisticas = \App\Models\Subvenciones::obtenerEstadisticas();
            return view('proyectos.test-subvenciones', compact('subvenciones', 'estadisticas'));
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al probar subvenciones: ' . $e->getMessage(),
                'message' => 'Posiblemente el modelo Subvenciones no existe aún.'
            ]);
        }
    });
});
