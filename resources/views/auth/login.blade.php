<x-guest-layout>
    @section('guest-title', 'Masuk ke Akun')

    <div class="mb-7">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Selamat Datang</h2>
        <p class="text-slate-500 text-sm">Masuk untuk mengelola pengajuan izin Anda</p>
    </div>

    <!-- Session Status -->
    @if(session('status'))
        <div class="mb-5 p-3 rounded-lg bg-green-50 border border-green-200 flex items-center gap-2">
            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-green-700 text-sm font-medium">{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label class="label-text">Alamat Email</label>
            <div class="relative">
                <!-- Icon -->
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>

                <!-- Input -->
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                    class="input-field !pl-12 pr-4 {{ $errors->has('email') ? 'error' : '' }}"
                    placeholder="nama@pertamina.com"
                >
            </div>

            @error('email')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
    <div class="flex items-center justify-between mb-1.5">
        <label class="label-text mb-0">Password</label>
        @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" 
               class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                Lupa password?
            </a>
        @endif
    </div>

    <div class="relative">
        <!-- Icon kiri -->
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>

        <!-- Input -->
        <input 
            type="password" 
            name="password" 
            id="password" 
            required 
            autocomplete="current-password"
            class="input-field !pl-12 !pr-14 {{ $errors->has('password') ? 'error' : '' }}"
            placeholder="Masukkan password"
        >

        <!-- Icon kanan -->
        <button type="button" onclick="togglePassword()" 
            class="absolute inset-y-0 right-0 pr-4 flex items-center">
            <svg id="eye-icon" 
                class="w-5 h-5 text-slate-400 hover:text-slate-600 transition-colors" 
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
        </button>
    </div>

    @error('password')
        <p class="error-msg">{{ $message }}</p>
    @enderror
</div>

        <!-- Remember -->
        <div class="flex items-center gap-2.5">
            <input type="checkbox" name="remember" id="remember"
                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
            <label for="remember" class="text-sm text-slate-600 cursor-pointer select-none">Ingat saya selama 30 hari</label>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-primary mt-2">
            Masuk ke Sistem
        </button>

        <!-- Register Link -->
        <p class="text-center text-sm text-slate-500 pt-1">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-800 transition-colors ml-1">
                Daftar sekarang
            </a>
        </p>
    </form>

    <script>
    function togglePassword() {
        const input = document.getElementById("password");
        const icon = document.getElementById("eye-icon");

        if (input.type === "password") {
            input.type = "text"; // tampilkan password

            // icon mata terbuka
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            `;
        } else {
            input.type = "password"; // sembunyikan password

            // icon mata tertutup (pakai garis)
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.042-3.362M6.423 6.423A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-4.043 5.362M15 12a3 3 0 00-3-3"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M3 3l18 18"/>
            `;
        }
    }
    </script>
</x-guest-layout>