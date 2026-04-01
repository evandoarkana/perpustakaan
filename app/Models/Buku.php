<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun',
        'stok'
    ];

    // Relasi ke transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}