<?php

namespace App\Listeners;

use App\Models\Log;
use Illuminate\Auth\Events\Logout;

class LogLogout
{
    public function handle(Logout $event): void
    {
        Log::create([
            'accion'                 => 'logout',
            'descripcion'            => 'El usuario ' . $event->user->email . ' cerró sesión.',
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => (string) $event->user->_id,
            'coleccion_afectada'     => 'users',
            'id_registro_afectado'   => (string) $event->user->_id,
        ]);
    }
}
