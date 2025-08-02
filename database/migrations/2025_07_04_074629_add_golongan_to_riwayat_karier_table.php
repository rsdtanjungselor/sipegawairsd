<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('riwayat_karier', function (Blueprint $table) {
            $table->string('golongan_sebelumnya')->nullable()->after('pangkat_sebelumnya');
            $table->string('golongan_baru')->nullable()->after('pangkat_baru');
        });
    }
    
    public function down()
    {
        Schema::table('riwayat_karier', function (Blueprint $table) {
            $table->dropColumn(['golongan_sebelumnya', 'golongan_baru']);
        });
    }
    
};
