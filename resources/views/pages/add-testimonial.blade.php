@php $t = 'site.pages.add_review.'; @endphp
<x-layouts.e360 page="add-testimonial" :company-settings="$companySettings ?? null">

    <section class="x-wrap x-contact">
        <div class="x-contact__intro">
            <p class="x-hero__kicker">{{ __($t.'kicker') }}</p>
            <h1>{{ __($t.'title') }}</h1>
            <p class="x-ph__lead">{{ __($t.'lead') }}</p>
            <a class="x-link-btn" href="{{ route('testimonials.index') }}">{{ __($t.'back') }} ←</a>
        </div>

        <form class="x-form x-contact__form" method="POST" action="{{ route('testimonial.store') }}">
            @csrf
            <x-e360.flash />
            {{-- stars as radio buttons: pure HTML, works with the keyboard; the row lights up to the one you pick --}}
            <fieldset class="x-rate">
                <legend class="x-field__lbl">{{ __($t.'rating') }}</legend>
                <div class="x-rate__row">
                    @foreach([5, 4, 3, 2, 1] as $n)
                        <input type="radio" id="rate-{{ $n }}" name="rating" value="{{ $n }}" @checked((int) old('rating', 5) === $n) required>
                        <label for="rate-{{ $n }}" title="{{ $n }}/5"><span class="x-sr">{{ $n }}/5</span>★</label>
                    @endforeach
                </div>
                @error('rating')<small class="x-field__err">{{ $message }}</small>@enderror
            </fieldset>
            <x-e360.field name="client_name" :label="__($t.'name')" required />
            <div class="x-form__grid">
                <x-e360.field name="client_position" :label="__($t.'position')" optional />
                <x-e360.field name="client_company" :label="__($t.'company')" optional />
            </div>
            <x-e360.field name="testimonial" :label="__($t.'text')" :placeholder="__($t.'text_ph')" rows="5" required />
            <button class="x-btn x-btn--solid x-btn--lg x-form__send" type="submit">{{ __($t.'send') }}</button>
        </form>
    </section>

</x-layouts.e360>
