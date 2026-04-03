<x-guest-layout>
    @section('guest-title', 'Reset Password')

    <div class="mb-7">
        <div style="width:48px; height:48px; background:linear-gradient(135deg,#1e4db7,#2563eb); border-radius:14px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
            <svg style="width:22px;height:22px;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
        </div>
        <h2 style="font-size:22px; font-weight:800; color:#0f172a; margin-bottom:6px;">Buat Password Baru</h2>
        <p style="font-size:13.5px; color:#64748b;">Masukkan password baru yang kuat untuk akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" style="display:flex; flex-direction:column; gap:18px;">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div>
            <label class="label-text">Alamat Email</label>
            <div style="position:relative;">
                <div style="position:absolute;inset-y:0;left:0;padding-left:14px;display:flex;align-items:center;pointer-events:none;">
                    <svg style="width:16px;height:16px;color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="username"
                    class="input-field {{ $errors->has('email') ? 'error' : '' }}"
                    style="padding-left:40px;"
                    placeholder="nama@pertamina.com">
            </div>
            @error('email') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <!-- New Password -->
        <div>
            <label class="label-text">Password Baru <span style="color:#ef4444;">*</span></label>
            <div style="position:relative;">
                <div style="position:absolute;inset-y:0;left:0;padding-left:14px;display:flex;align-items:center;pointer-events:none;">
                    <svg style="width:16px;height:16px;color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <input type="password" name="password" id="new_password" required autocomplete="new-password"
                    class="input-field {{ $errors->has('password') ? 'error' : '' }}"
                    style="padding-left:40px; padding-right:40px;"
                    placeholder="Min. 8 karakter">
                <button type="button" onclick="togglePass('new_password','eye1')"
                    style="position:absolute;inset-y:0;right:0;padding-right:14px;display:flex;align-items:center;background:none;border:none;cursor:pointer;">
                    <svg id="eye1" style="width:16px;height:16px;color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            @error('password') <p class="error-msg">{{ $message }}</p> @enderror

            <!-- Password strength indicator -->
            <div style="margin-top:8px; display:flex; gap:4px;" id="strengthBars">
                <div style="height:3px;flex:1;border-radius:2px;background:#e2e8f0;" class="s-bar"></div>
                <div style="height:3px;flex:1;border-radius:2px;background:#e2e8f0;" class="s-bar"></div>
                <div style="height:3px;flex:1;border-radius:2px;background:#e2e8f0;" class="s-bar"></div>
                <div style="height:3px;flex:1;border-radius:2px;background:#e2e8f0;" class="s-bar"></div>
            </div>
            <p id="strengthText" style="font-size:11.5px;color:#94a3b8;margin-top:4px;"></p>
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="label-text">Konfirmasi Password <span style="color:#ef4444;">*</span></label>
            <div style="position:relative;">
                <div style="position:absolute;inset-y:0;left:0;padding-left:14px;display:flex;align-items:center;pointer-events:none;">
                    <svg style="width:16px;height:16px;color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <input type="password" name="password_confirmation" id="confirm_password" required autocomplete="new-password"
                    class="input-field"
                    style="padding-left:40px; padding-right:40px;"
                    placeholder="Ulangi password baru">
                <button type="button" onclick="togglePass('confirm_password','eye2')"
                    style="position:absolute;inset-y:0;right:0;padding-right:14px;display:flex;align-items:center;background:none;border:none;cursor:pointer;">
                    <svg id="eye2" style="width:16px;height:16px;color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            @error('password_confirmation') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary" style="margin-top:4px;">
            Simpan Password Baru
        </button>

        <div style="text-align:center;">
            <a href="{{ route('login') }}" style="font-size:13px; color:#2563eb; font-weight:600; text-decoration:none;">← Kembali ke Login</a>
        </div>
    </form>

    <script>
    function togglePass(id, eyeId) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    // Password strength
    document.getElementById('new_password').addEventListener('input', function() {
        const v = this.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[A-Z]/.test(v)) score++;
        if (/[0-9]/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;

        const bars = document.querySelectorAll('.s-bar');
        const colors = ['#ef4444','#f59e0b','#3b82f6','#10b981'];
        const labels = ['Sangat Lemah','Lemah','Cukup Kuat','Sangat Kuat'];

        bars.forEach((b, i) => {
            b.style.background = i < score ? colors[score - 1] : '#e2e8f0';
        });

        const txt = document.getElementById('strengthText');
        txt.textContent = v.length ? labels[score - 1] || '' : '';
        txt.style.color = score ? colors[score - 1] : '#94a3b8';
    });
    </script>
</x-guest-layout>