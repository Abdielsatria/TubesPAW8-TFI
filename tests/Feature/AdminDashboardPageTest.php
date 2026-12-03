<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminDashboardPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_dashboard_displays_the_welcome_banner_and_admin_navigation(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Selamat Datang di Panel Kelola The Forest Island')
            ->assertSee('Kelola seluruh konten website wisata alam, paket tiket rekreasi, serta galeri suasana alam terbuka dengan teratur, cepat, dan efisien.')
            ->assertSee('CMS')
            ->assertSee('Sistem Aktif')
            ->assertSee('Admin Wisata')
            ->assertSee('PURWOKERTO CMS')
            ->assertSee('src="'.asset('images/tfi/logo-forest-island.png').'"', false)
            ->assertSee('Log Out')
            ->assertSee('method="POST" action="'.route('admin.logout').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('rounded-xl border border-slate-100 bg-white px-2.5 py-2', false)
            ->assertDontSee('v1.4 Live Mode')
            ->assertDontSee('Pratinjau')
            ->assertSee('href="'.route('admin.galeri.index').'"', false)
            ->assertDontSee('href="'.route('home').'"', false);
    }

    public function test_admin_sections_reuse_the_layout_and_have_active_navigation(): void
    {
        $response = $this->get(route('admin.galeri.index'));

        $response
            ->assertOk()
            ->assertSee('Galeri Foto')
            ->assertSee('aria-current="page"', false)
            ->assertSee('The Forest Island Purwokerto');
    }
}
