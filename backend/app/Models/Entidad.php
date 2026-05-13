<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Builder;
use MongoDB\Laravel\Eloquent\Model;

class Entidad extends Model
{
    protected $connection = 'mongodb';

    protected string $collection = 'entidades';

    protected $fillable = [
        'tipo',
        'nombre',
        'apellidos',
        'email',
        'asignatura',
        'nombre_sala',
        'capacidad_max',
    ];

    protected $casts = [
        'capacidad_max' => 'integer',
    ];

    public static function sanitizeAttributesForTipo(array $attributes, string $tipo): array
    {
        //De esta manera no se mezclan los datos entre tipos a la hora de actualizar
        return match ($tipo) {
            'alumno' => array_merge($attributes, [
                'asignatura' => null,
                'nombre_sala' => null,
                'capacidad_max' => null,
            ]),
            'profesor' => array_merge($attributes, [
                'nombre_sala' => null,
                'capacidad_max' => null,
            ]),
            'sala' => array_merge($attributes, [
                'nombre' => null,
                'apellidos' => null,
                'email' => null,
                'asignatura' => null,
            ]),
            default => $attributes,
        };
    }

    //SCOPES
    public function scopeTipo(Builder $query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeSearch(Builder $query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('nombre', 'like', '%' . $search . '%')
                ->orWhere('apellidos', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('nombre_sala', 'like', '%' . $search . '%');
        });
    }

    // HELPERS
    public function isAlumno()
    {
        return $this->tipo === 'alumno';
    }

    public function isProfesor()
    {
        return $this->tipo === 'profesor';
    }

    public function isSala()
    {
        return $this->tipo === 'sala';
    }

}
