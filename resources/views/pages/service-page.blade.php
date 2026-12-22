@php
    $u = 'seo.ui.';
    $wa = preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '966553970641');
    $url = route('services.show', $key);
    $seo = [
        'title' => $copy['t'],
        'description' => $copy['d'],
        'crumbs' => [[__($u.'home'), route('home')], [__($u.'services'), route('services')], [$copy['name'], $url]],
        'schema' => [
            [
                '@type' => 'Service',
                '@id' => $url.'#service',
                'name' => $copy['h1'],
                'description' => $copy['d'],
                'url' => $url,
                'serviceType' => $copy['name'],
                'provider' => ['@id' => rtrim(config('app.url'), '/').'/#organization'],
                'areaServed' => [['@type' => 'Country', 'name' => 'Saudi Arabia'], ['@type' => 'Place', 'name' => 'GCC']],
                'availableLanguage' => ['ar', 'en'],
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $url.'#faq',
                'mainEntity' => collect($copy['faq'])->map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]])->all(),
            ],
        ],
    ];
@endphp
<x-layouts.e360 :seo="$seo" page="service" :company-settings="$companySettings">

    <x-e360.page-head :kicker="__($u.'services')" :title="$copy['h1']" :lead="$copy['lead']">
        <div class="x-hero__actions">
            <a class="x-btn x-btn--solid x-btn--lg" href="{{ route('request-design.create') }}">{{ __($u.'order') }}</a>
            <a class="x-btn x-btn--ghost x-btn--lg" href="https://wa.me/{{ $wa }}?text={{ urlencode(__('site.cta.wa_text').' — '.$copy['name']) }}" target="_blank" rel="noopener"><x-e360.icon name="whatsapp" /> {{ __($u.'ask') }}</a>
        </div>
        <x-e360.crumbs :items="$seo['crumbs']" />
    </x-e360.page-head>

    <section class="x-section x-sp">
        <div class="x-wrap x-sp__grid">
            <div class="x-prose x-sp__body">
                @foreach($copy['body'] as $p)<p>{{ $p }}</p>@endforeach
            </div>
            <div class="x-sp__lists">
                <div class="x-sp__box">
                    <h2>{{ __($u.'for') }}</h2>
                    <ul class="x-ticks">@foreach($copy['for'] as $i)<li>{{ $i }}</li>@endforeach</ul>
                </div>
                <div class="x-sp__box">
                    <h2>{{ __($u.'get') }}</h2>
                    <ul class="x-ticks">@foreach($copy['get'] as $i)<li>{{ $i }}</li>@endforeach</ul>
                </div>
            </div>
        </div>
    </section>

    <section class="x-section" aria-labelledby="steps-title">
        <div class="x-wrap">
            <header class="x-head"><h2 id="steps-title">{{ __($u.'how') }}</h2></header>
            <ol class="x-steps">
                @foreach(__('site.about.steps') as $s)
                    <li class="x-step"><i aria-hidden="true"></i><h3>{{ $s['t'] }}</h3><p>{{ $s['d'] }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    @if($projects->count())
        <x-e360.related-work :projects="$projects" :to="[
            'power-bi-dashboards' => ['type' => 'dashbord-power-bi'], 'excel-dashboards' => ['type' => 'dashbord-excel'],
            'performance-tracking' => ['for' => 'kpi'], 'powerpoint-presentations' => ['for' => 'reports'],
            'websites-and-systems' => ['for' => 'websites'], 'whatsapp-automation' => ['for' => 'websites'],
        ][$key] ?? []" />
    @endif

    <x-e360.faq :items="$copy['faq']" />

    <section class="x-section x-sp-more">
        <div class="x-wrap">
            <h2>{{ __($u.'other_services') }}</h2>
            <p class="x-sp__links">@foreach($others as $k => $o)<a class="x-chip" href="{{ route('services.show', $k) }}">{{ $o['name'] }}</a>@endforeach</p>
            <h2>{{ __($u.'by_sector') }}</h2>
            <p class="x-sp__links">@foreach(__('seo.sectors') as $k => $o)<a class="x-chip" href="{{ route('sectors.show', $k) }}">{{ $o['name'] }}</a>@endforeach</p>
        </div>
    </section>

    <x-e360.cta />
</x-layouts.e360>
