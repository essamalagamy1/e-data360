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
    <div class="x-wrap x-footer__base">
        <span>© {{ date('Y') }} E-Data 360. {{ __('site.footer.rights') }}</span>
        <span class="x-footer__legal">
            <a href="{{ route('privacy') }}">{{ __('site.footer.privacy') }}</a>
            <a href="{{ route('terms') }}">{{ __('site.footer.terms') }}</a>
        </span>
    </div>
</footer>
