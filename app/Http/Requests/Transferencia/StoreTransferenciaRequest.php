<?php

namespace App\Http\Requests\Transferencia;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransferenciaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // En un futuro, aquí se puede implementar la lógica de autorización.
        // Por ahora, permitimos todas las solicitudes.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id_proyecto' => 'required|exists:proyecto,id_proyecto',
            'id_investigador_principal' => 'required|exists:persona,id_persona',
            'titulo' => 'required|string|max:255',
            'resumen' => 'required|string',
            'problema_soluciona' => 'required|string',
            'descripcion_tecnologia' => 'required|string',
            'id_tipo_transferencia' => 'required|exists:tipos_transferencia,id',
            'id_sector_aplicacion' => 'required|integer|exists:sectores_aplicacion,id',
            'estado' => 'required|string|max:50',
            'fecha_solicitud' => 'required|date',
        ];
    }
}
