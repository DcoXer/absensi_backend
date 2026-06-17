@extends('admin.layouts.app')

@section('title', 'Verifikasi Wajah')
@section('heading', 'Verifikasi Wajah')

@section('content')

@php
    use App\Models\FacePhotoRequest;

    $currentStatus  = request('status', '');
    $countPending   = FacePhotoRequest::where('status', 'pending')->count();
    $countApproved  = FacePhotoRequest::where('status', 'approved')->count();
    $countRejected  = FacePhotoRequest::where('status', 'rejected')->count();
    $countAll       = $countPending + $countApproved + $countRejected;
@endphp

{{-- Page Header --}}
<div class="mb-6 flex items-start justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Verifikasi Wajah</h1>
        <p class="mt-1 text-sm text-slate-500">Tinjau dan setujui permintaan ganti foto wajah karyawan</p>
    </div>
    @if ($pendingCount > 0)
        <span class="mt-1 shrink-0 inline-flex items-center gap-1.5 rounded-full bg-amber-100 border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-700">
            <span class="size-1.5 rounded-full bg-amber-400 animate-pulse"></span>
            {{ $pendingCount }} menunggu persetujuan
        </span>
    @endif
</div>

{{-- Status Tabs --}}
@php
    $tabs = [
        ''         => ['label' => 'Semua',     'count' => $countAll,      'query' => ''],
        'pending'  => ['label' => 'Pending',   'count' => $countPending,  'query' => 'pending'],
        'approved' => ['label' => 'Disetujui', 'count' => $countApproved, 'query' => 'approved'],
        'rejected' => ['label' => 'Ditolak',   'count' => $countRejected, 'query' => 'rejected'],
    ];
@endphp
<div class="mb-6 flex flex-wrap items-center gap-1">
    @foreach ($tabs as $val => $tab)
        @php
            $isActive = $currentStatus === $val;
            $href = route('admin.face-requests.index', array_filter(
                ['status' => $tab['query']],
                fn ($v) => $v !== ''
            ));
        @endphp
        <a href="{{ $href }}"
           class="{{ $isActive
               ? 'bg-indigo-600 text-white rounded-full px-4 py-1.5 text-sm font-semibold'
               : 'text-slate-500 hover:text-slate-700 px-4 py-1.5 text-sm rounded-full hover:bg-slate-100' }} transition-colors inline-flex items-center gap-2">
            {{ $tab['label'] }}
            <span class="tabular-nums text-xs rounded-full px-1.5 py-0.5 font-semibold
                         {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-500' }}">
                {{ $tab['count'] }}
            </span>
        </a>
    @endforeach
</div>

{{-- Card Grid --}}
@if ($faceRequests->isEmpty())
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm py-20 text-center">
        <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-2xl bg-slate-100">
            <svg class="size-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
        </div>
        <p class="text-sm font-medium text-slate-500">Tidak ada permintaan ganti foto wajah</p>
        <p class="mt-1 text-xs text-slate-400">
            @if ($currentStatus !== '')
                Coba tab lain untuk melihat permintaan dengan status berbeda.
            @else
                Permintaan baru dari karyawan akan muncul di sini.
            @endif
        </p>
        @if ($currentStatus !== '')
            <a href="{{ route('admin.face-requests.index') }}"
               class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-200 transition">
                Lihat semua
            </a>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($faceRequests as $item)
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col overflow-hidden">

            {{-- Image pair --}}
            <div class="grid grid-cols-2 gap-2 p-3">

                {{-- Foto referensi saat ini --}}
                <div class="flex flex-col gap-1.5">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 px-0.5">Foto Saat Ini</p>
                    <div class="aspect-square overflow-hidden rounded-xl bg-slate-100">
                        @if ($item->user->face_photo && file_exists($item->user->face_photo))
                            <img src="{{ route('admin.photos.face', $item->user) }}"
                                 alt="Foto referensi {{ $item->user->name }}"
                                 class="size-full object-cover cursor-pointer hover:opacity-90 transition"
                                 onclick="openLightbox(this.src)">
                        @else
                            <div class="flex size-full items-center justify-center">
                                <svg class="size-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Foto baru yang diajukan --}}
                <div class="flex flex-col gap-1.5">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 px-0.5">Foto Baru</p>
                    <div class="aspect-square overflow-hidden rounded-xl bg-slate-100 ring-2 ring-indigo-100">
                        @if (file_exists($item->photo_path ?? ''))
                            <img src="{{ route('admin.photos.face-request', $item) }}"
                                 alt="Foto baru {{ $item->user->name }}"
                                 class="size-full object-cover cursor-pointer hover:opacity-90 transition"
                                 onclick="openLightbox(this.src)">
                        @else
                            <div class="flex size-full items-center justify-center">
                                <svg class="size-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Employee info --}}
            <div class="px-4 pb-3">
                <a href="{{ route('admin.employees.show', $item->user) }}"
                   class="block text-sm font-semibold text-slate-800 hover:text-indigo-600 transition leading-tight">
                    {{ $item->user->name }}
                </a>
                <p class="font-mono text-xs text-slate-400 mt-0.5">{{ $item->user->employee_id }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</p>
            </div>

            {{-- Status + Actions --}}
            <div class="mt-auto border-t border-slate-100 px-4 py-3 flex items-center justify-between gap-2">

                {{-- Status badge --}}
                <div class="min-w-0">
                    @if ($item->status === 'pending')
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold text-amber-600">
                            <span class="size-1.5 shrink-0 rounded-full bg-amber-400 animate-pulse"></span>Menunggu
                        </span>
                    @elseif ($item->status === 'approved')
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                            <span class="size-1.5 shrink-0 rounded-full bg-emerald-500"></span>Disetujui
                        </span>
                        @if ($item->reviewed_at)
                            <p class="mt-0.5 text-[10px] text-slate-400">{{ $item->reviewed_at->translatedFormat('d M Y') }}</p>
                        @endif
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-xs font-semibold text-rose-600">
                            <span class="size-1.5 shrink-0 rounded-full bg-rose-500"></span>Ditolak
                        </span>
                        @if ($item->rejection_reason)
                            <p class="mt-0.5 text-[10px] text-slate-400 italic truncate max-w-[120px]" title="{{ $item->rejection_reason }}">
                                {{ $item->rejection_reason }}
                            </p>
                        @endif
                    @endif
                </div>

                {{-- Action buttons (pending only) --}}
                @if ($item->isPending())
                    <div class="flex items-center gap-1.5 shrink-0">

                        {{-- Approve --}}
                        <form method="POST"
                              action="{{ route('admin.face-requests.approve', $item) }}"
                              data-confirm
                              data-confirm-title="Setujui Foto Wajah"
                              data-confirm-message="Foto wajah baru karyawan akan diaktifkan dan digunakan untuk verifikasi absensi."
                              data-confirm-type="info"
                              data-confirm-ok="Ya, Setujui"
                              data-confirm-detail="{{ $item->user->name ?? '' }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    title="Setujui"
                                    class="inline-flex items-center justify-center size-8 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600 transition shadow-sm">
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                </svg>
                            </button>
                        </form>

                        {{-- Reject --}}
                        <button type="button"
                                title="Tolak"
                                onclick="openRejectModal({{ $item->id }})"
                                class="inline-flex items-center justify-center size-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-500 hover:bg-rose-100 hover:border-rose-300 transition">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @else
                    <span class="text-xs text-slate-400 shrink-0">
                        {{ $item->reviewed_at?->translatedFormat('d M Y') ?? '—' }}
                    </span>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    @if ($faceRequests->hasPages())
        <div class="mt-4 flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-5 py-3 shadow-sm">
            <p class="text-xs text-slate-400">
                Menampilkan
                <span class="font-semibold text-slate-600">{{ $faceRequests->firstItem() }}&ndash;{{ $faceRequests->lastItem() }}</span>
                dari <span class="font-semibold text-slate-600">{{ $faceRequests->total() }}</span> permintaan
            </p>
            <div>{{ $faceRequests->withQueryString()->links() }}</div>
        </div>
    @endif
@endif

{{-- Reject Modal --}}
<div id="rejectModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
        <h3 class="text-base font-bold text-slate-900 mb-1">Tolak Permintaan</h3>
        <p class="text-sm text-slate-500 mb-4">Opsional: berikan alasan penolakan untuk karyawan.</p>
        <form id="rejectForm" method="POST">
            @csrf @method('PATCH')
            <textarea name="rejection_reason"
                      rows="3"
                      placeholder="Contoh: Foto tidak jelas, wajah tidak terlihat penuh..."
                      class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100 resize-none"></textarea>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button"
                        onclick="closeRejectModal()"
                        class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-xl bg-rose-500 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-600 transition">
                    Tolak Permintaan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm"
     onclick="closeLightbox()">
    <img id="lightboxImg" src="" alt="" class="max-h-[85vh] max-w-[90vw] rounded-2xl shadow-2xl">
</div>

@push('scripts')
<script>
function openRejectModal(id) {
    document.getElementById('rejectForm').action = '/admin/face-requests/' + id + '/reject';
    var modal = document.getElementById('rejectModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeRejectModal() {
    var modal = document.getElementById('rejectModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    var lb = document.getElementById('lightbox');
    lb.classList.remove('hidden');
    lb.classList.add('flex');
}

function closeLightbox() {
    var lb = document.getElementById('lightbox');
    lb.classList.add('hidden');
    lb.classList.remove('flex');
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeLightbox();
        closeRejectModal();
    }
});
</script>
@endpush

@endsection
