<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminLoginPageTest extends TestCase
{
    public function test_admin_login_page_displays_the_login_form_and_public_layout(): void
    {
        $response = $this->get(route('admin.login'));

        $response
            ->assertOk()
            ->assertSee('PORTAL INTERNAL ADMIN')
            ->assertSee('Masuk ke dasbor pengelolaan The Forest Island Purwokerto.')
            ->assertSee('Masukkan username admin')
            ->assertSee('Masukkan kata sandi')
            ->assertSee('Ingat saya di perangkat ini')
            ->assertSee('Masuk ke Sistem')
            ->assertSee('ALAMAT & RESERVASI')
            ->assertSee('action="'.route('admin.login.submit').'"', false);
    }

    public function test_public_home_page_links_to_admin_login(): void
    {
        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('href="'.route('admin.login').'"', false);
    }

    public function test_admin_login_submission_redirects_to_the_dashboard(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'username' => 'admin',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_logout_submission_redirects_to_login(): void
    {
        $response = $this->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
    }
}
