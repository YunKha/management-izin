<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Manajemen Izin') }} - @yield('guest-title', 'Login')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }

            .auth-bg {
                background: linear-gradient(135deg, #0c1d4a 0%, #1e3a8a 30%, #1d4ed8 60%, #0c1d4a 100%);
                min-height: 100vh;
                position: relative;
                overflow: hidden;
            }

            .auth-bg::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(ellipse at 30% 50%, rgba(59, 130, 246, 0.15) 0%, transparent 60%),
                            radial-gradient(ellipse at 70% 20%, rgba(220, 38, 38, 0.08) 0%, transparent 50%),
                            radial-gradient(ellipse at 50% 80%, rgba(245, 158, 11, 0.06) 0%, transparent 50%);
                animation: pulse-bg 8s ease-in-out infinite alternate;
            }

            @keyframes pulse-bg {
                0% { transform: scale(1) rotate(0deg); }
                100% { transform: scale(1.05) rotate(2deg); }
            }

            .auth-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25),
                            0 0 0 1px rgba(255, 255, 255, 0.1);
            }

            .pertamina-accent {
                background: linear-gradient(135deg, #dc2626 0%, #f59e0b 50%, #16a34a 100%);
            }

            .floating-shape {
                position: absolute;
                border-radius: 50%;
                opacity: 0.06;
                animation: float 6s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(5deg); }
            }

            .input-field {
                transition: all 0.3s ease;
                border: 1.5px solid #e2e8f0;
            }

            .input-field:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
                outline: none;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="auth-bg flex flex-col items-center justify-center min-h-screen py-8 px-4">
            <!-- Floating Shapes -->
            <div class="floating-shape w-96 h-96 bg-white -top-20 -right-20" style="animation-delay: 0s;"></div>
            <div class="floating-shape w-72 h-72 bg-yellow-400 -bottom-10 -left-10" style="animation-delay: 2s;"></div>
            <div class="floating-shape w-48 h-48 bg-red-400 top-1/3 right-10" style="animation-delay: 4s;"></div>

            <!-- Logo Section -->
            <div class="relative z-10 text-center mb-8">
                <div class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 via-red-500 to-red-600 flex items-center justify-center shadow-2xl">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="text-left">
                        <h1 class="text-2xl font-bold text-white tracking-tight">Manajemen Izin</h1>
                        <p class="text-sm text-blue-200 font-medium">PT Pertamina (Persero)</p>
                    </div>
                </div>
            </div>

            <!-- Card -->
            <div class="relative z-10 w-full sm:max-w-md">
                <!-- Accent Line -->
                <div class="pertamina-accent h-1 rounded-t-2xl"></div>

                <div class="auth-card rounded-b-2xl px-8 py-8">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer -->
            <div class="relative z-10 mt-8 text-center">
                <p class="text-xs text-blue-300/60">© {{ date('Y') }} PT Pertamina (Persero). Sistem Manajemen Izin Karyawan.</p>
            </div>
        </div>
    </body>
</html>
