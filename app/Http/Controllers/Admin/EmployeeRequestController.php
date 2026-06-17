<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeRequest;
use App\Models\LeaveQuota;
use App\Models\User;
use App\Notifications\RequestStatusUpdated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = EmployeeRequest::with('user')
            ->when($request->type, fn ($q) => $q->where('type', $request->type))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$request->search}%")))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $pendingCount = EmployeeRequest::pending()->count();
        $countAll = EmployeeRequest::count();
        $countApproved = EmployeeRequest::where('status', 'approved')->count();
        $countRejected = EmployeeRequest::where('status', 'rejected')->count();

        return view('admin.requests.index', compact('requests', 'pendingCount', 'countAll', 'countApproved', 'countRejected'));
    }

    public function show(EmployeeRequest $employeeRequest): View
    {
        $employeeRequest->load('user', 'approver');

        $quota = null;
        if ($employeeRequest->type === 'cuti') {
            $quota = LeaveQuota::firstOrCreate(
                ['user_id' => $employeeRequest->user_id, 'year' => $employeeRequest->start_date->year],
                ['quota_days' => 12]
            );
        }

        return view('admin.requests.show', compact('employeeRequest', 'quota'));
    }

    public function approve(Request $request, EmployeeRequest $employeeRequest): RedirectResponse
    {
        if (! $employeeRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $employeeRequest->status = 'approved';
        $employeeRequest->admin_notes = $validated['admin_notes'] ?? null;
        $employeeRequest->approved_by = $request->user()->id;
        $employeeRequest->approved_at = now();
        $employeeRequest->save();

        $employeeRequest->user->notify(new RequestStatusUpdated($employeeRequest));

        return back()->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function reject(Request $request, EmployeeRequest $employeeRequest): RedirectResponse
    {
        if (! $employeeRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'admin_notes' => ['required', 'string', 'max:500'],
        ]);

        $employeeRequest->status = 'rejected';
        $employeeRequest->admin_notes = $validated['admin_notes'];
        $employeeRequest->approved_by = $request->user()->id;
        $employeeRequest->approved_at = now();
        $employeeRequest->save();

        $employeeRequest->user->notify(new RequestStatusUpdated($employeeRequest));

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    /** Halaman manajemen kuota cuti seluruh karyawan */
    public function leaveQuotaIndex(Request $request): View
    {
        $year = (int) $request->get('year', now()->year);

        $employees = User::where('role', 'employee')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Eager-load quotas for the selected year
        $quotas = LeaveQuota::where('year', $year)
            ->whereIn('user_id', $employees->pluck('id'))
            ->get()
            ->keyBy('user_id');

        // Attach quota (create default if missing) to each employee
        $employees = $employees->map(function (User $employee) use ($quotas, $year): User {
            $employee->leaveQuota = $quotas->get($employee->id)
                ?? new LeaveQuota(['user_id' => $employee->id, 'year' => $year, 'quota_days' => 12]);

            return $employee;
        });

        $years = collect(range(now()->year - 1, now()->year + 1));

        return view('admin.leave-quota.index', compact('employees', 'year', 'years'));
    }

    /** Atur kuota cuti karyawan */
    public function updateQuota(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'quota_days' => ['required', 'integer', 'min:0', 'max:365'],
        ]);

        LeaveQuota::updateOrCreate(
            ['user_id' => $user->id, 'year' => $validated['year']],
            ['quota_days' => $validated['quota_days']]
        );

        return back()->with('success', 'Kuota cuti berhasil diperbarui.');
    }
}
