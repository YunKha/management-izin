@extends('layouts.dashboard')
@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
        <p class="text-gray-500 mt-1">Monitoring pengajuan izin karyawan secara real-time</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <div class="stat-card bg-gradient-to-br from-blue-500 to-blue-600">
            <div class="relative">
                <p class="text-blue-100 text-sm font-medium">Total Pengajuan</p>
                <p class="text-3xl font-bold mt-2">{{ $totalRequests }}</p>
            </div>
        </div>
        <div class="stat-card bg-gradient-to-br from-amber-400 to-orange-500">
            <div class="relative">
                <p class="text-amber-100 text-sm font-medium">Menunggu Persetujuan</p>
                <p class="text-3xl font-bold mt-2">{{ $totalPending }}</p>
            </div>
        </div>
        <div class="stat-card bg-gradient-to-br from-emerald-500 to-green-600">
            <div class="relative">
                <p class="text-emerald-100 text-sm font-medium">Disetujui</p>
                <p class="text-3xl font-bold mt-2">{{ $totalApproved }}</p>
            </div>
        </div>
        <div class="stat-card bg-gradient-to-br from-rose-500 to-red-600">
            <div class="relative">
                <p class="text-rose-100 text-sm font-medium">Ditolak</p>
                <p class="text-3xl font-bold mt-2">{{ $totalRejected }}</p>
            </div>
        </div>
    </div>

    <!-- Monthly Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="glass-card p-6">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center"><span class="text-xl">📋</span></div>
                <div>
                    <p class="text-sm text-gray-500">Izin Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $monthlyStats['izin'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-6">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center"><span class="text-xl">🏥</span></div>
                <div>
                    <p class="text-sm text-gray-500">Sakit Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $monthlyStats['sakit'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-6">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center"><span class="text-xl">🏖️</span></div>
                <div>
                    <p class="text-sm text-gray-500">Cuti Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $monthlyStats['cuti'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Leaves -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></div>
                <h2 class="text-xl font-bold text-gray-800">Karyawan Izin Hari Ini</h2>
            </div>
            <span class="text-sm text-gray-500">{{ now()->format('d F Y') }}</span>
        </div>

        @if($todayLeaves->isEmpty())
            <div class="text-center py-8">
                <p class="text-gray-400 text-lg">✅ Tidak ada karyawan yang izin hari ini</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($todayLeaves as $leave)
                <div class="p-4 rounded-xl border {{ $leave->jenis === 'izin' ? 'border-blue-200 bg-blue-50/50' : ($leave->jenis === 'sakit' ? 'border-red-200 bg-red-50/50' : 'border-purple-200 bg-purple-50/50') }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $leave->jenis === 'izin' ? 'from-blue-400 to-blue-600' : ($leave->jenis === 'sakit' ? 'from-red-400 to-red-600' : 'from-purple-400 to-purple-600') }} flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr($leave->user->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $leave->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $leave->user->department?->name ?? '-' }} • {{ $leave->user->position ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $leave->jenis === 'izin' ? 'bg-blue-100 text-blue-700' : ($leave->jenis === 'sakit' ? 'bg-red-100 text-red-700' : 'bg-purple-100 text-purple-700') }}">
                            {{ $leave->jenis_label }}
                        </span>
                        <span class="text-xs text-gray-400">s/d {{ $leave->tanggal_selesai->format('d/m/Y') }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Recent Requests -->
    <div class="glass-card overflow-hidden">
        <div class="flex items-center justify-between p-6 pb-0">
            <h2 class="text-xl font-bold text-gray-800">Pengajuan Terbaru</h2>
            <a href="{{ route('admin.leave-requests.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto p-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Karyawan</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($recentRequests as $request)
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($request->user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ $request->user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $request->user->nip }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                {{ $request->jenis === 'izin' ? 'bg-blue-100 text-blue-700' : ($request->jenis === 'sakit' ? 'bg-red-100 text-red-700' : 'bg-purple-100 text-purple-700') }}">
                                {{ $request->jenis_label }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-600">
                            {{ $request->tanggal_mulai->format('d/m/Y') }}
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                {{ $request->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($request->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                                ● {{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <a href="{{ route('admin.leave-requests.show', $request) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
