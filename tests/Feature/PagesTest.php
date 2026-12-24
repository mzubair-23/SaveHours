<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public function test_every_page_renders_and_its_internal_links_work(): void
    {
        $checked = [];
        $pages = collect(Route::getRoutes()->getRoutesByName())
            ->filter(fn ($route) => isset($route->defaults['view']));

        $this->assertCount(22, $pages);

        foreach ($pages as $name => $route) {
            $html = $this->get(route($name))->assertOk()->getContent();
            $html = preg_replace('/<!--.*?-->/s', '', $html);

            $this->assertDoesNotMatchRegularExpression('/(href|action)="[^":]*\.(php|html)/', $html, $name);

            preg_match_all('/(?:href|src|action)="('.preg_quote(url('/'), '/').'[^"#]*)/', $html, $matches);

            foreach (array_unique($matches[1]) as $url) {
                if (isset($checked[$url]) || $url === route('enquiries.store')) {
                    continue;
                }

                $checked[$url] = true;
                $path = rawurldecode(parse_url($url, PHP_URL_PATH) ?? '/');

                str_starts_with($path, '/assets/')
                    ? $this->assertFileExists(public_path($path))
                    : $this->get($url)->assertOk();
            }
        }
    }

    public function test_old_php_urls_redirect_permanently(): void
    {
        $this->get('/contact_us.php')->assertStatus(301)->assertRedirect('/contact-us');
        $this->get('/service-document-processing.php')->assertStatus(301)->assertRedirect('/services/cybersecurity');
        $this->get('/coming-soon.php')->assertStatus(301)->assertRedirect('/');
        $this->get('/job-automation-strategist.php')->assertStatus(301)->assertRedirect('/careers');
        $this->get('/job-software-engineer.php')->assertStatus(301)->assertRedirect('/careers/software-engineer');
    }

    public function test_menu_highlights_the_current_section(): void
    {
        $active = fn (string $label) => '/menu__link is-active"[^>]*>'.$label.'/';

        $this->assertMatchesRegularExpression($active('Services'), $this->get('/services/cybersecurity')->getContent());
        $this->assertMatchesRegularExpression($active('Careers'), $this->get('/careers/project-manager')->getContent());
        $this->assertMatchesRegularExpression($active('Contact Us'), $this->get('/book-call')->getContent());
    }

    public function test_unknown_urls_show_the_404_page_with_working_forms(): void
    {
        $this->get('/nope')->assertNotFound()
            ->assertSee('This page took the')
            ->assertSee('name="_token" value="'.session()->token().'"', false);
    }

    public function test_testimonials_only_show_when_there_are_real_reviews(): void
    {
        config(['testimonials' => []]);
        $this->get('/')->assertOk()->assertDontSee('id="testimonials"', false);

        config(['testimonials' => [['quote' => 'Great work', 'name' => 'Pat Lee', 'role' => 'Owner, Acme']]]);
        $this->get('/')->assertOk()->assertSee('Great work')->assertSee('PL')->assertSee('Owner, Acme');
    }

    public function test_every_page_has_its_own_search_details(): void
    {
        config(['app.url' => 'https://savehours.test']);
        $seen = [];

        foreach (array_keys(config('seo.pages')) as $name) {
            $html = $this->get(route($name))->getContent();

            foreach (['/<title>(.+?)<\/title>/' => 60, '/<meta name="description" content="(.+?)">/' => 165] as $pattern => $max) {
                $this->assertSame(1, preg_match_all($pattern, $html, $matches), $name);
                $text = html_entity_decode($matches[1][0]);
                $this->assertLessThanOrEqual($max, mb_strlen($text), $text);
                $this->assertNotContains($text, $seen);
                $seen[] = $text;
            }

            $this->assertStringContainsString('<link rel="canonical" href="https://savehours.test'.route($name, absolute: false).'">', $html);
            preg_match('/<script type="application\/ld\+json">(.+?)<\/script>/s', $html, $schema);
            $this->assertIsArray(json_decode($schema[1], true)['@graph']);
            $this->assertSame(1, preg_match_all('/<h1/', $html), $name);
        }

        $views = collect(Route::getRoutes()->getRoutesByName())->filter(fn ($route) => isset($route->defaults['view']))->keys();
        $this->assertEqualsCanonicalizing($views->all(), array_keys(config('seo.pages')));
    }

    public function test_search_engines_can_find_the_pages(): void
    {
        config(['app.url' => 'https://savehours.test']);

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: https://savehours.test/sitemap.xml');
        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $this->assertCount(22, $xml->url);
        $this->assertSame('https://savehours.test/', (string) $xml->url[0]->loc);
        $this->get('/nope')->assertNotFound()->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'DENY')->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString("frame-ancestors 'none'", $this->get('/nope')->headers->get('Content-Security-Policy'));
    }
}
