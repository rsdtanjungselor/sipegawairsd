<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anak extends Model
{
    protected $table = 'anak';

    protected $fillable = [
        'user_id', 'nama', 'tempat_lahir', 'tanggal_lahir', 'nama_orangtua',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
