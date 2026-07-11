<?php

namespace Database\Factories;

use App\Models\AddOn;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AddOn>
 */
class AddOnFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Raket Badminton Yonex', 'Sepatu Futsal Nike', 'Rompi Tim (1 Set)', 'Bola Basket Spalding', 'Air Mineral 600ml']),
            'price' => $this->faker->randomElement([5000, 10000, 20000, 35000]),
            'stock' => $this->faker->numberBetween(10, 50),
        ];
    }
}
