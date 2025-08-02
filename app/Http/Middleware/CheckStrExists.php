<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\StrSip;

class CheckStrExists
{

    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        $str = StrSip::where('user_id', $user->id)
            ->where('jenis', 'STR')
            ->where(function ($q) {
                $q->whereNull('tanggal_berlaku')
                ->orWhere('tanggal_berlaku', '>=', now());
            })->first();

        if (!$str) {
            return redirect()
                ->route('str-sip.create')
                ->with('warning', 'Anda belum memiliki STR aktif.');
        }

        return $next($request);
    }

}
