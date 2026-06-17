<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class FaceVerificationService
{
    private string $serviceUrl;

    public function __construct()
    {
        $this->serviceUrl = config('services.face.url', env('FACE_SERVICE_URL', 'http://localhost:5000'));
    }

    /**
     * Verify that the submitted photo matches the known reference photo.
     *
     * @return array{match: bool, confidence: float, distances: array<string, float|null>}
     *
     * @throws RuntimeException When the service is unavailable or returns a hard error.
     */
    public function verify(string $knownAbsolutePath, string $unknownBase64): array
    {
        $tempPath = $this->saveTempPhoto($unknownBase64);

        try {
            return $this->callService($knownAbsolutePath, $tempPath);
        } finally {
            File::delete($tempPath);
        }
    }

    /**
     * Decode base64 photo and write to a temp file; return its absolute path.
     */
    private function saveTempPhoto(string $base64): string
    {
        $data = $base64;

        if (str_contains($data, ',')) {
            $data = explode(',', $data, 2)[1];
        }

        $decoded = base64_decode($data, strict: true);

        if ($decoded === false) {
            throw new RuntimeException('Invalid base64 photo data.');
        }

        $dir = storage_path('app/private/temp');
        File::ensureDirectoryExists($dir);

        $path = "{$dir}/".Str::uuid().'.jpg';
        File::put($path, $decoded);

        return $path;
    }

    /**
     * Call the Flask face verification microservice.
     *
     * @return array{match: bool, confidence: float, distances: array<string, float|null>}
     *
     * @throws RuntimeException
     */
    private function callService(string $known, string $unknown): array
    {
        try {
            $response = Http::timeout(45)
                ->connectTimeout(5)
                ->post("{$this->serviceUrl}/verify", [
                    'known_path'   => $known,
                    'unknown_path' => $unknown,
                ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('FaceVerificationService: service unreachable', ['url' => $this->serviceUrl]);
            throw new RuntimeException('Layanan verifikasi wajah tidak tersedia. Hubungi administrator.');
        }

        $body = $response->json() ?? [];

        if ($response->failed()) {
            $error  = $body['error']  ?? 'unknown';
            $detail = $body['detail'] ?? null;

            Log::warning('FaceVerificationService: service returned error', [
                'status' => $response->status(),
                'error'  => $error,
                'detail' => $detail,
                'known'  => $known,
            ]);

            // Translate service errors into user-friendly messages
            $message = match ($error) {
                'face_blurry'          => $detail ?? 'Foto terlalu buram. Pastikan kamera stabil.',
                'image_too_dark'       => $detail ?? 'Foto terlalu gelap. Pastikan pencahayaan cukup.',
                'image_overexposed'    => $detail ?? 'Foto terlalu terang/silau.',
                'image_unreadable'     => 'Format foto tidak valid.',
                'face_not_detected'    => $detail ?? 'Wajah tidak terdeteksi. Pastikan wajah terlihat jelas.',
                'face_confidence_low'  => $detail ?? 'Wajah tidak jelas. Hadapkan kamera langsung ke wajah.',
                'face_too_small'       => $detail ?? 'Wajah terlalu kecil di frame. Dekatkan kamera.',
                'known_file_not_found' => 'Foto referensi tidak ditemukan. Daftarkan wajah terlebih dahulu.',
                default                => $detail ?? "Verifikasi gagal: {$error}",
            };

            throw new RuntimeException($message);
        }

        if (! isset($body['match'], $body['confidence'])) {
            Log::error('FaceVerificationService: unexpected response shape', ['body' => $body]);
            throw new RuntimeException('Respons layanan verifikasi tidak valid.');
        }

        // Collect per-model distances for logging
        $distances = [];
        foreach (['arcface', 'facenet512'] as $model) {
            $key = "distance_{$model}";
            if (isset($body[$key])) {
                $distances[$model] = (float) $body[$key];
            }
        }

        Log::info('FaceVerificationService: result', [
            'match'      => $body['match'],
            'confidence' => $body['confidence'],
            'distances'  => $distances,
        ]);

        return [
            'match'      => (bool) $body['match'],
            'confidence' => (float) $body['confidence'],
            'distances'  => $distances,
        ];
    }
}
