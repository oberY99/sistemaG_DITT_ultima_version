<?php

namespace App\Http\Requests\Semillero;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSemilleroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required','string','max:255'],
            'descripcion' => ['nullable','string'],
            'id_escuela' => ['nullable','integer'],
            'id_lider' => ['nullable','integer'],
            'fecha_creacion' => ['nullable','date'],
            'estado' => ['required','string','max:50'],
            'activo' => ['sometimes','boolean']
        ];
    }
}
