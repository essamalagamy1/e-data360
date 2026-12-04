@php
    use App\Support\ProjectCards;
    use App\Support\Thumb;

    $all = collect(ProjectCards::all());
    $at = $all->search(fn ($p) => $p['id'] === $project->id);
    $prev = $at !== false && $at > 0 ? $all[$at - 1] : null;
    $next = $at !== false ? ($all[$at + 1] ?? null) : null;

    $mySlugs = collect(ProjectCards::card($project->loadMissing('projectImages'))['types'])->pluck('slug');
    $related = $all->filter(fn ($p) => $p['id'] !== $project->id && collect($p['types'])->pluck('slug')->intersect($mySlugs)->isNotEmpty())->take(3)->values();
    if ($related->count() < 3) $related = $related->concat($all->filter(fn ($p) => $p['id'] !== $project->id)->whereNotIn('id', $related->pluck('id'))->take(3 - $related->count()))->values();

    $main = $project->main_image ?: $project->featured_image;
    $shots = collect($main ? [$main] : [])->concat($project->projectImages->sortBy('order')->pluck('image_path'))->unique()->values();
    $wa = preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '966553970641');
    $t = 'site.pages.project.';
@endphp
<x-layouts.e360 :seo="$project" page="project" :company-settings="$companySettings">

    <article class="x-pd">
        <header class="x-wrap x-pd__head">
            <a class="x-pd__back" href="{{ route('portfolio') }}"><span aria-hidden="true">←</span> {{ __($t.'back') }}</a>
            @if($project->types->count())
                <ul class="x-pd__tags">@foreach($project->types as $type)<li>{{ $type->name }}</li>@endforeach</ul>
            @endif
            <h1>{{ $project->title }}</h1>
            @if($project->short_description)<p class="x-pd__lead">{{ $project->short_description }}</p>@endif
        </header>

        {{-- The dashboard itself, big. A live Power BI report loads only when asked, so the page stays light. --}}
        <div class="x-wrap">
            <figure class="x-pd__screen" @if($project->powerbi_url) data-live="{{ $project->powerbi_url }}" @endif>
                <div class="x-pd__bar" aria-hidden="true"><i></i><i></i><i></i><span>{{ $project->title }}</span></div>
                <div class="x-pd__view">
                    @if($main)
                        <img src="{{ Thumb::url($main, 1400) }}" alt="{{ $project->title }}" fetchpriority="high">
                    @endif
                    @if($project->powerbi_url)
                        <button type="button" class="x-pd__play" data-live-start>
                            <span class="x-pd__play-dot" aria-hidden="true"></span>{{ __($t.'live') }}
                        </button>
                    @endif
                </div>
            </figure>
            @if($project->powerbi_url)<p class="x-pd__live-note">{{ __($t.'live_note') }}</p>@endif
        </div>

        @if($shots->count() > 1)
            <section class="x-wrap x-pd__shots" aria-labelledby="shots-title">
                <h2 id="shots-title">{{ __($t.'shots') }}</h2>
                <ol class="x-pd__strip">
                    @foreach($shots as $i => $s)
                        <li><button type="button" data-zoom="{{ Storage::url($s) }}" aria-label="{{ __($t.'zoom') }} {{ $i + 1 }}">
                            <img src="{{ Thumb::url($s, 640) }}" alt="" loading="lazy">
                        </button></li>
                    @endforeach
                </ol>
            </section>
        @endif

        <div class="x-wrap x-pd__body">
            <div class="x-pd__text">
                <h2>{{ __($t.'about') }}</h2>
                <div class="x-prose">{!! $project->description !!}</div>

                @if($project->video_url)
                    <h2>{{ __($t.'video') }}</h2>
                    <video class="x-pd__video" controls preload="none" @if($main) poster="{{ Thumb::url($main, 1400) }}" @endif>
                        <source src="{{ Storage::url($project->video_url) }}" type="video/mp4">
                    </video>
                @endif
            </div>

            <aside class="x-pd__side">
                <div class="x-pd__ask">
                    <h2>{{ __($t.'want') }}</h2>
                    <p>{{ __($t.'want_lead') }}</p>
                    <a class="x-btn x-btn--solid" href="https://wa.me/{{ $wa }}?text={{ urlencode(__($t.'wa_text').$project->title) }}" target="_blank" rel="noopener"><x-e360.icon name="whatsapp" /> {{ __($t.'want_wa') }}</a>
                    <a class="x-btn x-btn--ghost" href="{{ route('request-design.create') }}">{{ __('site.cta.form') }}</a>
                    @if($project->url)
                        <a class="x-link-btn" href="{{ $project->url }}" target="_blank" rel="noopener">{{ __($t.'open') }} ↗</a>
                    @endif
                </div>
                <x-e360.notice />
            </aside>
        </div>

        @if($prev || $next)
            <nav class="x-wrap x-pd__nav" aria-label="{{ __($t.'more') }}">
                @if($prev)<a href="{{ $prev['url'] }}" class="x-pd__step"><img src="{{ $prev['img'] }}" alt="" loading="lazy"><span><small>{{ __($t.'prev') }}</small>{{ $prev['title'] }}</span></a>@else<span></span>@endif
                @if($next)<a href="{{ $next['url'] }}" class="x-pd__step x-pd__step--next"><span><small>{{ __($t.'next') }}</small>{{ $next['title'] }}</span><img src="{{ $next['img'] }}" alt="" loading="lazy"></a>@endif
            </nav>
        @endif
    </article>

    @if($related->count())
        <section class="x-section x-pd__more" aria-labelledby="more-title">
            <div class="x-wrap">
                <header class="x-head"><h2 id="more-title">{{ __($t.'more') }}</h2></header>
                <div class="x-tiles">
                    @foreach($related as $r)
                        <a class="x-tile" href="{{ $r['url'] }}">
                            <span class="x-tile__img"><img src="{{ $r['img'] }}" alt="" loading="lazy"></span>
                            <span class="x-tile__meta">{{ collect($r['types'])->pluck('name')->first() }}</span>
                            <span class="x-tile__t">{{ $r['title'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <dialog class="x-zoom" data-zoom-box aria-label="{{ __($t.'zoom') }}">
        <img alt="">
        <button type="button" class="x-icon-btn x-zoom__close" data-zoom-close aria-label="{{ __($t.'close') }}"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </dialog>

    <x-e360.cta />
</x-layouts.e360>
