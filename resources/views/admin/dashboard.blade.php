@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

{{-- ── Alert: pending items ── --}}
@if($pendingApproval > 0 || \App\Models\EmployeeRequest::where('status','pending')->count() > 0)
@php
    $pendingReqs = \App\Models\EmployeeRequest::where('status','pending')->count();
@endphp
<div class="mb-5 flex items-center gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-3.5">
    <div class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-amber-100">
        <svg class="size-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
        </svg>
    </div>
    <p class="flex-1 text-sm text-amber-800">
        Ada
        @if($pendingApproval > 0)
            <a href="{{ route('admin.employees.index', ['status'=>'pending']) }}" class="font-bold underline">{{ $pendingApproval }} akun karyawan</a> menunggu approval
        @endif
        @if($pendingApproval > 0 && $pendingReqs > 0) dan @endif
        @if($pendingReqs > 0)
            <a href="{{ route('admin.requests.index') }}" class="font-bold underline">{{ $pendingReqs }} pengajuan</a> menunggu tindakan
        @endif
    </p>
    <div class="flex shrink-0 items-center gap-2">
        @if($pendingApproval > 0)
        <a href="{{ route('admin.employees.index', ['status'=>'pending']) }}"
           class="rounded-xl bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-600 transition">
            Review Akun
        </a>
        @endif
        @if($pendingReqs > 0)
        <a href="{{ route('admin.requests.index') }}"
           class="rounded-xl border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50 transition">
            Lihat Pengajuan
        </a>
        @endif
    </div>
</div>
@endif

{{-- ── Row 1: KPI cards ── --}}
<div class="grid grid-cols-2 gap-4 mb-5 lg:grid-cols-4">

    {{-- Karyawan Aktif --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between">
            <div class="flex size-10 items-center justify-center rounded-xl bg-indigo-50">
                <svg class="size-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                </svg>
            </div>
            <a href="{{ route('admin.employees.index') }}" class="text-xs text-slate-400 hover:text-indigo-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                </svg>
            </a>
        </div>
        <div class="mt-4">
            <p class="text-3xl font-bold text-slate-900 leading-none">{{ $totalEmployees }}</p>
            <p class="mt-1.5 text-sm text-slate-500">Karyawan Aktif</p>
        </div>
    </div>

    {{-- Hadir Hari Ini --}}
    <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between">
            <div class="flex size-10 items-center justify-center rounded-xl bg-emerald-50">
                <svg class="size-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-xs font-bold text-emerald-700">
                {{ $attendanceRate }}%
            </span>
        </div>
        <div class="mt-4">
            <p class="text-3xl font-bold text-slate-900 leading-none">{{ $presentToday }}</p>
            <p class="mt-1.5 text-sm text-slate-500">Hadir Hari Ini</p>
        </div>
        <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $attendanceRate }}%"></div>
        </div>
    </div>

    {{-- Belum Check-In --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between">
            <div class="flex size-10 items-center justify-center rounded-xl bg-rose-50">
                <svg class="size-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            @if($absentToday > 0)
            <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2 py-0.5 text-xs font-semibold text-rose-600">
                <span class="size-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                Hari ini
            </span>
            @endif
        </div>
        <div class="mt-4">
            <p class="text-3xl font-bold text-slate-900 leading-none">{{ $absentToday }}</p>
            <p class="mt-1.5 text-sm text-slate-500">Belum Check-In</p>
        </div>
    </div>

    {{-- Pending Approval --}}
    <a href="{{ route('admin.employees.index', ['status' => 'pending']) }}"
       class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-amber-300 hover:shadow-md">
        <div class="flex items-start justify-between">
            <div class="flex size-10 items-center justify-center rounded-xl bg-amber-50">
                <svg class="size-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <svg class="size-4 text-slate-300 group-hover:text-amber-400 transition" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
            </svg>
        </div>
        <div class="mt-4">
            <p class="text-3xl font-bold text-slate-900 leading-none">{{ $pendingApproval }}</p>
            <p class="mt-1.5 text-sm text-slate-500">Pending Approval</p>
        </div>
    </a>

</div>

{{-- ── Row 2: Chart + Recent Check-ins ── --}}
<div class="grid grid-cols-1 gap-5 mb-5 lg:grid-cols-5">

    {{-- Attendance chart --}}
    <div class="lg:col-span-3 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Tren Kehadiran</h2>
                <p class="text-xs text-slate-400 mt-0.5">30 hari terakhir</p>
            </div>
            <a href="{{ route('admin.attendance.index') }}"
               class="flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
                Lihat semua
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>
        </div>
        <div class="p-6">
            <div style="height: 180px; position: relative;">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Recent check-ins --}}
    <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Check-In Terakhir</h2>
                <p class="text-xs text-slate-400 mt-0.5">Hari ini</p>
            </div>
            <span class="flex size-6 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">
                {{ $presentToday }}
            </span>
        </div>

        @if($recentAttendances->isEmpty())
            <div class="flex flex-1 flex-col items-center justify-center py-10 text-center px-5">
                <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-100 mb-3">
                    <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-500">Belum ada yang check-in</p>
                <p class="text-xs text-slate-400 mt-1">Hari ini belum ada aktivitas</p>
            </div>
        @else
            <div class="flex-1 overflow-y-auto divide-y divide-slate-50">
                @foreach($recentAttendances as $att)
                @php
                    $colors = ['bg-violet-100 text-violet-700','bg-sky-100 text-sky-700','bg-emerald-100 text-emerald-700','bg-amber-100 text-amber-700','bg-rose-100 text-rose-700','bg-indigo-100 text-indigo-700'];
                    $c = $colors[$att->user_id % count($colors)];
                @endphp
                <div class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition-colors">
                    <div class="flex size-8 shrink-0 items-center justify-center rounded-xl text-xs font-bold {{ $c }}">
                        {{ strtoupper(substr($att->user->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-800">{{ $att->user->name }}</p>
                        <p class="text-xs text-slate-400">{{ $att->user->employee_id }}</p>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-sm font-bold text-slate-700">{{ $att->created_at->format('H:i') }}</p>
                        <div class="flex items-center justify-end gap-1.5 mt-1">
                            <span title="Verifikasi Wajah"
                                  class="inline-flex items-center gap-0.5 rounded-full px-1.5 py-0.5 text-[9px] font-semibold
                                  {{ $att->is_face_verified ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">
                                <svg class="size-2.5" fill="currentColor" viewBox="0 0 20 20">
                                    @if($att->is_face_verified)
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    @else
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    @endif
                                </svg>
                                Wajah
                            </span>
                            <span title="Verifikasi GPS"
                                  class="inline-flex items-center gap-0.5 rounded-full px-1.5 py-0.5 text-[9px] font-semibold
                                  {{ $att->is_location_verified ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">
                                <svg class="size-2.5" fill="currentColor" viewBox="0 0 20 20">
                                    @if($att->is_location_verified)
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
                <p class="text-xs text-slate-400 mt-0.5">{{ now()->translatedFormat('F Y') }}</p>
            </div>
            <a href="{{ route('admin.salary.index') }}"
               class="flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
                Lihat
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>
        </div>
        <div class="p-6">
            @if($salaryRecords->isEmpty())
                <div class="flex flex-col items-center justify-center py-6 text-center">
                    <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-100 mb-3">
                        <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-slate-500">Gaji belum dihitung</p>
                    <a href="{{ route('admin.salary.index') }}"
                       class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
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
                        <p class="text-xs text-slate-400 mb-1">Total Gaji</p>
                        <p class="text-2xl font-bold text-slate-900">Rp {{ number_format($salaryTotal, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $salaryRecords->count() }} karyawan</p>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs text-slate-500 mb-1.5">
                            <span>Progres Pembayaran</span>
                            <span class="font-semibold text-slate-700">{{ $paidPct }}% lunas</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $paidPct }}%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-3">
                            <p class="text-[10px] font-semibold text-emerald-600 uppercase tracking-wide">Lunas</p>
                            <p class="mt-1 text-sm font-bold text-emerald-700">Rp {{ number_format($salaryPaid, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-amber-100 bg-amber-50 p-3">
                            <p class="text-[10px] font-semibold text-amber-600 uppercase tracking-wide">Draft</p>
                            <p class="mt-1 text-sm font-bold text-amber-700">Rp {{ number_format($salaryDraft, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Donut kehadiran hari ini --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="text-sm font-bold text-slate-800">Status Hari Ini</h2>
            <p class="text-xs text-slate-400 mt-0.5">{{ now()->translatedFormat('l, d F') }}</p>
        </div>
        <div class="p-6">
            @php $presentArc = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0; @endphp
            <div class="flex items-center justify-center mb-5">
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
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-800">{{ $presentToday }}</span>
                        <span class="text-[10px] text-slate-400">orang</span>
                    </div>
                </div>
                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                    <div class="flex items-center gap-2">
                        <span class="size-2 rounded-full bg-slate-400"></span>
                        <span class="text-xs text-slate-600">Sudah pulang</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-800">{{ $checkedOutToday }}</span>
                        <span class="text-[10px] text-slate-400">orang</span>
                    </div>
                </div>
                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                    <div class="flex items-center gap-2">
                        <span class="size-2 rounded-full bg-rose-400"></span>
                        <span class="text-xs text-slate-600">Belum hadir</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-800">{{ $absentToday }}</span>
                        <span class="text-[10px] text-slate-400">orang</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Top employees --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="text-sm font-bold text-slate-800">Top Kehadiran</h2>
            <p class="text-xs text-slate-400 mt-0.5">{{ now()->translatedFormat('F Y') }}</p>
        </div>
        <div class="p-6">
            @if($topEmployees->isEmpty())
                <div class="flex flex-col items-center justify-center py-6 text-center">
                    <p class="text-sm font-medium text-slate-500">Belum ada data bulan ini</p>
                </div>
            @else
                @php
                    $maxDays    = $topEmployees->max('total_days') ?: 1;
                    $rankBadges = [
                        ['bg-amber-100 text-amber-700 border-amber-200',  '🥇'],
                        ['bg-slate-100 text-slate-600 border-slate-200',  '🥈'],
                        ['bg-orange-100 text-orange-600 border-orange-200','🥉'],
                    ];
                    $colors = ['bg-violet-100 text-violet-700','bg-sky-100 text-sky-700','bg-emerald-100 text-emerald-700','bg-amber-100 text-amber-700','bg-rose-100 text-rose-700'];
                @endphp
                <div class="space-y-4">
                    @foreach($topEmployees as $i => $emp)
                    @php $barPct = round(($emp->total_days / $maxDays) * 100); $c = $colors[$i % count($colors)]; @endphp
                    <div class="flex items-center gap-3">
                        @if(isset($rankBadges[$i]))
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-lg border text-sm {{ $rankBadges[$i][0] }}">
                            {{ $rankBadges[$i][1] }}
                        </span>
                        @else
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-xs font-bold text-slate-400">
                            {{ $i + 1 }}
                        </span>
                        @endif

                        <div class="flex size-7 shrink-0 items-center justify-center rounded-lg text-[11px] font-bold {{ $c }}">
                            {{ strtoupper(substr($emp->user->name, 0, 2)) }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1.5">
                                <p class="text-xs font-semibold text-slate-700 truncate">{{ $emp->user->name }}</p>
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
