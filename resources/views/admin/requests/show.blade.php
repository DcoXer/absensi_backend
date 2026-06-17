@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan')
@section('heading', 'Detail Pengajuan')

@section('content')

<div class="mb-5 flex items-center gap-2 text-xs text-slate-400">
    <a href="{{ route('admin.requests.index') }}" class="hover:text-slate-600 transition">Pengajuan</a>
    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
    </svg>
    <span class="text-slate-600 font-medium">Detail #{{ $employeeRequest->id }}</span>
</div>

@if (session('success'))
    <div class="mb-4 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5">
        <svg class="size-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
        </svg>
        <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="mb-4 flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5">
        <p class="text-sm font-semibold text-rose-700">{{ session('error') }}</p>
    </div>
@endif

<div class="grid grid-cols-3 gap-5">

    {{-- Detail utama --}}
    <div class="col-span-2 space-y-5">

        {{-- Info pengajuan --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                <p class="text-xs font-bold text-slate-700">Informasi Pengajuan</p>
                @php
                    $typeStyle = match($employeeRequest->type) {
                        'cuti'   => 'bg-blue-50 text-blue-700 border-blue-200',
                        'izin'   => 'bg-violet-50 text-violet-700 border-violet-200',
                        'sakit'  => 'bg-rose-50 text-rose-600 border-rose-200',
                        'lembur' => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                    $typeLabel = ['cuti' => 'Cuti', 'izin' => 'Izin', 'sakit' => 'Sakit', 'lembur' => 'Lembur'][$employeeRequest->type];
                @endphp
                <span class="inline-flex items-center rounded-full border px-3 py-0.5 text-xs font-semibold {{ $typeStyle }}">
                    {{ $typeLabel }}
                </span>
            </div>
            <div class="divide-y divide-slate-50">
                <div class="flex items-start gap-4 px-5 py-3.5">
                    <p class="w-32 shrink-0 text-xs font-semibold text-slate-400 pt-0.5">Karyawan</p>
                    <div>
                        <a href="{{ route('admin.employees.show', $employeeRequest->user) }}"
                           class="text-sm font-semibold text-indigo-700 hover:underline">
                            {{ $employeeRequest->user->name }}
                        </a>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $employeeRequest->user->employee_id }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 px-5 py-3.5">
                    <p class="w-32 shrink-0 text-xs font-semibold text-slate-400">Tanggal</p>
                    <p class="text-sm text-slate-700">
                        {{ $employeeRequest->start_date->translatedFormat('d M Y') }}
                        @if ($employeeRequest->end_date && $employeeRequest->end_date->ne($employeeRequest->start_date))
                            — {{ $employeeRequest->end_date->translatedFormat('d M Y') }}
                            <span class="ml-1 text-xs text-slate-400">({{ $employeeRequest->duration_days }} hari)</span>
                        @endif
                    </p>
                </div>
                @if ($employeeRequest->type === 'lembur')
                <div class="flex items-center gap-4 px-5 py-3.5">
                    <p class="w-32 shrink-0 text-xs font-semibold text-slate-400">Mulai Lembur</p>
                    <p class="text-sm font-mono text-slate-700">
                        {{ $employeeRequest->started_at?->format('H:i') ?? '—' }}
                        <span class="ml-1 text-xs text-slate-400">{{ $employeeRequest->started_at?->translatedFormat('d M Y') }}</span>
                    </p>
                </div>
                <div class="flex items-center gap-4 px-5 py-3.5">
                    <p class="w-32 shrink-0 text-xs font-semibold text-slate-400">Selesai Lembur</p>
                    <p class="text-sm font-mono text-slate-700">
                        {{ $employeeRequest->ended_at?->format('H:i') ?? '—' }}
                        @if ($employeeRequest->ended_at)
                            <span class="ml-1 text-xs text-slate-400">{{ $employeeRequest->ended_at->translatedFormat('d M Y') }}</span>
                        @endif
                    </p>
                </div>
                @if ($employeeRequest->total_overtime_minutes)
                <div class="flex items-center gap-4 px-5 py-3.5 bg-indigo-50/50">
                    <p class="w-32 shrink-0 text-xs font-semibold text-slate-400">Total Lembur</p>
                    <p class="text-sm font-bold text-indigo-700">{{ $employeeRequest->overtime_duration_formatted }}</p>
                </div>
                @endif
                @endif
                <div class="flex items-start gap-4 px-5 py-3.5">
                    <p class="w-32 shrink-0 text-xs font-semibold text-slate-400 pt-0.5">Alasan</p>
                    <p class="text-sm text-slate-700">{{ $employeeRequest->reason }}</p>
                </div>
                <div class="flex items-center gap-4 px-5 py-3.5">
                    <p class="w-32 shrink-0 text-xs font-semibold text-slate-400">Diajukan</p>
                    <p class="text-sm text-slate-700">{{ $employeeRequest->created_at->translatedFormat('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- Foto verifikasi lembur --}}
        @if ($employeeRequest->type === 'lembur')
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-3.5">
                <p class="text-xs font-bold text-slate-700">Verifikasi Wajah Lembur</p>
            </div>
            <div class="grid grid-cols-2 gap-4 p-4">
                {{-- Mulai lembur --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-xs font-semibold text-slate-500">Foto Mulai</p>
                        @if ($employeeRequest->start_photo)
                            <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold
                                {{ $employeeRequest->is_start_face_verified ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                <svg class="size-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    @if ($employeeRequest->is_start_face_verified)
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                    @endif
                                </svg>
                                {{ $employeeRequest->is_start_face_verified ? 'Terverifikasi' : 'Tidak cocok' }}
                            </span>
                        @endif
                    </div>
                    @if ($employeeRequest->start_photo)
                        @php
                            $startSrc = str_starts_with($employeeRequest->start_photo, 'data:')
                                ? $employeeRequest->start_photo
                                : 'data:image/jpeg;base64,' . $employeeRequest->start_photo;
                        @endphp
                        <img src="{{ $startSrc }}" alt="Foto Mulai Lembur"
                             class="w-full rounded-xl object-cover cursor-zoom-in hover:opacity-90 transition shadow-sm"
                             style="aspect-ratio:3/4; object-fit:cover;"
                             onclick="openLightbox(this.src)">
                        <p class="text-[10px] text-slate-400 mt-1.5 text-center font-mono">
                            Mulai: {{ $employeeRequest->started_at?->format('H:i') ?? '—' }}
                        </p>
                    @else
                        <div class="flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100" style="aspect-ratio:3/4">
                            <p class="text-xs text-slate-400">Belum ada foto</p>
                        </div>
                    @endif
                </div>

                {{-- Selesai lembur --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-xs font-semibold text-slate-500">Foto Selesai</p>
                        @if ($employeeRequest->end_photo)
                            <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold
                                {{ $employeeRequest->is_end_face_verified ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                <svg class="size-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    @if ($employeeRequest->is_end_face_verified)
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                    @endif
                                </svg>
                                {{ $employeeRequest->is_end_face_verified ? 'Terverifikasi' : 'Tidak cocok' }}
                            </span>
                        @endif
                    </div>
                    @if ($employeeRequest->end_photo)
                        @php
                            $endSrc = str_starts_with($employeeRequest->end_photo, 'data:')
                                ? $employeeRequest->end_photo
                                : 'data:image/jpeg;base64,' . $employeeRequest->end_photo;
                        @endphp
                        <img src="{{ $endSrc }}" alt="Foto Selesai Lembur"
                             class="w-full rounded-xl object-cover cursor-zoom-in hover:opacity-90 transition shadow-sm"
                             style="aspect-ratio:3/4; object-fit:cover;"
                             onclick="openLightbox(this.src)">
                        <p class="text-[10px] text-slate-400 mt-1.5 text-center font-mono">
                            Selesai: {{ $employeeRequest->ended_at?->format('H:i') ?? '—' }}
                        </p>
                    @else
                        <div class="flex flex-col items-center justify-center gap-2 rounded-xl bg-slate-50 border border-dashed border-slate-200" style="aspect-ratio:3/4">
                            <svg class="size-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-xs text-slate-400">Lembur belum selesai</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Surat dokter (sakit) --}}
        @if ($employeeRequest->attachment)
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-3.5">
                <p class="text-xs font-bold text-slate-700">Surat Dokter</p>
            </div>
            <div class="p-4">
                @php
                    $src = str_starts_with($employeeRequest->attachment, 'data:')
                        ? $employeeRequest->attachment
                        : 'data:image/jpeg;base64,' . $employeeRequest->attachment;
                @endphp
                <img src="{{ $src }}"
                     alt="Surat Dokter"
                     class="max-w-sm w-full rounded-xl object-contain cursor-zoom-in hover:opacity-90 transition shadow-sm"
                     onclick="openLightbox(this.src)">
            </div>
        </div>
        @endif

        {{-- Kuota cuti (khusus tipe cuti) --}}
        @if ($quota)
        <div class="rounded-2xl border border-blue-100 bg-blue-50 px-5 py-4">
            <p class="text-xs font-bold text-blue-700 mb-3">Kuota Cuti {{ $quota->year }}</p>
            <div class="flex items-center gap-6">
                <div class="text-center">
                    <p class="text-2xl font-bold text-blue-700">{{ $quota->quota_days }}</p>
                    <p class="text-[10px] text-blue-500 mt-0.5">Total Kuota</p>
                </div>
                <div class="h-8 w-px bg-blue-200"></div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-slate-700">{{ $quota->quota_days - $quota->remaining_days }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">Terpakai</p>
                </div>
                <div class="h-8 w-px bg-blue-200"></div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-emerald-600">{{ $quota->remaining_days }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">Sisa</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Panel kanan: status + aksi --}}
    <div class="space-y-4">

        {{-- Status --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-5">
            <p class="text-xs font-bold text-slate-700 mb-3">Status Pengajuan</p>
            @if ($employeeRequest->status === 'pending')
                <div class="flex items-center gap-2 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3">
                    <span class="size-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span class="text-sm font-semibold text-amber-700">Menunggu Persetujuan</span>
                </div>
            @elseif ($employeeRequest->status === 'approved')
                <div class="flex items-center gap-2 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    <span class="text-sm font-semibold text-emerald-700">Disetujui</span>
                </div>
                <p class="text-xs text-slate-400 mt-2">
                    Oleh <span class="font-semibold text-slate-600">{{ $employeeRequest->approver?->name }}</span>
                    · {{ $employeeRequest->approved_at?->translatedFormat('d M Y, H:i') }}
                </p>
            @else
                <div class="flex items-center gap-2 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3">
                    <span class="size-2 rounded-full bg-rose-400"></span>
                    <span class="text-sm font-semibold text-rose-700">Ditolak</span>
                </div>
                <p class="text-xs text-slate-400 mt-2">
                    Oleh <span class="font-semibold text-slate-600">{{ $employeeRequest->approver?->name }}</span>
                    · {{ $employeeRequest->approved_at?->translatedFormat('d M Y, H:i') }}
                </p>
            @endif

            @if ($employeeRequest->admin_notes)
                <div class="mt-3 rounded-xl bg-slate-50 border border-slate-100 px-4 py-3">
                    <p class="text-[10px] font-semibold text-slate-400 mb-1">Catatan Admin</p>
                    <p class="text-xs text-slate-700">{{ $employeeRequest->admin_notes }}</p>
                </div>
            @endif
        </div>

        {{-- Tombol approve/reject (hanya jika pending) --}}
        @if ($employeeRequest->isPending())
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-5 space-y-3">
            <p class="text-xs font-bold text-slate-700">Tindakan</p>

            {{-- Approve --}}
            <form method="POST" action="{{ route('admin.requests.approve', $employeeRequest) }}">
                @csrf @method('PATCH')
                <textarea name="admin_notes" rows="2"
                          placeholder="Catatan (opsional)..."
                          class="mb-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700 placeholder-slate-400 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100 resize-none"></textarea>
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600 transition shadow-sm">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                    Setujui Pengajuan
                </button>
            </form>

            {{-- Reject --}}
            <form method="POST" action="{{ route('admin.requests.reject', $employeeRequest) }}">
                @csrf @method('PATCH')
                <textarea name="admin_notes" rows="2" required
                          placeholder="Alasan penolakan (wajib)..."
                          class="mb-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700 placeholder-slate-400 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100 resize-none"></textarea>
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-500 hover:text-white hover:border-rose-500 transition">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Tolak Pengajuan
                </button>
            </form>
        </div>
        @endif
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox"
     class="fixed inset-0 z-[200] flex items-center justify-center bg-black/80 backdrop-blur-sm hidden"
     onclick="closeLightbox()">
    <div class="relative max-w-lg w-full mx-4" onclick="event.stopPropagation()">
        <img id="lightboxImg" src="" alt="" class="w-full rounded-2xl shadow-2xl object-contain max-h-[85vh]">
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
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>

@endsection
