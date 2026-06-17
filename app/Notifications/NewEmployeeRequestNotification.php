<?php

namespace App\Notifications;

use App\Models\EmployeeRequest;
use App\Services\ExpoPushService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewEmployeeRequestNotification extends Notification implements ShouldQueue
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
        $typeLabel = match ($this->employeeRequest->type) {
            'cuti'   => 'Cuti',
            'izin'   => 'Izin',
            'sakit'  => 'Sakit',
            'lembur' => 'Lembur',
            default  => ucfirst($this->employeeRequest->type),
        };

        $employeeName = $this->employeeRequest->user->name;
        $title        = "Pengajuan {$typeLabel} Baru";
        $body         = "{$employeeName} mengajukan {$typeLabel} pada "
            .$this->employeeRequest->start_date->translatedFormat('d M Y').'.';

        if ($notifiable->device_token) {
            app(ExpoPushService::class)->send(
                $notifiable->device_token,
                ['title' => $title, 'body' => $body],
                [
                    'request_id' => (string) $this->employeeRequest->id,
                    'type'       => $this->employeeRequest->type,
                    'action'     => 'new_request',
                ]
            );
        }

        return [
            'title'       => $title,
            'body'        => $body,
            'request_id'  => $this->employeeRequest->id,
            'type'        => $this->employeeRequest->type,
            'action'      => 'new_request',
            'employee_id' => $this->employeeRequest->user_id,
        ];
    }
}
