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
       // Dalam file migrasi:
    Schema::table('sisa_cuti', function (Blueprint $table) {
        $table->integer('diambil')->default(0)->after('jumlah');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sisa_cuti', function (Blueprint $table) {
            //
        });
    }
};
