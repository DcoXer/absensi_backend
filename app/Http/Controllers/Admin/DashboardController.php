<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SalaryRecord;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalEmployees = User::where('role', 'employee')->where('is_active', true)->count();

        $presentToday    = Attendance::where('type', 'check_in')->whereDate('created_at', today())->count();
        $checkedOutToday = Attendance::where('type', 'check_out')->whereDate('created_at', today())->count();
        $absentToday     = max(0, $totalEmployees - $presentToday);

        $pendingApproval = User::where('role', 'employee')->where('is_active', false)->count();

        $attendanceRate = $totalEmployees > 0
            ? round(($presentToday / $totalEmployees) * 100)
            : 0;

        // 30-day attendance trend
        $chartData = collect(range(29, 0))->map(function (int $daysAgo): array {
            $date = today()->subDays($daysAgo);

            return [
                'label' => $date->format('d/m'),
                'date'  => $date->toDateString(),
                'count' => Attendance::where('type', 'check_in')->whereDate('created_at', $date)->count(),
            ];
        });

        // Monthly salary summary (current month)
        $salaryMonth   = now()->month;
        $salaryYear    = now()->year;
        $salaryRecords = SalaryRecord::where('period_year', $salaryYear)->where('period_month', $salaryMonth)->get();
        $salaryTotal   = $salaryRecords->sum('total_salary');
        $salaryPaid    = $salaryRecords->where('status', 'paid')->sum('total_salary');
        $salaryDraft   = $salaryRecords->where('status', 'draft')->sum('total_salary');

        // Top 5 employees by attendance this month
        $topEmployees = Attendance::with('user')
            ->where('type', 'check_in')
            ->whereYear('created_at', $salaryYear)
            ->whereMonth('created_at', $salaryMonth)
            ->selectRaw('user_id, COUNT(*) as total_days')
            ->groupBy('user_id')
            ->orderByDesc('total_days')
            ->limit(5)
            ->get();

        // Recent check-ins today
        $recentAttendances = Attendance::with('user')
            ->where('type', 'check_in')
            ->whereDate('created_at', today())
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalEmployees',
            'presentToday',
            'checkedOutToday',
            'absentToday',
            'pendingApproval',
            'attendanceRate',
            'chartData',
            'salaryTotal',
            'salaryPaid',
            'salaryDraft',
            'salaryRecords',
            'topEmployees',
            'recentAttendances',
        ));
    }
}
