<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            // Menambahkan kolom remember_token (nullable)
            // setelah kata_sandi supaya rapi (opsional)
            $table->rememberToken()->nullable()->after('kata_sandi');
        });
    }

    public function down(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            $table->dropColumn('remember_token');
        });
    }
};