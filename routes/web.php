<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Middleware\AllowProductPages;
use App\Support\FormGuard;
use App\Support\Seo;
use Illuminate\Support\Facades\Route;

/*
 * Static pages. The route name is also the view name (resources/views/pages).
 * route name => [URL, URL of the page on the old plain-PHP site]
 */
$pages = [
    'home' => ['/', 'index.php'],
    'about' => ['about', 'about.php'],
    'how-it-works' => ['how-it-works', 'how-it-works.php'],
    'integrations' => ['integrations', 'integrations.php'],
    'contact' => ['contact-us', 'contact_us.php'],
    'book-call' => ['book-call', 'book-call.php'],
    'faq' => ['faq', 'faq.php'],
    'privacy' => ['privacy', 'privacy.php'],
    'terms' => ['terms', 'terms.php'],

    'services.index' => ['services', 'services.php'],
    'services.ai-automation' => ['services/ai-automation', 'service-custom-ai-agents.php'],
    'services.workflow-automation' => ['services/workflow-automation', 'service-details.php'],
    'services.ai-chat-voice-agents' => ['services/ai-chat-voice-agents', 'service-ai-chatbots.php'],
    'services.software-development' => ['services/software-development', 'service-custom-ai-development.php'],
    'services.web-design-development' => ['services/web-design-development', 'service-marketing-automation.php'],
    'services.mobile-app-development' => ['services/mobile-app-development', 'service-ai-voice-agents.php'],
    'services.cybersecurity' => ['services/cybersecurity', 'service-document-processing.php'],
    'services.crm-erp-solutions' => ['services/crm-erp-solutions', 'service-crm-sales-automation.php'],
    'services.api-system-integration' => ['services/api-system-integration', 'service-ai-analytics-reporting.php'],

    'careers.index' => ['careers', 'careers.php'],
    'careers.project-manager' => ['careers/project-manager', 'job-project-manager.php'],
    'careers.software-engineer' => ['careers/software-engineer', 'job-software-engineer.php'],
];

foreach ($pages as $name => [$uri, $oldUri]) {
    Route::view($uri, "pages.{$name}")->name($name);

    // Keep old links and search results working. "/index.php" is Laravel's own front controller.
    if ($name !== 'home') {
        Route::permanentRedirect($oldUri, '/'.$uri);
    }
}

// Pages that were removed.
Route::permanentRedirect('coming-soon.php', '/');
Route::permanentRedirect('job-automation-strategist.php', '/careers');

Route::get('sitemap.xml', fn () => response()->view('sitemap')->header('Content-Type', 'application/xml'));
Route::get('robots.txt', fn () => response("User-agent: *\nDisallow: /up\n\nSitemap: ".Seo::url('home')."sitemap.xml\n")
    ->header('Content-Type', 'text/plain'));

Route::post('enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:forms')
    ->name('enquiries.store');

// Forms on the product subdomains (see the products/ folder).
Route::get('form-token', fn () => response()->json([
    'token' => FormGuard::token(),
    'turnstile' => FormGuard::turnstileEnabled() ? config('services.turnstile.site_key') : null,
])->header('Cache-Control', 'no-store'))->middleware('throttle:60,1');

Route::post('product-enquiries', [EnquiryController::class, 'store'])
    ->middleware([AllowProductPages::class, 'throttle:forms']);

// Unknown URLs go through the web middleware so the forms on the 404 page get a CSRF token.
Route::fallback(fn () => abort(404));
