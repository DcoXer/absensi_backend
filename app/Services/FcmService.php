<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    private string $serverKey;

    public function __construct()
    {
        $this->serverKey = config('services.fcm.server_key', '');
    }

    /**
     * Kirim push notification ke satu device token.
     *
     * @param  array{title: string, body: string}  $notification
     * @param  array<string, mixed>  $data
     */
    public function send(string $deviceToken, array $notification, array $data = []): bool
    {
        if (empty($this->serverKey) || empty($deviceToken)) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "key={$this->serverKey}",
                'Content-Type'  => 'application/json',
            ])->timeout(10)->post('https://fcm.googleapis.com/fcm/send', [
                'to'           => $deviceToken,
                'notification' => $notification,
                'data'         => $data,
                'priority'     => 'high',
            ]);

            if (! $response->successful()) {
                Log::warning('FCM send failed', ['response' => $response->body()]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('FCM exception', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
