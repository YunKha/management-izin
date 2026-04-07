@extends('layouts.dashboard')
@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan')
@section('page-subtitle', 'Status dan informasi pengajuan izin Anda')

@section('content')
<div style="max-width:780px; display:flex; flex-direction:column; gap:20px;">

    <!-- Back -->
    <a href="{{ route('karyawan.leave-requests.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:13.5px; font-weight:600; color:var(--text-secondary); text-decoration:none; transition:color 0.15s;" onmouseover="this.style.color='#2563eb'" onmouseout="this.style.color='var(--text-secondary)'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Riwayat
    </a>

    <!-- Status Banner -->
    @if($leaveRequest->status === 'pending')
    <div style="padding:20px 24px; background:#fffbeb; border:1px solid #fde68a; border-radius:14px; border-left:5px solid #f59e0b; display:flex; align-items:center; gap:14px;">
        <div style="width:42px; height:42px; background:#fef3c7; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:20px;">⏳</div>
        <div>
            <p style="font-size:14px; font-weight:700; color:#92400e;">Menunggu Persetujuan</p>
            <p style="font-size:13px; color:#b45309; margin-top:2px;">Pengajuan Anda sedang dalam proses review oleh admin. Harap tunggu notifikasi lebih lanjut.</p>
        </div>
    </div>
    @elseif($leaveRequest->status === 'approved')
    <div style="padding:20px 24px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:14px; border-left:5px solid #10b981; display:flex; align-items:center; gap:14px;">
        <div style="width:42px; height:42px; background:#dcfce7; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:20px;">✅</div>
        <div>
            <p style="font-size:14px; font-weight:700; color:#166534;">Pengajuan Disetujui!</p>
            <p style="font-size:13px; color:#15803d; margin-top:2px;">Pengajuan Anda telah disetujui oleh <strong>{{ $leaveRequest->approver?->name ?? '—' }}</strong>.</p>
        </div>
    </div>
    @else
    <div style="padding:20px 24px; background:#fef2f2; border:1px solid #fecaca; border-radius:14px; border-left:5px solid #ef4444;">
        <div style="display:flex; align-items:flex-start; gap:14px;">
            <div style="width:42px; height:42px; background:#fee2e2; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:20px;">❌</div>
            <div>
                <p style="font-size:14px; font-weight:700; color:#991b1b;">Pengajuan Ditolak</p>
                <p style="font-size:13px; color:#b91c1c; margin-top:2px;">Ditolak oleh <strong>{{ $leaveRequest->approver?->name ?? '—' }}</strong></p>
                @if($leaveRequest->rejection_reason)
                <div style="margin-top:10px; padding:10px 14px; background:rgba(255,255,255,0.6); border-radius:8px; border:1px solid #fecaca;">
                    <p style="font-size:12px; font-weight:700; color:#991b1b; margin-bottom:4px; text-transform:uppercase; letter-spacing:0.05em;">Alasan Penolakan</p>
                    <p style="font-size:13px; color:#b91c1c;">{{ $leaveRequest->rejection_reason }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Detail Info -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">Detail Pengajuan</div>
            <span class="badge badge-{{ $leaveRequest->jenis }}">{{ $leaveRequest->jenis_label }}</span>
        </div>
        <div class="card-body">
            <div class="resp-grid-detail" style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div>
                    <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; color:var(--text-muted); margin-bottom:5px;">Tanggal Pengajuan</p>
                    <p style="font-size:13.5px; font-weight:600;">{{ $leaveRequest->created_at->format('d F Y, H:i') }} WIB</p>
                </div>
                <div>
                    <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; color:var(--text-muted); margin-bottom:5px;">Durasi</p>
                    <p style="font-size:13.5px; font-weight:600;">{{ $leaveRequest->tanggal_mulai->diffInDays($leaveRequest->tanggal_selesai) + 1 }} hari</p>
                </div>
                <div>
                    <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; color:var(--text-muted); margin-bottom:5px;">Tanggal Mulai</p>
                    <p style="font-size:13.5px; font-weight:600;">{{ $leaveRequest->tanggal_mulai->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; color:var(--text-muted); margin-bottom:5px;">Tanggal Selesai</p>
                    <p style="font-size:13.5px; font-weight:600;">{{ $leaveRequest->tanggal_selesai->translatedFormat('l, d F Y') }}</p>
                </div>
                <div style="grid-column:span 2;">
                    <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; color:var(--text-muted); margin-bottom:6px;">Alasan</p>
                    <div style="padding:12px 16px; background:#f8fafc; border-radius:9px; border:1px solid var(--border); font-size:13.5px; line-height:1.7; color:var(--text-primary);">
                        {{ $leaveRequest->alasan }}
                    </div>
                </div>
                @if($leaveRequest->file_surat)
                <div style="grid-column:span 2;">
                    <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; color:var(--text-muted); margin-bottom:6px;">File Surat</p>
                    <a href="{{ asset('storage/' . $leaveRequest->file_surat) }}" target="_blank" class="btn btn-outline btn-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Lihat File Surat
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Activity -->
    @if($leaveRequest->activityLogs->isNotEmpty())
    <div class="card">
        <div class="card-header">
            <div class="card-title">Riwayat Aktivitas</div>
        </div>
        <div class="card-body">
            <div style="position:relative; padding-left:24px;">
                <div style="position:absolute; left:9px; top:4px; bottom:4px; width:1px; background:var(--border);"></div>
                @foreach($leaveRequest->activityLogs->sortByDesc('created_at') as $log)
                <div style="position:relative; margin-bottom:18px;">
                    <div style="position:absolute; left:-15px; top:3px; width:10px; height:10px; border-radius:50%;
                        background:{{ $log->action === 'approved' ? '#10b981' : ($log->action === 'rejected' ? '#ef4444' : ($log->action === 'created' ? '#2563eb' : '#94a3b8')) }};
                        box-shadow: 0 0 0 3px {{ $log->action === 'approved' ? '#dcfce7' : ($log->action === 'rejected' ? '#fee2e2' : ($log->action === 'created' ? '#dbeafe' : '#f1f5f9')) }};
                        border: 2px solid #fff;"></div>
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
                        <p style="font-size:13.5px; color:var(--text-primary);">{{ $log->description }}</p>
                        <span style="font-size:11.5px; color:var(--text-muted); white-space:nowrap; font-family:'DM Mono',monospace;">{{ $log->created_at->format('d/m H:i') }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

</div>
@endsection