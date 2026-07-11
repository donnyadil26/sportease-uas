<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight tracking-tight">
            {{ __('Overview Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                
                <div class="bg-gradient-to-br from-emerald-500 to-teal-700 p-6 rounded-2xl shadow-md text-white border border-emerald-400/20 relative overflow-hidden group">
                    <div class="flex justify-between items-center relative z-10">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-100">Total Lapangan</p>
                            <h3 class="text-4xl font-black mt-2 tracking-tight">{{ $totalFields }}</h3>
                        </div>
                        <div class="p-4 bg-white/20 backdrop-blur-md text-white rounded-xl shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-6 rounded-2xl shadow-md text-white border border-amber-400/20 relative overflow-hidden group">
                    <div class="flex justify-between items-center relative z-10">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-amber-100">Kategori Olahraga</p>
                            <h3 class="text-4xl font-black mt-2 tracking-tight">{{ $totalCategories }}</h3>
                        </div>
                        <div class="p-4 bg-white/20 backdrop-blur-md text-white rounded-xl shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h7" /></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-blue-600 to-indigo-800 p-6 rounded-2xl shadow-md text-white border border-blue-500/20 relative overflow-hidden group">
                    <div class="flex justify-between items-center relative z-10">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-blue-100">Total Transaksi Booking</p>
                            <h3 class="text-4xl font-black mt-2 tracking-tight">{{ $totalBookings }}</h3>
                        </div>
                        <div class="p-4 bg-white/20 backdrop-blur-md text-white rounded-xl shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                        </div>
                    </div>
                </div>

            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-slate-50/50">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-lg tracking-tight">Manajemen Transaksi</h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            @if(auth()->user()->role == 'admin')
                                Kelola data pesanan masuk dan verifikasi pembayaran (Mode Admin).
                            @else
                                Riwayat dan status pemesanan lapangan Anda (Mode Customer).
                            @endif
                        </p>
                    </div>
                    
                    @if(auth()->user()->role == 'admin')
                    <div class="flex bg-slate-200/70 p-1 rounded-xl border border-slate-300/30">
                        <button onclick="switchTab('all-tab', this)" class="tab-btn px-4 py-2 bg-white text-slate-800 font-bold text-xs rounded-lg shadow-sm transition duration-200">
                            Semua Pesanan
                        </button>
                        <button onclick="switchTab('payment-tab', this)" class="tab-btn px-4 py-2 text-slate-600 font-bold text-xs rounded-lg transition duration-200 flex items-center gap-1.5">
                            Verifikasi Pembayaran
                            <span class="bg-amber-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">
                                {{ $recentBookings->where('status', 'pending')->count() }}
                            </span>
                        </button>
                    </div>
                    @endif
                </div>
                
                <div id="all-tab" class="tab-content block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100/70 text-slate-600 text-xs font-bold uppercase tracking-widest border-b border-slate-200">
                                <th class="py-4 px-6">ID</th>
                                <th class="py-4 px-6">Customer</th>
                                <th class="py-4 px-6">Tanggal Main</th>
                                <th class="py-4 px-6">Total Biaya</th>
                                <th class="py-4 px-6 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-slate-700 divide-y divide-slate-100 font-medium">
                            @foreach($recentBookings as $booking)
                            <tr class="hover:bg-slate-50/80 transition duration-150">
                                <td class="py-4 px-6 text-slate-400">#{{ $booking->id }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-900">{{ $booking->user->name }}</td>
                                <td class="py-4 px-6 text-slate-500">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
                                <td class="py-4 px-6 font-bold text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-lg border uppercase tracking-wide {{ $booking->status == 'success' ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : ($booking->status == 'pending' ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-rose-100 text-rose-800 border-rose-200') }}">
                                            {{ $booking->status }}
                                        </span>
                                        
                                        @if($booking->status == 'success')
                                            <a href="{{ route('booking.print', $booking->id) }}" target="_blank" class="p-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-indigo-600 rounded-lg transition border border-slate-200 shadow-sm" title="Cetak Struk">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div id="payment-tab" class="tab-content hidden overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100/70 text-slate-600 text-xs font-bold uppercase tracking-widest border-b border-slate-200">
                                <th class="py-4 px-6">ID</th>
                                <th class="py-4 px-6">Customer</th>
                                <th class="py-4 px-6">Total Tagihan</th>
                                <th class="py-4 px-6">Status Internal</th>
                                <th class="py-4 px-6 text-center">Aksi Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-slate-700 divide-y divide-slate-100 font-medium">
                            @forelse($recentBookings->where('status', 'pending') as $pendingBooking)
                            <tr class="hover:bg-slate-50/80 transition duration-150">
                                <td class="py-4 px-6 text-slate-400">#{{ $pendingBooking->id }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-900">{{ $pendingBooking->user->name }}</td>
                                <td class="py-4 px-6 font-bold text-indigo-600">Rp {{ number_format($pendingBooking->total_price, 0, ',', '.') }}</td>
                                <td class="py-4 px-6">
                                    <span class="inline-block px-2.5 py-1 text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 rounded-lg uppercase">Belum Lunas</span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <form action="{{ route('booking.confirm', $pendingBooking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengonfirmasi pembayaran ini menjadi SUCCESS?')">
                                        @csrf
                                        <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition duration-150 uppercase tracking-wider">
                                            Terima & Selesai
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400 font-medium text-sm">
                                    🎉 Tidak ada antrean pembayaran masuk saat ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script>
        function switchTab(tabId, element) {
            // 1. Sembunyikan semua isi tab konten
            const contents = document.getElementsByClassName("tab-content");
            for (let i = 0; i < contents.length; i++) {
                contents[i].style.display = "none";
            }
            
            // 2. Tampilkan tab yang dipilih
            document.getElementById(tabId).style.display = "block";

            // 3. Ubah style visual active pada tombol tab
            const buttons = document.getElementsByClassName("tab-btn");
            for (let i = 0; i < buttons.length; i++) {
                buttons[i].classList.remove("bg-white", "text-slate-800", "shadow-sm");
                buttons[i].classList.add("text-slate-600");
            }
            
            element.classList.remove("text-slate-600");
            element.classList.add("bg-white", "text-slate-800", "shadow-sm");
        }
    </script>
</x-app-layout>