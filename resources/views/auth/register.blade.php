<x-guest-layout>
    <script>
        // Efek Fade Out sebelum redirect ke Login
        document.querySelectorAll('a[href*="login"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.body.style.opacity = '0';
                document.body.style.transition = 'opacity 0.3s ease';
                setTimeout(() => {
                    window.location.href = this.href;
                }, 300);
            });
        });
    </script>
    
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun</h1>
        <p class="text-sm text-gray-500">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-bold text-black hover:underline">Log in</a>
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" 
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm" placeholder="John Doe">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" 
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm" placeholder="email@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Tambahan No WhatsApp -->
        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
            <input id="phone" type="text" name="phone" :value="old('phone')" required 
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm" placeholder="08123456789">
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm" placeholder="Minimal 8 karakter">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm" placeholder="Ulangi password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full bg-black text-white font-bold py-3.5 rounded-full hover:bg-gray-800 transition mt-4 text-sm">
            Buat Akun
        </button>
    </form>
</x-guest-layout>