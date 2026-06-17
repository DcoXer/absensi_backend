@extends('admin.layouts.app')

@section('title', 'Lokasi Kantor')
@section('heading', 'Lokasi Kantor')

@section('content')

{{-- ── Page header ── --}}
<div class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Lokasi Kantor</h1>
        <p class="text-sm text-slate-500 mt-0.5">Kelola lokasi kantor dan radius absensi</p>
    </div>
    <button type="button" id="btnTambah"
            class="flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-sm">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Lokasi
    </button>
</div>

{{-- ── Inline stats pills ── --}}
<div class="mb-5 flex items-center flex-wrap gap-2">
    <span class="bg-slate-100 text-slate-600 rounded-full px-3 py-1 text-xs font-semibold">
        Total: {{ $locations->count() }}
    </span>
    <span class="bg-emerald-100 text-emerald-700 rounded-full px-3 py-1 text-xs font-semibold">
        Aktif: {{ $locations->where('is_active', true)->count() }}
    </span>
    <span class="bg-slate-100 text-slate-500 rounded-full px-3 py-1 text-xs font-semibold">
        Tidak Aktif: {{ $locations->where('is_active', false)->count() }}
    </span>
</div>

{{-- ── Card grid ── --}}
@if ($locations->isEmpty())
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-5 flex flex-col items-center justify-center gap-3 py-16 col-span-full">
            <div class="flex size-14 items-center justify-center rounded-2xl bg-slate-100">
                <svg class="size-7 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                </svg>
            </div>
            <div class="text-center">
                <p class="text-sm font-semibold text-slate-500">Belum ada lokasi kantor</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan lokasi kantor pertama kamu</p>
            </div>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($locations as $loc)
        <div class="rounded-2xl border bg-white shadow-sm p-5 group flex flex-col gap-4
                    {{ $loc->is_active ? 'border-slate-200' : 'border-dashed border-slate-300 opacity-60' }}">

            {{-- Top row: icon badge + status pill + hover-reveal actions --}}
            <div class="flex items-start justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                    </div>
                    @if ($loc->is_active)
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 border border-slate-200 px-2.5 py-0.5 text-[10px] font-semibold text-slate-500">
                            <span class="size-1.5 rounded-full bg-slate-400"></span>
                            Nonaktif
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                    <button type="button"
                            class="btn-edit flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition"
                            title="Edit"
                            data-id="{{ $loc->id }}"
                            data-name="{{ $loc->name }}"
                            data-latitude="{{ $loc->latitude }}"
                            data-longitude="{{ $loc->longitude }}"
                            data-radius="{{ $loc->radius_meters }}"
                            data-active="{{ $loc->is_active ? '1' : '0' }}">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                        </svg>
                    </button>
                    <form method="POST" action="{{ route('admin.office-locations.destroy', $loc) }}"
                          class="delete-form" data-name="{{ $loc->name }}">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="flex size-8 items-center justify-center rounded-lg text-slate-300 hover:bg-rose-50 hover:text-rose-500 transition"
                                title="Hapus">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Middle: name --}}
            <div class="min-w-0">
                <p class="text-base font-bold text-slate-900 truncate">{{ $loc->name }}</p>
            </div>

            {{-- Bottom: radius + coordinates --}}
            <div class="flex flex-col gap-1.5 mt-auto pt-3 border-t border-slate-100">
                <div class="flex items-center gap-1.5 text-xs text-slate-500">
                    <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253"/>
                    </svg>
                    Radius {{ number_format($loc->radius_meters) }} meter
                </div>
                <p class="font-mono text-xs text-slate-400">{{ $loc->latitude }}, {{ $loc->longitude }}</p>
            </div>
        </div>
        @endforeach
    </div>
@endif

{{-- ── Form Modal (Tambah / Edit) ── --}}
<div id="formModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div id="formBackdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div id="formCard"
         class="relative w-full max-w-md scale-95 rounded-2xl bg-white shadow-2xl transition-transform duration-200 overflow-hidden">

        <div class="h-1 bg-indigo-500 rounded-t-2xl"></div>

        <div class="px-6 pt-5 pb-2 flex items-center justify-between">
            <div>
                <h3 id="formTitle" class="text-base font-bold text-slate-800"></h3>
                <p id="formSubtitle" class="text-xs text-slate-400 mt-0.5"></p>
            </div>
            <button type="button" id="formClose"
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="locationForm" method="POST" class="px-6 pb-6 pt-4 space-y-4">
            @csrf
            <span id="methodField"></span>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lokasi</label>
                <input type="text" name="name" id="fieldName" required
                       placeholder="cth. Kantor Pusat Jakarta"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                              focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Latitude</label>
                    <input type="number" name="latitude" id="fieldLatitude" required step="any"
                           placeholder="-6.2088"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                                  focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Longitude</label>
                    <input type="number" name="longitude" id="fieldLongitude" required step="any"
                           placeholder="106.8456"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                                  focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Radius <span id="radiusDisplay" class="font-normal text-indigo-600"></span>
                </label>
                <input type="range" name="radius_meters" id="fieldRadius"
                       min="50" max="5000" step="50" value="100"
                       class="w-full accent-indigo-600"
                       oninput="document.getElementById('radiusDisplay').textContent = '— ' + this.value + ' meter'">
                <div class="flex justify-between text-[10px] text-slate-400 mt-1">
                    <span>50 m</span><span>5.000 m</span>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5">
                <label class="relative inline-flex cursor-pointer items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="fieldActive" value="1"
                           class="sr-only peer" checked>
                    <div class="relative h-5 w-9 rounded-full bg-slate-300 peer-checked:bg-indigo-500 transition-colors after:absolute after:left-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:translate-x-4"></div>
                    <span class="text-sm font-medium text-slate-700">Lokasi Aktif</span>
                </label>
            </div>

            <div class="flex gap-2 pt-1">
                <button type="button" id="formCancelBtn"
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

{{-- ── Delete confirm modal ── --}}
<div id="deleteModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div id="deleteBackdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div id="deleteCard"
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
                <span id="deleteLocName" class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700"></span>
            </div>
            <div class="mt-5 flex gap-2">
                <button id="deleteCancelBtn" type="button"
                        class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button id="deleteConfirmBtn" type="button"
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
    const BASE_ACTION = '{{ route("admin.office-locations.store") }}';

    // ── Form modal ──────────────────────────────────────────────────
    const modal     = document.getElementById('formModal');
    const card      = document.getElementById('formCard');
    const backdrop  = document.getElementById('formBackdrop');
    const form      = document.getElementById('locationForm');
    const title     = document.getElementById('formTitle');
    const subtitle  = document.getElementById('formSubtitle');
    const methodEl  = document.getElementById('methodField');

    function openModal(mode, data) {
        form.action = mode === 'create' ? BASE_ACTION : BASE_ACTION.replace(/\/$/, '') + '/' + data.id;
        if (mode === 'edit') {
            methodEl.innerHTML = '<input type="hidden" name="_method" value="PATCH">';
            title.textContent    = 'Edit Lokasi';
            subtitle.textContent = 'Perbarui detail lokasi kantor';
            document.getElementById('fieldName').value      = data.name;
            document.getElementById('fieldLatitude').value  = data.latitude;
            document.getElementById('fieldLongitude').value = data.longitude;
            document.getElementById('fieldRadius').value    = data.radius;
            document.getElementById('radiusDisplay').textContent = '— ' + data.radius + ' meter';
            document.getElementById('fieldActive').checked  = data.active === '1';
        } else {
            methodEl.innerHTML = '';
            title.textContent    = 'Tambah Lokasi Kantor';
            subtitle.textContent = 'Isi detail lokasi kantor baru';
            form.reset();
            document.getElementById('fieldRadius').value    = 100;
            document.getElementById('radiusDisplay').textContent = '— 100 meter';
            document.getElementById('fieldActive').checked  = true;
        }
        modal.classList.remove('opacity-0', 'pointer-events-none');
        requestAnimationFrame(function () { card.style.transform = 'scale(1)'; });
    }

    function closeModal() {
        modal.classList.add('opacity-0', 'pointer-events-none');
        card.style.transform = '';
    }

    document.getElementById('btnTambah').addEventListener('click', function () { openModal('create'); });
    document.getElementById('formClose').addEventListener('click', closeModal);
    document.getElementById('formCancelBtn').addEventListener('click', closeModal);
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
    const delModal   = document.getElementById('deleteModal');
    const delCard    = document.getElementById('deleteCard');
    const delBackdrop = document.getElementById('deleteBackdrop');
    let pendingDelete = null;

    function openDelete(form) {
        pendingDelete = form;
        document.getElementById('deleteLocName').textContent = form.dataset.name;
        delModal.classList.remove('opacity-0', 'pointer-events-none');
        requestAnimationFrame(function () { delCard.style.transform = 'scale(1)'; });
    }

    function closeDelete() {
        delModal.classList.add('opacity-0', 'pointer-events-none');
        delCard.style.transform = '';
        pendingDelete = null;
    }

    document.querySelectorAll('.delete-form').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            e.preventDefault();
            openDelete(f);
        });
    });

    document.getElementById('deleteCancelBtn').addEventListener('click', closeDelete);
    delBackdrop.addEventListener('click', closeDelete);
    document.getElementById('deleteConfirmBtn').addEventListener('click', function () {
        if (pendingDelete) { pendingDelete.submit(); }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeModal(); closeDelete(); }
    });
}());
</script>
@endpush

@endsection
