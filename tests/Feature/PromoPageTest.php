<?php

namespace Tests\Feature;

use Database\Seeders\TicketOfferSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PromoPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_promo_page_displays_the_main_packages(): void
    {
        $this->seed(TicketOfferSeeder::class);

        $response = $this->get('/promo');

        $response
            ->assertOk()
            ->assertSee('Tiket & Promo')
            ->assertSee('Weekdays')
            ->assertSee('Weekend')
            ->assertSee('Aula Acara & Rapat Serbaguna')
            ->assertSee('src="'.asset('images/tfi/logo-forest-island.png').'"', false);
    }
}
