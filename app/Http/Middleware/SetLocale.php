<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /** Show the public site in the language the visitor picked (FR-09). */
    public function handle(Request $request, Closure $next): Response
    {
        // Only the admin panel uses Livewire, and it stays in English
        $locale = $request->hasHeader('X-Livewire') ? null : $request->session()->get('locale');

        if (is_string($locale) && array_key_exists($locale, config('edora.locales'))) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
