@props(['wa'])
{{-- The projects showcase in the «menu» style (his TikTok reference): one dashboard at a time on a colour stroke, its card beside it, the thumbs below. Used on the home page and on /portfolio. --}}
<section class="x-menu-show x-menu-show--work" data-pshow data-wa="{{ $wa }}" hidden aria-roledescription="carousel" aria-label="{{ __('site.portfolio.title') }}">
    <div class="x-wrap x-menu-show__frame">
        <p class="x-menu-show__count" data-ps-count aria-live="polite"></p>
        <div class="x-menu-show__visual">
            <svg class="x-menu-show__stroke" viewBox="0 0 600 400" preserveAspectRatio="none" aria-hidden="true"><path data-ps-stroke d=""/></svg>
            <button type="button" class="x-menu-show__next" data-ps-next aria-label="{{ __('site.services.next') }}"></button>
            <div class="x-menu-show__screen" data-ps-screen role="button" tabindex="0" aria-label="{{ __('site.portfolio.show_open') }}">
                <div class="x-menu-show__demo" data-ps-demo></div>
                <div class="x-scenes__player" aria-hidden="true"><span class="x-scenes__play"></span><i data-ps-time><em></em></i></div>
            </div>
        </div>

        <div class="x-menu-show__copy">
            <div class="x-menu-show__title" data-ps-title>
                <p class="x-menu-show__eyebrow" data-ps-eyebrow></p>
                <h2><span data-ps-kind></span><b data-ps-name></b></h2>
                <div class="x-menu-show__acts">
                    <button type="button" class="x-menu-show__act" data-ps-open><span class="x-menu-show__ico">＋</span>{{ __('site.portfolio.show_open') }}</button>
                    <a class="x-menu-show__act" href="{{ route('request-design.create') }}"><span class="x-menu-show__ico">↗</span>{{ __('site.services.order') }}</a>
                </div>
            </div>
        </div>

        <div class="x-menu-show__cards">
            <article class="x-menu-card" data-ps-card>
                <div class="x-menu-card__tabs" role="tablist">
                    <button type="button" role="tab" aria-selected="true" data-ps-tab>{{ __('site.portfolio.tab_about') }}</button>
                    <button type="button" role="tab" aria-selected="false" data-ps-tab>{{ __('site.portfolio.tab_shots') }}</button>
                </div>
                <div class="x-menu-card__pane" data-ps-pane>
                    <div class="x-menu-card__badge"><b data-ps-badge></b></div>
                    <h3 data-ps-h></h3>
                    <p class="x-menu-card__short" data-ps-short></p>
                    <p class="x-menu-card__body" data-ps-body></p>
                    <ul class="x-menu-card__tags" data-ps-tags></ul>
                </div>
                <div class="x-menu-card__pane x-ps-shots" data-ps-pane hidden></div>
                <div class="x-menu-card__foot">
                    <a class="x-btn x-btn--solid" data-ps-wa href="#" target="_blank" rel="noopener"><x-e360.icon name="whatsapp" /> {{ __('site.portfolio.show_like') }}</a>
                </div>
            </article>
        </div>

        <div class="x-menu-show__strip">
            <button type="button" class="x-menu-show__arrow" data-ps-prev aria-label="{{ __('site.services.prev') }}">‹</button>
            <ol class="x-menu-show__thumbs" data-ps-thumbs role="tablist" aria-label="{{ __('site.portfolio.show_pick') }}"></ol>
            <button type="button" class="x-menu-show__arrow" data-ps-next-btn aria-label="{{ __('site.services.next') }}">›</button>
        </div>
    </div>
</section>
