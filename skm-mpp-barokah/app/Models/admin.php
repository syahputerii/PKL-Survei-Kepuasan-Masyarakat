<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Notifications\Notifiable;

/**
 * Model Admin untuk tabel `admin`
 * - Dipakai untuk autentikasi guard 'admin'
 * - Mendukung email verification (MustVerifyEmail)
 * - Menyesuaikan kolom password: `kata_sandi`
 * - Primary key: `id_pengguna`
 */
class Admin extends Authenticatable implements MustVerifyEmail
{
    use Notifiable, MustVerifyEmailTrait;

    /**
     * Nama tabel
     */
    protected $table = 'admin';

    /**
     * Primary key sesuai tabel `admin`
     */
    protected $primaryKey = 'id_pengguna';

    /**
     * Primary key bukan UUID
     */
    public $incrementing = true;

    /**
     * Tipe primary key
     */
    protected $keyType = 'int';

    /**
     * Tabel kamu sudah punya created_at & updated_at
     */
    public $timestamps = true;

    /**
     * Kolom tanggal/cast
     * - email_verified_at diperlukan untuk verifikasi email
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Kolom yang boleh diisi mass assignment
     * (sesuaikan jika ada kolom tambahan di tabel admin kamu)
     */
    protected $fillable = [
        'nama_lengkap',
        'username',
        'email',
        'kata_sandi',
        'role',
        'status',
        'id_instansi',
        'email_verified_at',
    ];

    /**
     * Kolom yang disembunyikan saat model di-serialize (JSON)
     */
    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    /**
     * Laravel default memakai kolom "password".
     * Karena tabel kamu pakai "kata_sandi", override di sini.
     */
    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    /**
     * Optional: jika tabel kamu TIDAK punya kolom remember_token,
     * ini mencegah error saat fitur "remember me" dipakai.
     * (Kalau tabel kamu punya remember_token, aman—boleh tetap ada method ini.)
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }
}