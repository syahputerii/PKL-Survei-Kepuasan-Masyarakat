<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DraftSurvei extends Model
{
    use HasFactory;

    protected $table = 'draft_survei';
    protected $primaryKey = 'id_draft';

    protected $fillable = [
        'draft_token',
        'last_step',
        'nama_lengkap',
        'usia',
        'alamat',
        'pekerjaan',
        'jenis_kelamin',
        'pendidikan_terakhir',
        'id_instansi',
        'id_layanan',
        'jawaban_json',
        'ikm_keseluruhan',
        'kritik',
        'saran',
        'expired_at',
    ];

    protected $casts = [
        'jawaban_json' => 'array',
        'expired_at' => 'datetime',
    ];
}