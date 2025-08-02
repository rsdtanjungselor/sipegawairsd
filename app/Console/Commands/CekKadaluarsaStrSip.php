<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StrSip;
use Illuminate\Support\Facades\Notification;
use App\Notifications\StrSipReminder;
use Carbon\Carbon;

class CekKadaluarsaStrSip extends Command
{
    protected $signature = 'notif:cek-str-sip';
    protected $description = 'Cek STR/SIP yang akan kadaluarsa dan kirim notifikasi';

    public function handle()
    {
        $batas = Carbon::now()->addMonths(3);

        $kadaluarsa = StrSip::with('user')
            ->whereDate('tanggal_berlaku', '<=', $batas)
            ->whereDate('tanggal_berlaku', '>=', Carbon::now())
            ->get();

        foreach ($kadaluarsa as $item) {
            if ($item->user && $item->user->email) {
                $item->user->notify(new StrSipReminder($item));
            }
        }

        $this->info("Notifikasi STR/SIP kadaluarsa berhasil dikirim.");
    }
}
