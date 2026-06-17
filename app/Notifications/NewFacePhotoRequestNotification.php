<?php

namespace App\Notifications;

use App\Models\FacePhotoRequest;
use App\Services\ExpoPushService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewFacePhotoRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly FacePhotoRequest $facePhotoRequest) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $employeeName = $this->facePhotoRequest->user->name;
        $title        = 'Permintaan Ganti Foto Wajah';
        $body         = "{$employeeName} mengajukan perubahan foto wajah referensi.";

        if ($notifiable->device_token) {
            app(ExpoPushService::class)->send(
                $notifiable->device_token,
                ['title' => $title, 'body' => $body],
                [
                    'face_request_id' => (string) $this->facePhotoRequest->id,
                    'action'          => 'new_face_request',
                ]
            );
        }

        return [
            'title'           => $title,
            'body'            => $body,
            'face_request_id' => $this->facePhotoRequest->id,
            'action'          => 'new_face_request',
            'employee_id'     => $this->facePhotoRequest->user_id,
        ];
    }
}
