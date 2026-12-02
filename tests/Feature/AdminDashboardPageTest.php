<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminDashboardPageTest extends TestCase
{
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
            ->assertSee('v1.4 Live Mode')
            ->assertSee('href="'.route('admin.galeri').'"', false)
            ->assertSee('href="'.route('home').'"', false);
    }

    public function test_admin_sections_reuse_the_layout_and_have_active_navigation(): void
    {
        $response = $this->get(route('admin.galeri'));

        $response
            ->assertOk()
            ->assertSee('Galeri Foto')
            ->assertSee('aria-current="page"', false)
            ->assertSee('The Forest Island Purwokerto');
    }
}
