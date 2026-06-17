@extends('admin.layouts.app')

@section('title', 'Jabatan')
@section('heading', 'Manajemen Jabatan')

@section('content')

{{-- ── Page header ── --}}
<div class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Jabatan</h1>
        <p class="text-sm text-slate-500 mt-0.5">Kelola struktur jabatan karyawan</p>
    </div>
    <button type="button" id="btnTambahJabatan"
            class="flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-sm">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Jabatan
    </button>
</div>

{{-- ── Card grid ── --}}
@if ($jabatanList->isEmpty())
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-5 flex flex-col items-center justify-center gap-3 py-16 col-span-full">
            <div class="flex size-14 items-center justify-center rounded-2xl bg-slate-100">
                <svg class="size-7 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/>
                </svg>
            </div>
            <div class="text-center">
                <p class="text-sm font-semibold text-slate-500">Belum ada jabatan</p>
                <p class="text-xs text-slate-400 mt-1">Klik "Tambah Jabatan" untuk membuat jabatan pertama</p>
            </div>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($jabatanList as $jab)
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-5 group flex flex-col gap-4">

            {{-- Top row: icon + hover-reveal actions --}}
            <div class="flex items-start justify-between">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                </div>

                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button type="button"
                            onclick="openEditModal({{ $jab->id }}, '{{ addslashes($jab->name) }}', '{{ addslashes($jab->description ?? '') }}')"
                            class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition"
                            title="Edit">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                        </svg>
                    </button>
                    <form method="POST" action="{{ route('admin.jabatan.destroy', $jab) }}"
                          data-confirm
                          data-confirm-title="Hapus Jabatan"
                          data-confirm-message="Karyawan yang punya jabatan ini akan kehilangan jabatannya."
                          data-confirm-type="danger"
                          data-confirm-ok="Ya, Hapus"
                          data-confirm-detail="{{ $jab->name }}">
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

            {{-- Middle: name + description --}}
            <div class="min-w-0">
                <p class="text-base font-bold text-slate-900 truncate">{{ $jab->name }}</p>
                @if ($jab->description)
                    <p class="text-sm text-slate-400 mt-0.5 line-clamp-2">{{ $jab->description }}</p>
                @else
                    <p class="text-sm text-slate-300 mt-0.5 italic">Tidak ada deskripsi</p>
                @endif
            </div>

            {{-- Bottom: employee count + detail link --}}
            <div class="flex items-center justify-between mt-auto pt-1 border-t border-slate-100">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 text-slate-600 px-3 py-1 text-xs font-semibold">
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                    {{ $jab->employees_count }} karyawan
                </span>
                <a href="{{ route('admin.jabatan.show', $jab) }}"
                   class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:underline transition-colors">
                    Lihat Detail →
                </a>
            </div>
        </div>
        @endforeach
    </div>
@endif

{{-- ── Modal Tambah Jabatan ── --}}
<div id="tambahModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div id="tambahBackdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div id="tambahCard"
         class="relative w-full max-w-md scale-95 rounded-2xl bg-white shadow-2xl transition-transform duration-200 overflow-hidden">
        <div class="h-1 bg-indigo-500 rounded-t-2xl"></div>
        <div class="px-6 pt-5 pb-2 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800">Tambah Jabatan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Buat jabatan baru untuk karyawan</p>
            </div>
            <button type="button" id="tambahClose"
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.jabatan.store') }}" class="px-6 pb-6 pt-4 space-y-4">
            @csrf
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Nama Jabatan <span class="text-rose-400">*</span></label>
                <input type="text" name="name" id="tambahName" required
                       placeholder="Contoh: Staff IT, Manager, HRD..."
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                              focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Deskripsi <span class="text-slate-400 font-normal">(opsional)</span></label>
                <input type="text" name="description"
                       placeholder="Deskripsi singkat jabatan..."
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400
                              focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" id="tambahCancelBtn"
                        class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-sm">
                    Buat Jabatan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── Modal Edit Jabatan ── --}}
<div id="editModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-200">
    <div id="editBackdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div id="editCard"
         class="relative w-full max-w-md scale-95 rounded-2xl bg-white shadow-2xl transition-transform duration-200 overflow-hidden">
        <div class="h-1 bg-indigo-500 rounded-t-2xl"></div>
        <div class="px-6 pt-5 pb-2 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800">Edit Jabatan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Perbarui detail jabatan</p>
            </div>
            <button type="button" id="editClose"
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form id="editForm" method="POST" class="px-6 pb-6 pt-4 space-y-4">
            @csrf @method('PATCH')
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Nama Jabatan</label>
                <input type="text" name="name" id="editName" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800
                              focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Deskripsi <span class="text-slate-400 font-normal">(opsional)</span></label>
                <input type="text" name="description" id="editDescription"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800
                              focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" id="editCancelBtn"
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

@push('scripts')
<script>
(function () {
    // ── Tambah modal ──────────────────────────────────────────────
    var tambahModal  = document.getElementById('tambahModal');
    var tambahCard   = document.getElementById('tambahCard');
    var tambahBd     = document.getElementById('tambahBackdrop');

    function openTambah() {
        tambahModal.classList.remove('opacity-0', 'pointer-events-none');
        requestAnimationFrame(function () { tambahCard.style.transform = 'scale(1)'; });
        document.getElementById('tambahName').focus();
    }
    function closeTambah() {
        tambahModal.classList.add('opacity-0', 'pointer-events-none');
        tambahCard.style.transform = '';
    }

    document.getElementById('btnTambahJabatan').addEventListener('click', openTambah);
    document.getElementById('tambahClose').addEventListener('click', closeTambah);
    document.getElementById('tambahCancelBtn').addEventListener('click', closeTambah);
    tambahBd.addEventListener('click', closeTambah);

    // ── Edit modal ────────────────────────────────────────────────
    var editModal = document.getElementById('editModal');
    var editCard  = document.getElementById('editCard');
    var editBd    = document.getElementById('editBackdrop');

    function closeEdit() {
        editModal.classList.add('opacity-0', 'pointer-events-none');
        editCard.style.transform = '';
    }

    document.getElementById('editClose').addEventListener('click', closeEdit);
    document.getElementById('editCancelBtn').addEventListener('click', closeEdit);
    editBd.addEventListener('click', closeEdit);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeTambah(); closeEdit(); }
    });

    // ── Buka tambah modal jika ada validation error ───────────────
    @if ($errors->any() && !old('_method'))
    openTambah();
    @endif
}());

function openEditModal(id, name, description) {
    var editModal = document.getElementById('editModal');
    var editCard  = document.getElementById('editCard');
    document.getElementById('editForm').action = '/admin/jabatan/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editDescription').value = description;
    editModal.classList.remove('opacity-0', 'pointer-events-none');
    requestAnimationFrame(function () { editCard.style.transform = 'scale(1)'; });
    document.getElementById('editName').focus();
}
</script>
@endpush

@endsection
