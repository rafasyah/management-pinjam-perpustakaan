<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pinjam extends Model
{
    protected $fillable = [
        'nama_peminjam',
        'buku_id',
        'jumlah_buku',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }
}
