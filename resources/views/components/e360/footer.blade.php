@props(['companySettings' => null])
@php
    $socials = \App\Models\SocialLink::where('is_active', true)->get();
    $phone = $companySettings->phone_primary ?? null;
    $email = $companySettings->main_email ?? null;
@endphp
<footer class="x-footer">
    <div class="x-wrap x-footer__grid">
        <div class="x-footer__about">
            <span class="x-logo x-logo--lg"><img class="x-logo__dark" src="/brand/e-data360-logo-on-dark.svg" alt="E-Data 360" width="180" height="61"><img class="x-logo__light" src="/brand/e-data360-logo-color.svg" alt="" width="180" height="61"></span>
            <p>{{ __('site.footer.about') }}</p>
            @if($socials->count())
                <div class="x-footer__social">
                    @foreach($socials as $s)
                        <a href="{{ $s->url }}" target="_blank" rel="noopener" aria-label="{{ $s->platform }}"><x-e360.icon :name="$s->platform" /></a>
                    @endforeach
                </div>
            @endif
            {{-- Freelance certificate (Ministry of Human Resources), carried over from the old site --}}
            <div class="x-cert">
                <span class="x-cert__logo"><img src="/brand/freelance-logo.png" alt="{{ __('site.footer.cert_title') }}" width="92" height="40" loading="lazy" decoding="async"></span>
                <span class="x-cert__txt">
                    <b>{{ __('site.footer.cert_title') }}</b>
                    <small>{{ __('site.footer.cert_by') }}</small>
                    <small class="x-cert__no"><span>{{ __('site.footer.cert_no') }}</span> <bdi dir="ltr">FL-9832*****</bdi></small>
                </span>
                <span class="x-cert__ok"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.4 1.8 3-.2.9 2.9 2.5 1.7-1 2.8 1 2.8-2.5 1.7-.9 2.9-3-.2L12 22l-2.4-1.8-3 .2-.9-2.9L3.2 15.8l1-2.8-1-2.8 2.5-1.7.9-2.9 3 .2z"/><path class="x-cert__tick" d="M8 12.2l2.7 2.6L16.2 9.5"/></svg>{{ __('site.footer.cert_ok') }}</span>
            </div>
        </div>
        <nav class="x-footer__col" aria-label="{{ __('site.footer.links') }}">
            <h2>{{ __('site.footer.links') }}</h2>
            <a href="{{ route('services') }}">{{ __('site.nav.services') }}</a>
            <a href="{{ route('portfolio') }}">{{ __('site.nav.work') }}</a>
            <a href="{{ route('about') }}">{{ __('site.nav.about') }}</a>
            <a href="{{ route('testimonials.index') }}">{{ __('site.nav.reviews') }}</a>
            <a href="{{ route('articles') }}">{{ __('site.nav.blog') }}</a>
            <a href="{{ route('careers.create') }}">{{ __('site.footer.careers') }}</a>
        </nav>
        <div class="x-footer__col">
            <h2>{{ __('site.footer.contact') }}</h2>
            @if($phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" dir="ltr">{{ $phone }}</a>@endif
            @if($email)<a href="mailto:{{ $email }}">{{ $email }}</a>@endif
            <span>{{ $companySettings->location_text ?? '' }}</span>
        </div>
    </div>
    {{-- every service and sector page, one click from anywhere (also how Google finds them) --}}
    <div class="x-wrap x-footer__tags">
        <p><b>{{ __('seo.ui.services') }}:</b> @foreach(__('seo.services') as $k => $o)<a href="{{ route('services.show', $k) }}">{{ $o['name'] }}</a>@endforeach</p>
        <p><b>{{ __('seo.ui.sectors') }}:</b> @foreach(__('seo.sectors') as $k => $o)<a href="{{ route('sectors.show', $k) }}">{{ $o['name'] }}</a>@endforeach</p>
    </div>
    <div class="x-wrap x-footer__base">
        <span>© {{ date('Y') }} E-Data 360. {{ __('site.footer.rights') }}</span>
        <span class="x-footer__legal">
            <a href="{{ route('privacy') }}">{{ __('site.footer.privacy') }}</a>
            <a href="{{ route('terms') }}">{{ __('site.footer.terms') }}</a>
        </span>
    </div>
</footer>
