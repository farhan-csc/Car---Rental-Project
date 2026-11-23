<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Alpine.js untuk Animasi -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-100">
    
    <!-- Container Utama: Full Screen dengan Background Image -->
    <div class="min-h-screen w-full relative flex items-center justify-center p-4 py-16 sm:p-8 overflow-y-auto">
        
        <!-- Gambar Latar Belakang Full Screen -->
        <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
            alt="Luxury Car" 
            class="absolute inset-0 w-full h-full object-cover z-0">
        
        <!-- Overlay Gelap agar Teks Terbaca -->
        <div class="absolute inset-0 bg-black/60 z-0"></div>

        <!-- Logo di Pojok Kiri Atas -->
        <div class="absolute top-8 left-8 z-20 flex items-center gap-2 text-white font-bold text-2xl">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            Horizon
        </div>

        <!-- Tombol Kembali -->
        <a href="/" class="absolute top-10 right-8 z-20 text-white/70 hover:text-white transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </a>

        <!-- Kartu Form Putih di Tengah dengan Animasi -->
        <div class="relative z-10 w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 sm:p-10 my-8"
            x-data="{ show: false }" 
            x-init="setTimeout(() => show = true, 100)"
            x-show="show"
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-y-10 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100">
            
            {{ $slot }}
        </div>
    </div>
</body>
</html>