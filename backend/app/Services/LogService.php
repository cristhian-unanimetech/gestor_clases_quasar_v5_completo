<?php

namespace App\Services;

use App\Models\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class LogService
{
    public function getAll(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Log::query();

        if (!empty($filters['accion'])) {
            $query->accion($filters['accion']);
        }

        if (!empty($filters['id_registro_afectado'])) {
            $query->registroAfectado($filters['id_registro_afectado']);
        }

        return $query->latest()->paginate($perPage);
    }
}
