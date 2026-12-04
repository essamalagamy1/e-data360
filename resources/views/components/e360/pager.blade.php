@props(['p'])
@if($p->hasPages())
    <nav class="x-pager" aria-label="pagination">
        @if($p->onFirstPage())<span class="x-pager__btn is-off">{{ __('site.pages.pager.prev') }}</span>
        @else<a class="x-pager__btn" href="{{ $p->previousPageUrl() }}" rel="prev">{{ __('site.pages.pager.prev') }}</a>@endif
        <ol>
            @foreach(range(1, $p->lastPage()) as $n)
                <li><a href="{{ $p->url($n) }}" @if($n === $p->currentPage()) aria-current="page" @endif>{{ $n }}</a></li>
            @endforeach
        </ol>
        @if($p->hasMorePages())<a class="x-pager__btn" href="{{ $p->nextPageUrl() }}" rel="next">{{ __('site.pages.pager.next') }}</a>
        @else<span class="x-pager__btn is-off">{{ __('site.pages.pager.next') }}</span>@endif
    </nav>
@endif
