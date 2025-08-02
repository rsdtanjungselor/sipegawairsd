<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CutiMengetahui extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengajuan_cuti_id',
        'user_id',
        'urutan',
        'status',
    ];
    

    public function cuti()
    {
        return $this->belongsTo(PengajuanCuti::class, 'pengajuan_cuti_id');
    }

    // App\Models\CutiMengetahui.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    

}
