<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Site language: Arabic by default, English when the visitor picks it.
 * The choice lives in the session (set by /lang/{locale}); ?lang=en also works for shared links.
 */
class SetLocale
{
    public const SUPPORTED = ['ar', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $fromQuery = $request->query('lang');
        if (is_string($fromQuery) && in_array($fromQuery, self::SUPPORTED, true)) {
            $request->session()->put('locale', $fromQuery);
        }

        $locale = $request->session()->get('locale', 'ar');
        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = 'ar';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
