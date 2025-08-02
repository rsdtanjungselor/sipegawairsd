<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class SyncHariLibur extends Command
{
    protected $signature = 'sync:harilibur {tahun=2025}';
    protected $description = 'Sync hari libur nasional dari API';

    public function handle()
    {
        $tahun = $this->argument('tahun');
        $url = "https://api-harilibur.vercel.app/api?year={$tahun}";

        $response = Http::get($url);

        if ($response->failed()) {
            $this->error('Gagal ambil data dari API');
            return;
        }

        $liburList = $response->json();

        foreach ($liburList as $libur) {
            DB::table('hari_libur')->updateOrInsert(
                ['tanggal' => $libur['holiday_date']],
                ['keterangan' => $libur['holiday_name'], 'updated_at' => now(), 'created_at' => now()]
            );
        }

        $this->info('Hari libur berhasil disinkronisasi untuk tahun ' . $tahun);
    }
}
