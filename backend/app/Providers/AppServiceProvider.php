<?php

namespace App\Providers;

use App\Listeners\LogLoginExitoso;
use App\Listeners\LogLoginFallido;
use App\Listeners\LogLogout;
use App\Models\Entidad;
use App\Models\Registro;
use App\Observers\EntidadObserver;
use App\Observers\RegistroObserver;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Observers los registramos y ya en el archivo se enlazan a acciones mediante el nombre
        Entidad::observe(EntidadObserver::class);
        Registro::observe(RegistroObserver::class);

        // Listeners de autenticación, definimos aqui a que eventos escucha y a cual corresponde en nuestro archivo, de esta manera creo el enlace.
        Event::listen(Login::class, LogLoginExitoso::class);
        Event::listen(Logout::class, LogLogout::class);
        Event::listen(Failed::class, LogLoginFallido::class);
    }
}
