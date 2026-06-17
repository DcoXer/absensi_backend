<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeType;
use App\Models\OfficeLocation;
use App\Models\SalarySettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $validTabs = ['jam-kerja', 'jenis-karyawan', 'lokasi-kantor'];
        $tab = in_array($request->get('tab'), $validTabs) ? $request->get('tab') : 'jam-kerja';

        $settings = $tab === 'jam-kerja' ? SalarySettings::current() : null;
        $employeeTypes = $tab === 'jenis-karyawan' ? EmployeeType::withCount('users')->orderBy('name')->get() : null;
        $locations = $tab === 'lokasi-kantor' ? OfficeLocation::withCount('attendances')->orderBy('name')->get() : null;

        return view('admin.settings.index', compact('settings', 'locations', 'employeeTypes', 'tab'));
    }

    public function saveWorkSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
        ]);

        $validated['work_start_time'] .= ':00';
        $validated['work_end_time'] .= ':00';

        SalarySettings::current()->update($validated);

        return redirect()->route('admin.settings.index', ['tab' => 'jam-kerja'])
            ->with('success', 'Jam kerja berhasil disimpan.');
    }
}
