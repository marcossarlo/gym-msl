<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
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

    #[DataProvider('pageRoutes')]
    public function test_page_is_available(string $routeName): void
    {
        $this->get(route($routeName))->assertOk();
    }
}
