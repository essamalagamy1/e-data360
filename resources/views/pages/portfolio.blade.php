@php
    $locale = app()->getLocale();
    $types = collect($projects)->pluck('types')->flatten(1)->unique('slug')->values();
    $modes = __('site.portfolio.modes');
@endphp
<x-layouts.e360 :seo="$seo" page="portfolio" :company-settings="$companySettings">

    <section class="x-pf-hero">
        <div class="x-wrap">
            <h1>{{ __('site.portfolio.title') }}</h1>
            <p>{{ __('site.portfolio.lead') }}</p>
            <x-e360.notice />

            <div class="x-pf-bar">
                <div class="x-pf-filters" data-filters role="group" aria-label="{{ __('site.portfolio.filter_all') }}">
                    <button type="button" data-filter="all" aria-pressed="{{ $selectedType ? 'false' : 'true' }}">{{ __('site.portfolio.filter_all') }}</button>
                    @foreach($types as $t)
                        <button type="button" data-filter="{{ $t['slug'] }}" aria-pressed="{{ $selectedType === $t['slug'] ? 'true' : 'false' }}">{{ $t['name'] }}</button>
                    @endforeach
                </div>
                <div class="x-pf-tools">
                    <span class="x-pf-count" data-count>{{ __('site.portfolio.count', ['count' => count($projects)]) }}</span>
                    <div class="x-seg" data-modes role="group">
                        @foreach($modes as $key => $label)
                            <button type="button" data-mode-btn="{{ $key }}" aria-pressed="{{ $key === 'show' ? 'true' : 'false' }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- The menu-style showcase (the first view): one project at a time. Filled by the script, hidden without it. --}}
    <x-e360.project-show :wa="preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '966553970641')" />

    <div class="x-pf-stage">
        {{-- Without JavaScript (and for search engines) this is a plain grid of links; the script turns it into the 3D scene. --}}
        <div class="x-gallery" data-gallery data-mode="grid" data-start-mode="ring">
            <div class="x-gallery__scene">
                @foreach($projects as $p)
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
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
</x-layouts.e360>
