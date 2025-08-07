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
            'titulo' => 'required|string|max:500',
            'resumen' => 'required|string',
            'problema_soluciona' => 'required|string',
            'descripcion_tecnologia' => 'required|string',
            'antecedentes' => 'nullable|string',
            
            'id_proyecto' => 'nullable|integer|exists:proyecto,id_proyecto',
            'id_investigador_principal' => 'required|integer|exists:persona,id_persona',
            'id_tipo_transferencia' => 'required|integer|exists:tipos_transferencia,id',
            'id_sector_aplicacion' => 'required|integer|exists:sectores_aplicacion,id',
            'id_solicitud_pi' => 'nullable|integer|exists:solicitud_pi,id_solicitud_pi',

            'estado_desarrollo' => 'required|string|max:255',
            'propiedad_intelectual' => 'required|string|max:255',
            
            'fecha_solicitud' => 'nullable|date',
            'fecha_aprobacion' => 'nullable|date|after_or_equal:fecha_solicitud',

            'estado' => 'required|string|max:255',
            'activo' => 'boolean',
        ];
    }
}
