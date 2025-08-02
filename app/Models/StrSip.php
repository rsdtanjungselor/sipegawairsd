<?php

// app/Models/StrSip.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrSip extends Model
{
    protected $table = 'str_sip';
    protected $fillable = [
        'jenis',
        'nomor',
        'tanggal_terbit',
        'tanggal_berlaku',
        'file_path',
    ];
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function logs()
    {
        return $this->hasMany(StrSipLog::class);
    }

}
