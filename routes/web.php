<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\VinculacionController;

// Ruta principal
Route::get('/', function () {
    return Auth::check() ? redirect('/dashboard') : redirect('/login');
});

// Login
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
        return redirect('/dashboard');
    }

    return back()->withErrors(['username' => 'Credenciales incorrectas']);
});

// Logout
Route::post('/logout', function (Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// ✅ RUTAS PÚBLICAS (SIN AUTENTICACIÓN)
// Ruta para buscar persona por DNI (pública para el formulario de registro)
// Route::get('/api/persona/buscar', [PersonaController::class, 'buscarPorDni'])->name('api.persona.buscar'); // Conflictiva, movida a api.php
Route::post('/api/persona/registro-rapido', [PersonaController::class, 'registroRapido'])->name('api.persona.registro');

// ✅ REGISTRO DE PROYECTO - AHORA ES PÚBLICO
Route::get('/registro-proyecto', [ProyectoController::class, 'create'])->name('proyecto.registro');
Route::post('/registro-proyecto', [ProyectoController::class, 'store'])->name('proyecto.store');

// Ruta temporal para probar el formulario mínimo de vinculación
Route::get('/probar-vinculacion', function () {
    $proyecto = \App\Models\Proyecto::first(); // O un proyecto válido
    return view('proyectos.test-vinculacion', compact('proyecto'));
});
// ✅ RUTAS DE VINCULACIÓN - CORREGIDAS PARA USAR EL MISMO PARÁMETRO
Route::get('/proyecto/{id}/vinculacion', [VinculacionController::class, 'create'])->name('vinculacion.create');
Route::post('/proyecto/{id}/vinculacion', [VinculacionController::class, 'store'])->name('vinculacion.store');

// Rutas protegidas (requieren login)
Route::middleware(['auth'])->group(function () {

    // Dashboard (ahora listado de proyectos)
    Route::get('/dashboard', [App\Http\Controllers\Proyecto\ProyectoController::class, 'index'])->name('dashboard');

    // API para datos del dashboard (AJAX)
    Route::get('/api/dashboard/data', [DashboardController::class, 'getDashboardData'])->name('dashboard.data');

    // Contenido del dashboard (AJAX) - FALLBACK por compatibilidad
    Route::get('/dashboard-content', function () {
        $controller = new DashboardController();
        return $controller->index();
    });

    // Formularios profesionales para proyectos en dashboard (alta y edición)
    Route::get('/dashboard-form-proyecto', [\App\Http\Controllers\DashboardProyectoFormController::class, 'create']);
    Route::get('/dashboard-form-proyecto/{id}', [\App\Http\Controllers\DashboardProyectoFormController::class, 'edit']);

    // Formulario profesional de vinculación para wizard
    Route::get('/dashboard-form-vinculacion', [\App\Http\Controllers\DashboardVinculacionFormController::class, 'create']);
    Route::get('/dashboard-form-vinculacion/{proyecto_id}', [\App\Http\Controllers\DashboardVinculacionFormController::class, 'edit']);
    Route::patch('/dashboard-vinculacion/{proyecto_id}', [\App\Http\Controllers\VinculacionController::class, 'update'])->name('dashboard.vinculacion.update');

    // Contenido de proyectos (AJAX)
    Route::get('/proyectos-content', function () {
        return view('components.proyectos-tabla')->render();
    });

    // Usuarios (admin)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('usuarios', UsuarioController::class);
    });

    // ✅ RUTAS PARA VINCULACIONES (protegidas)
    Route::get('/vinculaciones', [VinculacionController::class, 'index'])->name('vinculacion.index');

            // Wizard API Routes
        Route::post('/wizard', [\App\Http\Controllers\WizardProyectoController::class, 'store'])->name('wizard.store');
        Route::put('/wizard/{proyecto}', [\App\Http\Controllers\WizardProyectoController::class, 'update'])->name('wizard.update');

        // ✅ RUTAS ADICIONALES PARA PROYECTOS (protegidas - para administración)
        Route::prefix('proyectos')->name('proyectos.')->group(function () {
            Route::get('/', [ProyectoController::class, 'index'])->name('index');
        Route::get('/crear', [ProyectoController::class, 'create'])->name('create');
        Route::post('/', [ProyectoController::class, 'store'])->name('store');
        Route::get('/{proyecto}', [ProyectoController::class, 'show'])->name('show');
        Route::get('/{proyecto}/editar', [ProyectoController::class, 'edit'])->name('edit');
        Route::put('/{proyecto}', [ProyectoController::class, 'update'])->name('update');
        Route::delete('/{proyecto}', [ProyectoController::class, 'destroy'])->name('destroy');
    });

    // API para proyectos (protegida)
    Route::prefix('api/proyectos')->group(function () {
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

        Route::get('/{id}', function($id) {
            try {
                $proyecto = \App\Models\Proyecto::with(['escuela'])->findOrFail($id);
                return response()->json(['success' => true, 'proyecto' => $proyecto]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Proyecto no encontrado'], 404);
            }
        });

        // Obtener todos los proyectos activos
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

    Route::get('/proyectos/wizard', function () {
        return view('livewire.wizard-proyecto');
    })->name('proyectos.wizard');
});


Route::get('/proyectos-innovacion-content', function () {
    return view('livewire.proyectos-innovacion-page');
});

