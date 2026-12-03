<?php

namespace Database\Seeders;

use App\Models\Attraction;
use Illuminate\Database\Seeder;

class AttractionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Attraction::query()->exists()) {
            return;
        }

        $attractions = [
            [
                'title' => 'Air Pegunungan Alami',
                'tagline' => 'SEGAR & MENENANGKAN',
                'description' => 'Rasakan sensasi air alami dengan suasana hijau yang menenangkan, cocok untuk refreshing keluarga.',
                'tags' => ['Air Dingin Alami', 'Taman Bermain Kolam'],
            ],
            [
                'title' => 'Kolam Teduh Beratap',
                'tagline' => 'BEBAS HUJAN & PANAS',
                'description' => 'Spot kolam utama dengan kedalaman 120 cm. Cocok untuk bersantai tanpa takut terkena panas atau hujan.',
                'tags' => ['Kolam Dengan Atap', 'Bebas Terik & Hujan'],
            ],
            [
                'title' => 'Kolam Umum & Wanita',
                'tagline' => 'AMAN UNTUK SEMUA USIA',
                'description' => 'Area umum dan wanita terpisah agar privasi terjaga. Zona bebas kamera dokumentasi.',
                'tags' => ['Penjaga Kolam Siaga', 'Privasi Terjamin'],
            ],
            [
                'title' => 'Taman Dinosaurus',
                'tagline' => 'NYAMAN & BERSANTAI',
                'description' => 'Nikmati taman alami, dinosaurus, dan spot santai untuk keluarga.',
                'tags' => ['Patung Dinosaurus Interaktif', 'Taman Asri'],
            ],
        ];

        foreach ($attractions as $attraction) {
            Attraction::query()->create([
                ...$attraction,
                'image_path' => 'images/tfi/hero-placeholder.svg',
            ]);
        }
    }
}
