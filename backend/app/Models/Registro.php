<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Builder;
use MongoDB\Laravel\Eloquent\Model;

class Registro extends Model
{
    protected $connection = 'mongodb';

    protected string $collection = 'registros';

    protected $fillable = [
        'tipo_registro',
        'nombre_clase',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'aforo_max',
        'estado',
        'id_profesor',
        'id_sala',
        'inscripciones',
    ];

    protected $casts = [
        'aforo_max' => 'integer',
        'inscripciones' => 'array'
    ];
    
    //SCOPES

    public function scopeEstado(Builder $query, string $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopeFecha(Builder $query, string $fecha)
    {
        return $query->where('fecha', $fecha);
    }

    public function scopeSearch(Builder $query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('nombre_clase', 'like', '%' . $search . '%');
        });
    }

    //HELPERS

    public function isProgramada(): bool
    {
        return $this->estado === 'programada';
    }

    public function isCancelada(): bool
    {
        return $this->estado === 'cancelada';
    }

    public function isFinalizada(): bool
    {
        return $this->estado === 'finalizada';
    }

    public function isDisponible(): bool
    {
        $inscritos = collect($this->inscripciones ?? [])
            ->where('estado', 'inscrito')
            ->count();

        return $this->isProgramada() && $inscritos < $this->aforo_max;
    }
}
