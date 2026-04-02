@extends('layouts.dashboard')
@section('title', 'Riwayat Pengajuan')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Pengajuan</h1>
            <p class="text-gray-500 mt-1">Daftar semua pengajuan izin, cuti, dan sakit Anda</p>
        </div>
        <a href="{{ route('karyawan.leave-requests.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold hover:from-blue-700 hover:to-indigo-700 transition-all shadow-lg hover:shadow-xl text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Pengajuan
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        @if($leaveRequests->isEmpty())
            <div class="text-center py-16">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-gray-500 text-lg">Belum ada pengajuan</p>
                <a href="{{ route('karyawan.leave-requests.create') }}" class="inline-block mt-4 text-blue-600 hover:text-blue-800 font-semibold">Buat pengajuan pertama →</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50/80">
                        <tr>
                            <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis</th>
                            <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Alasan</th>
                            <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($leaveRequests as $index => $request)
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="py-4 px-6 text-sm text-gray-600">{{ $leaveRequests->firstItem() + $index }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $request->jenis === 'izin' ? 'bg-blue-100 text-blue-700' : ($request->jenis === 'sakit' ? 'bg-red-100 text-red-700' : 'bg-purple-100 text-purple-700') }}">
                                    {{ $request->jenis_label }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-sm text-gray-600">
                                {{ $request->tanggal_mulai->format('d/m/Y') }} - {{ $request->tanggal_selesai->format('d/m/Y') }}
                            </td>
                            <td class="py-4 px-6 text-sm text-gray-600 max-w-xs truncate">{{ $request->alasan }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $request->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($request->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                                    ● {{ ucfirst($request->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <a href="{{ route('karyawan.leave-requests.show', $request) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium hover:underline">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $leaveRequests->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
