<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StrukturOrganisasi;

class StrukturOrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan dulu jika perlu
        \DB::table('struktur_organisasi')->truncate();

        // STRUKTUR UTAMA
        $direktur = StrukturOrganisasi::create(['jabatan' => 'Direktur']);

        $tu = StrukturOrganisasi::create(['jabatan' => 'Kepala Bagian Tata Usaha']);
        $penunjang = StrukturOrganisasi::create(['jabatan' => 'Kepala Bidang Penunjang']);
        $pelayanan = StrukturOrganisasi::create(['jabatan' => 'Kepala Bidang Pelayanan']);
        $pengembangan = StrukturOrganisasi::create(['jabatan' => 'Kepala Bidang Pengembangan & Humas']);
        $fungsional = StrukturOrganisasi::create(['jabatan' => 'Kelompok Jabatan Fungsional']);

        // SUB JABATAN TATA USAHA
        StrukturOrganisasi::create([
            'jabatan' => 'Perencanaan',
            'parent_id' => $tu->id
        ]);
        StrukturOrganisasi::create([
            'jabatan' => 'Keuangan',
            'parent_id' => $tu->id
        ]);
        StrukturOrganisasi::create([
            'jabatan' => 'Umum & Kepegawaian',
            'parent_id' => $tu->id
        ]);

        // SUB JABATAN PENUNJANG
        StrukturOrganisasi::create([
            'jabatan' => 'Seksi Penunjang Klinik',
            'parent_id' => $penunjang->id
        ]);
        StrukturOrganisasi::create([
            'jabatan' => 'Seksi Penunjang Non Klinik',
            'parent_id' => $penunjang->id
        ]);

        // SUB JABATAN PELAYANAN
        StrukturOrganisasi::create([
            'jabatan' => 'Seksi Pelayanan Medis',
            'parent_id' => $pelayanan->id
        ]);
        StrukturOrganisasi::create([
            'jabatan' => 'Seksi Keperawatan & Kebidanan',
            'parent_id' => $pelayanan->id
        ]);

        // SUB JABATAN PENGEMBANGAN & HUMAS
        StrukturOrganisasi::create([
            'jabatan' => 'Seksi Pengembangan RS',
            'parent_id' => $pengembangan->id
        ]);
        StrukturOrganisasi::create([
            'jabatan' => 'Humas & Hukum',
            'parent_id' => $pengembangan->id
        ]);
    }
}
