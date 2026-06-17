<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\OfficeLocation;
use App\Models\SalarySettings;
use App\Models\User;
use App\Services\FaceVerificationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AttendanceController extends Controller
{
    public function __construct(private readonly FaceVerificationService $faceVerification) {}

    public function checkIn(Request $request): JsonResponse
    {
        $request->validate([
            'office_location_id' => ['required', 'integer', 'exists:office_locations,id'],
            'photo' => ['required', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        /** @var User $user */
        $user = $request->user();

        if ($this->decodeValidImage($request->photo) === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data foto tidak valid.',
            ], 422);
        }

        if (! $user->face_photo) {
            return response()->json([
                'status' => 'error',
                'message' => 'Foto wajah referensi belum terdaftar.',
            ], 422);
        }

        try {
            $faceResult = $this->faceVerification->verify(
                storage_path('app/private/faces/'.$user->id.'.jpg'),
                $request->photo,
            );
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memverifikasi wajah: '.$e->getMessage(),
            ], 422);
        }

        if (! $faceResult['match']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Wajah tidak cocok.',
                'data' => ['confidence' => $faceResult['confidence']],
            ], 422);
        }

        $officeLocation = OfficeLocation::findOrFail($request->office_location_id);

        $isLocationVerified = $this->isWithinRadius(
            $request->latitude,
            $request->longitude,
            $officeLocation->latitude,
            $officeLocation->longitude,
            $officeLocation->radius_meters,
        );

        if (! $isLocationVerified) {
            return response()->json([
                'status' => 'error',
                'message' => "Lokasi Anda berada di luar radius kantor ({$officeLocation->radius_meters} meter dari {$officeLocation->name}). Pastikan Anda berada di lokasi kantor saat absen.",
            ], 422);
        }

        // Late detection: compare check-in time against admin-configured work start time
        $settings = SalarySettings::current();
        $workStart = Carbon::parse(now()->toDateString().' '.$settings->work_start_time);
        $lateMinutes = (int) max(0, $workStart->diffInMinutes(now(), false));
        $isLate = $lateMinutes > 0;

        $attendance = DB::transaction(function () use ($user, $request, $faceResult, $isLocationVerified, $isLate, $lateMinutes) {
            $alreadyCheckedIn = $user->attendances()
                ->where('type', 'check_in')
                ->whereDate('created_at', today())
                ->lockForUpdate()
                ->exists();

            if ($alreadyCheckedIn) {
                return null;
            }

            return $user->attendances()->create([
                'office_location_id' => $request->office_location_id,
                'type' => 'check_in',
                'photo' => $request->photo,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_face_verified' => $faceResult['match'],
                'is_location_verified' => $isLocationVerified,
                'is_late' => $isLate,
                'late_minutes' => $lateMinutes,
                'notes' => $request->notes,
            ]);
        });

        if ($attendance === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah check-in hari ini.',
            ], 422);
        }

        $message = $isLate
            ? "Check-in berhasil. Anda terlambat {$lateMinutes} menit dari jam masuk ({$settings->work_start_time})."
            : 'Check-in berhasil.';

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $attendance->load('officeLocation'),
        ], 201);
    }

    public function checkOut(Request $request): JsonResponse
    {
        $request->validate([
            'office_location_id' => ['required', 'integer', 'exists:office_locations,id'],
            'photo' => ['required', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        /** @var User $user */
        $user = $request->user();

        if ($this->decodeValidImage($request->photo) === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data foto tidak valid.',
            ], 422);
        }

        if (! $user->face_photo) {
            return response()->json([
                'status' => 'error',
                'message' => 'Foto wajah referensi belum terdaftar.',
            ], 422);
        }

        $hasCheckedIn = $user->attendances()
            ->where('type', 'check_in')
            ->whereDate('created_at', today())
            ->exists();

        if (! $hasCheckedIn) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda belum absen masuk hari ini.',
            ], 422);
        }

        $alreadyCheckedOut = $user->attendances()
            ->where('type', 'check_out')
            ->whereDate('created_at', today())
            ->exists();

        if ($alreadyCheckedOut) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah absen pulang hari ini.',
            ], 422);
        }

        try {
            $faceResult = $this->faceVerification->verify(
                storage_path('app/private/faces/'.$user->id.'.jpg'),
                $request->photo,
            );
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memverifikasi wajah: '.$e->getMessage(),
            ], 422);
        }

        if (! $faceResult['match']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Wajah tidak cocok. Pastikan wajah Anda terlihat jelas.',
                'data' => ['confidence' => $faceResult['confidence']],
            ], 422);
        }

        $officeLocation = OfficeLocation::findOrFail($request->office_location_id);

        $isLocationVerified = $this->isWithinRadius(
            $request->latitude,
            $request->longitude,
            $officeLocation->latitude,
            $officeLocation->longitude,
            $officeLocation->radius_meters,
        );

        if (! $isLocationVerified) {
            return response()->json([
                'status' => 'error',
                'message' => "Lokasi Anda berada di luar radius kantor ({$officeLocation->radius_meters} meter dari {$officeLocation->name}). Pastikan Anda berada di lokasi kantor saat absen.",
            ], 422);
        }

        $attendance = $user->attendances()->create([
            'office_location_id' => $request->office_location_id,
            'type' => 'check_out',
            'photo' => $request->photo,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'is_face_verified' => $faceResult['match'],
            'is_location_verified' => $isLocationVerified,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Check-out recorded successfully.',
            'data' => $attendance->load('officeLocation'),
        ], 201);
    }

    public function today(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $records = $user->attendances()
            ->with('officeLocation')
            ->whereDate('created_at', today())
            ->orderBy('created_at')
            ->get();

        $checkIn = $records->firstWhere('type', 'check_in');
        $checkOut = $records->firstWhere('type', 'check_out');

        $workingMinutes = null;
        $workingHoursFormatted = null;

        if ($checkIn && $checkOut) {
            $workingMinutes = (int) Carbon::parse($checkIn->created_at)
                ->diffInMinutes(Carbon::parse($checkOut->created_at));
            $hours = intdiv($workingMinutes, 60);
            $mins = $workingMinutes % 60;
            $workingHoursFormatted = "{$hours}j {$mins}m";
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'date' => today()->toDateString(),
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'working_minutes' => $workingMinutes,
                'working_hours_formatted' => $workingHoursFormatted,
            ],
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        // Fetch paginated check-ins, then pair each with its same-day check-out
        $checkIns = $user->attendances()
            ->with('officeLocation')
            ->where('type', 'check_in')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $dates = $checkIns->pluck('created_at')->map(fn ($dt) => Carbon::parse($dt)->toDateString());

        $checkOuts = $user->attendances()
            ->where('type', 'check_out')
            ->whereIn(DB::raw('DATE(created_at)'), $dates)
            ->get()
            ->keyBy(fn ($a) => Carbon::parse($a->created_at)->toDateString());

        $checkIns->getCollection()->transform(function (Attendance $checkIn) use ($checkOuts) {
            $date = Carbon::parse($checkIn->created_at)->toDateString();
            $checkOut = $checkOuts->get($date);

            $workingMinutes = null;
            $workingHoursFormatted = null;

            if ($checkOut) {
                $workingMinutes = (int) Carbon::parse($checkIn->created_at)
                    ->diffInMinutes(Carbon::parse($checkOut->created_at));
                $hours = intdiv($workingMinutes, 60);
                $mins = $workingMinutes % 60;
                $workingHoursFormatted = "{$hours}j {$mins}m";
            }

            return [
                'date' => $date,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'working_minutes' => $workingMinutes,
                'working_hours_formatted' => $workingHoursFormatted,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $checkIns,
        ]);
    }

    /**
     * Decode a base64 photo string and verify it is a valid image.
     * Returns the decoded bytes or null if invalid.
     */
    private function decodeValidImage(string $data): ?string
    {
        $raw = $data;

        if (str_contains($raw, ',')) {
            $raw = explode(',', $raw, 2)[1];
        }

        $decoded = base64_decode($raw, strict: true);

        if ($decoded === false) {
            return null;
        }

        // Suppress warnings — returns false for non-image data
        $image = @imagecreatefromstring($decoded);

        if ($image === false) {
            return null;
        }

        imagedestroy($image);

        return $decoded;
    }

    /**
     * Determine if coordinates are within the given radius using the Haversine formula.
     */
    private function isWithinRadius(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2,
        int $radiusMeters,
    ): bool {
        $earthRadius = 6371000; // metres

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        $distanceMeters = 2 * $earthRadius * asin(sqrt($a));

        return $distanceMeters <= $radiusMeters;
    }
}
