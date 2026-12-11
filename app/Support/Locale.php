<?php

namespace App\Support;

/**
 * The site's two languages live at their own addresses, so Google can index both:
 * Arabic at the root (/services) and English under /en (/en/services).
 * The address alone decides the language; nothing is kept in the session.
 */
class Locale
{
    /** First path segments of the public pages that exist in both languages. */
    public const PAGES = [
        '', 'about-us', 'services', 'sectors', 'portfolio', 'careers', 'projects', 'request-a-design',
        'contact-us', 'privacy-policy', 'terms-conditions', 'testimonials', 'add-testimonial', 'articles',
    ];

    /** English pages whose main text is still Arabic only: reachable, but kept out of Google in English. */
    public const AR_ONLY = ['projects', 'articles', 'privacy-policy', 'terms-conditions'];

    public static function isEn(): bool
    {
        return app()->getLocale() === 'en';
    }

    /** "/services/x" → true when the path is a public page that has an English twin. */
    public static function localizable(string $path): bool
    {
        $first = explode('/', trim($path, '/'))[0] ?? '';

        return in_array($first, self::PAGES, true);
    }

    /** Arabic path ("/services") → English path ("/en/services"). */
    public static function toEn(string $path): string
    {
        $path = '/'.trim($path, '/');

        return $path === '/' ? '/en' : '/en'.$path;
    }

    /** English path ("/en/services") → Arabic path ("/services"). */
    public static function toAr(string $path): string
    {
        $path = '/'.trim($path, '/');
        if ($path === '/en') {
            return '/';
        }

        return str_starts_with($path, '/en/') ? substr($path, 3) : $path;
    }

    /** The current page's address in both languages (full URLs, without the query string). */
    public static function alternates(): array
    {
        $root = rtrim(config('app.url', url('/')), '/');
        $ar = self::toAr('/'.request()->path());

        return [
            'ar' => $root.($ar === '/' ? '' : $ar),
            'en' => $root.self::toEn($ar),
        ];
    }

    /** Whether the current page's English twin is worth showing to Google. */
    public static function hasEnglish(): bool
    {
        $first = explode('/', trim(self::toAr('/'.request()->path()), '/'))[0] ?? '';

        return self::localizable('/'.$first) && ! in_array($first, self::AR_ONLY, true);
    }

    /** Link for the language button: this same page in the other language. */
    public static function switchUrl(): string
    {
        $alt = self::alternates();
        $url = self::isEn() ? $alt['ar'] : $alt['en'];
        $q = request()->except(['lang']);

        return $url.($q ? '?'.http_build_query($q) : '');
    }

    /** request()->routeIs() that also matches the English copy of a route (named "en.…"). */
    public static function is(string ...$patterns): bool
    {
        $all = $patterns;
        foreach ($patterns as $p) {
            $all[] = 'en.'.$p;
        }

        return request()->routeIs(...$all);
    }

    /** Route name without the "en." prefix of the English copies. */
    public static function page(): string
    {
        $name = request()->route()?->getName() ?: 'home';

        return str_starts_with($name, 'en.') ? substr($name, 3) : $name;
    }
}
