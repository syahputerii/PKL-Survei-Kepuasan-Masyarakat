<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaSurvei extends Model
{
    protected $table = 'penerima_survei';

    protected $primaryKey = 'id_penerima'; // sesuaikan kalau beda
    public $incrementing = true;

    protected $fillable = [
        'nama',
        'no_whatsapp',
        'id_layanan',
        'tanggal_kirim',
        'tanggal_isi',
        'status',
        'token',
        'send_status',
        'last_sent_at',
        'last_error',
    ];

    protected $casts = [
        'tanggal_kirim' => 'datetime',
        'tanggal_isi'   => 'datetime',
        'last_sent_at'  => 'datetime',
    ];
}