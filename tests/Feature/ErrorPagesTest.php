<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_server_error_page_renders_in_spanish(): void
    {
        $this->view('errors.500')
            ->assertSee('Algo salió mal')
            ->assertSee('Volver al inicio')
            ->assertSee('noindex, follow');
    }
}
