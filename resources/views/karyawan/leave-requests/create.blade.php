@extends('layouts.dashboard')
@section('title', 'Buat Pengajuan')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('karyawan.leave-requests.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">← Kembali ke Daftar</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Buat Pengajuan Baru</h1>
        <p class="text-gray-500 mt-1">Isi form di bawah ini untuk mengajukan izin, cuti, atau sakit</p>
    </div>

    <!-- Form Card -->
    <div class="glass-card p-8">
        <form action="{{ route('karyawan.leave-requests.store') }}" method="POST" enctype="multipart/form-data" id="leaveForm">
            @csrf

            <!-- Info Karyawan -->
            <div class="mb-8 p-4 bg-blue-50 rounded-xl border border-blue-100">
                <h3 class="text-sm font-semibold text-blue-800 mb-3">Informasi Karyawan</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Nama:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ Auth::user()->name }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">NIP:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ Auth::user()->nip }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Departemen:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ Auth::user()->department?->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Posisi:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ Auth::user()->position ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Jenis Pengajuan -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Pengajuan <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-3 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="jenis" value="izin" class="peer sr-only" {{ old('jenis') === 'izin' ? 'checked' : '' }} onchange="toggleFileRequired()">
                        <div class="p-4 rounded-xl border-2 border-gray-200 text-center transition-all peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-blue-300">
                            <div class="text-2xl mb-1">📋</div>
                            <div class="font-semibold text-gray-700">Izin</div>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="jenis" value="cuti" class="peer sr-only" {{ old('jenis') === 'cuti' ? 'checked' : '' }} onchange="toggleFileRequired()">
                        <div class="p-4 rounded-xl border-2 border-gray-200 text-center transition-all peer-checked:border-purple-500 peer-checked:bg-purple-50 hover:border-purple-300">
                            <div class="text-2xl mb-1">🏖️</div>
                            <div class="font-semibold text-gray-700">Cuti</div>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="jenis" value="sakit" class="peer sr-only" {{ old('jenis') === 'sakit' ? 'checked' : '' }} onchange="toggleFileRequired()">
                        <div class="p-4 rounded-xl border-2 border-gray-200 text-center transition-all peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300">
                            <div class="text-2xl mb-1">🏥</div>
                            <div class="font-semibold text-gray-700">Sakit</div>
                        </div>
                    </label>
                </div>
                @error('jenis')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('tanggal_mulai') border-red-500 @enderror">
                    @error('tanggal_mulai')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="tanggal_selesai" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('tanggal_selesai') border-red-500 @enderror">
                    @error('tanggal_selesai')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Alasan -->
            <div class="mb-6">
                <label for="alasan" class="block text-sm font-semibold text-gray-700 mb-2">Alasan <span class="text-red-500">*</span></label>
                <textarea name="alasan" id="alasan" rows="4" placeholder="Tuliskan alasan pengajuan Anda..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none @error('alasan') border-red-500 @enderror">{{ old('alasan') }}</textarea>
                @error('alasan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- File Upload -->
            <div class="mb-8" id="file-upload-section">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Upload Surat
                    <span id="file-required-badge" class="hidden text-red-500">* (Wajib untuk Sakit)</span>
                    <span id="file-optional-badge" class="text-gray-400 text-xs">(Opsional)</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition-all">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-sm text-gray-500 mb-2">Drag & drop file atau klik untuk memilih</p>
                    <p class="text-xs text-gray-400">Format: PDF, JPG, PNG (Maks. 2MB)</p>
                    <input type="file" name="file_surat" id="file_surat" accept=".pdf,.jpg,.jpeg,.png" class="mt-4 text-sm">
                </div>
                @error('file_surat')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="flex items-center gap-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold hover:from-blue-700 hover:to-indigo-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Kirim Pengajuan
                </button>
                <a href="{{ route('karyawan.leave-requests.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function toggleFileRequired() {
        const jenis = document.querySelector('input[name="jenis"]:checked')?.value;
        const requiredBadge = document.getElementById('file-required-badge');
        const optionalBadge = document.getElementById('file-optional-badge');

        if (jenis === 'sakit') {
            requiredBadge.classList.remove('hidden');
            optionalBadge.classList.add('hidden');
        } else {
            requiredBadge.classList.add('hidden');
            optionalBadge.classList.remove('hidden');
        }
    }

    // Run on page load
    document.addEventListener('DOMContentLoaded', toggleFileRequired);
</script>
@endpush
@endsection
