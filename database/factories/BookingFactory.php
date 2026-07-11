<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_date' => $this->faker->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
            'total_price' => 0, // Awalnya 0, nanti dihitung otomatis berdasarkan lapangan + alat
            'status' => $this->faker->randomElement(['pending', 'success', 'cancelled']),
            'payment_proof' => null,
        ];
    }
}
