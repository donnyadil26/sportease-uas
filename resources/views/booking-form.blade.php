<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Form Booking: {{ $court->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
                
                <form action="{{ route('booking.store', $court->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-8">
                        <h4 class="font-bold text-slate-800 text-base mb-3">1. Pilih Waktu Sewa</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal Main</label>
                                <input type="date" name="booking_date" min="{{ date('Y-m-d') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-500 shadow-sm" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jam Mulai</label>
                                <input type="time" name="start_time" class="w-full rounded-xl border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-500 shadow-sm" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jam Selesai</label>
                                <input type="time" name="end_time" class="w-full rounded-xl border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-500 shadow-sm" required>
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100 my-6">

                    <div class="mb-8">
                        <h4 class="font-bold text-slate-800 text-base mb-1">2. Sewa Alat Tambahan (Opsional)</h4>
                        <p class="text-xs text-slate-400 mb-4">Pilih alat olahraga tambahan yang ingin disewa untuk permainanmu.</p>
                        
                        <div class="space-y-3">
                            @foreach($addons as $addon)
                                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-200/60">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-700">{{ $addon->name }}</p>
                                        <p class="text-xs text-slate-500">Rp {{ number_format($addon->price, 0, ',', '.') }} / item • <span class="text-emerald-600 font-medium">Stok: {{ $addon->stock }}</span></p>
                                    </div>
                                    <div class="w-24">
                                        <input type="number" name="addons[{{ $addon->id }}]" min="0" max="{{ $addon->stock }}" value="0" class="w-full rounded-lg border-slate-200 text-center text-sm focus:border-emerald-500 focus:ring-emerald-500 shadow-sm">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <hr class="border-slate-100 my-6">

                    <!-- 🔘 SECTION 3: TOMBOL AKSI UTAMA -->
                        <div class="flex items-center justify-end gap-3 mt-8 pt-4">
                            <a href="{{ route('explore') }}" class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm rounded-xl transition duration-200 text-center">
                                Batal
                            </a>
                            
                            <!-- 💡 Warna diubah ke Indigo/Biru Gelap Kontras Tinggi -->
                            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl shadow-lg transition duration-200 text-center min-w-[180px] block">
                                Konfirmasi Booking
                            </button>
                        </div>
                        
                </form> </div>
        </div>
    </div>
</x-app-layout>