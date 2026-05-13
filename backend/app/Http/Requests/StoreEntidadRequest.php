<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEntidadRequest extends FormRequest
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
            'tipo' => ['required', 'string', Rule::in([
                'alumno',
                'profesor',
                'sala'
            ])],
            'nombre' => [
                Rule::requiredIf(fn () => in_array($this->tipo,
                ['alumno', 'profesor'])),
                'nullable',
                'string',
                'max:100',
            ],
            'apellidos' => [
                Rule::requiredIf(fn () => in_array($this->tipo, 
                ['alumno', 'profesor'])),
                'nullable',
                'string',
                'max:100'
            ],
            'email' => [
                Rule::requiredIf(fn() => in_array($this->tipo,
                ['alumno', 'profesor'])),
                'nullable',
                'email',
                'max:150',
            ],
            'asignatura' => [
                Rule::requiredIf(fn() => $this->tipo === 'profesor'),
                'nullable',
                'string',
                'max:100',
            ],
            'nombre_sala' => [
                Rule::requiredIf(fn() => $this->tipo === 'sala'),
                'nullable',
                'string',
                'max:100',
            ],
            'capacidad_max' => [
                Rule::requiredIf(fn() => $this->tipo === 'sala'),
                'nullable',
                'integer',
                'min:1',
                'max:200'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // 'tipo.required' => 'El tipo de entidad es obligatorio.',
            // 'tipo.in' => 'El tipo debe ser alumno, profesor o sala.',

            // 'nombre.required' => 'El nombre es obligatorio para alumnos y profesores.',
            // 'apellidos.required' => 'Los apellidos son obligatorios para alumnos y profesores.',
            // 'email.required' => 'El email es obligatorio para alumnos y profesores.',
            // 'email.email' => 'El email debe tener un formato válido.',

            // 'asignatura.required' => 'La asignatura es obligatoria para profesores.',
            // 'nombre_sala.required' => 'El nombre de la sala es obligatorio.',
            // 'capacidad_max.required' => 'La capacidad máxima es obligatoria para salas.',
            // 'capacidad_max.integer' => 'La capacidad máxima debe ser un número entero.',
            // 'capacidad_max.min' => 'La capacidad máxima debe ser como mínimo 1.',
        ];
    }
}
