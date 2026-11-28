<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\ProvidesPageRoutes;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use ProvidesPageRoutes;

    #[DataProvider('pageRoutes')]
    public function test_page_is_available(string $routeName): void
    {
        $this->get(route($routeName))->assertOk();
    }
}
