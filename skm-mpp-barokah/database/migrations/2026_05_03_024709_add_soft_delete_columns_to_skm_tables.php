<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom soft delete ke tabel-tabel utama.
     */
    public function up(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('updated_at');
            $table->unsignedBigInteger('deleted_by')->nullable()->after('deleted_at');
            $table->timestamp('restored_at')->nullable()->after('deleted_by');
            $table->unsignedBigInteger('restored_by')->nullable()->after('restored_at');
        });

        Schema::table('instansi', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('updated_at');
            $table->unsignedBigInteger('deleted_by')->nullable()->after('deleted_at');
            $table->timestamp('restored_at')->nullable()->after('deleted_by');
            $table->unsignedBigInteger('restored_by')->nullable()->after('restored_at');
        });

        Schema::table('layanan', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('updated_at');
            $table->unsignedBigInteger('deleted_by')->nullable()->after('deleted_at');
            $table->timestamp('restored_at')->nullable()->after('deleted_by');
            $table->unsignedBigInteger('restored_by')->nullable()->after('restored_at');
        });

        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('updated_at');
            $table->unsignedBigInteger('deleted_by')->nullable()->after('deleted_at');
            $table->timestamp('restored_at')->nullable()->after('deleted_by');
            $table->unsignedBigInteger('restored_by')->nullable()->after('restored_at');
        });

        Schema::table('penerima_survei', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('updated_at');
            $table->unsignedBigInteger('deleted_by')->nullable()->after('deleted_at');
            $table->timestamp('restored_at')->nullable()->after('deleted_by');
            $table->unsignedBigInteger('restored_by')->nullable()->after('restored_at');
        });
    }

    /**
     * Menghapus kembali kolom soft delete jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            $table->dropColumn([
                'deleted_at',
                'deleted_by',
                'restored_at',
                'restored_by',
            ]);
        });

        Schema::table('instansi', function (Blueprint $table) {
            $table->dropColumn([
                'deleted_at',
                'deleted_by',
                'restored_at',
                'restored_by',
            ]);
        });

        Schema::table('layanan', function (Blueprint $table) {
            $table->dropColumn([
                'deleted_at',
                'deleted_by',
                'restored_at',
                'restored_by',
            ]);
        });

        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->dropColumn([
                'deleted_at',
                'deleted_by',
                'restored_at',
                'restored_by',
            ]);
        });

        Schema::table('penerima_survei', function (Blueprint $table) {
            $table->dropColumn([
                'deleted_at',
                'deleted_by',
                'restored_at',
                'restored_by',
            ]);
        });
    }
};