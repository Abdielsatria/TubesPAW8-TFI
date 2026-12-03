<?php

namespace Database\Factories;

use App\Models\TicketOffer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TicketOffer>
 */
class TicketOfferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'subtitle' => fake()->sentence(3),
            'price' => 'Rp 25.000',
            'unit' => '/ orang',
            'expiry_date' => null,
            'details' => fake()->sentence(),
            'image_path' => 'images/tfi/hero-placeholder.svg',
        ];
    }
}
