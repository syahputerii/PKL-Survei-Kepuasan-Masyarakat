<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('draft_survei', function (Blueprint $table) {
            $table->id('id_draft');

            $table->string('draft_token', 100)->unique();
            $table->unsignedTinyInteger('last_step')->default(1);

            $table->string('nama_lengkap')->nullable();
            $table->unsignedInteger('usia')->nullable();
            $table->text('alamat')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('jenis_kelamin', 30)->nullable();
            $table->string('pendidikan_terakhir', 100)->nullable();

            $table->unsignedBigInteger('id_instansi')->nullable();
            $table->unsignedBigInteger('id_layanan')->nullable();

            $table->json('jawaban_json')->nullable();

            $table->decimal('ikm_keseluruhan', 4, 2)->nullable();
            $table->text('kritik')->nullable();
            $table->text('saran')->nullable();

            $table->timestamp('expired_at')->nullable();

            $table->timestamps();

            $table->index('expired_at');
            $table->index('id_instansi');
            $table->index('id_layanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('draft_survei');
    }
};