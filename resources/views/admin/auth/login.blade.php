<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Absensi</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-sans antialiased">

<div class="flex min-h-full">

    {{-- Left decorative panel --}}
    <div class="hidden lg:flex lg:w-1/2 flex-col items-center justify-center p-12 relative overflow-hidden"
         style="background: linear-gradient(135deg, #1e293b 0%, #312e81 50%, #0f172a 100%)">

        {{-- Background pattern --}}
        <div class="absolute inset-0 opacity-10"
             style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>

        {{-- Floating decorative cards --}}
        <div class="relative z-10 w-full max-w-sm space-y-4">
            <div class="rounded-2xl bg-white/10 backdrop-blur p-5 border border-white/20">
                <div class="flex items-center gap-3 mb-3">
                    <div class="size-9 rounded-xl bg-green-400/20 flex items-center justify-center">
                        <svg class="size-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-white/50">Hadir Hari Ini</p>
                        <p class="text-lg font-bold text-white">24 Karyawan</p>
                    </div>
                </div>
                <div class="h-1.5 rounded-full bg-white/10 overflow-hidden">
                    <div class="h-full w-4/5 rounded-full bg-green-400"></div>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="flex-1 rounded-2xl bg-white/10 backdrop-blur p-4 border border-white/20">
                    <p class="text-xs text-white/50 mb-1">Check-in</p>
                    <p class="text-xl font-bold text-white">08:12</p>
                    <p class="text-[10px] text-white/40 mt-0.5">Rata-rata</p>
                </div>
                <div class="flex-1 rounded-2xl bg-white/10 backdrop-blur p-4 border border-white/20">
                    <p class="text-xs text-white/50 mb-1">Tepat Waktu</p>
                    <p class="text-xl font-bold text-indigo-300">91%</p>
                    <p class="text-[10px] text-white/40 mt-0.5">Bulan ini</p>
                </div>
            </div>
        </div>

        {{-- Branding --}}
        <div class="relative z-10 mt-12 text-center">
            <p class="text-2xl font-bold text-white tracking-tight">Sistem Absensi</p>
            <p class="text-sm text-white/40 mt-1">Manajemen kehadiran karyawan modern</p>
        </div>
    </div>

    {{-- Right: Login form --}}
    <div class="flex flex-1 flex-col items-center justify-center px-6 py-12 lg:px-16">
        <div class="w-full max-w-sm">

            {{-- Logo --}}
            <div class="flex items-center gap-3 mb-10">
                <div class="flex size-10 items-center justify-center rounded-xl bg-indigo-600 shadow-lg">
                    <svg class="size-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-base font-semibold text-slate-900 leading-none">Absensi Admin</p>
                    <p class="text-xs text-slate-400 mt-0.5">Panel Manajemen</p>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-slate-900">Selamat datang</h2>
            <p class="mt-1 text-sm text-slate-500">Masuk untuk melanjutkan ke panel admin.</p>

            <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           value="{{ old('email') }}"
                           placeholder="admin@perusahaan.com"
                           class="block w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                  {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-slate-300 bg-white' }}">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <svg class="size-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           placeholder="••••••••"
                           class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input name="remember" type="checkbox"
                               class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md
                               hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-150">
                    Masuk ke Panel Admin
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
