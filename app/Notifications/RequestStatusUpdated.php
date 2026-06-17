<?php

namespace App\Notifications;

use App\Models\EmployeeRequest;
use App\Services\ExpoPushService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(private readonly EmployeeRequest $employeeRequest) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $typeLabel   = ['cuti' => 'Cuti', 'izin' => 'Izin', 'sakit' => 'Sakit', 'lembur' => 'Lembur'][$this->employeeRequest->type];
        $statusLabel = $this->employeeRequest->status === 'approved' ? 'disetujui' : 'ditolak';

        $title = "Pengajuan {$typeLabel} {$statusLabel}";
        $body  = $this->employeeRequest->admin_notes
            ? "Catatan admin: {$this->employeeRequest->admin_notes}"
            : "Pengajuan {$typeLabel} kamu pada {$this->employeeRequest->start_date->translatedFormat('d M Y')} telah {$statusLabel}.";

        // Kirim FCM push notification
        if ($notifiable->device_token) {
            app(ExpoPushService::class)->send(
                $notifiable->device_token,
                ['title' => $title, 'body' => $body],
                [
                    'request_id' => (string) $this->employeeRequest->id,
                    'type'       => $this->employeeRequest->type,
                    'status'     => $this->employeeRequest->status,
                ]
            );
        }

        return [
            'title'      => $title,
            'body'       => $body,
            'request_id' => $this->employeeRequest->id,
            'type'       => $this->employeeRequest->type,
            'status'     => $this->employeeRequest->status,
        ];
    }
}
