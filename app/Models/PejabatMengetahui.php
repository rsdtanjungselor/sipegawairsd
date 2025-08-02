<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PejabatMengetahui extends Model
{
    protected $table = 'pejabat_mengetahui';

    protected $fillable = [
        'user_id',
        'jabatan',
        'nip',
        'pangkat',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
