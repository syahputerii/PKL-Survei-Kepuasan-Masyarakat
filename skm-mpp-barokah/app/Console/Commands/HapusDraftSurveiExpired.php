<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DraftSurvei;

class HapusDraftSurveiExpired extends Command
{
    protected $signature = 'draft:cleanup';

    protected $description = 'Hapus draft survei yang sudah expired lebih dari 7 hari';

    public function handle()
    {
        $jumlah = DraftSurvei::whereNotNull('expired_at')
            ->where('expired_at', '<=', now())
            ->delete();

        $this->info("Draft expired terhapus: {$jumlah}");

        return Command::SUCCESS;
    }
}