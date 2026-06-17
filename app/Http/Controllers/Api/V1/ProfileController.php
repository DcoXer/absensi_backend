<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /** GET /api/v1/profile */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'                => $user->id,
                'name'              => $user->name,
                'email'             => $user->email,
                'employee_id'       => $user->employee_id,
                'phone'             => $user->phone,
                'role'              => $user->role,
                'is_active'         => $user->is_active,
                'jabatan'           => $user->jabatan,
                'has_face'          => ! empty($user->face_photo),
                'profile_photo_url' => $user->profile_photo
                    ? route('api.profile.photo', ['user' => $user->id])
                    : null,
                'created_at'        => $user->created_at,
            ],
        ]);
    }

    /** POST /api/v1/profile/photo — upload or replace profile photo */
    public function updatePhoto(Request $request): JsonResponse
    {
        $request->validate([
            'photo' => ['required', 'string'],
        ]);

        $imageData = $request->photo;

        if (str_contains($imageData, ',')) {
            $imageData = explode(',', $imageData, 2)[1];
        }

        $decoded = base64_decode($imageData, strict: true);

        if ($decoded === false) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data foto tidak valid.',
            ], 422);
        }

        $image = @imagecreatefromstring($decoded);

        if ($image === false) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Format foto tidak valid. Kirim file JPEG atau PNG.',
            ], 422);
        }

        imagedestroy($image);

        $user = $request->user();
        $dir  = storage_path('app/private/profile-photos');
        File::ensureDirectoryExists($dir);

        $absolutePath = "{$dir}/{$user->id}.jpg";
        File::put($absolutePath, $decoded);

        $user->update(['profile_photo' => $absolutePath]);

        return response()->json([
            'status'            => 'success',
            'message'           => 'Foto profil berhasil diperbarui.',
            'profile_photo_url' => route('api.profile.photo', ['user' => $user->id]),
        ]);
    }

    /** GET /api/v1/profile/photo/{user} — serve profile photo */
    public function photo(int $userId): \Illuminate\Http\Response
    {
        $path = \App\Models\User::findOrFail($userId)->profile_photo;

        if (! $path || ! file_exists($path)) {
            abort(404);
        }

        $src = @imagecreatefromjpeg($path) ?: @imagecreatefromstring(file_get_contents($path));

        if ($src === false) {
            abort(422);
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        $size  = 400;
        $ratio = min($size / $origW, $size / $origH);
        $newW  = (int) round($origW * $ratio);
        $newH  = (int) round($origH * $ratio);

        $dst = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        ob_start();
        imagejpeg($dst, null, 80);
        $jpeg = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return response($jpeg, 200, [
            'Content-Type'  => 'image/jpeg',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /** PUT /api/v1/profile — update nama & telepon */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $request->user()->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Profil berhasil diperbarui.',
            'data'    => $request->user()->fresh(['name', 'phone']),
        ]);
    }

    /** PUT /api/v1/profile/password — ganti password */
    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! Hash::check($validated['current_password'], $request->user()->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Password lama tidak sesuai.',
            ], 422);
        }

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Password berhasil diperbarui.',
        ]);
    }

    /** POST /api/v1/device-token — simpan Expo device token */
    public function updateDeviceToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_token' => ['required', 'string', 'regex:/^ExponentPushToken\[.+\]$/'],
        ]);

        $request->user()->update(['device_token' => $validated['device_token']]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Device token berhasil disimpan.',
        ]);
    }

    /** GET /api/v1/notifications */
    public function notifications(Request $request): JsonResponse
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(20);

        return response()->json([
            'status' => 'success',
            'data'   => $notifications,
            'unread' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    /** PATCH /api/v1/notifications/{id}/read */
    public function markNotificationRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return response()->json([
            'status'  => 'success',
            'message' => 'Notifikasi ditandai sudah dibaca.',
        ]);
    }

    /** PATCH /api/v1/notifications/read-all */
    public function markAllNotificationsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json([
            'status'  => 'success',
            'message' => 'Semua notifikasi ditandai sudah dibaca.',
        ]);
    }
}
