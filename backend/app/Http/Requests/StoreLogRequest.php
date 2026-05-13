<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLogRequest extends FormRequest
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
            'accion' => ['required', 'string', 'max:100'],
            'decripcion' => ['required', 'string', 'max:500'],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'id_entidad_responsable' => ['nullable', 'string'],
            'coleccion_afectada' => ['required', 'string', 'max:100'],
            'id_registro_afectado' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            // 'accion.required' => 'La acción es obligatoria.',
            // 'descripcion.required' => 'La descripción es obligatoria.',
            // 'fecha.required' => 'La fecha es obligatoria.',
            // 'fecha.date_format' => 'La fecha debe tener el formato YYYY-MM-DD.',
            // 'coleccion_afectada.required' => 'La colección afectada es obligatoria.',
            // 'id_registro_afectado.required' => 'El registro afectado es obligatorio.',
        ];
    }
}
