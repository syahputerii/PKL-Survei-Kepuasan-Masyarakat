<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pertanyaan extends Model
{
    use SoftDeletes;

    protected $table = 'pertanyaan';

    protected $primaryKey = 'id_pertanyaan';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'restored_at' => 'datetime',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriPertanyaan::class, 'id_kategori', 'id_kategori');
    }
}