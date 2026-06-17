@extends('admin.layouts.app')

@section('title', $jabatan->name)
@section('heading', 'Detail Jabatan')

@section('content')

{{-- Breadcrumb --}}
<div class="mb-5 flex items-center gap-2 text-xs text-slate-400">
    <a href="{{ route('admin.jabatan.index') }}" class="hover:text-slate-600 transition">Jabatan</a>
    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
    </svg>
    <span class="text-slate-600 font-medium">{{ $jabatan->name }}</span>
</div>

@if (session('success'))
    <div class="mb-4 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

{{-- Header card --}}
<div class="mb-6 rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="flex items-center justify-between px-6 py-5">
        <div class="flex items-center gap-4">
            <div class="flex size-12 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/>
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900">{{ $jabatan->name }}</h1>
                @if ($jabatan->description)
                    <p class="text-sm text-slate-400 mt-0.5">{{ $jabatan->description }}</p>
                @endif
            </div>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-50 border border-indigo-100 px-4 py-2 text-sm font-bold text-indigo-600">
            {{ $jabatan->employees_count }} karyawan
        </span>
    </div>
</div>

<div class="grid grid-cols-2 gap-6">

    {{-- ── Kiri: Karyawan yang sudah di-assign ── --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Karyawan dengan Jabatan Ini</p>
            <span class="text-xs text-slate-400">{{ $assigned->count() }} orang</span>
        </div>

        @if ($assigned->isEmpty())
            <div class="flex flex-col items-center justify-center gap-3 py-12 text-center px-4">
                <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-100">
                    <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
                <p class="text-sm text-slate-400">Belum ada karyawan di jabatan ini.<br>Assign karyawan dari daftar sebelah kanan.</p>
            </div>
        @else
            <ul class="divide-y divide-slate-50">
                @foreach ($assigned as $emp)
                <li class="flex items-center gap-3 px-5 py-3.5 group">
                    <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-xs font-bold text-indigo-700">
                        {{ strtoupper(substr($emp->name, 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('admin.employees.show', $emp) }}"
                           class="text-sm font-semibold text-slate-800 hover:text-indigo-700 transition-colors truncate block">
                            {{ $emp->name }}
                        </a>
                        <p class="text-xs text-slate-400 font-mono">{{ $emp->employee_id }}</p>
                    </div>
                    @if ($emp->is_active)
                        <span class="shrink-0 size-2 rounded-full bg-emerald-500" title="Aktif"></span>
                    @else
                        <span class="shrink-0 size-2 rounded-full bg-amber-400" title="Menunggu"></span>
                    @endif
                    <form method="POST" action="{{ route('admin.jabatan.unassign', [$jabatan, $emp]) }}"
                          data-confirm
                          data-confirm-title="Lepas dari Jabatan"
                          data-confirm-message="Karyawan ini akan dilepas dari jabatan dan tidak lagi tercatat di posisi ini."
                          data-confirm-type="warning"
                          data-confirm-ok="Ya, Lepas"
                          data-confirm-detail="{{ $emp->name }}">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="flex size-7 items-center justify-center rounded-lg text-slate-300 opacity-0 group-hover:opacity-100
                                       hover:bg-rose-50 hover:text-rose-500 transition"
                                title="Lepas dari jabatan">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>
                </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- ── Kanan: Assign karyawan baru ── --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden flex flex-col">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5 shrink-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Assign Karyawan</p>
            <span class="text-xs text-slate-400">{{ $available->count() }} tersedia</span>
        </div>

        @if ($available->isEmpty())
            <div class="flex flex-col items-center justify-center gap-3 py-12 text-center px-4 flex-1">
                <p class="text-sm text-slate-400">Semua karyawan sudah memiliki jabatan.</p>
            </div>
        @else
            <form method="POST" action="{{ route('admin.jabatan.assign', $jabatan) }}" class="flex flex-col flex-1">
                @csrf
                {{-- Search filter --}}
                <div class="px-4 py-3 border-b border-slate-50">
                    <input type="text" id="availableSearch" placeholder="Cari karyawan..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 placeholder-slate-400
                                  focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                </div>

                {{-- Select all --}}
                <div class="flex items-center gap-2.5 border-b border-slate-50 px-5 py-2.5">
                    <input type="checkbox" id="selectAllAvailable"
                           class="size-4 rounded border-slate-300 accent-indigo-600 cursor-pointer">
                    <label for="selectAllAvailable" class="text-xs font-semibold text-slate-500 cursor-pointer select-none">
                        Pilih semua
                    </label>
                </div>

                <ul class="divide-y divide-slate-50 flex-1 overflow-y-auto max-h-80" id="availableList">
                    @foreach ($available as $emp)
                    <li class="available-item flex items-center gap-3 px-5 py-3 hover:bg-slate-50/50 transition-colors"
                        data-name="{{ strtolower($emp->name) }}">
                        <input type="checkbox" name="user_ids[]" value="{{ $emp->id }}" id="emp_{{ $emp->id }}"
                               class="avail-check size-4 rounded border-slate-300 accent-indigo-600 cursor-pointer shrink-0">
                        <label for="emp_{{ $emp->id }}" class="flex flex-1 items-center gap-2.5 cursor-pointer min-w-0">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-600">
                                {{ strtoupper(substr($emp->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ $emp->name }}</p>
                                <p class="text-xs text-slate-400 font-mono">{{ $emp->employee_id }}
                                    @if ($emp->jabatan)
                                        <span class="text-amber-500">· {{ $emp->jabatan }}</span>
                                    @endif
                                </p>
                            </div>
                        </label>
                        @if ($emp->is_active)
                            <span class="shrink-0 size-2 rounded-full bg-emerald-500" title="Aktif"></span>
                        @else
                            <span class="shrink-0 size-2 rounded-full bg-amber-400" title="Menunggu"></span>
                        @endif
                    </li>
                    @endforeach
                </ul>

                <div class="shrink-0 border-t border-slate-100 bg-slate-50/50 px-5 py-3">
                    <button type="submit" id="assignBtn"
                            class="w-full rounded-xl bg-indigo-600 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition shadow-sm disabled:opacity-40 disabled:cursor-not-allowed"
                            disabled>
                        Assign ke "{{ $jabatan->name }}"
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

@push('scripts')
<script>
(function () {
    const checks    = document.querySelectorAll('.avail-check');
    const selectAll = document.getElementById('selectAllAvailable');
    const assignBtn = document.getElementById('assignBtn');
    const search    = document.getElementById('availableSearch');

    function updateBtn() {
        const anyChecked = document.querySelectorAll('.avail-check:checked').length > 0;
        if (assignBtn) { assignBtn.disabled = !anyChecked; }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.available-item:not([style*="display: none"]) .avail-check').forEach(function (cb) {
                cb.checked = selectAll.checked;
            });
            updateBtn();
        });
    }

    checks.forEach(function (cb) {
        cb.addEventListener('change', function () {
            updateBtn();
            if (selectAll) {
                const visible  = document.querySelectorAll('.available-item:not([style*="display: none"]) .avail-check');
                const checked  = document.querySelectorAll('.available-item:not([style*="display: none"]) .avail-check:checked');
                selectAll.checked       = visible.length > 0 && checked.length === visible.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < visible.length;
            }
        });
    });

    if (search) {
        search.addEventListener('input', function () {
            const q = search.value.toLowerCase();
            document.querySelectorAll('.available-item').forEach(function (li) {
                const match = li.dataset.name.includes(q);
                li.style.display = match ? '' : 'none';
            });
            updateBtn();
        });
    }
}());
</script>
@endpush

@endsection
