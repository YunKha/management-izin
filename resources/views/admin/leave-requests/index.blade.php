@extends('layouts.dashboard')
@section('title', 'Semua Pengajuan')
@section('page-title', 'Daftar Pengajuan')
@section('page-subtitle', 'Kelola seluruh pengajuan izin karyawan')

@section('content')
<div style="display:flex; flex-direction:column; gap:20px;">

    <!-- ─── Filter Card ─── -->
    <div class="card">
        <div class="card-header">
            <div class="card-title" style="display:flex; align-items:center; gap:8px;">
                <svg class="w-4 h-4" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                Filter & Pencarian
            </div>
            <a href="{{ route('admin.export', request()->query()) }}" class="btn btn-green btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.leave-requests.index') }}" method="GET">
                <div style="display:grid; grid-template-columns: 2fr repeat(3, 1fr) 1fr 1fr auto; gap:12px; align-items:end;">

                    <div>
                        <label class="form-label">Cari Karyawan</label>
                        <div style="position:relative;">
                            <div style="position:absolute; left:12px; top:50%; transform:translateY(-50%); pointer-events:none;">
                                <svg class="w-4 h-4" style="color:#94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-input" style="padding-left:36px;"
                                placeholder="Nama atau NIP...">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-input" style="appearance:none; background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E\"); background-repeat:no-repeat; background-position:right 10px center; background-size:16px; padding-right:32px;">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>✅ Disetujui</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>❌ Ditolak</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-input" style="appearance:none; background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E\"); background-repeat:no-repeat; background-position:right 10px center; background-size:16px; padding-right:32px;">
                            <option value="">Semua Jenis</option>
                            <option value="izin" {{ request('jenis') === 'izin' ? 'selected' : '' }}>📋 Izin</option>
                            <option value="cuti" {{ request('jenis') === 'cuti' ? 'selected' : '' }}>🏖️ Cuti</option>
                            <option value="sakit" {{ request('jenis') === 'sakit' ? 'selected' : '' }}>🏥 Sakit</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Departemen</label>
                        <select name="department_id" class="form-input" style="appearance:none; background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E\"); background-repeat:no-repeat; background-position:right 10px center; background-size:16px; padding-right:32px;">
                            <option value="">Semua Dept.</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Dari</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Sampai</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
                    </div>

                    <div style="display:flex; gap:8px;">
                        <button type="submit" class="btn btn-blue">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            Filter
                        </button>
                        @if(request()->hasAny(['search','status','jenis','department_id','date_from','date_to']))
                            <a href="{{ route('admin.leave-requests.index') }}" class="btn btn-outline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ─── Table ─── -->
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Hasil Pencarian</div>
                <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">
                    Menampilkan {{ $leaveRequests->firstItem() ?? 0 }}–{{ $leaveRequests->lastItem() ?? 0 }} dari {{ $leaveRequests->total() }} data
                </div>
            </div>
        </div>

        @if($leaveRequests->isEmpty())
            <div style="text-align:center; padding:60px 20px; color:var(--text-muted);">
                <svg class="w-16 h-16 mx-auto mb-4" style="color:#e2e8f0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p style="font-size:15px; font-weight:600; margin-bottom:6px;">Tidak ada data ditemukan</p>
                <p style="font-size:13px;">Coba ubah filter pencarian Anda</p>
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Departemen / Posisi</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaveRequests as $req)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div class="avatar" style="background: linear-gradient(135deg, #1e4db7, #7c3aed);">
                                        {{ strtoupper(substr($req->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:600;">{{ $req->user->name }}</div>
                                        <div style="font-size:12px; color:var(--text-muted); font-family:'DM Mono',monospace;">{{ $req->user->nip }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:13px;">{{ $req->user->department?->name ?? '—' }}</div>
                                <div style="font-size:12px; color:var(--text-muted);">{{ $req->user->position ?? '—' }}</div>
                            </td>
                            <td><span class="badge badge-{{ $req->jenis }}">{{ $req->jenis_label }}</span></td>
                            <td style="font-size:13px;">
                                <div>{{ $req->tanggal_mulai->format('d M Y') }}</div>
                                <div style="color:var(--text-muted);">s/d {{ $req->tanggal_selesai->format('d M Y') }}</div>
                            </td>
                            <td>
                                <span style="font-size:13px; font-weight:600; color:var(--text-secondary);">
                                    {{ $req->tanggal_mulai->diffInDays($req->tanggal_selesai) + 1 }} hari
                                </span>
                            </td>
                            <td><span class="badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                            <td style="text-align:right;">
                                <a href="{{ route('admin.leave-requests.show', $req) }}" class="btn btn-outline btn-sm">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($leaveRequests->hasPages())
            <div style="padding:16px 20px; border-top:1px solid var(--border);">
                {{ $leaveRequests->withQueryString()->links() }}
            </div>
            @endif
        @endif
    </div>
</div>

<style>
@media (max-width: 900px) {
    .filter-grid { grid-template-columns: 1fr 1fr !important; }
}
@media (max-width: 600px) {
    .filter-grid { grid-template-columns: 1fr !important; }
}
</style>
@endsection