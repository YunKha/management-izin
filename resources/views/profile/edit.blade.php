@extends('layouts.dashboard')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi akun dan keamanan Anda')

@section('content')
<div style="max-width:700px; display:flex; flex-direction:column; gap:20px;">

    <!-- ─── Profile Header Card ─── -->
    <div class="profile-header" style="background:linear-gradient(135deg,#0f1f3d 0%,#1e4db7 100%); border-radius:16px; padding:28px 32px; display:flex; align-items:center; gap:20px; position:relative; overflow:hidden;">
        <div style="position:absolute; top:-30px; right:-30px; width:160px; height:160px; border-radius:50%; background:rgba(255,255,255,0.05);"></div>
        <div class="profile-avatar" style="width:72px; height:72px; border-radius:20px; background:linear-gradient(135deg,#f59e0b,#ef4444); display:flex; align-items:center; justify-content:center; font-size:26px; font-weight:800; color:#fff; flex-shrink:0; position:relative; box-shadow:0 8px 24px rgba(0,0,0,0.25);">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <div style="position:relative;">
            <h2 style="font-size:22px; font-weight:800; color:#fff; margin-bottom:4px;">{{ $user->name }}</h2>
            <p style="font-size:13px; color:#93c5fd; margin-bottom:6px;">{{ $user->email }}</p>
            <div class="profile-badges" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <span style="display:inline-flex; align-items:center; padding:3px 10px; background:rgba(245,158,11,0.2); border:1px solid rgba(245,158,11,0.3); border-radius:20px; font-size:11px; font-weight:700; color:#fbbf24; text-transform:uppercase; letter-spacing:0.05em;">
                    {{ $user->isAdmin() ? '⚡ Admin' : '👤 Karyawan' }}
                </span>
                @if($user->department)
                <span style="display:inline-flex; align-items:center; padding:3px 10px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.15); border-radius:20px; font-size:11px; font-weight:600; color:#e2e8f0;">
                    {{ $user->department->name }}
                </span>
                @endif
                @if($user->position)
                <span style="display:inline-flex; align-items:center; padding:3px 10px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.15); border-radius:20px; font-size:11px; font-weight:600; color:#e2e8f0;">
                    {{ $user->position }}
                </span>
                @endif
            </div>
        </div>
    </div>

    <!-- ─── Update Profile Info ─── -->
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Informasi Profil</div>
                <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">Perbarui nama dan alamat email akun Anda</div>
            </div>
            <div style="width:8px; height:8px; border-radius:50%; background:#10b981;"></div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}" style="display:flex; flex-direction:column; gap:18px;">
                @csrf
                @method('patch')

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                    <div style="grid-column: span 2;">
                        <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                            class="form-input {{ $errors->updateProfileInformation->has('name') ? 'border-red-400' : '' }}"
                            placeholder="Nama sesuai KTP">
                        @if($errors->updateProfileInformation->has('name'))
                            <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $errors->updateProfileInformation->get('name')[0] }}</p>
                        @endif
                    </div>

                    <div style="grid-column: span 2;">
                        <label class="form-label">Alamat Email <span style="color:#ef4444;">*</span></label>
                        <div style="position:relative;">
                            <div style="position:absolute;inset-y:0;left:0;padding-left:12px;display:flex;align-items:center;pointer-events:none;">
                                <svg style="width:16px;height:16px;color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                                class="form-input {{ $errors->updateProfileInformation->has('email') ? 'border-red-400' : '' }}"
                                style="padding-left:36px;"
                                placeholder="nama@pertamina.com">
                        </div>
                        @if($errors->updateProfileInformation->has('email'))
                            <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $errors->updateProfileInformation->get('email')[0] }}</p>
                        @endif

                        @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                            <div style="margin-top:10px; padding:10px 14px; background:#fffbeb; border:1px solid #fde68a; border-radius:8px; display:flex; align-items:center; gap:8px;">
                                <svg style="width:16px;height:16px;color:#d97706;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <p style="font-size:12.5px; color:#92400e; font-weight:500;">Email belum diverifikasi.
                                        <button form="send-verification" style="color:#d97706; font-weight:700; background:none; border:none; cursor:pointer; text-decoration:underline; font-size:12.5px; font-family:'Plus Jakarta Sans',sans-serif;">
                                            Kirim ulang verifikasi
                                        </button>
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div style="display:flex; align-items:center; justify-content:flex-end; gap:12px; padding-top:4px;">
                    @if(session('status') === 'profile-updated')
                        <span style="font-size:13px; color:#10b981; font-weight:600; display:flex; align-items:center; gap:4px;">
                            <svg style="width:16px;height:16px;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Tersimpan!
                        </span>
                    @endif
                    <button type="submit" class="btn btn-blue">
                        <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
            <form id="send-verification" method="POST" action="{{ route('verification.send') }}">@csrf</form>
        </div>
    </div>

    <!-- ─── Update Password ─── -->
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Keamanan Akun</div>
                <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">Perbarui password untuk menjaga keamanan akun</div>
            </div>
            <div style="display:flex; align-items:center; gap:6px; padding:4px 10px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:20px;">
                <svg style="width:12px;height:12px;color:#10b981;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                </svg>
                <span style="font-size:11px; font-weight:700; color:#166534;">Terenkripsi</span>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('password.update') }}" style="display:flex; flex-direction:column; gap:16px;">
                @csrf
                @method('put')

                <div>
                    <label class="form-label">Password Saat Ini <span style="color:#ef4444;">*</span></label>
                    <input type="password" name="current_password" autocomplete="current-password"
                        class="form-input {{ $errors->updatePassword->has('current_password') ? 'border-red-400' : '' }}"
                        placeholder="Masukkan password lama">
                    @if($errors->updatePassword->has('current_password'))
                        <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $errors->updatePassword->get('current_password')[0] }}</p>
                    @endif
                </div>

                <div class="resp-form-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                    <div>
                        <label class="form-label">Password Baru <span style="color:#ef4444;">*</span></label>
                        <input type="password" name="password" id="pwd_new" autocomplete="new-password"
                            class="form-input {{ $errors->updatePassword->has('password') ? 'border-red-400' : '' }}"
                            placeholder="Min. 8 karakter"
                            oninput="checkStrength(this.value)">
                        @if($errors->updatePassword->has('password'))
                            <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $errors->updatePassword->get('password')[0] }}</p>
                        @endif
                        <!-- Strength bars -->
                        <div style="display:flex; gap:3px; margin-top:6px;" id="sBars">
                            <div style="height:3px;flex:1;border-radius:2px;background:#e2e8f0;" class="sb"></div>
                            <div style="height:3px;flex:1;border-radius:2px;background:#e2e8f0;" class="sb"></div>
                            <div style="height:3px;flex:1;border-radius:2px;background:#e2e8f0;" class="sb"></div>
                            <div style="height:3px;flex:1;border-radius:2px;background:#e2e8f0;" class="sb"></div>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Konfirmasi Password <span style="color:#ef4444;">*</span></label>
                        <input type="password" name="password_confirmation" autocomplete="new-password"
                            class="form-input"
                            placeholder="Ulangi password baru">
                    </div>
                </div>

                <div style="display:flex; align-items:center; justify-content:flex-end; gap:12px; padding-top:4px;">
                    @if(session('status') === 'password-updated')
                        <span style="font-size:13px; color:#10b981; font-weight:600; display:flex; align-items:center; gap:4px;">
                            <svg style="width:16px;height:16px;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Password diperbarui!
                        </span>
                    @endif
                    <button type="submit" class="btn btn-blue">
                        <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ─── Delete Account ─── -->
    <div class="card" style="border-color:#fecaca;">
        <div class="card-header" style="background:#fef2f2; border-bottom-color:#fecaca;">
            <div>
                <div class="card-title" style="color:#991b1b;">Zona Berbahaya</div>
                <div style="font-size:12px; color:#b91c1c; margin-top:2px;">Tindakan ini tidak dapat dibatalkan</div>
            </div>
            <svg style="width:18px;height:18px;color:#ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div class="card-body">
            <p style="font-size:13.5px; color:#374151; line-height:1.7; margin-bottom:16px;">
                Setelah akun dihapus, seluruh data dan informasi Anda akan dihapus secara permanen dari sistem. Pastikan Anda sudah mengunduh data yang diperlukan sebelum melanjutkan.
            </p>

            <!-- Delete Modal Trigger -->
            <button onclick="document.getElementById('deleteModal').style.display='flex'" class="btn btn-red btn-sm">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus Akun Saya
            </button>
        </div>
    </div>

</div>

<!-- ─── Delete Confirmation Modal ─── -->
<div id="deleteModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:100; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#fff; border-radius:20px; padding:32px; max-width:440px; width:100%; box-shadow:0 25px 60px rgba(0,0,0,0.2);">
        <div style="width:52px;height:52px;background:#fee2e2;border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
            <svg style="width:24px;height:24px;color:#ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>
        <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin-bottom:8px;">Hapus Akun?</h3>
        <p style="font-size:13.5px; color:#64748b; line-height:1.6; margin-bottom:20px;">
            Tindakan ini akan menghapus akun Anda secara permanen. Masukkan password Anda untuk konfirmasi.
        </p>

        <form method="POST" action="{{ route('profile.destroy') }}" style="display:flex; flex-direction:column; gap:14px;">
            @csrf
            @method('delete')

            <div>
                <label class="form-label" style="font-size:12.5px;">Password Konfirmasi</label>
                <input type="password" name="password" required
                    class="form-input {{ $errors->userDeletion->has('password') ? 'border-red-400' : '' }}"
                    placeholder="Masukkan password Anda">
                @if($errors->userDeletion->has('password'))
                    <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $errors->userDeletion->get('password')[0] }}</p>
                @endif
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('deleteModal').style.display='none'"
                    class="btn btn-outline">
                    Batal
                </button>
                <button type="submit" class="btn btn-red">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function checkStrength(v) {
    let score = 0;
    if (v.length >= 8) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;
    const colors = ['#ef4444','#f59e0b','#3b82f6','#10b981'];
    document.querySelectorAll('#sBars .sb').forEach((b, i) => {
        b.style.background = i < score ? colors[score - 1] : '#e2e8f0';
    });
}

// Close modal on outside click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
@endpush
@endsection