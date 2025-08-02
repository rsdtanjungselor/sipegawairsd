<?php

// app/Models/PengajuanSIP.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanSIP extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_sip';

    protected $fillable = [
        'user_id',
        'nomor_str',
        'tempat_praktik',
        'dokumen_pendukung',
        'status',          // PASTIKAN ada di sini
        'catatan_admin',
        'file_sip',
        'tanggal_pengajuan',
         'nomor_surat',
         'template_downloaded_at',
         'file_sip',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function str()
    {
        return $this->user->strAktif(); // akses dari relasi STR di model User
    }

     /** Nomor urut final (manual > auto) */
     public function getNomorUrutAttribute()
     {
         return $this->nomor_manual                     // ① jika user isi manual
                ?: sprintf('%03d', $this->attributes['id']); // ② default auto (ID)
     }
}
