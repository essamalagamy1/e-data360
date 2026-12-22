<?php

namespace App\Support;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Published projects as plain arrays for the 3D gallery and its detail overlay. */
class ProjectCards
{
    public static function all(): array
    {
        $cards = Project::where('status', 'published')
            ->with(['types', 'projectImages' => fn ($q) => $q->orderBy('order')])
            ->orderByDesc('is_featured')->latest('id')
            ->get()
            ->filter(fn (Project $p) => $p->main_image)
            ->map(fn (Project $p) => self::card($p))
            ->values();

        // Dashboards open the gallery; the websites and systems follow as one group (Tawhub leads it).
        [$web, $rest] = $cards->partition(fn ($c) => in_array('web-sites', array_column($c['types'], 'slug'), true));

        return $rest->take(8)->concat($web)->concat($rest->skip(8))->values()->all();
    }

    public static function card(Project $p): array
    {
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags(str_replace(['</p>', '<br>', '<br/>', '</li>'], ' ', (string) $p->description))));

        return [
            'id' => $p->id,
            'slug' => $p->slug,
            'title' => trim($p->title),
            'url' => route('projects.show', $p),
            'img' => Thumb::url($p->main_image, 640),
            'big' => Thumb::url($p->main_image, 1400),
            'full' => Storage::url($p->main_image),
            'gallery' => $p->projectImages->map(fn ($i) => [
                'src' => Thumb::url($i->image_path, 1400),
                'caption' => $i->caption,
            ])->values()->all(),
            'types' => $p->types->map(fn ($t) => ['slug' => Str::slug($t->slug ?: $t->name_en), 'name' => $t->name])->values()->all(),
            'short' => trim((string) $p->short_description),
            'body' => Str::limit($plain, 900),
            'powerbi' => $p->powerbi_url ?: null,
            'site' => $p->url ?: null,
            'video' => $p->video_url ? (Str::startsWith($p->video_url, 'http') ? $p->video_url : Storage::url($p->video_url)) : null,
        ];
    }
}
