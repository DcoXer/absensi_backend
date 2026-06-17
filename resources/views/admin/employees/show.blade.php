@extends('admin.layouts.app')

@section('title', $user->name)
@section('heading', 'Detail Karyawan')

@section('content')

{{-- Breadcrumb --}}
<div class="mb-5 flex items-center gap-2 text-xs text-slate-400">
    <a href="{{ route('admin.employees.index') }}" class="hover:text-slate-600 transition">Karyawan</a>
    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
    </svg>
    <span class="text-slate-600 font-medium">{{ $user->name }}</span>
</div>

@if (session('success'))
    <div class="mb-4 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

{{-- ══ Profile Hero Card ══ --}}
<div class="rounded-2xl border border-slate-200 bg-white shadow-sm mb-6 overflow-hidden">

    {{-- Banner --}}
    <div class="relative h-28" style="background: linear-gradient(135deg, #3730a3 0%, #4f46e5 50%, #7c3aed 100%)">
        <div class="absolute inset-0 opacity-[0.15]"
             style="background-image: radial-gradient(circle, rgba(255,255,255,0.6) 1px, transparent 1px); background-size: 18px 18px;"></div>
        <div class="absolute -top-10 -right-10 size-44 rounded-full border border-white/10 pointer-events-none"></div>
        <div class="absolute -top-4 -right-4 size-24 rounded-full border border-white/10 pointer-events-none"></div>

        {{-- Avatar --}}
        <div class="absolute bottom-0 left-6 translate-y-1/2 z-10">
            <div class="relative">
                @if ($user->profile_photo && file_exists($user->profile_photo))
                    <img src="{{ route('admin.photos.profile', $user) }}"
                         alt="{{ $user->name }}"
                         class="size-20 rounded-2xl border-4 border-white object-cover shadow-xl">
                @else
                    <div class="flex size-20 items-center justify-center rounded-2xl border-4 border-white bg-indigo-600 text-2xl font-bold text-white shadow-xl select-none">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <span class="absolute -bottom-0.5 -right-0.5 flex size-5 items-center justify-center rounded-full border-2 border-white
                             {{ $user->is_active ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
            </div>
        </div>

        {{-- Action buttons --}}
        <div class="absolute top-4 right-5 flex items-center gap-2">
            @if ($user->is_active)
                <form method="POST" action="{{ route('admin.employees.deactivate', $user) }}"
                      data-confirm
                      data-confirm-title="Nonaktifkan Akun"
                      data-confirm-message="Karyawan tidak akan bisa login hingga diaktifkan kembali."
                      data-confirm-type="warning"
                      data-confirm-ok="Ya, Nonaktifkan"
                      data-confirm-detail="{{ $user->name }}">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="flex items-center gap-1.5 rounded-xl border border-white/30 bg-white/10 backdrop-blur-sm px-4 py-2 text-xs font-semibold text-white hover:bg-rose-500 hover:border-rose-500 transition">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                        Nonaktifkan
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.employees.activate', $user) }}"
                      data-confirm
                      data-confirm-title="Aktifkan Akun"
                      data-confirm-message="Karyawan akan dapat login dan melakukan absensi."
                      data-confirm-type="info"
                      data-confirm-ok="Ya, Aktifkan"
                      data-confirm-detail="{{ $user->name }}">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="flex items-center gap-1.5 rounded-xl bg-emerald-500 border border-emerald-400 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-600 transition shadow-sm">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        Aktifkan
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Profile info --}}
    <div class="px-6 pt-14 pb-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <h1 class="text-xl font-bold text-slate-900">{{ $user->name }}</h1>
                    @if ($user->is_active)
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold text-amber-600">
                            <span class="size-1.5 rounded-full bg-amber-400 animate-pulse"></span>Menunggu Aktivasi
                        </span>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-500">
                    <span class="font-mono font-semibold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-lg">
                        {{ $user->employee_id ?? '—' }}
                    </span>
                    @if ($user->jabatan)
                        <span class="flex items-center gap-1.5">
                            <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/>
                            </svg>
                            {{ $user->jabatan }}
                        </span>
                    @endif
                    @if ($user->employeeType)
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold
                            {{ $user->employeeType->isFixed() ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-amber-50 border border-amber-200 text-amber-700' }}">
                            {{ $user->employeeType->name }}
                        </span>
                    @endif
                    <span class="flex items-center gap-1.5">
                        <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        {{ $user->email }}
                    </span>
                    @if ($user->phone)
                        <span class="flex items-center gap-1.5">
                            <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                            {{ $user->phone }}
                        </span>
                    @endif
                    <span class="flex items-center gap-1.5 text-slate-400">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                        </svg>
                        Bergabung {{ $user->created_at->translatedFormat('d M Y') }}
                    </span>
                </div>
            </div>

            {{-- Face badge --}}
            <div class="shrink-0">
                @if ($user->face_photo && file_exists($user->face_photo))
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                        Wajah Terdaftar
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-600">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                        Belum Scan Wajah
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Stats strip --}}
    <div class="grid grid-cols-4 divide-x divide-slate-100 border-t border-slate-100">
        <div class="px-6 py-4">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Check-in Bulan Ini</p>
            <p class="text-2xl font-bold text-indigo-700">{{ $monthlyCheckIns }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">{{ now()->translatedFormat('F Y') }}</p>
        </div>
        <div class="px-6 py-4">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Total Kehadiran</p>
            <p class="text-2xl font-bold text-slate-800">{{ $totalCheckIns }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Sejak bergabung</p>
        </div>
        <div class="px-6 py-4">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Rata-rata Masuk</p>
            <p class="text-2xl font-bold text-slate-800">{{ $avgCheckInTime ?? '—' }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Jam check-in rata-rata</p>
        </div>
        <div class="px-6 py-4">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Total Jam Kerja</p>
            <p class="text-2xl font-bold text-emerald-700">{{ $totalWorkingHours ?? '—' }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Akumulasi sejak bergabung</p>
        </div>
    </div>
</div>

{{-- ══ Body: 3-col grid ══ --}}
<div class="grid grid-cols-3 gap-5 mb-6">

    {{-- ── Kolom kiri (col 1) ── --}}
    <div class="space-y-5">

        {{-- Edit Info Karyawan --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 border-b border-slate-100 px-5 py-3.5">
                <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                </svg>
                <p class="text-xs font-semibold text-slate-700">Edit Info Karyawan</p>
            </div>
            <form method="POST" action="{{ route('admin.employees.update', $user) }}" class="p-5 space-y-4">
                @csrf @method('PATCH')
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-500">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-500">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-500">Jenis Karyawan</label>
                    @php
                        $selectedTypeId    = old('employee_type_id', $user->employee_type_id);
                        $selectedTypeLabel = $employeeTypes->firstWhere('id', $selectedTypeId)?->name
                            ? $employeeTypes->firstWhere('id', $selectedTypeId)->name . ' (' . $employeeTypes->firstWhere('id', $selectedTypeId)->salaryTypeLabel() . ')'
                            : '— Belum ditentukan —';
                    @endphp
                    <div class="relative">
                        <button type="button" id="empTypeTrigger"
                                class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 hover:border-indigo-300 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition">
                            <span id="empTypeLabel">{{ $selectedTypeLabel }}</span>
                            <svg id="empTypeChevron" class="size-4 text-slate-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <input type="hidden" name="employee_type_id" id="empTypeInput" value="{{ $selectedTypeId }}">
                        <div id="empTypePanel"
                             class="absolute z-20 mt-1.5 hidden w-full rounded-xl border border-slate-200 bg-white py-1.5 shadow-lg">
                            <button type="button"
                                    class="emp-type-option flex w-full items-center px-3 py-2 text-sm text-slate-500 hover:bg-slate-50 transition"
                                    data-value="" data-label="— Belum ditentukan —">
                                — Belum ditentukan —
                            </button>
                            @foreach ($employeeTypes as $empType)
                                <button type="button"
                                        class="emp-type-option flex w-full items-center justify-between px-3 py-2 text-sm transition
                                               {{ $selectedTypeId == $empType->id ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-700 hover:bg-slate-50' }}"
                                        data-value="{{ $empType->id }}"
                                        data-label="{{ $empType->name }} ({{ $empType->salaryTypeLabel() }})">
                                    <span>{{ $empType->name }}</span>
                                    <span class="text-xs {{ $empType->isFixed() ? 'text-emerald-600' : 'text-amber-600' }}">
                                        {{ $empType->salaryTypeLabel() }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @if ($employeeTypes->isEmpty())
                        <p class="mt-1 text-xs text-amber-600">Belum ada jenis karyawan — <a href="{{ route('admin.settings.index', ['tab' => 'jenis-karyawan']) }}" class="underline">tambah di Pengaturan</a>.</p>
                    @endif
                </div>
                @if ($user->jabatan)
                    <p class="text-xs text-slate-400">Jabatan: <span class="font-semibold text-indigo-600">{{ $user->jabatan }}</span> — ubah dari <a href="{{ route('admin.jabatan.index') }}" class="underline hover:text-indigo-700">Manajemen Jabatan</a>.</p>
                @else
                    <p class="text-xs text-slate-400">Belum ada jabatan — assign dari <a href="{{ route('admin.jabatan.index') }}" class="underline hover:text-indigo-700">Manajemen Jabatan</a>.</p>
                @endif
                <div class="flex justify-end pt-1">
                    <button type="submit"
                            class="rounded-xl bg-indigo-600 px-5 py-2 text-xs font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Foto wajah --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 border-b border-slate-100 px-5 py-3.5">
                <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                </svg>
                <p class="text-xs font-semibold text-slate-700">Foto Wajah Referensi</p>
            </div>
            @if ($user->face_photo && file_exists($user->face_photo))
                <div class="p-3">
                    <img src="{{ route('admin.photos.face', $user) }}"
                         alt="Wajah {{ $user->name }}"
                         class="w-full rounded-xl object-cover cursor-zoom-in hover:opacity-90 transition shadow-sm"
                         style="aspect-ratio:1/1; object-fit:cover;"
                         onclick="openLightbox(this.src)">
                    <div class="mt-2.5 flex items-center justify-center gap-1.5 rounded-lg bg-emerald-50 py-1.5">
                        <svg class="size-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        <span class="text-[10px] font-semibold text-emerald-700">Referensi aktif</span>
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center gap-3 py-10 px-4 text-center">
                    <div class="flex size-12 items-center justify-center rounded-2xl bg-amber-50 border border-amber-200">
                        <svg class="size-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-amber-700">Belum ada foto</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Karyawan belum scan wajah</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Permintaan ganti foto wajah --}}
        @if ($faceRequests->isNotEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                <div class="flex items-center gap-2">
                    <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H15m0-3l-3-3m0 0l-3 3m3-3V15"/>
                    </svg>
                    <p class="text-xs font-semibold text-slate-700">Permintaan Ganti Foto</p>
                </div>
                @php $pendingFace = $faceRequests->where('status', 'pending')->count(); @endphp
                @if ($pendingFace > 0)
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[10px] font-semibold text-amber-700">
                        <span class="size-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                        {{ $pendingFace }} pending
                    </span>
                @endif
            </div>
            <div class="divide-y divide-slate-50">
                @foreach ($faceRequests->take(3) as $fr)
                <div class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        @if ($fr->isPending() && file_exists($fr->photo_path))
                            <img src="{{ route('admin.photos.face-request', $fr) }}"
                                 alt="Foto baru"
                                 class="size-12 rounded-xl object-cover border-2 border-indigo-200 cursor-zoom-in hover:opacity-80 transition shrink-0"
                                 onclick="openLightbox(this.src)">
                        @else
                            <div class="size-12 rounded-xl bg-slate-100 flex items-center justify-center shrink-0">
                                <svg class="size-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] text-slate-400">{{ $fr->created_at->translatedFormat('d M Y, H:i') }}</p>
                            @if ($fr->status === 'pending')
                                <div class="flex gap-1.5 mt-1.5">
                                    <form method="POST" action="{{ route('admin.face-requests.approve', $fr) }}"
                                          data-confirm
                                          data-confirm-title="Setujui Foto Wajah"
                                          data-confirm-message="Foto wajah baru akan diaktifkan dan digunakan untuk verifikasi absensi."
                                          data-confirm-type="info"
                                          data-confirm-ok="Ya, Setujui">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg bg-emerald-500 px-2.5 py-1 text-[10px] font-semibold text-white hover:bg-emerald-600 transition">
                                            Setujui
                                        </button>
                                    </form>
                                    <button type="button"
                                            onclick="openFaceRejectModal({{ $fr->id }})"
                                            class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-[10px] font-semibold text-rose-600 hover:bg-rose-100 transition">
                                        Tolak
                                    </button>
                                </div>
                            @elseif ($fr->status === 'approved')
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 mt-1">
                                    <span class="size-1.5 rounded-full bg-emerald-500"></span>Disetujui
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2 py-0.5 text-[10px] font-semibold text-rose-600 mt-1">
                                    <span class="size-1.5 rounded-full bg-rose-500"></span>Ditolak
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Kuota cuti --}}
        @php
            $used     = $leaveQuota->quota_days - $leaveQuota->remaining_days;
            $pct      = $leaveQuota->quota_days > 0 ? round($used / $leaveQuota->quota_days * 100) : 0;
            $barColor = $pct >= 80 ? 'bg-rose-400' : ($pct >= 50 ? 'bg-amber-400' : 'bg-emerald-500');
        @endphp
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                <div class="flex items-center gap-2">
                    <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                    </svg>
                    <p class="text-xs font-semibold text-slate-700">Kuota Cuti {{ now()->year }}</p>
                </div>
                <span class="text-xs font-bold text-slate-500">{{ $leaveQuota->quota_days }} hari</span>
            </div>
            <div class="p-4 space-y-3">
                <div class="grid grid-cols-3 gap-2">
                    <div class="rounded-xl bg-slate-50 px-3 py-2.5 text-center">
                        <p class="text-lg font-bold text-slate-800">{{ $leaveQuota->quota_days }}</p>
                        <p class="text-[9px] text-slate-400 mt-0.5">Total</p>
                    </div>
                    <div class="rounded-xl bg-rose-50 px-3 py-2.5 text-center">
                        <p class="text-lg font-bold text-rose-600">{{ $used }}</p>
                        <p class="text-[9px] text-rose-400 mt-0.5">Terpakai</p>
                    </div>
                    <div class="rounded-xl bg-emerald-50 px-3 py-2.5 text-center">
                        <p class="text-lg font-bold text-emerald-700">{{ $leaveQuota->remaining_days }}</p>
                        <p class="text-[9px] text-emerald-500 mt-0.5">Sisa</p>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-[10px] text-slate-400 mb-1">
                        <span>Penggunaan</span>
                        <span class="font-semibold">{{ $pct }}%</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $barColor }} transition-all" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.employees.quota.update', $user) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="year" value="{{ now()->year }}">
                    <div class="flex gap-2">
                        <input type="number" name="quota_days" value="{{ $leaveQuota->quota_days }}"
                               min="0" max="365"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-medium text-slate-700 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition">
                        <button type="submit"
                                class="shrink-0 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700 transition">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>{{-- /kolom kiri --}}

    {{-- ── Kolom kanan: riwayat absensi (col-span-2) ── --}}
    <div class="col-span-2">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden flex flex-col h-full">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5 shrink-0">
                <div class="flex items-center gap-2">
                    <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                    </svg>
                    <p class="text-xs font-semibold text-slate-700">Riwayat Absensi</p>
                </div>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-500">
                    {{ $attendances->total() }} record
                </span>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-center">Waktu</th>
                            <th class="px-4 py-3 text-center">Tipe</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Foto</th>
                            <th class="px-4 py-3 text-center">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($attendances as $record)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3">
                                <p class="text-xs font-semibold text-slate-700">{{ $record->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-[10px] text-slate-400">{{ $record->created_at->translatedFormat('l') }}</p>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="font-mono text-sm font-bold text-slate-800">{{ $record->created_at->format('H:i') }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($record->type === 'check_in')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                        <span class="size-1.5 rounded-full bg-emerald-500"></span>Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-50 border border-violet-200 px-2.5 py-1 text-[11px] font-semibold text-violet-700">
                                        <span class="size-1.5 rounded-full bg-violet-400"></span>Pulang
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($record->type === 'check_in')
                                    @if ($record->is_late)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2.5 py-1 text-[11px] font-semibold text-rose-600"
                                              title="Terlambat {{ $record->late_minutes }} menit">
                                            <span class="size-1.5 rounded-full bg-rose-400 animate-pulse"></span>
                                            Telat {{ $record->late_minutes }}m
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                            <span class="size-1.5 rounded-full bg-emerald-500"></span>Tepat Waktu
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-200 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($record->photo)
                                    <img src="{{ route('admin.photos.attendance', $record) }}"
                                         alt="Selfie"
                                         class="size-9 rounded-lg object-cover mx-auto cursor-zoom-in hover:scale-110 transition-transform shadow-sm ring-1 ring-slate-200"
                                         onclick="openLightbox(this.src)"
                                         loading="lazy">
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <span title="{{ $record->is_face_verified ? 'Wajah terverifikasi' : 'Wajah tidak terverifikasi' }}"
                                          class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold
                                                 {{ $record->is_face_verified ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-500' }}">
                                        <svg class="size-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            @if ($record->is_face_verified)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            @endif
                                        </svg>
                                        Muka
                                    </span>
                                    <span title="{{ $record->is_location_verified ? 'Lokasi terverifikasi' : 'Lokasi tidak terverifikasi' }}"
                                          class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold
                                                 {{ $record->is_location_verified ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-500' }}">
                                        <svg class="size-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            @if ($record->is_location_verified)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            @endif
                                        </svg>
                                        GPS
                                    </span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-100">
                                        <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-400">Belum ada riwayat absensi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($attendances->hasPages())
                <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3 shrink-0">
                    <p class="text-xs text-slate-400">
                        Menampilkan <span class="font-semibold text-slate-600">{{ $attendances->firstItem() }}–{{ $attendances->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-600">{{ $attendances->total() }}</span> record
                    </p>
                    <div>{{ $attendances->links() }}</div>
                </div>
            @endif
        </div>
    </div>

</div>{{-- /grid --}}

{{-- ══ Riwayat Pengajuan (full width) ══ --}}
<div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
        <div class="flex items-center gap-2">
            <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
            </svg>
            <p class="text-xs font-semibold text-slate-700">Riwayat Pengajuan</p>
        </div>
        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-500">
            {{ $employeeRequests->total() }} record
        </span>
    </div>

    <table class="min-w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50/60 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                <th class="px-5 py-3 text-center">Tipe</th>
                <th class="px-5 py-3 text-left">Tanggal</th>
                <th class="px-5 py-3 text-left">Alasan</th>
                <th class="px-5 py-3 text-center">Foto Lembur</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse ($employeeRequests as $req)
            @php
                $typeStyle = match($req->type) {
                    'cuti'   => 'bg-blue-50 text-blue-700 border-blue-200',
                    'izin'   => 'bg-violet-50 text-violet-700 border-violet-200',
                    'sakit'  => 'bg-rose-50 text-rose-600 border-rose-200',
                    'lembur' => 'bg-amber-50 text-amber-700 border-amber-200',
                    default  => 'bg-slate-50 text-slate-600 border-slate-200',
                };
                $typeLabel = ['cuti' => 'Cuti', 'izin' => 'Izin', 'sakit' => 'Sakit', 'lembur' => 'Lembur'][$req->type] ?? $req->type;
            @endphp
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="px-5 py-3.5 text-center">
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $typeStyle }}">
                        {{ $typeLabel }}
                    </span>
                </td>
                <td class="px-5 py-3.5">
                    <p class="text-xs font-medium text-slate-700">
                        {{ $req->start_date->translatedFormat('d M Y') }}
                        @if ($req->end_date && $req->end_date->ne($req->start_date))
                            — {{ $req->end_date->translatedFormat('d M Y') }}
                        @endif
                    </p>
                    @if ($req->start_time)
                        <p class="text-[10px] text-slate-400 font-mono mt-0.5">
                            {{ $req->start_time }} – {{ $req->actual_end_time ?? $req->end_time ?? '?' }}
                        </p>
                    @endif
                </td>
                <td class="px-5 py-3.5 max-w-xs">
                    <p class="text-xs text-slate-600 line-clamp-2">{{ $req->reason }}</p>
                </td>

                {{-- Foto verifikasi lembur --}}
                <td class="px-5 py-3.5">
                    @if ($req->type === 'lembur')
                        <div class="flex items-center justify-center gap-2">
                            <div class="relative">
                                @if ($req->start_photo)
                                    @php $startSrc = str_starts_with($req->start_photo, 'data:') ? $req->start_photo : 'data:image/jpeg;base64,'.$req->start_photo; @endphp
                                    <img src="{{ $startSrc }}" alt="Mulai"
                                         class="size-10 rounded-lg object-cover cursor-zoom-in hover:scale-110 transition-transform shadow-sm ring-1 ring-slate-200"
                                         onclick="openLightbox(this.src)" loading="lazy">
                                    <span class="absolute -bottom-1 -right-1 flex size-4 items-center justify-center rounded-full border-2 border-white shadow
                                                 {{ $req->is_start_face_verified ? 'bg-emerald-500' : 'bg-rose-400' }}"
                                          title="{{ $req->is_start_face_verified ? 'Terverifikasi' : 'Tidak cocok' }}">
                                        <svg class="size-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                            @if ($req->is_start_face_verified)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            @endif
                                        </svg>
                                    </span>
                                @else
                                    <div class="size-10 rounded-lg bg-slate-100 flex items-center justify-center">
                                        <span class="text-[9px] text-slate-300">—</span>
                                    </div>
                                @endif
                                <p class="text-[9px] text-slate-400 text-center mt-1">Mulai</p>
                            </div>

                            <svg class="size-3 text-slate-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>

                            <div class="relative">
                                @if ($req->end_photo)
                                    @php $endSrc = str_starts_with($req->end_photo, 'data:') ? $req->end_photo : 'data:image/jpeg;base64,'.$req->end_photo; @endphp
                                    <img src="{{ $endSrc }}" alt="Selesai"
                                         class="size-10 rounded-lg object-cover cursor-zoom-in hover:scale-110 transition-transform shadow-sm ring-1 ring-slate-200"
                                         onclick="openLightbox(this.src)" loading="lazy">
                                    <span class="absolute -bottom-1 -right-1 flex size-4 items-center justify-center rounded-full border-2 border-white shadow
                                                 {{ $req->is_end_face_verified ? 'bg-emerald-500' : 'bg-rose-400' }}"
                                          title="{{ $req->is_end_face_verified ? 'Terverifikasi' : 'Tidak cocok' }}">
                                        <svg class="size-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                            @if ($req->is_end_face_verified)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            @endif
                                        </svg>
                                    </span>
                                @else
                                    <div class="size-10 rounded-lg bg-slate-100 border border-dashed border-slate-200 flex items-center justify-center">
                                        <span class="text-[9px] text-slate-300">—</span>
                                    </div>
                                @endif
                                <p class="text-[9px] text-slate-400 text-center mt-1">Selesai</p>
                            </div>
                        </div>
                    @else
                        <p class="text-center text-slate-200 text-xs">—</p>
                    @endif
                </td>

                <td class="px-5 py-3.5 text-center">
                    @if ($req->status === 'pending')
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                            <span class="size-1.5 rounded-full bg-amber-400 animate-pulse"></span>Pending
                        </span>
                    @elseif ($req->status === 'approved')
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>Disetujui
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-xs font-semibold text-rose-600">
                            <span class="size-1.5 rounded-full bg-rose-400"></span>Ditolak
                        </span>
                    @endif
                </td>
                <td class="px-5 py-3.5 text-center">
                    <a href="{{ route('admin.requests.show', $req) }}"
                       class="inline-flex items-center gap-1 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition">
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-12 text-center">
                    <p class="text-sm font-medium text-slate-400">Belum ada pengajuan</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($employeeRequests->hasPages())
        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3">
            <p class="text-xs text-slate-400">
                Menampilkan <span class="font-semibold text-slate-600">{{ $employeeRequests->firstItem() }}–{{ $employeeRequests->lastItem() }}</span>
                dari <span class="font-semibold text-slate-600">{{ $employeeRequests->total() }}</span> pengajuan
            </p>
            <div>{{ $employeeRequests->links() }}</div>
        </div>
    @endif
</div>

{{-- Face reject modal --}}
<div id="faceRejectModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl mx-4 overflow-hidden">
        <div class="h-1 bg-rose-500"></div>
        <div class="p-6">
            <h3 class="text-base font-bold text-slate-900 mb-1">Tolak Permintaan</h3>
            <p class="text-sm text-slate-500 mb-4">Opsional: berikan alasan penolakan untuk karyawan.</p>
            <form id="faceRejectForm" method="POST">
                @csrf @method('PATCH')
                <textarea name="rejection_reason" rows="3"
                          placeholder="Contoh: Foto tidak jelas, wajah tidak terlihat penuh..."
                          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100 resize-none transition"></textarea>
                <div class="mt-4 flex gap-2">
                    <button type="button" onclick="closeFaceRejectModal()"
                            class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-600 transition shadow-sm">
                        Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox"
     class="fixed inset-0 z-[200] flex items-center justify-center bg-black/80 backdrop-blur-sm hidden"
     onclick="closeLightbox()">
    <div class="relative max-w-md w-full mx-4" onclick="event.stopPropagation()">
        <img id="lightboxImg" src="" alt=""
             class="w-full rounded-2xl shadow-2xl object-contain max-h-[80vh]">
        <button onclick="closeLightbox()"
                class="absolute -top-3 -right-3 flex size-8 items-center justify-center rounded-full bg-white shadow-lg text-slate-600 hover:text-slate-900 transition">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>

<script>
function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.getElementById('lightboxImg').src = '';
    document.body.style.overflow = '';
}
function openFaceRejectModal(id) {
    document.getElementById('faceRejectForm').action = '/admin/face-requests/' + id + '/reject';
    const m = document.getElementById('faceRejectModal');
    m.classList.remove('hidden');
    m.classList.add('flex');
}
function closeFaceRejectModal() {
    const m = document.getElementById('faceRejectModal');
    m.classList.add('hidden');
    m.classList.remove('flex');
}
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeLightbox(); closeFaceRejectModal(); }
});
</script>

@push('scripts')
<script>
(function () {
    initDropdown({
        triggerId:   'empTypeTrigger',
        panelId:     'empTypePanel',
        chevronId:   'empTypeChevron',
        labelId:     'empTypeLabel',
        inputId:     'empTypeInput',
        optionClass: 'emp-type-option',
    });
}());
</script>
@endpush

@endsection
