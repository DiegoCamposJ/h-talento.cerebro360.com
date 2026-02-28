<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class FormServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Registrar alias de Form para compatibilidad con código legacy
        $this->app->singleton('form', function ($app) {
            return new \App\Support\FormBuilder();
        });

        // Registrar alias de Html para compatibilidad con código legacy
        $this->app->singleton('html', function ($app) {
            return new \App\Support\HtmlBuilder();
        });
    }

    public function boot()
    {
        //
    }
}
