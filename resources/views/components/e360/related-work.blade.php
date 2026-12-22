@props(['projects', 'to' => null])
<section class="x-section" aria-labelledby="work-title">
    <div class="x-wrap">
        <header class="x-head x-head--row">
            <h2 id="work-title">{{ __('seo.ui.work') }}</h2>
            <a class="x-link-btn" href="{{ route('portfolio', $to ?? []) }}">{{ __('seo.ui.all_work') }}</a>
        </header>
        <p class="x-sp__note">{{ __('seo.ui.demo_note') }}</p>
        <div class="x-tiles">
            @foreach($projects as $r)
                <a class="x-tile" href="{{ $r['url'] }}">
                    <span class="x-tile__img"><img src="{{ $r['img'] }}" alt="{{ $r['title'] }}" loading="lazy" width="640" height="400"></span>
                    <span class="x-tile__meta">{{ collect($r['types'])->pluck('name')->first() }}</span>
                    <span class="x-tile__t">{{ $r['title'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
