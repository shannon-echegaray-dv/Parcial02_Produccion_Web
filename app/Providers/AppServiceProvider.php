<?php

namespace App\Providers;

use App\Models\Comentario;
use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('administrar', fn (User $usuario) => $usuario->puedeAdministrar());
        Gate::define('seccion', fn (User $usuario, string $seccion) => $usuario->tieneSeccion($seccion));

        View::composer('layouts.admin', fn ($vista) => $vista->with('pendientes', Comentario::where('aprobado', false)->count()));
    }
}
