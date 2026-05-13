<?php

namespace App\Observers;

use App\Models\Entidad;
use App\Models\Log;

class EntidadObserver
{
    public function created(Entidad $entidad): void
    {
        Log::create([
            'accion'                 => 'creacion_entidad',
            'descripcion'            => 'Se creó la entidad ' . $this->obtenerNombre($entidad),
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => (string) $entidad->_id,
            'coleccion_afectada'     => 'entidades',
            'id_registro_afectado'   => (string) $entidad->_id,
        ]);
    }

    public function updated(Entidad $entidad): void
    {
        Log::create([
            'accion'                 => 'actualizacion_entidad',
            'descripcion'            => 'Se actualizó la entidad ' . $this->obtenerNombre($entidad),
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => (string) $entidad->_id,
            'coleccion_afectada'     => 'entidades',
            'id_registro_afectado'   => (string) $entidad->_id,
        ]);
    }

    public function deleted(Entidad $entidad): void
    {
        Log::create([
            'accion'                 => 'eliminacion_entidad',
            'descripcion'            => 'Se eliminó la entidad ' . $this->obtenerNombre($entidad),
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => (string) $entidad->_id,
            'coleccion_afectada'     => 'entidades',
            'id_registro_afectado'   => (string) $entidad->_id,
        ]);
    }

    private function obtenerNombre(Entidad $entidad): string
    {
        if ($entidad->isSala()) {
            return $entidad->nombre_sala ?? '';
        }

        return trim(($entidad->nombre ?? '') . ' ' . ($entidad->apellidos ?? ''));
    }
}
