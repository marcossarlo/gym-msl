<?php

namespace Tests\Feature;

use Tests\Concerns\ProvidesPageRoutes;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use ProvidesPageRoutes;

    public function test_sitemap_lists_every_page(): void
    {
        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());

        $this->assertNotFalse($xml, 'El sitemap no es XML válido.');

        $locations = [];

        foreach ($xml->url as $url) {
            $locations[] = (string) $url->loc;

            $this->assertNotSame('', (string) $url->lastmod, 'Cada URL necesita <lastmod>.');
            $this->assertNotSame('', (string) $url->changefreq, 'Cada URL necesita <changefreq>.');
            $this->assertNotSame('', (string) $url->priority, 'Cada URL necesita <priority>.');
        }

        $this->assertCount(count(self::pageRoutes()), $locations);
        $this->assertContains(route('home'), $locations);

        foreach (self::pageRoutes() as [$routeName]) {
            $this->assertContains(route($routeName), $locations);
        }
    }

    public function test_every_sitemap_url_returns_a_successful_response(): void
    {
        $xml = simplexml_load_string($this->get('/sitemap.xml')->getContent());

        foreach ($xml->url as $url) {
            $this->get((string) $url->loc)->assertOk();
        }
    }

    public function test_lastmod_reflects_the_newest_content_source(): void
    {
        $xml = simplexml_load_string($this->get('/sitemap.xml')->getContent());

        $expected = date('c', max(
            filemtime(config_path('gym.php')),
            filemtime(config_path('seo.php')),
            filemtime(resource_path('views/pages/home.blade.php')),
        ));

        $home = null;

        foreach ($xml->url as $url) {
            if ((string) $url->loc === route('home')) {
                $home = $url;
                break;
            }
        }

        $this->assertNotNull($home, 'El sitemap debe incluir la portada.');
        $this->assertSame($expected, (string) $home->lastmod);
    }

    public function test_robots_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Sitemap: '.rtrim(config('app.url'), '/').'/sitemap.xml');
    }
}
