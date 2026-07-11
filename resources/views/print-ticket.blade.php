<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Booking SportEase #{{ $booking->id }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background-color: white; }
        }
    </style>
</head>
<body class="bg-slate-50 py-10 text-slate-800">

    <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
        
        <div class="no-print flex justify-between mb-8">
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">&larr; Kembali ke Dashboard</a>
            <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition shadow-sm">Cetak Ulang</button>
        </div>

        <div class="text-center border-b border-dashed border-slate-300 pb-6">
            <h2 class="text-2xl font-black tracking-tight text-indigo-600">SportEase</h2>
            <p class="text-xs text-slate-400 mt-1">Sistem Penyewaan Lapangan Olahraga Modern</p>
            <p class="text-xs font-mono mt-4 text-slate-500">Nota Transaksi: #{{ $booking->id }}</p>
        </div>

        <div class="py-6 space-y-2 text-sm border-b border-dashed border-slate-300">
            <div class="flex justify-between">
                <span class="text-slate-400">Nama Customer:</span>
                <span class="font-bold text-slate-800">{{ $booking->user->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Tanggal Main:</span>
                <span class="font-medium">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Status Pembayaran:</span>
                <span class="font-bold text-emerald-600 uppercase tracking-wide">{{ $booking->status }}</span>
            </div>
        </div>
        <div class="py-6 border-b border-dashed border-slate-300">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Rincian Item</h4>
            
            <div class="space-y-3 text-sm">
                @foreach($booking->bookingDetails as $detail)
                    <div class="flex justify-between font-semibold text-slate-800">
                        <span>Sewa Lapangan: {{ $detail->court->name }}</span>
                        <span>(Jam: {{ $detail->start_time }} - {{ $detail->end_time }})</span>
                    </div>
                @endforeach

                <hr class="border-slate-100 my-2">

                @if($booking->addons->count() > 0)
                    @foreach($booking->addons as $addon)
                        <div class="flex justify-between">
                            <span>{{ $addon->name }} <span class="text-xs text-slate-400">x{{ $addon->pivot->quantity }}</span></span>
                            <span class="font-semibold text-slate-700">Rp {{ number_format($addon->price * $addon->pivot->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                @else
                    <div class="text-xs text-slate-400 italic">Tidak ada sewa alat tambahan.</div>
                @endif
            </div>
        </div>

        <div class="pt-6 flex justify-between items-center">
            <span class="text-base font-bold text-slate-800">Total Bayar</span>
            <span class="text-xl font-black text-indigo-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
        </div>

        <div class="text-center mt-10">
            <p class="text-[11px] text-slate-400 font-medium italic">Terima kasih telah berolahraga bersama SportEase!</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>