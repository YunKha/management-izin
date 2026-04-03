<x-guest-layout>
    @section('guest-title', 'Lupa Password')

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Reset Password</h2>
        <p class="text-slate-500 text-sm">Masukkan email Anda untuk menerima link reset password.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-5">
            <label class="label-text">Alamat Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="input-field pl-10 {{ $errors->has('email') ? 'error' : '' }}"
                    placeholder="nama@pertamina.com">
            </div>
            @error('email') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary">Kirim Link Reset Password</button>

        <div class="mt-5 text-center">
            <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-800 font-semibold">← Kembali ke Login</a>
        </div>
    </form>
</x-guest-layout>