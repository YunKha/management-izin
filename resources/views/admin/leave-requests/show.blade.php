@extends('layouts.dashboard')
@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan')
@section('page-subtitle', 'Tinjau dan proses pengajuan izin')

@section('content')
<div style="display:flex; flex-direction:column; gap:20px; max-width:900px;">

    <!-- Back -->
    <a href="{{ route('admin.leave-requests.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:13.5px; font-weight:600; color:var(--text-secondary); text-decoration:none; transition:color 0.15s;" onmouseover="this.style.color='#2563eb'" onmouseout="this.style.color='var(--text-secondary)'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Daftar Pengajuan
    </a>

    <!-- ─── Status Banner ─── -->
    @if($leaveRequest->status === 'pending')
    <div class="status-banner" style="display:flex; align-items:center; justify-content:space-between; padding:18px 22px; background:#fffbeb; border:1px solid #fde68a; border-radius:14px; border-left:5px solid #f59e0b; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:center; gap:14px;">
            <div class="status-banner-icon" style="width:44px; height:44px; border-radius:12px; background:#fef3c7; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <svg class="w-5 h-5" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p style="font-size:14px; font-weight:700; color:#92400e;">Menunggu Persetujuan</p>
                <p style="font-size:12.5px; color:#b45309; margin-top:2px;">Pengajuan ini belum diproses. Silakan tinjau dan ambil keputusan.</p>
            </div>
        </div>
        <span class="badge badge-pending">⏳ Pending</span>
    </div>

    @elseif($leaveRequest->status === 'approved')
    <div style="padding:18px 22px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:14px; border-left:5px solid #10b981;">
        <div style="display:flex; align-items:center; gap:14px;">
            <div style="width:44px; height:44px; border-radius:12px; background:#dcfce7; display:flex; align-items:center; justify-content:center;">
                <svg class="w-5 h-5" style="color:#10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p style="font-size:14px; font-weight:700; color:#166534;">Pengajuan Disetujui</p>
                <p style="font-size:12.5px; color:#15803d; margin-top:2px;">Disetujui oleh: <strong>{{ $leaveRequest->approver?->name ?? '—' }}</strong></p>
            </div>
        </div>
    </div>

    @else
    <div style="padding:18px 22px; background:#fef2f2; border:1px solid #fecaca; border-radius:14px; border-left:5px solid #ef4444;">
        <div style="display:flex; align-items:center; gap:14px;">
            <div style="width:44px; height:44px; border-radius:12px; background:#fee2e2; display:flex; align-items:center; justify-content:center;">
                <svg class="w-5 h-5" style="color:#ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p style="font-size:14px; font-weight:700; color:#991b1b;">Pengajuan Ditolak</p>
                <p style="font-size:12.5px; color:#b91c1c; margin-top:2px;">Ditolak oleh: <strong>{{ $leaveRequest->approver?->name ?? '—' }}</strong></p>
                @if($leaveRequest->rejection_reason)
                <div style="margin-top:10px; padding:10px 14px; background:rgba(255,255,255,0.7); border-radius:8px; border:1px solid #fecaca;">
                    <p style="font-size:12px; font-weight:600; color:#991b1b; margin-bottom:4px;">Alasan Penolakan:</p>
                    <p style="font-size:13px; color:#b91c1c;">{{ $leaveRequest->rejection_reason }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- ─── Info Grid ─── -->
    <div class="resp-grid-3-2" style="display:grid; grid-template-columns:3fr 2fr; gap:16px;">

        <!-- Left: Request Details -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">Informasi Pengajuan</div>
                <span class="badge badge-{{ $leaveRequest->jenis }}">{{ $leaveRequest->jenis_label }}</span>
            </div>
            <div class="card-body">
                <div class="resp-grid-detail" style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                    <div>
                        <p style="font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); margin-bottom:4px;">Tanggal Pengajuan</p>
                        <p style="font-size:13.5px; font-weight:600;">{{ $leaveRequest->created_at->format('d F Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <p style="font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); margin-bottom:4px;">Durasi</p>
                        <p style="font-size:13.5px; font-weight:600;">{{ $leaveRequest->tanggal_mulai->diffInDays($leaveRequest->tanggal_selesai) + 1 }} hari kerja</p>
                    </div>
                    <div>
                        <p style="font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); margin-bottom:4px;">Tanggal Mulai</p>
                        <p style="font-size:13.5px; font-weight:600;">{{ $leaveRequest->tanggal_mulai->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <div>
                        <p style="font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); margin-bottom:4px;">Tanggal Selesai</p>
                        <p style="font-size:13.5px; font-weight:600;">{{ $leaveRequest->tanggal_selesai->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <div style="grid-column:span 2;">
                        <p style="font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); margin-bottom:6px;">Alasan</p>
                        <div style="padding:12px 14px; background:#f8fafc; border-radius:9px; border:1px solid var(--border); font-size:13.5px; line-height:1.6; color:var(--text-primary);">
                            {{ $leaveRequest->alasan }}
                        </div>
                    </div>
                    @if($leaveRequest->file_surat)
                    <div style="grid-column:span 2;">
                        <p style="font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); margin-bottom:6px;">File Surat</p>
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

        <!-- Right: Employee Info + Action -->
        <div style="display:flex; flex-direction:column; gap:16px;">
            <!-- Employee Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Data Karyawan</div>
                </div>
                <div class="card-body">
                    <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid var(--border);">
                        <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #1e4db7, #7c3aed); display:flex; align-items:center; justify-content:center; font-size:16px; font-weight:700; color:#fff; flex-shrink:0;">
                            {{ strtoupper(substr($leaveRequest->user->name, 0, 2)) }}
                        </div>
                        <div>
                            <p style="font-size:15px; font-weight:700; color:var(--text-primary);">{{ $leaveRequest->user->name }}</p>
                            <p style="font-size:12px; color:var(--text-muted); font-family:'DM Mono',monospace; margin-top:2px;">{{ $leaveRequest->user->nip }}</p>
                        </div>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <div style="display:flex; justify-content:space-between; font-size:13px;">
                            <span style="color:var(--text-muted);">Departemen</span>
                            <span style="font-weight:600;">{{ $leaveRequest->user->department?->name ?? '—' }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:13px;">
                            <span style="color:var(--text-muted);">Posisi</span>
                            <span style="font-weight:600;">{{ $leaveRequest->user->position ?? '—' }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:13px;">
                            <span style="color:var(--text-muted);">Email</span>
                            <span style="font-weight:600; font-size:12px;">{{ $leaveRequest->user->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Card -->
            @if($leaveRequest->isPending())
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Ambil Keputusan</div>
                </div>
                <div class="card-body" style="display:flex; flex-direction:column; gap:12px;">
                    <!-- Approve -->
                    <form action="{{ route('admin.leave-requests.approve', $leaveRequest) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-green" style="width:100%; justify-content:center;"
                            onclick="return confirm('Yakin ingin menyetujui pengajuan ini? Data akan disinkronkan ke Google Sheets.')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Setujui Pengajuan
                        </button>
                    </form>

                    <div style="position:relative; text-align:center;">
                        <div style="border-top:1px solid var(--border); margin-top:6px;"></div>
                        <span style="position:absolute; top:-10px; left:50%; transform:translateX(-50%); background:#fff; padding:0 10px; font-size:11.5px; color:var(--text-muted);">atau</span>
                    </div>

                    <!-- Reject -->
                    <form action="{{ route('admin.leave-requests.reject', $leaveRequest) }}" method="POST">
                        @csrf
                        <div style="margin-bottom:8px;">
                            <label class="form-label">Alasan Penolakan <span style="color:#ef4444;">*</span></label>
                            <textarea name="rejection_reason" rows="3"
                                class="form-input {{ $errors->has('rejection_reason') ? 'border-red-500' : '' }}"
                                style="resize:none;"
                                placeholder="Tuliskan alasan penolakan..."></textarea>
                            @error('rejection_reason')
                                <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-red" style="width:100%; justify-content:center;"
                            onclick="return confirm('Yakin ingin menolak pengajuan ini?')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- ─── Activity Log ─── -->
    @if($leaveRequest->activityLogs->isNotEmpty())
    <div class="card">
        <div class="card-header">
            <div class="card-title">Riwayat Aktivitas</div>
        </div>
        <div class="card-body">
            <div style="position:relative; padding-left:24px;">
                <div style="position:absolute; left:9px; top:0; bottom:0; width:1px; background:var(--border);"></div>
                @foreach($leaveRequest->activityLogs->sortByDesc('created_at') as $log)
                <div style="position:relative; margin-bottom:20px; padding-left:16px;">
                    <div style="position:absolute; left:-15px; top:4px; width:10px; height:10px; border-radius:50%; border:2px solid #fff;
                        background: {{ $log->action === 'approved' ? '#10b981' : ($log->action === 'rejected' ? '#ef4444' : ($log->action === 'created' ? '#2563eb' : '#94a3b8')) }};
                        box-shadow: 0 0 0 3px {{ $log->action === 'approved' ? '#dcfce7' : ($log->action === 'rejected' ? '#fee2e2' : ($log->action === 'created' ? '#dbeafe' : '#f1f5f9')) }};
                    "></div>
                    <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px;">
                        <div>
                            <p style="font-size:13.5px; font-weight:500; color:var(--text-primary);">{{ $log->description }}</p>
                        </div>
                        <p style="font-size:11.5px; color:var(--text-muted); white-space:nowrap; flex-shrink:0; font-family:'DM Mono',monospace;">{{ $log->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

</div>
@endsection