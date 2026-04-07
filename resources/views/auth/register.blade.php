<x-guest-layout>
    @section('guest-title', 'Daftar Akun')

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Buat Akun Baru</h2>
        <p class="text-slate-500 text-sm">Lengkapi data diri Anda untuk mendaftar</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="space-y-4">
            <!-- Name -->
            <div>
                <label class="label-text">Nama Lengkap <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="input-field pl-10 {{ $errors->has('name') ? 'error' : '' }}"
                        placeholder="Nama sesuai KTP">
                </div>
                @error('name') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <!-- NIP -->
            <div>
                <label class="label-text">NIP <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2"/>
                        </svg>
                    </div>
                    <input type="text" name="nip" value="{{ old('nip') }}" required
                        class="input-field pl-10 font-mono {{ $errors->has('nip') ? 'error' : '' }}"
                        placeholder="Nomor Induk Pegawai">
                </div>
                @error('nip') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="label-text">Email Kantor <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="input-field pl-10 {{ $errors->has('email') ? 'error' : '' }}"
                        placeholder="nama@pertamina.com">
                </div>
                @error('email') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <!-- Department & Position -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="label-text">Departemen <span class="text-red-500">*</span></label>
                    <select name="department_id" required
                        class="input-field {{ $errors->has('department_id') ? 'error' : '' }} appearance-none bg-white"
                        style="background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 10px center; background-size: 16px; padding-right: 36px;">
                        <option value="">Pilih...</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-text">Posisi <span class="text-red-500">*</span></label>
                    <select name="position" required
                        class="input-field {{ $errors->has('position') ? 'error' : '' }} appearance-none bg-white"
                        style="background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 10px center; background-size: 16px; padding-right: 36px;">
                        <option value="">Pilih...</option>
                        <option value="AMT 1" {{ old('position') === 'AMT 1' ? 'selected' : '' }}>AMT 1</option>
                        <option value="AMT 2" {{ old('position') === 'AMT 2' ? 'selected' : '' }}>AMT 2</option>
                        <option value="Supir" {{ old('position') === 'Supir' ? 'selected' : '' }}>Supir</option>
                        <option value="Karnet" {{ old('position') === 'Karnet' ? 'selected' : '' }}>Karnet</option>
                        <option value="Staff" {{ old('position') === 'Staff' ? 'selected' : '' }}>Staff</option>
                        <option value="Lainnya" {{ old('position') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('position') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Password -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="label-text">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required autocomplete="new-password"
                        class="input-field {{ $errors->has('password') ? 'error' : '' }}"
                        placeholder="Min. 8 karakter">
                    @error('password') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-text">Konfirmasi <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password"
                        class="input-field"
                        placeholder="Ulangi password">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary mt-6">
            Daftar Sekarang
        </button>

        <p class="text-center text-sm text-slate-500 mt-4">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800 transition-colors ml-1">
                Masuk di sini
            </a>
        </p>
    </form>
</x-guest-layout>