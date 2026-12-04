@props(['text' => null])
<p {{ $attributes->merge(['class' => 'x-notice']) }}><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.4 9.3-8 11-4.6-1.7-8-6-8-11V5z"/><path d="M8.5 12l2.4 2.4 4.6-4.8"/></svg><span>{{ $text ?? __('site.work.notice') }}</span></p>
