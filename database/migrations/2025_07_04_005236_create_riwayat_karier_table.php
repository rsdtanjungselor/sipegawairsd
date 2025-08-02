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
        Schema::create('riwayat_karier', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('pangkat_sebelumnya')->nullable();
            $table->string('jabatan_sebelumnya')->nullable();
            $table->string('pangkat_baru')->nullable();
            $table->string('jabatan_baru')->nullable();
            $table->date('tanggal_perubahan');
            $table->string('sk_dasar')->nullable(); // file
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_karier');
    }
};
