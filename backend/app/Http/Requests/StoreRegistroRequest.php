<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistroRequest extends FormRequest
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
        $this->merge([
            'tipo_registro' => 'clase',
            'estado' => $this->estado ?? 'programada',
            'inscripciones' => $this->inscripciones ?? [],
        ]);
    }



    public function rules(): array
    {
        return [
            'tipo_registro' => ['required', 'string', Rule::in(['clase'])],
            'nombre_clase' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'aforo_max' => ['required', 'integer', 'min:1', 'max:200'],
            'estado' => ['required', 'string', Rule::in(
                ['programada', 'cancelada', 'finalizada']
            )],
            'id_profesor' => ['required', 'string'],
            'id_sala' => ['required', 'string'],
            'inscripciones' => ['array'],
        ];
    }

    public function messages(): array
    {
        return [
            // 'nombre_clase.required' => 'El nombre de la clase es obligatorio.',
            // 'fecha.required' => 'La fecha es obligatoria.',
            // 'fecha.date_format' => 'La fecha debe tener el formato YYYY-MM-DD.',
            // 'hora_inicio.required' => 'La hora de inicio es obligatoria.',
            // 'hora_inicio.date_format' => 'La hora de inicio debe tener el formato HH:mm.',
            // 'hora_fin.required' => 'La hora de fin es obligatoria.',
            // 'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
            // 'aforo_max.required' => 'El aforo máximo es obligatorio.',
            // 'aforo_max.integer' => 'El aforo máximo debe ser un número entero.',
            // 'aforo_max.min' => 'El aforo debe ser como mínimo 1.',
             'id_profesor.required' => 'Debes seleccionar un profesor.',
             'id_sala.required' => 'Debes seleccionar una sala.',
        ];
    }
}
