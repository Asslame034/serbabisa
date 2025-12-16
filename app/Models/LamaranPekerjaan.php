<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LamaranPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'lamaran_pekerjaan';

    protected $fillable = [
        'pekerjaan_id',
        'pekerja_id',
        'status',
        'pesan',
        'foto_path',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    // Relasi ke Pekerjaan
    public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class);
    }

    // Relasi ke User (Pekerja)
    public function pekerja()
    {
        return $this->belongsTo(User::class, 'pekerja_id');
    }

    // Relasi ke pesan chat
    public function messages()
    {
        return $this->hasMany(Message::class, 'lamaran_id');
    }
}
