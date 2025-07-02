<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\OerController;
use App\Models\Oer;
use App\Models\Aer;

Route::get('ping', function(){ return 'pong'; });

Route::prefix('persona')->group(function () {
    Route::get('buscar', [PersonaController::class, 'buscarPorDni']);
    Route::post('registro-rapido', [PersonaController::class, 'registroRapido']);
});

// Ruta para obtener los AERs de un OER específico
Route::get('oers/{oer}/aers', [OerController::class, 'getAers']);

// Ruta para obtener AERs relacionados con un OER específico
Route::get('/oers/{id}/aers', function($id) {
    $oer = Oer::find($id);
    if (!$oer) {
        return response()->json([], 404);
    }
    
    // Obtener AERs relacionados a través de la relación many-to-many
    $aers = $oer->aers;
    return response()->json($aers);
});
