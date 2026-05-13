<?php

namespace App\Listeners;

use App\Models\Log;
use Illuminate\Auth\Events\Failed;

class LogLoginFallido
{
    public function handle(Failed $event): void
    {
        $email = $event->credentials['email'] ?? 'desconocido';
        $userId = $event->user ? (string) $event->user->_id : null;

        Log::create([
            'accion'                 => 'login_fallido',
            'descripcion'            => 'Intento de login fallido para: ' . $email,
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => $userId,
            'coleccion_afectada'     => 'users',
            'id_registro_afectado'   => $userId,
        ]);
    }
}
