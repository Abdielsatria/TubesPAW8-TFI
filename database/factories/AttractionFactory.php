<?php

namespace Database\Factories;

use App\Models\Attraction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attraction>
 */
class AttractionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(2, true),
            'tagline' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'tags' => ['Taman Asri', 'Cocok untuk Keluarga'],
            'image_path' => 'images/tfi/hero-placeholder.svg',
        ];
    }
}
