<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji — {{ $salaryRecord->user->name }} — {{ $salaryRecord->periodLabel() }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            font-size: 13px;
            line-height: 1.5;
        }

        /* ── Screen wrapper ── */
        .screen-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 32px 16px;
            gap: 20px;
        }

        /* ── Action bar (screen only) ── */
        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            max-width: 720px;
        }
        .action-bar a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: white;
            transition: background .15s;
        }
        .action-bar a:hover { background: #f1f5f9; }
        .action-bar .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            background: #4f46e5;
            padding: 8px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: background .15s;
        }
        .action-bar .btn-print:hover { background: #4338ca; }

        /* ── Slip card ── */
        .slip {
            width: 100%;
            max-width: 720px;
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 24px rgba(0,0,0,.07);
            overflow: hidden;
        }

        /* Header gradient */
        .slip-header {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 50%, #818cf8 100%);
            padding: 28px 32px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .slip-header .company { }
        .slip-header .company-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.3px;
        }
        .slip-header .company-sub {
            font-size: 11px;
            opacity: .7;
            margin-top: 2px;
        }
        .slip-header .slip-meta {
            text-align: right;
        }
        .slip-header .slip-title {
            font-size: 13px;
            font-weight: 600;
            opacity: .85;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        .slip-header .slip-period {
            font-size: 18px;
            font-weight: 700;
            margin-top: 2px;
        }
        .slip-header .slip-status {
            margin-top: 8px;
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 99px;
            background: rgba(255,255,255,.2);
        }
        .slip-status.paid {
            background: rgba(16,185,129,.3);
        }

        /* Employee info */
        .slip-employee {
            padding: 20px 32px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .emp-avatar {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 15px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .emp-info { flex: 1; }
        .emp-name { font-size: 16px; font-weight: 700; color: #0f172a; }
        .emp-id   { font-size: 12px; color: #94a3b8; margin-top: 1px; }
        .emp-meta {
            display: flex;
            gap: 20px;
            margin-top: 4px;
        }
        .emp-meta span {
            font-size: 12px;
            color: #64748b;
        }
        .emp-meta strong { color: #334155; }

        /* Salary summary */
        .slip-summary {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            border-bottom: 1px solid #f1f5f9;
        }
        .summary-cell {
            padding: 18px 24px;
            border-right: 1px solid #f1f5f9;
        }
        .summary-cell:last-child { border-right: none; }
        .summary-label { font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; }
        .summary-value { font-size: 18px; font-weight: 800; color: #0f172a; margin-top: 4px; }
        .summary-value.accent { color: #f97316; }
        .summary-value.total { color: #4f46e5; font-size: 20px; }
        .summary-sub { font-size: 11px; color: #94a3b8; margin-top: 2px; }

        /* Breakdown table */
        .slip-section { padding: 20px 32px; }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 12px;
        }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #f8fafc; }
        th {
            text-align: left;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .4px;
            border-bottom: 1px solid #e2e8f0;
        }
        th.right, td.right { text-align: right; }
        th.center, td.center { text-align: center; }
        tbody tr { border-bottom: 1px solid #f1f5f9; }
        tbody tr:last-child { border-bottom: none; }
        td { padding: 8px 12px; color: #334155; }
        .tag {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 600;
        }
        .tag-in  { background: #ecfdf5; color: #059669; }
        .tag-out { background: #f8fafc; color: #64748b; }
        .tag-ot  { background: #fff7ed; color: #ea580c; }
        .text-muted { color: #cbd5e1; }

        /* Totals box */
        .slip-totals {
            margin: 0 32px 24px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }
        .totals-row:last-child { border-bottom: none; }
        .totals-row.final {
            background: #4f46e5;
            color: white;
        }
        .totals-row.final .label { font-weight: 700; font-size: 14px; }
        .totals-row.final .val   { font-weight: 800; font-size: 16px; }
        .totals-row .label { color: #64748b; }
        .totals-row .val   { font-weight: 700; color: #0f172a; }

        /* Footer */
        .slip-footer {
            padding: 16px 32px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .slip-footer .note { font-size: 11px; color: #94a3b8; }
        .slip-footer .paid-stamp {
            border: 2px solid #10b981;
            color: #10b981;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 14px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: .7;
        }

        /* ── Print styles ── */
        @media print {
            body { background: white; }
            .screen-wrapper { padding: 0; background: white; }
            .action-bar { display: none !important; }
            .slip {
                border: none;
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }
            tbody tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

<div class="screen-wrapper">

    {{-- Action bar --}}
    <div class="action-bar">
        <a href="{{ route('admin.salary.show', $salaryRecord) }}">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Kembali
        </a>
        <button class="btn-print" onclick="window.print()">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/>
            </svg>
            Cetak / Simpan PDF
        </button>
    </div>

    {{-- Slip --}}
    <div class="slip">

        {{-- Header --}}
        <div class="slip-header">
            <div class="company">
                <div class="company-name">Absensi</div>
                <div class="company-sub">Sistem Manajemen Kehadiran</div>
            </div>
            <div class="slip-meta">
                <div class="slip-title">Slip Gaji</div>
                <div class="slip-period">{{ $salaryRecord->periodLabel() }}</div>
                <span class="slip-status {{ $salaryRecord->status === 'paid' ? 'paid' : '' }}">
                    {{ $salaryRecord->status === 'paid' ? 'LUNAS' : 'DRAFT' }}
                </span>
            </div>
        </div>

        {{-- Employee info --}}
        <div class="slip-employee">
            <div class="emp-avatar">{{ strtoupper(substr($salaryRecord->user->name, 0, 2)) }}</div>
            <div class="emp-info">
                <div class="emp-name">{{ $salaryRecord->user->name }}</div>
                <div class="emp-id">ID Karyawan: {{ $salaryRecord->user->employee_id }}</div>
                <div class="emp-meta">
                    <span>Email: <strong>{{ $salaryRecord->user->email }}</strong></span>
                    @if($salaryRecord->paid_at)
                        <span>Dibayar: <strong>{{ $salaryRecord->paid_at->format('d M Y') }}</strong></span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Summary strip --}}
        <div class="slip-summary">
            <div class="summary-cell">
                <div class="summary-label">Hari Hadir</div>
                <div class="summary-value">{{ $salaryRecord->total_present_days }}</div>
                <div class="summary-sub">hari dalam periode</div>
            </div>
            <div class="summary-cell">
                <div class="summary-label">Jam Lembur</div>
                <div class="summary-value accent">
                    {{ $salaryRecord->total_overtime_minutes > 0 ? number_format($salaryRecord->overtimeHours(), 1).' jam' : '—' }}
                </div>
                <div class="summary-sub">melebihi {{ substr($settings->work_end_time, 0, 5) }}</div>
            </div>
            <div class="summary-cell">
                <div class="summary-label">Total Gaji</div>
                <div class="summary-value total">Rp {{ number_format($salaryRecord->total_salary, 0, ',', '.') }}</div>
                <div class="summary-sub">termasuk lembur</div>
            </div>
        </div>

        {{-- Breakdown table --}}
        @if($breakdown->isNotEmpty())
        <div class="slip-section">
            <div class="section-title">Rincian Kehadiran</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="center">Check-in</th>
                        <th class="center">Check-out</th>
                        <th class="center">Lembur</th>
                        <th class="right">Gaji Pokok</th>
                        <th class="right">Lembur</th>
                        <th class="right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($breakdown as $day)
                    @php
                        $overtimePay = ($day['overtime_minutes'] / 60) * (float)$salaryRecord->overtime_rate_per_hour;
                        $dailyPay    = (float)$salaryRecord->daily_rate + $overtimePay;
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight:600;color:#0f172a">
                                {{ \Carbon\Carbon::parse($day['date'])->format('d M Y') }}
                            </div>
                            <div style="font-size:11px;color:#94a3b8">
                                {{ \Carbon\Carbon::parse($day['date'])->translatedFormat('l') }}
                            </div>
                        </td>
                        <td class="center"><span class="tag tag-in">{{ $day['check_in'] }}</span></td>
                        <td class="center">
                            @if($day['check_out'])
                                <span class="tag tag-out">{{ $day['check_out'] }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="center">
                            @if($day['overtime_minutes'] > 0)
                                @php $h = floor($day['overtime_minutes']/60); $m = $day['overtime_minutes']%60; @endphp
                                <span class="tag tag-ot">{{ $h > 0 ? $h.'j ' : '' }}{{ $m > 0 ? $m.'m' : '' }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="right" style="font-size:12px">Rp {{ number_format((float)$salaryRecord->daily_rate, 0, ',', '.') }}</td>
                        <td class="right" style="font-size:12px;color:#f97316">
                            {{ $overtimePay > 0 ? 'Rp '.number_format($overtimePay, 0, ',', '.') : '—' }}
                        </td>
                        <td class="right" style="font-weight:700">Rp {{ number_format($dailyPay, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Totals --}}
        <div class="slip-totals">
            <div class="totals-row">
                <span class="label">Gaji pokok ({{ $salaryRecord->total_present_days }} hari × Rp {{ number_format($salaryRecord->daily_rate, 0, ',', '.') }})</span>
                <span class="val">Rp {{ number_format($salaryRecord->base_salary, 0, ',', '.') }}</span>
            </div>
            @if($salaryRecord->overtime_salary > 0)
            <div class="totals-row">
                <span class="label">Uang lembur ({{ number_format($salaryRecord->overtimeHours(), 2) }} jam × Rp {{ number_format($salaryRecord->overtime_rate_per_hour, 0, ',', '.') }})</span>
                <span class="val" style="color:#f97316">Rp {{ number_format($salaryRecord->overtime_salary, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="totals-row final">
                <span class="label">Total Gaji Diterima</span>
                <span class="val">Rp {{ number_format($salaryRecord->total_salary, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Footer --}}
        <div class="slip-footer">
            <div class="note">
                Dokumen ini digenerate otomatis pada {{ now()->translatedFormat('d F Y, H:i') }} WIB<br>
                Jam kerja normal: {{ substr($settings->work_start_time, 0, 5) }} – {{ substr($settings->work_end_time, 0, 5) }}
            </div>
            @if($salaryRecord->status === 'paid')
                <div class="paid-stamp">Lunas</div>
            @endif
        </div>

    </div>
</div>

</body>
</html>
