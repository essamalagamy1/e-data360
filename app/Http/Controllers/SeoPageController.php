<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Project;
use App\Models\Testimonial;
use App\Support\ClientSectors;
use App\Support\ProjectCards;

/**
 * One page per service (/services/power-bi-dashboards) and per sector (/sectors/healthcare),
 * so each has its own address, title and text for Google. The copy lives in lang/{ar,en}/seo.php;
 * which projects and reviews show comes from the Arabic file (same for both languages).
 */
class SeoPageController extends Controller
{
    public function service(string $page)
    {
        $data = trans('seo.services', [], 'ar');
        abort_unless(isset($data[$page]), 404);

        $meta = $data[$page];
        $copy = trans('seo.services.'.$page);

        $q = Project::where('status', 'published')->whereNotNull('main_image')
            ->with(['types', 'projectImages' => fn ($q) => $q->orderBy('order')]);
        if (! empty($meta['projects'])) {
            $q->whereIn('slug', $meta['projects']);
        } elseif (! empty($meta['types'])) {
            $q->whereHas('types', fn ($t) => $t->whereIn('slug', $meta['types']));
        } else {
            $q->whereRaw('1 = 0');
        }
        $projects = $q->orderByDesc('is_featured')->latest('id')->take(6)->get()->map(fn ($p) => ProjectCards::card($p));

        return view('pages.service-page', [
            'key' => $page,
            'copy' => $copy,
            'projects' => $projects,
            'others' => collect(trans('seo.services'))->except($page),
            'companySettings' => CompanySetting::first(),
        ]);
    }

    public function sector(string $sector)
    {
        $data = trans('seo.sectors', [], 'ar');
        abort_unless(isset($data[$sector]), 404);

        $meta = $data[$sector];
        $copy = trans('seo.sectors.'.$sector);

        $order = array_flip($meta['projects']);
        $projects = Project::where('status', 'published')->whereNotNull('main_image')
            ->whereIn('slug', $meta['projects'])
            ->with(['types', 'projectImages' => fn ($q) => $q->orderBy('order')])
            ->get()
            ->sortBy(fn ($p) => $order[$p->slug] ?? 99)
            ->values()
            ->map(fn ($p) => ProjectCards::card($p));

        $quotes = [];
        try {
            $want = (array) $meta['voice'];
            $quotes = collect(ClientSectors::reviews(Testimonial::where('is_active', true)->latest('id')->get()))
                ->filter(fn ($r) => in_array($r['sector'], $want, true) && mb_strlen($r['text']) > 70)
                ->take(3)->values()->all();
        } catch (\Throwable $e) {
            report($e);
        }

        return view('pages.sector-page', [
            'key' => $sector,
            'copy' => $copy,
            'projects' => $projects,
            'quotes' => $quotes,
            'others' => collect(trans('seo.sectors'))->except($sector),
            'companySettings' => CompanySetting::first(),
        ]);
    }
}
