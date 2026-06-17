@php
    $avatarColors = [
        'bg-indigo-100 text-indigo-700',
        'bg-emerald-100 text-emerald-700',
        'bg-violet-100 text-violet-700',
        'bg-rose-100 text-rose-700',
        'bg-amber-100 text-amber-700',
        'bg-sky-100 text-sky-700',
    ];
@endphp

<table class="min-w-full divide-y divide-slate-100 text-sm">
    <thead>
        <tr class="bg-slate-50/80">
            <th class="w-10 px-5 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">No</th>
            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Karyawan</th>
            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">ID &amp; Jabatan</th>
            <th class="px-5 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">Foto Wajah</th>
            <th class="px-5 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Terdaftar</th>
            <th class="px-5 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
        @forelse ($employees as $i => $employee)
        @php $color = $avatarColors[$i % count($avatarColors)]; @endphp
        <tr class="group transition-colors hover:bg-indigo-50/30">

            <td class="px-5 py-4 text-center text-xs font-medium text-slate-400">
                {{ $employees->firstItem() + $i }}
            </td>

            <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                    @if ($employee->profile_photo && file_exists($employee->profile_photo))
                        <img src="{{ route('admin.photos.profile', $employee) }}" alt="{{ $employee->name }}"
                             class="size-9 shrink-0 rounded-xl object-cover">
                    @else
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-xl text-sm font-bold {{ $color }}">
                            {{ strtoupper(substr($employee->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <a href="{{ route('admin.employees.show', $employee) }}"
                           class="font-semibold text-slate-800 transition-colors hover:text-indigo-700 hover:underline">
                            {{ $employee->name }}
                        </a>
                        <p class="mt-0.5 text-xs text-slate-400">{{ $employee->email }}</p>
                    </div>
                </div>
            </td>

            <td class="px-5 py-4">
                <p class="inline-block rounded-md bg-slate-100 px-2 py-1 font-mono text-xs font-semibold text-slate-600">
                    {{ $employee->employee_id ?? '—' }}
                </p>
                @if ($employee->jabatan)
                    <p class="mt-1 text-xs font-medium text-indigo-600">{{ $employee->jabatan }}</p>
                @else
                    <p class="mt-1 text-xs italic text-slate-300">Belum ada jabatan</p>
                @endif
                @if ($employee->employeeType)
                    <span class="mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold
                        {{ $employee->employeeType->isFixed() ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $employee->employeeType->name }}
                    </span>
                @endif
                <p class="mt-0.5 text-xs text-slate-400">{{ $employee->phone ?? '—' }}</p>
            </td>

            <td class="px-5 py-4 text-center">
                @if ($employee->face_photo)
                    <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                        <svg class="size-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Terdaftar
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-400">
                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Belum
                    </span>
                @endif
            </td>

            <td class="px-5 py-4 text-center">
                @if ($employee->is_active)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                        Aktif
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-600">
                        <span class="size-1.5 animate-pulse rounded-full bg-amber-400"></span>
                        Nonaktif
                    </span>
                @endif
            </td>

            <td class="px-5 py-4">
                <p class="text-xs font-medium text-slate-600">{{ $employee->created_at->format('d M Y') }}</p>
                <p class="mt-0.5 text-[10px] text-slate-400">{{ $employee->created_at->diffForHumans() }}</p>
            </td>

            <td class="px-5 py-4">
                <div class="flex items-center justify-center gap-1 opacity-0 transition group-hover:opacity-100">

                    {{-- View detail --}}
                    <a href="{{ route('admin.employees.show', $employee) }}"
                       title="Lihat detail"
                       class="flex size-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-indigo-50 hover:text-indigo-600">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </a>

                    {{-- Activate / Deactivate --}}
                    @if ($employee->is_active)
                        <form method="POST"
                              action="{{ route('admin.employees.deactivate', $employee) }}"
                              class="confirm-form"
                              data-name="{{ $employee->name }}"
                              data-action="deactivate">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    title="Nonaktifkan akun"
                                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-rose-50 hover:text-rose-500">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                            </button>
                        </form>
                    @else
                        <form method="POST"
                              action="{{ route('admin.employees.activate', $employee) }}"
                              class="confirm-form"
                              data-name="{{ $employee->name }}"
                              data-action="activate">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    title="Aktifkan akun"
                                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-600">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                </svg>
                            </button>
                        </form>
                    @endif

                    {{-- Delete --}}
                    <form method="POST"
                          action="{{ route('admin.employees.destroy', $employee) }}"
                          class="confirm-form"
                          data-name="{{ $employee->name }}"
                          data-action="delete">
                        @csrf @method('DELETE')
                        <button type="submit"
                                title="Hapus karyawan"
                                class="flex size-8 items-center justify-center rounded-lg text-slate-300 transition hover:bg-red-50 hover:text-red-500">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                            </svg>
                        </button>
                    </form>

                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="py-20 text-center">
                <div class="flex flex-col items-center gap-3">
                    <div class="flex size-14 items-center justify-center rounded-2xl bg-slate-100">
                        <svg class="size-7 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Tidak ada karyawan ditemukan</p>
                        <p class="mt-1 text-xs text-slate-400">Coba ubah kata kunci atau filter pencarian</p>
                    </div>
                </div>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@if ($employees->hasPages())
    <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3">
        <p class="text-xs text-slate-400">
            Menampilkan <span class="font-semibold text-slate-600">{{ $employees->firstItem() }}–{{ $employees->lastItem() }}</span>
            dari <span class="font-semibold text-slate-600">{{ $employees->total() }}</span> karyawan
        </p>
        <div>{{ $employees->links() }}</div>
    </div>
@endif
