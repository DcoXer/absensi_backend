@php
    $isToday     = $date === today()->toDateString();
    $isYesterday = $date === today()->subDay()->toDateString();
    $parsedDate  = \Carbon\Carbon::parse($date);
@endphp

{{-- Date heading --}}
<div class="mb-3 flex items-center gap-3">
    <div class="flex items-center gap-2">
        @if ($isToday)
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 border border-emerald-200 px-3 py-1 text-xs font-semibold text-emerald-700">
                <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Hari Ini
            </span>
        @elseif ($isYesterday)
            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600">
                Kemarin
            </span>
        @endif
        <span class="text-base font-semibold text-slate-800">
            {{ $parsedDate->translatedFormat('l, d F Y') }}
        </span>
    </div>
</div>

{{-- Table --}}
<div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead>
            <tr class="bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                <th class="px-5 py-3.5 text-left">Karyawan</th>
                <th class="px-5 py-3.5 text-left">Tipe</th>
                <th class="px-5 py-3.5 text-left">Waktu</th>
                <th class="px-5 py-3.5 text-center">Status</th>
                <th class="px-5 py-3.5 text-left">Lokasi Kantor</th>
                <th class="px-5 py-3.5 text-center">Wajah</th>
                <th class="px-5 py-3.5 text-center">GPS</th>
                <th class="px-5 py-3.5 text-left">Catatan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($attendances as $record)
            <tr class="group hover:bg-slate-50/60 transition-colors">

                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-xs font-bold text-indigo-700">
                            {{ strtoupper(substr($record->user->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">{{ $record->user->name }}</p>
                            <p class="text-[10px] font-mono text-slate-400">{{ $record->user->employee_id }}</p>
                        </div>
                    </div>
                </td>

                <td class="px-5 py-3.5">
                    @if ($record->type === 'check_in')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-2.5 py-1 text-xs font-semibold text-blue-700">
                            <svg class="size-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                            </svg>
                            Check In
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-50 border border-violet-200 px-2.5 py-1 text-xs font-semibold text-violet-700">
                            <svg class="size-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                            </svg>
                            Check Out
                        </span>
                    @endif
                </td>

                <td class="px-5 py-3.5">
                    <p class="font-mono text-sm font-semibold text-slate-800">{{ $record->created_at->format('H:i') }}</p>
                    <p class="text-[10px] text-slate-400">{{ $record->created_at->format('s') }}s</p>
                </td>

                <td class="px-5 py-3.5 text-center">
                    @if ($record->type === 'check_in')
                        @if ($record->is_late)
                            <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2.5 py-1 text-[11px] font-semibold text-rose-600"
                                  title="Terlambat {{ $record->late_minutes }} menit">
                                <span class="size-1.5 rounded-full bg-rose-400 animate-pulse"></span>
                                Telat {{ $record->late_minutes }}m
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                Tepat Waktu
                            </span>
                        @endif
                    @else
                        <span class="text-slate-300 text-xs">—</span>
                    @endif
                </td>

                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-1.5 text-slate-600 text-xs">
                        <svg class="size-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        {{ $record->officeLocation->name ?? '—' }}
                    </div>
                </td>

                <td class="px-5 py-3.5 text-center">
                    @if ($record->is_face_verified)
                        <span class="inline-flex items-center justify-center size-7 rounded-full bg-emerald-100" title="Wajah cocok">
                            <svg class="size-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </span>
                    @else
                        <span class="inline-flex items-center justify-center size-7 rounded-full bg-rose-100" title="Wajah gagal">
                            <svg class="size-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                    @endif
                </td>

                <td class="px-5 py-3.5 text-center">
                    @if ($record->is_location_verified)
                        <span class="inline-flex items-center justify-center size-7 rounded-full bg-emerald-100" title="Dalam radius">
                            <svg class="size-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </span>
                    @else
                        <span class="inline-flex items-center justify-center size-7 rounded-full bg-rose-100" title="Di luar radius">
                            <svg class="size-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                    @endif
                </td>

                <td class="px-5 py-3.5 text-xs text-slate-400 max-w-[160px] truncate">
                    {{ $record->notes ?: '—' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-5 py-16 text-center">
                    <div class="flex flex-col items-center gap-2">
                        <div class="size-12 rounded-2xl bg-slate-100 flex items-center justify-center">
                            <svg class="size-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-500">Tidak ada data absensi</p>
                        <p class="text-xs text-slate-400">untuk {{ $parsedDate->translatedFormat('l, d F Y') }}</p>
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
