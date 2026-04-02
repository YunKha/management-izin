<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestCreated extends Notification implements ShouldQueue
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
        $leaveRequest = $this->leaveRequest->load('user');

        return (new MailMessage)
            ->subject('Pengajuan Izin Baru - ' . $leaveRequest->user->name)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Ada pengajuan izin baru yang memerlukan perhatian Anda.')
            ->line('**Nama:** ' . $leaveRequest->user->name)
            ->line('**NIP:** ' . $leaveRequest->user->nip)
            ->line('**Jenis:** ' . ucfirst($leaveRequest->jenis))
            ->line('**Tanggal:** ' . $leaveRequest->tanggal_mulai->format('d/m/Y') . ' - ' . $leaveRequest->tanggal_selesai->format('d/m/Y'))
            ->line('**Alasan:** ' . $leaveRequest->alasan)
            ->action('Lihat Detail', url('/admin/leave-requests/' . $leaveRequest->id))
            ->line('Silakan review dan proses pengajuan ini.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'leave_request_id' => $this->leaveRequest->id,
            'user_name' => $this->leaveRequest->user->name,
            'jenis' => $this->leaveRequest->jenis,
            'message' => 'Pengajuan ' . $this->leaveRequest->jenis . ' baru dari ' . $this->leaveRequest->user->name,
        ];
    }
}
