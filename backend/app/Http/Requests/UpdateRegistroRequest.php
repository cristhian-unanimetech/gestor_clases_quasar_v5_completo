<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRegistroRequest extends FormRequest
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
            'tipo_registro' => ['sometimes', 'required', 'string', Rule::in(['clase'])],
            'nombre_clase' => ['sometimes', 'required', 'string', 'max:150'],
            'fecha' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'hora_inicio' => ['sometimes', 'required', 'date_format:H:i'],
            'hora_fin' => ['sometimes', 'required', 'date_format:H:i', 'after:hora_inicio'],
            'aforo_max' => ['sometimes', 'required', 'integer', 'min:1', 'max:200'],
            'estado' => ['sometimes', 'required', 'string', Rule::in(
                ['programada', 'cancelada', 'finalizada']
            )],
            'id_profesor' => ['sometimes', 'required', 'string'],
            'id_sala' => ['sometimes', 'required', 'string'],
            'inscripciones' => ['sometimes', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            // 'nombre_clase.required' => 'El nombre de la clase es obligatorio.',
            // 'fecha.date_format' => 'La fecha debe tener el formato YYYY-MM-DD.',
            // 'hora_inicio.date_format' => 'La hora de inicio debe tener el formato HH:mm.',
            // 'hora_fin.date_format' => 'La hora de fin debe tener el formato HH:mm.',
            // 'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
            // 'aforo_max.integer' => 'El aforo máximo debe ser un número entero.',
            // 'aforo_max.min' => 'El aforo debe ser como mínimo 1.',
            // 'estado.in' => 'El estado debe ser programada, cancelada o finalizada.',
        ];
    }
}
