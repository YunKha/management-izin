<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public LeaveRequest $leaveRequest)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $leaveRequest = $this->leaveRequest->load(['user', 'approver']);
        $statusLabel = match($leaveRequest->status) {
            'approved' => '✅ Disetujui',
            'rejected' => '❌ Ditolak',
            default => $leaveRequest->status,
        };

        $message = (new MailMessage)
            ->subject('Status Pengajuan Izin: ' . $statusLabel . ' - ' . $leaveRequest->user->name)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Status pengajuan izin telah diperbarui.')
            ->line('**Nama:** ' . $leaveRequest->user->name)
            ->line('**Jenis:** ' . ucfirst($leaveRequest->jenis))
            ->line('**Status:** ' . $statusLabel)
            ->line('**Diproses oleh:** ' . ($leaveRequest->approver?->name ?? '-'));

        if ($leaveRequest->status === 'rejected' && $leaveRequest->rejection_reason) {
            $message->line('**Alasan Penolakan:** ' . $leaveRequest->rejection_reason);
        }

        if ($notifiable->isAdmin()) {
            $message->action('Lihat Detail', url('/admin/leave-requests/' . $leaveRequest->id));
        } else {
            $message->action('Lihat Detail', url('/karyawan/leave-requests/' . $leaveRequest->id));
        }

        return $message;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'leave_request_id' => $this->leaveRequest->id,
            'user_name' => $this->leaveRequest->user->name,
            'status' => $this->leaveRequest->status,
            'message' => 'Pengajuan ' . $this->leaveRequest->jenis . ' dari ' . $this->leaveRequest->user->name . ' telah ' . $this->leaveRequest->status,
        ];
    }
}
