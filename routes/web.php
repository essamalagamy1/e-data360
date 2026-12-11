<?php

use App\Http\Controllers\AgentDiscoveryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DesignRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SeoPageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TestimonialController;
use App\Services\GoogleReviewsService;
use Illuminate\Support\Facades\Route;

// Old language button / old shared links: send the visitor to the same page in the chosen language.
// (The language now lives in the address: Arabic at the root, English under /en.)
Route::get('/lang/{locale}', function (string $locale) {
    $back = parse_url((string) url()->previous(), PHP_URL_PATH) ?: '/';
    $ar = \App\Support\Locale::toAr($back);
    if (! \App\Support\Locale::localizable($ar)) {
        $ar = '/';
    }

    return redirect($locale === 'en' ? \App\Support\Locale::toEn($ar) : $ar);
})->name('lang.switch');

// Public pages: registered twice, under /en (route names "en.…") and at the root in Arabic.
// The Arabic set comes last so route('services') builds the Arabic address; SetLocale adds /en on English pages.
$site = function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about-us', [PageController::class, 'about'])->name('about');
    Route::get('/services', [PageController::class, 'services'])->name('services');
    Route::get('/services/{page}', [SeoPageController::class, 'service'])->name('services.show');
    Route::get('/sectors/{sector}', [SeoPageController::class, 'sector'])->name('sectors.show');
    Route::get('/portfolio', [ProjectController::class, 'index'])->name('portfolio');
    Route::get('/careers', [JobApplicationController::class, 'create'])->name('careers.create');
    Route::post('/careers', [JobApplicationController::class, 'store'])->name('careers.store');
    Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/request-a-design', [DesignRequestController::class, 'create'])->name('request-design.create');
    Route::post('/request-a-design', [DesignRequestController::class, 'store'])->name('request-design.store');
    Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
    // The contact message form is closed (bot messages); visitors use the design request or WhatsApp instead.
    Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
    Route::get('/terms-conditions', [PageController::class, 'terms'])->name('terms');
    Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('/add-testimonial', [TestimonialController::class, 'create'])->name('testimonial.create');
    Route::post('/add-testimonial', [TestimonialController::class, 'store'])->name('testimonial.store');

    // Articles/Blog. Articles whose address was renamed (readable English slugs) move there for good.
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
    Route::get('/articles/{old}', function (string $old) {
        return redirect()->route('articles.show', config('seo.article_redirects')[$old], 301);
    })->whereIn('old', array_keys(config('seo.article_redirects')));
    Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
};
Route::prefix('en')->name('en.')->group($site);
$site();

// Google Reviews Sync Route
Route::get('/sync-google-reviews', function (GoogleReviewsService $service) {
    $result = $service->syncReviews();
    return response()->json($result);
})->name('reviews.sync');

// AI Agent Discovery & Protocol Endpoints (Agent-Ready Level 5)
Route::get('/.well-known/api-catalog', [AgentDiscoveryController::class, 'apiCatalog'])->name('wellknown.api-catalog');
Route::get('/.well-known/ai-catalog.json', [AgentDiscoveryController::class, 'aiCatalog'])->name('wellknown.ai-catalog');
Route::get('/.well-known/mcp/server-card.json', [AgentDiscoveryController::class, 'mcpServerCard'])->name('wellknown.mcp.card');
Route::get('/.well-known/mcp.json', [AgentDiscoveryController::class, 'mcpServerCard'])->name('wellknown.mcp.json');
Route::get('/.well-known/agent-skills/index.json', [AgentDiscoveryController::class, 'agentSkillsIndex'])->name('wellknown.agent-skills.index');
Route::get('/.well-known/agent-skills/{skill}/SKILL.md', [AgentDiscoveryController::class, 'agentSkillFile'])->name('wellknown.agent-skills.file');
Route::get('/.well-known/oauth-protected-resource', [AgentDiscoveryController::class, 'oauthProtectedResource'])->name('wellknown.oauth-protected-resource');
Route::get('/.well-known/oauth-authorization-server', [AgentDiscoveryController::class, 'oauthAuthorizationServer'])->name('wellknown.oauth-authorization-server');
Route::get('/.well-known/openid-configuration', [AgentDiscoveryController::class, 'oauthAuthorizationServer'])->name('wellknown.openid-configuration');
Route::get('/.well-known/jwks.json', [AgentDiscoveryController::class, 'jwks'])->name('wellknown.jwks');
Route::get('/.well-known/agent-card.json', [AgentDiscoveryController::class, 'agentCard'])->name('wellknown.agent-card');
Route::get('/.well-known/agent-readiness.json', [AgentDiscoveryController::class, 'agentReadiness'])->name('wellknown.agent-readiness');

// Machine-readable documentation and specifications
Route::get('/auth.md', [AgentDiscoveryController::class, 'authMd'])->name('agent.auth-md');
Route::get('/llms.txt', [AgentDiscoveryController::class, 'llmsTxt'])->name('agent.llms-txt');
Route::get('/llms-full.txt', [AgentDiscoveryController::class, 'llmsFullTxt'])->name('agent.llms-full');
Route::get('/openapi.json', [AgentDiscoveryController::class, 'openApi'])->name('api.openapi');
Route::get('/docs/api', [AgentDiscoveryController::class, 'apiDocs'])->name('api.docs');
Route::get('/api/health', [AgentDiscoveryController::class, 'health'])->name('api.health');

// SEO Sitemaps
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-pages.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');
Route::get('/sitemap-services.xml', [SitemapController::class, 'services'])->name('sitemap.services');
Route::get('/sitemap-projects.xml', [SitemapController::class, 'projects'])->name('sitemap.projects');
Route::get('/sitemap-articles.xml', [SitemapController::class, 'articles'])->name('sitemap.articles');

// Dynamic robots.txt with Content Signals
Route::get('/robots.txt', function () {
    $siteUrl = rtrim(config('app.url', url('/')), '/');
    
    $content = "User-agent: *\n";
    $content .= "Allow: /\n";
    $content .= "Disallow: /admin\n";
    $content .= "Disallow: /filament\n";
    $content .= "Content-Signal: ai-train=no, search=yes, ai-input=yes\n\n";

    $content .= "User-agent: GPTBot\n";
    $content .= "Allow: /\n";
    $content .= "Content-Signal: ai-train=no, search=yes, ai-input=yes\n\n";

    $content .= "User-agent: ClaudeBot\n";
    $content .= "Allow: /\n";
    $content .= "Content-Signal: ai-train=no, search=yes, ai-input=yes\n\n";

    $content .= "User-agent: PerplexityBot\n";
    $content .= "Allow: /\n";
    $content .= "Content-Signal: ai-train=no, search=yes, ai-input=yes\n\n";

    $content .= "User-agent: Applebot-Extended\n";
    $content .= "Allow: /\n";
    $content .= "Content-Signal: ai-train=no, search=yes, ai-input=yes\n\n";

    $content .= "Sitemap: {$siteUrl}/sitemap.xml\n";
    $content .= "Sitemap: {$siteUrl}/sitemap-services.xml\n";
    $content .= "Sitemap: {$siteUrl}/sitemap-projects.xml\n";
    $content .= "Sitemap: {$siteUrl}/sitemap-articles.xml\n";
    $content .= "Link: <{$siteUrl}/llms.txt>; rel=\"index\"\n";
    $content .= "Link: <{$siteUrl}/.well-known/api-catalog>; rel=\"api-catalog\"\n";

    return response($content, 200, [
        'Content-Type' => 'text/plain; charset=utf-8',
        'Content-Signal' => 'ai-train=no, search=yes, ai-input=yes',
    ]);
})->name('robots');
