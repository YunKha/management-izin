@extends('layouts.dashboard')
@section('title', 'Detail Pengajuan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <a href="{{ route('karyawan.leave-requests.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">← Kembali ke Daftar</a>

    <!-- Status Banner -->
    <div class="rounded-2xl p-6 {{ $leaveRequest->status === 'pending' ? 'bg-yellow-50 border border-yellow-200' : ($leaveRequest->status === 'approved' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200') }}">
        <div class="flex items-center gap-3">
            @if($leaveRequest->status === 'pending')
                <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center"><span class="text-2xl">⏳</span></div>
            @elseif($leaveRequest->status === 'approved')
                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center"><span class="text-2xl">✅</span></div>
            @else
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center"><span class="text-2xl">❌</span></div>
            @endif
            <div>
                <h2 class="text-lg font-bold {{ $leaveRequest->status === 'pending' ? 'text-yellow-800' : ($leaveRequest->status === 'approved' ? 'text-green-800' : 'text-red-800') }}">
                    Status: {{ ucfirst($leaveRequest->status) }}
                </h2>
                @if($leaveRequest->approver)
                    <p class="text-sm {{ $leaveRequest->status === 'approved' ? 'text-green-600' : 'text-red-600' }}">
                        Diproses oleh: {{ $leaveRequest->approver->name }}
                    </p>
                @endif
            </div>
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
        <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Pengajuan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Nama</p>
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
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Jenis</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                    {{ $leaveRequest->jenis === 'izin' ? 'bg-blue-100 text-blue-700' : ($leaveRequest->jenis === 'sakit' ? 'bg-red-100 text-red-700' : 'bg-purple-100 text-purple-700') }}">
                    {{ $leaveRequest->jenis_label }}
                </span>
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
                <p class="text-sm text-gray-800">{{ $leaveRequest->alasan }}</p>
            </div>
            @if($leaveRequest->file_surat)
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">File Surat</p>
                <a href="{{ asset('storage/' . $leaveRequest->file_surat) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 rounded-xl text-sm font-medium hover:bg-blue-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Lihat File
                </a>
            </div>
            @endif
        </div>
    </div>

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
                <div>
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
