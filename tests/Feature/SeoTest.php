<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\ProvidesPageRoutes;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use ProvidesPageRoutes;

    #[DataProvider('pageRoutes')]
    public function test_page_has_unique_on_page_seo(string $routeName): void
    {
        $page = config('seo.pages.'.$routeName);

        $response = $this->get(route($routeName))->assertOk();

        $response
            ->assertSee('<title>'.$page['title'].' · '.config('gym.name').'</title>', false)
            ->assertSee('<meta name="description" content="'.$page['description'].'">', false)
            ->assertSee('<link rel="canonical" href="'.rtrim(route($routeName), '/').'">', false)
            ->assertSee('<meta property="og:image" content="'.asset(config('seo.image')).'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('application/ld+json', false);

        $this->assertLessThanOrEqual(60, mb_strlen($page['title'].' · '.config('gym.name')));
        $this->assertGreaterThanOrEqual(120, mb_strlen($page['description']));
        $this->assertLessThanOrEqual(160, mb_strlen($page['description']));
    }

    public function test_every_page_has_a_single_h1(): void
    {
        foreach (self::pageRoutes() as [$routeName]) {
            $html = $this->get(route($routeName))->getContent();

            $this->assertSame(1, substr_count($html, '<h1'), "La página {$routeName} debe tener un solo H1.");
        }
    }

    public function test_titles_and_descriptions_are_unique(): void
    {
        $pages = config('seo.pages');

        $this->assertCount(count(self::pageRoutes()), $pages);
        $this->assertSame(count($pages), count(array_unique(array_column($pages, 'title'))));
        $this->assertSame(count($pages), count(array_unique(array_column($pages, 'description'))));
    }

    public function test_structured_data_is_valid_json(): void
    {
        foreach (self::pageRoutes() as [$routeName]) {
            $html = $this->get(route($routeName))->getContent();

            preg_match('#<script type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $matches);

            $this->assertNotEmpty($matches, "La página {$routeName} debe incluir JSON-LD.");

            $data = json_decode($matches[1], true);

            $this->assertIsArray($data, "El JSON-LD de {$routeName} no es válido.");
            $this->assertSame('https://schema.org', $data['@context']);
            $this->assertContains('ExerciseGym', array_column($data['@graph'], '@type'));
        }
    }

    public function test_price_range_uses_only_recurring_plans(): void
    {
        $html = $this->get(route('home'))->getContent();

        preg_match('#<script type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $matches);

        $this->assertNotEmpty($matches);

        $graph = json_decode($matches[1], true)['@graph'];
        $business = collect($graph)->firstWhere('@type', 'ExerciseGym');

        $this->assertSame('S/ 80 - S/ 210', $business['priceRange']);
    }

    public function test_faq_page_includes_faq_structured_data(): void
    {
        $html = $this->get(route('faq'))->getContent();

        $this->assertStringContainsString('"@type":"FAQPage"', $html);
        $this->assertStringContainsString('"@type":"Question"', $html);
    }

    public function test_pricing_page_includes_offer_structured_data(): void
    {
        $html = $this->get(route('pricing'))->getContent();

        $this->assertStringContainsString('"@type":"OfferCatalog"', $html);
        $this->assertStringContainsString('"priceCurrency":"PEN"', $html);
    }

    public function test_missing_page_is_not_indexed(): void
    {
        $this->get('/esta-pagina-no-existe')
            ->assertNotFound()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);
    }
}
