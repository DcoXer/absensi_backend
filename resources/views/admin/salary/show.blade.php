@extends('admin.layouts.app')

@section('title', 'Detail Gaji — ' . $salaryRecord->user->name)
@section('heading', 'Detail Gaji')

@section('content')

<div class="mb-4 flex items-center gap-2 text-xs text-slate-400">
    <a href="{{ route('admin.salary.index') }}" class="hover:text-slate-600 transition">Gaji</a>
    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
    </svg>
    <a href="{{ route('admin.salary.index', ['year' => $salaryRecord->period_year, 'month' => $salaryRecord->period_month]) }}"
       class="hover:text-slate-600 transition">
        {{ $salaryRecord->periodLabel() }}
    </a>
    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
    </svg>
    <span class="text-slate-600 font-medium">{{ $salaryRecord->user->name }}</span>
</div>

<div class="grid grid-cols-3 gap-6">

    {{-- Left column: summary --}}
    <div class="space-y-4">

        {{-- Employee card --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            @php
                $avatarColors = ['bg-violet-100 text-violet-700','bg-sky-100 text-sky-700','bg-emerald-100 text-emerald-700','bg-amber-100 text-amber-700','bg-rose-100 text-rose-700','bg-indigo-100 text-indigo-700'];
                $color = $avatarColors[$salaryRecord->user_id % count($avatarColors)];
            @endphp
            <div class="flex items-center gap-3 p-5 border-b border-slate-100">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $color }}">
                    {{ strtoupper(substr($salaryRecord->user->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-slate-800 truncate">{{ $salaryRecord->user->name }}</p>
                    <p class="text-xs text-slate-400">{{ $salaryRecord->user->employee_id }}</p>
                </div>
            </div>
            <div class="p-5 space-y-2.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-400">Periode</span>
                    <span class="font-semibold text-slate-700">{{ $salaryRecord->periodLabel() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Status</span>
                    @if($salaryRecord->status === 'paid')
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>
                            Lunas
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 font-semibold text-amber-700">
                            <span class="size-1.5 rounded-full bg-amber-400"></span>
                            Draft
                        </span>
                    @endif
                </div>
                @if($salaryRecord->paid_at)
                <div class="flex justify-between">
                    <span class="text-slate-400">Dibayar</span>
                    <span class="font-semibold text-slate-700">{{ $salaryRecord->paid_at->format('d M Y') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Salary breakdown --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-5 space-y-3">
            <p class="text-xs font-bold text-slate-600">Rincian Gaji</p>
            <div class="space-y-2.5">
                <div class="flex justify-between text-xs">
                    <span class="text-slate-400">Hari hadir</span>
                    <span class="font-semibold text-slate-700">{{ $salaryRecord->total_present_days }} hari</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-slate-400">Tarif harian</span>
                    <span class="font-semibold text-slate-700">Rp {{ number_format($salaryRecord->daily_rate, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-xs border-t border-slate-100 pt-2.5">
                    <span class="text-slate-500 font-medium">Gaji pokok</span>
                    <span class="font-bold text-slate-800">Rp {{ number_format($salaryRecord->base_salary, 0, ',', '.') }}</span>
                </div>

                @if($salaryRecord->total_overtime_minutes > 0)
                <div class="flex justify-between text-xs">
                    <span class="text-slate-400">Jam lembur</span>
                    <span class="font-semibold text-orange-600">{{ number_format($salaryRecord->overtimeHours(), 2) }} jam</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-slate-400">Tarif lembur</span>
                    <span class="font-semibold text-slate-700">Rp {{ number_format($salaryRecord->overtime_rate_per_hour, 0, ',', '.') }}/jam</span>
                </div>
                <div class="flex justify-between text-xs border-t border-slate-100 pt-2.5">
                    <span class="text-slate-500 font-medium">Uang lembur</span>
                    <span class="font-bold text-orange-600">Rp {{ number_format($salaryRecord->overtime_salary, 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="flex justify-between rounded-xl bg-indigo-50 px-3 py-2.5 border border-indigo-100">
                    <span class="text-xs font-bold text-indigo-800">Total Gaji</span>
                    <span class="text-sm font-bold text-indigo-700">Rp {{ number_format($salaryRecord->total_salary, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Settings snapshot --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-5 space-y-3">
            <p class="text-xs font-bold text-slate-600">Pengaturan Saat Dihitung</p>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-400">Jam kerja</span>
                    <span class="font-semibold text-slate-700">
                        {{ substr($settings->work_start_time, 0, 5) }} – {{ substr($settings->work_end_time, 0, 5) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col gap-2">
            @if($salaryRecord->status === 'draft')
                <form method="POST" action="{{ route('admin.salary.pay', $salaryRecord) }}">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 transition shadow-sm">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        Tandai Lunas
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.salary.draft', $salaryRecord) }}">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition shadow-sm">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/>
                        </svg>
                        Kembalikan ke Draft
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.salary.slip', $salaryRecord) }}" target="_blank"
               class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 transition shadow-sm">
                <svg class="size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/>
                </svg>
                Cetak Slip Gaji
            </a>

            <a href="{{ route('admin.salary.index', ['year' => $salaryRecord->period_year, 'month' => $salaryRecord->period_month]) }}"
               class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-500 hover:bg-slate-50 transition shadow-sm">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Kembali ke Rekap
            </a>
        </div>
    </div>

    {{-- Right column: day-by-day breakdown --}}
    <div class="col-span-2">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <p class="text-sm font-bold text-slate-800">Rincian Per Hari</p>
                <p class="text-xs text-slate-400 mt-0.5">
                    {{ $salaryRecord->total_present_days }} hari hadir
                    @if($salaryRecord->total_overtime_minutes > 0)
                        · {{ number_format($salaryRecord->overtimeHours(), 2) }} jam lembur
                    @endif
                </p>
            </div>

            @if($breakdown->isEmpty())
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <p class="text-sm text-slate-400">Tidak ada data absensi untuk periode ini</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70">
                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Tanggal</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-500 uppercase tracking-wide">Check-in</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-500 uppercase tracking-wide">Check-out</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-500 uppercase tracking-wide">Lembur</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wide">Uang Lembur</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Hari</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($breakdown as $day)
                            @php $date = \Carbon\Carbon::parse($day['date']); @endphp
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $date->translatedFormat('d F Y') }}</p>
                                        <p class="text-xs text-slate-400">{{ $date->translatedFormat('l') }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $day['check_in'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if($day['check_out'])
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                            <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $day['check_out'] }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-300">Belum checkout</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if($day['overtime_minutes'] > 0)
                                        @php
                                            $h = floor($day['overtime_minutes'] / 60);
                                            $m = $day['overtime_minutes'] % 60;
                                        @endphp
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-semibold text-orange-600">
                                            {{ $h > 0 ? $h.'j ' : '' }}{{ $m > 0 ? $m.'m' : '' }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right text-xs">
                                    @if($day['overtime_pay'] > 0)
                                        <span class="font-semibold text-orange-600">Rp {{ number_format($day['overtime_pay'], 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <span class="text-sm font-bold text-slate-800">Rp {{ number_format($day['daily_pay'], 0, ',', '.') }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-slate-200 bg-slate-50/70">
                                <td class="px-5 py-3 text-xs font-semibold text-slate-500" colspan="4">
                                    {{ $salaryRecord->total_present_days }} hari hadir
                                </td>
                                <td class="px-4 py-3 text-right text-xs font-bold text-orange-600">
                                    @if($salaryRecord->overtime_salary > 0)
                                        Rp {{ number_format($salaryRecord->overtime_salary, 0, ',', '.') }}
                                    @else
                                        <span class="text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="text-sm font-bold text-indigo-700">Rp {{ number_format($salaryRecord->total_salary, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>

@endsection
