<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\FacePhotoRequest;
use App\Models\User;
use Illuminate\Http\Response;

class PhotoController extends Controller
{
    private const FACE_SIZE = 400;

    private const THUMB_SIZE = 160;

    /** Serve the profile photo for a user. */
    public function profile(User $user): Response
    {
        $path = $user->profile_photo;

        if (! $path || ! file_exists($path)) {
            abort(404);
        }

        $src = @imagecreatefromjpeg($path) ?: @imagecreatefromstring(file_get_contents($path));

        if ($src === false) {
            abort(422);
        }

        $jpeg = $this->resizeJpeg($src, self::FACE_SIZE, self::FACE_SIZE);

        return response($jpeg, 200, [
            'Content-Type'  => 'image/jpeg',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /** Serve the pending face photo from a face photo request. */
    public function faceRequest(FacePhotoRequest $faceRequest): Response
    {
        $path = $faceRequest->photo_path;

        if (! $path || ! file_exists($path)) {
            abort(404);
        }

        $jpeg = $this->resizeJpeg(imagecreatefromjpeg($path), self::FACE_SIZE, self::FACE_SIZE);

        return response($jpeg, 200, [
            'Content-Type'  => 'image/jpeg',
            'Cache-Control' => 'no-store',
        ]);
    }

    /** Serve the registered face photo for a user. */
    public function face(User $user): Response
    {
        $path = $user->face_photo;

        if (! $path || ! file_exists($path)) {
            abort(404);
        }

        $jpeg = $this->resizeJpeg(imagecreatefromjpeg($path), self::FACE_SIZE, self::FACE_SIZE);

        return response($jpeg, 200, [
            'Content-Type'  => 'image/jpeg',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /** Serve a compressed attendance selfie. */
    public function attendance(Attendance $attendance): Response
    {
        $b64 = $attendance->photo;

        if (! $b64) {
            abort(404);
        }

        // Strip data URI prefix if present
        if (str_contains($b64, ',')) {
            $b64 = explode(',', $b64, 2)[1];
        }

        $raw = base64_decode($b64, strict: true);

        if ($raw === false) {
            abort(422);
        }

        $src = imagecreatefromstring($raw);

        if ($src === false) {
            abort(422);
        }

        $jpeg = $this->resizeJpeg($src, self::THUMB_SIZE, self::THUMB_SIZE);

        return response($jpeg, 200, [
            'Content-Type'  => 'image/jpeg',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Resize a GD image to fit within $maxW × $maxH (maintain aspect ratio),
     * encode as JPEG at quality 75, and return the binary string.
     *
     * @param  \GdImage  $src
     */
    private function resizeJpeg($src, int $maxW, int $maxH): string
    {
        $origW = imagesx($src);
        $origH = imagesy($src);

        $ratio  = min($maxW / $origW, $maxH / $origH);
        $newW   = (int) round($origW * $ratio);
        $newH   = (int) round($origH * $ratio);

        $dst = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        ob_start();
        imagejpeg($dst, null, 75);
        $jpeg = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return $jpeg;
    }
}
