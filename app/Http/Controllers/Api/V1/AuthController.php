<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private function generateEmployeeId(): string
    {
        $date = now()->format('Ymd');
        $prefix = "EMP-{$date}-";

        $last = User::where('employee_id', 'like', "{$prefix}%")
            ->orderByDesc('employee_id')
            ->value('employee_id');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.Str::padLeft((string) $next, 3, '0');
    }

    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'employee_id' => $this->generateEmployeeId(),
            'phone' => $request->phone,
        ]);

        $user->role = 'employee';
        $user->is_active = false;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Registration successful. Please scan your face to complete registration.',
            'data' => ['user' => $user],
        ], 201);
    }

    public function registerFace(Request $request): JsonResponse
    {
        $request->validate([
            'employee_id' => ['required', 'string', 'exists:users,employee_id'],
            'photo' => ['required', 'string'],
        ]);

        $user = User::where('employee_id', $request->employee_id)->firstOrFail();

        if ($user->face_photo) {
            return response()->json([
                'status' => 'error',
                'message' => 'Face photo already registered.',
            ], 422);
        }

        $imageData = $request->photo;

        if (str_contains($imageData, ',')) {
            $imageData = explode(',', $imageData, 2)[1];
        }

        if (strlen($imageData) > 8 * 1024 * 1024) {
            return response()->json([
                'status' => 'error',
                'message' => 'Photo size is too large. Maximum allowed size is 6 MB.',
            ], 422);
        }

        $decoded = base64_decode($imageData, strict: true);

        if ($decoded === false) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid photo data.',
            ], 422);
        }

        if (strlen($decoded) > 6 * 1024 * 1024) {
            return response()->json([
                'status' => 'error',
                'message' => 'Photo size is too large. Maximum allowed size is 6 MB.',
            ], 422);
        }

        $dir = storage_path('app/private/faces');
        File::ensureDirectoryExists($dir);

        $absolutePath = "{$dir}/{$user->id}.jpg";
        File::put($absolutePath, $decoded);

        $user->update(['face_photo' => $absolutePath]);

        return response()->json([
            'status' => 'success',
            'message' => 'Face photo registered. Your account is pending admin approval.',
            'data' => ['user' => $user],
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();

            return response()->json([
                'status' => 'error',
                'message' => 'Your account has not been activated yet. Please wait for admin approval.',
            ], 403);
        }

        $expiresAt = now()->addMinutes(config('sanctum.expiration', 43200));
        $token = $user->createToken('api-token', ['*'], $expiresAt)->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login successful.',
            'data' => [
                'user' => $user,
                'token' => $token,
                'expires_at' => $expiresAt->toIso8601String(),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully.',
        ]);
    }
}
