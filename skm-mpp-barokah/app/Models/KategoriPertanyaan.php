<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPertanyaan extends Model
{
    protected $table = 'kategori_pertanyaan';

    protected $primaryKey = 'id_kategori';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $guarded = [];

    public function pertanyaan()
    {
        return $this->hasMany(Pertanyaan::class, 'id_kategori', 'id_kategori');
    }
}