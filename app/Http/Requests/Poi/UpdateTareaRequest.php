<?php

namespace App\Http\Requests\Poi;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTareaRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (!auth()->check()) return false;
        $poiTareaId = (int) $this->route('poiTarea');
        $tarea = \App\Models\PoiTarea::find($poiTareaId);
        return $tarea ? \Gate::allows('manage', $tarea) : false;
    }

    public function rules(): array
    {
        return [
            'area_id' => 'required|exists:areas,id',
            'usuario_id' => 'required|exists:usuario,id_usuario',
            'tarea_operativa_poi_2025' => 'required|string|max:500',
            'descripcion' => 'required|string',
            'unidad_medida' => 'required|string|max:100',
            'meta_anual' => 'required|numeric|min:0',
            'resultado_actual' => 'nullable|numeric|min:0',
            'propuesta_mejora_ajustes' => 'nullable|string',
            'fecha_inicio' => 'nullable|date',
            'fecha_limite' => 'nullable|date|after_or_equal:fecha_inicio',
            'estado' => 'required|in:pendiente,en_progreso,completado,retrasado',
            'prioridad' => 'required|in:baja,media,alta,critica',
            'observaciones' => 'nullable|string',
            'responsable_seguimiento_id' => 'nullable|exists:usuario,id_usuario',
        ];
    }
}
