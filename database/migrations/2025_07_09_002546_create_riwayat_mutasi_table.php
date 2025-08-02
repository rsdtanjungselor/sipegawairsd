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
       // database/migrations/xxxx_xx_xx_create_riwayat_mutasi_table.php
Schema::create('riwayat_mutasi', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->string('dari_ruangan')->nullable();
    $table->string('ke_ruangan')->nullable();
    $table->string('dari_jabatan')->nullable();
    $table->string('ke_jabatan')->nullable();
    $table->date('tanggal_mutasi')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_mutasi');
    }
};
