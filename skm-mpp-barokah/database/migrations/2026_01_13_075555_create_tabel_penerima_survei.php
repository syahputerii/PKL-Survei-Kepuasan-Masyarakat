<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penerima_survei', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id_penerima');
            $table->string('nama');
            $table->string('no_whatsapp');
            $table->date('tanggal_kirim')->nullable();
            $table->date('tanggal_isi')->nullable();
            $table->string('status')->nullable();
            $table->unsignedBigInteger('id_layanan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerima_survei');
    }
};