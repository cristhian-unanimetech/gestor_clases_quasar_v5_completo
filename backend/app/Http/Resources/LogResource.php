<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            'accion' => $this->accion,
            'descripcion' => $this->descripcion,
            'fecha' => $this->fecha,
            'id_entidad_responsable' => $this->id_entidad_responsable,
            'coleccion_afectada' => $this->coleccion_afectada,
            'id_registro_afectado' => $this->id_registro_afectado,
    
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ]; 
    }
}
