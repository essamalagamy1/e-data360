<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Project;
use App\Models\Service;
use App\Support\Locale;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate main sitemap index
     */
    public function index()
    {
        $sitemaps = [
            ['loc' => route('sitemap.pages'), 'lastmod' => now()->startOfDay()->toAtomString()],
            ['loc' => route('sitemap.services'), 'lastmod' => now()->startOfDay()->toAtomString()],
            ['loc' => route('sitemap.projects'), 'lastmod' => Project::where('status', 'published')->latest('updated_at')->first()?->updated_at?->toAtomString() ?: now()->toAtomString()],
            ['loc' => route('sitemap.articles'), 'lastmod' => Article::published()->latest('updated_at')->first()?->updated_at?->toAtomString() ?: now()->toAtomString()],
        ];

        return response()->view('sitemap.index', compact('sitemaps'))
            ->header('Content-Type', 'text/xml');
    }

    /**
     * Pages that exist in both languages: each listed in Arabic and English, with their hreflang twins.
     */
    public function pages()
    {
        $routes = [
            ['home', '1.0', 'weekly'], ['services', '0.9', 'weekly'], ['portfolio', '0.9', 'weekly'],
            ['about', '0.7', 'monthly'], ['testimonials.index', '0.7', 'weekly'], ['request-design.create', '0.8', 'monthly'],
            ['contact', '0.6', 'monthly'], ['articles', '0.7', 'weekly'], ['careers.create', '0.4', 'monthly'],
        ];
        $pages = collect($routes)->flatMap(fn ($r) => $this->both(route($r[0]), $r[1], $r[2]))
            ->merge([
                ['loc' => route('privacy'), 'changefreq' => 'yearly', 'priority' => '0.2'],
                ['loc' => route('terms'), 'changefreq' => 'yearly', 'priority' => '0.2'],
            ]);

        return $this->xml($pages);
    }

    /**
     * One page per service and per sector, in both languages.
     */
    public function services()
    {
        $pages = collect(array_keys(trans('seo.services', [], 'ar')))
            ->flatMap(fn ($k) => $this->both(route('services.show', $k), '0.9', 'monthly'))
            ->merge(collect(array_keys(trans('seo.sectors', [], 'ar')))
                ->flatMap(fn ($k) => $this->both(route('sectors.show', $k), '0.8', 'monthly')));

        return $this->xml($pages);
    }

    /**
     * Published articles (Arabic only: their text has no English version yet).
     */
    public function articles()
    {
        $pages = Article::published()
            ->latest('published_at')
            ->get()
            ->map(fn ($article) => [
                'loc' => route('articles.show', $article),
                'lastmod' => ($article->updated_at ?? $article->published_at)?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ]);

        return $this->xml($pages);
    }

    /** An Arabic address and its /en twin, each pointing at the other. */
    private function both(string $arUrl, string $priority, string $freq): array
    {
        $root = rtrim(config('app.url', url('/')), '/');
        $ar = rtrim($arUrl, '/');
        $path = substr($ar, strlen($root)) ?: '/';
        $en = $root.Locale::toEn($path);
        $alt = ['ar' => $ar ?: $root, 'en' => $en, 'x-default' => $ar ?: $root];

        return [
            ['loc' => $alt['ar'], 'priority' => $priority, 'changefreq' => $freq, 'alternates' => $alt],
            ['loc' => $en, 'priority' => $priority, 'changefreq' => $freq, 'alternates' => $alt],
        ];
    }

    private function xml($pages)
    {
        return response()->view('sitemap.pages', ['pages' => collect($pages)->values()])
            ->header('Content-Type', 'text/xml; charset=UTF-8');
    }

    /**
     * Generate projects sitemap
     */
    public function projects()
    {
        $projects = Project::where('status', 'published')
            ->latest('updated_at')
            ->get()
            ->map(function ($project) {
                return [
                    'loc' => route('projects.show', $project),
                    'lastmod' => $project->updated_at->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                    'images' => $this->getProjectImages($project),
                ];
            });

        return response()->view('sitemap.projects', compact('projects'))
            ->header('Content-Type', 'text/xml');
    }

    /**
     * Get project images for image sitemap
     */
    private function getProjectImages($project)
    {
        $images = [];

        if ($project->main_image) {
            $images[] = [
                'loc' => asset('storage/' . $project->main_image),
                'title' => $project->title,
                'caption' => $project->short_description,
            ];
        }

        if ($project->relationLoaded('projectImages') || method_exists($project, 'projectImages')) {
            foreach ($project->projectImages as $image) {
                $images[] = [
                    'loc' => asset('storage/' . $image->image_path),
                    'title' => $image->caption ?? $project->title,
                    'caption' => $image->caption,
                ];
            }
        }

        return $images;
    }
}
