<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExpoPushService
{
    private const EXPO_PUSH_URL = 'https://exp.host/--/api/v2/push/send';

    /**
     * Kirim push notification ke satu Expo device token.
     *
     * @param  array{title: string, body: string}  $notification
     * @param  array<string, mixed>  $data
     */
    public function send(string $deviceToken, array $notification, array $data = []): bool
    {
        if (empty($deviceToken) || ! str_starts_with($deviceToken, 'ExponentPushToken[')) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Accept'       => 'application/json',
                'Content-Type' => 'application/json',
            ])->timeout(10)->post(self::EXPO_PUSH_URL, [
                'to'    => $deviceToken,
                'title' => $notification['title'] ?? '',
                'body'  => $notification['body'] ?? '',
                'data'  => $data,
                'sound' => 'default',
            ]);

            if (! $response->successful()) {
                Log::warning('Expo push failed', ['response' => $response->body()]);

                return false;
            }

            $result = $response->json('data');
            if (isset($result['status']) && $result['status'] === 'error') {
                Log::warning('Expo push error', ['details' => $result]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Expo push exception', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
