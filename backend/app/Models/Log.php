<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Builder;
use MongoDB\Laravel\Eloquent\Model;

class Log extends Model
{
    protected $connection = 'mongodb';

    protected string $collection = 'logs';

    protected $fillable = [
        'accion',
        'descripcion',
        'fecha',
        'id_entidad_responsable',
        'coleccion_afectada',
        'id_registro_afectado',
    ];

    // SCOPES

    public function scopeAccion(Builder $query, string $accion): Builder
    {
        return $query->where('accion', $accion);
    }

    public function scopeRegistroAfectado(Builder $query, string $id): Builder
    {
        return $query->where('id_registro_afectado', $id);
    }
}
