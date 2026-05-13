<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'accion' => ['sometimes', 'required', 'string', 'max:100'],
            'decripcion' => ['sometimes', 'required', 'string', 'max:500'],
            'fecha' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'id_entidad_responsable' => ['nullable', 'string'],
            'coleccion_afectada'=> ['sometimes', 'required', 'string', 'max:100'],
            'id_registro_afectado' => ['sometimes', 'required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            // 'accion.required' => 'La acción es obligatoria.',
            // 'descripcion.required' => 'La descripción es obligatoria.',
            // 'fecha.date_format' => 'La fecha debe tener el formato YYYY-MM-DD.',
        ];
    }
}
