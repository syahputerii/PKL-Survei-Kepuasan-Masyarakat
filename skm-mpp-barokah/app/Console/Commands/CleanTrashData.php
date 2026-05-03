<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanTrashData extends Command
{
    protected $signature = 'trash:clean';

    protected $description = 'Menghapus permanen data tempat sampah yang sudah melewati batas retensi.';

    public function handle()
    {
        $retentionDays = (int) config('app.trash_retention_days', 30);
        $limitDate = now()->subDays($retentionDays);

        $totalDeleted = 0;

        DB::beginTransaction();

        try {
            if (Schema::hasTable('layanan') && Schema::hasColumn('layanan', 'deleted_at')) {
                $totalDeleted += DB::table('layanan')
                    ->whereNotNull('deleted_at')
                    ->where('deleted_at', '<=', $limitDate)
                    ->delete();
            }

            if (Schema::hasTable('pertanyaan') && Schema::hasColumn('pertanyaan', 'deleted_at')) {
                $totalDeleted += DB::table('pertanyaan')
                    ->whereNotNull('deleted_at')
                    ->where('deleted_at', '<=', $limitDate)
                    ->delete();
            }

            if (Schema::hasTable('admin') && Schema::hasColumn('admin', 'deleted_at')) {
                $totalDeleted += DB::table('admin')
                    ->whereNotNull('deleted_at')
                    ->where('deleted_at', '<=', $limitDate)
                    ->where(function ($query) {
                        $query->whereNull('role')
                            ->orWhereRaw('LOWER(role) != ?', ['super_admin']);
                    })
                    ->delete();
            }

            if (Schema::hasTable('instansi') && Schema::hasColumn('instansi', 'deleted_at')) {
                $instansiIds = DB::table('instansi')
                    ->whereNotNull('deleted_at')
                    ->where('deleted_at', '<=', $limitDate)
                    ->pluck('id_instansi');

                if ($instansiIds->isNotEmpty()) {
                    if (Schema::hasTable('layanan') && Schema::hasColumn('layanan', 'id_instansi')) {
                        DB::table('layanan')
                            ->whereIn('id_instansi', $instansiIds)
                            ->whereNotNull('deleted_at')
                            ->delete();
                    }

                    $totalDeleted += DB::table('instansi')
                        ->whereIn('id_instansi', $instansiIds)
                        ->whereNotNull('deleted_at')
                        ->delete();
                }
            }

            DB::commit();

            $this->info("Berhasil menghapus {$totalDeleted} data dari tempat sampah.");

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollBack();

            $this->error('Gagal membersihkan tempat sampah: ' . $e->getMessage());

            return Command::FAILURE;
        }
    }
}