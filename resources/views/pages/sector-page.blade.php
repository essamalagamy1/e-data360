@php
    $u = 'seo.ui.';
    $url = route('sectors.show', $key);
    $seo = [
        'title' => $copy['t'],
        'description' => $copy['d'],
        'image' => $projects->first()['big'] ?? null,
        'crumbs' => [[__($u.'home'), route('home')], [__($u.'sectors'), route('services')], [$copy['name'], $url]],
        'schema' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $url.'#page',
                'name' => $copy['h1'],
                'description' => $copy['d'],
                'url' => $url,
                'about' => $copy['name'],
                'publisher' => ['@id' => rtrim(config('app.url'), '/').'/#organization'],
                'hasPart' => $projects->map(fn ($p) => ['@type' => 'CreativeWork', 'name' => $p['title'], 'url' => $p['url']])->all(),
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $url.'#faq',
                'mainEntity' => collect($copy['faq'])->map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]])->all(),
            ],
        ],
    ];
    // «all work» opens on this sector's own samples
    $work = ['for' => ['healthcare' => 'health', 'sales-and-business' => 'sales'][$key] ?? $key];
@endphp
<x-layouts.e360 :seo="$seo" page="sector" :company-settings="$companySettings">

    <x-e360.page-head :kicker="__($u.'sectors')" :title="$copy['h1']" :lead="$copy['lead']">
        <div class="x-hero__actions">
            <a class="x-btn x-btn--solid x-btn--lg" href="{{ route('request-design.create') }}">{{ __('site.nav.cta') }}</a>
            <a class="x-btn x-btn--ghost x-btn--lg" href="{{ route('portfolio', $work) }}">{{ __($u.'all_work') }}</a>
        </div>
        <x-e360.crumbs :items="$seo['crumbs']" />
    </x-e360.page-head>

    <section class="x-section x-sp">
        <div class="x-wrap x-sp__grid">
            <div class="x-prose x-sp__body">
                @foreach($copy['body'] as $p)<p>{{ $p }}</p>@endforeach
            </div>
            <div class="x-sp__box">
                <h2>{{ __($u.'boards') }}</h2>
                <ul class="x-sp__boards">
                    @foreach($copy['boards'] as $b)<li><b>{{ $b['t'] }}</b><span>{{ $b['d'] }}</span></li>@endforeach
                </ul>
            </div>
        </div>
    </section>

    @if($projects->count())
        <x-e360.related-work :projects="$projects" :to="$work" />
    @endif

    @if(count($quotes))
        <section class="x-section" aria-labelledby="voices-title">
            <div class="x-wrap">
                <header class="x-head"><h2 id="voices-title">{{ __($u.'voices') }}</h2></header>
                <div class="x-sp__quotes">
                    @foreach($quotes as $q)
                        <figure class="x-sp__quote" lang="ar" dir="rtl">
                            <blockquote>{{ $q['text'] }}</blockquote>
                            <figcaption><b>{{ $q['who'] }}</b>@if($q['role'])<span>{{ $q['role'] }}</span>@endif</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-e360.faq :items="$copy['faq']" />

    <section class="x-section x-sp-more">
        <div class="x-wrap">
            <h2>{{ __($u.'other_sectors') }}</h2>
            <p class="x-sp__links">@foreach($others as $k => $o)<a class="x-chip" href="{{ route('sectors.show', $k) }}">{{ $o['name'] }}</a>@endforeach</p>
            <h2>{{ __($u.'by_service') }}</h2>
            <p class="x-sp__links">@foreach(__('seo.services') as $k => $o)<a class="x-chip" href="{{ route('services.show', $k) }}">{{ $o['name'] }}</a>@endforeach</p>
        </div>
    </section>

    <x-e360.cta />
</x-layouts.e360>
