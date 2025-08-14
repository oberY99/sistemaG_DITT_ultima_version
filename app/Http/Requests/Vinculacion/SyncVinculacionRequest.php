<?php

namespace App\Http\Requests\Vinculacion;

use Illuminate\Foundation\Http\FormRequest;

class SyncVinculacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'oers' => ['required','array','min:1'],
            'oers.*.id_oer' => ['required','integer','exists:oer,id_oer'],
            'oers.*.aers' => ['required','array','min:1'],
            'oers.*.aers.*' => ['required','integer','exists:aer,id_aer'],

            'ods' => ['required','array','min:1'],
            'ods.*' => ['required','integer','exists:ods,id_ods'],

            'instituciones' => ['nullable','array'],
            'instituciones.*.tipo' => ['nullable','string','in:publica,privada,sin_fines_lucro'],
            'instituciones.*.nombre_institucion' => ['nullable','string','max:255'],
            'instituciones.*.nombre_representante' => ['nullable','string','max:255'],
            'instituciones.*.dni_representante' => ['nullable','string','max:20'],
            'instituciones.*.cargo_representante' => ['nullable','string','max:255'],
            'instituciones.*.correo_representante' => ['nullable','email','max:255'],
        ];
    }
}


