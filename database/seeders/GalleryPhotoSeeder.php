<?php

namespace Database\Seeders;

use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

class GalleryPhotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (GalleryPhoto::query()->exists()) {
            return;
        }

        $galleryPhotos = [
            ['title' => 'Outdoor Luas', 'caption' => 'Sejuk dan Alami'],
            ['title' => 'Kolam Anak', 'caption' => 'Nyaman untuk Keluarga'],
            ['title' => 'Spot Foto', 'caption' => 'Bidikan Instagram Estetik'],
            ['title' => 'Cafe & Resto', 'caption' => 'Tempat Relaksasi Kuliner'],
            ['title' => 'Taman Dinosaurus', 'caption' => 'Aneka Jenis Dinosaurus'],
            ['title' => 'Kolam Dewasa', 'caption' => 'Segar & Bersih Alami'],
            ['title' => 'Gazebo', 'caption' => 'Santai & Nyaman'],
            ['title' => 'Akses & Parkir', 'caption' => 'Parkiran Luas & Lega'],
        ];

        foreach ($galleryPhotos as $index => $galleryPhoto) {
            GalleryPhoto::factory()->create([
                ...$galleryPhoto,
                'position' => $index + 1,
            ]);
        }
    }
}
