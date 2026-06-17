<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\EmployeeRequest;
use App\Models\EmployeeType;
use App\Models\FacePhotoRequest;
use App\Models\Jabatan;
use App\Models\LeaveQuota;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $employees = User::where('role', 'employee')
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('employee_id', 'like', "%{$request->search}%");
            }))
            ->when($request->filled('status'), fn ($q) => match ($request->status) {
                'active' => $q->where('is_active', true),
                'pending' => $q->where('is_active', false),
                default => $q,
            })
            ->when($request->filled('jabatan'), fn ($q) => $request->jabatan === '__none__'
                ? $q->whereNull('jabatan_id')
                : $q->where('jabatan_id', $request->jabatan)
            )
            ->with('jabatanPosition', 'employeeType')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.employees._table', compact('employees'))->render(),
                'total' => $employees->total(),
            ]);
        }

        $jabatanList = Jabatan::orderBy('name')->get();

        return view('admin.employees.index', compact('employees', 'jabatanList'));
    }

    public function show(User $user): View
    {
        $user->load('attendances');

        $thisMonth = now()->startOfMonth();

        $monthlyCheckIns = Attendance::where('user_id', $user->id)
            ->where('type', 'check_in')
            ->where('created_at', '>=', $thisMonth)
            ->count();

        $totalCheckIns = Attendance::where('user_id', $user->id)
            ->where('type', 'check_in')
            ->count();

        $avgCheckIn = Attendance::where('user_id', $user->id)
            ->where('type', 'check_in')
            ->selectRaw('AVG(TIME_TO_SEC(TIME(created_at))) as avg_seconds')
            ->value('avg_seconds');

        $avgCheckInTime = $avgCheckIn
            ? gmdate('H:i', (int) $avgCheckIn)
            : null;

        // Total working hours: sum durations for each day with both check-in and check-out
        $checkIns = Attendance::where('user_id', $user->id)
            ->where('type', 'check_in')
            ->orderBy('created_at')
            ->get();

        $checkOutsByDate = Attendance::where('user_id', $user->id)
            ->where('type', 'check_out')
            ->get()
            ->keyBy(fn ($a) => Carbon::parse($a->created_at)->toDateString());

        $totalWorkingMinutes = $checkIns->sum(function (Attendance $checkIn) use ($checkOutsByDate) {
            $date = Carbon::parse($checkIn->created_at)->toDateString();
            $checkOut = $checkOutsByDate->get($date);

            if (! $checkOut) {
                return 0;
            }

            return (int) Carbon::parse($checkIn->created_at)
                ->diffInMinutes(Carbon::parse($checkOut->created_at));
        });

        $totalWorkingHours = $totalWorkingMinutes > 0
            ? intdiv($totalWorkingMinutes, 60).'j '.($totalWorkingMinutes % 60).'m'
            : null;

        $attendances = Attendance::with('officeLocation')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        $employeeRequests = EmployeeRequest::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'req_page');

        $leaveQuota = LeaveQuota::firstOrCreate(
            ['user_id' => $user->id, 'year' => now()->year],
            ['quota_days' => 12]
        );

        $faceRequests = FacePhotoRequest::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $employeeTypes = EmployeeType::orderBy('name')->get();

        return view('admin.employees.show', compact(
            'user',
            'monthlyCheckIns',
            'totalCheckIns',
            'avgCheckInTime',
            'totalWorkingHours',
            'attendances',
            'employeeRequests',
            'leaveQuota',
            'faceRequests',
            'employeeTypes',
        ));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'employee_type_id' => ['nullable', 'exists:employee_types,id'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Info karyawan berhasil diperbarui.');
    }

    public function activate(User $user): RedirectResponse
    {
        $missing = [];

        if (! $user->jabatan_id) {
            $missing[] = 'Jabatan';
        }

        if (! $user->employee_type_id) {
            $missing[] = 'Jenis Karyawan';
        }

        if (! empty($missing)) {
            return back()->with('error', "Tidak dapat mengaktifkan {$user->name}. Harap lengkapi: ".implode(' dan ', $missing).'.');
        }

        $user->is_active = true;
        $user->save();

        return back()->with('success', "{$user->name} berhasil diaktifkan.");
    }

    public function deactivate(User $user): RedirectResponse
    {
        $user->is_active = false;
        $user->save();

        return back()->with('success', "{$user->name} berhasil dinonaktifkan.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $name = $user->name;

        $user->attendances()->delete();
        $user->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', "Karyawan {$name} berhasil dihapus.");
    }
}
