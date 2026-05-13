<?php

namespace App\Listeners;

use App\Models\Log;
use Illuminate\Auth\Events\Login;

class LogLoginExitoso
{
    public function handle(Login $event): void
    {
        Log::create([
            'accion'                 => 'login',
            'descripcion'            => 'El usuario ' . $event->user->email . ' inició sesión.',
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => (string) $event->user->_id,
            'coleccion_afectada'     => 'users',
            'id_registro_afectado'   => (string) $event->user->_id,
        ]);
    }
}
