<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nis',
        'kelas',
        'jurusan',
        'alamat',
        'no_hp',
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}