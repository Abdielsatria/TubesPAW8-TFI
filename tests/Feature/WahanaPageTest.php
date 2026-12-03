<?php

namespace Tests\Feature;

use Database\Seeders\AttractionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class WahanaPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_wahana_page_displays_its_public_attractions(): void
    {
        $this->seed(AttractionSeeder::class);

        $response = $this->get('/wahana');

        $response
            ->assertOk()
            ->assertSee('Wahana & Fasilitas | The Forest Island Purwokerto')
            ->assertSee('Alasan Kamu Harus Berkunjung')
            ->assertSeeInOrder(['Air Pegunungan Alami', 'Kolam Teduh Beratap', 'Kolam Umum &amp; Wanita', 'Taman Dinosaurus'], false);
    }
}
