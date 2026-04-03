<x-guest-layout>
    @section('guest-title', 'Konfirmasi Password')

    <div class="mb-7">
        <div style="width:48px; height:48px; background:linear-gradient(135deg,#f59e0b,#d97706); border-radius:14px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
            <svg style="width:22px;height:22px;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h2 style="font-size:22px; font-weight:800; color:#0f172a; margin-bottom:6px;">Verifikasi Identitas</h2>
        <p style="font-size:13.5px; color:#64748b; line-height:1.6;">
            Ini adalah area aman. Silakan konfirmasi password Anda sebelum melanjutkan ke halaman ini.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" style="display:flex; flex-direction:column; gap:18px;">
        @csrf

        <div>
            <label class="label-text">Password Anda <span style="color:#ef4444;">*</span></label>
            <div style="position:relative;">
                <div style="position:absolute;inset-y:0;left:0;padding-left:14px;display:flex;align-items:center;pointer-events:none;">
                    <svg style="width:16px;height:16px;color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <input type="password" name="password" id="conf_pass" required autocomplete="current-password"
                    class="input-field {{ $errors->has('password') ? 'error' : '' }}"
                    style="padding-left:40px; padding-right:40px;"
                    placeholder="Masukkan password Anda">
                <button type="button" onclick="togglePass()"
                    style="position:absolute;inset-y:0;right:0;padding-right:14px;display:flex;align-items:center;background:none;border:none;cursor:pointer;">
                    <svg id="conf_eye" style="width:16px;height:16px;color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            @error('password') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary">
            Konfirmasi & Lanjutkan
        </button>
    </form>

    <script>
    function togglePass() {
        const input = document.getElementById('conf_pass');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
    </script>
</x-guest-layout>