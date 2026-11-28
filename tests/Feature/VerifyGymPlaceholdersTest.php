<?php

namespace Tests\Feature;

use Tests\TestCase;

class VerifyGymPlaceholdersTest extends TestCase
{
    public function test_command_fails_while_demo_placeholders_remain(): void
    {
        $this->artisan('gym:verify-placeholders')
            ->expectsOutputToContain('whatsapp')
            ->assertFailed();
    }

    public function test_command_passes_when_placeholder_values_are_replaced(): void
    {
        config([
            'gym.whatsapp' => '51987654321',
            'gym.whatsapp_display' => '987 654 321',
            'gym.address_street' => 'Av. Real 456',
        ]);

        $this->artisan('gym:verify-placeholders')->assertSuccessful();
    }
}
