<?php

namespace Tests\Concerns;

trait ProvidesPageRoutes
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
}
