<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployeeTypeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'salary_type' => ['required', 'in:daily,fixed'],
            'salary_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        EmployeeType::create($validated);

        return redirect()->route('admin.settings.index', ['tab' => 'jenis-karyawan'])
            ->with('success', 'Jenis karyawan berhasil ditambahkan.');
    }

    public function update(Request $request, EmployeeType $employeeType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'salary_type' => ['required', 'in:daily,fixed'],
            'salary_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $employeeType->update($validated);

        return redirect()->route('admin.settings.index', ['tab' => 'jenis-karyawan'])
            ->with('success', 'Jenis karyawan berhasil diperbarui.');
    }

    public function destroy(EmployeeType $employeeType): RedirectResponse
    {
        $userCount = $employeeType->users()->count();

        if ($userCount > 0) {
            return redirect()->route('admin.settings.index', ['tab' => 'jenis-karyawan'])
                ->with('error', "Tidak dapat menghapus jenis karyawan yang masih digunakan oleh {$userCount} karyawan.");
        }

        $employeeType->delete();

        return redirect()->route('admin.settings.index', ['tab' => 'jenis-karyawan'])
            ->with('success', 'Jenis karyawan berhasil dihapus.');
    }
}
