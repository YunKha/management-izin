@extends('layouts.dashboard')
@section('title', 'Dashboard Karyawan')

@section('content')
<div class="space-y-8">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 p-8 text-white shadow-2xl">
        <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative">
            <h1 class="text-3xl font-bold">Selamat Datang, {{ $user->name }}! 👋</h1>
            <p class="mt-2 text-blue-100 text-lg">{{ $user->department?->name ?? 'Departemen' }} • {{ $user->position ?? 'Karyawan' }}</p>
            <a href="{{ route('karyawan.leave-requests.create') }}" class="inline-flex items-center gap-2 mt-4 px-6 py-3 bg-white text-blue-700 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Buat Pengajuan Baru
            </a>
        </div>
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
                <p class="text-amber-100 text-sm font-medium">Pending</p>
                <p class="text-3xl font-bold mt-2">{{ $pendingRequests }}</p>
            </div>
        </div>
        <div class="stat-card bg-gradient-to-br from-emerald-500 to-green-600">
            <div class="relative">
                <p class="text-emerald-100 text-sm font-medium">Disetujui</p>
                <p class="text-3xl font-bold mt-2">{{ $approvedRequests }}</p>
            </div>
        </div>
        <div class="stat-card bg-gradient-to-br from-rose-500 to-red-600">
            <div class="relative">
                <p class="text-rose-100 text-sm font-medium">Ditolak</p>
                <p class="text-3xl font-bold mt-2">{{ $rejectedRequests }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Requests -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Pengajuan Terakhir</h2>
            <a href="{{ route('karyawan.leave-requests.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua →</a>
        </div>

        @if($recentRequests->isEmpty())
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-gray-500">Belum ada pengajuan</p>
                <a href="{{ route('karyawan.leave-requests.create') }}" class="inline-block mt-4 text-blue-600 hover:text-blue-800 font-medium">Buat pengajuan pertama Anda →</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentRequests as $request)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $request->jenis === 'izin' ? 'bg-blue-100 text-blue-700' : ($request->jenis === 'sakit' ? 'bg-red-100 text-red-700' : 'bg-purple-100 text-purple-700') }}">
                                    {{ $request->jenis_label }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-sm text-gray-600">
                                {{ $request->tanggal_mulai->format('d/m/Y') }} - {{ $request->tanggal_selesai->format('d/m/Y') }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $request->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($request->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <a href="{{ route('karyawan.leave-requests.show', $request) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
