<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('Jelajah Lapangan') }}
            </h2>
            <span class="px-4 py-1.5 bg-slate-100 text-slate-600 text-sm font-medium rounded-full border border-slate-200">
                {{ $courts->count() }} Lapangan Tersedia
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex flex-wrap gap-2 mb-8">
                <button onclick="filterSelection('all', this)" class="filter-btn px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl text-sm shadow-md transition duration-200">
                    Semua Olahraga
                </button>
                
                @foreach($categories as $category)
                    <button onclick="filterSelection('cat-{{ $category->id }}', this)" class="filter-btn px-5 py-2.5 bg-white text-slate-600 hover:text-slate-800 hover:bg-slate-100 font-bold rounded-xl text-sm border border-slate-200 shadow-sm transition duration-200">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($courts as $court)
                    <div class="court-card cat-{{ $court->court_category_id }} bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-1 transition duration-300 flex flex-col justify-between">
                        <div>
                            <div class="h-48 bg-slate-100 w-full relative flex items-center justify-center text-slate-400">
                                @if($court->image)
                                    <img src="{{ asset('storage/' . $court->image) }}" alt="{{ $court->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center p-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                                        </svg>
                                        <span class="text-xs font-medium text-slate-400">Belum ada foto lapangan</span>
                                    </div>
                                @endif
                                
                                <span class="absolute top-3 left-3 px-2.5 py-1 bg-indigo-900/90 backdrop-blur-md text-white text-xs font-bold rounded-lg tracking-wide shadow-sm">
                                    {{ $court->category->name }}
                                </span>
                            </div>

                            <div class="p-5">
                                <h4 class="font-bold text-slate-800 text-lg mb-1">{{ $court->name }}</h4>
                                <p class="text-sm text-slate-500 flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Fasilitas Premium Ready
                                </p>
                            </div>
                        </div>

                        <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between bg-slate-50/50">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Harga Sewa</p>
                                <p class="text-sm font-bold text-slate-700">Rp {{ number_format($court->price_per_hour, 0, ',', '.') }}<span class="text-xs text-slate-400 font-normal">/jam</span></p>
                            </div>
                            <a href="{{ route('booking.create', $court->id) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition duration-200 shadow-md text-center block min-w-[90px]">
                                Booking
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    <script>
        function filterSelection(category, element) {
            // 1. Ambil semua card lapangan
            const cards = document.getElementsByClassName("court-card");
            
            // 2. Loop semua card, sembunyikan yang tidak cocok, tunjukkan yang cocok
            for (let i = 0; i < cards.length; i++) {
                if (category === "all") {
                    cards[i].style.display = "flex"; // Tampilkan semua
                } else {
                    if (cards[i].classList.contains(category)) {
                        cards[i].style.display = "flex"; // Tampilkan yang sesuai kategori
                    } else {
                        cards[i].style.display = "none"; // Sembunyikan yang berbeda
                    }
                }
            }

            // 3. Mengubah style tombol aktif (UX Feedback)
            const buttons = document.getElementsByClassName("filter-btn");
            for (let i = 0; i < buttons.length; i++) {
                // Reset semua tombol ke warna putih standar
                buttons[i].classList.remove("bg-indigo-600", "text-white", "shadow-md");
                buttons[i].classList.add("bg-white", "text-slate-600");
            }
            // Berikan warna Indigo aktif ke tombol yang baru diklik
            element.classList.remove("bg-white", "text-slate-600");
            element.classList.add("bg-indigo-600", "text-white", "shadow-md");
        }
    </script>
</x-app-layout>