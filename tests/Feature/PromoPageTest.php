<?php

namespace Tests\Feature;

use Tests\TestCase;

class PromoPageTest extends TestCase
{
    public function test_promo_page_displays_the_main_packages(): void
    {
        $response = $this->get('/promo');

        $response
            ->assertOk()
            ->assertSee('Tiket & Promo')
            ->assertSee('Weekdays')
            ->assertSee('Weekend')
            ->assertSee('Aula Acara & Rapat Serbaguna');
    }
}
