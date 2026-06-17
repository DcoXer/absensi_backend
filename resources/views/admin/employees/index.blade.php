@extends('admin.layouts.app')

@section('title', 'Karyawan')
@section('heading', 'Manajemen Karyawan')

@section('content')

@php
    $totalAll    = $employees->total();
    $activeCount = \App\Models\User::where('role','employee')->where('is_active', true)->count();
    $pendingCount= \App\Models\User::where('role','employee')->where('is_active', false)->count();
    $faceCount   = \App\Models\User::where('role','employee')->whereNotNull('face_photo')->count();

    $avatarColors = [
        'bg-indigo-100 text-indigo-700',
        'bg-emerald-100 text-emerald-700',
        'bg-violet-100 text-violet-700',
        'bg-rose-100 text-rose-700',
        'bg-amber-100 text-amber-700',
        'bg-sky-100 text-sky-700',
    ];

    $statusOptions = [
        ''        => 'Semua Status',
        'active'  => 'Aktif',
        'pending' => 'Menunggu',
    ];
    $currentStatus  = request('status', '');
    $currentJabatan = request('jabatan', '');

    $pendingFaceCount = \App\Models\FacePhotoRequest::where('status', 'pending')->count();
@endphp

@php
    $statusLabels = [
        ''        => 'Semua Status',
        'active'  => 'Aktif',
        'pending' => 'Menunggu',
    ];
@endphp

{{-- ── Table card ── --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Card header bar: label + all controls in one row --}}
    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-3">
        {{-- Left: label --}}
        <p class="shrink-0 text-xs font-semibold uppercase tracking-wider text-slate-400">Daftar Karyawan</p>

        {{-- Right: all controls --}}
        <div class="ml-auto flex items-center gap-2">

            <form id="filterForm" method="GET" action="{{ route('admin.employees.index') }}"
                  class="contents">

            {{-- Status dropdown --}}
            <input type="hidden" name="status" id="statusInput" value="{{ $currentStatus }}">
            <div class="relative">
                <button type="button" id="statusFilterTrigger"
                        class="flex w-32 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-600 transition hover:border-slate-300 hover:bg-white focus:outline-none">
                    <span id="statusFilterLabel">{{ $statusLabels[$currentStatus] ?? 'Semua Status' }}</span>
                    <svg class="ml-auto size-3 shrink-0 text-slate-400 transition-transform duration-200" id="statusFilterChevron"
                         fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </button>
                <div id="statusFilterPanel"
                     class="absolute left-0 top-full z-30 mt-1 hidden w-36 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                    @foreach ($statusLabels as $val => $label)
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

            {{-- Search --}}
            <div class="relative">
                <svg class="pointer-events-none absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400"
                     fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" name="search" id="searchInput" value="{{ request('search') }}"
                       data-search
                       placeholder="Cari nama, email, ID..."
                       class="w-44 rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-xs
                              transition focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            {{-- Jabatan filter dropdown --}}
            <input type="hidden" name="jabatan" id="jabatanFilterInput" value="{{ $currentJabatan }}">
            <div class="relative">
                <button type="button" id="jabatanFilterTrigger"
                        class="flex w-36 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-600 transition hover:border-slate-300 hover:bg-white focus:outline-none">
                    <span id="jabatanFilterLabel">
                        @if ($currentJabatan === '__none__') Tanpa Jabatan
                        @elseif ($currentJabatan) {{ $currentJabatan }}
                        @else Semua Jabatan
                        @endif
                    </span>
                    <svg class="ml-auto size-3 shrink-0 text-slate-400 transition-transform duration-200" id="jabatanFilterChevron"
                         fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </button>
                <div id="jabatanFilterPanel"
                     class="absolute left-0 top-full z-30 mt-1.5 hidden max-h-64 w-52 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-lg">
                    <button type="button" data-value="" data-label="Semua Jabatan"
                            class="jabatan-filter-option flex w-full items-center gap-2.5 px-3.5 py-2.5 text-left text-sm transition-colors
                                   {{ $currentJabatan === '' ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-700 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <span class="size-2 shrink-0 rounded-full bg-slate-300"></span>
                        Semua Jabatan
                        @if ($currentJabatan === '')
                            <svg data-dd-check class="ml-auto size-3.5 shrink-0 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                            </svg>
                        @endif
                    </button>
                    <button type="button" data-value="__none__" data-label="Belum Ada Jabatan"
                            class="jabatan-filter-option flex w-full items-center gap-2.5 px-3.5 py-2.5 text-left text-sm transition-colors
                                   {{ $currentJabatan === '__none__' ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-700 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <span class="size-2 shrink-0 rounded-full bg-rose-300"></span>
                        Belum Ada Jabatan
                        @if ($currentJabatan === '__none__')
                            <svg data-dd-check class="ml-auto size-3.5 shrink-0 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                            </svg>
                        @endif
                    </button>
                    @if ($jabatanList->isNotEmpty())
                        <div class="my-1 border-t border-slate-100"></div>
                        @foreach ($jabatanList as $jab)
                            <button type="button" data-value="{{ $jab->id }}" data-label="{{ $jab->name }}"
                                    class="jabatan-filter-option flex w-full items-center gap-2.5 px-3.5 py-2.5 text-left text-sm transition-colors
                                           {{ $currentJabatan == $jab->id ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-700 hover:bg-indigo-50 hover:text-indigo-700' }}">
                                <span class="size-2 shrink-0 rounded-full bg-indigo-400"></span>
                                {{ $jab->name }}
                                @if ($currentJabatan == $jab->id)
                                    <svg data-dd-check class="ml-auto size-3.5 shrink-0 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                    </svg>
                                @endif
                            </button>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Reset --}}
            <button type="button" id="resetBtn"
                    class="flex size-7 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition hover:bg-slate-50 hover:text-slate-700
                           {{ request()->hasAny(['search', 'jabatan', 'status']) ? '' : 'hidden' }}"
                    title="Reset filter">
                <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </form>

        {{-- Divider --}}
        <div class="h-5 w-px bg-slate-200"></div>

        {{-- Quick links --}}
        <a href="{{ route('admin.leave-quota.index') }}"
           class="flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
           title="Kuota Cuti">
            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
            </svg>
            Kuota Cuti
        </a>
        <a href="{{ route('admin.face-requests.index') }}"
           class="flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
           title="Foto Wajah">
            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
            Foto Wajah
            @if ($pendingFaceCount > 0)
                <span class="flex size-4 items-center justify-center rounded-full bg-amber-400 text-[9px] font-bold text-slate-900">
                    {{ $pendingFaceCount > 99 ? '99+' : $pendingFaceCount }}
                </span>
            @endif
        </a>

        {{-- Record count --}}
        <span class="text-xs text-slate-400">
            <span id="recordCount">{{ $employees->total() }}</span> karyawan
        </span>

        </div>{{-- end right group --}}
    </div>{{-- end card header --}}

    {{-- Table region (replaced by AJAX) --}}
    <div id="tableRegion" class="transition-opacity duration-150">
        @include('admin.employees._table', compact('employees'))
    </div>

</div>

@endsection

@push('scripts')
<script>
(function () {
    const BASE_URL  = '{{ route("admin.employees.index") }}';
    const searchEl  = document.getElementById('searchInput');
    const statusEl  = document.getElementById('statusInput');
    const resetBtn  = document.getElementById('resetBtn');
    let searchTimer = null;

    // ── AJAX fetch ───────────────────────────────────────────────────
    async function fetchTable(url) {
        const region = document.getElementById('tableRegion');
        region.style.opacity      = '0.4';
        region.style.pointerEvents = 'none';
        try {
            const res  = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json();
            region.innerHTML = data.html;
            document.getElementById('recordCount').textContent = data.total;
            history.pushState(null, '', url);
            bindConfirmForms();
            updateResetBtn();
        } catch (e) {
            console.error('Fetch error:', e);
        } finally {
            region.style.opacity      = '';
            region.style.pointerEvents = '';
        }
    }

    const jabatanFilterEl = document.getElementById('jabatanFilterInput');

    function buildURL(overrides) {
        const url     = new URL(BASE_URL);
        const search  = searchEl.value.trim();
        const status  = statusEl.value;
        const jabatan = jabatanFilterEl.value;
        if (search)  { url.searchParams.set('search', search); }
        if (status)  { url.searchParams.set('status', status); }
        if (jabatan) { url.searchParams.set('jabatan', jabatan); }
        if (overrides) {
            Object.entries(overrides).forEach(function ([k, v]) {
                if (v) { url.searchParams.set(k, v); } else { url.searchParams.delete(k); }
            });
        }
        return url.toString();
    }

    function updateResetBtn() {
        const hasFilters = searchEl.value.trim() || jabatanFilterEl.value || statusEl.value;
        resetBtn.classList.toggle('hidden', !hasFilters);
    }

    // ── Search debounce ──────────────────────────────────────────────
    searchEl.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            fetchTable(buildURL());
        }, 350);
    });

    // ── Form submit ──────────────────────────────────────────────────
    document.getElementById('filterForm').addEventListener('submit', function (e) {
        e.preventDefault();
        fetchTable(buildURL());
    });

    // ── Reset ────────────────────────────────────────────────────────
    resetBtn.addEventListener('click', function () {
        searchEl.value        = '';
        jabatanFilterEl.value = '';
        statusEl.value        = '';

        document.getElementById('jabatanFilterLabel').textContent = 'Semua Jabatan';
        document.getElementById('statusFilterLabel').textContent  = 'Semua Status';
        document.querySelectorAll('.jabatan-filter-option, .status-filter-option').forEach(function (b) {
            b.classList.remove('bg-indigo-50', 'text-indigo-700', 'font-medium');
            b.classList.add('text-slate-700');
            const chk = b.querySelector('[data-dd-check]');
            if (chk) { chk.remove(); }
        });
        const allJabOpt = document.querySelector('.jabatan-filter-option[data-value=""]');
        if (allJabOpt) {
            allJabOpt.classList.add('bg-indigo-50', 'text-indigo-700', 'font-medium');
            allJabOpt.classList.remove('text-slate-700');
        }
        const allStatusOpt = document.querySelector('.status-filter-option[data-value=""]');
        if (allStatusOpt) {
            allStatusOpt.classList.add('bg-indigo-50', 'text-indigo-700', 'font-medium');
            allStatusOpt.classList.remove('text-slate-700');
        }

        fetchTable(buildURL());
    });

    // ── Pagination (delegated) ────────────────────────────────────────
    document.getElementById('tableRegion').addEventListener('click', function (e) {
        const link = e.target.closest('a[href]');
        if (!link) { return; }
        const linkUrl = new URL(link.href);
        const baseUrl = new URL(BASE_URL);
        if (linkUrl.pathname !== baseUrl.pathname) { return; }
        e.preventDefault();
        fetchTable(link.href);
    });

    // ── Status filter dropdown ────────────────────────────────────────
    initDropdown({
        triggerId:   'statusFilterTrigger',
        panelId:     'statusFilterPanel',
        chevronId:   'statusFilterChevron',
        labelId:     'statusFilterLabel',
        inputId:     'statusInput',
        optionClass: 'status-filter-option',
    }, function () {
        fetchTable(buildURL());
    });

    // ── Jabatan filter dropdown ───────────────────────────────────────
    initDropdown({
        triggerId:   'jabatanFilterTrigger',
        panelId:     'jabatanFilterPanel',
        chevronId:   'jabatanFilterChevron',
        labelId:     'jabatanFilterLabel',
        inputId:     'jabatanFilterInput',
        optionClass: 'jabatan-filter-option',
    }, function () {
        fetchTable(buildURL());
    });

    // ── Confirmation via global AppModal ─────────────────────────────
    const CONFIRM_CFG = {
        activate:   { title: 'Aktifkan Akun',    message: 'Karyawan ini akan dapat login dan melakukan absensi.',                        type: 'info',    confirmText: 'Ya, Aktifkan' },
        deactivate: { title: 'Nonaktifkan Akun', message: 'Karyawan tidak akan bisa login hingga diaktifkan kembali.',                   type: 'warning', confirmText: 'Ya, Nonaktifkan' },
        delete:     { title: 'Hapus Karyawan',   message: 'Semua data absensi akan ikut terhapus. Tindakan ini tidak dapat dibatalkan.', type: 'danger',  confirmText: 'Ya, Hapus Permanen' },
    };

    function bindConfirmForms() {
        document.querySelectorAll('.confirm-form').forEach(function (form) {
            if (form._bound) { return; }
            form._bound = true;
            form.addEventListener('submit', function (e) {
                if (form._confirmed) { form._confirmed = false; return; }
                e.preventDefault();
                var cfg = CONFIRM_CFG[form.dataset.action] || {};
                AppModal.confirmForm(form, {
                    title:       cfg.title       || 'Konfirmasi',
                    message:     cfg.message     || 'Apakah Anda yakin?',
                    type:        cfg.type        || 'danger',
                    confirmText: cfg.confirmText || 'Ya, Lanjutkan',
                    detail:      form.dataset.name || '',
                });
            });
        });
    }

    // Init
    bindConfirmForms();
}());
</script>
@endpush
