@extends('admin.layouts.app')

@section('title', 'Izin & Cuti')
@section('heading', 'Izin & Cuti')

@section('content')

@php
    use App\Models\EmployeeRequest;

    $currentType   = request('type', '');
    $currentStatus = request('status', '');

    $countAll      = EmployeeRequest::count();
    $countPending  = EmployeeRequest::where('status', 'pending')->count();
    $countApproved = EmployeeRequest::where('status', 'approved')->count();
    $countRejected = EmployeeRequest::where('status', 'rejected')->count();

    $typeOptions = [
        ''       => ['label' => 'Semua Tipe',  'dot' => 'bg-slate-400'],
        'cuti'   => ['label' => 'Cuti',         'dot' => 'bg-blue-500'],
        'izin'   => ['label' => 'Izin',         'dot' => 'bg-violet-500'],
        'sakit'  => ['label' => 'Sakit',        'dot' => 'bg-rose-500'],
        'lembur' => ['label' => 'Lembur',       'dot' => 'bg-amber-500'],
    ];
@endphp

{{-- Page Header --}}
<div class="mb-6 flex items-start justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Izin & Cuti</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola pengajuan izin, cuti, sakit, dan lembur karyawan</p>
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
        ''         => ['label' => 'Semua',     'count' => $countAll],
        'pending'  => ['label' => 'Pending',   'count' => $countPending],
        'approved' => ['label' => 'Disetujui', 'count' => $countApproved],
        'rejected' => ['label' => 'Ditolak',   'count' => $countRejected],
    ];
@endphp
<div class="mb-4 flex flex-wrap items-center gap-1">
    @foreach ($tabs as $val => $tab)
        @php
            $isActive = $currentStatus === $val;
            $href = route('admin.requests.index', array_filter([
                'status' => $val,
                'type'   => $currentType,
                'search' => request('search'),
            ], fn ($v) => $v !== ''));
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

{{-- Type Chip Row --}}
<div class="mb-5 flex flex-wrap items-center gap-2">
    @foreach ($typeOptions as $val => $opt)
        @php
            $isActiveType = $currentType === $val;
            $typeHref = route('admin.requests.index', array_filter([
                'type'   => $val,
                'status' => $currentStatus,
                'search' => request('search'),
            ], fn ($v) => $v !== ''));
        @endphp
        <a href="{{ $typeHref }}"
           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold transition-colors
                  {{ $isActiveType
                      ? 'bg-slate-800 text-white'
                      : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            <span class="size-1.5 rounded-full {{ $isActiveType ? 'bg-white/60' : $opt['dot'] }}"></span>
            {{ $opt['label'] }}
        </a>
    @endforeach
</div>

{{-- Table Card --}}
<div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">

    {{-- Card Header with Search --}}
    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Daftar Pengajuan</p>
        <form method="GET" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <input type="hidden" name="type" value="{{ $currentType }}">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama karyawan..."
                class="h-8 w-52 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 placeholder-slate-400 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100"
            >
            @if (request()->hasAny(['search', 'type', 'status']))
                <a href="{{ route('admin.requests.index') }}"
                   class="flex h-8 items-center gap-1 rounded-xl border border-slate-200 px-3 text-xs text-slate-400 hover:bg-slate-50 transition">
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reset
                </a>
            @endif
        </form>
    </div>

    <table class="min-w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50/70 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                <th class="px-5 py-3 text-left">Karyawan</th>
                <th class="px-5 py-3 text-center">Tipe</th>
                <th class="px-5 py-3 text-left">Tanggal</th>
                <th class="px-5 py-3 text-left">Alasan</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $req)
            <tr class="group border-b border-slate-50 hover:bg-indigo-50/30 transition-colors">

                <td class="px-5 py-3.5">
                    <a href="{{ route('admin.employees.show', $req->user) }}"
                       class="font-semibold text-slate-800 hover:text-indigo-700 transition-colors">
                        {{ $req->user->name }}
                    </a>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $req->user->employee_id }}</p>
                </td>

                <td class="px-5 py-3.5 text-center">
                    @php
                        $typeStyle = match($req->type) {
                            'cuti'   => 'bg-blue-50 text-blue-700 border-blue-200',
                            'izin'   => 'bg-violet-50 text-violet-700 border-violet-200',
                            'sakit'  => 'bg-rose-50 text-rose-600 border-rose-200',
                            'lembur' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default  => 'bg-slate-50 text-slate-600 border-slate-200',
                        };
                        $typeLabel = match($req->type) {
                            'cuti'   => 'Cuti',
                            'izin'   => 'Izin',
                            'sakit'  => 'Sakit',
                            'lembur' => 'Lembur',
                            default  => ucfirst($req->type),
                        };
                    @endphp
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $typeStyle }}">
                        {{ $typeLabel }}
                    </span>
                </td>

                <td class="px-5 py-3.5">
                    <p class="text-xs font-medium text-slate-700">
                        {{ $req->start_date->translatedFormat('d M Y') }}
                        @if ($req->end_date && $req->end_date->ne($req->start_date))
                            &ndash; {{ $req->end_date->translatedFormat('d M Y') }}
                        @endif
                    </p>
                    @if ($req->type === 'lembur' && $req->started_at)
                        <p class="text-[10px] text-slate-400 mt-0.5 font-mono">
                            {{ $req->started_at->format('H:i') }}
                            @if ($req->ended_at) &ndash; {{ $req->ended_at->format('H:i') }} @else &ndash; … @endif
                            @if ($req->overtime_duration_formatted)
                                <span class="text-indigo-500">({{ $req->overtime_duration_formatted }})</span>
                            @endif
                        </p>
                    @endif
                </td>

                <td class="px-5 py-3.5 max-w-xs">
                    <p class="text-xs text-slate-600 truncate">{{ $req->reason }}</p>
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
                    <div class="flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('admin.requests.show', $req) }}"
                           title="Lihat Detail"
                           class="inline-flex items-center justify-center size-8 rounded-lg border border-slate-200 bg-white text-slate-400 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-600 transition">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-20 text-center">
                    <svg class="mx-auto mb-3 size-10 text-slate-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                    </svg>
                    <p class="text-sm font-medium text-slate-400">Tidak ada pengajuan ditemukan</p>
                    @if (request()->hasAny(['search', 'type', 'status']))
                        <a href="{{ route('admin.requests.index') }}"
                           class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-200 transition">
                            Reset filter
                        </a>
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($requests->hasPages())
        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3">
            <p class="text-xs text-slate-400">
                Menampilkan
                <span class="font-semibold text-slate-600">{{ $requests->firstItem() }}&ndash;{{ $requests->lastItem() }}</span>
                dari <span class="font-semibold text-slate-600">{{ $requests->total() }}</span> pengajuan
            </p>
            <div>{{ $requests->withQueryString()->links() }}</div>
        </div>
    @endif
</div>

@endsection
