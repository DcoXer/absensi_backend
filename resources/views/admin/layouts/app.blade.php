<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f172a">
    <title>@yield('title') — Absensi</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-sans antialiased">
<div class="flex h-full">

    {{-- ── Sidebar ── --}}
    <aside class="flex w-64 shrink-0 flex-col"
           style="background: linear-gradient(160deg, #1e293b 0%, #0f172a 100%)">

        {{-- Logo --}}
        <div class="flex h-16 items-center gap-3 px-5 border-b border-white/10">
            <div class="flex size-8 items-center justify-center rounded-lg bg-indigo-500 shadow-lg">
                <svg class="size-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-white leading-none">Absensi</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Admin Panel</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-5 space-y-0.5">
            @php
                $pendingRequestsBadge    = \App\Models\EmployeeRequest::where('status', 'pending')->count();
                $pendingFaceRequestBadge = \App\Models\FacePhotoRequest::where('status', 'pending')->count();

                $navItems = [
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'match' => 'admin.dashboard', 'badge' => 0, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>'],
                    ['route' => 'admin.employees.index', 'label' => 'Karyawan', 'match' => ['admin.employees.*', 'admin.face-requests.*', 'admin.leave-quota.*'], 'badge' => 0, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>'],
                    ['route' => 'admin.jabatan.index', 'label' => 'Jabatan', 'match' => 'admin.jabatan.*', 'badge' => 0, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/>'],
['route' => 'admin.attendance.index', 'label' => 'Absensi', 'match' => 'admin.attendance.*', 'badge' => 0, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z"/>'],
                    ['route' => 'admin.requests.index', 'label' => 'Pengajuan', 'match' => 'admin.requests.*', 'badge' => $pendingRequestsBadge, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>'],
                    ['route' => 'admin.salary.index', 'label' => 'Gaji', 'match' => 'admin.salary.*', 'badge' => 0, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>'],
                    ['route' => 'admin.settings.index', 'label' => 'Pengaturan', 'match' => ['admin.settings.*', 'admin.office-locations.*'], 'badge' => 0, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 010-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>'],
                ];
            @endphp

            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-150
                          {{ $active ? 'bg-indigo-500/20 text-indigo-300 border-l-2 border-indigo-400 pl-[10px]' : 'text-slate-400 hover:bg-white/5 hover:text-white border-l-2 border-transparent pl-[10px]' }}">
                    <svg class="size-4.5 shrink-0 {{ $active ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300' }}"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        {!! $item['icon'] !!}
                    </svg>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if (!empty($item['badge']) && $item['badge'] > 0)
                        <span class="flex size-5 items-center justify-center rounded-full bg-amber-400 text-[10px] font-bold text-slate-900">
                            {{ $item['badge'] > 99 ? '99+' : $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- User / Logout --}}
        <div class="border-t border-white/10 p-3">
            <div class="flex items-center gap-3 rounded-lg px-3 py-2.5 mb-1">
                <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-indigo-500/30 text-xs font-bold text-indigo-300">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-xs font-medium text-slate-400 hover:bg-white/5 hover:text-red-400 transition-colors">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main ── --}}
    <div class="flex flex-1 flex-col min-w-0 overflow-hidden">

        {{-- Topbar --}}
        <header class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-6 shadow-sm">
            <div>
                <h1 class="text-base font-semibold text-slate-800">@yield('heading')</h1>
                <p class="text-xs text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                    <span class="size-1.5 rounded-full bg-green-500 animate-pulse"></span>
                    Online
                </span>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>

</div>

{{-- ── Toast notifications ── --}}
<div id="toastContainer" class="fixed top-5 right-5 z-[100] flex flex-col gap-2 pointer-events-none">
    @if (session('success'))
        <div class="toast-item pointer-events-auto flex items-center gap-3 rounded-2xl border border-emerald-200 bg-white px-4 py-3.5 shadow-xl min-w-72 max-w-sm -translate-y-2 opacity-0 transition-all duration-300"
             data-type="success">
            <div class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100">
                <svg class="size-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                </svg>
            </div>
            <p class="flex-1 text-sm font-medium text-slate-800">{{ session('success') }}</p>
            <button class="toast-close flex size-6 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif
    @if (session('error'))
        <div class="toast-item pointer-events-auto flex items-center gap-3 rounded-2xl border border-rose-200 bg-white px-4 py-3.5 shadow-xl min-w-72 max-w-sm -translate-y-2 opacity-0 transition-all duration-300"
             data-type="error">
            <div class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-rose-100">
                <svg class="size-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <p class="flex-1 text-sm font-medium text-slate-800">{{ session('error') }}</p>
            <button class="toast-close flex size-6 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif
</div>

<script>
/* ─────────────────────────────────────────────────────────────
   initDropdown — reusable custom dropdown helper
───────────────────────────────────────────────────────────── */
function initDropdown(ids, onSelect) {
    var trigger = document.getElementById(ids.triggerId);
    var panel   = document.getElementById(ids.panelId);
    var chevron = document.getElementById(ids.chevronId);
    var label   = document.getElementById(ids.labelId);
    var input   = document.getElementById(ids.inputId);
    if (!trigger || !panel) { return; }

    function openDD()  { panel.classList.remove('hidden'); if (chevron) chevron.style.transform = 'rotate(180deg)'; }
    function closeDD() { panel.classList.add('hidden');    if (chevron) chevron.style.transform = ''; }

    trigger.addEventListener('click', function (e) { e.stopPropagation(); panel.classList.contains('hidden') ? openDD() : closeDD(); });

    document.querySelectorAll('.' + ids.optionClass).forEach(function (btn) {
        btn.addEventListener('click', function () {
            var val = btn.dataset.value, lbl = btn.dataset.label;
            if (input) input.value = val;
            if (label) label.textContent = lbl;
            document.querySelectorAll('.' + ids.optionClass).forEach(function (b) {
                b.classList.remove('bg-indigo-50', 'text-indigo-700', 'font-medium');
                b.classList.add('text-slate-700');
                var chk = b.querySelector('[data-dd-check]');
                if (chk) chk.remove();
            });
            btn.classList.add('bg-indigo-50', 'text-indigo-700', 'font-medium');
            btn.classList.remove('text-slate-700');
            var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('data-dd-check', ''); svg.setAttribute('class', 'ml-auto size-3.5 text-indigo-500 shrink-0');
            svg.setAttribute('fill', 'currentColor'); svg.setAttribute('viewBox', '0 0 20 20');
            var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('fill-rule', 'evenodd'); path.setAttribute('clip-rule', 'evenodd');
            path.setAttribute('d', 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z');
            svg.appendChild(path); btn.appendChild(svg);
            closeDD(); if (onSelect) onSelect(val, lbl);
        });
    });
    panel.addEventListener('click', function (e) { e.stopPropagation(); });
    document.addEventListener('click', function () { closeDD(); });
}

/* ─────────────────────────────────────────────────────────────
   showToast — programmatic toast notifications
   Usage: showToast('Berhasil disimpan')
          showToast('Gagal', 'error')
          showToast('Info', 'info')
          showToast('Perhatian', 'warning')
───────────────────────────────────────────────────────────── */
function showToast(message, type) {
    type = type || 'success';
    var cfg = {
        success: { border: 'border-emerald-200', icon: 'bg-emerald-100', svg: 'text-emerald-600', bar: 'bg-emerald-400', path: 'M4.5 12.75l6 6 9-13.5' },
        error:   { border: 'border-rose-200',    icon: 'bg-rose-100',    svg: 'text-rose-500',    bar: 'bg-rose-400',    path: 'M6 18L18 6M6 6l12 12' },
        warning: { border: 'border-amber-200',   icon: 'bg-amber-100',   svg: 'text-amber-600',   bar: 'bg-amber-400',   path: 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z' },
        info:    { border: 'border-indigo-200',  icon: 'bg-indigo-100',  svg: 'text-indigo-600',  bar: 'bg-indigo-400',  path: 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z' },
    };
    var c = cfg[type] || cfg.success;
    var toast = document.createElement('div');
    toast.className = 'toast-item pointer-events-auto flex items-center gap-3 rounded-2xl border bg-white px-4 py-3.5 shadow-xl min-w-72 max-w-sm -translate-y-2 opacity-0 transition-all duration-300 ' + c.border;
    toast.style.cssText = 'position:relative;overflow:hidden';
    toast.innerHTML =
        '<div class="flex size-8 shrink-0 items-center justify-center rounded-xl ' + c.icon + '">' +
            '<svg class="size-4 ' + c.svg + '" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">' +
                '<path stroke-linecap="round" stroke-linejoin="round" d="' + c.path + '"/>' +
            '</svg></div>' +
        '<p class="flex-1 text-sm font-medium text-slate-800">' + message + '</p>' +
        '<button class="toast-close flex size-6 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 transition">' +
            '<svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>' +
        '</button>';
    var bar = document.createElement('div');
    bar.className = 'absolute bottom-0 left-0 h-0.5 rounded-full transition-all ease-linear ' + c.bar;
    bar.style.width = '100%';
    toast.appendChild(bar);
    document.getElementById('toastContainer').appendChild(toast);
    requestAnimationFrame(function () { toast.classList.remove('-translate-y-2', 'opacity-0'); });
    var DURATION = 4000, start = null, dismissed = false;
    function dismiss() { if (dismissed) return; dismissed = true; toast.classList.add('-translate-y-2', 'opacity-0'); setTimeout(function () { toast.remove(); }, 300); }
    requestAnimationFrame(function tick(ts) { if (!start) start = ts; var e = ts - start; bar.style.width = Math.max(0, 100 - (e / DURATION) * 100) + '%'; if (e < DURATION && !dismissed) requestAnimationFrame(tick); else dismiss(); });
    toast.querySelector('.toast-close').addEventListener('click', dismiss);
}

/* ─────────────────────────────────────────────────────────────
   AppModal — global confirm / alert dialog
   Usage:
     AppModal.confirm({
       title:       'Hapus Data',
       message:     'Tindakan ini tidak dapat dibatalkan.',
       type:        'danger',          // 'danger' | 'warning' | 'info'
       confirmText: 'Ya, Hapus',
       cancelText:  'Batal',
       detail:      'ID #123',        // optional small badge
       onConfirm:   function() { ... }
     });

     // Shorthand — intercept any form submit:
     AppModal.confirmForm(formEl, { title, message, type, confirmText, detail });

     // Auto-bind via data attributes on a form:
     // <form data-confirm data-confirm-title="Hapus" data-confirm-message="..." data-confirm-type="danger" ...>
───────────────────────────────────────────────────────────── */
var AppModal = (function () {
    var THEMES = {
        danger: {
            accent:  'bg-rose-500',
            iconBg:  'bg-rose-100',
            iconFg:  'text-rose-500',
            btnCls:  'bg-rose-500 hover:bg-rose-600 focus:ring-rose-500/30 text-white',
            icon:    'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0',
        },
        warning: {
            accent:  'bg-amber-500',
            iconBg:  'bg-amber-100',
            iconFg:  'text-amber-500',
            btnCls:  'bg-amber-500 hover:bg-amber-600 focus:ring-amber-500/30 text-white',
            icon:    'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
        },
        info: {
            accent:  'bg-indigo-500',
            iconBg:  'bg-indigo-100',
            iconFg:  'text-indigo-500',
            btnCls:  'bg-indigo-600 hover:bg-indigo-500 focus:ring-indigo-500/30 text-white',
            icon:    'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
        },
    };

    var el = {};
    var pendingCb = null;
    var isOpen = false;

    function buildHTML() {
        var wrap = document.createElement('div');
        wrap.id = '_appModal';
        wrap.innerHTML = [
            '<div id="_appModalOverlay" class="fixed inset-0 z-[200] flex items-end sm:items-center justify-center p-4 sm:p-6"',
            '     style="opacity:0;pointer-events:none;transition:opacity .2s">',
            '  <div id="_appModalBd" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>',
            '  <div id="_appModalCard" class="relative w-full max-w-sm overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-900/10"',
            '       style="transform:scale(.95) translateY(8px);transition:transform .2s,opacity .2s;opacity:0">',
            '    <div id="_appModalAccent" class="h-1"></div>',
            '    <div class="p-6">',
            '      <div class="flex flex-col items-center text-center gap-4">',
            '        <div id="_appModalIconWrap" class="flex size-14 shrink-0 items-center justify-center rounded-2xl">',
            '          <svg id="_appModalIcon" class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d=""/></svg>',
            '        </div>',
            '        <div class="space-y-1.5">',
            '          <h3 id="_appModalTitle" class="text-base font-bold text-slate-800"></h3>',
            '          <p id="_appModalMsg" class="text-sm text-slate-500 leading-relaxed"></p>',
            '          <div id="_appModalDetail" class="mt-2 hidden"><span id="_appModalDetailBadge" class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold"></span></div>',
            '        </div>',
            '      </div>',
            '      <div class="mt-5 flex flex-col-reverse sm:flex-row gap-2">',
            '        <button id="_appModalCancel" class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300/50 transition">Batal</button>',
            '        <button id="_appModalConfirm" class="flex-1 rounded-xl px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 transition shadow-sm">Konfirmasi</button>',
            '      </div>',
            '    </div>',
            '  </div>',
            '</div>',
        ].join('');
        document.body.appendChild(wrap);

        el.overlay  = document.getElementById('_appModalOverlay');
        el.bd       = document.getElementById('_appModalBd');
        el.card     = document.getElementById('_appModalCard');
        el.accent   = document.getElementById('_appModalAccent');
        el.iconWrap = document.getElementById('_appModalIconWrap');
        el.icon     = document.getElementById('_appModalIcon').querySelector('path');
        el.title    = document.getElementById('_appModalTitle');
        el.msg      = document.getElementById('_appModalMsg');
        el.detail   = document.getElementById('_appModalDetail');
        el.badge    = document.getElementById('_appModalDetailBadge');
        el.cancel   = document.getElementById('_appModalCancel');
        el.confirm  = document.getElementById('_appModalConfirm');

        el.bd.addEventListener('click', close);
        el.cancel.addEventListener('click', close);
        el.confirm.addEventListener('click', function () {
            close();
            if (pendingCb) pendingCb();
        });
        document.addEventListener('keydown', function (e) {
            if (!isOpen) return;
            if (e.key === 'Escape') close();
            if (e.key === 'Enter')  { e.preventDefault(); close(); if (pendingCb) pendingCb(); }
        });
    }

    function open(opts) {
        if (!el.overlay) buildHTML();
        var theme = THEMES[opts.type] || THEMES.danger;

        // Apply theme
        el.accent.className   = 'h-1 ' + theme.accent;
        el.iconWrap.className = 'flex size-14 shrink-0 items-center justify-center rounded-2xl ' + theme.iconBg;
        el.icon.closest('svg').querySelector('path').setAttribute('d', theme.icon);
        el.icon.closest('svg').className = 'size-7 ' + theme.iconFg;
        el.confirm.className  = 'flex-1 rounded-xl px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 transition shadow-sm ' + theme.btnCls;

        // Content
        el.title.textContent   = opts.title   || 'Konfirmasi';
        el.msg.textContent     = opts.message || '';
        el.cancel.textContent  = opts.cancelText  || 'Batal';
        el.confirm.textContent = opts.confirmText || 'Konfirmasi';

        if (opts.detail) {
            el.badge.textContent  = opts.detail;
            el.badge.className    = 'inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold ' +
                (opts.type === 'danger' ? 'border-rose-200 bg-rose-50 text-rose-700' :
                 opts.type === 'warning' ? 'border-amber-200 bg-amber-50 text-amber-700' :
                 'border-indigo-200 bg-indigo-50 text-indigo-700');
            el.detail.classList.remove('hidden');
        } else {
            el.detail.classList.add('hidden');
        }

        pendingCb = opts.onConfirm || null;
        isOpen = true;

        el.overlay.style.opacity = '';
        el.overlay.style.pointerEvents = '';
        el.overlay.style.opacity = '0';
        el.overlay.style.pointerEvents = 'none';

        // Force reflow then animate in
        el.overlay.style.display = 'flex';
        el.overlay.style.pointerEvents = 'auto';
        requestAnimationFrame(function () {
            el.overlay.style.opacity = '1';
            el.card.style.transform = 'scale(1) translateY(0)';
            el.card.style.opacity   = '1';
        });
        setTimeout(function () { el.confirm.focus(); }, 220);
    }

    function close() {
        if (!isOpen) return;
        isOpen = false;
        el.overlay.style.opacity = '0';
        el.card.style.transform  = 'scale(.95) translateY(8px)';
        el.card.style.opacity    = '0';
        setTimeout(function () {
            el.overlay.style.display = 'none';
            pendingCb = null;
        }, 220);
    }

    // Auto-bind forms with [data-confirm] attribute
    document.addEventListener('DOMContentLoaded', function () {
        if (!el.overlay) buildHTML();
        el.overlay.style.display = 'none';

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.hasAttribute('data-confirm')) return;
            if (form._confirmed) { form._confirmed = false; return; }
            e.preventDefault();
            open({
                title:       form.dataset.confirmTitle   || 'Konfirmasi',
                message:     form.dataset.confirmMessage || 'Apakah Anda yakin?',
                type:        form.dataset.confirmType    || 'danger',
                confirmText: form.dataset.confirmOk      || 'Ya, Lanjutkan',
                cancelText:  form.dataset.confirmCancel  || 'Batal',
                detail:      form.dataset.confirmDetail  || '',
                onConfirm:   function () { form._confirmed = true; form.requestSubmit(); },
            });
        }, true);
    });

    return {
        confirm:     open,
        close:       close,
        confirmForm: function (form, opts) {
            opts.onConfirm = function () { form._confirmed = true; form.requestSubmit(); };
            open(opts);
        },
    };
}());
</script>

@stack('scripts')

<script>
/* ── Init session toasts ── */
(function () {
    document.querySelectorAll('.toast-item').forEach(function (toast) {
        requestAnimationFrame(function () { toast.classList.remove('-translate-y-2', 'opacity-0'); });
        var bar = document.createElement('div');
        bar.className = 'absolute bottom-0 left-0 h-0.5 rounded-full transition-all ease-linear ' +
            ({ error: 'bg-rose-400', warning: 'bg-amber-400', info: 'bg-indigo-400' }[toast.dataset.type] || 'bg-emerald-400');
        bar.style.width = '100%';
        toast.style.cssText += ';position:relative;overflow:hidden';
        toast.appendChild(bar);
        var DURATION = 4000, start = null, dismissed = false;
        function dismiss() { if (dismissed) return; dismissed = true; toast.classList.add('-translate-y-2', 'opacity-0'); setTimeout(function () { toast.remove(); }, 300); }
        requestAnimationFrame(function tick(ts) { if (!start) start = ts; var e = ts - start; bar.style.width = Math.max(0, 100 - (e / DURATION) * 100) + '%'; if (e < DURATION && !dismissed) requestAnimationFrame(tick); else dismiss(); });
        toast.querySelector('.toast-close').addEventListener('click', dismiss);
    });
}());
</script>

</body>
</html>
