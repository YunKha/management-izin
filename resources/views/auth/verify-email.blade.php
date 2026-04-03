<x-guest-layout>
    @section('guest-title', 'Verifikasi Email')

    <div style="text-align:center; margin-bottom:28px;">
        <div style="width:64px; height:64px; background:linear-gradient(135deg,#1e4db7,#2563eb); border-radius:18px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
            <svg style="width:30px;height:30px;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h2 style="font-size:22px; font-weight:800; color:#0f172a; margin-bottom:8px;">Cek Email Anda</h2>
        <p style="font-size:13.5px; color:#64748b; line-height:1.7; max-width:360px; margin:0 auto;">
            Kami telah mengirimkan link verifikasi ke email Anda. Silakan klik link tersebut untuk mengaktifkan akun.
        </p>
    </div>

    @if(session('status') == 'verification-link-sent')
        <div style="margin-bottom:20px; padding:12px 16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; display:flex; align-items:center; gap:10px;">
            <svg style="width:18px;height:18px;color:#10b981;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span style="font-size:13.5px; font-weight:500; color:#166534;">Link verifikasi baru telah dikirim ke email Anda.</span>
        </div>
    @endif

    <!-- Info Steps -->
    <div style="margin-bottom:24px; padding:16px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0;">
        <p style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin-bottom:12px;">Langkah Selanjutnya</p>
        <div style="display:flex; flex-direction:column; gap:10px;">
            @foreach(['Buka aplikasi email Anda', 'Cari email dari Manajemen Izin', 'Klik tombol "Verifikasi Email"', 'Anda akan diarahkan ke dashboard'] as $i => $step)
            <div style="display:flex; align-items:center; gap:10px;">
                <div style="width:22px; height:22px; border-radius:50%; background:linear-gradient(135deg,#1e4db7,#2563eb); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:11px; font-weight:700; color:#fff;">{{ $i + 1 }}</div>
                <span style="font-size:13px; color:#374151;">{{ $step }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:10px;">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary">
                <svg style="width:16px;height:16px;display:inline;margin-right:6px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="width:100%; padding:11px 24px; background:#fff; color:#64748b; border:1.5px solid #e2e8f0; border-radius:10px; font-size:14px; font-weight:600; cursor:pointer; transition:all 0.15s; font-family:'Plus Jakarta Sans',sans-serif;"
                onmouseover="this.style.background='#f8fafc'"
                onmouseout="this.style.background='#fff'">
                Keluar dari Akun
            </button>
        </form>
    </div>
</x-guest-layout>