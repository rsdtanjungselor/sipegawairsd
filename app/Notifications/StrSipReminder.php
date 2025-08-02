<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\StrSip;

class StrSipReminder extends Notification
{
    use Queueable;

    public $data;

    public function __construct(StrSip $data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['mail']; // kamu juga bisa tambahkan 'database'
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("Peringatan: {$this->data->jenis} Anda akan Kadaluarsa")
            ->greeting("Halo {$notifiable->name},")
            ->line("{$this->data->jenis} Anda dengan nomor {$this->data->nomor} akan berakhir pada tanggal " . $this->data->tanggal_berlaku->translatedFormat('d F Y') . ".")
            ->line("Silakan segera perpanjang agar tidak mengganggu aktivitas kerja.")
            ->action('Lihat STR/SIP', url('/str-sip'))
            ->line('Terima kasih telah memperhatikan.');
    }
}
