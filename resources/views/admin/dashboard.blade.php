@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

@php $pendingReqs = \App\Models\EmployeeRequest::where('status', 'pending')->count(); @endphp

{{-- ── Hero header ── --}}
<div class="relative mb-6 overflow-hidden rounded-2xl px-6 py-5"
     style="background: linear-gradient(135deg, #1e293b 0%, #312e81 55%, #1e1b4b 100%)">
    <div class="absolute inset-0 opacity-[0.06]"
         style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;"></div>
    <div class="absolute -right-10 -top-10 size-52 rounded-full border border-white/5 pointer-events-none"></div>
    <div class="absolute -right-2 -top-2 size-28 rounded-full border border-white/5 pointer-events-none"></div>

    {{-- Top row: greeting + action buttons --}}
    <div class="relative flex items-start justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-widest text-indigo-400">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
            <h1 class="mt-1 text-xl font-bold text-white">Selamat datang kembali</h1>
            <p class="mt-0.5 text-sm text-slate-400">Berikut ringkasan aktivitas {{ now()->translatedFormat('d F') }}</p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            @if ($pendingApproval > 0)
                <a href="{{ route('admin.employees.index', ['status' => 'pending']) }}"
                   class="flex items-center gap-2 rounded-xl border border-amber-400/25 bg-amber-500/15 px-3.5 py-2 text-xs font-semibold text-amber-300 transition hover:bg-amber-500/25 backdrop-blur-sm">
                    <span class="flex size-4.5 size-5 items-center justify-center rounded-full bg-amber-400 text-[9px] font-bold text-amber-900">{{ $pendingApproval }}</span>
                    Akun Pending
                </a>
            @endif
            @if ($pendingReqs > 0)
                <a href="{{ route('admin.requests.index') }}"
                   class="flex items-center gap-2 rounded-xl border border-violet-400/25 bg-violet-500/15 px-3.5 py-2 text-xs font-semibold text-violet-300 transition hover:bg-violet-500/25 backdrop-blur-sm">
                    <span class="flex size-5 items-center justify-center rounded-full bg-violet-400 text-[9px] font-bold text-white">{{ $pendingReqs }}</span>
                    Pengajuan
                </a>
            @endif
            <a href="{{ route('admin.attendance.index') }}"
               class="flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20 backdrop-blur-sm">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                </svg>
                Absensi
            </a>
        </div>
    </div>

    {{-- Inline stat tiles --}}
    <div class="relative mt-5 grid grid-cols-4 gap-3">
        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3.5 backdrop-blur-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Hadir Hari Ini</p>
            <p class="mt-1.5 text-2xl font-bold text-white leading-none">{{ $presentToday }}</p>
            <div class="mt-2 h-1 w-full overflow-hidden rounded-full bg-white/10">
                <div class="h-full rounded-full bg-emerald-400 transition-all" style="width: {{ $attendanceRate }}%"></div>
            </div>
            <p class="mt-1.5 text-[10px] text-slate-500">{{ $attendanceRate }}% dari {{ $totalEmployees }} karyawan</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3.5 backdrop-blur-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Sudah Pulang</p>
            <p class="mt-1.5 text-2xl font-bold text-white leading-none">{{ $checkedOutToday }}</p>
            <p class="mt-3 text-[10px] text-slate-500">Check-out hari ini</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3.5 backdrop-blur-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Belum Hadir</p>
            <p class="mt-1.5 text-2xl font-bold leading-none {{ $absentToday > 0 ? 'text-rose-400' : 'text-white' }}">{{ $absentToday }}</p>
            <p class="mt-3 text-[10px] text-slate-500">Dari total karyawan aktif</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3.5 backdrop-blur-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Total Karyawan</p>
            <p class="mt-1.5 text-2xl font-bold text-white leading-none">{{ $totalEmployees }}</p>
            <p class="mt-3 text-[10px] text-slate-500">Akun aktif</p>
        </div>
    </div>
</div>

{{-- ── Row 2: Chart + Recent Check-ins ── --}}
<div class="mb-5 grid grid-cols-1 gap-5 lg:grid-cols-5">

    {{-- Attendance chart --}}
    <div class="lg:col-span-3 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Tren Kehadiran</h2>
                <p class="mt-0.5 text-xs text-slate-400">30 hari terakhir</p>
            </div>
            <a href="{{ route('admin.attendance.index') }}"
               class="flex items-center gap-1 text-xs font-semibold text-indigo-600 transition hover:text-indigo-800">
                Lihat semua
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>
        </div>
        <div class="p-6">
            <div style="height:180px;position:relative">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Recent check-ins --}}
    <div class="lg:col-span-2 flex flex-col rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Check-In Terakhir</h2>
                <p class="mt-0.5 text-xs text-slate-400">Hari ini</p>
            </div>
            <span class="flex size-6 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">
                {{ $presentToday }}
            </span>
        </div>

        @if ($recentAttendances->isEmpty())
            <div class="flex flex-1 flex-col items-center justify-center px-5 py-10 text-center">
                <div class="mb-3 flex size-12 items-center justify-center rounded-2xl bg-slate-100">
                    <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-500">Belum ada yang check-in</p>
                <p class="mt-1 text-xs text-slate-400">Hari ini belum ada aktivitas</p>
            </div>
        @else
            <div class="flex-1 divide-y divide-slate-50 overflow-y-auto">
                @foreach ($recentAttendances as $att)
                @php
                    $colors = ['bg-violet-100 text-violet-700','bg-sky-100 text-sky-700','bg-emerald-100 text-emerald-700','bg-amber-100 text-amber-700','bg-rose-100 text-rose-700','bg-indigo-100 text-indigo-700'];
                    $c = $colors[$att->user_id % count($colors)];
                @endphp
                <div class="flex items-center gap-3 px-5 py-3 transition-colors hover:bg-slate-50">
                    @if ($att->user->profile_photo && file_exists($att->user->profile_photo))
                        <img src="{{ route('admin.photos.profile', $att->user) }}" alt="{{ $att->user->name }}"
                             class="size-8 shrink-0 rounded-xl object-cover">
                    @else
                        <div class="flex size-8 shrink-0 items-center justify-center rounded-xl text-xs font-bold {{ $c }}">
                            {{ strtoupper(substr($att->user->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-800">{{ $att->user->name }}</p>
                        <p class="text-[10px] text-slate-400">{{ $att->user->jabatan ?? $att->user->employee_id }}</p>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="font-mono text-sm font-bold text-slate-700">{{ $att->created_at->format('H:i') }}</p>
                        <div class="mt-1 flex items-center justify-end gap-1">
                            <span class="inline-flex items-center gap-0.5 rounded-full px-1.5 py-0.5 text-[9px] font-semibold
                                         {{ $att->is_face_verified ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">
                                <svg class="size-2" fill="currentColor" viewBox="0 0 20 20">
                                    @if ($att->is_face_verified)
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    @else
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    @endif
                                </svg>
                                Muka
                            </span>
                            <span class="inline-flex items-center gap-0.5 rounded-full px-1.5 py-0.5 text-[9px] font-semibold
                                         {{ $att->is_location_verified ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">
                                <svg class="size-2" fill="currentColor" viewBox="0 0 20 20">
                                    @if ($att->is_location_verified)
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    @else
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    @endif
                                </svg>
                                GPS
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

{{-- ── Row 3: Salary + Donut + Top employees ── --}}
<div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

    {{-- Salary summary --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Rekap Gaji</h2>
                <p class="mt-0.5 text-xs text-slate-400">{{ now()->translatedFormat('F Y') }}</p>
            </div>
            <a href="{{ route('admin.salary.index') }}"
               class="flex items-center gap-1 text-xs font-semibold text-indigo-600 transition hover:text-indigo-800">
                Lihat
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>
        </div>
        <div class="p-6">
            @if ($salaryRecords->isEmpty())
                <div class="flex flex-col items-center justify-center py-6 text-center">
                    <div class="mb-3 flex size-12 items-center justify-center rounded-2xl bg-slate-100">
                        <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-slate-500">Gaji belum dihitung</p>
                    <a href="{{ route('admin.salary.index') }}"
                       class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 transition hover:text-indigo-800">
                        Hitung sekarang
                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>
                </div>
            @else
                @php $paidPct = $salaryTotal > 0 ? round(($salaryPaid / $salaryTotal) * 100) : 0; @endphp
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-400">Total Gaji</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900">Rp {{ number_format($salaryTotal, 0, ',', '.') }}</p>
                        <p class="mt-0.5 text-xs text-slate-400">{{ $salaryRecords->count() }} karyawan</p>
                    </div>
                    <div>
                        <div class="mb-1.5 flex justify-between text-xs text-slate-500">
                            <span>Progres Pembayaran</span>
                            <span class="font-semibold text-slate-700">{{ $paidPct }}% lunas</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $paidPct }}%"></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-emerald-600">Lunas</p>
                            <p class="mt-1 text-sm font-bold text-emerald-700">Rp {{ number_format($salaryPaid, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-amber-100 bg-amber-50 p-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-amber-600">Draft</p>
                            <p class="mt-1 text-sm font-bold text-amber-700">Rp {{ number_format($salaryDraft, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Donut status hari ini --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="text-sm font-bold text-slate-800">Status Hari Ini</h2>
            <p class="mt-0.5 text-xs text-slate-400">{{ now()->translatedFormat('l, d F') }}</p>
        </div>
        <div class="p-6">
            @php $presentArc = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0; @endphp
            <div class="mb-5 flex items-center justify-center">
                <div class="relative size-28">
                    <svg viewBox="0 0 36 36" class="size-full -rotate-90">
                        <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f1f5f9" stroke-width="3.5"/>
                        <circle cx="18" cy="18" r="15.9" fill="none"
                                stroke="#6366f1" stroke-width="3.5"
                                stroke-dasharray="{{ $presentArc }} {{ 100 - $presentArc }}"
                                stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-xl font-bold text-slate-900">{{ $attendanceRate }}%</span>
                        <span class="text-[10px] text-slate-400">Hadir</span>
                    </div>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                    <div class="flex items-center gap-2">
                        <span class="size-2 rounded-full bg-indigo-500"></span>
                        <span class="text-xs text-slate-600">Hadir</span>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $presentToday }} orang</span>
                </div>
                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                    <div class="flex items-center gap-2">
                        <span class="size-2 rounded-full bg-slate-400"></span>
                        <span class="text-xs text-slate-600">Sudah pulang</span>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $checkedOutToday }} orang</span>
                </div>
                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                    <div class="flex items-center gap-2">
                        <span class="size-2 rounded-full bg-rose-400"></span>
                        <span class="text-xs text-slate-600">Belum hadir</span>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $absentToday }} orang</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Top employees --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="text-sm font-bold text-slate-800">Top Kehadiran</h2>
            <p class="mt-0.5 text-xs text-slate-400">{{ now()->translatedFormat('F Y') }}</p>
        </div>
        <div class="p-6">
            @if ($topEmployees->isEmpty())
                <div class="flex flex-col items-center justify-center py-6 text-center">
                    <p class="text-sm font-medium text-slate-500">Belum ada data bulan ini</p>
                </div>
            @else
                @php
                    $maxDays    = $topEmployees->max('total_days') ?: 1;
                    $rankBadges = [
                        ['bg-amber-100 text-amber-700 border-amber-200',  '🥇'],
                        ['bg-slate-100 text-slate-600 border-slate-200',  '🥈'],
                        ['bg-orange-100 text-orange-600 border-orange-200', '🥉'],
                    ];
                    $colors = ['bg-violet-100 text-violet-700','bg-sky-100 text-sky-700','bg-emerald-100 text-emerald-700','bg-amber-100 text-amber-700','bg-rose-100 text-rose-700'];
                @endphp
                <div class="space-y-4">
                    @foreach ($topEmployees as $i => $emp)
                    @php $barPct = round(($emp->total_days / $maxDays) * 100); $c = $colors[$i % count($colors)]; @endphp
                    <div class="flex items-center gap-3">
                        @if (isset($rankBadges[$i]))
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-lg border text-sm {{ $rankBadges[$i][0] }}">
                                {{ $rankBadges[$i][1] }}
                            </span>
                        @else
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-xs font-bold text-slate-400">
                                {{ $i + 1 }}
                            </span>
                        @endif

                        @if ($emp->user->profile_photo && file_exists($emp->user->profile_photo))
                            <img src="{{ route('admin.photos.profile', $emp->user) }}" alt="{{ $emp->user->name }}"
                                 class="size-7 shrink-0 rounded-lg object-cover">
                        @else
                            <div class="flex size-7 shrink-0 items-center justify-center rounded-lg text-[11px] font-bold {{ $c }}">
                                {{ strtoupper(substr($emp->user->name, 0, 2)) }}
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="mb-1.5 flex items-center justify-between">
                                <p class="truncate text-xs font-semibold text-slate-700">{{ $emp->user->name }}</p>
                                <span class="ml-2 shrink-0 text-xs font-bold text-indigo-600">{{ $emp->total_days }} hari</span>
                            </div>
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-indigo-400 transition-all" style="width: {{ $barPct }}%"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
(function () {
    const labels = @json($chartData->pluck('label'));
    const data   = @json($chartData->pluck('count'));
    const today  = '{{ today()->format('d/m') }}';
    const ctx    = document.getElementById('attendanceChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 180);
    gradient.addColorStop(0, 'rgba(99,102,241,.15)');
    gradient.addColorStop(1, 'rgba(99,102,241,.0)');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                data,
                borderColor: '#6366f1',
                borderWidth: 2,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointRadius: labels.map(l => l === today ? 5 : 2),
                pointBackgroundColor: labels.map(l => l === today ? '#6366f1' : '#e2e8f0'),
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointHoverRadius: 5,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#94a3b8',
                    bodyColor: '#fff',
                    bodyFont: { weight: 'bold', size: 13 },
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: {
                        title: items => items[0].label,
                        label: item => item.raw + ' orang hadir',
                    },
                },
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 }, maxTicksLimit: 10, maxRotation: 0 } },
                y: { beginAtZero: true, grid: { color: '#f8fafc' }, border: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 }, stepSize: 1, precision: 0 } },
            },
        },
    });
}());
</script>

@endsection
