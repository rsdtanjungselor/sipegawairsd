<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'nip', 'pangkat', 'jabatan', 'tmt', 'lama_kerja',
        'tempat_lahir', 'tanggal_lahir', 'umur', 'agama', 'jenis_kelamin', 'nik',
        'status_pegawai', 'pendidikan_terakhir', 'ruangan', 'keterangan_pensiun', 'foto',
        'alamat', 'alamat_rt', 'alamat_rw', 'alamat_kel', 'alamat_kec', 'alamat_kab', 'alamat_prov',
        'status_perkawinan', 'nama_pasangan', 'tempat_lahir_pasangan', 'tanggal_lahir_pasangan',
        'tanggal_perkawinan', 'alamat_pasangan', 'jumlah_anak', 'jumlah_tanggungan',
        'no_hp', 'status_tanggungan', 'jenis_jabatan', 'atasan_id', 'bidang',
        'sub_bidang', 'kepala_ruangan_id' // <-- Tambahkan ini
    ];
    

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function riwayatKarier()
    {
        return $this->hasMany(RiwayatKarier::class);
    }

    public function riwayatTerakhir()
    {
        return $this->hasOne(RiwayatKarier::class)->latest('tanggal_perubahan');
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenPegawai::class);
    }

    public function riwayatPendidikan()
    {
        return $this->hasMany(RiwayatPendidikan::class);
    }

    public function riwayatPelatihan()
    {
        return $this->hasMany(RiwayatPelatihan::class);
    }

    public function anak()
    {
        return $this->hasMany(\App\Models\Anak::class, 'user_id');
    }

    public function riwayatMutasi()
    {
        return $this->hasMany(RiwayatMutasi::class);
    }

    public function strSip()
    {
        return $this->hasMany(StrSip::class);
    }

    public function getPangkatCleanAttribute(): ?string
    {
        if (!$this->pangkat) return null;
        // cocokkan "teks (III/c)"
        return preg_replace('/\s*\(.*$/', '', $this->pangkat);   // "Penata Tk. I"
    }

    public function getGolonganCleanAttribute(): ?string
    {
        if (!$this->pangkat) return null;
        if (preg_match('/\(([^)]+)\)/', $this->pangkat, $m)) {
            return $m[1];                                        // "III/c"
        }
        return null;
    }

    public function mutasiTerakhir()
    {
        return $this->hasOne(\App\Models\RiwayatMutasi::class, 'user_id')->latestOfMany('tanggal_mutasi');
    }

    public function pegawai()
    {
        return $this->belongsTo(\App\Models\Pegawai::class, 'pegawai_id');
    }

    public function kgb()
    {
        return $this->hasMany(Kgb::class);
    }

    public function atasan()
    {
        return $this->belongsTo(User::class, 'atasan_id');
    }
    
    public function kepalaRuangan()
    {
        return $this->belongsTo(User::class, 'kepala_ruangan_id');
    }

    public function bawahan()
    {
        return $this->hasMany(User::class, 'atasan_id');
    }
    
    public function sisaCuti()
    {
        return $this->hasMany(SisaCuti::class);
    }

    public function pengajuanCutisMengetahui()
    {
        return $this->belongsToMany(PengajuanCuti::class, 'cuti_mengetahui')
            ->withPivot(['status', 'urutan', 'disetujui_pada'])
            ->withTimestamps();
    }

    public function pejabatMengetahui()
    {
        return $this->hasOne(PejabatMengetahui::class);
    }


    

}
