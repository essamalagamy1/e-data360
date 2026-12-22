@php
    $locale = app()->getLocale();
    $types = collect($projects)->pluck('types')->flatten(1)->unique('slug')->values();
    $modes = __('site.portfolio.modes');
@endphp
<x-layouts.e360 :seo="$seo" page="portfolio" :company-settings="$companySettings">

    <section class="x-pf-hero">
        <div class="x-wrap">
            <h1>{{ $topic['title'] ?? __('site.portfolio.title') }}</h1>
            <p>{{ $topic['lead'] ?? __('site.portfolio.lead') }}</p>
            <x-e360.notice />

            <div class="x-pf-bar">
                <div class="x-pf-filters" data-filters role="group" aria-label="{{ __('site.portfolio.filter_all') }}">
                    @if($topic)<button type="button" data-filter="topic" aria-pressed="true">{{ $topic['name'] }}</button>@endif
                    <button type="button" data-filter="all" aria-pressed="{{ $selectedType || $topic ? 'false' : 'true' }}">{{ __('site.portfolio.filter_all') }}</button>
                    @foreach($types as $t)
                        <button type="button" data-filter="{{ $t['slug'] }}" aria-pressed="{{ $selectedType === $t['slug'] ? 'true' : 'false' }}">{{ $t['name'] }}</button>
                    @endforeach
                </div>
                <div class="x-pf-tools">
                    <span class="x-pf-count" data-count>{{ __('site.portfolio.count', ['count' => count($projects)]) }}</span>
                    <div class="x-seg" data-modes role="group">
                        @foreach($modes as $key => $label)
                            <button type="button" data-mode-btn="{{ $key }}" aria-pressed="{{ $key === 'grid' ? 'true' : 'false' }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- The menu-style showcase («عرض»): one project at a time. Filled by the script, hidden without it. --}}
    <x-e360.project-show :wa="preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '966553970641')" />

    <div class="x-pf-stage">
        {{-- Without JavaScript (and for search engines) this is a plain grid of links; the script keeps the grid and adds the ring and the showcase. --}}
        <div class="x-gallery" data-gallery data-mode="grid" data-start-mode="grid">
            <div class="x-gallery__scene">
                @foreach($topic ? collect($topic['slugs'])->map(fn ($s) => collect($projects)->firstWhere('slug', $s))->filter() : $projects as $p)
                    <a class="x-card" href="{{ $p['url'] }}">
                        <img src="{{ $p['img'] }}" alt="" loading="lazy">
                        <span class="x-card__t">{{ $p['title'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <p class="x-pf-empty" data-empty hidden>{{ __('site.portfolio.empty') }}</p>
    </div>

    <script type="application/json" id="e360-data">{!! json_encode([
        'locale' => $locale,
        'projects' => $projects,
        'portfolio' => __('site.portfolio'),
        'selectedType' => $selectedType,
        'topic' => $topic,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
</x-layouts.e360>
