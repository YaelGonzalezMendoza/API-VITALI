<?php

namespace App\Providers;

use App\Auth\UsuarioProvider;
use App\Models\DetalleReceta;
use App\Models\Especialidad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::bind('detalles_recetum', fn ($value) => DetalleReceta::findOrFail($value));
        Route::bind('especialidade', fn ($value) => Especialidad::findOrFail($value));

        Auth::provider('usuarios-eloquent', function ($app, array $config) {
            return new UsuarioProvider($app['hash'], $config['model']);
        });
    }
}
