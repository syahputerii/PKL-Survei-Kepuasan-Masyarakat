<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PenerimaSurvei extends Model
{
    use SoftDeletes;

    protected $table = 'penerima_survei';

    protected $primaryKey = 'id_penerima';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'token',
        'nama',
        'no_whatsapp',
        'tanggal_kirim',
        'last_sent_at',
        'last_error',
        'tanggal_isi',
        'status',
        'send_status',
        'id_layanan',
        'deleted_by',
        'restored_at',
        'restored_by',
    ];

    protected $casts = [
        'tanggal_kirim' => 'datetime',
        'last_sent_at'  => 'datetime',
        'tanggal_isi'   => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'deleted_at'    => 'datetime',
        'restored_at'   => 'datetime',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan');
    }

    public function scopeQueued($query)
    {
        return $query->where('send_status', 'queued');
    }

    public function scopeSending($query)
    {
        return $query->where('send_status', 'sending');
    }

    public function scopeSent($query)
    {
        return $query->where('send_status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('send_status', 'failed');
    }

    public function scopeFilled($query)
    {
        return $query->where('status', 'filled');
    }

    public function scopeNotFilled($query)
    {
        return $query->where('status', 'not_filled');
    }

    public function getDisplayStatusAttribute(): string
    {
        if ($this->status === 'filled') {
            return 'filled';
        }

        if ($this->send_status === 'queued') {
            return 'queued';
        }

        if ($this->send_status === 'sending') {
            return 'sending';
        }

        if ($this->send_status === 'failed') {
            return 'failed';
        }

        if ($this->send_status === 'sent' && $this->status === 'not_filled') {
            return 'not_filled';
        }

        if ($this->send_status === 'sent') {
            return 'sent';
        }

        return $this->status ?? 'queued';
    }
}