<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('survei', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id_survei');

            $table->unsignedBigInteger('id_responden');
            $table->unsignedBigInteger('id_instansi');
            $table->unsignedBigInteger('id_layanan');

            $table->decimal('ikm_keseluruhan', 5, 2)->nullable();
            $table->text('kritik')->nullable();
            $table->text('saran')->nullable();
            $table->integer('progress')->default(0);
            $table->boolean('status_submit')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survei');
    }
};
