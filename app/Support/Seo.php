<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Titles, canonical addresses and structured data for search engines.
 */
class Seo
{
    /**
     * The one official address of a page. Uses APP_URL on the live site, so visits through
     * "www" or plain "http" all count as the same page.
     */
    public static function url(string $routeName): string
    {
        $base = config('app.url');
        $base = str_starts_with($base, 'https://') ? rtrim($base, '/') : url('/');
        $path = route($routeName, absolute: false);

        return $path === '/' ? $base.'/' : $base.$path;
    }

    /**
     * Everything the page head needs, or null for pages that must not be indexed (errors).
     *
     * @return array{title: string, description: string, url: string, image: string, schema: string}|null
     */
    public static function current(): ?array
    {
        $name = (string) Route::currentRouteName();
        $page = config('seo.pages')[$name] ?? null;

        if (! $page) {
            return null;
        }

        [$title, $description] = $page;

        return [
            'title' => $title,
            'description' => $description,
            'url' => self::url($name),
            'image' => self::url('home').'assets/images/social-share.png',
            'schema' => json_encode(
                ['@context' => 'https://schema.org', '@graph' => self::schema($name, $title, $description)],
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR
            ),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function schema(string $name, string $title, string $description): array
    {
        $home = self::url('home');
        $url = self::url($name);
        $label = trim(explode('|', $title)[0]);

        $graph = [
            [
                '@type' => 'Organization',
                '@id' => $home.'#organization',
                'name' => 'SaveHours',
                'legalName' => 'SaveHours UK LTD',
                'url' => $home,
                'logo' => $home.'assets/images/logo-icon.png',
                'email' => 'contact@savehours.co.uk',
                'telephone' => '+447985712766',
                'areaServed' => 'GB',
            ],
            ['@type' => 'WebSite', '@id' => $home.'#website', 'name' => 'SaveHours', 'url' => $home, 'inLanguage' => 'en-GB', 'publisher' => ['@id' => $home.'#organization']],
            ['@type' => 'WebPage', '@id' => $url.'#webpage', 'url' => $url, 'name' => $title, 'description' => $description, 'inLanguage' => 'en-GB', 'isPartOf' => ['@id' => $home.'#website']],
        ];

        if ($name === 'home') {
            return $graph;
        }

        // Home > Services > Cybersecurity
        $trail = [['Home', $home]];
        [$section, $page] = explode('.', $name) + [1 => null];
        if ($page && $page !== 'index') {
            $trail[] = [ucfirst($section), self::url("{$section}.index")];
        }
        $trail[] = [$label, $url];

        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (array $item, int $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0], 'item' => $item[1],
            ], $trail, array_keys($trail)),
        ];

        if ($section === 'services' && $page !== 'index') {
            $graph[] = [
                '@type' => 'Service',
                'name' => $label,
                'description' => $description,
                'url' => $url,
                'areaServed' => 'GB',
                'provider' => ['@id' => $home.'#organization'],
            ];
        }

        return $graph;
    }
}
