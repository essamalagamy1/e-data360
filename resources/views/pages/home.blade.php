@php
    $locale = app()->getLocale();
    $reviewsCount = $testimonials->count();
    $statBy = fn ($label) => optional($stats->first(fn ($s) => str_contains($s->label, $label)))->number;
@endphp
<x-layouts.e360 :seo="$seo" page="home" :companySettings="$companySettings">

    {{-- ============ HERO: the dashboard's pieces float apart in 3D and snap together in two seconds ============ --}}
    <section class="x-hero" data-hero aria-labelledby="hero-title">
        <div class="x-hero__backdrop" aria-hidden="true">
            {{-- The name, drawn as a faint outline behind everything. It traces itself in, then a light runs along it. --}}
            <svg class="x-hero__name" viewBox="0 0 1600 330" preserveAspectRatio="xMidYMid meet" data-hero-name>
                <defs>
                    <linearGradient id="x-name-grad" x1="0" y1="0" x2="1600" y2="0" gradientUnits="userSpaceOnUse" spreadMethod="reflect">
                        <stop offset="0" stop-color="#72B00B"/>
                        <stop offset=".22" stop-color="#BFFA65"/>
                        <stop offset=".42" stop-color="#82F67D"/>
                        <stop offset=".62" stop-color="#00D3B5"/>
                        <stop offset=".82" stop-color="#00C2C6"/>
                        <stop offset="1" stop-color="#72B00B"/>
                        <animateTransform attributeName="gradientTransform" type="translate" from="0 0" to="1600 0" dur="14s" repeatCount="indefinite"/>
                    </linearGradient>
                    <linearGradient id="x-name-fade" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#fff"/>
                        <stop offset="1" stop-color="#fff" stop-opacity=".15"/>
                    </linearGradient>
                    <mask id="x-name-mask"><rect width="1600" height="330" fill="url(#x-name-fade)"/></mask>
                </defs>
                <g mask="url(#x-name-mask)">
                    <text class="x-hero__name-fill" x="800" y="262" text-anchor="middle" textLength="1520" lengthAdjust="spacingAndGlyphs">E-Data 360</text>
                    <text class="x-hero__name-line" x="800" y="262" text-anchor="middle" textLength="1520" lengthAdjust="spacingAndGlyphs">E-Data 360</text>
                </g>
            </svg>
            <span class="x-hero__grid"></span>
        </div>

        <div class="x-wrap x-hero__inner">
            <div class="x-hero__copy">
                <p class="x-hero__kicker">{{ __('site.hero.kicker') }}</p>
                <h1 id="hero-title" class="x-hero__title">{{ __('site.hero.title') }}</h1>
                <p class="x-hero__lead">{{ __('site.hero.lead') }}</p>
                <div class="x-hero__actions">
                    <a class="x-btn x-btn--solid x-btn--lg" href="{{ route('request-design.create') }}">{{ __('site.hero.cta_primary') }}</a>
                    <a class="x-btn x-btn--ghost x-btn--lg" href="{{ route('portfolio') }}">{{ __('site.hero.cta_secondary') }}</a>
                </div>
                <dl class="x-proof">
                    <div><dt>{{ __('site.proof.clients') }}</dt><dd>+300</dd></div>
                    <div><dt>{{ __('site.proof.projects') }}</dt><dd>+480</dd></div>
                    <div><dt>{{ __('site.proof.rating') }}</dt><dd>5.0<span aria-hidden="true"> ★</span></dd></div>
                </dl>
            </div>

            <div class="x-hero__stage" data-stage>
                {{-- The glass dashboard. hero.js fills the charts; the donut slot is where the flying arcs land. --}}
                <div class="x-dash" data-dash aria-label="{{ __('site.dash.title') }}">
                    <div class="x-dash__head">
                        <div>
                            <p class="x-dash__title">{{ __('site.dash.title') }}</p>
                            <p class="x-dash__sub"><span class="x-live"></span>{{ __('site.dash.live') }}, {{ __('site.dash.subtitle') }}</p>
                        </div>
                        <div class="x-dash__tools">
                            <div class="x-swatches" role="group" aria-label="{{ __('site.dash.themes_label') }}">
                                @foreach(__('site.dash.themes') as $k => $label)
                                    <button type="button" class="x-swatch x-swatch--{{ $k }}" data-pal="{{ $k }}" aria-label="{{ $label }}" title="{{ $label }}" aria-pressed="{{ $k === 'brand' ? 'true' : 'false' }}"></button>
                                @endforeach
                            </div>
                            <div class="x-seg" role="tablist" aria-label="{{ __('site.dash.title') }}">
                                @foreach(__('site.dash.periods') as $k => $label)
                                    <button type="button" role="tab" data-period="{{ $k }}" @class(['is-on' => $k === 'month']) aria-selected="{{ $k === 'month' ? 'true' : 'false' }}">{{ $label }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="x-chips" data-dash-filters aria-live="polite"></div>
                    <div class="x-dash__kpis" data-kpis></div>
                    <div class="x-dash__body">
                        <figure class="x-panel x-panel--trend">
                            <figcaption>{{ __('site.dash.trend') }}</figcaption>
                            <div class="x-trend" data-trend></div>
                        </figure>
                        <figure class="x-panel x-panel--donut">
                            <figcaption>{{ __('site.dash.channels') }}</figcaption>
                            <div class="x-donut" data-donut-slot></div>
                            <ul class="x-legend" data-legend></ul>
                        </figure>
                        <figure class="x-panel x-panel--bars">
                            <figcaption>{{ __('site.dash.regions') }}</figcaption>
                            <div class="x-hbars" data-regions></div>
                        </figure>
                        <figure class="x-panel x-panel--cats">
                            <figcaption>{{ __('site.dash.categories') }}</figcaption>
                            <div class="x-cols" data-cats></div>
                        </figure>
                    </div>
                    {{-- the demo pointer: clicks around the dashboard by itself until a visitor's mouse comes in --}}
                    <svg class="x-cursor" data-cursor viewBox="0 0 24 24" aria-hidden="true"><path d="M4 2.5l15 9.2-6.6 1.5 3.9 7.3-2.9 1.5-3.9-7.4L4 19.6z"/></svg>
                </div>

                <div class="x-float x-float--a" data-float aria-hidden="true">
                    <span class="x-float__num" data-float-num>+18.4%</span>
                    <span class="x-float__lbl">{{ __('site.dash.growth') }}</span>
                </div>
                <div class="x-float x-float--b" data-float aria-hidden="true">
                    <span class="x-stars">★★★★★</span>
                    <span class="x-float__lbl">{{ $reviewsCount }} {{ __('site.proof.rating') }}</span>
                </div>
            </div>
        </div>

        <div class="x-hero__ctrl">
            <button type="button" class="x-link-btn" data-hero-replay>{{ __('site.hero.replay') }}</button>
            <button type="button" class="x-link-btn" data-hero-skip>{{ __('site.hero.skip') }}</button>
        </div>
    </section>

    {{-- ============ CLIENTS: three rows of the organisations we worked for (logo, or the name when we have no logo);
         the middle row runs the other way, hover pauses a row ============ --}}
    <section class="x-logos" aria-labelledby="logos-title">
        <div class="x-wrap">
            <h2 id="logos-title" class="x-logos__title">{{ __('site.logos.title', ['n' => \App\Support\ClientList::stripCount()]) }}</h2>
        </div>
        @foreach(\App\Support\ClientList::stripRows(app()->getLocale()) as $i => $row)
            <div class="x-logos__row {{ $i % 2 ? 'x-logos__row--back' : '' }}">
                <ul class="x-logos__track" style="--dur: {{ 34 + count($row) * 2.6 }}s">
                    @foreach([false, true] as $copy)
                        @foreach($row as $c)
                            @if($c['src'])
                                <li class="x-client" @if($copy) aria-hidden="true" @endif title="{{ $c['name'] }}" style="--w: {{ $c['w'] }}">
                                    <img src="{{ $c['src'] }}" alt="{{ $copy ? '' : $c['name'] }}" width="{{ $c['w'] }}" height="{{ $c['h'] }}" decoding="async" fetchpriority="low">
                                </li>
                            @else
                                <li class="x-client x-client--name" @if($copy) aria-hidden="true" @endif><span>{{ $c['name'] }}</span></li>
                            @endif
                        @endforeach
                    @endforeach
                </ul>
            </div>
        @endforeach
    </section>

    {{-- ============ WORK: our own sample projects, in the 3D ring (same as «حلقة» on /portfolio) ============ --}}
    <section class="x-section x-work" aria-labelledby="work-title">
        <div class="x-wrap">
            <header class="x-head x-head--row">
                <div>
                    <h2 id="work-title">{{ __('site.work.heading') }}</h2>
                    <p>{{ __('site.work.lead', ['count' => count($projects)]) }}</p>
                    <p class="x-notice"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.4 9.3-8 11-4.6-1.7-8-6-8-11V5z"/><path d="M8.5 12l2.4 2.4 4.6-4.8"/></svg><span>{{ __('site.work.notice') }}</span></p>
                </div>
                <a class="x-btn x-btn--ghost" href="{{ route('portfolio') }}">{{ __('site.work.all') }}</a>
            </header>
        </div>
        {{-- the same 3D ring as «حلقة» on /portfolio: turns on its own, drag it, press a card to open it --}}
        <div class="x-gallery x-gallery--teaser" data-gallery data-teaser data-mode="grid" data-start-mode="ring">
            <div class="x-gallery__scene">
                @foreach(array_slice($projects, 0, 18) as $p)
                    <a class="x-card" href="{{ $p['url'] }}">
                        <img src="{{ $p['img'] }}" alt="" loading="lazy">
                        <span class="x-card__t">{{ $p['title'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ CLIENTS + REVIEWS: the sector band (balls thrown up and falling back) and the review card ============ --}}
    @php $first = $reviews[0] ?? null; @endphp
    <section class="x-section x-voices" aria-labelledby="voices-title">
        <div class="x-wrap">
            <header class="x-head x-head--row">
                <div>
                    <h2 id="voices-title">{{ __('site.voices.heading') }}</h2>
                    <p>{{ __('site.voices.lead') }}</p>
                </div>
                <div class="x-head__actions">
                    <a class="x-btn x-btn--ghost" href="{{ route('testimonials.index') }}">{{ __('site.reviews.all') }}</a>
                    <a class="x-btn x-btn--solid" href="{{ route('testimonial.create') }}">{{ __('site.reviews.add') }}</a>
                </div>
            </header>
        </div>

        <div class="x-band" data-band>
            <div class="x-band__word" data-band-word aria-hidden="true"></div>
            <div class="x-band__meta" data-band-meta aria-live="polite"></div>
            <div class="x-band__balls" data-band-balls></div>
            <div class="x-band__chips" data-band-chips role="group" aria-label="{{ __('site.voices.sectors') }}"></div>
        </div>

        <div class="x-wrap">
            <article class="x-spot" data-spot aria-live="polite">
                @if($first)
                    <div class="x-spot__body">
                        <div class="x-spot__stars" aria-hidden="true">{{ str_repeat('★', max(1, min(5, $first['rating']))) }}</div>
                        <blockquote class="x-spot__q">{{ $first['text'] }}</blockquote>
                        <div class="x-spot__by"><span><strong>{{ $first['who'] }}</strong><small>{{ $first['role'] }}</small></span></div>
                    </div>
                @endif
            </article>
        </div>
    </section>

    {{-- ============ CTA ============ --}}
    <section class="x-section x-cta">
        <div class="x-wrap x-cta__box">
            <svg class="x-cta__ring" viewBox="0 0 200 200" aria-hidden="true">
                <circle cx="100" cy="100" r="80" pathLength="100" class="a"/>
                <circle cx="100" cy="100" r="80" pathLength="100" class="b"/>
                <circle cx="100" cy="100" r="80" pathLength="100" class="c"/>
            </svg>
            <div>
                <h2>{{ __('site.cta.title') }}</h2>
                <p>{{ __('site.cta.lead') }}</p>
            </div>
            <div class="x-cta__actions">
                <a class="x-btn x-btn--solid x-btn--lg" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '966553970641') }}?text={{ urlencode(__('site.cta.wa_text')) }}" target="_blank" rel="noopener"><x-e360.icon name="whatsapp" /> {{ __('site.cta.whatsapp') }}</a>
                <a class="x-btn x-btn--ghost x-btn--lg" href="{{ route('request-design.create') }}">{{ __('site.cta.form') }}</a>
            </div>
        </div>
    </section>

    <script type="application/json" id="e360-data">{!! json_encode([
        'locale' => $locale,
        'dash' => __('site.dash'),
        'projects' => $projects,
        'sectors' => array_map(fn ($s) => $s + ['label' => __('site.clients.sectors.'.$s['key'])], $sectors),
        'reviews' => $reviews,
        'clients' => \App\Support\ClientList::all(),
        'voices' => __('site.voices'),
        'portfolio' => __('site.portfolio'),
        'work' => ['open' => __('site.work.open'), 'drag' => __('site.work.drag')],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
</x-layouts.e360>
