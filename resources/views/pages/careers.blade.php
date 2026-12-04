@php $t = 'site.pages.careers.'; @endphp
<x-layouts.e360 page="careers">

    <section class="x-wrap x-contact">
        <div class="x-contact__intro">
            <p class="x-hero__kicker">{{ __($t.'kicker') }}</p>
            <h1>{{ __($t.'title') }}</h1>
            <p class="x-ph__lead">{{ __($t.'lead') }}</p>
            <h2 class="x-contact__sub">{{ __($t.'look') }}</h2>
            <ul class="x-ticks">@foreach(__($t.'look_items') as $i)<li>{{ $i }}</li>@endforeach</ul>
        </div>

        <form class="x-form x-contact__form" method="POST" action="{{ route('careers.store') }}" enctype="multipart/form-data">
            @csrf
            <h2>{{ __($t.'form_title') }}</h2>
            <x-e360.flash />
            <x-e360.field name="name" :label="__($t.'name')" required />
            <div class="x-form__grid">
                <x-e360.field name="email" type="email" :label="__($t.'email')" required />
                <x-e360.field name="phone" type="tel" :label="__($t.'phone')" required />
                <x-e360.field name="years_of_experience" type="number" :label="__($t.'years')" required />
                <x-e360.field name="specialization" :label="__($t.'spec')" :placeholder="__($t.'spec_ph')" required />
            </div>
            <label class="x-drop" data-drop>
                <span class="x-field__lbl">{{ __($t.'cv') }}</span>
                <input type="file" name="cv" accept=".pdf,.doc,.docx" required>
                <span class="x-drop__box"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M5 15v3a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3"/></svg><span data-drop-name data-empty="{{ __('site.pages.request.file_pick') }}">{{ __('site.pages.request.file_pick') }}</span></span>
                <small class="x-field__hint">{{ __($t.'cv_hint') }}</small>
                @error('cv')<small class="x-field__err">{{ $message }}</small>@enderror
            </label>
            <button class="x-btn x-btn--solid x-btn--lg x-form__send" type="submit">{{ __($t.'send') }}</button>
        </form>
    </section>

</x-layouts.e360>
