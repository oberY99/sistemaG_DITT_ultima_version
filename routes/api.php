<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;

Route::get('ping', function(){ return 'pong'; });

Route::prefix('persona')->group(function () {
    Route::get('buscar', [PersonaController::class, 'buscarPorDni']);
    Route::post('registro-rapido', [PersonaController::class, 'registroRapido']);
});
