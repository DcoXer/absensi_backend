@extends('admin.layouts.app')

@section('title', 'Absensi')
@section('heading', 'Rekap Absensi')

@section('content')

{{-- ── Period navigation hero ── --}}
<div class="mb-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Top strip: title + stat pills --}}
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
        <div>
            <h1 class="text-base font-bold text-slate-900">Rekap Absensi</h1>
            <p class="mt-0.5 text-xs text-slate-400">Data kehadiran bulanan karyawan</p>
        </div>
        <div class="flex items-center gap-2">
            @if ($isCurrentMonth)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                    <span class="size-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                    Bulan Ini
                </span>
            @endif
            <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-600">
                {{ $totalEmployees }} karyawan
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                <svg class="size-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                </svg>
                {{ $totalCheckIn }} check-in
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-600">
                <span class="size-1.5 rounded-full bg-rose-400"></span>
                {{ $totalLate }} telat
            </span>
        </div>
    </div>

    {{-- Bottom strip: prev/next + month display + search --}}
    <div class="flex items-center justify-between gap-4 px-6 py-3">

        {{-- Left: navigation + month --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.attendance.index', ['month' => $prevPeriod->month, 'year' => $prevPeriod->year, 'search' => $search]) }}"
               class="flex size-8 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition hover:bg-slate-50 hover:text-slate-700">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </a>
            <span class="min-w-[160px] text-center text-sm font-bold text-slate-800">
                {{ $currentPeriod->translatedFormat('F Y') }}
            </span>
            @if ($isCurrentMonth)
                <span class="flex size-8 cursor-not-allowed items-center justify-center rounded-lg border border-slate-100 text-slate-300">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </span>
            @else
                <a href="{{ route('admin.attendance.index', ['month' => $nextPeriod->month, 'year' => $nextPeriod->year, 'search' => $search]) }}"
                   class="flex size-8 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition hover:bg-slate-50 hover:text-slate-700">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            @endif
        </div>

        {{-- Right: search + reset --}}
        <form method="GET" action="{{ route('admin.attendance.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">
            <div class="relative">
                <svg class="pointer-events-none absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400"
                     fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari nama karyawan..."
                       class="w-48 rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-xs transition focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>
            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-500">
                Cari
            </button>
            @if ($search)
                <a href="{{ route('admin.attendance.index', ['month' => $month, 'year' => $year]) }}"
                   class="flex size-8 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition hover:bg-slate-50 hover:text-slate-700"
                   title="Reset">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            @endif
        </form>

    </div>
</div>

{{-- ── Attendance grid ── --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Card header --}}
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
            Absensi — {{ $currentPeriod->translatedFormat('F Y') }}
        </p>
        <a href="{{ route('admin.attendance.export', ['month' => $month, 'year' => $year, 'search' => $search]) }}"
           class="flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            Export CSV
        </a>
    </div>

    @if (empty($usersMap))
        <div class="flex flex-col items-center gap-3 py-20 text-center">
            <div class="flex size-14 items-center justify-center rounded-2xl bg-slate-100">
                <svg class="size-7 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-500">Tidak ada data absensi</p>
                <p class="mt-1 text-xs text-slate-400">untuk {{ $currentPeriod->translatedFormat('F Y') }}</p>
            </div>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80">
                        {{-- Sticky employee column header --}}
                        <th class="sticky left-0 z-20 min-w-[180px] border-b border-r border-slate-200 bg-slate-50/95 px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 backdrop-blur-sm">
                            Karyawan
                        </th>
                        {{-- Day columns --}}
                        @for ($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $dayDate   = $currentPeriod->copy()->setDay($d);
                                $isSunday  = $dayDate->isSunday();
                                $isSaturday = $dayDate->isSaturday();
                                $isToday   = $dayDate->isToday();
                                $dayName   = $dayDate->isoFormat('dd'); // Mo, Tu, etc.
                            @endphp
                            <th class="w-16 border-b border-r border-slate-100 px-1.5 py-2 text-center
                                       {{ $isToday ? 'bg-indigo-50 border-indigo-200' : ($isSunday || $isSaturday ? 'bg-slate-100/60' : '') }}">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-[10px] font-normal {{ $isSunday ? 'text-rose-400' : ($isSaturday ? 'text-amber-500' : 'text-slate-400') }}">
                                        {{ $dayName }}
                                    </span>
                                    <span class="text-xs font-bold {{ $isToday ? 'text-indigo-600' : ($isSunday ? 'text-rose-500' : ($isSaturday ? 'text-amber-600' : 'text-slate-700')) }}">
                                        {{ $d }}
                                    </span>
                                </div>
                            </th>
                        @endfor
                        {{-- Summary columns --}}
                        <th class="border-b border-l border-slate-200 px-3 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Hadir
                        </th>
                        <th class="border-b border-r border-slate-200 px-3 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Telat
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($usersMap as $uid => $user)
                        @php
                            $userGrid   = $grid[$uid] ?? [];
                            $hadirCount = collect($userGrid)->filter(fn ($d) => $d['check_in'] !== null)->count();
                            $telatCount = collect($userGrid)->filter(fn ($d) => $d['check_in']?->is_late)->count();
                            $avatarColors = ['bg-indigo-100 text-indigo-700','bg-emerald-100 text-emerald-700','bg-violet-100 text-violet-700','bg-rose-100 text-rose-700','bg-amber-100 text-amber-700','bg-sky-100 text-sky-700'];
                            $color = $avatarColors[$uid % count($avatarColors)];
                        @endphp
                        <tr class="group hover:bg-indigo-50/20 transition-colors">
                            {{-- Sticky employee cell --}}
                            <td class="sticky left-0 z-10 border-r border-slate-200 bg-white px-4 py-3 group-hover:bg-indigo-50/20">
                                <div class="flex items-center gap-2.5">
                                    @if ($user->profile_photo && file_exists($user->profile_photo))
                                        <img src="{{ route('admin.photos.profile', $user) }}" alt="{{ $user->name }}"
                                             class="size-8 shrink-0 rounded-lg object-cover">
                                    @else
                                        <div class="flex size-8 shrink-0 items-center justify-center rounded-lg text-xs font-bold {{ $color }}">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                                        @if ($user->jabatan)
                                            <p class="text-[10px] font-medium text-indigo-500">{{ $user->jabatan }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            {{-- Day cells --}}
                            @for ($d = 1; $d <= $daysInMonth; $d++)
                                @php
                                    $dayDate    = $currentPeriod->copy()->setDay($d);
                                    $isSunday   = $dayDate->isSunday();
                                    $isSaturday = $dayDate->isSaturday();
                                    $isToday    = $dayDate->isToday();
                                    $cell       = $userGrid[$d] ?? null;
                                    $checkIn    = $cell['check_in']  ?? null;
                                    $checkOut   = $cell['check_out'] ?? null;
                                @endphp
                                <td class="w-16 border-r border-slate-100 px-1 py-2 text-center align-middle
                                           {{ $isToday ? 'bg-indigo-50/40' : ($isSunday || $isSaturday ? 'bg-slate-50/60' : '') }}">
                                    @if ($checkIn || $checkOut)
                                        <div class="flex flex-col items-center gap-0.5">
                                            @if ($checkIn)
                                                <span class="font-mono text-[10px] font-semibold leading-tight
                                                             {{ $checkIn->is_late ? 'text-rose-500' : 'text-emerald-600' }}"
                                                      title="{{ $checkIn->is_late ? 'Telat '.$checkIn->late_minutes.' menit' : 'Tepat Waktu' }}">
                                                    {{ $checkIn->created_at->format('H:i') }}
                                                </span>
                                            @else
                                                <span class="text-[10px] text-slate-300">—</span>
                                            @endif
                                            @if ($checkOut)
                                                <span class="font-mono text-[10px] leading-tight text-slate-400">
                                                    {{ $checkOut->created_at->format('H:i') }}
                                                </span>
                                            @else
                                                <span class="text-[10px] text-slate-200">—</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-[11px] text-slate-200">·</span>
                                    @endif
                                </td>
                            @endfor
                            {{-- Summary cells --}}
                            <td class="border-l border-slate-200 px-3 py-3 text-center">
                                <span class="text-xs font-bold {{ $hadirCount > 0 ? 'text-emerald-600' : 'text-slate-300' }}">
                                    {{ $hadirCount }}
                                </span>
                            </td>
                            <td class="border-r border-slate-200 px-3 py-3 text-center">
                                <span class="text-xs font-bold {{ $telatCount > 0 ? 'text-rose-500' : 'text-slate-300' }}">
                                    {{ $telatCount > 0 ? $telatCount : '—' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Legend --}}
        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-2">
            <span class="shrink-0 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Ket:</span>
            <div class="flex flex-1 items-center justify-around text-[10px] text-slate-500">
                <span><span class="font-mono font-semibold text-emerald-600">08:00</span> Tepat waktu</span>
                <span class="text-slate-300">·</span>
                <span><span class="font-mono font-semibold text-rose-500">08:30</span> Terlambat</span>
                <span class="text-slate-300">·</span>
                <span><span class="font-mono text-slate-400">17:00</span> Jam pulang</span>
                <span class="text-slate-300">·</span>
                <span><span class="font-semibold text-amber-500">Sa</span>/<span class="font-semibold text-rose-400">Su</span> Sabtu/Minggu</span>
                <span class="text-slate-300">·</span>
                <span><span class="inline-block size-2 rounded-full bg-indigo-200"></span> Hari ini</span>
            </div>
        </div>
    @endif
</div>

@endsection
