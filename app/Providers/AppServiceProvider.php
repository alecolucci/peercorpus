<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        // Define a regra padrão de senha forte para toda a aplicação
        Password::defaults(function () {
            $rule = Password::min(8)
                ->letters()
                ->mixedCase()   // Exige maiúsculas e minúsculas
                ->numbers()     // Exige ao menos um número
                ->symbols();    // Exige ao menos um caractere especial

            // Em produção, também bloqueia senhas conhecidas em vazamentos públicos
            return app()->isProduction()
                ? $rule->uncompromised()
                : $rule;
        });
    }
}