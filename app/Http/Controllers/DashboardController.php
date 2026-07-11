<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\CourtCategory;
use App\Models\Booking;
use App\Models\AddOn;
use App\Models\BookingDetail;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data statistik untuk dashboard ringkasan
        $totalFields = Court::count();
        $totalCategories = CourtCategory::count();
        $totalBookings = Booking::count();
        
        // 💡 FILTER DATA BERDASARKAN ROLE LOGIN (Pembeda Akses)
        if (auth()->user()->role == 'admin') {
            // Admin bisa melihat semua transaksi dari semua customer untuk diverifikasi di tab pembayaran
            $recentBookings = Booking::with(['user'])->orderBy('id', 'desc')->take(20)->get();
        } else {
            // Customer HANYA bisa melihat data transaksi miliknya sendiri
            $recentBookings = Booking::with(['user'])
                ->where('user_id', auth()->id())
                ->orderBy('id', 'desc')
                ->get();
        }

        return view('dashboard', compact('totalFields', 'totalCategories', 'totalBookings', 'recentBookings'));
    }

    public function explore()
    {
        // Mengambil semua lapangan beserta kategori olahraganya
        $courts = Court::with('category')->get();
        $categories = CourtCategory::all();

        return view('explore', compact('courts', 'categories'));
    }

    // Menampilkan Form Booking
    public function createBooking($id)
    {
        $court = Court::with('category')->findOrFail($id);
        $addons = AddOn::where('stock', '>', 0)->get();

        return view('booking-form', compact('court', 'addons'));
    }

    // Menyimpan Transaksi ke Database
    public function storeBooking(Request $request, $id)
    {
        $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'addons' => 'nullable|array',
        ]);

        $court = Court::findOrFail($id);
        $startTime = \Carbon\Carbon::parse($request->start_time);
        $endTime = \Carbon\Carbon::parse($request->end_time);
        $duration = $startTime->diffInHours($endTime);

        // 1. Hitung Harga Lapangan
        $courtTotal = $duration * $court->price_per_hour;
        $addonTotal = 0;

        // 2. Buat Transaksi Induk (Bookings)
        $booking = Booking::create([
            'user_id' => auth()->id(),
            'booking_date' => $request->booking_date,
            'total_price' => 0, // di-update setelah kalkulasi addon
            'status' => 'pending',
        ]);

        // 3. Simpan Detail Jadwal (BookingDetails)
        BookingDetail::create([
            'booking_id' => $booking->id,
            'court_id' => $court->id,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        // 4. Proses Simpan Banyak Alat Tambahan (Many-to-Many Pivot)
        if ($request->has('addons')) {
            foreach ($request->addons as $addonId => $qty) {
                if ($qty > 0) {
                    $addon = AddOn::find($addonId);
                    $booking->addons()->attach($addonId, ['quantity' => $qty]);
                    $addonTotal += ($addon->price * $qty);
                    
                    // Kurangi stok alat
                    $addon->decrement('stock', $qty);
                }
            }
        }

        // 5. Update Total Harga Final
        $booking->update([
            'total_price' => $courtTotal + $addonTotal
        ]);

        return redirect()->route('dashboard')->with('success', 'Booking lapangan berhasil dibuat! Menunggu pembayaran.');
    }

    
    // 💡 Mengonfirmasi status pembayaran dari pending menjadi success (Akses khusus admin)
    public function confirmPayment($id)
    {
        $booking = Booking::findOrFail($id);
        
        // Ubah status menjadi success
        $booking->update([
            'status' => 'success'
        ]);

        return redirect()->route('dashboard')->with('success', 'Pembayaran untuk Booking #' . $id . ' berhasil dikonfirmasi!');
    }
    
    // Menampilkan halaman khusus struk/tiket untuk dicetak
    public function printTicket($id)
    {
        // 💡 Mengambil data booking beserta relasi user, addons, dan bookingDetails (yang membawa data court)
        $booking = Booking::with(['user', 'addons', 'bookingDetails.court'])->findOrFail($id);
        
        return view('print-ticket', compact('booking'));
    }
}