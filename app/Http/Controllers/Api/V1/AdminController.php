<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function employees(): JsonResponse
    {
        $employees = User::where('role', 'employee')
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $employees,
        ]);
    }

    public function activateEmployee(User $user): JsonResponse
    {
        if ($user->role !== 'employee') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only employee accounts can be activated.',
            ], 422);
        }

        $user->is_active = true;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => "Employee {$user->name} has been activated.",
            'data' => $user,
        ]);
    }

    public function attendances(Request $request): JsonResponse
    {
        $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d'],
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
        ]);

        $query = Attendance::with(['user', 'officeLocation'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $attendances = $query->paginate(50);

        return response()->json([
            'status' => 'success',
            'data' => $attendances,
        ]);
    }
}
