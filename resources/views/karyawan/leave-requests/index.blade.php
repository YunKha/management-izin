@extends('layouts.dashboard')
@section('title', 'Riwayat Pengajuan')
@section('page-title', 'Riwayat Pengajuan')
@section('page-subtitle', 'Semua pengajuan izin yang pernah Anda buat')

@section('content')
<div style="display:flex; flex-direction:column; gap:20px;">

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Pengajuan</div>
                <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">Total {{ $leaveRequests->total() }} pengajuan</div>
            </div>
            <a href="{{ route('karyawan.leave-requests.create') }}" class="btn btn-blue btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Pengajuan
            </a>
        </div>

        @if($leaveRequests->isEmpty())
        <div style="text-align:center; padding:60px 20px; color:var(--text-muted);">
            <svg class="w-16 h-16 mx-auto mb-4" style="color:#e2e8f0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p style="font-size:15px; font-weight:600; margin-bottom:6px;">Belum ada pengajuan</p>
            <p style="font-size:13px; margin-bottom:16px;">Buat pengajuan izin pertama Anda</p>
            <a href="{{ route('karyawan.leave-requests.create') }}" class="btn btn-blue btn-sm" style="display:inline-flex;">
                Buat Pengajuan
            </a>
        </div>
        @else
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Durasi</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaveRequests as $index => $req)
                    <tr>
                        <td style="color:var(--text-muted); font-size:13px; font-family:'DM Mono',monospace;">
                            {{ $leaveRequests->firstItem() + $index }}
                        </td>
                        <td><span class="badge badge-{{ $req->jenis }}">{{ $req->jenis_label }}</span></td>
                        <td style="font-size:13px;">
                            <div>{{ $req->tanggal_mulai->format('d M Y') }}</div>
                            <div style="color:var(--text-muted);">s/d {{ $req->tanggal_selesai->format('d M Y') }}</div>
                        </td>
                        <td style="font-size:13px; font-weight:600; color:var(--text-secondary);">
                            {{ $req->tanggal_mulai->diffInDays($req->tanggal_selesai) + 1 }} hari
                        </td>
                        <td style="font-size:13px; max-width:220px;">
                            <div style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:var(--text-secondary);">
                                {{ $req->alasan }}
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
                        </td>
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

        @if($leaveRequests->hasPages())
        <div style="padding:16px 20px; border-top:1px solid var(--border);">
            {{ $leaveRequests->links() }}
        </div>
        @endif
        @endif
    </div>
</div>
@endsection