<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       // database/migrations/xxxx_xx_xx_add_jenis_jabatan_sebelumnya_to_riwayat_mutasis.php
Schema::table('riwayat_mutasi', function (Blueprint $table) {
    $table->string('jenis_jabatan_sebelumnya', 100)->nullable()->after('jenis_jabatan');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_mutasi', function (Blueprint $table) {
            //
        });
    }
};
