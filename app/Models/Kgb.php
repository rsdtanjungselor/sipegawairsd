<?php

// app/Models/Kgb.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kgb extends Model
{
    use HasFactory;

    protected $table = 'kgb';

    protected $fillable = [
        'user_id',
        'tmt_kgb_lama',
        'tmt_kgb_baru',
        'masa_kerja_golongan',
        'golongan',
        'gaji_lama',
        'gaji_baru',
        'sk_kgb',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

