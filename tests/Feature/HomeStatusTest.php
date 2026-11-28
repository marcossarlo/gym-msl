<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Tests\TestCase;

class HomeStatusTest extends TestCase
{
    public function test_open_status_uses_configured_closing_time(): void
    {
        config([
            'gym.timezone' => 'America/Lima',
            'gym.hours.weekdays.close' => '23:00',
        ]);

        $this->travelTo(Carbon::parse('2026-11-30 22:30:00', 'America/Lima'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Abierto ahora · cerramos a las 23:00');
    }

    public function test_closed_status_on_sunday_uses_configured_monday_opening_time(): void
    {
        config([
            'gym.timezone' => 'America/Lima',
            'gym.hours.weekdays.open' => '05:45',
        ]);

        $this->travelTo(Carbon::parse('2026-11-29 12:00:00', 'America/Lima'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Cerrado · abrimos el lunes a las 05:45');
    }
}
