<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
