@php
    $t = 'site.pages.reviews.';
    $total = max(1, (int) $stats['total']);
    $byStar = [5 => $stats['fiveStar'], 4 => $stats['fourStar'], 3 => $stats['threeStar'], 2 => $stats['twoStar'], 1 => $stats['oneStar']];
    $initial = fn ($name) => mb_substr(trim(preg_replace('/^(د\.|أ\.|م\.)\s*/u', '', (string) $name)), 0, 1);
    $tones = ['var(--lime)', 'var(--aqua)', 'var(--cyan)', 'var(--mint)', 'var(--green)'];
@endphp
<x-layouts.e360 page="testimonials" :company-settings="$companySettings">

    <x-e360.page-head :kicker="__($t.'kicker')" :title="__($t.'title')" :lead="__($t.'lead')" class="x-ph--row">
        <a class="x-btn x-btn--solid" href="{{ route('testimonial.create') }}">{{ __($t.'add') }}</a>
    </x-e360.page-head>

    <section class="x-wrap x-rv">
        {{-- the score at a glance; each star row is also the filter for that rating --}}
        <aside class="x-rv__score">
            <p class="x-rv__avg"><b>{{ $stats['average'] }}</b><span class="x-stars" style="--v: {{ (float) $stats['average'] / 5 }}" aria-hidden="true">★★★★★</span></p>
            <p class="x-rv__count">{{ $stats['total'] }} {{ __($t.'count') }} · {{ __($t.'avg') }}</p>
            <nav class="x-rv__bars" aria-label="{{ __($t.'avg') }}">
                <a href="{{ route('testimonials.index') }}" @if(! $selectedRating) aria-current="true" @endif class="x-rv__all">{{ __($t.'all') }}</a>
                @foreach($byStar as $n => $c)
                    <a href="{{ route('testimonials.index', ['rating' => $n]) }}" @if((int) $selectedRating === $n) aria-current="true" @endif>
                        <span>{{ __($t.'stars', ['n' => $n]) }}</span>
                        <i style="--w: {{ round($c / $total * 100) }}%"></i>
                        <small>{{ $c }}</small>
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="x-rv__list">
            @forelse($testimonials as $i => $r)
                <figure class="x-rv__card" style="--c: {{ $tones[$i % count($tones)] }}">
                    <span class="x-stars" style="--v: {{ $r->rating / 5 }}" aria-label="{{ $r->rating }}/5">★★★★★</span>
                    <blockquote>{{ $r->testimonial }}</blockquote>
                    <figcaption>
                        <span class="x-rv__avatar" aria-hidden="true">{{ $initial($r->client_name) }}</span>
                        <span><b>{{ $r->client_name }}</b>
                            @if($r->client_position || $r->client_company)<small>{{ collect([$r->client_position, $r->client_company])->filter()->join(' · ') }}</small>@endif
                        </span>
                        @if($r->is_verified)<span class="x-rv__ok" title="{{ __($t.'verified') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 12.5l3 3 6-6.5"/></svg>{{ __($t.'verified') }}</span>@endif
                    </figcaption>
                </figure>
            @empty
                <p class="x-empty">{{ __($t.'empty') }}</p>
            @endforelse
        </div>
    </section>
    <div class="x-wrap"><x-e360.pager :p="$testimonials" /></div>

    <x-e360.cta />
</x-layouts.e360>
