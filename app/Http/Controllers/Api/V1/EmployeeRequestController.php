<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\EmployeeRequest;
use App\Models\LeaveQuota;
use App\Models\User;
use App\Notifications\NewEmployeeRequestNotification;
use App\Services\FaceVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmployeeRequestController extends Controller
{
    public function __construct(private readonly FaceVerificationService $faceVerification) {}

    /** GET /api/requests — riwayat pengajuan milik sendiri */
    public function index(Request $request): JsonResponse
    {
        $requests = EmployeeRequest::query()
            ->where('user_id', $request->user()->id)
            ->when($request->type, fn ($q) => $q->where('type', $request->type))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('created_at')
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $requests,
        ]);
    }

    /** POST /api/requests — buat pengajuan baru */
    public function store(Request $request): JsonResponse
    {
        $isLembur = $request->input('type') === 'lembur';

        $validated = $request->validate([
            'type' => ['required', 'in:cuti,izin,sakit,lembur'],
            // Lembur tidak perlu isi tanggal/jam — otomatis hari ini & dicatat dari face verify
            'start_date' => [$isLembur ? 'nullable' : 'required', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
            'attachment' => ['nullable', 'string'],
            'start_photo' => ['nullable', 'string', 'required_if:type,lembur'],
        ]);

        $user = $request->user();

        if ($validated['type'] === 'cuti') {
            $year = now()->year;
            $quota = LeaveQuota::firstOrCreate(
                ['user_id' => $user->id, 'year' => $year],
                ['quota_days' => 12]
            );

            $endDate = $validated['end_date'] ?? $validated['start_date'];
            $requested = now()->parse($validated['start_date'])->diffInDays(now()->parse($endDate)) + 1;

            if ($requested > $quota->remaining_days) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Kuota cuti tidak mencukupi. Sisa: {$quota->remaining_days} hari.",
                ], 422);
            }
        }

        if ($validated['type'] === 'sakit') {
            if (empty($validated['attachment'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Foto surat dokter wajib dilampirkan untuk pengajuan sakit.',
                ], 422);
            }

            if (! $this->isValidImage($validated['attachment'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'File lampiran tidak valid. Harus berupa gambar.',
                ], 422);
            }
        }

        // Lembur: face verify → catat waktu mulai otomatis
        $isStartFaceVerified = false;
        $startedAt = null;

        if ($validated['type'] === 'lembur') {
            if (! $this->isValidImage($validated['start_photo'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data foto tidak valid.',
                ], 422);
            }

            if (! $user->face_photo || ! file_exists($user->face_photo)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Foto wajah referensi belum terdaftar.',
                ], 422);
            }

            $result = $this->faceVerification->verify($user->face_photo, $validated['start_photo']);
            $isStartFaceVerified = $result['match'] ?? false;

            // Waktu mulai dicatat tepat saat face verify berhasil diproses
            $startedAt = now();
        }

        $employeeRequest = EmployeeRequest::create([
            'user_id' => $user->id,
            'type' => $validated['type'],
            // Lembur: start_date otomatis hari ini
            'start_date' => $validated['type'] === 'lembur' ? today() : $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'reason' => $validated['reason'],
            'attachment' => $validated['attachment'] ?? null,
            'start_photo' => $validated['start_photo'] ?? null,
            'started_at' => $startedAt,
            'is_start_face_verified' => $isStartFaceVerified,
        ]);

        $employeeRequest->status = 'pending';
        $employeeRequest->save();

        // Kirim notifikasi ke semua admin
        $employeeRequest->load('user');
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewEmployeeRequestNotification($employeeRequest));
        }

        $message = $validated['type'] === 'lembur'
            ? 'Lembur dimulai. Waktu dicatat otomatis pukul '.now()->format('H:i').'. Menunggu konfirmasi admin.'
            : 'Pengajuan berhasil dikirim, menunggu persetujuan admin.';

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $employeeRequest,
        ], 201);
    }

    /** GET /api/requests/{id} — detail pengajuan */
    public function show(Request $request, EmployeeRequest $employeeRequest): JsonResponse
    {
        if ($employeeRequest->user_id !== $request->user()->id) {
            abort(403);
        }

        return response()->json([
            'status' => 'success',
            'data' => $employeeRequest,
        ]);
    }

    /** DELETE /api/requests/{id} — batalkan (hanya jika masih pending) */
    public function destroy(Request $request, EmployeeRequest $employeeRequest): JsonResponse
    {
        if ($employeeRequest->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $employeeRequest->isPending()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya pengajuan dengan status pending yang dapat dibatalkan.',
            ], 422);
        }

        $employeeRequest->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Pengajuan berhasil dibatalkan.',
        ]);
    }

    /** PATCH /api/requests/{id}/end — selesai lembur, kirim foto verifikasi penutup */
    public function endOvertime(Request $request, EmployeeRequest $employeeRequest): JsonResponse
    {
        if ($employeeRequest->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($employeeRequest->type !== 'lembur') {
            return response()->json(['status' => 'error', 'message' => 'Hanya berlaku untuk pengajuan lembur.'], 422);
        }

        if ($employeeRequest->status !== 'approved') {
            return response()->json(['status' => 'error', 'message' => 'Lembur belum disetujui admin.'], 422);
        }

        if ($employeeRequest->end_photo) {
            return response()->json(['status' => 'error', 'message' => 'Lembur sudah ditandai selesai.'], 422);
        }

        $validated = $request->validate([
            'end_photo' => ['required', 'string'],
        ]);

        if (! $this->isValidImage($validated['end_photo'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data foto tidak valid.',
            ], 422);
        }

        $user = $request->user();

        $isEndFaceVerified = false;
        if ($user->face_photo && file_exists($user->face_photo)) {
            $result = $this->faceVerification->verify($user->face_photo, $validated['end_photo']);
            $isEndFaceVerified = $result['match'] ?? false;
        }

        $endedAt = now();
        $totalOvertimeMinutes = $employeeRequest->started_at
            ? (int) $employeeRequest->started_at->diffInMinutes($endedAt)
            : null;

        $employeeRequest->update([
            'end_photo' => $validated['end_photo'],
            'is_end_face_verified' => $isEndFaceVerified,
            'ended_at' => $endedAt,
            'total_overtime_minutes' => $totalOvertimeMinutes,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Lembur selesai. Total waktu lembur: '.($employeeRequest->fresh()->overtime_duration_formatted ?? '-').'.',
            'is_end_face_verified' => $isEndFaceVerified,
            'ended_at' => $endedAt->toIso8601String(),
            'total_overtime_minutes' => $totalOvertimeMinutes,
            'overtime_duration' => $employeeRequest->fresh()->overtime_duration_formatted,
        ]);
    }

    /** Validate that a base64 string decodes to a real image with an allowed MIME type. */
    private function isValidImage(string $data): bool
    {
        $raw = $data;

        if (str_contains($raw, ',')) {
            $raw = explode(',', $raw, 2)[1];
        }

        $decoded = base64_decode($raw, strict: true);

        if ($decoded === false) {
            return false;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer($decoded);

        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (! in_array($mimeType, $allowedMimeTypes, strict: true)) {
            return false;
        }

        $image = @imagecreatefromstring($decoded);

        if ($image === false) {
            return false;
        }

        imagedestroy($image);

        return true;
    }

    /** GET /api/requests/quota — sisa kuota cuti tahun ini */
    public function quota(Request $request): JsonResponse
    {
        $year = now()->year;
        $quota = LeaveQuota::firstOrCreate(
            ['user_id' => $request->user()->id, 'year' => $year],
            ['quota_days' => 12]
        );

        return response()->json([
            'status' => 'success',
            'data' => [
                'year' => $year,
                'quota_days' => $quota->quota_days,
                'remaining_days' => $quota->remaining_days,
                'used_days' => $quota->quota_days - $quota->remaining_days,
            ],
        ]);
    }
}
