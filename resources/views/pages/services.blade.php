@php
    // Which animation each service plays, its colour, and which project types show "our work in it".
    $demoFor = [
        'power-bi-dashboards' => 'powerbi',
        'lohat-thkm-excel' => 'excel',
        'business-intelligence-as-a-service' => 'kpi',
        'tsmym-moakaa-obramg-mkhss-lahtyagatk' => 'web',
        'arod-tkdymy-otkaryr-powerpoint-ahtrafy' => 'deck',
        'kors-power-bi' => 'course',
    ];
    // Power BI first, then Excel, then the rest
    $rank = ['powerbi' => 0, 'excel' => 1, 'kpi' => 2, 'web' => 3, 'deck' => 4, 'course' => 5];
    $services = $services->sortBy(fn ($s) => $rank[$demoFor[$s->slug] ?? ''] ?? 9)->values();

    // the official identity colours, one per service
    $color = ['powerbi' => '#BFFA65', 'excel' => '#72B00B', 'kpi' => '#00C2C6', 'web' => '#00D3B5', 'deck' => '#82F67D', 'course' => '#1E6FD9'];
    $types = [
        'powerbi' => ['dashbord-power-bi'], 'excel' => ['dashbord-excel', 'excel-made'], 'kpi' => ['dashbord-power-bi'],
        'web' => ['web-sites'], 'deck' => ['powerpoint'], 'course' => ['dorat-tdryby'],
    ];
    $cards = collect(\App\Support\ProjectCards::all());
    $workFor = fn ($key) => $cards->filter(fn ($p) => collect($p['types'])->pluck('slug')->intersect($types[$key] ?? [])->isNotEmpty())->take(3)->values();
    $name = function ($s) { $t = __('site.services.items.'.$s->slug); return is_array($t) ? $t['name'] : $s->title; };
    $show = __('site.services.show');
    // each service also has its own page (/services/power-bi-dashboards …) for search
    $pageFor = collect(trans('seo.services', [], 'ar'))->mapWithKeys(fn ($v, $k) => [$v['db'] => $k]);
    $wa = preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '966553970641');
@endphp
<x-layouts.e360 :seo="$seo" page="services" :company-settings="$companySettings">

    <section class="x-wrap x-about-hero x-svc-hero">
        <div>
            <p class="x-hero__kicker">{{ __('site.nav.services') }}</p>
            <h1>{{ __('site.services.heading') }}</h1>
        </div>
        <p>{{ __('site.services.page_lead') }}</p>
    </section>

    {{-- The showcase: one service at a time. Its animation rolls in on a colour stroke, its name sits beside it,
         the card at the side says what you get (or shows our work in it), and the strip below picks the next one. --}}
    <section class="x-menu-show" data-showcase aria-roledescription="carousel" aria-label="{{ __('site.nav.services') }}">
        <div class="x-wrap x-menu-show__frame">
            <ol class="x-menu-show__dots" aria-hidden="true">
                @foreach($services as $i => $s)<li data-sc-dot="{{ $i }}"></li>@endforeach
            </ol>

            <div class="x-menu-show__visual" aria-hidden="true">
                <svg class="x-menu-show__stroke" viewBox="0 0 600 400" preserveAspectRatio="none"><path data-sc-stroke d=""/></svg>
                <div class="x-menu-show__next" data-sc-next></div>
                <div class="x-menu-show__screen" data-sc-screen>
                    <div class="x-menu-show__demo" data-sc-demo></div>
                    <div class="x-scenes__player"><span class="x-scenes__play"></span><i data-sc-time><em></em></i></div>
                </div>
            </div>

            <div class="x-menu-show__copy">
                @foreach($services as $i => $s)
                    @php $k = $demoFor[$s->slug] ?? 'powerbi'; [$l1, $l2] = $show[$k] ?? [$name($s), '']; @endphp
                    <div class="x-menu-show__title" data-sc-title="{{ $i }}" @if($i) hidden @endif>
                        <p class="x-menu-show__eyebrow">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} · {{ $name($s) }}</p>
                        <h2><span>{{ $l1 }}</span><b>{{ $l2 }}</b></h2>
                        <div class="x-menu-show__acts">
                            <button type="button" class="x-menu-show__act" data-sc-replay><span class="x-menu-show__ico">▶</span>{{ __('site.services.replay') }}</button>
                            <a class="x-menu-show__act" href="{{ route('request-design.create') }}"><span class="x-menu-show__ico">↗</span>{{ __('site.services.order') }}</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="x-menu-show__cards">
                @foreach($services as $i => $s)
                    @php
                        $k = $demoFor[$s->slug] ?? 'powerbi';
                        $t = __('site.services.items.'.$s->slug); $hasT = is_array($t);
                        $points = $hasT ? $t['points'] : ($s->features ? $s->features->take(3)->pluck('feature_text')->all() : []);
                        $work = $workFor($k);
                    @endphp
                    <article class="x-menu-card" data-sc-card="{{ $i }}" data-demo="{{ $k }}" style="--sc: {{ $color[$k] ?? 'var(--accent)' }}" @if($i) hidden @endif>
                        <div class="x-menu-card__tabs" role="tablist">
                            <button type="button" role="tab" aria-selected="true" data-sc-tab="0">{{ __('site.services.tab_overview') }}</button>
                            <button type="button" role="tab" aria-selected="false" data-sc-tab="1">{{ __('site.services.tab_work') }}</button>
                        </div>
                        <div class="x-menu-card__pane" data-sc-pane="0">
                            <div class="x-menu-card__badge"><b>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</b></div>
                            <h3>{{ $name($s) }}</h3>
                            <p>{{ $hasT ? $t['line'] : $s->short_description }}</p>
                            @if(count($points))
                                <p class="x-menu-card__sub">{{ __('site.services.what_you_get') }}</p>
                                <ul>@foreach($points as $pt)<li>{{ $pt }}</li>@endforeach</ul>
                            @endif
                            @if(isset($pageFor[$s->slug]))
                                <a class="x-svc-more" href="{{ route('services.show', $pageFor[$s->slug]) }}">{{ __('seo.ui.details') }}</a>
                            @endif
                        </div>
                        <div class="x-menu-card__pane" data-sc-pane="1" hidden>
                            @forelse($work as $w)
                                <a class="x-menu-card__work" href="{{ $w['url'] }}"><img src="{{ $w['img'] }}" alt="" loading="lazy"><span>{{ $w['title'] }}</span></a>
                            @empty
                                <p>{{ __('site.services.no_work') }}</p>
                            @endforelse
                            <a class="x-menu-card__more" href="{{ route('portfolio') }}">{{ __('site.services.all_work') }}</a>
                        </div>
                        <div class="x-menu-card__foot">
                            <a class="x-btn x-btn--solid" href="https://wa.me/{{ $wa }}?text={{ urlencode(__('site.cta.wa_text').' — '.$name($s)) }}" target="_blank" rel="noopener"><x-e360.icon name="whatsapp" /> {{ __('site.services.order') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="x-menu-show__strip">
                <button type="button" class="x-menu-show__arrow" data-sc-prev aria-label="{{ __('site.services.prev') }}">‹</button>
                <ol class="x-menu-show__thumbs" role="tablist" aria-label="{{ __('site.services.pick') }}">
                    @foreach($services as $i => $s)
                        @php $k = $demoFor[$s->slug] ?? 'powerbi'; @endphp
                        <li><button type="button" role="tab" data-sc-go="{{ $i }}" aria-selected="{{ $i ? 'false' : 'true' }}" style="--sc: {{ $color[$k] ?? 'var(--accent)' }}">
                            <span class="x-menu-show__thumb" data-sc-thumb="{{ $k }}"></span>
                            <span class="x-menu-show__tname">{{ $name($s) }}</span>
                        </button></li>
                    @endforeach
                </ol>
                <button type="button" class="x-menu-show__arrow" data-sc-next-btn aria-label="{{ __('site.services.next') }}">›</button>
            </div>
        </div>
    </section>

    <section class="x-section" aria-labelledby="steps-title">
        <div class="x-wrap">
            <header class="x-head"><h2 id="steps-title">{{ __('site.about.steps_title') }}</h2></header>
            <ol class="x-steps">
                @foreach(__('site.about.steps') as $s)
                    <li class="x-step"><i aria-hidden="true"></i><h3>{{ $s['t'] }}</h3><p>{{ $s['d'] }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="x-section x-sp-more" aria-label="{{ __('seo.ui.sectors') }}">
        <div class="x-wrap">
            <h2>{{ __('seo.ui.by_service') }}</h2>
            <p class="x-sp__links">@foreach(__('seo.services') as $k => $o)<a class="x-chip" href="{{ route('services.show', $k) }}">{{ $o['name'] }}</a>@endforeach</p>
            <h2>{{ __('seo.ui.by_sector') }}</h2>
            <p class="x-sp__links">@foreach(__('seo.sectors') as $k => $o)<a class="x-chip" href="{{ route('sectors.show', $k) }}">{{ $o['name'] }}</a>@endforeach</p>
        </div>
    </section>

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
                <a class="x-btn x-btn--solid x-btn--lg" href="https://wa.me/{{ $wa }}?text={{ urlencode(__('site.cta.wa_text')) }}" target="_blank" rel="noopener"><x-e360.icon name="whatsapp" /> {{ __('site.cta.whatsapp') }}</a>
                <a class="x-btn x-btn--ghost x-btn--lg" href="{{ route('request-design.create') }}">{{ __('site.cta.form') }}</a>
            </div>
        </div>
    </section>
</x-layouts.e360>
