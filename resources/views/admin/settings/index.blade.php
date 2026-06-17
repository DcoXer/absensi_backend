@extends('admin.layouts.app')

@section('title', 'Pengaturan')
@section('heading', 'Pengaturan')

@section('content')

{{-- Anchor Tab Nav (non-sticky, underline style) --}}
<div class="-mx-6 px-6 bg-white border-b border-slate-200 mb-8">
    <div class="flex items-center gap-1" id="settingsTabNav">
        <a href="#jam-kerja"
           class="settings-tab px-4 py-3 text-sm font-medium text-slate-500 border-b-2 border-transparent hover:text-slate-700 hover:border-slate-300 transition"
           data-section="jam-kerja">
            Jam Kerja
        </a>
        <a href="#jenis-karyawan"
           class="settings-tab px-4 py-3 text-sm font-medium text-slate-500 border-b-2 border-transparent hover:text-slate-700 hover:border-slate-300 transition"
           data-section="jenis-karyawan">
            Jenis Karyawan
        </a>
        <a href="#lokasi-kantor"
           class="settings-tab px-4 py-3 text-sm font-medium text-slate-500 border-b-2 border-transparent hover:text-slate-700 hover:border-slate-300 transition"
           data-section="lokasi-kantor">
            Lokasi Kantor
        </a>
    </div>
</div>

<div class="max-w-4xl space-y-12">

    {{-- ── Jam Kerja ── --}}
    <section id="jam-kerja" class="mb-12">
        {{-- Section Header --}}
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="size-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Jam Kerja</h2>
                    <p class="text-sm text-slate-500">Jam masuk dan jam pulang resmi karyawan</p>
                </div>
            </div>
        </div>

        {{-- Section Content Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <form method="POST" action="{{ route('admin.settings.work-schedule.save') }}">
                @csrf
                <div class="p-5 space-y-5">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-2">Jam Masuk</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                    <svg class="size-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <input type="time" name="work_start_time" id="workStart"
                                       value="{{ old('work_start_time', substr($settings->work_start_time, 0, 5)) }}"
                                       required
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm font-bold text-slate-800
                                              focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                            </div>
                            @error('work_start_time')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-2">Jam Pulang</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                    <svg class="size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <input type="time" name="work_end_time" id="workEnd"
                                       value="{{ old('work_end_time', substr($settings->work_end_time, 0, 5)) }}"
                                       required
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm font-bold text-slate-800
                                              focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                            </div>
                            @error('work_end_time')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Visual timeline --}}
                    <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-slate-500">Timeline Hari Kerja</span>
                            <span id="durationLabel" class="text-xs font-bold text-indigo-600">— jam</span>
                        </div>

                        {{-- 24-hour bar --}}
                        <div class="relative h-8">
                            {{-- Background track --}}
                            <div class="absolute inset-0 rounded-lg bg-slate-200 overflow-hidden">
                                {{-- Work block --}}
                                <div id="workBlock"
                                     class="absolute top-0 h-full rounded-lg bg-indigo-500 transition-all duration-300 flex items-center justify-center overflow-hidden"
                                     style="left:0%;width:0%">
                                    <span id="workBlockLabel" class="text-[10px] font-bold text-white whitespace-nowrap px-2 hidden"></span>
                                </div>
                            </div>
                            {{-- Hour markers --}}
                            @foreach([0, 6, 12, 18, 24] as $h)
                            <div class="absolute top-0 h-full w-px bg-slate-300/50" style="left: {{ ($h/24)*100 }}%"></div>
                            @endforeach
                        </div>

                        <div class="flex justify-between mt-1.5 text-[10px] text-slate-400 font-medium">
                            <span>00:00</span>
                            <span>06:00</span>
                            <span>12:00</span>
                            <span>18:00</span>
                            <span>24:00</span>
                        </div>

                        {{-- Info row --}}
                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-200">
                            <div class="flex items-center gap-4 text-xs text-slate-500">
                                <span>Masuk: <strong id="startLabel" class="text-slate-700">{{ substr($settings->work_start_time, 0, 5) }}</strong></span>
                                <span>Pulang: <strong id="endLabel" class="text-slate-700">{{ substr($settings->work_end_time, 0, 5) }}</strong></span>
                            </div>
                            <span class="text-xs text-orange-500 font-semibold" id="overtimeNote">Lembur setelah jam pulang</span>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-sm">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                            Simpan
                        </button>
                    </div>

                </div>
            </form>

            {{-- Info: digunakan di mana saja --}}
            <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-4 space-y-3">
                <p class="text-xs font-bold text-slate-600 flex items-center gap-2">
                    <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                    </svg>
                    Jam kerja ini digunakan untuk:
                </p>
                <div class="space-y-2">
                    <div class="flex items-start gap-2.5 text-xs text-slate-500">
                        <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-[10px] font-bold text-indigo-600">1</span>
                        <p>Menghitung <strong class="text-slate-700">jam lembur</strong> — check-out setelah jam pulang dihitung sebagai lembur</p>
                    </div>
                    <div class="flex items-start gap-2.5 text-xs text-slate-500">
                        <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-[10px] font-bold text-indigo-600">2</span>
                        <p>Ditampilkan di <strong class="text-slate-700">slip gaji</strong> sebagai referensi jam kerja normal</p>
                    </div>
                    <div class="flex items-start gap-2.5 text-xs text-slate-500">
                        <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-[10px] font-bold text-indigo-600">3</span>
                        <p>Ditampilkan di <strong class="text-slate-700">pengaturan gaji</strong> sebagai konteks perhitungan tarif</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── Jenis Karyawan ── --}}
    <section id="jenis-karyawan" class="mb-12">
        {{-- Section Header --}}
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="size-10 rounded-xl bg-violet-100 flex items-center justify-center text-violet-600 shrink-0">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Jenis Karyawan</h2>
                    <p class="text-sm text-slate-500">Kelola jenis karyawan dan sistem perhitungan gajinya</p>
                </div>
            </div>
            <button type="button" id="btnTambahType"
                    class="flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500 transition shadow-sm">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Jenis
            </button>
        </div>

        {{-- Section Content Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-5 py-3 text-left">Nama Jenis</th>
                        <th class="px-5 py-3 text-left">Sistem Gaji</th>
                        <th class="px-5 py-3 text-left">Nominal</th>
                        <th class="px-5 py-3 text-center">Karyawan</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employeeTypes as $type)
                    <tr class="border-b border-slate-50 hover:bg-slate-50/60 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex size-9 shrink-0 items-center justify-center rounded-xl {{ $type->isFixed() ? 'bg-emerald-50' : 'bg-amber-50' }}">
                                    @if ($type->isFixed())
                                        <svg class="size-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    @else
                                        <svg class="size-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/>
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $type->name }}</p>
                                    @if ($type->description)
                                        <p class="text-xs text-slate-400 mt-0.5">{{ Str::limit($type->description, 60) }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                                {{ $type->isFixed() ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-amber-50 border border-amber-200 text-amber-700' }}">
                                {{ $type->salaryTypeLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-700">Rp {{ number_format($type->salary_amount, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-400">{{ $type->isFixed() ? 'per bulan' : 'per hari hadir' }}</p>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex items-center justify-center size-7 rounded-full bg-slate-100 text-xs font-bold text-slate-600">
                                {{ $type->users_count }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        class="btn-edit-type flex items-center gap-1.5 rounded-lg border border-violet-200 bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-600 hover:bg-violet-100 transition"
                                        data-id="{{ $type->id }}"
                                        data-name="{{ $type->name }}"
                                        data-salary-type="{{ $type->salary_type }}"
                                        data-salary-amount="{{ $type->salary_amount }}"
                                        data-description="{{ $type->description }}">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                                    </svg>
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.employee-types.destroy', $type) }}"
                                      class="type-delete-form" data-name="{{ $type->name }}">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-500 hover:text-white hover:border-rose-500 transition">
                                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-14 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-100">
                                    <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-500">Belum ada jenis karyawan</p>
                                <p class="text-xs text-slate-400">Klik "Tambah Jenis" untuk menambahkan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ── Lokasi Kantor ── --}}
    <section id="lokasi-kantor" class="mb-12">
        {{-- Section Header --}}
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="size-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Lokasi Kantor</h2>
                    <p class="text-sm text-slate-500">Kelola titik lokasi dan radius absensi karyawan</p>
                </div>
            </div>
            <button type="button" id="btnTambah"
                    class="flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-sm">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Lokasi
            </button>
        </div>

        {{-- Section Content Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            {{-- Stats strip --}}
            <div class="grid grid-cols-3 divide-x divide-slate-100 border-b border-slate-100">
                <div class="px-5 py-3 flex items-center gap-2.5">
                    <div class="flex size-7 items-center justify-center rounded-lg bg-slate-100">
                        <svg class="size-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">{{ $locations->count() }}</p>
                        <p class="text-[10px] text-slate-400">Total Lokasi</p>
                    </div>
                </div>
                <div class="px-5 py-3 flex items-center gap-2.5">
                    <span class="size-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <div>
                        <p class="text-sm font-bold text-emerald-600">{{ $locations->where('is_active', true)->count() }}</p>
                        <p class="text-[10px] text-slate-400">Aktif</p>
                    </div>
                </div>
                <div class="px-5 py-3 flex items-center gap-2.5">
                    <span class="size-2.5 rounded-full bg-slate-400 shrink-0"></span>
                    <div>
                        <p class="text-sm font-bold text-slate-500">{{ $locations->where('is_active', false)->count() }}</p>
                        <p class="text-[10px] text-slate-400">Nonaktif</p>
                    </div>
                </div>
            </div>

            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-5 py-3 text-left">Nama Lokasi</th>
                        <th class="px-5 py-3 text-left">Koordinat</th>
                        <th class="px-5 py-3 text-left">Radius</th>
                        <th class="px-5 py-3 text-center">Total Absensi</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($locations as $loc)
                    <tr class="border-b border-slate-50 hover:bg-slate-50/60 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-indigo-50">
                                    <svg class="size-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                    </svg>
                                </div>
                                <p class="font-semibold text-slate-800">{{ $loc->name }}</p>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-mono text-xs text-slate-600">{{ $loc->latitude }}, {{ $loc->longitude }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                {{ number_format($loc->radius_meters) }} m
                            </span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="text-sm font-semibold text-slate-700">{{ number_format($loc->attendances_count) }}</span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if ($loc->is_active)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-500">
                                    <span class="size-1.5 rounded-full bg-slate-400"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        class="btn-edit flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-100 transition"
                                        data-id="{{ $loc->id }}"
                                        data-name="{{ $loc->name }}"
                                        data-latitude="{{ $loc->latitude }}"
                                        data-longitude="{{ $loc->longitude }}"
                                        data-radius="{{ $loc->radius_meters }}"
                                        data-active="{{ $loc->is_active ? '1' : '0' }}">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                                    </svg>
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.office-locations.destroy', $loc) }}"
                                      class="loc-delete-form" data-name="{{ $loc->name }}">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-500 hover:text-white hover:border-rose-500 transition">
                                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-14 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-100">
                                    <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-500">Belum ada lokasi kantor</p>
                                <p class="text-xs text-slate-400">Klik "Tambah Lokasi" untuk menambahkan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

{{-- ── Employee Type Form Modal ── --}}
<div id="typeFormModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div id="typeFormBackdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div id="typeFormCard"
         class="relative w-full max-w-md scale-95 rounded-2xl bg-white shadow-2xl transition-transform duration-200 overflow-hidden">
        <div class="h-1 bg-violet-500 rounded-t-2xl"></div>
        <div class="px-6 pt-5 pb-2 flex items-center justify-between">
            <div>
                <h3 id="typeFormTitle" class="text-base font-bold text-slate-800"></h3>
                <p id="typeFormSubtitle" class="text-xs text-slate-400 mt-0.5"></p>
            </div>
            <button type="button" id="typeFormClose"
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form id="typeForm" method="POST" class="px-6 pb-6 pt-4 space-y-4">
            @csrf
            <span id="typeMethodField"></span>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Jenis</label>
                <input type="text" name="name" id="typeFieldName" required
                       placeholder="cth. Karyawan Harian, Karyawan Tetap"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                              focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sistem Gaji</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="salary-type-option flex cursor-pointer items-start gap-3 rounded-xl border-2 border-slate-200 p-3 transition has-[:checked]:border-amber-400 has-[:checked]:bg-amber-50">
                        <input type="radio" name="salary_type" value="daily" class="mt-0.5 accent-amber-500" required>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Harian</p>
                            <p class="text-xs text-slate-400 mt-0.5">Gaji × hari hadir. Tidak masuk = tidak digaji.</p>
                        </div>
                    </label>
                    <label class="salary-type-option flex cursor-pointer items-start gap-3 rounded-xl border-2 border-slate-200 p-3 transition has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50">
                        <input type="radio" name="salary_type" value="fixed" class="mt-0.5 accent-emerald-500">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Gaji Tetap</p>
                            <p class="text-xs text-slate-400 mt-0.5">Nominal tetap per bulan, absensi tidak mempengaruhi.</p>
                        </div>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5" id="typeAmountLabel">Nominal</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">Rp</span>
                    <input type="number" name="salary_amount" id="typeFieldAmount" required min="0" step="1000"
                           placeholder="150000"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-800 placeholder-slate-400
                                  focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition">
                </div>
                <p id="typeAmountHint" class="mt-1 text-xs text-slate-400"></p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                <textarea name="description" id="typeFieldDescription" rows="2"
                          placeholder="Keterangan tambahan tentang jenis karyawan ini..."
                          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                                 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition resize-none"></textarea>
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" id="typeFormCancelBtn"
                        class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-violet-500 transition shadow-sm">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── Employee Type Delete Confirm Modal ── --}}
<div id="typeDeleteModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div id="typeDeleteBackdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div id="typeDeleteCard"
         class="relative w-full max-w-sm scale-95 rounded-2xl bg-white shadow-2xl transition-transform duration-200">
        <div class="h-1 bg-rose-500 rounded-t-2xl"></div>
        <div class="p-6">
            <div class="flex justify-center mb-4">
                <div class="flex size-14 items-center justify-center rounded-2xl bg-rose-100">
                    <svg class="size-7 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-center text-base font-bold text-slate-800">Hapus Jenis Karyawan</h3>
            <p class="mt-1.5 text-center text-sm text-slate-500">Jenis ini akan dihapus. Karyawan yang menggunakan jenis ini tidak akan terpengaruh (field dikosongkan).</p>
            <div class="mt-3 flex justify-center">
                <span id="typeDeleteName" class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700"></span>
            </div>
            <div class="mt-5 flex gap-2">
                <button id="typeDeleteCancelBtn" type="button"
                        class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button id="typeDeleteConfirmBtn" type="button"
                        class="flex-1 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-600 transition shadow-sm">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ── Location Form Modal ── --}}
<div id="locFormModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div id="locFormBackdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div id="locFormCard"
         class="relative w-full max-w-md scale-95 rounded-2xl bg-white shadow-2xl transition-transform duration-200 overflow-hidden">
        <div class="h-1 bg-indigo-500 rounded-t-2xl"></div>
        <div class="px-6 pt-5 pb-2 flex items-center justify-between">
            <div>
                <h3 id="locFormTitle" class="text-base font-bold text-slate-800"></h3>
                <p id="locFormSubtitle" class="text-xs text-slate-400 mt-0.5"></p>
            </div>
            <button type="button" id="locFormClose"
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form id="locForm" method="POST" class="px-6 pb-6 pt-4 space-y-4">
            @csrf
            <span id="locMethodField"></span>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lokasi</label>
                <input type="text" name="name" id="locFieldName" required
                       placeholder="cth. Kantor Pusat Jakarta"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                              focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Latitude</label>
                    <input type="number" name="latitude" id="locFieldLatitude" required step="any"
                           placeholder="-6.2088"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                                  focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Longitude</label>
                    <input type="number" name="longitude" id="locFieldLongitude" required step="any"
                           placeholder="106.8456"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                                  focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Radius <span id="locRadiusDisplay" class="font-normal text-indigo-600"></span>
                </label>
                <input type="range" name="radius_meters" id="locFieldRadius"
                       min="50" max="5000" step="50" value="100"
                       class="w-full accent-indigo-600"
                       oninput="document.getElementById('locRadiusDisplay').textContent = '— ' + this.value + ' meter'">
                <div class="flex justify-between text-[10px] text-slate-400 mt-1">
                    <span>50 m</span><span>5.000 m</span>
                </div>
            </div>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5">
                <label class="relative inline-flex cursor-pointer items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="locFieldActive" value="1" class="sr-only peer" checked>
                    <div class="relative h-5 w-9 rounded-full bg-slate-300 peer-checked:bg-indigo-500 transition-colors after:absolute after:left-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:translate-x-4"></div>
                    <span class="text-sm font-medium text-slate-700">Lokasi Aktif</span>
                </label>
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" id="locFormCancelBtn"
                        class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-sm">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── Location Delete Confirm Modal ── --}}
<div id="locDeleteModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div id="locDeleteBackdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div id="locDeleteCard"
         class="relative w-full max-w-sm scale-95 rounded-2xl bg-white shadow-2xl transition-transform duration-200">
        <div class="h-1 bg-rose-500 rounded-t-2xl"></div>
        <div class="p-6">
            <div class="flex justify-center mb-4">
                <div class="flex size-14 items-center justify-center rounded-2xl bg-rose-100">
                    <svg class="size-7 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-center text-base font-bold text-slate-800">Hapus Lokasi</h3>
            <p class="mt-1.5 text-center text-sm text-slate-500">Tindakan ini tidak bisa dibatalkan. Semua riwayat absensi terkait akan terputus.</p>
            <div class="mt-3 flex justify-center">
                <span id="locDeleteName" class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700"></span>
            </div>
            <div class="mt-5 flex gap-2">
                <button id="locDeleteCancelBtn" type="button"
                        class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button id="locDeleteConfirmBtn" type="button"
                        class="flex-1 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-600 transition shadow-sm">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    // ── Work schedule timeline ──────────────────────────────────────
    const startEl    = document.getElementById('workStart');
    const endEl      = document.getElementById('workEnd');
    const workBlock  = document.getElementById('workBlock');
    const blockLabel = document.getElementById('workBlockLabel');
    const durLabel   = document.getElementById('durationLabel');
    const startLabel = document.getElementById('startLabel');
    const endLabel   = document.getElementById('endLabel');

    function toMinutes(val) {
        if (!val) { return null; }
        const [h, m] = val.split(':').map(Number);
        return h * 60 + m;
    }

    function updateTimeline() {
        const start = toMinutes(startEl.value);
        const end   = toMinutes(endEl.value);

        startLabel.textContent = startEl.value || '—';
        endLabel.textContent   = endEl.value || '—';

        if (start === null || end === null || end <= start) {
            workBlock.style.left  = '0%';
            workBlock.style.width = '0%';
            blockLabel.classList.add('hidden');
            durLabel.textContent = end !== null && start !== null && end <= start ? 'Jam pulang harus setelah jam masuk' : '— jam';
            durLabel.className = 'text-xs font-bold ' + (end !== null && start !== null && end <= start ? 'text-rose-500' : 'text-indigo-600');
            return;
        }

        const leftPct  = (start / 1440) * 100;
        const widthPct = ((end - start) / 1440) * 100;

        workBlock.style.left  = leftPct + '%';
        workBlock.style.width = widthPct + '%';

        const diffMin = end - start;
        const hours   = Math.floor(diffMin / 60);
        const mins    = diffMin % 60;
        const label   = hours + (mins > 0 ? ' jam ' + mins + ' menit' : ' jam');

        durLabel.textContent = label;
        durLabel.className   = 'text-xs font-bold text-indigo-600';

        blockLabel.textContent = startEl.value + ' – ' + endEl.value;
        blockLabel.classList.toggle('hidden', widthPct < 10);
    }

    startEl.addEventListener('change', updateTimeline);
    endEl.addEventListener('change', updateTimeline);
    updateTimeline();
}());
</script>
<script>
(function () {
    const TYPE_BASE = '{{ route("admin.employee-types.store") }}';

    const typeModal    = document.getElementById('typeFormModal');
    const typeCard     = document.getElementById('typeFormCard');
    const typeBackdrop = document.getElementById('typeFormBackdrop');
    const typeForm     = document.getElementById('typeForm');
    const typeTitle    = document.getElementById('typeFormTitle');
    const typeSubtitle = document.getElementById('typeFormSubtitle');
    const typeMethod   = document.getElementById('typeMethodField');
    const amountLabel  = document.getElementById('typeAmountLabel');
    const amountHint   = document.getElementById('typeAmountHint');

    function updateAmountLabel() {
        const checked = typeForm.querySelector('input[name="salary_type"]:checked');
        if (!checked) { return; }
        if (checked.value === 'fixed') {
            amountLabel.textContent = 'Gaji Bulanan';
            amountHint.textContent  = 'Nominal tetap yang diterima karyawan setiap bulan.';
        } else {
            amountLabel.textContent = 'Tarif Harian';
            amountHint.textContent  = 'Nominal per hari hadir. Total = tarif × hari hadir bulan ini.';
        }
    }

    typeForm.querySelectorAll('input[name="salary_type"]').forEach(function (r) {
        r.addEventListener('change', updateAmountLabel);
    });

    function openType(mode, data) {
        typeForm.action = mode === 'create' ? TYPE_BASE : TYPE_BASE.replace(/\/$/, '') + '/' + data.id;
        typeMethod.innerHTML = mode === 'edit' ? '<input type="hidden" name="_method" value="PATCH">' : '';
        typeTitle.textContent    = mode === 'edit' ? 'Edit Jenis Karyawan' : 'Tambah Jenis Karyawan';
        typeSubtitle.textContent = mode === 'edit' ? 'Perbarui jenis dan sistem gaji' : 'Buat jenis karyawan baru';

        if (mode === 'edit') {
            document.getElementById('typeFieldName').value        = data.name;
            document.getElementById('typeFieldAmount').value      = data.amount;
            document.getElementById('typeFieldDescription').value = data.description || '';
            const radio = typeForm.querySelector('input[value="' + data.salaryType + '"]');
            if (radio) { radio.checked = true; }
        } else {
            typeForm.reset();
        }
        updateAmountLabel();
        typeModal.classList.remove('opacity-0', 'pointer-events-none');
        requestAnimationFrame(function () { typeCard.style.transform = 'scale(1)'; });
    }

    function closeType() {
        typeModal.classList.add('opacity-0', 'pointer-events-none');
        typeCard.style.transform = '';
    }

    document.getElementById('btnTambahType').addEventListener('click', function () { openType('create'); });
    document.getElementById('typeFormClose').addEventListener('click', closeType);
    document.getElementById('typeFormCancelBtn').addEventListener('click', closeType);
    typeBackdrop.addEventListener('click', closeType);

    document.querySelectorAll('.btn-edit-type').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openType('edit', {
                id:         btn.dataset.id,
                name:       btn.dataset.name,
                salaryType: btn.dataset.salaryType,
                amount:     btn.dataset.salaryAmount,
                description: btn.dataset.description,
            });
        });
    });

    // Delete modal
    const typeDelModal    = document.getElementById('typeDeleteModal');
    const typeDelCard     = document.getElementById('typeDeleteCard');
    const typeDelBackdrop = document.getElementById('typeDeleteBackdrop');
    let pendingTypeDelete = null;

    function openTypeDelete(f) {
        pendingTypeDelete = f;
        document.getElementById('typeDeleteName').textContent = f.dataset.name;
        typeDelModal.classList.remove('opacity-0', 'pointer-events-none');
        requestAnimationFrame(function () { typeDelCard.style.transform = 'scale(1)'; });
    }

    function closeTypeDelete() {
        typeDelModal.classList.add('opacity-0', 'pointer-events-none');
        typeDelCard.style.transform = '';
        pendingTypeDelete = null;
    }

    document.querySelectorAll('.type-delete-form').forEach(function (f) {
        f.addEventListener('submit', function (e) { e.preventDefault(); openTypeDelete(f); });
    });

    document.getElementById('typeDeleteCancelBtn').addEventListener('click', closeTypeDelete);
    typeDelBackdrop.addEventListener('click', closeTypeDelete);
    document.getElementById('typeDeleteConfirmBtn').addEventListener('click', function () {
        if (pendingTypeDelete) { pendingTypeDelete.submit(); }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeType(); closeTypeDelete(); }
    });
}());
</script>
<script>
(function () {
    const BASE_ACTION = '{{ route("admin.office-locations.store") }}';

    // ── Form modal ──────────────────────────────────────────────────
    const modal     = document.getElementById('locFormModal');
    const card      = document.getElementById('locFormCard');
    const backdrop  = document.getElementById('locFormBackdrop');
    const form      = document.getElementById('locForm');
    const title     = document.getElementById('locFormTitle');
    const subtitle  = document.getElementById('locFormSubtitle');
    const methodEl  = document.getElementById('locMethodField');

    function openModal(mode, data) {
        form.action = mode === 'create' ? BASE_ACTION : BASE_ACTION.replace(/\/$/, '') + '/' + data.id;
        if (mode === 'edit') {
            methodEl.innerHTML = '<input type="hidden" name="_method" value="PATCH">';
            title.textContent    = 'Edit Lokasi';
            subtitle.textContent = 'Perbarui detail lokasi kantor';
            document.getElementById('locFieldName').value      = data.name;
            document.getElementById('locFieldLatitude').value  = data.latitude;
            document.getElementById('locFieldLongitude').value = data.longitude;
            document.getElementById('locFieldRadius').value    = data.radius;
            document.getElementById('locRadiusDisplay').textContent = '— ' + data.radius + ' meter';
            document.getElementById('locFieldActive').checked  = data.active === '1';
        } else {
            methodEl.innerHTML = '';
            title.textContent    = 'Tambah Lokasi Kantor';
            subtitle.textContent = 'Isi detail lokasi kantor baru';
            form.reset();
            document.getElementById('locFieldRadius').value    = 100;
            document.getElementById('locRadiusDisplay').textContent = '— 100 meter';
            document.getElementById('locFieldActive').checked  = true;
        }
        modal.classList.remove('opacity-0', 'pointer-events-none');
        requestAnimationFrame(function () { card.style.transform = 'scale(1)'; });
    }

    function closeModal() {
        modal.classList.add('opacity-0', 'pointer-events-none');
        card.style.transform = '';
    }

    document.getElementById('btnTambah').addEventListener('click', function () { openModal('create'); });
    document.getElementById('locFormClose').addEventListener('click', closeModal);
    document.getElementById('locFormCancelBtn').addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);

    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal('edit', {
                id:        btn.dataset.id,
                name:      btn.dataset.name,
                latitude:  btn.dataset.latitude,
                longitude: btn.dataset.longitude,
                radius:    btn.dataset.radius,
                active:    btn.dataset.active,
            });
        });
    });

    // ── Delete modal ────────────────────────────────────────────────
    const delModal    = document.getElementById('locDeleteModal');
    const delCard     = document.getElementById('locDeleteCard');
    const delBackdrop = document.getElementById('locDeleteBackdrop');
    let pendingDelete = null;

    function openDelete(f) {
        pendingDelete = f;
        document.getElementById('locDeleteName').textContent = f.dataset.name;
        delModal.classList.remove('opacity-0', 'pointer-events-none');
        requestAnimationFrame(function () { delCard.style.transform = 'scale(1)'; });
    }

    function closeDelete() {
        delModal.classList.add('opacity-0', 'pointer-events-none');
        delCard.style.transform = '';
        pendingDelete = null;
    }

    document.querySelectorAll('.loc-delete-form').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            e.preventDefault();
            openDelete(f);
        });
    });

    document.getElementById('locDeleteCancelBtn').addEventListener('click', closeDelete);
    delBackdrop.addEventListener('click', closeDelete);
    document.getElementById('locDeleteConfirmBtn').addEventListener('click', function () {
        if (pendingDelete) { pendingDelete.submit(); }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeModal(); closeDelete(); }
    });
}());
</script>
<script>
(function () {
    // ── Scroll-spy for tab nav (IntersectionObserver, underline style) ──
    const tabs = document.querySelectorAll('.settings-tab');
    const sections = ['jam-kerja', 'jenis-karyawan', 'lokasi-kantor'].map(function (id) {
        return document.getElementById(id);
    });

    function setActiveTab(sectionId) {
        tabs.forEach(function (tab) {
            if (tab.dataset.section === sectionId) {
                tab.classList.add('border-indigo-500', 'text-indigo-600');
                tab.classList.remove('border-transparent', 'text-slate-500', 'hover:text-slate-700', 'hover:border-slate-300');
            } else {
                tab.classList.remove('border-indigo-500', 'text-indigo-600');
                tab.classList.add('border-transparent', 'text-slate-500', 'hover:text-slate-700', 'hover:border-slate-300');
            }
        });
    }

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                setActiveTab(entry.target.id);
            }
        });
    }, { rootMargin: '-20% 0px -70% 0px' });

    sections.forEach(function (section) {
        if (section) { observer.observe(section); }
    });

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.getElementById(tab.dataset.section);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
            setActiveTab(tab.dataset.section);
        });
    });

    // Activate the first tab on load
    setActiveTab('jam-kerja');
}());
</script>
@endpush

@endsection
