<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('admin', function (Blueprint $table) {

            // tambah kolom role
            $table->enum('role', ['super_admin', 'admin_instansi'])
                  ->after('kata_sandi');

            // ubah id_instansi jadi nullable
            $table->unsignedBigInteger('id_instansi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('admin', function (Blueprint $table) {

            $table->dropColumn('role');

            $table->unsignedBigInteger('id_instansi')->nullable(false)->change();
        });
    }
};
