<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Public endpoints take ?lang=fr|en; anything else falls back to French. */
class SetLocaleFromQuery
{
    public function handle(Request $request, Closure $next): Response
    {
        $lang = $request->query('lang');
        app()->setLocale(in_array($lang, config('gma.locales'), true) ? $lang : config('gma.default_locale'));

        return $next($request);
    }
}
