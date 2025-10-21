<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $fillable = [
        'nama_buku',
        'kategori',
        'gambar_buku',
        'jumlah_buku',
        'deskripsi_buku',
    ];

    public function pinjams(): HasMany
    {
        return $this->hasMany(Pinjam::class);
    }
}
