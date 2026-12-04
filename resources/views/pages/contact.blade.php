@php
    $t = 'site.pages.contact.';
    $wa = preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '966553970641');
    $email = $companySettings->main_email ?? null;
    $phone = $companySettings->phone_primary ?? $companySettings->whatsapp_number ?? null;
@endphp
<x-layouts.e360 :seo="$heroSection ?? null" page="contact" :company-settings="$companySettings">

    <section class="x-wrap x-contact">
        <div class="x-contact__intro">
            <p class="x-hero__kicker">{{ __($t.'kicker') }}</p>
            <h1>{{ __($t.'title') }}</h1>
            <p class="x-ph__lead">{{ __($t.'lead') }}</p>

            {{-- The ways to reach us, WhatsApp first because that is where people actually write --}}
            <ul class="x-ways">
                <li class="x-way x-way--main">
                    <a href="https://wa.me/{{ $wa }}?text={{ urlencode(__('site.cta.wa_text')) }}" target="_blank" rel="noopener">
                        <span class="x-way__ico"><x-e360.icon name="whatsapp" /></span>
                        <span class="x-way__txt"><b>{{ __($t.'wa') }}</b><small>{{ __($t.'wa_hint') }}</small></span>
                        <span class="x-way__go" aria-hidden="true">↗</span>
                    </a>
                </li>
                @if($email)
                    <li class="x-way"><a href="mailto:{{ $email }}">
                        <span class="x-way__ico"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/></svg></span>
                        <span class="x-way__txt"><b>{{ __($t.'email') }}</b><small dir="ltr">{{ $email }}</small></span>
                    </a></li>
                @endif
                @if($phone)
                    <li class="x-way"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
                        <span class="x-way__ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 3h3l1.6 4.2-2 1.4a12 12 0 0 0 6.2 6.2l1.4-2L21 14.4v3A2.6 2.6 0 0 1 18.4 20C10.5 19.6 4.4 13.5 4 5.6A2.6 2.6 0 0 1 6.6 3z"/></svg></span>
                        <span class="x-way__txt"><b>{{ __($t.'phone') }}</b><small dir="ltr">{{ $phone }}</small></span>
                    </a></li>
                @endif
                <li class="x-way"><div>
                    <span class="x-way__ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
                    <span class="x-way__txt"><b>{{ __($t.'where') }}</b><small>{{ $companySettings->location_text ?? '' }} · {{ __($t.'where_hint') }}</small></span>
                </div></li>
            </ul>

            @if(($socialLinks ?? collect())->count())
                <div class="x-contact__social">
                    <span>{{ __($t.'follow') }}</span>
                    @foreach($socialLinks as $s)
                        <a class="x-icon-btn" href="{{ $s->url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($s->platform) }}"><x-e360.icon :name="$s->platform" /></a>
                    @endforeach
                </div>
            @endif
        </div>

        <form class="x-form x-contact__form" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <h2>{{ __($t.'form_title') }}</h2>
            <x-e360.flash />
            <x-e360.field name="name" :label="__($t.'name')" required />
            <x-e360.field name="email" type="email" :label="__($t.'email_f')" required />
            <x-e360.field name="message" :label="__($t.'message')" :placeholder="__($t.'message_ph')" rows="5" required />
            <button class="x-btn x-btn--solid x-btn--lg x-form__send" type="submit">{{ __($t.'send') }}</button>
        </form>
    </section>

</x-layouts.e360>
