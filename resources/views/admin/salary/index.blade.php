@extends('admin.layouts.app')

@section('title', 'Rekap Gaji')
@section('heading', 'Rekap Gaji')

@section('content')

@php
    $currentPeriod  = \Carbon\Carbon::createFromDate($year, $month, 1);
    $prevPeriod     = $currentPeriod->copy()->subMonth();
    $nextPeriod     = $currentPeriod->copy()->addMonth();
    $isCurrentMonth = ($year === now()->year && $month === now()->month);
@endphp

{{-- ── Period navigation hero ── --}}
<div class="mb-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Top strip: title + stat pills --}}
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
        <div>
            <h1 class="text-base font-bold text-slate-900">Rekap Gaji</h1>
            <p class="mt-0.5 text-xs text-slate-400">Ringkasan penggajian karyawan</p>
        </div>
        <div class="flex items-center gap-2">
            @if ($isCurrentMonth)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-200 bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                    <span class="size-1.5 animate-pulse rounded-full bg-indigo-500"></span>
                    Bulan Ini
                </span>
            @endif
            @if ($totals->total_count > 0)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    {{ $totals->total_count }} karyawan
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                    Rp {{ number_format($totals->total_salary, 0, ',', '.') }}
                </span>
                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                    Lunas {{ $totals->paid_count }}
                </span>
                <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                    <span class="size-1.5 rounded-full bg-amber-400"></span>
                    Draft {{ $totals->draft_count }}
                </span>
            @endif
        </div>
    </div>

    {{-- Bottom strip: prev/next + month display + Hitung Gaji + Pengaturan --}}
    <div class="flex items-center justify-between gap-4 px-6 py-3">

        {{-- Left: navigation + month --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.salary.index', ['month' => $prevPeriod->month, 'year' => $prevPeriod->year]) }}"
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
                <a href="{{ route('admin.salary.index', ['month' => $nextPeriod->month, 'year' => $nextPeriod->year]) }}"
                   class="flex size-8 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition hover:bg-slate-50 hover:text-slate-700">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            @endif
        </div>

        {{-- Right: Hitung Gaji + Pengaturan --}}
        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('admin.salary.calculate') }}" id="calculateForm">
                @csrf
                <input type="hidden" name="year" value="{{ $year }}">
                <input type="hidden" name="month" value="{{ $month }}">
                <button type="submit" id="calculateBtn"
                        class="flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                    </svg>
                    Hitung Gaji {{ $currentPeriod->translatedFormat('F Y') }}
                </button>
            </form>
            <a href="{{ route('admin.salary.settings') }}"
               class="flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 010-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Pengaturan Gaji
            </a>
        </div>
    </div>
</div>

{{-- ── Records table ── --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Card header: title + search --}}
    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Daftar Gaji</p>
        <form method="GET" action="{{ route('admin.salary.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="month" value="{{ $month }}">
            <div class="relative">
                <svg class="pointer-events-none absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400"
                     fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari karyawan..."
                       class="w-52 rounded-xl border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-xs text-slate-700 transition focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>
            @if ($search)
                <a href="{{ route('admin.salary.index', ['year' => $year, 'month' => $month]) }}"
                   class="flex items-center gap-1 rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-500 transition hover:bg-slate-50 hover:text-slate-800">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reset
                </a>
            @endif
        </form>
    </div>

    @if($records->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="flex size-14 items-center justify-center rounded-2xl bg-slate-100 mb-4">
                <svg class="size-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-slate-600">Belum ada data gaji</p>
            <p class="text-xs text-slate-400 mt-1">
                Klik "Hitung Gaji" untuk menghitung gaji
                {{ $currentPeriod->translatedFormat('F Y') }}
            </p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/80">
                        <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400">Karyawan</th>
                        <th class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-400">Hari Hadir</th>
                        <th class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-400">Lembur</th>
                        <th class="px-4 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-400">Gaji Pokok</th>
                        <th class="px-4 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-400">Lembur</th>
                        <th class="px-4 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total</th>
                        <th class="px-4 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-400">Status</th>
                        <th class="px-4 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($records as $record)
                    @php
                        $avatarColors = ['bg-violet-100 text-violet-700','bg-sky-100 text-sky-700','bg-emerald-100 text-emerald-700','bg-amber-100 text-amber-700','bg-rose-100 text-rose-700','bg-indigo-100 text-indigo-700'];
                        $color = $avatarColors[$record->user_id % count($avatarColors)];
                    @endphp
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <a href="{{ route('admin.salary.show', $record) }}" class="flex items-center gap-3 group/link">
                                @if ($record->user->profile_photo && file_exists($record->user->profile_photo))
                                    <img src="{{ route('admin.photos.profile', $record->user) }}" alt="{{ $record->user->name }}"
                                         class="size-8 shrink-0 rounded-full object-cover">
                                @else
                                    <div class="flex size-8 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $color }}">
                                        {{ strtoupper(substr($record->user->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-slate-800 group-hover/link:text-indigo-600 transition-colors">{{ $record->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $record->user->employee_id }}</p>
                                </div>
                            </a>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="inline-flex items-center gap-1 text-sm font-semibold text-slate-700">
                                {{ $record->total_present_days }}
                                <span class="text-xs font-normal text-slate-400">hari</span>
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            @if($record->total_overtime_minutes > 0)
                                <span class="inline-flex items-center gap-1 text-sm font-semibold text-orange-600">
                                    {{ number_format($record->overtimeHours(), 1) }}
                                    <span class="text-xs font-normal text-orange-400">jam</span>
                                </span>
                            @else
                                <span class="text-xs text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right text-sm text-slate-700">
                            Rp {{ number_format($record->base_salary, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3.5 text-right text-sm">
                            @if($record->overtime_salary > 0)
                                <span class="text-orange-600">Rp {{ number_format($record->overtime_salary, 0, ',', '.') }}</span>
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <span class="text-sm font-bold text-slate-800">Rp {{ number_format($record->total_salary, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            @if($record->status === 'paid')
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                    Lunas
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                    <span class="size-1.5 rounded-full bg-amber-400"></span>
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.salary.show', $record) }}"
                                   class="flex size-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition"
                                   title="Detail">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </a>
                                @if($record->status === 'draft')
                                    <form method="POST" action="{{ route('admin.salary.pay', $record) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="flex size-7 items-center justify-center rounded-lg text-emerald-500 hover:bg-emerald-50 hover:text-emerald-700 transition"
                                                title="Tandai Lunas">
                                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.salary.draft', $record) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="flex size-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition"
                                                title="Kembalikan ke Draft">
                                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-200 bg-slate-50/70">
                        <td class="px-5 py-3 text-xs font-semibold text-slate-500" colspan="3">
                            Total {{ $totals->total_count }} karyawan
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-bold text-slate-700">
                            Rp {{ number_format($totals->base_salary, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-bold text-orange-600">
                            @if($totals->overtime_salary > 0)
                                Rp {{ number_format($totals->overtime_salary, 0, ',', '.') }}
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-bold text-slate-800">
                            Rp {{ number_format($totals->total_salary, 0, ',', '.') }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @if ($records->hasPages())
            <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3">
                <p class="text-xs text-slate-400">
                    Menampilkan <span class="font-semibold text-slate-600">{{ $records->firstItem() }}–{{ $records->lastItem() }}</span>
                    dari <span class="font-semibold text-slate-600">{{ $records->total() }}</span> karyawan
                </p>
                <div>{{ $records->links() }}</div>
            </div>
        @endif
    @endif
</div>

@endsection

@push('scripts')
<script>
(function () {
    // ── Calculate button loading state ───────────────────────────────
    const calcForm = document.getElementById('calculateForm');
    const calcBtn  = document.getElementById('calculateBtn');
    if (calcForm && calcBtn) {
        calcForm.addEventListener('submit', function () {
            calcBtn.disabled = true;
            calcBtn.innerHTML = '<svg class="size-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Menghitung…';
        });
    }

}());
</script>
@endpush
