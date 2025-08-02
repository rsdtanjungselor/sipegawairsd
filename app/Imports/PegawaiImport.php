<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PegawaiImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // ✅ Validasi: pastikan kolom 'nama' tidak kosong
        if (empty($row['nama']) || empty($row['email'])) {
            return null;
        }

        // Tambahkan ini untuk keamanan waktu proses besar
        set_time_limit(300);

        $user = User::create([
            'name' => $row['nama'], // Kolom nama dari Excel
            'email' => $row['email'],
            'password' => Hash::make('pegawai123'),
            'nip' => $row['nip'] ?? null,
            'jabatan' => $row['jabatan'] ?? null,
            'pangkat' => $row['pangkat'] ?? null,
            'ruangan' => $row['ruangan'] ?? null,
            'status_pegawai' => $row['status_pegawai'] ?? null,
            'pendidikan_terakhir' => $row['pendidikan'] ?? null,
        ]);

        // ✅ Tambahkan role secara default
        $user->assignRole('Pegawai');

        return $user;
    }
}
