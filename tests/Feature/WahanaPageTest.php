<?php

namespace Tests\Feature;

use Tests\TestCase;

class WahanaPageTest extends TestCase
{
    public function test_wahana_page_displays_its_public_attractions(): void
    {
        $response = $this->get('/wahana');

        $response
            ->assertOk()
            ->assertSee('Wahana & Fasilitas | The Forest Island Purwokerto')
            ->assertSee('Alasan Kamu Harus Berkunjung')
            ->assertSeeInOrder(['Kolam Anak', 'Kolam Renang', 'Taman Dinosaurus', 'Gazebo']);
    }
}
