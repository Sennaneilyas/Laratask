<?php

namespace App\Providers;

use Illuminate\Auth\Rules\Password;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Password::defaults(function () {
            $rule = Password::min(12)
                ->mixedCase()
                ->numbers()
                ->symbols();

            if (app()->isProduction()) {
                $rule = $rule->uncompromised();
            }

            return $rule;
        });
    }
}