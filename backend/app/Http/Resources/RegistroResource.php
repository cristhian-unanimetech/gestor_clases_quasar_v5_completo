<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegistroResource extends JsonResource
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
            'tipo_registro' => $this->tipo_registro,
            'nombre_clase' => $this->nombre_clase,
            'fecha' => $this->fecha,
            'hora_inicio' => $this->hora_inicio,
            'hora_fin' => $this->hora_fin,
            'aforo_max' => $this->aforo_max,
            'estado' => $this->estado,
            'id_profesor' => $this->id_profesor,
            'id_sala' => $this->id_sala,
            'inscripciones' => $this->inscripciones ?? [],
            'plazas_ocupadas' => $this->plazasOcupadas(),
            'plazas_disponibles' => $this->plazasDisponibles(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }

    public function plazasOcupadas(): int
    {
        return collect($this->inscripciones ?? [])
            ->where('estado', 'inscrito')
            ->count();
    }

    public function plazasDisponibles(): int
    {
        return max(0, (int) $this->aforo_max -
        $this->plazasOcupadas());
    }
}
