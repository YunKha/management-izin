@extends('layouts.dashboard')
@section('title', 'Buat Pengajuan')
@section('page-title', 'Buat Pengajuan Izin')
@section('page-subtitle', 'Isi formulir pengajuan dengan lengkap dan benar')

@section('content')
<div style="max-width:680px;">

    <!-- Back -->
    <a href="{{ route('karyawan.leave-requests.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:13.5px; font-weight:600; color:var(--text-secondary); text-decoration:none; margin-bottom:20px; transition:color 0.15s;" onmouseover="this.style.color='#2563eb'" onmouseout="this.style.color='var(--text-secondary)'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Riwayat
    </a>

    <form action="{{ route('karyawan.leave-requests.store') }}" method="POST" enctype="multipart/form-data" id="leaveForm">
        @csrf

        <!-- ─── Employee Info ─── -->
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header">
                <div class="card-title">Informasi Pemohon</div>
                <span style="font-size:12px; color:var(--text-muted);">Data diisi otomatis</span>
            </div>
            <div class="card-body">
                <div class="resp-form-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div>
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-input" value="{{ Auth::user()->name }}" readonly style="background:#f8fafc; cursor:not-allowed; color:var(--text-muted);">
                    </div>
                    <div>
                        <label class="form-label">NIP</label>
                        <input type="text" class="form-input" value="{{ Auth::user()->nip }}" readonly style="background:#f8fafc; cursor:not-allowed; color:var(--text-muted); font-family:'DM Mono',monospace;">
                    </div>
                    <div>
                        <label class="form-label">Departemen</label>
                        <input type="text" class="form-input" value="{{ Auth::user()->department?->name ?? '—' }}" readonly style="background:#f8fafc; cursor:not-allowed; color:var(--text-muted);">
                    </div>
                    <div>
                        <label class="form-label">Posisi</label>
                        <input type="text" class="form-input" value="{{ Auth::user()->position ?? '—' }}" readonly style="background:#f8fafc; cursor:not-allowed; color:var(--text-muted);">
                    </div>
                </div>
            </div>
        </div>

        <!-- ─── Leave Details ─── -->
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header">
                <div class="card-title">Detail Pengajuan</div>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:20px;">

                <!-- Jenis Pengajuan -->
                <div>
                    <label class="form-label">Jenis Pengajuan <span style="color:#ef4444;">*</span></label>
                    <div class="resp-grid-jenis" style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:4px;">
                        @foreach(['izin' => ['📋', 'Izin', '#dbeafe', '#1e40af', '#bfdbfe'], 'cuti' => ['🏖️', 'Cuti', '#ede9fe', '#5b21b6', '#ddd6fe'], 'sakit' => ['🏥', 'Sakit', '#fee2e2', '#991b1b', '#fecaca']] as $val => $cfg)
                        <label style="cursor:pointer; position:relative;">
                            <input type="radio" name="jenis" value="{{ $val }}" class="sr-only"
                                {{ old('jenis') === $val ? 'checked' : '' }}
                                onchange="handleJenisChange(this)">
                            <div data-jenis="{{ $val }}" style="padding:16px 12px; border-radius:12px; border:2px solid #e2e8f0; text-align:center; transition:all 0.15s; background:#fff;">
                                <div style="font-size:24px; margin-bottom:6px;">{{ $cfg[0] }}</div>
                                <div style="font-size:13.5px; font-weight:700; color:#374151;">{{ $cfg[1] }}</div>
                                @if($val === 'sakit')
                                    <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">Wajib surat</div>
                                @endif
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('jenis') <p style="font-size:12px; color:#ef4444; margin-top:6px;">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal -->
                <div class="resp-form-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                    <div>
                        <label class="form-label">Tanggal Mulai <span style="color:#ef4444;">*</span></label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                            min="{{ date('Y-m-d') }}"
                            class="form-input {{ $errors->has('tanggal_mulai') ? 'border-red-500' : '' }}"
                            onchange="updateDuration()">
                        @error('tanggal_mulai') <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Tanggal Selesai <span style="color:#ef4444;">*</span></label>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                            min="{{ date('Y-m-d') }}"
                            class="form-input {{ $errors->has('tanggal_selesai') ? 'border-red-500' : '' }}"
                            onchange="updateDuration()">
                        @error('tanggal_selesai') <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Duration indicator -->
                <div id="durationInfo" style="display:none; padding:12px 16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:9px;">
                    <p style="font-size:13px; font-weight:600; color:#166534;">
                        📅 Durasi: <span id="durationText"></span>
                    </p>
                </div>

                <!-- Alasan -->
                <div>
                    <label class="form-label">Alasan Pengajuan <span style="color:#ef4444;">*</span></label>
                    <textarea name="alasan" rows="4"
                        class="form-input {{ $errors->has('alasan') ? 'border-red-500' : '' }}"
                        style="resize:vertical;"
                        placeholder="Jelaskan alasan pengajuan Anda secara singkat dan jelas...">{{ old('alasan') }}</textarea>
                    @error('alasan') <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $message }}</p> @enderror
                </div>

                <!-- File Upload -->
                <div id="fileUploadSection">
                    <label class="form-label">
                        File Surat
                        <span id="fileRequiredBadge" style="display:none; margin-left:4px; padding:2px 8px; background:#fee2e2; color:#991b1b; border-radius:20px; font-size:11px; font-weight:600;">WAJIB</span>
                        <span id="fileOptionalBadge" style="margin-left:4px; padding:2px 8px; background:#f1f5f9; color:#64748b; border-radius:20px; font-size:11px; font-weight:500;">Opsional</span>
                    </label>
                    <label for="file_surat" style="display:block; cursor:pointer;">
                        <div id="dropZone" style="border:2px dashed #cbd5e1; border-radius:12px; padding:32px 20px; text-align:center; transition:all 0.15s; background:#fafafa;"
                            onmouseover="this.style.borderColor='#2563eb'; this.style.background='#eff6ff'"
                            onmouseout="this.style.borderColor='#cbd5e1'; this.style.background='#fafafa'">
                            <svg class="w-10 h-10 mx-auto mb-3" style="color:#cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p style="font-size:14px; font-weight:600; color:#374151; margin-bottom:4px;">Klik untuk pilih file</p>
                            <p style="font-size:12.5px; color:var(--text-muted);">Format: PDF, JPG, PNG · Maksimal 2 MB</p>
                            <div id="filePreview" style="display:none; margin-top:12px; padding:8px 14px; background:#fff; border-radius:8px; border:1px solid var(--border); display:inline-flex; align-items:center; gap:8px;">
                                <svg class="w-4 h-4" style="color:#10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span id="fileName" style="font-size:13px; font-weight:600; color:#374151;"></span>
                            </div>
                        </div>
                    </label>
                    <input type="file" name="file_surat" id="file_surat" accept=".pdf,.jpg,.jpeg,.png"
                        class="sr-only" onchange="showFilePreview(this)">
                    @error('file_surat') <p style="font-size:12px; color:#ef4444; margin-top:4px;">{{ $message }}</p> @enderror
                </div>

            </div>
        </div>

        <!-- ─── Submit ─── -->
        <div class="submit-actions" style="display:flex; gap:12px; justify-content:flex-end;">
            <a href="{{ route('karyawan.leave-requests.index') }}" class="btn btn-outline">
                Batal
            </a>
            <button type="submit" class="btn btn-blue">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function handleJenisChange(radio) {
        // Reset all
        document.querySelectorAll('[data-jenis]').forEach(el => {
            el.style.border = '2px solid #e2e8f0';
            el.style.background = '#fff';
        });

        // Highlight selected
        const colors = {
            'izin': { border: '#2563eb', bg: '#eff6ff' },
            'cuti': { border: '#7c3aed', bg: '#ede9fe' },
            'sakit': { border: '#ef4444', bg: '#fef2f2' }
        };
        const selected = document.querySelector(`[data-jenis="${radio.value}"]`);
        if (selected && colors[radio.value]) {
            selected.style.border = `2px solid ${colors[radio.value].border}`;
            selected.style.background = colors[radio.value].bg;
        }

        // Toggle file required
        const required = document.getElementById('fileRequiredBadge');
        const optional = document.getElementById('fileOptionalBadge');
        if (radio.value === 'sakit') {
            required.style.display = 'inline';
            optional.style.display = 'none';
        } else {
            required.style.display = 'none';
            optional.style.display = 'inline';
        }
    }

    function updateDuration() {
        const start = document.querySelector('[name="tanggal_mulai"]').value;
        const end = document.querySelector('[name="tanggal_selesai"]').value;
        const info = document.getElementById('durationInfo');

        if (start && end) {
            const s = new Date(start), e = new Date(end);
            const days = Math.round((e - s) / 86400000) + 1;
            if (days > 0) {
                document.getElementById('durationText').textContent = `${days} hari (${start} – ${end})`;
                info.style.display = 'block';
            } else {
                info.style.display = 'none';
            }
        }
    }

    function showFilePreview(input) {
        const preview = document.getElementById('filePreview');
        const name = document.getElementById('fileName');
        if (input.files && input.files[0]) {
            name.textContent = input.files[0].name;
            preview.style.display = 'inline-flex';
        }
    }

    // Init if old value
    document.addEventListener('DOMContentLoaded', function() {
        const checked = document.querySelector('input[name="jenis"]:checked');
        if (checked) handleJenisChange(checked);
        updateDuration();
    });
</script>
@endpush
@endsection