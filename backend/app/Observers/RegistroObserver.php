<?php

namespace App\Observers;

use App\Models\Log;
use App\Models\Registro;

class RegistroObserver
{
    public function created(Registro $registro): void
    {
        Log::create([
            'accion'                 => 'creacion_clase',
            'descripcion'            => 'Se creó la clase ' . $registro->nombre_clase,
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => $registro->id_profesor,
            'coleccion_afectada'     => 'registros',
            'id_registro_afectado'   => (string) $registro->_id,
        ]);
    }

    public function updated(Registro $registro): void
    {
        Log::create([
            'accion'                 => 'actualizacion_clase',
            'descripcion'            => 'Se actualizó la clase ' . $registro->nombre_clase,
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => $registro->id_profesor,
            'coleccion_afectada'     => 'registros',
            'id_registro_afectado'   => (string) $registro->_id,
        ]);
    }

    public function deleted(Registro $registro): void
    {
        Log::create([
            'accion'                 => 'eliminacion_clase',
            'descripcion'            => 'Se eliminó la clase ' . $registro->nombre_clase,
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => $registro->id_profesor,
            'coleccion_afectada'     => 'registros',
            'id_registro_afectado'   => (string) $registro->_id,
        ]);
    }
}
