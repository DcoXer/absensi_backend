<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficeLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficeLocationController extends Controller
{
    public function index(): View
    {
        $locations = OfficeLocation::withCount('attendances')->orderBy('name')->get();

        return view('admin.office-locations.index', compact('locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'latitude'      => 'required|numeric|between:-90,90',
            'longitude'     => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:50000',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        OfficeLocation::create($validated);

        return back()->with('success', "Lokasi \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, OfficeLocation $officeLocation): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'latitude'      => 'required|numeric|between:-90,90',
            'longitude'     => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:50000',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $officeLocation->update($validated);

        return back()->with('success', "Lokasi \"{$officeLocation->name}\" berhasil diperbarui.");
    }

    public function destroy(OfficeLocation $officeLocation): RedirectResponse
    {
        $name = $officeLocation->name;
        $officeLocation->delete();

        return back()->with('success', "Lokasi \"{$name}\" berhasil dihapus.");
    }
}
