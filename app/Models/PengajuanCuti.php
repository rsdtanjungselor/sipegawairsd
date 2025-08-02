<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanCuti extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal_pengajuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'jenis_cuti',
        'alasan',
        'alamat',
        'lama_hari',
        'status',
        'catatan',
        'atasan_id',
        'status_operator',
        'status_atasan',
        'final_status',
        'operator_id',
        'file_pendukung',
        'tahun_cuti_diambil',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    /**
     * Relasi ke User (pegawai yang mengajukan cuti)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke User sebagai Operator yang memverifikasi
     */
    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Relasi ke User sebagai Atasan Langsung (jika hanya 1 atasan saja)
     */
    public function atasan()
    {
        return $this->belongsTo(User::class, 'atasan_id');
    }

    /**
     * Relasi ke banyak atasan (opsional jika lebih dari satu atasan)
     * Gunakan ini jika kamu izinkan lebih dari satu atasan
     */
    public function atasans()
    {
        return $this->belongsToMany(User::class, 'cuti_atasans')
                    ->withPivot(['status', 'jabatan', 'disetujui_pada'])
                    ->withTimestamps()
                    ->orderBy('cuti_atasans.id');
    }


    public function cutiMengetahuis()
    {
        return $this->belongsToMany(User::class, 'cuti_mengetahuis', 'pengajuan_cuti_id', 'user_id')
                    ->withPivot('id', 'status', 'jabatan', 'disetujui_pada')
                    ->orderBy('cuti_mengetahuis.id');
    }

    public function sisaCuti()
    {
        return $this->belongsTo(SisaCuti::class, 'user_id', 'user_id');
    }


    
    
    
}
