<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CourtCategory;
use App\Models\Court;
use App\Models\AddOn;
use App\Models\Booking;
use App\Models\BookingDetail;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 10 User Customer dummy & 1 User Admin untuk login testing
        $customers = User::factory(10)->create();
        User::factory()->create([
            'name' => 'Admin SportEase',
            'email' => 'admin@sportease.com',
            'role' => 'admin',
            'password' => bcrypt('password123'),
        ]);

        // 2. Buat 7 Kategori Lapangan Olahraga
        $categories = ['Futsal', 'Badminton', 'Basket', 'Voli', 'Tenis Lapangan', 'Mini Soccer', 'Tenis Meja'];
        foreach ($categories as $cat) {
            CourtCategory::create([
                'name' => $cat,
                'description' => "Fasilitas sewa lapangan kategori olahraga $cat."
            ]);
        }

        // 3. Buat 20 Lapangan (didistribusikan acak ke 7 kategori)
        $allCategories = CourtCategory::all();
        for ($i = 0; $i < 20; $i++) {
            Court::factory()->create([
                'court_category_id' => $allCategories->random()->id
            ]);
        }

        // 4. Buat 50 Data Master Alat Tambahan (Add-ons)
        $addons = AddOn::factory(50)->create();

        // 5. Buat 50 Data Transaksi Booking beserta detailnya
        $courts = Court::all();

        for ($i = 0; $i < 50; $i++) {
            // Pilih customer dan lapangan secara acak
            $user = $customers->random();
            $court = $courts->random();
            
            // Generate data booking utama
            $booking = Booking::factory()->create([
                'user_id' => $user->id,
            ]);

            // Tentukan jam main acak (misal durasi 2 jam)
            $startHour = rand(7, 20);
            $endTime = sprintf("%02d:00:00", $startHour + 2);
            $startTime = sprintf("%02d:00:00", $startHour);

            // Simpan detail lapangan ke booking_details
            BookingDetail::create([
                'booking_id' => $booking->id,
                'court_id' => $court->id,
                'start_time' => $startTime,
                'end_time' => $endTime,
            ]);

            // Hitung harga sewa lapangan (2 jam x harga per jam)
            $courtTotalPrice = 2 * $court->price_per_hour;
            $addonTotalPrice = 0;

            // Tempelkan 1 sampai 3 alat tambahan secara acak (Many-to-Many) ke booking ini
            $selectedAddons = $addons->random(rand(1, 3));
            foreach ($selectedAddons as $addon) {
                $qty = rand(1, 4);
                $booking->addons()->attach($addon->id, ['quantity' => $qty]);
                
                // Tambahkan ke subtotal alat tambahan
                $addonTotalPrice += ($addon->price * $qty);
            }

            // Update total harga gabungan di tabel bookings
            $booking->update([
                'total_price' => $courtTotalPrice + $addonTotalPrice
            ]);
        }
    }
}