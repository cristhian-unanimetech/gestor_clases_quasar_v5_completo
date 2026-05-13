<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEntidadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    protected function prepareForValidation()
    {
        if ($this->has('tipo')) {
            $this->merge([
                'tipo' => strtolower(trim($this->tipo))
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'tipo' => ['sometimes', 'required', Rule::in(
                ['alumno', 'profesor', 'sala']
            )],
            'nombre' => ['nullable', 'string', 'max:100'],
            'apellidos' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'asignatura' => ['nullable', 'string', 'max:100'],
            'nombre_sala' => ['nullable', 'string', 'max:100'],
            'capacidad_max' => ['nullable', 'integer', 'min:1', 'max:200'],

        ];
    }

    public function messages(): array
    {
        return [
            'tipo.in' => 'El tipo debe ser alumno, profesor o sala.',
            'email.email' => 'El email debe tener un formato válido.',
            'capacidad_max.integer' => 'La capacidad máxima debe ser un número entero.',
            'capacidad_max.min' => 'La capacidad máxima debe ser como mínimo 1.',
        ];
    }
}
