<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'admin';

    protected $primaryKey = 'id_pengguna';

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

    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }
}