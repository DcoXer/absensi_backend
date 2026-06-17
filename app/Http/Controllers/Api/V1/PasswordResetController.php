<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class PasswordResetController extends Controller
{
    /**
     * POST /api/v1/forgot-password
     * Kirim OTP 6 digit ke email karyawan.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_otps')->upsert(
            [
                'email'      => $request->email,
                'otp'        => $otp,
                'expires_at' => now()->addMinutes(10),
                'created_at' => now(),
            ],
            ['email'],
            ['otp', 'expires_at', 'created_at']
        );

        // Kirim OTP via email
        Mail::raw(
            "Kode OTP reset password Anda: {$otp}\n\nKode berlaku selama 10 menit. Jangan bagikan kode ini ke siapapun.",
            fn ($message) => $message
                ->to($request->email)
                ->subject('Kode OTP Reset Password - Absensi')
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Kode OTP telah dikirim ke email Anda.',
        ]);
    }

    /**
     * POST /api/v1/reset-password
     * Reset password menggunakan OTP yang valid.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'    => ['required', 'email', 'exists:users,email'],
            'otp'      => ['required', 'string', 'size:6'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $record = DB::table('password_reset_otps')
            ->where('email', $validated['email'])
            ->where('otp', $validated['otp'])
            ->first();

        if (! $record) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode OTP tidak valid.',
            ], 422);
        }

        if (now()->isAfter($record->expires_at)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode OTP sudah kadaluarsa. Silakan minta kode baru.',
            ], 422);
        }

        User::where('email', $validated['email'])
            ->update(['password' => Hash::make($validated['password'])]);

        DB::table('password_reset_otps')->where('email', $validated['email'])->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Password berhasil direset. Silakan login dengan password baru.',
        ]);
    }
}
