<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FacePhotoRequest;
use App\Models\User;
use App\Notifications\NewFacePhotoRequestNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FacePhotoRequestController extends Controller
{
    /** POST /api/v1/face-request — karyawan ajukan ganti foto wajah */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'photo' => ['required', 'string'],
        ]);

        $user = $request->user();

        // Tidak boleh ada request pending yang sudah ada
        $hasPending = FacePhotoRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kamu sudah memiliki permintaan ganti foto wajah yang sedang menunggu persetujuan admin.',
            ], 422);
        }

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

        $dir  = storage_path('app/private/face-requests');
        File::ensureDirectoryExists($dir);

        $filename  = $user->id.'_'.Str::uuid().'.jpg';
        $photoPath = "{$dir}/{$filename}";
        File::put($photoPath, $decoded);

        $faceRequest = FacePhotoRequest::create([
            'user_id'    => $user->id,
            'photo_path' => $photoPath,
            'status'     => 'pending',
        ]);

        // Kirim notifikasi ke semua admin
        $faceRequest->load('user');
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewFacePhotoRequestNotification($faceRequest));
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Permintaan ganti foto wajah berhasil dikirim. Menunggu persetujuan admin.',
            'data'    => [
                'id'         => $faceRequest->id,
                'status'     => $faceRequest->status,
                'created_at' => $faceRequest->created_at,
            ],
        ], 201);
    }

    /** GET /api/v1/face-request — status request terakhir karyawan */
    public function show(Request $request): JsonResponse
    {
        $latest = FacePhotoRequest::where('user_id', $request->user()->id)
            ->latest()
            ->first();

        if (! $latest) {
            return response()->json([
                'status' => 'success',
                'data'   => null,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'               => $latest->id,
                'status'           => $latest->status,
                'rejection_reason' => $latest->rejection_reason,
                'reviewed_at'      => $latest->reviewed_at,
                'created_at'       => $latest->created_at,
            ],
        ]);
    }
}
