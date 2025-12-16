<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pekerjaan extends Model
{
    use HasFactory;

    protected $table = 'pekerjaan';

    protected $fillable = [
        'judul',
        'deskripsi',
        'lokasi',
        'gaji',
        'kategori',
        'deadline',
        'image_path',
        'user_id',
        'is_completed',
    ];

    // Relasi ke User (jika pekerjaan diposting oleh user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
