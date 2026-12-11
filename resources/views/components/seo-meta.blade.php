@props(['seo' => null])

@php
    $seoData = app(\App\Services\SeoService::class)->meta(\App\Support\Locale::page(), $seo);

    // Active services for WebMCP tools
    $activeServicesForMcp = \App\Models\Service::where('is_active', true)
        ->get(['id', 'title', 'slug', 'duration', 'short_description'])
        ->toArray();

    $company = \App\Models\CompanySetting::first();
    $siteUrl = rtrim(config('app.url', url('/')), '/');
@endphp

{{-- =========================================================================
     1. Title, description, canonical and the page in the other language
     ========================================================================= --}}
<title>{{ $seoData['title'] }}</title>
<meta name="description" content="{{ $seoData['description'] }}">
<meta name="robots" content="{{ $seoData['robots'] }}">
<link rel="canonical" href="{{ $seoData['canonical'] }}">
@foreach($seoData['alternates'] as $lang => $href)
<link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}">
@endforeach
@if($seoData['gsc'])
<meta name="google-site-verification" content="{{ $seoData['gsc'] }}">
@endif

{{-- =========================================================================
     2. Where we are (Saudi Arabia)
     ========================================================================= --}}
<meta name="geo.region" content="SA">
<meta name="geo.placename" content="{{ $company?->city_primary ?: 'الرياض' }}">

{{-- =========================================================================
     3. Sharing card (WhatsApp, LinkedIn, X…)
     ========================================================================= --}}
<meta property="og:site_name" content="E-Data 360">
<meta property="og:title" content="{{ $seoData['title'] }}">
<meta property="og:description" content="{{ $seoData['description'] }}">
<meta property="og:type" content="{{ $seoData['type'] }}">
<meta property="og:url" content="{{ $seoData['canonical'] }}">
<meta property="og:image" content="{{ $seoData['image'] }}">
<meta property="og:image:alt" content="{{ $seoData['image_alt'] }}">
<meta property="og:locale" content="{{ $seoData['og_locale'] }}">
<meta property="og:locale:alternate" content="{{ $seoData['og_locale'] === 'ar_SA' ? 'en_US' : 'ar_SA' }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoData['title'] }}">
<meta name="twitter:description" content="{{ $seoData['description'] }}">
<meta name="twitter:image" content="{{ $seoData['image'] }}">

{{-- =========================================================================
     5. AI Agent Discovery & Protocol Links (RFC 8288, WebMCP, ARD, SEP-1649)
     ========================================================================= --}}
<link rel="alternate" type="text/markdown" href="{{ url()->current() }}" title="Markdown Version for AI Agents">
<link rel="api-catalog" type="application/linkset+json" href="{{ url('/.well-known/api-catalog') }}">
<link rel="service-desc" type="application/json" href="{{ url('/.well-known/ai-catalog.json') }}">
<link rel="service-desc" type="application/mcp-server-card+json" href="{{ url('/.well-known/mcp/server-card.json') }}">
<link rel="agent-card" type="application/json" href="{{ url('/.well-known/agent-card.json') }}">
<link rel="oauth-protected-resource" type="application/json" href="{{ url('/.well-known/oauth-protected-resource') }}">
<link rel="index" type="text/plain" href="{{ url('/llms.txt') }}">
<link rel="author" type="text/markdown" href="{{ url('/auth.md') }}">

{{-- =========================================================================
     6. Schema.org graph (organisation, site, page, breadcrumb + the page's own item)
     ========================================================================= --}}
<script type="application/ld+json">
{!! json_encode($seoData['graph'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>

{{-- =========================================================================
     7. WebMCP Browser AI Agent API Integration
     ========================================================================= --}}
<script>
(function() {
    const servicesCatalog = @json($activeServicesForMcp);
    const siteConfig = {
        siteUrl: "{{ $siteUrl }}",
        phone: "{{ $company?->phone_primary ?: '+966 55 397 0641' }}",
        whatsapp: "{{ $company?->whatsapp_number ?: '966553970641' }}",
        email: "{{ $company?->main_email ?: 'work@e-data360.com' }}",
        headquarters: "{{ $company?->location_text ?: 'الرياض - طريق الملك فهد' }}"
    };

    const webMcpTools = [
        {
            name: "get_services_catalog",
            description: "Retrieve E-DATA360 active data analytics services, Excel & Power BI dashboard solutions.",
            inputSchema: {
                type: "object",
                properties: {
                    query: { type: "string", description: "Optional filter keyword (e.g., excel, power bi, kpi, course)" }
                }
            },
            execute: async function(params) {
                const q = (params && params.query) ? params.query.toLowerCase() : '';
                const filtered = q ? servicesCatalog.filter(s => s.title.toLowerCase().includes(q) || s.slug.includes(q)) : servicesCatalog;
                return {
                    status: "success",
                    services: filtered,
                    total: filtered.length
                };
            }
        },
        {
            name: "request_dashboard_quote",
            description: "Direct user or AI agent to submit a dashboard design inquiry for Excel or Power BI.",
            inputSchema: {
                type: "object",
                required: ["service_name"],
                properties: {
                    service_name: { type: "string", description: "Name of the service (e.g. لوحات تحكم Excel)" },
                    phone: { type: "string", description: "Contact telephone or WhatsApp" }
                }
            },
            execute: async function(params) {
                const targetUrl = siteConfig.siteUrl + "/request-a-design?service=" + encodeURIComponent(params.service_name || '');
                return {
                    status: "ready",
                    submission_url: targetUrl,
                    whatsapp_direct: "https://wa.me/" + siteConfig.whatsapp,
                    message: "تم تجهيز طلب عرض السعر لخدمة: " + (params.service_name || 'لوحة تحكم')
                };
            }
        },
        {
            name: "get_company_contact",
            description: "Get E-DATA360 official contact channels in Saudi Arabia.",
            inputSchema: { type: "object" },
            execute: async function() {
                return {
                    status: "success",
                    company: "E-DATA360",
                    headquarters: siteConfig.headquarters,
                    phone: siteConfig.phone,
                    whatsapp: "+" + siteConfig.whatsapp,
                    email: siteConfig.email
                };
            }
        }
    ];

    // Initialize WebMCP if supported by browser/agent host
    if (window.navigator && window.navigator.modelContext && typeof window.navigator.modelContext.provideContext === 'function') {
        try {
            window.navigator.modelContext.provideContext({
                tools: webMcpTools
            });
            console.log('[WebMCP] E-DATA360 tools registered successfully with host context.');
        } catch (e) {
            console.warn('[WebMCP] Host provideContext error:', e);
        }
    } else {
        // Expose on window for browser-level agent extensions and DOM testing
        window.__webmcp = {
            tools: webMcpTools,
            version: "1.0.0"
        };
    }
})();
</script>
