<?php

namespace Database\Factories;

use App\Models\Court;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Court>
 */
class CourtFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // court_category_id akan kita isi dinamis di Seeder nanti
            'name' => 'Lapangan ' . $this->faker->unique()->bothify('??-##'),
            'price_per_hour' => $this->faker->randomElement([50000, 75000, 100000, 150000]),
            'image' => null,
        ];
    }
}
