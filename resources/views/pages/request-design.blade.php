@php
    $t = 'site.pages.request.';
    $types = __($t.'types');
    $picked = old('project_type', 'Power BI');
    $icons = [
        'Power BI' => '<rect x="5" y="16" width="4" height="10" rx="1.5"/><rect x="12" y="10" width="4" height="16" rx="1.5"/><rect x="19" y="5" width="4" height="21" rx="1.5"/>',
        'Excel' => '<rect x="4" y="5" width="22" height="20" rx="3"/><path d="M4 11h22M4 17h22M11 5v20M18 5v20"/>',
        'Full analysis' => '<circle cx="13" cy="13" r="7.5"/><path d="M18.5 18.5 25 25M9.5 15l2.5-3 2 2 3-4"/>',
        'Other' => '<circle cx="8" cy="15" r="2"/><circle cx="15" cy="15" r="2"/><circle cx="22" cy="15" r="2"/>',
    ];
@endphp
<x-layouts.e360 page="request">

    <x-e360.page-head :kicker="__($t.'kicker')" :title="__($t.'title')" :lead="__($t.'lead')">
        <ol class="x-path">
            @foreach(__($t.'steps') as $i => $s)<li><b>{{ $i + 1 }}</b>{{ $s }}</li>@endforeach
        </ol>
    </x-e360.page-head>

    <section class="x-wrap">
        <form class="x-form x-form--wide" method="POST" action="{{ route('request-design.store') }}" enctype="multipart/form-data">
            @csrf
            <x-e360.flash />

            <fieldset class="x-form__group">
                <legend>{{ __($t.'type') }}</legend>
                <div class="x-pick">
                    @foreach($types as $value => [$name, $line])
                        <label class="x-pick__opt">
                            <input type="radio" name="project_type" value="{{ $value }}" @checked($picked === $value) required>
                            <span class="x-pick__box">
                                <svg viewBox="0 0 30 30" aria-hidden="true">{!! $icons[$value] ?? '' !!}</svg>
                                <b>{{ $name }}</b><small>{{ $line }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="x-form__group">
                <legend>{{ __($t.'you') }}</legend>
                <div class="x-form__grid">
                    <x-e360.field name="full_name" :label="__($t.'full_name')" required />
                    <x-e360.field name="email" type="email" :label="__($t.'email')" required />
                    <x-e360.field name="phone" type="tel" :label="__($t.'phone')" required />
                    <x-e360.field name="company_name" :label="__($t.'company')" optional />
                </div>
            </fieldset>

            <fieldset class="x-form__group">
                <legend>{{ __($t.'details') }}</legend>
                <x-e360.field name="details" :label="__($t.'details')" :placeholder="__($t.'details_ph')" rows="6" required class="x-field--bare" />
                <div class="x-form__grid">
                    <x-e360.field name="deadline" :label="__($t.'deadline')" :placeholder="__($t.'deadline_ph')" optional />
                    <label class="x-drop" data-drop>
                        <span class="x-field__lbl">{{ __($t.'file') }} <em>{{ __($t.'optional') }}</em></span>
                        <input type="file" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <span class="x-drop__box"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M5 15v3a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3"/></svg><span data-drop-name data-empty="{{ __($t.'file_pick') }}">{{ __($t.'file_pick') }}</span></span>
                        <small class="x-field__hint">{{ __($t.'file_hint') }}</small>
                        @error('attachment')<small class="x-field__err">{{ $message }}</small>@enderror
                    </label>
                </div>
            </fieldset>

            <div class="x-form__end">
                <x-e360.notice :text="__($t.'private')" />
                <button class="x-btn x-btn--solid x-btn--lg" type="submit">{{ __($t.'send') }}</button>
            </div>
        </form>
    </section>

</x-layouts.e360>
