<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Manajemen Izin') }} — @yield('guest-title', 'Masuk')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #0f1f3d;
            --navy-light: #1a3461;
            --blue: #1e4db7;
            --blue-light: #2563eb;
            --accent: #f59e0b;
            --accent-light: #fbbf24;
            --surface: #f8fafc;
            --border: #e2e8f0;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--surface); }

        .auth-panel-left {
            background: linear-gradient(145deg, #0f1f3d 0%, #1a3461 40%, #1e4db7 100%);
            position: relative;
            overflow: hidden;
        }
        .auth-panel-left::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -20%;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,158,11,0.15) 0%, transparent 70%);
        }
        .auth-panel-left::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: -10%;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(30,77,183,0.3) 0%, transparent 70%);
        }
        .grid-pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .stat-bubble {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 20px 24px;
            transition: transform 0.3s ease;
        }
        .stat-bubble:hover { transform: translateY(-2px); }

        .input-field {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            background: #fff;
            transition: all 0.2s ease;
            outline: none;
        }
        .input-field:focus {
            border-color: var(--blue-light);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .input-field.error { border-color: #ef4444; }

        .btn-primary {
            width: 100%;
            padding: 13px 24px;
            background: linear-gradient(135deg, #1e4db7 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            letter-spacing: 0.01em;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1a3f9e 0%, #1d4ed8 100%);
            box-shadow: 0 8px 24px rgba(30,77,183,0.35);
            transform: translateY(-1px);
        }
        .btn-primary:active { transform: translateY(0); }

        .form-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 20px 60px rgba(0,0,0,0.08);
            border: 1px solid var(--border);
        }
        .label-text {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
            display: block;
            letter-spacing: 0.02em;
        }
        .error-msg { font-size: 12px; color: #ef4444; margin-top: 4px; }
        .pertamina-stripe {
            height: 4px;
            background: linear-gradient(90deg, #ef4444 0%, #f59e0b 35%, #22c55e 70%, #1e4db7 100%);
            border-radius: 20px 20px 0 0;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeInUp 0.5s ease forwards; }
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
    </style>
</head>
<body class="min-h-screen flex">

    <!-- Left Panel - Branding -->
    <div class="auth-panel-left hidden lg:flex lg:w-[45%] xl:w-[40%] flex-col justify-between p-12 relative">
        <div class="grid-pattern"></div>

        <!-- Logo -->
        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-bold text-lg leading-tight">Manajemen Izin</p>
                    <p class="text-blue-300 text-xs font-medium">PT Elnusa Petrofin</p>
                </div>
            </div>
        </div>

        <!-- Center Content -->
        <div class="relative z-10 flex-1 flex flex-col justify-center py-12">
            <div class="mb-3">
                <span class="text-xs font-semibold tracking-widest uppercase" style="color: #f59e0b;">Sistem Digital</span>
            </div>
            <h1 class="text-4xl xl:text-5xl font-bold text-white leading-tight mb-6">
                Kelola Izin<br>
                <span style="color: #f59e0b;">Lebih Mudah</span><br>
                & Efisien
            </h1>
            <p class="text-blue-200 text-base leading-relaxed max-w-xs">
                Platform terpusat untuk pengajuan dan persetujuan izin karyawan secara digital, transparan, dan terstruktur.
            </p>

            <!-- Stats -->
            <div class="grid grid-cols-2 gap-3 mt-10">
                <div class="stat-bubble animate-in delay-1">
                    <p class="text-2xl font-bold text-white">100%</p>
                    <p class="text-blue-300 text-xs mt-1 font-medium">Paperless Process</p>
                </div>
                <div class="stat-bubble animate-in delay-2">
                    <p class="text-2xl font-bold text-white">Real-time</p>
                    <p class="text-blue-300 text-xs mt-1 font-medium">Status Tracking</p>
                </div>
                <div class="stat-bubble animate-in delay-3">
                    <p class="text-2xl font-bold text-white">Auto</p>
                    <p class="text-blue-300 text-xs mt-1 font-medium">Notifikasi Email</p>
                </div>
                <div class="stat-bubble animate-in delay-3">
                    <p class="text-2xl font-bold text-white">Excel</p>
                    <p class="text-blue-300 text-xs mt-1 font-medium">Export Laporan</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="relative z-10">
            <p class="text-blue-400 text-xs">© {{ date('Y') }} PT Elnusa Petrofin. All rights reserved.</p>
        </div>
    </div>

    <!-- Right Panel - Form -->
    <div class="flex-1 flex items-center justify-center p-6 lg:p-12 bg-slate-50">
        <div class="w-full max-w-[440px]">

            <!-- Mobile Logo -->
            <div class="flex items-center gap-3 mb-8 lg:hidden">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #1e4db7, #2563eb);">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-800">Manajemen Izin</p>
                    <p class="text-slate-500 text-xs">PT Elnusa Petrofin</p>
                </div>
            </div>

            <div class="form-card overflow-hidden">
                <div class="pertamina-stripe"></div>
                <div class="p-5 sm:p-8">
                    {{ $slot }}
                </div>
            </div>

            <p class="text-center text-xs text-slate-400 mt-6">
                © {{ date('Y') }} PT Elnusa Petrofin · Sistem Manajemen Izin Karyawan
            </p>
        </div>
    </div>
</body>
</html>