<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Spatie\Translatable\Facades\Translatable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Content (services, news, ...) falls back to French when a translation is missing.
        // Framework messages use APP_FALLBACK_LOCALE (en), since Laravel ships no French lang files.
        Translatable::fallback(fallbackLocale: config('gma.default_locale'));
    }
}
