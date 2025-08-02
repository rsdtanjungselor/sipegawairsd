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
        Schema::table('pengajuan_sip', function (Blueprint $table) {
            DB::statement("ALTER TABLE pengajuan_sip 
                MODIFY status ENUM('menunggu','disetujui','ditolak','selesai') 
                DEFAULT 'menunggu'");
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
