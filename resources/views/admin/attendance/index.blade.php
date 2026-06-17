@extends('admin.layouts.app')

@section('title', 'Absensi')
@section('heading', 'Rekap Absensi')

@section('content')

@php
    $isToday     = $date === today()->toDateString();
    $isYesterday = $date === today()->subDay()->toDateString();
    $parsedDate  = \Carbon\Carbon::parse($date);
    $prevDate    = $parsedDate->copy()->subDay()->toDateString();
    $nextDate    = $parsedDate->copy()->addDay()->toDateString();
    $isNextFuture = $parsedDate->copy()->addDay()->gt(today());

    $totalCount   = $attendances->total();
    $checkInCount  = $attendances->getCollection()->where('type', 'check_in')->count();
    $checkOutCount = $attendances->getCollection()->where('type', 'check_out')->count();
@endphp

{{-- ── Page header ── --}}
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Rekap Absensi</h1>
    <p class="mt-0.5 text-sm text-slate-500">Data kehadiran harian karyawan</p>
</div>

{{-- ── Date navigation hero ── --}}
<div class="mb-4 rounded-2xl border border-slate-200 bg-white px-6 py-5 shadow-sm">

    {{-- Prev / current date / next row --}}
    <div class="flex items-center justify-between">

        {{-- Prev day --}}
        <a href="{{ route('admin.attendance.index', ['date' => $prevDate, 'search' => request('search')]) }}"
           class="flex size-9 items-center justify-center rounded-xl border border-slate-200 text-slate-400 hover:bg-slate-50 hover:text-slate-700 transition">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
            </svg>
        </a>

        {{-- Center: date + pills --}}
        <div class="flex flex-col items-center gap-2">
            <p class="text-xl font-bold text-slate-900">
                {{ $parsedDate->translatedFormat('l, d F Y') }}
            </p>
            <div class="flex items-center gap-2">
                @if ($isToday)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 border border-emerald-200 px-3 py-1 text-xs font-semibold text-emerald-700">
                        <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Hari Ini
                    </span>
                @elseif ($isYesterday)
                    <span class="inline-flex items-center rounded-full bg-slate-100 border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600">
                        Kemarin
                    </span>
                @endif
                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    <span id="recordCount">{{ $totalCount }}</span>&nbsp;record
                </span>
                <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-xs font-semibold text-blue-700">
                    <svg class="size-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                    </svg>
                    In {{ $checkInCount }}
                </span>
                <span class="inline-flex items-center gap-1 rounded-full bg-violet-50 border border-violet-200 px-3 py-1 text-xs font-semibold text-violet-700">
                    <svg class="size-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                    </svg>
                    Out {{ $checkOutCount }}
                </span>
            </div>
        </div>

        {{-- Next day --}}
        @if ($isNextFuture)
            <span class="flex size-9 items-center justify-center rounded-xl border border-slate-100 text-slate-200 cursor-not-allowed">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </span>
        @else
            <a href="{{ route('admin.attendance.index', ['date' => $nextDate, 'search' => request('search')]) }}"
               class="flex size-9 items-center justify-center rounded-xl border border-slate-200 text-slate-400 hover:bg-slate-50 hover:text-slate-700 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>
        @endif
    </div>

    {{-- Jump to date form --}}
    <div class="mt-4 flex items-center justify-center gap-2 border-t border-slate-100 pt-4">
        <form method="GET" action="{{ route('admin.attendance.index') }}" class="flex items-center gap-2">
            @if (request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
            <input type="date" name="date" value="{{ $date }}"
                   max="{{ today()->toDateString() }}"
                   class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-700 focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                Pergi
            </button>
            @if (!$isToday || request('search'))
                <a href="{{ route('admin.attendance.index') }}"
                   class="flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition">
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reset
                </a>
            @endif
        </form>

        {{-- Search --}}
        <form method="GET" action="{{ route('admin.attendance.index') }}" id="attendanceForm" class="flex items-center gap-2">
            <input type="hidden" name="date" id="dateInput" value="{{ $date }}">
            <div class="relative">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 size-3.5 text-slate-400 pointer-events-none"
                     fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" name="search" id="searchInput" value="{{ request('search') }}"
                       placeholder="Cari nama karyawan..."
                       class="w-56 rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-xs focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
            </div>

            {{-- Export --}}
            <a id="exportBtn"
               href="{{ route('admin.attendance.export', ['date' => $date, 'search' => request('search')]) }}"
               class="flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                Export CSV
            </a>
        </form>
    </div>
</div>

{{-- ── Table region (replaced by AJAX) ── --}}
<div id="tableRegion" class="transition-opacity duration-150">
    @include('admin.attendance._table', compact('attendances', 'date'))
</div>

@endsection

@push('scripts')
<script>
(function () {
    const TODAY_ISO     = '{{ today()->toDateString() }}';
    const BASE_URL      = '{{ route("admin.attendance.index") }}';

    const dateInputEl = document.getElementById('dateInput');
    const searchEl    = document.getElementById('searchInput');
    let searchTimer   = null;

    function buildURL(params) {
        const url = new URL(BASE_URL);
        if (params.date)   { url.searchParams.set('date', params.date); }
        if (params.search) { url.searchParams.set('search', params.search); }
        if (params.page)   { url.searchParams.set('page', params.page); }
        return url.toString();
    }

    async function fetchTable(url) {
        const region = document.getElementById('tableRegion');
        region.style.opacity = '0.4';
        region.style.pointerEvents = 'none';

        try {
            const res  = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json();
            region.innerHTML = data.html;
            const countEl = document.getElementById('recordCount');
            if (countEl) { countEl.textContent = data.total; }
            history.pushState(null, '', url);
        } catch (e) {
            console.error('Fetch error:', e);
        } finally {
            region.style.opacity = '';
            region.style.pointerEvents = '';
        }
    }

    function updateExportBtn(params) {
        const btn = document.getElementById('exportBtn');
        if (!btn) { return; }
        const url = new URL('{{ route("admin.attendance.export") }}');
        if (params.date)   { url.searchParams.set('date', params.date); }
        if (params.search) { url.searchParams.set('search', params.search); }
        btn.href = url.toString();
    }

    function doFetch(overrides) {
        const params = {
            date:   dateInputEl.value || TODAY_ISO,
            search: searchEl.value,
        };
        Object.assign(params, overrides || {});
        updateExportBtn(params);
        fetchTable(buildURL(params));
    }

    // ── Search debounce ──────────────────────────────────────────────
    searchEl.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { doFetch(); }, 350);
    });

    // ── Form submit ──────────────────────────────────────────────────
    document.getElementById('attendanceForm').addEventListener('submit', function (e) {
        e.preventDefault();
        doFetch();
    });

    // ── Pagination (delegated, inside tableRegion) ───────────────────
    document.getElementById('tableRegion').addEventListener('click', function (e) {
        const link = e.target.closest('a[href]');
        if (!link) { return; }
        const href = link.href;
        const url  = new URL(href);
        if (!url.searchParams.has('page')) { return; }
        e.preventDefault();
        fetchTable(href);
    });
}());
</script>
@endpush
