@extends('layouts.dashboard')
@section('title', 'Dashboard Karyawan')
@section('page-title', 'Dashboard Saya')
@section('page-subtitle', 'Ringkasan pengajuan izin Anda')

@section('content')
<div style="display:flex; flex-direction:column; gap:24px;">

    <!-- ─── Welcome Banner ─── -->
    <div style="background:linear-gradient(135deg, #0f1f3d 0%, #1e4db7 60%, #2563eb 100%); border-radius:16px; padding:28px 32px; position:relative; overflow:hidden;">
        <div style="position:absolute; top:-40px; right:-40px; width:200px; height:200px; border-radius:50%; background:rgba(255,255,255,0.05);"></div>
        <div style="position:absolute; bottom:-60px; left:30%; width:250px; height:250px; border-radius:50%; background:rgba(245,158,11,0.08);"></div>
        <div style="position:relative; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
            <div>
                <p style="font-size:12px; font-weight:600; color:#93c5fd; letter-spacing:0.08em; text-transform:uppercase; margin-bottom:6px;">Selamat Datang</p>
                <h1 style="font-size:24px; font-weight:800; color:#fff; margin-bottom:6px;">{{ $user->name }}</h1>
                <p style="font-size:13.5px; color:#93c5fd;">
                    {{ $user->department?->name ?? 'Departemen' }} &nbsp;·&nbsp; {{ $user->position ?? 'Karyawan' }}
                    &nbsp;·&nbsp; <span style="font-family:'DM Mono',monospace; font-size:12px;">{{ $user->nip }}</span>
                </p>
            </div>
            <a href="{{ route('karyawan.leave-requests.create') }}"
               style="display:inline-flex; align-items:center; gap:8px; padding:11px 22px; background:#fff; color:#1e4db7; border-radius:10px; font-size:14px; font-weight:700; text-decoration:none; transition:all 0.15s; flex-shrink:0;"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.2)'"
               onmouseout="this.style.transform=''; this.style.boxShadow=''">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Pengajuan Baru
            </a>
        </div>
    </div>

    <!-- ─── Stats ─── -->
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:14px;">
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#eff6ff;">
                <svg class="w-5 h-5" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $totalRequests }}</div>
                <div class="stat-label">Total Pengajuan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#fffbeb;">
                <svg class="w-5 h-5" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $pendingRequests }}</div>
                <div class="stat-label">Menunggu</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#f0fdf4;">
                <svg class="w-5 h-5" style="color:#10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $approvedRequests }}</div>
                <div class="stat-label">Disetujui</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#fef2f2;">
                <svg class="w-5 h-5" style="color:#ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $rejectedRequests }}</div>
                <div class="stat-label">Ditolak</div>
            </div>
        </div>
    </div>

    <!-- ─── Recent Requests ─── -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">Pengajuan Terakhir</div>
            <a href="{{ route('karyawan.leave-requests.index') }}" class="btn btn-outline btn-sm">
                Lihat Semua →
            </a>
        </div>

        @if($recentRequests->isEmpty())
        <div style="text-align:center; padding:60px 20px; color:var(--text-muted);">
            <svg class="w-16 h-16 mx-auto mb-4" style="color:#e2e8f0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p style="font-size:15px; font-weight:600; margin-bottom:8px;">Belum ada pengajuan</p>
            <a href="{{ route('karyawan.leave-requests.create') }}" class="btn btn-blue btn-sm" style="display:inline-flex;">
                Buat Pengajuan Pertama
            </a>
        </div>
        @else
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Durasi</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentRequests as $req)
                    <tr>
                        <td><span class="badge badge-{{ $req->jenis }}">{{ $req->jenis_label }}</span></td>
                        <td style="font-size:13px;">
                            <div>{{ $req->tanggal_mulai->format('d M Y') }}</div>
                            <div style="color:var(--text-muted);">s/d {{ $req->tanggal_selesai->format('d M Y') }}</div>
                        </td>
                        <td style="font-size:13px; font-weight:600;">
                            {{ $req->tanggal_mulai->diffInDays($req->tanggal_selesai) + 1 }} hari
                        </td>
                        <td style="font-size:13px; color:var(--text-secondary); max-width:200px;">
                            <div style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $req->alasan }}</div>
                        </td>
                        <td><span class="badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                        <td style="text-align:right;">
                            <a href="{{ route('karyawan.leave-requests.show', $req) }}" class="btn btn-outline btn-sm">
                                Detail →
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <!-- ─── Tips/Info ─── -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
        <div style="padding:18px 20px; background:#eff6ff; border-radius:12px; border:1px solid #bfdbfe;">
            <div style="display:flex; align-items:flex-start; gap:12px;">
                <div style="width:36px; height:36px; border-radius:9px; background:#dbeafe; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg class="w-4.5 h-4.5" style="width:18px; height:18px; color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p style="font-size:13.5px; font-weight:700; color:#1e40af; margin-bottom:4px;">Cara Mengajukan Izin</p>
                    <p style="font-size:12.5px; color:#3b82f6; line-height:1.6;">Klik tombol "Buat Pengajuan Baru" dan isi formulir. Pengajuan akan dikirim ke admin untuk diproses.</p>
                </div>
            </div>
        </div>
        <div style="padding:18px 20px; background:#fffbeb; border-radius:12px; border:1px solid #fde68a;">
            <div style="display:flex; align-items:flex-start; gap:12px;">
                <div style="width:36px; height:36px; border-radius:9px; background:#fef3c7; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg class="w-4.5 h-4.5" style="width:18px; height:18px; color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <p style="font-size:13.5px; font-weight:700; color:#92400e; margin-bottom:4px;">Sakit? Wajib Upload Surat</p>
                    <p style="font-size:12.5px; color:#b45309; line-height:1.6;">Jika mengajukan izin sakit, sertakan surat keterangan dokter dalam format PDF, JPG, atau PNG (maks. 2MB).</p>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
@media (max-width: 900px) {
    .stat-grid-4 { grid-template-columns: repeat(2, 1fr) !important; }
    .tips-grid { grid-template-columns: 1fr !important; }
}
@media (max-width: 480px) {
    .stat-grid-4 { grid-template-columns: 1fr !important; }
}
</style>
@endsection