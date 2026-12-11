<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Site language comes from the address: /en/… is English, everything else Arabic.
 * While a page is English, every link the site builds with route()/url() gets the /en prefix,
 * so visitors (and Google) stay in English from page to page.
 * Old shared links with ?lang=en move (301) to their /en address.
 */
class SetLocale
{
    public const SUPPORTED = ['ar', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $path = '/'.$request->path();
        $en = $request->segment(1) === 'en';
        $want = $request->query('lang');

        if ($request->isMethod('GET') && in_array($want, self::SUPPORTED, true)) {
            $target = null;
            if ($want === 'en' && ! $en && Locale::localizable($path)) {
                $target = Locale::toEn($path);
            } elseif ($want === 'ar' && $en) {
                $target = Locale::toAr($path);
            } elseif (($want === 'en') === $en) {
                $target = $path; // already in that language: just drop ?lang
            }
            if ($target !== null) {
                $q = $request->except(['lang']);

                return redirect($target.($q ? '?'.http_build_query($q) : ''), 301);
            }
        }

        app()->setLocale($en ? 'en' : 'ar');

        if ($en) {
            URL::formatPathUsing(function (string $p) {
                if (str_starts_with($p, '/en/') || $p === '/en' || ! Locale::localizable($p)) {
                    return $p;
                }

                return Locale::toEn($p);
            });
        }

        return $next($request);
    }
}
