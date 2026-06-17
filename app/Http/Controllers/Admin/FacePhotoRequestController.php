<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FacePhotoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class FacePhotoRequestController extends Controller
{
    public function index(Request $request): View
    {
        $faceRequests = FacePhotoRequest::with('user')
            ->when(
                $request->status,
                fn ($q) => $q->where('status', $request->status),
                fn ($q) => $q->where('status', 'pending'),
            )
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $pendingCount = FacePhotoRequest::where('status', 'pending')->count();

        return view('admin.face-requests.index', compact('faceRequests', 'pendingCount'));
    }

    public function approve(Request $request, FacePhotoRequest $faceRequest): RedirectResponse
    {
        if (! $faceRequest->isPending()) {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $user = $faceRequest->user;

        // Hapus foto lama jika ada
        if ($user->face_photo && file_exists($user->face_photo)) {
            File::delete($user->face_photo);
        }

        // Pindahkan foto baru ke direktori faces
        $dir     = storage_path('app/private/faces');
        File::ensureDirectoryExists($dir);

        $newPath = "{$dir}/{$user->id}.jpg";
        File::copy($faceRequest->photo_path, $newPath);

        // Update foto referensi user
        $user->update(['face_photo' => $newPath]);

        // Update status request
        $faceRequest->update([
            'status'      => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        // Hapus file pending
        File::delete($faceRequest->photo_path);

        return back()->with('success', "Foto wajah {$user->name} berhasil diperbarui.");
    }

    public function reject(Request $request, FacePhotoRequest $faceRequest): RedirectResponse
    {
        if (! $faceRequest->isPending()) {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $faceRequest->update([
            'status'           => 'rejected',
            'reviewed_by'      => $request->user()->id,
            'reviewed_at'      => now(),
            'rejection_reason' => $validated['rejection_reason'] ?? null,
        ]);

        // Hapus file pending
        File::delete($faceRequest->photo_path);

        return back()->with('success', "Permintaan foto wajah {$faceRequest->user->name} ditolak.");
    }
}
