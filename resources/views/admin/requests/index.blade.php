@extends('admin.layouts.app')

@section('title', 'Izin & Cuti')
@section('heading', 'Izin & Cuti')

@section('content')

@php
    $currentType   = request('type', '');
    $currentStatus = request('status', '');

    $statusTabs = [
        ''         => ['label' => 'Semua',     'count' => $countAll],
        'pending'  => ['label' => 'Pending',   'count' => $pendingCount],
        'approved' => ['label' => 'Disetujui', 'count' => $countApproved],
        'rejected' => ['label' => 'Ditolak',   'count' => $countRejected],
    ];
    $avatarColors = [
        'bg-indigo-100 text-indigo-700',
        'bg-emerald-100 text-emerald-700',
        'bg-violet-100 text-violet-700',
        'bg-rose-100 text-rose-700',
        'bg-amber-100 text-amber-700',
        'bg-sky-100 text-sky-700',
    ];
@endphp

{{-- ── Table card ── --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Card header: title + filters --}}
    <form id="requestsFilterForm" method="GET"
          class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3">

        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Daftar Pengajuan</p>

        <div class="flex items-center gap-2">

            {{-- Status dropdown --}}
            <input type="hidden" name="status" id="statusFilterInput" value="{{ $currentStatus }}">
            <div class="relative">
                <button type="button" id="statusFilterTrigger"
                        class="flex w-32 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-600 transition hover:border-slate-300 hover:bg-white focus:outline-none">
                    <span id="statusFilterLabel">{{ ['' => 'Semua Status', 'pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$currentStatus] ?? 'Semua Status' }}</span>
                    <svg class="ml-auto size-3 shrink-0 text-slate-400 transition-transform duration-200" id="statusFilterChevron"
                         fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </button>
                <div id="statusFilterPanel"
                     class="absolute right-0 top-full z-30 mt-1 hidden w-36 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                    @foreach (['' => 'Semua Status', 'pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $val => $label)
                        <button type="button" data-value="{{ $val }}" data-label="{{ $label }}"
                                class="status-filter-option flex w-full items-center gap-2 px-3 py-2 text-left text-xs transition-colors
                                       {{ $currentStatus === $val ? 'bg-indigo-50 font-medium text-indigo-700' : 'text-slate-700 hover:bg-indigo-50 hover:text-indigo-700' }}">
                            {{ $label }}
                            @if ($currentStatus === $val)
                                <svg data-dd-check class="ml-auto size-3 shrink-0 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Tipe dropdown --}}
            <input type="hidden" name="type" id="typeFilterInput" value="{{ $currentType }}">
            <div class="relative">
                <button type="button" id="typeFilterTrigger"
                        class="flex w-28 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-600 transition hover:border-slate-300 hover:bg-white focus:outline-none">
                    <span id="typeFilterLabel">{{ ['' => 'Semua Tipe', 'cuti' => 'Cuti', 'izin' => 'Izin', 'sakit' => 'Sakit', 'lembur' => 'Lembur'][$currentType] ?? 'Semua Tipe' }}</span>
                    <svg class="ml-auto size-3 shrink-0 text-slate-400 transition-transform duration-200" id="typeFilterChevron"
                         fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </button>
                <div id="typeFilterPanel"
                     class="absolute right-0 top-full z-30 mt-1 hidden w-32 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                    @foreach (['' => 'Semua Tipe', 'cuti' => 'Cuti', 'izin' => 'Izin', 'sakit' => 'Sakit', 'lembur' => 'Lembur'] as $val => $label)
                        <button type="button" data-value="{{ $val }}" data-label="{{ $label }}"
                                class="type-filter-option flex w-full items-center gap-2 px-3 py-2 text-left text-xs transition-colors
                                       {{ $currentType === $val ? 'bg-indigo-50 font-medium text-indigo-700' : 'text-slate-700 hover:bg-indigo-50 hover:text-indigo-700' }}">
                            {{ $label }}
                            @if ($currentType === $val)
                                <svg data-dd-check class="ml-auto size-3 shrink-0 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Search --}}
            <div class="relative">
                <svg class="pointer-events-none absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400"
                     fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama karyawan..."
                       class="w-44 rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-xs transition focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            {{-- Pending badge --}}
            @if ($pendingCount > 0)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                    <span class="size-1.5 animate-pulse rounded-full bg-amber-400"></span>
                    {{ $pendingCount }} pending
                </span>
            @endif

            {{-- Reset --}}
            @if (request()->hasAny(['search', 'type', 'status']))
                <a href="{{ route('admin.requests.index') }}" title="Reset"
                   class="flex size-7 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition hover:bg-slate-50 hover:text-slate-600">
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            @endif

        </div>
    </form>
    <table class="min-w-full divide-y divide-slate-100 text-sm">
        <thead>
            <tr class="bg-slate-50/80">
                <th class="w-10 px-5 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">No</th>
                <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Karyawan</th>
                <th class="px-5 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tipe</th>
                <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Alasan</th>
                <th class="px-5 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                <th class="px-5 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($requests as $i => $req)
            @php $color = $avatarColors[$i % count($avatarColors)]; @endphp
            <tr class="group transition-colors hover:bg-indigo-50/30">

                <td class="px-5 py-4 text-center text-xs font-medium text-slate-400">
                    {{ $requests->firstItem() + $i }}
                </td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        @if ($req->user->profile_photo && file_exists($req->user->profile_photo))
                            <img src="{{ route('admin.photos.profile', $req->user) }}" alt="{{ $req->user->name }}"
                                 class="size-9 shrink-0 rounded-xl object-cover">
                        @else
                            <div class="flex size-9 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $color }}">
                                {{ strtoupper(substr($req->user->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <a href="{{ route('admin.employees.show', $req->user) }}"
                               class="font-semibold text-slate-800 transition-colors hover:text-indigo-700 hover:underline">
                                {{ $req->user->name }}
                            </a>
                            @if ($req->user->jabatan)
                                <p class="mt-0.5 text-xs font-medium text-indigo-500">{{ $req->user->jabatan }}</p>
                            @endif
                            <p class="mt-0.5 font-mono text-[10px] text-slate-400">{{ $req->user->employee_id }}</p>
                        </div>
                    </div>
                </td>

                <td class="px-5 py-4 text-center">
                    @php
                        $typeStyle = match($req->type) {
                            'cuti'   => 'bg-blue-50 text-blue-700 border-blue-200',
                            'izin'   => 'bg-violet-50 text-violet-700 border-violet-200',
                            'sakit'  => 'bg-rose-50 text-rose-600 border-rose-200',
                            'lembur' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default  => 'bg-slate-50 text-slate-600 border-slate-200',
                        };
                        $typeLabel = match($req->type) {
                            'cuti'   => 'Cuti',
                            'izin'   => 'Izin',
                            'sakit'  => 'Sakit',
                            'lembur' => 'Lembur',
                            default  => ucfirst($req->type),
                        };
                    @endphp
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $typeStyle }}">
                        {{ $typeLabel }}
                    </span>
                </td>

                <td class="px-5 py-4">
                    <p class="text-xs font-medium text-slate-700">
                        {{ $req->start_date->translatedFormat('d M Y') }}
                        @if ($req->end_date && $req->end_date->ne($req->start_date))
                            &ndash; {{ $req->end_date->translatedFormat('d M Y') }}
                        @endif
                    </p>
                    @if ($req->type === 'lembur' && $req->started_at)
                        <p class="mt-0.5 font-mono text-[10px] text-slate-400">
                            {{ $req->started_at->format('H:i') }}
                            @if ($req->ended_at) &ndash; {{ $req->ended_at->format('H:i') }} @else &ndash; … @endif
                            @if ($req->overtime_duration_formatted)
                                <span class="text-indigo-500">({{ $req->overtime_duration_formatted }})</span>
                            @endif
                        </p>
                    @endif
                </td>

                <td class="max-w-xs px-5 py-4">
                    <p class="truncate text-xs text-slate-500">{{ $req->reason }}</p>
                </td>

                <td class="px-5 py-4 text-center">
                    @if ($req->status === 'pending')
                        <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                            <span class="size-1.5 animate-pulse rounded-full bg-amber-400"></span>Pending
                        </span>
                    @elseif ($req->status === 'approved')
                        <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>Disetujui
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-600">
                            <span class="size-1.5 rounded-full bg-rose-400"></span>Ditolak
                        </span>
                    @endif
                </td>

                <td class="px-5 py-4 text-center">
                    <div class="flex items-center justify-center opacity-0 transition-opacity group-hover:opacity-100">
                        <a href="{{ route('admin.requests.show', $req) }}"
                           title="Lihat Detail"
                           class="inline-flex size-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-400 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-600">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </a>
                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7" class="py-20 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div class="flex size-14 items-center justify-center rounded-2xl bg-slate-100">
                            <svg class="size-7 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Tidak ada pengajuan ditemukan</p>
                            @if (request()->hasAny(['search', 'type', 'status']))
                                <p class="mt-1 text-xs text-slate-400">Coba ubah atau reset filter</p>
                                <a href="{{ route('admin.requests.index') }}"
                                   class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-200">
                                    Reset filter
                                </a>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($requests->hasPages())
        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3">
            <p class="text-xs text-slate-400">
                Menampilkan
                <span class="font-semibold text-slate-600">{{ $requests->firstItem() }}&ndash;{{ $requests->lastItem() }}</span>
                dari <span class="font-semibold text-slate-600">{{ $requests->total() }}</span> pengajuan
            </p>
            <div>{{ $requests->withQueryString()->links() }}</div>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('requestsFilterForm');

    initDropdown({
        triggerId:   'statusFilterTrigger',
        panelId:     'statusFilterPanel',
        chevronId:   'statusFilterChevron',
        labelId:     'statusFilterLabel',
        inputId:     'statusFilterInput',
        optionClass: 'status-filter-option',
    }, function () { form.submit(); });

    initDropdown({
        triggerId:   'typeFilterTrigger',
        panelId:     'typeFilterPanel',
        chevronId:   'typeFilterChevron',
        labelId:     'typeFilterLabel',
        inputId:     'typeFilterInput',
        optionClass: 'type-filter-option',
    }, function () { form.submit(); });
}());
</script>
@endpush
