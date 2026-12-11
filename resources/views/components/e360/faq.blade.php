@props(['items' => []])
@if(count($items))
<section class="x-section x-faq" aria-labelledby="faq-title">
    <div class="x-wrap">
        <header class="x-head"><h2 id="faq-title">{{ __('seo.ui.faq') }}</h2></header>
        <div class="x-faq__list">
            @foreach($items as $i => $f)
                <details @if($i === 0) open @endif>
                    <summary>{{ $f['q'] }}</summary>
                    <p>{{ $f['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif
