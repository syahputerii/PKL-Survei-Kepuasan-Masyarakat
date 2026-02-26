<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email    = env('SUPERADMIN_EMAIL');
        $username = env('SUPERADMIN_USERNAME');
        $password = env('SUPERADMIN_PASSWORD');

        // Kalau env belum diisi, hentikan
        if (!$email || !$username || !$password) {
            return;
        }

        Admin::updateOrCreate(
            ['email' => $email],
            [
                'nama_lengkap'      => 'Super Admin',
                'username'          => $username,
                'email_verified_at' => now(),
                'kata_sandi'        => Hash::make($password),
                'role'              => 'super_admin',
                'status'            => 'aktif',
                'id_instansi'       => null,
            ]
        );
    }
}