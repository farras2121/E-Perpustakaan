<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class book extends Model
{
    protected $fillable = [
        'Judul',
        'Penulis',
        'Kategori',
        'Tahun_terbit',
        'Jumlah_stok',
        'loan_status',
        'status',
        'Deskripsi',
    ];

    public function loans()
    {
        return $this->hasMany(pinjamBuku::class);
    }
}
