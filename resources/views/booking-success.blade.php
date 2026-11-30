@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-20 mt-16 text-center">
    
    <!-- Ikon Dinamis (Centang Hijau atau Silang Merah) -->
    <div class="w-24 h-24 {{ $booking->status == 'dibatalkan' || $booking->status == 'kedaluwarsa' ? 'bg-red-100' : 'bg-green-100' }} rounded-full flex items-center justify-center mx-auto mb-6">
        @if($booking->status == 'dibatalkan' || $booking->status == 'kedaluwarsa')
            <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
        @else
            <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        @endif
    </div>

    <!-- Judul Dinamis -->
    <h1 class="text-3xl font-extrabold text-gray-900 mb-4">
        @if($booking->status == 'dibatalkan' || $booking->status == 'kedaluwarsa')
            Pesanan Dibatalkan
        @else
            Pesanan Berhasil!
        @endif
    </h1>
    
    <!-- Deskripsi Dinamis -->
    <p class="text-gray-500 mb-8">
        @if($booking->status == 'menunggu_verifikasi')
            Terima kasih telah memesan. Dokumen dan bukti transfer Anda sedang dalam proses verifikasi oleh Admin kami.
        @elseif($booking->status == 'dikonfirmasi')
            Pembayaran Anda telah diverifikasi. Silakan datang ke lokasi kami sesuai jadwal pengambilan untuk mengambil kendaraan.
        @elseif($booking->status == 'sedang_disewa')
            Kendaraan sedang dalam masa sewa. Selamat menikmati perjalanan Anda!
        @elseif($booking->status == 'selesai')
            Terima kasih telah menggunakan layanan kami. Sampai jumpa di perjalanan berikutnya!
        @elseif($booking->status == 'kedaluwarsa')
            Maaf, pesanan ini telah kedaluwarsa karena melewati batas waktu pembayaran.
        @elseif($booking->status == 'dibatalkan')
            Pesanan ini telah dibatalkan.
        @else
            Status pesanan Anda saat ini: {{ str_replace('_', ' ', $booking->status) }}.
        @endif
    </p>

    <!-- Kotak Detail Pesanan -->
    <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 text-left mb-8">
        <div class="flex justify-between items-center mb-4 border-b border-gray-200 pb-4">
            <span class="text-gray-500 text-sm">Kode Booking</span>
            <span class="font-bold text-lg text-black">{{ $booking->booking_code }}</span>
        </div>
        
        <!-- Status Dinamis (Warna menyesuaikan) -->
        <div class="flex justify-between items-center mb-2">
            <span class="text-gray-500 text-sm">Status</span>
            @php
                $statusColors = [
                    'menunggu_pembayaran' => 'bg-red-100 text-red-800',
                    'menunggu_verifikasi' => 'bg-yellow-100 text-yellow-800',
                    'dikonfirmasi' => 'bg-green-100 text-green-800',
                    'sedang_disewa' => 'bg-blue-100 text-blue-800',
                    'terlambat' => 'bg-orange-100 text-orange-800',
                    'selesai' => 'bg-gray-200 text-gray-800',
                    'dibatalkan' => 'bg-red-200 text-red-900',
                    'kedaluwarsa' => 'bg-red-200 text-red-900',
                ];
                $colorClass = $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800';
            @endphp
            <span class="{{ $colorClass }} text-xs font-bold px-3 py-1 rounded-full uppercase">
                {{ str_replace('_', ' ', $booking->status) }}
            </span>
        </div>
        
        <p class="text-sm text-gray-500 mt-4">Simpan kode booking ini. Anda dapat menghubungi Admin untuk informasi lebih lanjut.</p>
    </div>

    <a href="/" class="inline-block bg-black text-white font-bold py-3 px-8 rounded-xl hover:bg-gray-800 transition">
        Kembali ke Beranda
    </a>
</div>
@endsection