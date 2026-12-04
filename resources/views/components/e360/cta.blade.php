@php
    $cs = \App\Models\CompanySetting::first();
    $wa = preg_replace('/[^0-9]/', '', $cs->whatsapp_number ?? '966553970641');
@endphp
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
