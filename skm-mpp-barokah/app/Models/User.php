<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    // ✅ Pakai tabel admin
    protected $table = 'admin';

    // ✅ Primary key kamu
    protected $primaryKey = 'id_pengguna';

    // Kalau primary key bukan auto increment integer, tambahkan:
    // public $incrementing = true;
    // protected $keyType = 'int';

    protected $fillable = [
        'nama_lengkap',
        'username',
        'email',
        'kata_sandi',
        'role',
        'status',
        'id_instansi',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    /**
     * Laravel Auth akan memakai kolom ini sebagai password
     */
    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }
}