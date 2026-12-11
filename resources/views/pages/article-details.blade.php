@php
    use App\Support\Thumb;
    $t = 'site.pages.articles.';
    $words = count(preg_split('/\s+/u', trim(strip_tags((string) $article->content)), -1, PREG_SPLIT_NO_EMPTY));
    $mins = max(1, (int) ceil($words / 200));
@endphp
<x-layouts.e360 page="article" :seo="$article">
    <div class="x-readbar" data-read-bar aria-hidden="true"></div>

    <article class="x-article" data-read>
        <header class="x-wrap x-article__head">
            <a class="x-pd__back" href="{{ route('articles') }}"><span aria-hidden="true">←</span> {{ __($t.'back') }}</a>
            <h1>{{ $article->title }}</h1>
            <p class="x-article__meta">
                @if($article->author)<span>{{ $article->author }}</span> · @endif
                <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->translatedFormat('j F Y') }}</time> ·
                <span>{{ __($t.'min', ['n' => $mins]) }}</span>
            </p>
            @if($article->excerpt)<p class="x-article__ex">{{ $article->excerpt }}</p>@endif
        </header>

        @if($article->featured_image)
            <figure class="x-wrap x-article__pic"><img src="{{ Thumb::url($article->featured_image, 1400) }}" alt="" fetchpriority="high"></figure>
        @endif

        <div class="x-wrap x-article__body">
            <div class="x-prose">{!! $article->content !!}</div>
        </div>
    </article>

    @if($relatedArticles->count())
        <section class="x-section" aria-labelledby="more-title">
            <div class="x-wrap">
                <header class="x-head"><h2 id="more-title">{{ __($t.'more') }}</h2></header>
                <div class="x-posts">
                    @foreach($relatedArticles as $a)
                        <a class="x-post" href="{{ route('articles.show', $a) }}">
                            <span class="x-post__img">@if($a->featured_image)<img src="{{ Thumb::url($a->featured_image, 900) }}" alt="" loading="lazy">@endif</span>
                            <span class="x-post__meta"><time datetime="{{ $a->published_at?->toDateString() }}">{{ $a->published_at?->translatedFormat('j F Y') }}</time></span>
                            <span class="x-post__t">{{ $a->title }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-e360.cta />
</x-layouts.e360>
