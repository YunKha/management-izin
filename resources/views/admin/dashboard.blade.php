@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Monitoring pengajuan izin karyawan')

@section('content')
<div style="display:flex; flex-direction:column; gap:24px;">

    <!-- ─── Stat Cards ─── -->
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px;">
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#eff6ff;">
                <svg class="w-6 h-6" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $totalRequests }}</div>
                <div class="stat-label">Total Pengajuan</div>
                <div class="stat-trend" style="color:#2563eb;">Semua periode</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#fffbeb;">
                <svg class="w-6 h-6" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $totalPending }}</div>
                <div class="stat-label">Menunggu Persetujuan</div>
                <div class="stat-trend" style="color:#d97706;">Perlu ditindaklanjuti</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#f0fdf4;">
                <svg class="w-6 h-6" style="color:#10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $totalApproved }}</div>
                <div class="stat-label">Disetujui</div>
                <div class="stat-trend" style="color:#10b981;">Pengajuan diterima</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#fef2f2;">
                <svg class="w-6 h-6" style="color:#ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $totalRejected }}</div>
                <div class="stat-label">Ditolak</div>
                <div class="stat-trend" style="color:#ef4444;">Pengajuan ditolak</div>
            </div>
        </div>
    </div>

    <!-- ─── Monthly Stats + Today's Leave ─── -->
    <div style="display:grid; grid-template-columns:1fr 2fr; gap:16px;">

        <!-- Monthly breakdown -->
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Bulan Ini</div>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">{{ now()->format('F Y') }}</div>
                </div>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:12px;">
                <!-- Izin -->
                <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 14px; background:#eff6ff; border-radius:10px; border:1px solid #bfdbfe;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:8px; height:8px; border-radius:50%; background:#2563eb;"></div>
                        <span style="font-size:13.5px; font-weight:600; color:#1e40af;">Izin</span>
                    </div>
                    <span style="font-size:20px; font-weight:800; color:#1e40af;">{{ $monthlyStats['izin'] ?? 0 }}</span>
                </div>
                <!-- Sakit -->
                <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 14px; background:#fef2f2; border-radius:10px; border:1px solid #fecaca;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:8px; height:8px; border-radius:50%; background:#ef4444;"></div>
                        <span style="font-size:13.5px; font-weight:600; color:#991b1b;">Sakit</span>
                    </div>
                    <span style="font-size:20px; font-weight:800; color:#991b1b;">{{ $monthlyStats['sakit'] ?? 0 }}</span>
                </div>
                <!-- Cuti -->
                <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 14px; background:#ede9fe; border-radius:10px; border:1px solid #ddd6fe;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:8px; height:8px; border-radius:50%; background:#7c3aed;"></div>
                        <span style="font-size:13.5px; font-weight:600; color:#5b21b6;">Cuti</span>
                    </div>
                    <span style="font-size:20px; font-weight:800; color:#5b21b6;">{{ $monthlyStats['cuti'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        <!-- Today's leaves -->
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title" style="display:flex; align-items:center; gap:8px;">
                        <span style="width:8px; height:8px; border-radius:50%; background:#10b981; display:inline-block; animation: pulse 2s infinite;"></span>
                        Karyawan Izin Hari Ini
                    </div>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>
            </div>
            <div class="card-body">
                @if($todayLeaves->isEmpty())
                    <div style="text-align:center; padding:32px 0; color:var(--text-muted);">
                        <svg class="w-12 h-12 mx-auto mb-3" style="color:#cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p style="font-size:14px; font-weight:500;">Tidak ada karyawan yang izin hari ini</p>
                        <p style="font-size:12.5px; margin-top:4px;">Semua karyawan hadir</p>
                    </div>
                @else
                    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:10px;">
                        @foreach($todayLeaves as $leave)
                        <div style="padding:12px 14px; border-radius:10px; border:1px solid var(--border); background:#fafafa; display:flex; align-items:center; gap:10px;">
                            <div class="avatar" style="background: linear-gradient(135deg, #{{ substr(md5($leave->user->name), 0, 6) }}, #1e4db7); font-size:12px;">
                                {{ strtoupper(substr($leave->user->name, 0, 2)) }}
                            </div>
                            <div style="flex:1; min-width:0;">
                                <div style="font-size:13px; font-weight:600; color:var(--text-primary); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $leave->user->name }}</div>
                                <div style="margin-top:3px;">
                                    <span class="badge badge-{{ $leave->jenis }}">{{ $leave->jenis_label }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ─── Recent Requests Table ─── -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">Pengajuan Terbaru</div>
            <a href="{{ route('admin.leave-requests.index') }}" class="btn btn-outline btn-sm">
                Lihat Semua
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th>Jenis</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRequests as $req)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div class="avatar" style="background: linear-gradient(135deg, #1e4db7, #7c3aed);">
                                    {{ strtoupper(substr($req->user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600; font-size:13.5px;">{{ $req->user->name }}</div>
                                    <div style="font-size:12px; color:var(--text-muted); font-family:'DM Mono',monospace;">{{ $req->user->nip }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="color:var(--text-secondary);">{{ $req->user->department?->name ?? '—' }}</td>
                        <td><span class="badge badge-{{ $req->jenis }}">{{ $req->jenis_label }}</span></td>
                        <td style="color:var(--text-secondary); font-size:13px;">{{ $req->tanggal_mulai->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $req->status }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.leave-requests.show', $req) }}" class="btn btn-outline btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px; color:var(--text-muted);">
                            Belum ada pengajuan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
    @media (max-width: 900px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr) !important; }
        .middle-grid { grid-template-columns: 1fr !important; }
    }
    @media (max-width: 500px) {
        .stat-grid { grid-template-columns: 1fr !important; }
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }
</style>
@endsection