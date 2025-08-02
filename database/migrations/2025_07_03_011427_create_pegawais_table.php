<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('nama');
            $table->string('nip_nrtk')->unique();
            $table->string('pangkat')->nullable();
            $table->string('jabatan')->nullable();
            $table->date('tmt')->nullable();
            $table->integer('lama_kerja')->nullable(); // bisa dihitung otomatis juga
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->integer('umur')->nullable(); // bisa dihitung otomatis juga
            $table->string('agama')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('nik')->nullable();
            $table->enum('status_pegawai', [
                'PNS', 'PPPK', 
                'TK APBD', 'TK BLUD',
                'Keluar', 'Pensiun', 'Meninggal Dunia'
            ]);
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('ruangan')->nullable();
            $table->text('keterangan_keluar_pensiun')->nullable();

            $table->string('foto')->nullable(); // untuk simpan path foto 4x6

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
