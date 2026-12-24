@props(['seo' => null, 'page' => 'page', 'companySettings' => null])
@php
    $locale = app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    $analyticsSettings = \App\Models\AnalyticsSetting::first();
    $companySettings = $companySettings ?? \App\Models\CompanySetting::first();
    $cleanWhatsapp = preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '+966553970641');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="light" class="e360">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#F0F8F5" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#001B35" media="(prefers-color-scheme: dark)">
    {{-- Theme before first paint (from the device's setting), so nobody sees a flash of the other mode --}}
    <script>
        (function () {
            try {
                document.documentElement.classList.add('js');
                var saved = localStorage.getItem('e360-theme');
                // the visitor's own device decides, unless they picked one with the button here
                var theme = saved || (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
        })();
    </script>

    @if($analyticsSettings && $analyticsSettings->ga_enabled && $analyticsSettings->ga_measurement_id)
        {{-- analytics loads once the page has finished and settled, so it never slows the first view --}}
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $analyticsSettings->ga_measurement_id }}');
            window.e360Later = window.e360Later || [];
            e360Later.push('https://www.googletagmanager.com/gtag/js?id={{ $analyticsSettings->ga_measurement_id }}');

            // leads for Google Analytics (and Google Ads, once its conversions import them):
            // every WhatsApp button click, and a «اطلب تصميمك» request that was really sent
            document.addEventListener('click', function (e) {
                var a = e.target.closest && e.target.closest('a[href*="wa.me/"], a[href*="api.whatsapp.com/"]');
                if (!a) return;
                // the chat button is a WhatsApp link only as a fallback: when the Tawhub chat is loaded it opens the chat, so count it apart
                var th = a.hasAttribute('data-chat') && document.getElementById('tawhub-embed-host');
                if (th && th.shadowRoot && th.shadowRoot.querySelector('.tw-launcher')) {
                    gtag('event', 'chat_open', { link_location: document.body.dataset.page || 'page' });
                    return;
                }
                gtag('event', 'whatsapp_click', {
                    link_location: a.classList.contains('x-wa') ? 'floating_button' : (document.body.dataset.page || 'page'),
                    transport_type: 'beacon'
                });
            }, true);
            @if(session('lead_sent'))
                gtag('event', 'generate_lead', { form_name: '{{ session('lead_sent') }}' });
            @endif
        </script>
    @endif

    <x-seo-meta :seo="$seo" />

    {{-- small icons made from the logo mark (the uploaded favicon was a 400 KB picture) + the phone home-screen app --}}
    <link rel="icon" type="image/png" sizes="32x32" href="/brand/icons/favicon-32.png">
    <link rel="apple-touch-icon" href="/brand/icons/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="E-Data 360">

    {{-- Thmanyah is served from the site itself; Alan Sans only draws the English logo word --}}
    <link rel="preload" href="/fonts/thmanyah/thmanyahsans-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/thmanyah/thmanyahsans-Bold.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alan+Sans:wght@600;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="x-body" data-page="{{ $page }}">
    <a class="x-skip" href="#main">{{ $locale === 'ar' ? 'انتقل للمحتوى' : 'Skip to content' }}</a>

    <x-e360.nav :companySettings="$companySettings" />

    <main id="main" class="x-main">
        {{ $slot }}
    </main>

    <x-e360.footer :companySettings="$companySettings" />

    <a class="x-wa" href="https://wa.me/{{ $cleanWhatsapp }}?text={{ urlencode(__('site.cta.wa_text')) }}" target="_blank" rel="noopener" aria-label="{{ __('site.cta.whatsapp') }}">
        <x-e360.icon name="whatsapp" />
    </a>

    {{-- our own chat button: always on screen (phones included); opens the Tawhub chat, or WhatsApp if Tawhub has not loaded on this device --}}
    <a class="x-chat" data-chat href="https://wa.me/{{ $cleanWhatsapp }}?text={{ urlencode(__('site.cta.wa_text')) }}" target="_blank" rel="noopener" aria-label="{{ app()->getLocale() === 'ar' ? 'مساعدك الذكي' : 'Your smart assistant' }}">
        <img src="/brand/icons/chat-bot-saudi.svg" alt="" width="40" height="40">
        <span>{{ app()->getLocale() === 'ar' ? 'مساعدك الذكي' : 'Smart assistant' }}</span>
    </a>

    @if($analyticsSettings && $analyticsSettings->gtm_enabled && $analyticsSettings->gtm_container_id)
        <script>
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $analyticsSettings->gtm_container_id }}');
        </script>
    @endif
    @if($analyticsSettings && $analyticsSettings->fb_pixel_enabled && $analyticsSettings->fb_pixel_id)
        <script>
            // Loaded only after cookie consent, same as the old layout
            function loadFacebookPixel() {
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $analyticsSettings->fb_pixel_id }}'); fbq('track', 'PageView');
            }
        </script>
    @endif
    <script>
        window.ANALYTICS_SITE_KEY = 'UoA5RqUCM3AnoV7icu8b8MP5zYan1wOa';
        window.ANALYTICS_API_URL = 'https://analytics.nafezly.com/api/analytics/track';
    </script>
    <script>
        // third-party scripts (analytics) wait until the page is loaded and the browser is idle
        (window.e360Later = window.e360Later || []).push('https://analytics.nafezly.com/js/analytics.js');
        addEventListener('load', function () {
            var go = function () { e360Later.forEach(function (src) { var s = document.createElement('script'); s.async = true; s.src = src; document.head.appendChild(s); }); };
            setTimeout(function () { (window.requestIdleCallback || function (f) { f(); })(go); }, 1500);
        });
    </script>
    {{-- Tawhub chat widget (added at the owner's request) --}}
    <script src="https://tawhub.com/embed/chat.js" data-widget="wgt_9fas5rs22x6lw9qgnpbfznouhh1tch4f" async></script>
    <script>
        // Tawhub chat: its own launcher is hidden and our .x-chat button opens it (so the button shows on every phone even when Tawhub is slow or blocked).
        // Our Saudi AI bot icon in its window, and on phones the window opens full screen above everything.
        (function () {
            var btn = document.querySelector('[data-chat]'), host = null;
            var fix = function (h) {
                host = h;
                if (!h.shadowRoot || h.shadowRoot.getElementById('tw-stack')) return;
                var st = document.createElement('style'); st.id = 'tw-stack';
                var side = document.documentElement.dir === 'rtl' ? 'right' : 'left', other = side === 'right' ? 'left' : 'right';
                st.textContent =
                    '.tw-launcher{display:none!important}' +
                    '.tw-avatar img{width:34px!important;height:34px!important;object-fit:contain!important}' +
                    '.tw-root{bottom:90px!important;' + side + ':22px!important;' + other + ':auto!important}' +
                    '.tw-panel{bottom:150px!important;' + side + ':22px!important;' + other + ':auto!important;max-height:calc(100vh - 170px)!important}' +
                    '@media (max-width:760px){' +
                    '.tw-root{bottom:calc(142px + env(safe-area-inset-bottom))!important;' + side + ':14px!important}' +
                    '.tw-panel{left:12px!important;right:12px!important;bottom:calc(200px + env(safe-area-inset-bottom))!important;max-height:calc(100vh - 220px)!important}}';
                h.shadowRoot.appendChild(st);
                var mark = '/brand/icons/chat-bot-saudi.svg';
                var swap = function () { h.shadowRoot.querySelectorAll('.tw-avatar img').forEach(function (i) { if (i.getAttribute('src') !== mark) i.src = mark; }); };
                swap(); new MutationObserver(swap).observe(h.shadowRoot, { childList: true, subtree: true });
                // hide our button while the chat window is open
                var root = h.shadowRoot.querySelector('.tw-root');
                if (root && btn) new MutationObserver(function () { btn.classList.toggle('is-hidden', root.classList.contains('tw-open')); }).observe(root, { attributes: true, attributeFilter: ['class'] });
            };
            var look = function () { var h = document.getElementById('tawhub-embed-host'); if (h) { fix(h); return true; } };
            if (!look()) new MutationObserver(function (m, o) { if (look()) o.disconnect(); }).observe(document.body, { childList: true });
            if (btn) btn.addEventListener('click', function (e) {
                var l = host && host.shadowRoot && host.shadowRoot.querySelector('.tw-launcher');
                if (!l) return; // Tawhub not loaded here: the link opens WhatsApp
                e.preventDefault(); l.click();
            });
        })();
    </script>
</body>
</html>
