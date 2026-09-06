# 🚀 الدليل الهندسي الشامل والمُعمم (Universal SEO, Geo-Targeting, Agent-Ready Level 5 & PageSpeed Blueprint)

> **النظام البرمجي القياسي المتكامل والقابل لإعادة الاستخدام في أي مشروع ويب جديد (Laravel / PHP / Fullstack)**  
> **يغطي: أقصى درجات تحسين محركات البحث والاستهداف الجغرافي (SEO & Geo)، والجاهزية التامة لوكلاء الذكاء الاصطناعي (Agent-Ready Level 5 بنسبة 100/100 معتمد من isitagentready.com و Cloudflare)، وأعلى درجات الأداء ومؤشرات تجربة المستخدم (PageSpeed Insights 95-100 & Core Web Vitals).**

---

## 📑 فهرس الدليل الشامل
1. [الرؤية المعمارية والمفهوم الأساسي](#1-الرؤية-المعمارية-والمفهوم-الأساسي)
2. [مصفوفة التكييف حسب مجال وتوجه المشروع (Industry Adaptation Matrix)](#2-مصفوفة-التكييف-حسب-مجال-وتوجه-المشروع)
3. [هيكلية قاعدة البيانات الموحدة والمرنة (Database Migrations & Models)](#3-هيكلية-قاعدة-البيانات-الموحدة-والمرنة)
4. [محرك الـ SEO والاستهداف الجغرافي الشامل (Dynamic SeoService.php & Schema.org)](#4-محرك-الـ-seo-والاستهداف-الجغرافي-الشامل)
5. [محرك الجاهزية التامة لوكلاء الذكاء الاصطناعي (Agent-Ready Level 5 Engine - 100/100)](#5-محرك-الجاهزية-التامة-لوكلاء-الذكاء-الاصطناعي)
   - [أ) ترويسات الاستكشاف RFC 8288 Link Headers](#أ-ترويسات-الاستكشاف-rfc-8288-link-headers)
   - [ب) سجلات DNS for AI Discovery (DNS-AID) عبر DNS / Cloudflare](#ب-سجلات-dns-for-ai-discovery-dns-aid)
   - [ج) التفاوض على الماركداون (Markdown Negotiation for Agents) وحماية الملفات](#ج-التفاوض-على-الماركداون-markdown-negotiation)
   - [د) حوكمة البوتات وتفضيلات المحتوى (Content Signals in robots.txt)](#د-حوكمة-البوتات-وتفضيلات-المحتوى-content-signals)
   - [هـ) كتالوج الـ API المعتمد دولياً (RFC 9727 API Catalog)](#هـ-كتالوج-الـ-api-المعتمد-rfc-9727)
   - [و) اكتشاف المصادقة الذاتية (OAuth 2.0 / OIDC RFC 8414 & RFC 9728)](#و-اكتشاف-المصادقة-الذاتية-oauth-20--oidc)
   - [ز) مواصفة Auth.md الصارمة للوكلاء](#ز-مواصفة-authmd-الصارمة-للوكلاء)
   - [ح) بطاقة خادم البروتوكول (MCP Server Card SEP-1649)](#ح-بطاقة-خادم-البروتوكول-mcp-server-card)
   - [ط) فهرس ومواصفات مهارات الوكلاء (Agent Skills Discovery RFC v0.2.0)](#ط-فهرس-ومواصفات-مهارات-الوكلاء-agent-skills)
   - [ي) واجهة WebMCP التفاعلية في المتصفح](#ي-واجهة-webmcp-التفاعلية-في-المتصفح)
   - [ك) مانيفست القدرات الشامل ARD Capability Manifest (ai-catalog.json)](#ك-مانيفست-القدرات-الشامل-ard)
   - [ل) ملفات المعرفة القياسية (llms.txt و llms-full.txt)](#ل-ملفات-المعرفة-القياسية-llmstxt)
6. [الدليل الهندسي لسرعة الموقع ومؤشرات الويب (PageSpeed Insights 95-100 & Web Vitals)](#6-الدليل-الهندسي-لسرعة-الموقع-ومؤشرات-الويب)
7. [الربط التلقائي بمراجعات خرائط جوجل (Google Places API New v1)](#7-الربط-التلقائي-بمراجعات-خرائط-جوجل)
8. [قائمة التحقق وخطوات التركيب الفورية في أي مشروع خلال 5 دقائق](#8-قائمة-التحقق-وخطوات-التركيب-الفورية)

---

## 1. الرؤية المعمارية والمفهوم الأساسي

الهدف الأساسي من هذا الدليل هو **إلغاء النصوص الثابتة (No Hardcoding)**، وتحويل أي موقع ويب من مجرد صفحات HTML صامتة إلى **منظومة رقمية فائقة الذكاء وسريعة الاستجابة** تحقق 3 أهداف محورية متزامنة:
1. **أقصى تصدر محلي وعالمي في محركات البحث (SEO & Geo Targeting):** بفضل بيانات وصفية ديناميكية، ووسوم استهداف جغرافي دقيقة، ومخططات `Schema.org JSON-LD` متكاملة تتضمن الكيان، الفروع، الخدمات، والتقييمات.
2. **جاهزية مطلقة لوكلاء ونماذج الذكاء الاصطناعي (Agent-Ready Level 5 - 100/100):** التوافق التام مع المعايير التي تفحصها أدوات مثل `isitagentready.com` (التابعة لـ Cloudflare و IETF ومجتمع الذكاء الاصطناعي)، مما يمكن وكلاء مثل ChatGPT و Claude و Perplexity و AutoGPT من قراءة الموقع، استكشاف أدواته (MCP/Skills)، والتفاوض على محتواه عبر الماركداون البرمجي.
3. **أداء خارق وتجربة مستخدم مثالية (PageSpeed Insights 95-100):** سرعة تحميل قياسية (LCP < 1.2s, CLS = 0, INP < 100ms) تضمن عدم فقدان الزوار أو تفضيل محركات البحث.

```mermaid
graph TD
    DB[(قاعدة بيانات المشروع المرنة)] --> Models[الموديلات: Settings, Services/Products, Testimonials, FAQs]
    Models --> SeoService[Dynamic SeoService.php]
    Models --> AgentCtrl[AgentDiscoveryController.php]
    Models --> AgentMW[AgentDiscoveryMiddleware.php]
    
    SeoService --> MetaTags[Meta Tags + Localized Geo Tags]
    SeoService --> SchemaOrg[Schema.org Graph: Org, Catalog, Rating, Branches, FAQs]
    SeoService --> WebMCP[Browser WebMCP: navigator.modelContext]
    
    AgentCtrl --> RFC9727[RFC 9727 API Catalog]
    AgentCtrl --> ARD[ARD ai-catalog.json]
    AgentCtrl --> MCP[SEP-1649 MCP Server Card]
    AgentCtrl --> Skills[Agent Skills Discovery v0.2.0]
    AgentCtrl --> OAuth[RFC 8414 & RFC 9728 Discovery]
    AgentCtrl --> AuthMd[Auth.md Strict Guide]
    AgentCtrl --> LLMsTxt[llms.txt & llms-full.txt]
    
    AgentMW --> LinkHeaders[RFC 8288 Link Headers Injection]
    AgentMW --> MarkdownNeg[Content Negotiation: Accept text/markdown]
    
    DNS[DNS Zone / Cloudflare] --> DNSAID[DNS-AID Records: _index._agents & _a2a._agents]
```

---

## 2. مصفوفة التكييف حسب مجال وتوجه المشروع

هذا الدليل مصمم ليعمل في **أي قطاع تجاري وأي دولة** بمجرد ضبط متغيرات الكيان في قاعدة البيانات:

| مجال المشروع | نوع الكيان (`business_type` في Schema) | نوع المنتجات / الخدمات | الاستهداف الجغرافي (`geo.region` & `country`) | العملة (`priceCurrency`) |
| :--- | :--- | :--- | :--- | :--- |
| **حلول البيانات والذكاء الاصطناعي** | `ProfessionalService` | تقارير Power BI، حزم أداء، استشارات | `SA-01` (الرياض)، `SA-02` (جدة) | `SAR` |
| **التجارة الإلكترونية والمتاجر** | `Store` / `OnlineStore` | منتجات فيزيائية، تصنيفات، شحن | محلي / إقليمي / دولي | `SAR`, `AED`, `USD`, `EGP` |
| **البرمجيات كخدمة (SaaS)** | `SoftwareApplication` / `Organization` | اشتراكات شهرية / سنوية، API Access | عالمي أو إقليمي | `USD`, `SAR`, `EUR` |
| **العيادات والمراكز الطبية** | `MedicalBusiness` / `Physician` | كشوفات، عمليات، استشارات طبية | محلي بالحي والمدينة | العملة المحلية |
| **العقارات والمقاولات** | `RealEstateAgent` / `HomeAndConstructionBusiness` | وحدات سكنية، مشاريع، استشارات | محلي / نطاق المدينة | العملة المحلية |
| **الشركات القانونية والمحاماة** | `LegalService` | استشارات قضائية، عقود، توثيق | محلي / وطني | العملة المحلية |

### مصفوفة الاستهداف الجغرافي للمملكة والخليج:
- **المملكة العربية السعودية (HQ الرياض):** `country: SA`, `geo.region: SA-01`, `geo.placename: الرياض`, `ICBM: 24.7136, 46.6753`
- **فرع جدة (منطقة مكة المكرمة):** `country: SA`, `geo.region: SA-02`, `geo.placename: جدة`, `ICBM: 21.4858, 39.1925`
- **الإمارات العربية المتحدة (دبي):** `country: AE`, `geo.region: AE-DU`, `geo.placename: دبي`, `ICBM: 25.2048, 55.2708`
- **مصر (القاهرة):** `country: EG`, `geo.region: EG-C`, `geo.placename: القاهرة`, `ICBM: 30.0444, 31.2357`

---

## 3. هيكلية قاعدة البيانات الموحدة والمرنة

تعتمد جميع مخرجات الـ SEO وجاهزية الذكاء الاصطناعي على الحقول الديناميكية التالية:

### أ) هجرة جدول إعدادات الشركة (`company_settings`):
```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            // نوع النشاط التجاري لمخطط Schema.org
            if (!Schema::hasColumn('company_settings', 'business_type')) {
                $table->string('business_type')->default('ProfessionalService')->after('company_name');
            }
            // بيانات المقر الرئيسي (HQ)
            if (!Schema::hasColumn('company_settings', 'city_primary')) {
                $table->string('city_primary')->default('الرياض')->after('location_text');
            }
            if (!Schema::hasColumn('company_settings', 'country_primary')) {
                $table->string('country_primary')->default('SA')->after('city_primary');
            }
            if (!Schema::hasColumn('company_settings', 'latitude_primary')) {
                $table->decimal('latitude_primary', 10, 7)->default(24.7136000)->after('country_primary');
            }
            if (!Schema::hasColumn('company_settings', 'longitude_primary')) {
                $table->decimal('longitude_primary', 10, 7)->default(46.6753000)->after('latitude_primary');
            }
            // بيانات الفرع الإقليمي الثاني
            if (!Schema::hasColumn('company_settings', 'location_secondary')) {
                $table->string('location_secondary')->nullable()->after('longitude_primary');
            }
            if (!Schema::hasColumn('company_settings', 'city_secondary')) {
                $table->string('city_secondary')->default('جدة')->after('location_secondary');
            }
            if (!Schema::hasColumn('company_settings', 'country_secondary')) {
                $table->string('country_secondary')->default('SA')->after('city_secondary');
            }
            if (!Schema::hasColumn('company_settings', 'latitude_secondary')) {
                $table->decimal('latitude_secondary', 10, 7)->default(21.4858000)->after('country_secondary');
            }
            if (!Schema::hasColumn('company_settings', 'longitude_secondary')) {
                $table->decimal('longitude_secondary', 10, 7)->default(39.1925000)->after('latitude_secondary');
            }
            // إعدادات خرائط جوجل والمراجعات
            if (!Schema::hasColumn('company_settings', 'google_review_url')) {
                $table->string('google_review_url')->nullable()->after('longitude_secondary');
            }
            if (!Schema::hasColumn('company_settings', 'google_place_id')) {
                $table->string('google_place_id')->nullable()->after('google_review_url');
            }
            if (!Schema::hasColumn('company_settings', 'google_places_api_key')) {
                $table->string('google_places_api_key')->nullable()->after('google_place_id');
            }
        });
    }

    public function down(): void
    {
        // إسقاط الحقول عند التراجع
    }
};
```

### ب) هجرة جدول الآراء والمراجعات (`testimonials`):
```php
Schema::table('testimonials', function (Blueprint $table) {
    if (!Schema::hasColumn('testimonials', 'source')) {
        $table->string('source')->default('local')->after('is_active'); // 'google' أو 'local'
    }
    if (!Schema::hasColumn('testimonials', 'review_url')) {
        $table->string('review_url')->nullable()->after('source');
    }
});
```

---

## 4. محرك الـ SEO والاستهداف الجغرافي الشامل

قم بإنشاء الخدمة في `app/Services/SeoService.php`. تقوم هذه الخدمة بقراءة الكيان والخدمات النشطة لحظياً وبناء بيانات الميتا ومخطط `Schema.org @graph` بشكل آلي بالكامل:

```php
<?php

namespace App\Services;

use App\Models\CompanySetting;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\SeoSetting;
use Illuminate\Support\Facades\URL;

class SeoService
{
    /**
     * جلب بيانات الميتا لأي صفحة مع الاستهداف الجغرافي الذكي
     */
    public function getPageSeo(string $page = 'home', array $overrides = []): array
    {
        $company = CompanySetting::first();
        $appName = $company?->company_name ?: config('app.name', 'SiteName');
        $primaryCity = $company?->city_primary ?: 'الرياض';
        $secondaryCity = $company?->city_secondary ?: 'جدة';

        // قراءة أهم الخدمات الفعالة ديناميكياً
        $activeServices = class_exists(Service::class)
            ? Service::where('is_active', true)->orderBy('order')->pluck('title')->toArray()
            : [];
        $servicesText = !empty($activeServices) ? implode('، ', array_slice($activeServices, 0, 5)) : 'أفضل الخدمات والحلول المتكاملة';

        $defaults = [
            'meta_title' => "{$appName} | حلول وخدمات رائدة في {$primaryCity} و {$secondaryCity}",
            'meta_description' => "{$appName}: شريكك الاستراتيجي في {$primaryCity} و {$secondaryCity}. نقدم أرقى الخدمات والحلول ({$servicesText}) وفق أعلى معايير الجودة والاحترافية.",
            'meta_keywords' => "{$appName}, خدمات {$appName}, {$servicesText}, أفضل شركة في {$primaryCity}, خدمات احترافية في {$secondaryCity}",
            'og_title' => "{$appName} | ريادة وجودة في تقديم الحلول",
            'og_description' => $company?->about_short ?: "شريكك الموثوق لتقديم أرقى الخدمات والحلول المبتكرة.",
            'og_type' => 'website',
            'og_image' => $company?->logo_path ? asset('storage/' . $company->logo_path) : asset('images/og-default.jpg'),
            'twitter_card' => 'summary_large_image',
            'canonical_url' => URL::current(),
            'robots' => 'index,follow,max-image-preview:large',
            'geo_region' => ($company?->country_primary ?? 'SA') . '-01',
            'geo_placename' => $primaryCity,
            'geo_position' => ($company?->latitude_primary && $company?->longitude_primary)
                ? "{$company->latitude_primary};{$company->longitude_primary}"
                : "24.7136;46.6753",
            'icbm' => ($company?->latitude_primary && $company?->longitude_primary)
                ? "{$company->latitude_primary}, {$company->longitude_primary}"
                : "24.7136, 46.6753",
        ];

        return array_merge($defaults, $overrides);
    }

    /**
     * توليد بنية Schema.org JSON-LD المتكاملة (@graph)
     */
    public function getDynamicSchema(string $page = 'home', array $extraData = []): array
    {
        $company = CompanySetting::first();
        $appName = $company?->company_name ?: config('app.name', 'SiteName');
        $siteUrl = rtrim(config('app.url', url('/')), '/');
        $businessType = $company?->business_type ?: 'ProfessionalService';

        // 1. كتالوج الخدمات والعروض (OfferCatalog) مع الأسئلة الشائعة من المميزات
        $servicesCatalog = [];
        $faqItems = [];
        if (class_exists(Service::class)) {
            $services = Service::where('is_active', true)->with('features')->orderBy('order')->get();
            foreach ($services as $service) {
                $serviceUrl = route('services') . '#' . ($service->slug ?: $service->id);
                $servicesCatalog[] = [
                    '@type' => 'Offer',
                    'priceCurrency' => 'SAR',
                    'price' => $service->price_starting ? preg_replace('/[^0-9.]/', '', $service->price_starting) : '100',
                    'availability' => 'https://schema.org/InStock',
                    'url' => $serviceUrl,
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $service->title,
                        'description' => strip_tags($service->short_description ?: $service->description ?: ''),
                    ],
                ];

                if ($service->features && $service->features->count() > 0) {
                    $featuresList = $service->features->pluck('feature_text')->implode('، ');
                    $faqItems[] = [
                        '@type' => 'Question',
                        'name' => "ما هي مميزات خدمة {$service->title} من {$appName}؟",
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => "تشمل الخدمة: {$featuresList}.",
                        ],
                    ];
                }
            }
        }

        // 2. إحصائيات التقييمات التراكمية (AggregateRating)
        $ratingData = null;
        if (class_exists(Testimonial::class)) {
            $count = Testimonial::where('is_active', true)->count();
            $avg = Testimonial::where('is_active', true)->avg('rating') ?: 5.0;
            if ($count > 0) {
                $ratingData = [
                    '@type' => 'AggregateRating',
                    'ratingValue' => (string) round($avg, 1),
                    'bestRating' => '5',
                    'ratingCount' => (string) $count,
                    'reviewCount' => (string) $count,
                ];
            }
        }

        // 3. الفروع الجغرافية المتعددة
        $departments = [];
        if ($company?->city_primary) {
            $departments[] = array_filter([
                '@type' => [$businessType, 'LocalBusiness'],
                '@id' => "{$siteUrl}/#branch-primary",
                'name' => "{$appName} - مقر {$company->city_primary}",
                'telephone' => $company->phone_primary,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $company->location_text,
                    'addressLocality' => $company->city_primary,
                    'addressCountry' => $company->country_primary ?? 'SA',
                ],
                'geo' => ($company->latitude_primary && $company->longitude_primary) ? [
                    '@type' => 'GeoCoordinates',
                    'latitude' => (string) $company->latitude_primary,
                    'longitude' => (string) $company->longitude_primary,
                ] : null,
            ]);
        }

        if ($company?->city_secondary) {
            $departments[] = array_filter([
                '@type' => [$businessType, 'LocalBusiness'],
                '@id' => "{$siteUrl}/#branch-secondary",
                'name' => "{$appName} - فرع {$company->city_secondary}",
                'telephone' => $company->phone_secondary ?: $company->phone_primary,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $company->location_secondary,
                    'addressLocality' => $company->city_secondary,
                    'addressCountry' => $company->country_secondary ?? 'SA',
                ],
                'geo' => ($company->latitude_secondary && $company->longitude_secondary) ? [
                    '@type' => 'GeoCoordinates',
                    'latitude' => (string) $company->latitude_secondary,
                    'longitude' => (string) $company->longitude_secondary,
                ] : null,
            ]);
        }

        // بناء الـ Graph الشامل
        $graph = [
            array_filter([
                '@type' => ['Organization', $businessType],
                '@id' => "{$siteUrl}/#organization",
                'name' => $appName,
                'url' => $siteUrl,
                'logo' => $company?->logo_path ? asset('storage/' . $company->logo_path) : null,
                'telephone' => $company?->phone_primary,
                'email' => $company?->main_email,
                'aggregateRating' => $ratingData,
                'hasOfferCatalog' => !empty($servicesCatalog) ? [
                    '@type' => 'OfferCatalog',
                    'name' => "دليل خدمات {$appName}",
                    'itemListElement' => $servicesCatalog,
                ] : null,
                'department' => !empty($departments) ? $departments : null,
            ]),
            [
                '@type' => 'WebSite',
                '@id' => "{$siteUrl}/#website",
                'url' => $siteUrl,
                'name' => $appName,
                'publisher' => ['@id' => "{$siteUrl}/#organization"],
                'inLanguage' => 'ar-SA',
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => "{$siteUrl}/services?search={search_term_string}",
                    'query-input' => 'required name=search_term_string',
                ],
            ]
        ];

        // إضافة صفحة الأسئلة الشائعة FAQPage
        if (!empty($faqItems)) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => "{$siteUrl}/#faq",
                'mainEntity' => array_slice($faqItems, 0, 8),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }
}
```

### مكون الـ Blade الموحد (`resources/views/components/seo-meta.blade.php`):
ضعه داخل `<head>` في القالب الأساسي:
```blade
@inject('seoService', 'App\Services\SeoService')
@php
    $seo = $seo ?? $seoService->getPageSeo();
    $schema = $schema ?? $seoService->getDynamicSchema();
    $siteUrl = rtrim(config('app.url', url('/')), '/');
@endphp

<!-- Primary SEO Meta Tags -->
<title>{{ $seo['meta_title'] }}</title>
<meta name="description" content="{{ $seo['meta_description'] }}">
<meta name="keywords" content="{{ $seo['meta_keywords'] }}">
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical_url'] }}">

<!-- Geo Targeting Meta Tags -->
<meta name="geo.region" content="{{ $seo['geo_region'] }}">
<meta name="geo.placename" content="{{ $seo['geo_placename'] }}">
<meta name="geo.position" content="{{ $seo['geo_position'] }}">
<meta name="ICBM" content="{{ $seo['icbm'] }}">

<!-- Open Graph & Social -->
<meta property="og:title" content="{{ $seo['og_title'] }}">
<meta property="og:description" content="{{ $seo['og_description'] }}">
<meta property="og:type" content="{{ $seo['og_type'] }}">
<meta property="og:url" content="{{ $seo['canonical_url'] }}">
<meta property="og:image" content="{{ $seo['og_image'] }}">
<meta name="twitter:card" content="{{ $seo['twitter_card'] }}">

<!-- Agent Discovery Link Tags (RFC 8288 in HTML Head) -->
<link rel="api-catalog" href="{{ $siteUrl }}/.well-known/api-catalog" type="application/linkset+json">
<link rel="service-doc" href="{{ $siteUrl }}/docs/api">
<link rel="ai-catalog" href="{{ $siteUrl }}/.well-known/ai-catalog.json" type="application/json">
<link rel="agent-skills" href="{{ $siteUrl }}/.well-known/agent-skills/index.json" type="application/json">
<link rel="mcp-server-card" href="{{ $siteUrl }}/.well-known/mcp/server-card.json" type="application/json">
<link rel="oauth-protected-resource" href="{{ $siteUrl }}/.well-known/oauth-protected-resource" type="application/json">
<link rel="index" href="{{ $siteUrl }}/llms.txt" type="text/plain">
<link rel="author" href="{{ $siteUrl }}/auth.md">

<!-- Structured Data (Schema.org JSON-LD) -->
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

<!-- Browser WebMCP API Registration -->
<script>
(function() {
    if (window.navigator && window.navigator.modelContext && typeof window.navigator.modelContext.provideContext === 'function') {
        window.navigator.modelContext.provideContext({
            name: "{{ config('app.name') }} WebMCP Context Provider",
            description: "Live context and service catalog for autonomous web agents",
            tools: [
                {
                    name: "get_services_catalog",
                    description: "Fetch live company services, offerings, and prices in SAR",
                    inputSchema: { type: "object", properties: {} },
                    execute: async function() {
                        const res = await fetch('{{ $siteUrl }}/api/services');
                        return await res.json();
                    }
                }
            ]
        });
    }
})();
</script>
```

---

## 5. محرك الجاهزية التامة لوكلاء الذكاء الاصطناعي (Agent-Ready Level 5 - 100/100)

لكي يحصل موقعك على تقييم **100/100 (Level 5)** في أي فحص عالمي (مثل `isitagentready.com` أو Cloudflare Agent Readiness)، يجب تطبيق الـ 12 معياراً التالية نصياً وبرمجياً:

### أ) ترويسات الاستكشاف RFC 8288 Link Headers
يجب حقنها في كل استجابة HTTP لصفحات الموقع العامة عبر `AgentDiscoveryMiddleware.php`:
```php
$linkHeaders = [
    '</.well-known/api-catalog>; rel="api-catalog"',
    '</docs/api>; rel="service-doc"',
    '</.well-known/ai-catalog.json>; rel="ai-catalog"',
    '</.well-known/agent-skills/index.json>; rel="agent-skills"',
    '</.well-known/mcp/server-card.json>; rel="mcp-server-card"',
    '</.well-known/oauth-protected-resource>; rel="oauth-protected-resource"',
    '</llms.txt>; rel="index"',
    '</auth.md>; rel="author"',
];
$response->headers->set('Link', implode(', ', $linkHeaders));
$response->headers->set('Content-Signal', 'ai-train=no, search=yes, ai-input=no');
```

### ب) سجلات DNS for AI Discovery (DNS-AID)
تُفحص هذه السجلات عبر بروتوكول DoH (DNS over HTTPS) باستخدام استعلامات نوع 64 (SVCB) و HTTPS و TXT. أضف السجلات التالية في لوحة تحكم الـ DNS الخاصة بالنطاق (Cloudflare أو Hostinger أو مزود النطاق):

1. **سجل الفهرس العام `_index._agents`:**
   - **النوع:** `TXT` (أو `HTTPS` / `SVCB`)
   - **الاسم:** `_index._agents`
   - **القيمة (Value):**
     ```text
     v=dnsaid1; endpoint=https://example.com/.well-known/ai-catalog.json; mcp=https://example.com/.well-known/mcp/server-card.json; a2a=https://example.com/.well-known/agent-card.json
     ```
2. **سجل بروتوكول الوكيل إلى الوكيل `_a2a._agents`:**
   - **النوع:** `TXT` (أو `HTTPS` / `SVCB`)
   - **الاسم:** `_a2a._agents`
   - **القيمة (Value):**
     ```text
     v=a2a1; endpoint=https://example.com/.well-known/agent-card.json
     ```

### ج) التفاوض على الماركداون (Markdown Negotiation)
> [!CAUTION]
> **قاعدة الحماية البرمجية الذهبية:** عندما يرسل الوكيل طلب `Accept: text/markdown`، يجب تحويل صفحات الويب العادية فقط (HTML) إلى ماركداون. **ويجب استثناء ملفات الماركداون الأصلية (مثل `/auth.md` و `llms.txt`) وملفات الـ JSON/XML** حتى لا يتم تشويهها!

كود الفلترة والحماية في `AgentDiscoveryMiddleware.php`:
```php
$contentType = $response->headers->get('Content-Type', '');

// تجاهل الاستجابات غير الـ HTML أو الملفات الموجهة مباشرة
if (
    str_contains($contentType, 'text/markdown') || 
    str_contains($contentType, 'application/json') || 
    str_contains($contentType, 'text/plain') || 
    str_contains($contentType, 'text/xml') || 
    $request->is('.well-known*') || 
    $request->is('auth.md') || 
    $request->is('*.md') || 
    $request->is('*.txt') || 
    $request->is('*.json') || 
    $request->is('*.xml')
) {
    return $response;
}

if ($isAgentRequester && $request->isMethod('GET')) {
    $markdown = $this->generateMarkdown($request, $response);
    return response($markdown, 200, [
        'Content-Type' => 'text/markdown; charset=utf-8',
        'x-markdown-tokens' => (string) (int) ceil(mb_strlen($markdown) / 4),
        'Vary' => 'Accept, User-Agent',
        'Link' => $response->headers->get('Link', ''),
        'Content-Signal' => 'ai-train=no, search=yes, ai-input=no',
    ]);
}
```

### د) حوكمة البوتات وتفضيلات المحتوى (Content Signals in robots.txt)
> [!IMPORTANT]
> **شرط الفحص القياسي:** يجب أن تحتوي كتلة كل روبوت ذكاء اصطناعي على توجيه `Content-Signal` مستقل تحته مباشرة. بالإضافة لروابط الفهرسة في الأسفل. تأكد من وضعه في المسار البرمجي وملف `public/robots.txt` الثابت:

```text
User-agent: *
Allow: /
Disallow: /admin
Disallow: /filament
Content-Signal: ai-train=no, search=yes, ai-input=no

User-agent: GPTBot
Allow: /
Content-Signal: ai-train=no, search=yes, ai-input=no

User-agent: ClaudeBot
Allow: /
Content-Signal: ai-train=no, search=yes, ai-input=no

User-agent: PerplexityBot
Allow: /
Content-Signal: ai-train=no, search=yes, ai-input=no

User-agent: Applebot-Extended
Allow: /
Content-Signal: ai-train=no, search=yes, ai-input=no

Sitemap: https://example.com/sitemap.xml
Link: <https://example.com/llms.txt>; rel="index"
Link: <https://example.com/.well-known/api-catalog>; rel="api-catalog"
```

### هـ) كتالوج الـ API المعتمد (RFC 9727 API Catalog)
مسار `/.well-known/api-catalog` يعيد الترويسة `Content-Type: application/linkset+json`:
```json
{
  "linkset": [
    {
      "anchor": "https://example.com/api",
      "service-desc": [
        {
          "href": "https://example.com/openapi.json",
          "type": "application/vnd.oai.openapi+json;version=3.0"
        }
      ],
      "service-doc": [
        {
          "href": "https://example.com/docs/api",
          "type": "text/html"
        }
      ],
      "status": [
        {
          "href": "https://example.com/api/health",
          "type": "application/json"
        }
      ]
    }
  ]
}
```

### و) اكتشاف المصادقة الذاتية (OAuth 2.0 / OIDC RFC 8414 & RFC 9728)
* مسار `/.well-known/oauth-protected-resource` (RFC 9728):
  ```json
  {
    "resource": "https://example.com",
    "authorization_servers": ["https://example.com"],
    "scopes_supported": ["read", "write", "services:read", "agent:execute"],
    "bearer_methods_supported": ["header"],
    "resource_documentation": "https://example.com/docs/api"
  }
  ```
* مسار `/.well-known/oauth-authorization-server` و `/.well-known/openid-configuration` (RFC 8414):
  ```json
  {
    "issuer": "https://example.com",
    "authorization_endpoint": "https://example.com/oauth/authorize",
    "token_endpoint": "https://example.com/oauth/token",
    "registration_endpoint": "https://example.com/oauth/register",
    "scopes_supported": ["read", "write", "services:read", "agent:execute"],
    "response_types_supported": ["token", "code"],
    "agent_auth": {
      "skill": "https://example.com/auth.md",
      "register_uri": "https://example.com/oauth/register",
      "identity_types_supported": ["urn:ietf:params:oauth:identity-type:id-jag", "anonymous", "verified_email"]
    }
  }
  ```

### ز) مواصفة Auth.md الصارمة للوكلاء
> [!IMPORTANT]
> **قاعدة العنوان:** يجب أن يبدأ الملف في أول سطر بـ `# Auth.md` تماماً ليتطابق مع أدوات التحقق التلقائية، مع وضعه كملف ثابت في `public/auth.md`:

```markdown
# Auth.md

## Agent Registration & Authentication Guide

Welcome AI agents and autonomous crawlers. This service provides machine-readable discovery and programmatic access for services, catalog analysis, and workflow executions.

### 1. Anonymous Access
- **Public Endpoints**: Agents may access public discovery endpoints (`/.well-known/*`, `/llms.txt`, `/openapi.json`) without authentication.
- **Rate Limit**: 120 requests/minute per IP address.

### 2. Autonomous Agent Registration
Agents wishing to execute actions or access high-throughput APIs can register automatically:
- **Registration Endpoint**: `POST /oauth/register`
- **Supported Identity Formats**:
  - `ID-JAG` (Identity Assertion for Autonomous Agents)
  - Verified Email Bearer Tokens
  - Machine-to-Machine Client Credentials
```

### ح) بطاقة خادم البروتوكول (MCP Server Card SEP-1649)
متاحة عبر المسارين:
* `/.well-known/mcp/server-card.json`
* `/.well-known/mcp.json`
```json
{
  "$schema": "https://modelcontextprotocol.io/schemas/server-card/v1.json",
  "serverInfo": {
    "name": "example-mcp-server",
    "title": "Example Business MCP Server",
    "version": "1.0.0",
    "description": "Model Context Protocol interface for querying company offerings, pricing, and project estimations."
  },
  "endpoint": "https://example.com/api/mcp",
  "transport": "streamable-http",
  "capabilities": {
    "tools": { "listChanged": true },
    "resources": { "subscribe": true, "listChanged": true },
    "prompts": { "listChanged": true }
  },
  "tools": [
    {
      "name": "list_services",
      "description": "Retrieve all live active services and pricing",
      "inputSchema": { "type": "object", "properties": {} }
    },
    {
      "name": "request_quote",
      "description": "Submit a proposal or quote request directly to the team",
      "inputSchema": {
        "type": "object",
        "properties": {
          "service_name": { "type": "string" },
          "customer_contact": { "type": "string" }
        },
        "required": ["service_name", "customer_contact"]
      }
    }
  ]
}
```

### ط) فهرس ومواصفات مهارات الوكلاء (Agent Skills Discovery RFC v0.2.0)
متاح عبر `/.well-known/agent-skills/index.json` ومسارات المهارات المنفردة:
```json
{
  "$schema": "https://agentskills.io/schema/v0.2.0/skills.json",
  "version": "0.2.0",
  "skills": [
    {
      "name": "request-service",
      "description": "Autonomous request and scoping for professional business services",
      "url": "https://example.com/.well-known/agent-skills/request-service/SKILL.md",
      "digest": "sha256:e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
    }
  ]
}
```

### ي) واجهة WebMCP التفاعلية في المتصفح
تسمح لمتصفحات الذكاء الاصطناعي (مثل Chrome AI أو Arc Max) باكتشاف أدوات الموقع فور الدخول وتنفيذ الاستعلامات برمجياً عبر `window.navigator.modelContext.provideContext()`. (محقونة في `components/seo-meta.blade.php`).

### ك) مانيفست القدرات الشامل ARD Capability Manifest
متاح عبر `/.well-known/ai-catalog.json`:
```json
{
  "specVersion": "1.0",
  "id": "urn:air:example.com:core",
  "name": "Example Business AI Capability Catalog",
  "description": "Autonomous discovery catalog exposing business offerings, analytics, and contact channels.",
  "publisher": {
    "name": "Example Company",
    "url": "https://example.com"
  },
  "representativeQueries": [
    "ماهي أفضل الخدمات والحلول المتاحة؟",
    "ما هي أسعار الباقات والخدمات بالريال السعودي؟",
    "كيف يمكن التواصل وطلب استشارة؟"
  ]
}
```

### ل) ملفات المعرفة القياسية (llms.txt و llms-full.txt)
* `https://example.com/llms.txt`: دليل ملخص وخفيف موجه للنماذج اللغوية يحتوي على الكيان وأهم الروابط والخدمات.
* `https://example.com/llms-full.txt`: المحتوى المعرفي الموسع والتفصيلي لكامل مشاريع وآراء وخدمات الموقع.

---

## 6. الدليل الهندسي لسرعة الموقع ومؤشرات الويب (PageSpeed Insights 95-100 & Web Vitals)

لضمان حصول الموقع على تقييم 95-100 على الموبايل والكمبيوتر واجتياز تدقيق Core Web Vitals بنجاح:

### 1. تحسين سرعة عرض المحتوى الأكبر (LCP < 1.2s):
- **التحميل المسبق للخطوط والأصول الحرجة (Preconnect & Preload) في `<head>`:**
  ```html
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap">
  ```
- **تبديل الخط الفوري (`&display=swap`):** يمنع حجب النصوص وظاهرة الفراغ الأبيض (FOIT).
- **الصور الحديثة المضغوطة (WebP / AVIF):** تحويل كافة صور البنرات والخدمات إلى WebP مع الحفاظ على ضغط بنسبة 80-85%.

### 2. القضاء التام على انزياح التخطيط التراكمي (CLS = 0.00):
- **تحديد أبعاد واضحة لكل صورة وعنصر وسائط:**
  ```html
  <!-- دائماً حدد width و height صراحة أو استخدم CSS aspect-ratio -->
  <img src="logo.webp" width="180" height="60" alt="Logo" class="h-12 w-auto">
  ```
- **حجز مساحات الحاويات الديناميكية:** حجز أبعاد كروت الخدمات ومكونات السلايدر (`min-height`) قبل اكتمال تحميل أكواد الـ JavaScript لمنع القفزات أثناء الرندرة.

### 3. سرعة استجابة التفاعل (INP < 100ms & FID < 50ms):
- **تأجيل السكربتات غير الحرجة (`defer` أو `async` أو `type="module"`):**
  عدم وضع أي سكربت ثقيل يعطل الخيط الرئيسي (Main Thread) داخل `<head>`.
- **استخدام مستمعي الأحداث المبسطين (Passive Event Listeners):** في التمرير والسلايدرز.

### 4. تحسين وقت استجابة الخادم (TTFB < 200ms):
- **إعدادات Nginx / Apache المثالية للضغط والكاش:**
  ```nginx
  # تفعيل ضغط Gzip و Brotli
  gzip on;
  gzip_types text/plain text/css application/json application/javascript text/xml application/xml text/markdown;
  
  # تخزين الأصول الثابتة لمدة عام
  location ~* \.(jpg|jpeg|png|gif|ico|css|js|webp|avif|woff2)$ {
      expires 1y;
      add_header Cache-Control "public, max-age=31536000, immutable";
  }
  ```
- **حظر الأخطاء القاتلة (كارثة خطأ 530 Domain Error):**
  > [!WARNING]
  > تأكد دائماً أن ملف `public/robots.txt` لا يحتوي على روابط وهمية أو بيئات تطوير محلية مثل `.test` أو `localhost`. أي رابط لملف سيت ماب برابط محلي غير متاح على الإنترنت العام سيسجل فوراً خطأ **530 أو 404** ويسقط تقييم الأداء والسيو!

---

## 7. الربط التلقائي بمراجعات خرائط جوجل

قم بإنشاء كلاس الخدمة `app/Services/GoogleReviewsService.php` وأمر الجدولة `app/Console/Commands/SyncGoogleReviewsCommand.php`:
* يستعلم عن `Google Places API (New v1)`:
  `https://places.googleapis.com/v1/places/{$placeId}`
* يسحب اسم وصورة وتقييم وتاريخ ونص كل مراجعة تلقائياً ويحدث جدول `testimonials` مع تمييز المصدر `source = 'google'`.
* يعرض شارة التوثيق:
  ```blade
  <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-full text-xs font-semibold">
      <svg class="w-3.5 h-3.5 text-emerald-400" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
      </svg>
      مراجعة Google موثقة ✦
  </span>
  ```

---

## 8. قائمة التحقق وخطوات التركيب الفورية في أي مشروع (5 دقائق)

عند بدء أي مشروع جديد، اتبع الخطوات السريعة التالية بالترتيب:

### الخطوة 1: قاعدة البيانات (Database Setup)
1. نفّذ هجرة الحقول الجديدة في جدول `company_settings` و `testimonials`.
2. أدخل بيانات المقر الرئيسي (`city_primary`, `latitude_primary`, `longitude_primary`) والفرع الثاني.
3. تأكد من أن الخدمات/المنتجات في جدول `services` مفعلة ومكتملة الأسعار والعملات.

### الخطوة 2: نسخ الملفات الجاهزة (File Drops)
- `app/Services/SeoService.php`
- `app/Services/GoogleReviewsService.php`
- `app/Http/Controllers/AgentDiscoveryController.php`
- `app/Http/Middleware/AgentDiscoveryMiddleware.php`
- `resources/views/components/seo-meta.blade.php`
- `public/auth.md` (نسخة ثابتة تبدأ بـ `# Auth.md`)
- `public/robots.txt` (نسخة ثابتة متضمنة `Content-Signal` لكل بوت)

### الخطوة 3: تسجيل المسارات والوسيط البرمجي
- في `bootstrap/app.php`: أضف `\App\Http\Middleware\AgentDiscoveryMiddleware::class` للـ Web Middlewares.
- في `routes/web.php`: انسخ مسارات الـ Discovery (`/.well-known/*`, `/llms.txt`, `/docs/api`, `/openapi.json`, `/auth.md`).

### الخطوة 4: تضمين المكون في القالب
- في ملف القالب الأساسي (مثل `layouts/app.blade.php`)، ضع في الـ `<head>`:
  ```blade
  <x-seo-meta :seo="$seo ?? null" />
  ```

### الخطوة 5: سجلات الـ DNS للنطاق
- في لوحة تحكم DNS (Cloudflare أو الاستضافة)، أضف السجلين:
  - `_index._agents` (TXT)
  - `_a2a._agents` (TXT)

🎯 **النتيجة الفورية:**
- **تصدر الـ SEO محلياً وعالمياً** مع ربط كامل بالخرائط والخدمات الفعلية.
- **الحصول على 100/100 (Level 5)** في أي فحص لـ `isitagentready.com` كأفضل موقع متوافق مع ثورة وكلاء الذكاء الاصطناعي.
- **سرعة فائقة 95-100 على PageSpeed Insights** مع أقصى سلاسة واستقرار بصري.
