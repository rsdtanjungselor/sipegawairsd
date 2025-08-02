<?php

namespace App\Helpers;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Http;

class CutiHelper
{
    public static function hitungHariKerjaDenganApi($tanggalMulai, $tanggalSelesai)
    {
        $response = Http::get('https://api-harilibur.vercel.app/api');
        
        if ($response->failed()) {
            return 0;
        }

        $tanggalMerah = collect($response->json())->pluck('holiday_date')->toArray();

        $periode = CarbonPeriod::create(Carbon::parse($tanggalMulai), Carbon::parse($tanggalSelesai));
        $hariKerja = 0;

        foreach ($periode as $tanggal) {
            if ($tanggal->isWeekend()) continue;
            if (in_array($tanggal->format('Y-m-d'), $tanggalMerah)) continue;
            $hariKerja++;
        }

        return $hariKerja;
    }
}
