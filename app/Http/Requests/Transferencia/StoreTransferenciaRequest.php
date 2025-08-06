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
            'id_tipo_transferencia' => 'required|exists:tipos_transferencia,id',
            'id_sector_aplicacion' => 'required|exists:sectores_aplicacion,id',
            'titulo' => 'required|string|max:255|min:10',
            'descripcion' => 'nullable|string',
            'resumen' => 'required|string|min:20',
            'objetivos' => 'nullable|string',
            'metodologia' => 'nullable|string',
            'resultados_esperados' => 'nullable|string',
            'impacto_esperado' => 'nullable|string',
            'palabras_clave' => 'nullable|string',
            'nivel_trl' => 'required|integer|min:1|max:9',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'presupuesto' => 'nullable|numeric|min:0',
            'estado' => 'required|string|in:Borrador,En Evaluación,Aprobado,En Proceso,Completado,Cancelado',
            'modalidad' => 'required|string|in:Comercial,No Comercial,Mixta',
            'observaciones' => 'nullable|string',
            'activo' => 'boolean',
        ];
    }
}
