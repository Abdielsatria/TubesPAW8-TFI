<?php

namespace Tests\Feature;

use Database\Seeders\AttractionSeeder;
use Database\Seeders\TicketOfferSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminContentManagementPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_ticket_and_promo_page_displays_offer_cards_and_active_navigation(): void
    {
        $this->seed(TicketOfferSeeder::class);

        $response = $this->get(route('admin.tiket-promo'));

        $response
            ->assertOk()
            ->assertSee('Kelola Tiket &amp; Promo Wisata', false)
            ->assertSee('Tambah Paket Baru')
            ->assertSee('Weekdays &amp; Weekend Pass', false)
            ->assertSee('Aula Acara &amp; Rapat Serbaguna', false)
            ->assertSee('Solusi Audio Praktis &amp; Lengkap', false)
            ->assertSee('Diskon Tiket Masuk s/d 25%')
            ->assertSee('href="'.route('admin.tiket-promo.create').'"', false)
            ->assertSee('aria-current="page"', false);

        $this->assertSame(4, substr_count($response->getContent(), '<article'));
    }

    public function test_attractions_page_displays_feature_cards_and_public_site_link(): void
    {
        $this->seed(AttractionSeeder::class);

        $response = $this->get(route('admin.wahana'));

        $response
            ->assertOk()
            ->assertSee('Kelola Wahana &amp; Fasilitas', false)
            ->assertSee('4 Kartu Daya Tarik Utama')
            ->assertSee('Air Pegunungan Alami')
            ->assertSee('Kolam Teduh Beratap')
            ->assertSee('Kolam Umum &amp; Wanita', false)
            ->assertSee('Taman Dinosaurus')
            ->assertSee('href="'.route('wahana').'"', false)
            ->assertSee('href="'.route('admin.wahana.create').'"', false)
            ->assertSee('aria-current="page"', false);

        $this->assertSame(4, substr_count($response->getContent(), '<article'));
    }
}
