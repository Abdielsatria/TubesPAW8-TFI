<?php

namespace Database\Seeders;

use App\Models\TicketOffer;
use Illuminate\Database\Seeder;

class TicketOfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (TicketOffer::query()->exists()) {
            return;
        }

        $offers = [
            [
                'title' => 'Weekdays & Weekend Pass',
                'subtitle' => 'PASS MASUK WISATAWAN',
                'price' => 'Rp 10.000 / Rp 15.000',
                'unit' => '/ orang',
                'details' => "Berenang di 7 kolam mata air alami pegunungan\nAkses Waterpark anak dengan seluncuran dan ember tumpah\nGratis saung gazebo dan spot foto taman dinosaurus",
            ],
            [
                'title' => 'Aula Acara & Rapat Serbaguna',
                'subtitle' => 'SEWA AULA & GEDUNG',
                'price' => 'Rp 250.000',
                'unit' => '/ 4 jam',
                'details' => "Kapasitas 150 hingga 250 orang\nMeja presidium, podium, dan panggung display\nArea parkir bus dan mobil pribadi",
            ],
            [
                'title' => 'Solusi Audio Praktis & Lengkap',
                'subtitle' => 'ADD-ON FAVORIT',
                'price' => 'Rp 140.000',
                'unit' => '/ paket',
                'details' => "2 unit mic wireless UHF\nKoneksi Bluetooth, USB, dan aux 3.5mm\nTermasuk voucher snack Café Forest",
            ],
            [
                'title' => 'Diskon Tiket Masuk s/d 25%',
                'subtitle' => 'PROMO MINGGUAN',
                'price' => 'Diskon Spesial Rombongan',
                'unit' => '',
                'expiry_date' => '2026-12-31',
                'details' => "Berlaku untuk rombongan minimal 25 orang\nReservasi via WhatsApp admin H-2\nGratis tiket tour leader",
            ],
        ];

        foreach ($offers as $offer) {
            TicketOffer::query()->create([
                ...$offer,
                'image_path' => 'images/tfi/hero-placeholder.svg',
            ]);
        }
    }
}
