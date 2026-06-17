@php
    $avatarColors = [
        'bg-indigo-100 text-indigo-700',
        'bg-emerald-100 text-emerald-700',
        'bg-violet-100 text-violet-700',
        'bg-rose-100 text-rose-700',
        'bg-amber-100 text-amber-700',
        'bg-sky-100 text-sky-700',
    ];
    $parsedDate = \Carbon\Carbon::parse($date);
@endphp

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    {{-- Card header: title + export --}}
    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rekap Absensi</p>
        <a id="exportBtn"
           href="{{ route('admin.attendance.export', ['date' => $date, 'search' => request('search')]) }}"
           class="flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            Export CSV
        </a>
    </div>
    <table class="min-w-full divide-y divide-slate-100 text-sm">
        <thead>
            <tr class="bg-slate-50/80">
                <th class="w-10 px-5 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">No</th>
                <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Karyawan</th>
                <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tipe</th>
                <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Waktu</th>
                <th class="px-5 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ketepatan</th>
                <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Lokasi</th>
                <th class="px-5 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">Wajah</th>
                <th class="px-5 py-3.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">GPS</th>
                <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Catatan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($attendances as $i => $record)
            @php $color = $avatarColors[$i % count($avatarColors)]; @endphp
            <tr class="group transition-colors hover:bg-indigo-50/30">

                <td class="px-5 py-4 text-center text-xs font-medium text-slate-400">
                    {{ $attendances->firstItem() + $i }}
                </td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $color }}">
                            {{ strtoupper(substr($record->user->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">{{ $record->user->name }}</p>
                            @if ($record->user->jabatan)
                                <p class="mt-0.5 text-xs font-medium text-indigo-500">{{ $record->user->jabatan }}</p>
                            @endif
                            <p class="mt-0.5 font-mono text-[10px] text-slate-400">{{ $record->user->employee_id }}</p>
                        </div>
                    </div>
                </td>

                <td class="px-5 py-4">
                    @if ($record->type === 'check_in')
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                            <svg class="size-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                            </svg>
                            Check In
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-violet-200 bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700">
                            <svg class="size-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                            </svg>
                            Check Out
                        </span>
                    @endif
                </td>

                <td class="px-5 py-4">
                    <p class="font-mono text-sm font-semibold text-slate-800">{{ $record->created_at->format('H:i') }}</p>
                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $record->created_at->diffForHumans() }}</p>
                </td>

                <td class="px-5 py-4 text-center">
                    @if ($record->type === 'check_in')
                        @if ($record->is_late)
                            <span class="inline-flex items-center gap-1 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-600"
                                  title="Terlambat {{ $record->late_minutes }} menit">
                                <span class="size-1.5 animate-pulse rounded-full bg-rose-400"></span>
                                Telat {{ $record->late_minutes }}m
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                Tepat Waktu
                            </span>
                        @endif
                    @else
                        <span class="text-xs text-slate-300">—</span>
                    @endif
                </td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-1.5 text-xs text-slate-600">
                        <svg class="size-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        {{ $record->officeLocation->name ?? '—' }}
                    </div>
                </td>

                <td class="px-5 py-4 text-center">
                    @if ($record->is_face_verified)
                        <span class="inline-flex size-7 items-center justify-center rounded-full bg-emerald-100" title="Wajah cocok">
                            <svg class="size-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </span>
                    @else
                        <span class="inline-flex size-7 items-center justify-center rounded-full bg-rose-100" title="Wajah gagal">
                            <svg class="size-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                    @endif
                </td>

                <td class="px-5 py-4 text-center">
                    @if ($record->is_location_verified)
                        <span class="inline-flex size-7 items-center justify-center rounded-full bg-emerald-100" title="Dalam radius">
                            <svg class="size-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </span>
                    @else
                        <span class="inline-flex size-7 items-center justify-center rounded-full bg-rose-100" title="Di luar radius">
                            <svg class="size-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                    @endif
                </td>

                <td class="max-w-[160px] truncate px-5 py-4 text-xs text-slate-400">
                    {{ $record->notes ?: '—' }}
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="9" class="py-20 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div class="flex size-14 items-center justify-center rounded-2xl bg-slate-100">
                            <svg class="size-7 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Tidak ada data absensi</p>
                            <p class="mt-1 text-xs text-slate-400">untuk {{ $parsedDate->translatedFormat('l, d F Y') }}</p>
                        </div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($attendances->hasPages())
        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3">
            <p class="text-xs text-slate-400">
                Menampilkan <span class="font-semibold text-slate-600">{{ $attendances->firstItem() }}–{{ $attendances->lastItem() }}</span>
                dari <span class="font-semibold text-slate-600">{{ $attendances->total() }}</span> record
            </p>
            <div>{{ $attendances->links() }}</div>
        </div>
    @endif
</div>
