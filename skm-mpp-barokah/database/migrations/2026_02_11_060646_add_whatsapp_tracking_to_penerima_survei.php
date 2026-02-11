<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('penerima_survei', function (Blueprint $table) {
            if (!Schema::hasColumn('penerima_survei', 'send_status')) {
                $table->string('send_status', 20)->default('pending')->after('status');
                // pending | queued | sent | failed | rate_limited
            }

            if (!Schema::hasColumn('penerima_survei', 'last_sent_at')) {
                $table->timestamp('last_sent_at')->nullable()->after('tanggal_kirim');
            }

            if (!Schema::hasColumn('penerima_survei', 'last_error')) {
                $table->text('last_error')->nullable()->after('last_sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penerima_survei', function (Blueprint $table) {
            if (Schema::hasColumn('penerima_survei', 'last_error')) $table->dropColumn('last_error');
            if (Schema::hasColumn('penerima_survei', 'last_sent_at')) $table->dropColumn('last_sent_at');
            if (Schema::hasColumn('penerima_survei', 'send_status')) $table->dropColumn('send_status');
        });
    }
};