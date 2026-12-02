<?php

namespace Tests\Feature;

use Database\Seeders\GalleryPhotoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class GaleriPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_gallery_page_displays_all_eight_gallery_items(): void
    {
        $this->seed(GalleryPhotoSeeder::class);

        $response = $this->get('/galeri');

        $response
            ->assertOk()
            ->assertSee('Galeri | The Forest Island Purwokerto')
            ->assertSee('Galeri Cepat: Rasakan Suasananya')
            ->assertSeeInOrder([
                'Outdoor Luas',
                'Kolam Anak',
                'Spot Foto',
                'Cafe & Resto',
                'Taman Dinosaurus',
                'Kolam Dewasa',
                'Gazebo',
                'Akses & Parkir',
            ]);
    }
}
