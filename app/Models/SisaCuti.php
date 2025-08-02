<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SisaCuti extends Model
{
    protected $table = 'sisa_cuti';
    protected $fillable = ['user_id', 'tahun', 'jumlah'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

