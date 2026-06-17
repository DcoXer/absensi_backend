<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SalaryRecord;
use App\Models\SalarySettings;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);
        $search = $request->get('search', '');

        $base = SalaryRecord::where('period_year', $year)
            ->where('period_month', $month);

        if ($search) {
            $base->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('employee_id', 'like', "%{$search}%"));
        }

        // Aggregate totals from the full (unfiltered-by-page) query
        $totals = (clone $base)->selectRaw('
            COUNT(*) as total_count,
            SUM(base_salary) as base_salary,
            SUM(overtime_salary) as overtime_salary,
            SUM(total_salary) as total_salary,
            SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) as paid_count,
            SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft_count
        ')->first();

        $records = $base->with('user')
            ->orderBy('total_salary', 'desc')
            ->paginate(20)
            ->withQueryString();

        $settings = SalarySettings::current();

        return view('admin.salary.index', compact(
            'records', 'settings', 'year', 'month', 'search', 'totals'
        ));
    }

    public function settings(): View
    {
        $settings = SalarySettings::current();

        return view('admin.salary.settings', compact('settings'));
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'daily_rate' => 'required|numeric|min:0',
            'overtime_rate_per_hour' => 'required|numeric|min:0',
        ]);

        SalarySettings::current()->update($validated);

        return back()->with('success', 'Pengaturan gaji berhasil disimpan.');
    }

    public function calculate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2020|max:2099',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $year = (int) $validated['year'];
        $month = (int) $validated['month'];
        $settings = SalarySettings::current();

        $employees = User::with('employeeType')->where('role', 'employee')->where('is_active', true)->get();

        foreach ($employees as $employee) {
            $checkIns = Attendance::where('user_id', $employee->id)
                ->where('type', 'check_in')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->get();

            $totalDays = $checkIns->count();
            $totalOvertimeMinutes = 0;

            foreach ($checkIns as $checkIn) {
                $checkOut = Attendance::where('user_id', $employee->id)
                    ->where('type', 'check_out')
                    ->whereDate('created_at', $checkIn->created_at->toDateString())
                    ->first();

                if ($checkOut) {
                    $endTime = Carbon::parse(
                        $checkIn->created_at->toDateString().' '.$settings->work_end_time
                    );

                    if ($checkOut->created_at->gt($endTime)) {
                        $totalOvertimeMinutes += (int) $checkOut->created_at->diffInMinutes($endTime);
                    }
                }
            }

            $employeeType = $employee->employeeType;

            if ($employeeType?->isFixed()) {
                // Gaji tetap: nominal bulanan tidak bergantung pada kehadiran
                $baseSalary = (float) $employeeType->salary_amount;
            } else {
                // Harian: hari hadir × daily rate (per-type jika ada, otherwise global setting)
                $dailyRate = $employeeType ? (float) $employeeType->salary_amount : (float) $settings->daily_rate;
                $baseSalary = $totalDays * $dailyRate;
            }

            $totalOvertimeHours = $totalOvertimeMinutes / 60;
            $overtimeSalary = $totalOvertimeHours * (float) $settings->overtime_rate_per_hour;

            SalaryRecord::updateOrCreate(
                [
                    'user_id' => $employee->id,
                    'period_year' => $year,
                    'period_month' => $month,
                ],
                [
                    'total_present_days' => $totalDays,
                    'total_overtime_minutes' => $totalOvertimeMinutes,
                    'daily_rate' => $settings->daily_rate,
                    'overtime_rate_per_hour' => $settings->overtime_rate_per_hour,
                    'base_salary' => $baseSalary,
                    'overtime_salary' => $overtimeSalary,
                    'total_salary' => $baseSalary + $overtimeSalary,
                    'status' => 'draft',
                ]
            );
        }

        $label = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        return redirect()
            ->route('admin.salary.index', ['year' => $year, 'month' => $month])
            ->with('success', "Gaji {$label} berhasil dihitung untuk {$employees->count()} karyawan.");
    }

    public function show(SalaryRecord $salaryRecord): View
    {
        $salaryRecord->load('user');
        $settings = SalarySettings::current();

        // Day-by-day breakdown
        $year = $salaryRecord->period_year;
        $month = $salaryRecord->period_month;

        $checkIns = Attendance::where('user_id', $salaryRecord->user_id)
            ->where('type', 'check_in')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('created_at')
            ->get();

        $breakdown = $checkIns->map(function (Attendance $checkIn) use ($salaryRecord, $settings) {
            $checkOut = Attendance::where('user_id', $salaryRecord->user_id)
                ->where('type', 'check_out')
                ->whereDate('created_at', $checkIn->created_at->toDateString())
                ->first();

            $overtimeMinutes = 0;

            if ($checkOut) {
                $endTime = Carbon::parse(
                    $checkIn->created_at->toDateString().' '.$settings->work_end_time
                );
                if ($checkOut->created_at->gt($endTime)) {
                    $overtimeMinutes = (int) $checkOut->created_at->diffInMinutes($endTime);
                }
            }

            $overtimePay = ($overtimeMinutes / 60) * (float) $salaryRecord->overtime_rate_per_hour;

            return [
                'date' => $checkIn->created_at->toDateString(),
                'check_in' => $checkIn->created_at->format('H:i'),
                'check_out' => $checkOut?->created_at->format('H:i'),
                'overtime_minutes' => $overtimeMinutes,
                'overtime_pay' => $overtimePay,
                'daily_pay' => (float) $salaryRecord->daily_rate + $overtimePay,
            ];
        });

        return view('admin.salary.show', compact('salaryRecord', 'breakdown', 'settings'));
    }

    public function slip(SalaryRecord $salaryRecord): View
    {
        $salaryRecord->load('user');
        $settings = SalarySettings::current();

        $checkIns = Attendance::where('user_id', $salaryRecord->user_id)
            ->where('type', 'check_in')
            ->whereYear('created_at', $salaryRecord->period_year)
            ->whereMonth('created_at', $salaryRecord->period_month)
            ->orderBy('created_at')
            ->get();

        $breakdown = $checkIns->map(function (Attendance $checkIn) use ($salaryRecord, $settings) {
            $checkOut = Attendance::where('user_id', $salaryRecord->user_id)
                ->where('type', 'check_out')
                ->whereDate('created_at', $checkIn->created_at->toDateString())
                ->first();

            $overtimeMinutes = 0;

            if ($checkOut) {
                $endTime = Carbon::parse($checkIn->created_at->toDateString().' '.$settings->work_end_time);
                if ($checkOut->created_at->gt($endTime)) {
                    $overtimeMinutes = (int) $checkOut->created_at->diffInMinutes($endTime);
                }
            }

            return [
                'date' => $checkIn->created_at->toDateString(),
                'check_in' => $checkIn->created_at->format('H:i'),
                'check_out' => $checkOut?->created_at->format('H:i'),
                'overtime_minutes' => $overtimeMinutes,
            ];
        });

        return view('admin.salary.slip', compact('salaryRecord', 'breakdown', 'settings'));
    }

    public function markPaid(SalaryRecord $salaryRecord): RedirectResponse
    {
        $salaryRecord->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', "Gaji {$salaryRecord->user->name} ditandai sebagai lunas.");
    }

    public function markDraft(SalaryRecord $salaryRecord): RedirectResponse
    {
        $salaryRecord->update([
            'status' => 'draft',
            'paid_at' => null,
        ]);

        return back()->with('success', "Status gaji {$salaryRecord->user->name} dikembalikan ke draft.");
    }
}
