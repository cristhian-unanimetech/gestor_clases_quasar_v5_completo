<?php

namespace App\Services;

use App\Models\Entidad;
use Illuminate\Pagination\LengthAwarePaginator;

class EntidadService
{
    public function getAll(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Entidad::query();

        if (!empty($filters['tipo'])) {
            $query->tipo($filters['tipo']);
        }

        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): Entidad
    {
        $payload = Entidad::sanitizeAttributesForTipo($data, $data['tipo']);

        // El log lo gestiona EntidadObserver::created
        return Entidad::create($payload);
    }

    public function update(Entidad $entidad, array $data): Entidad
    {
        $tipoFinal = $data['tipo'] ?? $entidad->tipo;

        // El log lo gestiona EntidadObserver::updated
        $entidad->update(Entidad::sanitizeAttributesForTipo($data, $tipoFinal));

        return $entidad->fresh();
    }

    public function delete(Entidad $entidad): void
    {
        // El log lo gestiona EntidadObserver::deleted
        $entidad->delete();
    }

    public function obtenerNombre(Entidad $entidad): string
    {
        if ($entidad->isSala()) {
            return $entidad->nombre_sala ?? '';
        }

        return trim(($entidad->nombre ?? '') . ' ' . ($entidad->apellidos ?? ''));
    }
}
