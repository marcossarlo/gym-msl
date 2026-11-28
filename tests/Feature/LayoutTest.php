<?php

namespace Tests\Feature;

use Tests\TestCase;

class LayoutTest extends TestCase
{
    public function test_header_and_footer_use_configured_brand_data(): void
    {
        config([
            'gym.name' => 'Gimnasio Configurable',
            'gym.whatsapp' => '51911111111',
            'gym.whatsapp_message' => 'Mensaje configurable',
            'gym.hours.weekdays.short' => 'Lu–Vi',
            'gym.hours.weekdays.open' => '05:30',
            'gym.hours.weekdays.close' => '21:30',
            'gym.hours.saturday.short' => 'Sá',
            'gym.hours.saturday.open' => '08:00',
            'gym.hours.saturday.close' => '13:00',
        ]);

        $response = $this->get(route('home'))->assertOk();

        $response->assertSee('Gimnasio Configurable');
        $response->assertSee('Lu–Vi 05:30–21:30');
        $response->assertSee('Sá 08:00–13:00');
        $response->assertSee('https://wa.me/51911111111?text=Mensaje+configurable', false);
    }
}
