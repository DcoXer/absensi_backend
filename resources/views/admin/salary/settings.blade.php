@extends('admin.layouts.app')

@section('title', 'Pengaturan Gaji')
@section('heading', 'Pengaturan Gaji')

@section('content')

{{-- Page Header Row --}}
<div class="mb-8 flex items-start justify-between gap-4">
    <div>
        <nav class="flex items-center gap-1.5 text-xs text-slate-400 mb-2">
            <a href="{{ route('admin.salary.index') }}" class="hover:text-slate-600 transition">Gaji</a>
            <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
            </svg>
            <span class="text-slate-600 font-medium">Pengaturan</span>
        </nav>
        <p class="text-sm text-slate-500 mt-1">Atur tarif gaji harian dan lembur</p>
    </div>
    <div class="shrink-0 pt-6">
        <button type="submit" form="salarySettingsForm"
                class="flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-sm">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
            </svg>
            Simpan
        </button>
    </div>
</div>

<form method="POST" action="{{ route('admin.salary.settings.save') }}" id="salarySettingsForm">
    @csrf

    <div class="grid grid-cols-3 gap-6">

        {{-- Left: Form Card (col-span-2) --}}
        <div class="col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                {{-- Card Header --}}
                <div class="flex items-center gap-4 border-b border-slate-100 bg-slate-50/60 px-6 py-5">
                    <div class="size-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-base font-bold text-slate-900">Tarif Gaji</p>
                        <p class="text-sm text-slate-500 mt-0.5">Dasar perhitungan gaji seluruh karyawan</p>
                    </div>
                </div>

                {{-- Fields --}}
                <div class="p-6 grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-2">Gaji Harian</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 pointer-events-none">Rp</span>
                            <input type="number" name="daily_rate" id="dailyRate"
                                   value="{{ old('daily_rate', $settings->daily_rate) }}"
                                   min="0" step="500" required
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm font-bold text-slate-800
                                          focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                        </div>
                        @error('daily_rate')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-slate-400">per hari hadir</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-2">Tarif Lembur</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 pointer-events-none">Rp</span>
                            <input type="number" name="overtime_rate_per_hour" id="overtimeRate"
                                   value="{{ old('overtime_rate_per_hour', $settings->overtime_rate_per_hour) }}"
                                   min="0" step="500" required
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm font-bold text-slate-800
                                          focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                        </div>
                        @error('overtime_rate_per_hour')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-slate-400">per jam lembur</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Info + Simulasi (col-span-1) --}}
        <div class="col-span-1 space-y-5">

            {{-- Jam Kerja Info Card --}}
            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex size-8 items-center justify-center rounded-xl bg-indigo-100">
                        <svg class="size-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-700">Jam Kerja</p>
                </div>
                <p class="text-xs text-slate-500 mb-3">
                    {{ substr($settings->work_start_time, 0, 5) }} – {{ substr($settings->work_end_time, 0, 5) }}
                    <span class="mx-1 text-slate-300">·</span>
                    Lembur dihitung setelah jam pulang
                </p>
                <a href="{{ route('admin.settings.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition shadow-sm">
                    Ubah
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            </div>

            {{-- Simulasi Gaji Card --}}
            <div class="rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50 to-slate-50 overflow-hidden shadow-sm">
                <div class="flex items-center gap-3 border-b border-indigo-100 px-4 py-4">
                    <div class="flex size-8 items-center justify-center rounded-xl bg-indigo-100">
                        <svg class="size-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V13.5zm0 2.25h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 002.25 2.25h10.5a2.25 2.25 0 002.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0012 2.25z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-indigo-800">Simulasi Gaji</p>
                        <p class="text-xs text-indigo-400">Preview otomatis saat input berubah</p>
                    </div>
                </div>
                <div class="p-4">
                    <div class="space-y-2 mb-4">
                        <div class="rounded-xl bg-white border border-indigo-100 px-3 py-2.5 flex items-center justify-between shadow-sm">
                            <div>
                                <p class="text-[10px] text-slate-400">20 hari hadir</p>
                                <p class="text-[10px] text-indigo-500 mt-0.5">Gaji pokok</p>
                            </div>
                            <p id="previewBase" class="text-sm font-bold text-slate-800">—</p>
                        </div>
                        <div class="rounded-xl bg-white border border-orange-100 px-3 py-2.5 flex items-center justify-between shadow-sm">
                            <div>
                                <p class="text-[10px] text-slate-400">10 jam lembur</p>
                                <p class="text-[10px] text-orange-400 mt-0.5">Uang lembur</p>
                            </div>
                            <p id="previewOvertime" class="text-sm font-bold text-orange-600">—</p>
                        </div>
                        <div class="rounded-xl bg-indigo-600 border border-indigo-500 px-3 py-2.5 flex items-center justify-between shadow-sm">
                            <div>
                                <p class="text-[10px] text-indigo-200">Total estimasi</p>
                            </div>
                            <p id="previewTotal" class="text-sm font-bold text-white">—</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2 rounded-xl bg-indigo-100/60 px-3 py-2.5">
                        <svg class="size-3.5 text-indigo-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                        </svg>
                        <p class="text-xs text-indigo-700">Simulasi untuk 20 hari hadir + 10 jam lembur. Angka aktual tergantung absensi karyawan.</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</form>

@push('scripts')
<script>
(function () {
    const dailyRateEl  = document.getElementById('dailyRate');
    const overtimeEl   = document.getElementById('overtimeRate');
    const previewBase  = document.getElementById('previewBase');
    const previewOT    = document.getElementById('previewOvertime');
    const previewTotal = document.getElementById('previewTotal');

    function fmt(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function updatePreview() {
        const daily    = parseFloat(dailyRateEl.value) || 0;
        const overtime = parseFloat(overtimeEl.value) || 0;
        const base     = daily * 20;
        const ot       = overtime * 10;

        previewBase.textContent  = fmt(base);
        previewOT.textContent    = fmt(ot);
        previewTotal.textContent = fmt(base + ot);
    }

    [dailyRateEl, overtimeEl].forEach(function (el) {
        el.addEventListener('input', updatePreview);
    });

    updatePreview();
}());
</script>
@endpush

@endsection
