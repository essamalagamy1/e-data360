@php
    use App\Support\Thumb;
    $t = 'site.pages.articles.';
    $mins = fn ($a) => max(1, (int) ceil(count(preg_split('/\s+/u', trim(strip_tags((string) $a->content)), -1, PREG_SPLIT_NO_EMPTY)) / 200));
    $pic = fn ($a, $w = 900) => $a->featured_image ? Thumb::url($a->featured_image, $w) : null;
    $list = collect($articles->items());
    $lead = $articles->onFirstPage() ? $list->shift() : null;
@endphp
<x-layouts.e360 page="articles">

    <x-e360.page-head :kicker="__($t.'kicker')" :title="__($t.'title')" :lead="__($t.'lead')" />

    <section class="x-wrap x-blog">
        @if(! $lead && $list->isEmpty())
            <p class="x-empty">{{ __($t.'empty') }}</p>
        @endif

        {{-- the newest article, big --}}
        @if($lead)
            <a class="x-post x-post--lead" href="{{ route('articles.show', $lead) }}">
                <span class="x-post__img">@if($pic($lead, 1400))<img src="{{ $pic($lead, 1400) }}" alt="" fetchpriority="high">@endif</span>
                <span class="x-post__body">
                    <span class="x-post__meta">{{ __($t.'latest') }} · <time datetime="{{ $lead->published_at?->toDateString() }}">{{ $lead->published_at?->translatedFormat('j F Y') }}</time></span>
                    <span class="x-post__t">{{ $lead->title }}</span>
                    @if($lead->excerpt)<span class="x-post__ex">{{ $lead->excerpt }}</span>@endif
                    <span class="x-post__go">{{ __($t.'read') }} <span aria-hidden="true">←</span> <small>{{ __($t.'min', ['n' => $mins($lead)]) }}</small></span>
                </span>
            </a>
        @endif

        @if($list->count())
            <div class="x-posts">
                @foreach($list as $a)
                    <a class="x-post" href="{{ route('articles.show', $a) }}">
                        <span class="x-post__img">@if($pic($a))<img src="{{ $pic($a) }}" alt="" loading="lazy">@endif</span>
                        <span class="x-post__meta"><time datetime="{{ $a->published_at?->toDateString() }}">{{ $a->published_at?->translatedFormat('j F Y') }}</time> · {{ __($t.'min', ['n' => $mins($a)]) }}</span>
                        <span class="x-post__t">{{ $a->title }}</span>
                        @if($a->excerpt)<span class="x-post__ex">{{ \Illuminate\Support\Str::limit($a->excerpt, 140) }}</span>@endif
                    </a>
                @endforeach
            </div>
        @endif

        <x-e360.pager :p="$articles" />
    </section>

    <x-e360.cta />
</x-layouts.e360>
