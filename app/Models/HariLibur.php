<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HariLibur extends Model
{
    protected $table = 'hari_libur';

    protected $fillable = [
        'tanggal',     // format: Y-m-d
        'keterangan',  // contoh: "Hari Raya Idul Fitri"
    ];

    public $timestamps = false; // jika tabel tidak pakai created_at dan updated_at
}
