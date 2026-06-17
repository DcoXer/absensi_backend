@extends('admin.layouts.app')

@section('title', 'Kuota Cuti')
@section('heading', 'Manajemen Kuota Cuti')

@section('content')

{{-- ── Page header ── --}}
<div class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Kuota Cuti</h1>
        <p class="text-sm text-slate-500 mt-0.5">Atur jumlah hari cuti tahunan per karyawan</p>
    </div>
</div>

{{-- ── Year tabs ── --}}
<div class="mb-5 flex items-center gap-2 flex-wrap">
    @foreach ($years as $y)
        <a href="{{ route('admin.leave-quota.index', ['year' => $y]) }}"
           class="rounded-full px-4 py-1.5 text-sm font-semibold transition
                  {{ $y === $year
                      ? 'bg-indigo-600 text-white shadow-sm'
                      : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            {{ $y }}
        </a>
    @endforeach
</div>

@if (session('success'))
    <div class="mb-4 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

{{-- ── Table card ── --}}
<div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kuota Cuti {{ $year }}</p>
        <span class="text-xs text-slate-400">{{ $employees->count() }} karyawan aktif</span>
    </div>

    <table class="min-w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                <th class="w-10 px-5 py-3 text-center">#</th>
                <th class="px-5 py-3 text-left">Karyawan</th>
                <th class="px-5 py-3 text-center">Kuota (hari)</th>
                <th class="px-5 py-3 text-center">Terpakai</th>
                <th class="px-5 py-3 text-center">Sisa</th>
                <th class="px-5 py-3 text-center" style="min-width:200px">Penggunaan</th>
                <th class="px-5 py-3 text-center">Ubah Kuota</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $i => $employee)
            @php
                $quota     = $employee->leaveQuota;
                $used      = $quota->exists ? ($quota->quota_days - $quota->remaining_days) : 0;
                $remaining = $quota->exists ? $quota->remaining_days : ($quota->quota_days ?? 12);
                $total     = $quota->quota_days ?? 12;
                $pct       = $total > 0 ? round($used / $total * 100) : 0;
                $barColor  = $pct >= 80 ? 'bg-rose-400' : ($pct >= 50 ? 'bg-amber-400' : 'bg-emerald-500');
            @endphp
            <tr class="border-b border-slate-50 hover:bg-indigo-50/20 transition-colors group">

                <td class="px-5 py-4 text-center text-xs text-slate-400 font-medium">{{ $i + 1 }}</td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        @if ($employee->profile_photo && file_exists($employee->profile_photo))
                            <img src="{{ route('admin.photos.profile', $employee) }}" alt="{{ $employee->name }}"
                                 class="size-9 shrink-0 rounded-xl object-cover">
                        @else
                            <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-xs font-bold text-indigo-700">
                                {{ strtoupper(substr($employee->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <a href="{{ route('admin.employees.show', $employee) }}"
                               class="font-semibold text-slate-800 hover:text-indigo-700 hover:underline transition-colors">
                                {{ $employee->name }}
                            </a>
                            <p class="text-[10px] font-mono text-slate-400">{{ $employee->employee_id }}</p>
                            @if ($employee->jabatan)
                                <p class="text-[10px] text-slate-400">{{ $employee->jabatan }}</p>
                            @endif
                        </div>
                    </div>
                </td>

                <td class="px-5 py-4 text-center">
                    <span class="text-lg font-bold text-slate-700">{{ $total }}</span>
                    <span class="text-xs text-slate-400 ml-0.5">hari</span>
                </td>

                <td class="px-5 py-4 text-center">
                    @if ($used > 0)
                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600">
                            {{ $used }} hari
                        </span>
                    @else
                        <span class="text-xs text-slate-300">0 hari</span>
                    @endif
                </td>

                <td class="px-5 py-4 text-center">
                    @if ($remaining <= 0)
                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600">
                            Habis
                        </span>
                    @elseif ($remaining <= 3)
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-600">
                            {{ $remaining }} hari
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            {{ $remaining }} hari
                        </span>
                    @endif
                </td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $barColor }} transition-all" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="text-[10px] text-slate-400 w-8 text-right">{{ $pct }}%</span>
                    </div>
                </td>

                <td class="px-5 py-4">
                    <form method="POST" action="{{ route('admin.employees.quota.update', $employee) }}"
                          class="flex items-center gap-1.5 justify-center">
                        @csrf @method('PATCH')
                        <input type="hidden" name="year" value="{{ $year }}">
                        <input type="number" name="quota_days" value="{{ $total }}"
                               min="0" max="365"
                               class="w-20 rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-sm text-center font-semibold text-slate-700 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700 transition shrink-0">
                            Simpan
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="py-20 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div class="flex size-16 items-center justify-center rounded-2xl bg-slate-100">
                            <svg class="size-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-500">Belum ada karyawan aktif</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
