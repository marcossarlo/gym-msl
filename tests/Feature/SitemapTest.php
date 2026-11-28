<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitemapTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function pageRoutes(): array
    {
        return [
            'inicio' => ['home'],
            'clases' => ['classes'],
            'horario' => ['schedule'],
            'tarifas' => ['pricing'],
            'instalaciones' => ['facilities'],
            'equipo' => ['team'],
            'nosotros' => ['about'],
            'contacto' => ['contact'],
            'prueba gratis' => ['trial'],
            'faq' => ['faq'],
        ];
    }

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

    public function test_robots_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Sitemap: '.rtrim(config('app.url'), '/').'/sitemap.xml');
    }
}
