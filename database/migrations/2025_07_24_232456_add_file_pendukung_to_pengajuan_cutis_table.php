<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_file_pendukung_to_pengajuan_cutis_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pengajuan_cutis', function (Blueprint $table) {
            $table->string('file_pendukung')->nullable()->after('alasan');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_cutis', function (Blueprint $table) {
            $table->dropColumn('file_pendukung');
        });
    }
};
