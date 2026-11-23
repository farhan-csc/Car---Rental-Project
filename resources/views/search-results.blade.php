@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 mt-16">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-900">Hasil Pencarian Mobil</h1>
        @if($pickup && $return)
            <p class="text-gray-500 mt-2">Menampilkan mobil yang tersedia dari <span class="font-bold">{{ \Carbon\Carbon::parse($pickup)->format('d M Y, H:i') }}</span> sampai <span class="font-bold">{{ \Carbon\Carbon::parse($return)->format('d M Y, H:i') }}</span></p>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
        @forelse($cars as $car)
            <div class="group cursor-pointer bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <!-- ... (kode card mobil sama seperti di welcome.blade.php) ... -->
                <div class="h-44 bg-gray-50 rounded-xl flex items-center justify-center overflow-hidden mb-4 relative">
                    <span class="absolute top-3 left-3 bg-gray-200/80 backdrop-blur-sm text-gray-700 text-[10px] font-semibold px-3 py-1 rounded-full z-10 uppercase tracking-wide">{{ $car->brand }}</span>
                    @if($car->photo_path)
                        <img src="{{ asset('storage/' . $car->photo_path) }}" alt="{{ $car->name }}" class="w-full h-full object-contain group-hover:scale-105 transition duration-300">
                    @else
                        <img src="{{ asset('images/toyota_alphart.png') }}" alt="{{ $car->name }}" class="w-full h-full object-contain group-hover:scale-110 transition duration-300 drop-shadow-md">
                    @endif
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">{{ $car->name }}</h3>
                    <p class="text-xs text-gray-500 mb-4">{{ ucfirst($car->transmission) }} • {{ $car->seats }} Seats</p>
                    <div class="flex items-end justify-between mt-4 border-t border-gray-100 pt-3">
                        <div>
                            <span class="block text-[10px] text-gray-400 font-medium mb-0.5">Start from</span>
                            <p class="text-lg font-bold text-gray-900">Rp {{ number_format($car->price_per_day / 1000, 0, ',', '.') }}k <span class="text-xs font-normal text-gray-500">/ day</span></p>
                        </div>
                        <!-- Kirim tanggal ke halaman detail -->
                        <a href="{{ route('car.detail', $car->id) }}?pickup_at={{ $pickup }}&return_due_at={{ $return }}" class="bg-black hover:bg-gray-800 text-white px-5 py-2 rounded-lg text-xs font-bold transition-all duration-300 shadow-sm hover:scale-105 active:scale-95 hover:shadow-md">Sewa</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-16">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Mobil Tidak Tersedia</h3>
                <p class="text-gray-500">Maaf, tidak ada mobil yang tersedia pada tanggal tersebut. Silakan coba tanggal lain.</p>
                <a href="/" class="inline-block mt-4 text-blue-600 font-semibold hover:underline">&larr; Kembali ke Beranda</a>
            </div>
        @endforelse
    </div>
</div>
@endsection