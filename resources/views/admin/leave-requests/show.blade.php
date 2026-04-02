@extends('layouts.dashboard')
@section('title', 'Detail Pengajuan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <a href="{{ route('admin.leave-requests.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">← Kembali ke Daftar</a>

    <!-- Status Banner -->
    <div class="rounded-2xl p-6 {{ $leaveRequest->status === 'pending' ? 'bg-yellow-50 border border-yellow-200' : ($leaveRequest->status === 'approved' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200') }}">
        <div class="flex items-center gap-3">
            @if($leaveRequest->status === 'pending')
                <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center"><span class="text-2xl">⏳</span></div>
                <div>
                    <h2 class="text-lg font-bold text-yellow-800">Menunggu Persetujuan</h2>
                    <p class="text-sm text-yellow-600">Pengajuan ini belum diproses</p>
                </div>
            @elseif($leaveRequest->status === 'approved')
                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center"><span class="text-2xl">✅</span></div>
                <div>
                    <h2 class="text-lg font-bold text-green-800">Disetujui</h2>
                    <p class="text-sm text-green-600">Disetujui oleh: {{ $leaveRequest->approver?->name }}</p>
                </div>
            @else
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center"><span class="text-2xl">❌</span></div>
                <div>
                    <h2 class="text-lg font-bold text-red-800">Ditolak</h2>
                    <p class="text-sm text-red-600">Ditolak oleh: {{ $leaveRequest->approver?->name }}</p>
                </div>
            @endif
        </div>
        @if($leaveRequest->rejection_reason)
            <div class="mt-4 p-3 bg-white/60 rounded-xl">
                <p class="text-sm font-semibold text-red-700 mb-1">Alasan Penolakan:</p>
                <p class="text-sm text-red-600">{{ $leaveRequest->rejection_reason }}</p>
            </div>
        @endif
    </div>

    <!-- Detail Card -->
    <div class="glass-card p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Informasi Pengajuan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Nama Karyawan</p>
                <p class="text-sm font-medium text-gray-800">{{ $leaveRequest->user->name }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">NIP</p>
                <p class="text-sm font-medium text-gray-800">{{ $leaveRequest->user->nip }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Departemen</p>
                <p class="text-sm font-medium text-gray-800">{{ $leaveRequest->user->department?->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Posisi</p>
                <p class="text-sm font-medium text-gray-800">{{ $leaveRequest->user->position ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Jenis Pengajuan</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                    {{ $leaveRequest->jenis === 'izin' ? 'bg-blue-100 text-blue-700' : ($leaveRequest->jenis === 'sakit' ? 'bg-red-100 text-red-700' : 'bg-purple-100 text-purple-700') }}">
                    {{ $leaveRequest->jenis_label }}
                </span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tanggal Pengajuan</p>
                <p class="text-sm font-medium text-gray-800">{{ $leaveRequest->created_at->format('d F Y, H:i') }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tanggal Mulai</p>
                <p class="text-sm font-medium text-gray-800">{{ $leaveRequest->tanggal_mulai->format('d F Y') }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tanggal Selesai</p>
                <p class="text-sm font-medium text-gray-800">{{ $leaveRequest->tanggal_selesai->format('d F Y') }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Alasan</p>
                <p class="text-sm text-gray-800 bg-gray-50 p-3 rounded-lg">{{ $leaveRequest->alasan }}</p>
            </div>
            @if($leaveRequest->file_surat)
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">File Surat</p>
                <a href="{{ asset('storage/' . $leaveRequest->file_surat) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 rounded-xl text-sm font-medium hover:bg-blue-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Lihat File Surat
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Action Buttons (for pending requests) -->
    @if($leaveRequest->isPending())
    <div class="glass-card p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Tindakan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Approve -->
            <form action="{{ route('admin.leave-requests.approve', $leaveRequest) }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')"
                    class="w-full px-6 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white rounded-xl font-semibold hover:from-emerald-600 hover:to-green-700 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Setujui Pengajuan
                </button>
            </form>

            <!-- Reject -->
            <form action="{{ route('admin.leave-requests.reject', $leaveRequest) }}" method="POST" id="rejectForm">
                @csrf
                <div class="mb-3">
                    <textarea name="rejection_reason" placeholder="Tulis alasan penolakan..." rows="2"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all resize-none text-sm @error('rejection_reason') border-red-500 @enderror"></textarea>
                    @error('rejection_reason')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" onclick="return confirm('Yakin ingin menolak pengajuan ini?')"
                    class="w-full px-6 py-4 bg-gradient-to-r from-rose-500 to-red-600 text-white rounded-xl font-semibold hover:from-rose-600 hover:to-red-700 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Tolak Pengajuan
                </button>
            </form>
        </div>
    </div>
    @endif

    <!-- Activity Log -->
    @if($leaveRequest->activityLogs->isNotEmpty())
    <div class="glass-card p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Riwayat Aktivitas</h3>
        <div class="space-y-4">
            @foreach($leaveRequest->activityLogs->sortByDesc('created_at') as $log)
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center text-xs
                    {{ $log->action === 'created' ? 'bg-blue-100 text-blue-600' : ($log->action === 'approved' ? 'bg-green-100 text-green-600' : ($log->action === 'rejected' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600')) }}">
                    {{ $log->action === 'created' ? '📝' : ($log->action === 'approved' ? '✅' : ($log->action === 'rejected' ? '❌' : '📊')) }}
                </div>
                <div class="flex-1">
                    <p class="text-sm text-gray-800">{{ $log->description }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $log->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
