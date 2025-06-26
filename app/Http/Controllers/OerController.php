<?php

namespace App\Http\Controllers;

use App\Models\Oer;
use Illuminate\Http\Request;

class OerController extends Controller
{
    /**
     * Obtiene las Áreas Estratégicas Regionales (AER) asociadas a un OER específico.
     *
     * @param  \App\Models\Oer  $oer
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAers(Oer $oer)
    {
        // Carga la relación 'aers' del modelo Oer y devuelve los datos como JSON.
        // El route model binding de Laravel se encarga de encontrar el OER por su ID.
        // Selecciona solo los campos necesarios y ordena por nombre
        return response()->json(
            $oer->aers()->select('id_aer', 'nombre', 'descripcion')->orderBy('nombre')->get()
        );
    }
}
