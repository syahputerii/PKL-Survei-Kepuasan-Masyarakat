<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id_layanan');
            $table->string('nama_layanan');
            $table->unsignedBigInteger('id_instansi'); // FK nanti
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};

