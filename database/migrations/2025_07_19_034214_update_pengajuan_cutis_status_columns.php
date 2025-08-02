<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pengajuan_cutis', function (Blueprint $table) {
            // Hapus kolom status lama jika perlu
            $table->dropColumn('status');

            // Tambah kolom status baru
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->enum('status_operator', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->enum('status_atasan', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_cutis', function (Blueprint $table) {
            $table->dropColumn(['status', 'status_operator', 'status_atasan']);

            // Jika ingin rollback ke status lama
            $table->string('status')->default('menunggu');
        });
    }
};

