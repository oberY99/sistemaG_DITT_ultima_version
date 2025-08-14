<?php
use App\Http\Controllers\Api\VinculacionApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\OerController;
use App\Http\Controllers\Transferencia\TransferenciaTecnologicaController;
use App\Models\Oer;
use App\Models\Aer;
use App\Http\Controllers\DashboardGerencialController;

Route::get('ping', function(){ return 'pong'; });

Route::prefix('persona')->group(function () {
    Route::get('buscar', [PersonaController::class, 'buscarPorDni']);
    Route::post('registro-rapido', [PersonaController::class, 'registroRapido']);
});

// Ruta para obtener los datos de un proyecto para autocompletado
Route::get('/proyecto-transferencia/{proyecto}', [TransferenciaTecnologicaController::class, 'getProjectDetails'])->name('proyectos.details.transferencia');

// Ruta para obtener los detalles de una solicitud de PI
Route::get('/solicitud-pi/{solicitudPi}', [TransferenciaTecnologicaController::class, 'getSolicitudPiDetails'])->name('solicitud-pi.details');

// AER por OER (API dedicada)
Route::get('/oers/{id}/aers', [VinculacionApiController::class, 'aersPorOer'])->name('api.oer.aers');

// Prefill y Sync de vinculación
Route::get('/proyectos/{id}/vinculacion', [VinculacionApiController::class, 'showProyectoVinculacion'])->name('api.proyecto.vinculacion.show');
Route::post('/proyectos/{id}/vinculacion', [VinculacionApiController::class, 'syncProyectoVinculacion'])->name('api.proyecto.vinculacion.sync');


