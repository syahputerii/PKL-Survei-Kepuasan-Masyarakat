<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        // layanan -> instansi
        Schema::table('layanan', function (Blueprint $table) {
            $table->foreign('id_instansi')
                  ->references('id_instansi')
                  ->on('instansi')
                  ->onDelete('cascade');
        });

        // admin -> instansi
        Schema::table('admin', function (Blueprint $table) {
            $table->foreign('id_instansi')
                  ->references('id_instansi')
                  ->on('instansi')
                  ->onDelete('cascade');
        });

        // survei -> responden, instansi, layanan
        Schema::table('survei', function (Blueprint $table) {
            $table->foreign('id_responden')
                  ->references('id_responden')
                  ->on('responden')
                  ->onDelete('cascade');

            $table->foreign('id_instansi')
                  ->references('id_instansi')
                  ->on('instansi')
                  ->onDelete('cascade');

            $table->foreign('id_layanan')
                  ->references('id_layanan')
                  ->on('layanan')
                  ->onDelete('cascade');
        });

        // pertanyaan -> kategori_pertanyaan
        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->foreign('id_kategori')
                  ->references('id_kategori')
                  ->on('kategori_pertanyaan')
                  ->onDelete('cascade');
        });

        // jawaban -> survei, pertanyaan
        Schema::table('jawaban', function (Blueprint $table) {
            $table->foreign('id_survei')
                  ->references('id_survei')
                  ->on('survei')
                  ->onDelete('cascade');

            $table->foreign('id_pertanyaan')
                  ->references('id_pertanyaan')
                  ->on('pertanyaan')
                  ->onDelete('cascade');
        });

        // penerima_survei -> layanan
        Schema::table('penerima_survei', function (Blueprint $table) {
            $table->foreign('id_layanan')
                  ->references('id_layanan')
                  ->on('layanan')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->dropForeign(['id_instansi']);
        });

        Schema::table('admin', function (Blueprint $table) {
            $table->dropForeign(['id_instansi']);
        });

        Schema::table('survei', function (Blueprint $table) {
            $table->dropForeign(['id_responden']);
            $table->dropForeign(['id_instansi']);
            $table->dropForeign(['id_layanan']);
        });

        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
        });

        Schema::table('jawaban', function (Blueprint $table) {
            $table->dropForeign(['id_survei']);
            $table->dropForeign(['id_pertanyaan']);
        });

        Schema::table('penerima_survei', function (Blueprint $table) {
            $table->dropForeign(['id_layanan']);
        });
    }
};
