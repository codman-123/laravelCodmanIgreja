<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use Carbon\Carbon;
use Laravel\Socialite\Facades\Socialite;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Configurar Carbon para usar português brasileiro
        Carbon::setLocale('pt_BR');
        setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'portuguese');
        
        // Configurar Socialite
        $socialite = $this->app->make('Laravel\Socialite\Contracts\Factory');
        $socialite->extend(
            'google',
            function ($app) use ($socialite) {
                $config = $app['config']['services.google'];
                return $socialite->buildProvider(
                    \Laravel\Socialite\Two\GoogleProvider::class,
                    $config
                );
            }
        );
        
        Gate::define('presidente', function (User $user) {
            return $user->nivel_acesso_id === 1 ? true : false;
        });

        Gate::define('secretario', function (User $user) {
            return $user->nivel_acesso_id === 2 ? true : false;
        });

        Gate::define('professor', function (User $user) {
            return $user->nivel_acesso_id === 3 ? true : false;
        });
        Gate::define('aluno', function (User $user) {
            return $user->nivel_acesso_id === 4 ? true : false;
        });
    }
}
