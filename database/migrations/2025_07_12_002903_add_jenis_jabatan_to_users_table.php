<?php

use Illuminate\Database\Migrations\Migration;
// database/migrations/xxxx_xx_xx_xxxxxx_add_jenis_jabatan_to_users_table.php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // letakkan setelah kolom “jabatan” supaya tetap berdekatan
            $table->string('jenis_jabatan', 50)
                  ->nullable()
                  ->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('jenis_jabatan');
        });
    }
};

