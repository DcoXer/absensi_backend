<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\OfficeLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OfficeLocationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = OfficeLocation::orderBy('name');

        // Non-admin users only see active locations
        if ($request->user()?->role !== 'admin') {
            $query->where('is_active', true);
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ]);

        $location = OfficeLocation::create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Office location created.',
            'data' => $location,
        ], 201);
    }

    public function update(Request $request, OfficeLocation $officeLocation): JsonResponse
    {
        $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'numeric', 'between:-180,180'],
            'radius_meters' => ['sometimes', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $officeLocation->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Office location updated.',
            'data' => $officeLocation,
        ]);
    }

    public function destroy(OfficeLocation $officeLocation): JsonResponse
    {
        $officeLocation->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Office location deleted.',
        ]);
    }
}
