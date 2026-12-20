@props(['companySettings' => null])
@php
    $links = [
        ['route' => 'home', 'label' => __('site.nav.home'), 'match' => 'home'],
        ['route' => 'services', 'label' => __('site.nav.services'), 'match' => 'services*'],
        ['route' => 'portfolio', 'label' => __('site.nav.work'), 'match' => ['portfolio*', 'projects*']],
        ['route' => 'about', 'label' => __('site.nav.about'), 'match' => 'about'],
        ['route' => 'testimonials.index', 'label' => __('site.nav.reviews'), 'match' => 'testimonials*'],
        ['route' => 'articles', 'label' => __('site.nav.blog'), 'match' => 'articles*'],
        ['route' => 'contact', 'label' => __('site.nav.contact'), 'match' => 'contact'],
    ];
    $other = __('site.nav.lang_other_code');
@endphp
<header class="x-nav" data-nav>
    {{-- Year-end offer bar: shows until 29 Dec 2026 (Riyadh time), then disappears by itself. --}}
    @php $promoOn = now('Asia/Riyadh')->lt(\Carbon\Carbon::create(2026, 12, 30, 0, 0, 0, 'Asia/Riyadh')); $promoAr = app()->getLocale() === 'ar'; @endphp
    @if($promoOn)
        <div class="x-promo" data-promo>
            <a class="x-promo__link" href="{{ route('request-design.create') }}">
                <span class="x-promo__tag">{{ $promoAr ? 'عرض نهاية السنة' : 'Year-end offer' }}</span>
                <span class="x-promo__text">
                    @if($promoAr)
                        خصم يصل إلى <b>15%</b> على داشبوردات نهاية السنة<span class="x-promo__more"> (Premier والاحترافية)</span> · لحد 29 ديسمبر
                    @else
                        Up to <b>15% off</b> year-end dashboards<span class="x-promo__more"> (Premier &amp; Professional)</span> · until 29 Dec
                    @endif
                </span>
                <span class="x-promo__go" aria-hidden="true">{{ $promoAr ? '←' : '→' }}</span>
            </a>
            <button class="x-promo__x" type="button" data-promo-close aria-label="{{ $promoAr ? 'إغلاق' : 'Close' }}">×</button>
        </div>
        <script>try{if(sessionStorage.getItem('promo-ye2026b')){document.querySelector('[data-promo]').hidden=true}}catch(e){}document.querySelector('[data-promo-close]').addEventListener('click',function(){document.querySelector('[data-promo]').hidden=true;try{sessionStorage.setItem('promo-ye2026b','1')}catch(e){}});</script>
    @endif
    <div class="x-nav__bar">
        <a class="x-nav__brand" href="{{ route('home') }}" aria-label="E-Data 360">
            <span class="x-logo"><img class="x-logo__dark" src="/brand/e-data360-logo-on-dark.svg" alt="E-Data 360" width="180" height="61"><img class="x-logo__light" src="/brand/e-data360-logo-color.svg" alt="" width="180" height="61"></span>
        </a>

        <nav class="x-nav__links" aria-label="{{ __('site.nav.menu') }}">
            @foreach($links as $l)
                <a href="{{ route($l['route']) }}" @class(['is-active' => \App\Support\Locale::is(...(array) $l['match'])])>{{ $l['label'] }}</a>
            @endforeach
        </nav>

        <div class="x-nav__tools">
            <a class="x-chip" href="{{ \App\Support\Locale::switchUrl() }}" hreflang="{{ $other }}" lang="{{ $other }}">{{ __('site.nav.lang_other') }}</a>
            <button class="x-icon-btn" type="button" data-theme-toggle
                    data-label-dark="{{ __('site.nav.theme_dark') }}" data-label-light="{{ __('site.nav.theme_light') }}"
                    aria-label="{{ __('site.nav.theme_light') }}">
                <svg class="x-ico-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.2M12 19.3v2.2M4.6 4.6l1.6 1.6M17.8 17.8l1.6 1.6M2.5 12h2.2M19.3 12h2.2M4.6 19.4l1.6-1.6M17.8 6.2l1.6-1.6"/></svg>
                <svg class="x-ico-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 14.6A8.4 8.4 0 0 1 9.4 3.8a8.4 8.4 0 1 0 10.8 10.8Z"/></svg>
            </button>
            <a class="x-btn x-btn--solid x-nav__cta" href="{{ route('request-design.create') }}">{{ __('site.nav.cta') }}</a>
            <button class="x-icon-btn x-nav__burger" type="button" data-menu-toggle aria-expanded="false" aria-controls="x-menu" aria-label="{{ __('site.nav.menu') }}">
                <span></span><span></span>
            </button>
        </div>
    </div>

    <div class="x-menu" id="x-menu" hidden>
        <nav aria-label="{{ __('site.nav.menu') }}">
            @foreach($links as $i => $l)
                <a href="{{ route($l['route']) }}" style="--i: {{ $i }}" @class(['is-active' => \App\Support\Locale::is(...(array) $l['match'])])>{{ $l['label'] }}</a>
            @endforeach
            <a class="x-btn x-btn--solid" href="{{ route('request-design.create') }}" style="--i: {{ count($links) }}">{{ __('site.nav.cta') }}</a>
        </nav>
    </div>
</header>

{{-- Phones: an app-style tab bar at the bottom (the top bar keeps only the logo, language and theme) --}}
@php
    $tabs = [
        ['route' => 'home', 'label' => __('site.nav.home'), 'match' => 'home', 'ico' => '<path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-4.5v-6h-5v6H5a1 1 0 0 1-1-1Z"/>'],
        ['route' => 'services', 'label' => __('site.nav.services'), 'match' => 'services*', 'ico' => '<rect x="4" y="4" width="7" height="7" rx="2"/><rect x="13" y="4" width="7" height="7" rx="2"/><rect x="4" y="13" width="7" height="7" rx="2"/><path d="M16.5 13v7M13 16.5h7"/>'],
        ['route' => 'portfolio', 'label' => __('site.nav.work'), 'match' => ['portfolio*', 'projects*'], 'ico' => '<rect x="3.5" y="5" width="17" height="12" rx="2"/><path d="M7 14l3-3.5 2.5 2 4-4.5M9 20.5h6"/>'],
        ['route' => 'about', 'label' => __('site.nav.about'), 'match' => 'about', 'ico' => '<circle cx="9" cy="8.5" r="3.2"/><path d="M3.5 19.5c.6-3.3 2.8-5 5.5-5s4.9 1.7 5.5 5"/><circle cx="17" cy="9.5" r="2.4"/><path d="M15.8 14.6c2.3-.2 4.2 1.2 4.7 4.4"/>'],
    ];
@endphp
<nav class="x-tabbar" aria-label="{{ __('site.nav.menu') }}">
    @foreach($tabs as $t)
        @php $on = \App\Support\Locale::is(...(array) $t['match']); @endphp
        <a href="{{ route($t['route']) }}" @class(['is-active' => $on]) @if($on) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true">{!! $t['ico'] !!}</svg><span>{{ $t['label'] }}</span>
        </a>
    @endforeach
    <button type="button" data-menu-toggle aria-expanded="false" aria-controls="x-menu">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="5.5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="18.5" cy="12" r="1.6"/></svg><span>{{ __('site.nav.more') }}</span>
    </button>
</nav>
