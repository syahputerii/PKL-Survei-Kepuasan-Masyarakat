<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboard_settings', function (Blueprint $table) {
            $table->id();

            // periode publik yang akan dipakai dashboard masyarakat
            $table->enum('public_periode', ['harian', 'bulanan', 'triwulan'])
                ->default('bulanan');

            // apakah setting ini disinkronkan ke dashboard masyarakat
            $table->boolean('is_public_sync')->default(false);

            // kapan terakhir dipublikasikan ke masyarakat
            $table->timestamp('published_at')->nullable();

            // siapa admin yang terakhir mengubah
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_settings');
    }
};