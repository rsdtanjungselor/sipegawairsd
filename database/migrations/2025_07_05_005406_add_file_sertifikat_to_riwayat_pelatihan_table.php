<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_add_file_sertifikat_to_riwayat_pelatihan_table.php
public function up()
{
    Schema::table('riwayat_pelatihan', function (Blueprint $table) {
        $table->string('file_sertifikat')->nullable();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_pelatihan', function (Blueprint $table) {
            //
        });
    }
};
