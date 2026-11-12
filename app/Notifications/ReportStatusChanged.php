<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportStatusChanged extends Notification
{
    use Queueable;

    public function __construct(public Report $report) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pembaruan laporan '.$this->report->ticket_number)
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Status laporan "'.$this->report->title.'" berubah menjadi '.$this->report->status->label().'.')
            ->action('Lihat laporan', route('reports.show', $this->report))
            ->line('Terima kasih telah menggunakan sistem pengaduan fasilitas sekolah.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'report_id' => $this->report->id,
            'ticket_number' => $this->report->ticket_number,
            'title' => $this->report->title,
            'status' => $this->report->status->value,
            'status_label' => $this->report->status->label(),
        ];
    }
}
