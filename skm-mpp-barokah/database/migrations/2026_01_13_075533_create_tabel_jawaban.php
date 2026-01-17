<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jawaban', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id_jawaban');
            $table->unsignedBigInteger('id_survei');
            $table->unsignedBigInteger('id_pertanyaan');
            $table->integer('nilai_bintang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban');
    }
};
