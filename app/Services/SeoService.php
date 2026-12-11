<?php

namespace App\Services;

use App\Models\Article;
use App\Models\CompanySetting;
use App\Models\Project;
use App\Models\SeoSetting;
use App\Models\SocialLink;
use App\Support\Locale;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * What a page tells search engines: title, description, share picture, language twins, and the
 * Schema.org graph. Text comes from lang/{ar,en}/seo.php; an Arabic page's title/description edited
 * in the admin (seo_settings) wins over the file.
 *
 * Rules kept here on purpose: no prices, no delivery-time promises, no invented addresses or branches.
 */
class SeoService
{
    public const BRAND = 'E-Data 360';

    /** route name → seo_settings.page used by the admin */
    private const DB_PAGE = [
        'request-design.create' => 'request_design',
        'testimonials.index' => 'testimonials',
        'careers.create' => 'careers',
    ];

    /**
     * @param  mixed  $source  null, a SeoSetting, a Project, an Article, or an array
     *                         [title, description, image, type, crumbs, schema, robots]
     */
    public function meta(string $page, mixed $source = null): array
    {
        $locale = app()->getLocale();
        $root = rtrim(config('app.url', url('/')), '/');
        $alt = Locale::alternates();
        $hasEn = Locale::hasEnglish();

        $copy = trans('seo.pages.'.$page);
        $copy = is_array($copy) ? $copy : [];
        $row = null;
        if ($locale === 'ar') {
            $row = $source instanceof SeoSetting ? $source : SeoSetting::forPage(self::DB_PAGE[$page] ?? $page);
        }

        $m = [
            'title' => $row?->meta_title ?: ($copy['t'] ?? self::BRAND.' | '.__('site.brand_tag')),
            'description' => $row?->meta_description ?: ($copy['d'] ?? trans('seo.pages.home.d')),
            'image' => $row?->og_image ? Storage::url($row->og_image) : "/brand/og/og-{$locale}.jpg",
            'image_alt' => self::BRAND,
            'type' => 'website',
            'robots' => 'index,follow,max-image-preview:large',
            'crumbs' => null,
            'schema' => [],
            'gsc' => null,
        ];

        if ($source instanceof Project) {
            $m['title'] = Str::limit(trim($source->title), 70, '…').' | '.trans('seo.project_suffix');
            $m['description'] = $this->plain($source->short_description ?: $source->description, 158);
            $m['image'] = $source->main_image ? Storage::url($source->main_image) : $m['image'];
            $m['image_alt'] = trim($source->title);
            $m['crumbs'] = [[trans('seo.ui.home'), route('home')], [__('site.nav.work'), route('portfolio')], [trim($source->title), url()->current()]];
            $m['schema'][] = [
                '@type' => 'CreativeWork',
                '@id' => $alt['ar'].'#work',
                'name' => trim($source->title),
                'description' => $m['description'],
                'image' => $this->abs($m['image'], $root),
                'url' => $alt['ar'],
                'inLanguage' => 'ar',
                'creator' => ['@id' => $root.'/#organization'],
                'dateModified' => $source->updated_at?->toAtomString(),
            ];
        } elseif ($source instanceof Article) {
            $head = $source->meta_title ?: $source->title;
            $m['title'] = Str::limit($head, 75, '…').(mb_strlen($head) < 45 ? ' | '.trans('seo.article_suffix') : '');
            $m['description'] = $this->plain($source->meta_description ?: $source->excerpt ?: $source->content, 158);
            $m['image'] = $source->featured_image ? Storage::url($source->featured_image) : $m['image'];
            $m['image_alt'] = $source->title;
            $m['type'] = 'article';
            $m['crumbs'] = [[trans('seo.ui.home'), route('home')], [__('site.nav.blog'), route('articles')], [$source->title, url()->current()]];
            $m['schema'][] = [
                '@type' => 'BlogPosting',
                '@id' => $alt['ar'].'#article',
                'headline' => Str::limit($source->title, 110, ''),
                'description' => $m['description'],
                'image' => $this->abs($m['image'], $root),
                'url' => $alt['ar'],
                'mainEntityOfPage' => $alt['ar'],
                'inLanguage' => 'ar',
                'datePublished' => $source->published_at?->toAtomString(),
                'dateModified' => ($source->updated_at ?? $source->published_at)?->toAtomString(),
                'author' => ['@type' => 'Organization', 'name' => self::BRAND, 'url' => $root],
                'publisher' => ['@id' => $root.'/#organization'],
            ];
        } elseif (is_array($source)) {
            foreach (['title', 'description', 'type', 'crumbs', 'robots'] as $k) {
                if (! empty($source[$k])) {
                    $m[$k] = $source[$k];
                }
            }
            if (! empty($source['image'])) {
                $m['image'] = $source['image'];
            }
            $m['schema'] = array_merge($m['schema'], $source['schema'] ?? []);
        }

        // English copies of pages whose text is Arabic only stay out of Google
        if ($locale === 'en' && ! $hasEn) {
            $m['robots'] = 'noindex,follow';
        }

        // paginated lists keep their page number in the canonical address
        $pageNo = (int) request()->query('page', 1);
        $canon = $locale === 'en' ? $alt['en'] : $alt['ar'];
        $m['canonical'] = $canon.($pageNo > 1 ? '?page='.$pageNo : '');
        $m['alternates'] = $hasEn
            ? ['ar' => $alt['ar'], 'en' => $alt['en'], 'x-default' => $alt['ar']]
            : ['ar' => $alt['ar'], 'x-default' => $alt['ar']];
        if ($pageNo > 1) {
            $m['alternates'] = array_map(fn ($u) => $u.'?page='.$pageNo, $m['alternates']);
        }

        $m['image'] = $this->abs($m['image'], $root);
        $m['description'] = $this->plain($m['description'], 300);
        $m['locale'] = $locale;
        $m['og_locale'] = $locale === 'en' ? 'en_US' : 'ar_SA';
        $m['gsc'] = $this->gscCode();
        $m['graph'] = $this->graph($page, $m, $root);

        return $m;
    }

    /** Google Search Console verification (the code pasted in the admin's SEO row for "home"). */
    private function gscCode(): ?string
    {
        $code = trim((string) SeoSetting::where('page', 'home')->value('gsc_verification_code'));
        if ($code === '' || str_contains($code, 'code-here')) {
            return null;
        }
        if (preg_match('/content="([^"]+)"/', $code, $mm)) {
            return $mm[1];
        }

        return $code;
    }

    private function graph(string $page, array $m, string $root): array
    {
        $company = CompanySetting::first();
        $sameAs = SocialLink::where('is_active', true)->pluck('url')
            ->filter(fn ($u) => is_string($u) && str_starts_with($u, 'http') && ! str_contains($u, 'wa.me') && ! str_contains($u, 'whatsapp'))
            ->values()->all();

        $org = array_filter([
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => $root.'/#organization',
            'name' => self::BRAND,
            'alternateName' => ['E-Data360', 'إي داتا 360', 'EDATA 360'],
            'url' => $root,
            'logo' => ['@type' => 'ImageObject', 'url' => $root.'/brand/icons/icon-512.png', 'width' => 512, 'height' => 512],
            'image' => $root.'/brand/og/og-ar.jpg',
            'description' => trans('seo.pages.home.d', [], 'ar'),
            'email' => $company?->main_email ?: 'work@e-data360.com',
            'telephone' => $company?->phone_primary ?: '+966553970641',
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => $company?->city_primary ?: 'الرياض', 'addressCountry' => 'SA'],
            'areaServed' => [
                ['@type' => 'Country', 'name' => 'Saudi Arabia'],
                ['@type' => 'Country', 'name' => 'United Arab Emirates'],
                ['@type' => 'Place', 'name' => 'GCC'],
            ],
            'knowsAbout' => ['Power BI', 'Microsoft Excel', 'Data analysis', 'Dashboard design', 'KPI', 'Data cleaning', 'PowerPoint', 'Business intelligence'],
            'knowsLanguage' => ['ar', 'en'],
            'sameAs' => $sameAs ?: null,
        ]);

        $site = [
            '@type' => 'WebSite',
            '@id' => $root.'/#website',
            'url' => $root,
            'name' => self::BRAND,
            'inLanguage' => ['ar', 'en'],
            'publisher' => ['@id' => $root.'/#organization'],
        ];

        $webPage = [
            '@type' => 'WebPage',
            '@id' => $m['canonical'].'#webpage',
            'url' => $m['canonical'],
            'name' => $m['title'],
            'description' => $m['description'],
            'inLanguage' => $m['locale'],
            'isPartOf' => ['@id' => $root.'/#website'],
            'about' => ['@id' => $root.'/#organization'],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $m['image']],
        ];

        $graph = [$org, $site, $webPage];

        $crumbs = $m['crumbs'];
        if (! $crumbs && $page !== 'home') {
            $crumbs = [[trans('seo.ui.home'), route('home')], [Str::before($m['title'], ' | '), $m['canonical']]];
        }
        if ($crumbs) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $m['canonical'].'#breadcrumb',
                'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $c[0],
                    'item' => $c[1],
                ])->all(),
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => array_merge($graph, $m['schema'])];
    }

    private function plain(?string $html, int $max): string
    {
        $t = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '</li>', '</h2>', '</h3>'], ' ', (string) $html)))));

        return Str::limit($t, $max, '…');
    }

    private function abs(string $url, string $root): string
    {
        return str_starts_with($url, 'http') ? $url : $root.'/'.ltrim($url, '/');
    }
}
