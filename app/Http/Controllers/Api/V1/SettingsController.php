<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class SettingsController extends Controller
{
    /** Public site settings. Values stored as {"fr": ..., "en": ...} are returned in the requested language. */
    public function show(): JsonResponse
    {
        $locale = app()->getLocale();
        $fallback = config('gma.default_locale');
        $private = ['notification_email'];

        $data = collect(Setting::allAsArray())
            ->except($private)
            ->map(function ($value) use ($locale, $fallback) {
                if (is_array($value) && (array_key_exists('fr', $value) || array_key_exists('en', $value))) {
                    return $value[$locale] ?? $value[$fallback] ?? null;
                }

                return $value;
            });

        return response()->json(['data' => $data]);
    }
}
