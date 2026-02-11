<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaSurvei extends Model
{
    use HasFactory;

    protected $table = 'penerima_survei';
    protected $primaryKey = 'id_penerima';

    protected $fillable = [
        'nama',
        'no_whatsapp',
        'tanggal_kirim',
        'tanggal_isi',
        'status',
        'id_layanan',
        'token', // hapus ini kalau kolom token belum ada
    ];

    protected $casts = [
        'tanggal_kirim' => 'datetime',
        'tanggal_isi'   => 'datetime',
    ];
}