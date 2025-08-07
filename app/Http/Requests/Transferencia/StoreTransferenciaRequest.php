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
            'problema_soluciona' => 'nullable|string',
            'descripcion_tecnologia' => 'nullable|string',
            'antecedentes' => 'nullable|string',

            'id_proyecto' => 'nullable|integer|exists:proyecto,id_proyecto',
            'id_investigador_principal' => 'required|integer|exists:persona,id_persona',
            'id_tipo_transferencia' => 'required|integer|exists:tipos_transferencia,id',
            'modalidad' => 'required|string|max:255',
            'id_sector_aplicacion' => 'required|integer|exists:sectores_aplicacion,id',

            'nivel_trl' => 'nullable|integer|min:1|max:9',
            'estado_desarrollo_id' => 'required|integer|exists:estados_desarrollo,id',
            'propiedad_intelectual_id' => 'required|integer|exists:tipos_propiedad_intelectual,id',
            'id_solicitud_pi' => 'nullable|integer|exists:solicitud_pi,id_solicitud_pi|required_if:propiedad_intelectual_id,!=,1',
            
            'fecha_solicitud' => 'required|date',
            'fecha_aprobacion' => 'nullable|date|after_or_equal:fecha_solicitud',

            'estado_id' => 'required|integer|exists:estados_transferencia,id',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'titulo' => 'Título de la Transferencia',
            'resumen' => 'Resumen de la Transferencia',
            'id_proyecto' => 'Proyecto Vinculado',
            'id_investigador_principal' => 'Investigador Principal',
            'id_tipo_transferencia' => 'Tipo de Transferencia',
            'modalidad' => 'Modalidad',
            'id_sector_aplicacion' => 'Sector de Aplicación',
            'nivel_trl' => 'Nivel de Madurez (TRL)',
            'estado_desarrollo_id' => 'Estado de Desarrollo',
            'propiedad_intelectual_id' => 'Propiedad Intelectual',
            'id_solicitud_pi' => 'Solicitud de PI Vinculada',
            'fecha_solicitud' => 'Fecha de Registro',
            'fecha_aprobacion' => 'Fecha de Aprobación',
            'estado_id' => 'Estado',
        ];
    }
}
