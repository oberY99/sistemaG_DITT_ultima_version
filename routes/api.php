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



Route::get('/oers/{oer}/aers', function ($oerId) {
    return Aer::where('oer_id', $oerId)
        ->select('id_aer', 'nombre')
        ->orderBy('nombre')
        ->get();
});
