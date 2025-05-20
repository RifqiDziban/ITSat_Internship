<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'perencanaan_id',
        'kerjasama',
        'kreativitas',
        'disiplin',
        'sikap',
        'kualitas_kerja',
        'total_nilai',
        'sertifikat_path',
        'pdf_path',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function perencanaan()
    {
        return $this->belongsTo(Perencanaan::class);
    }
}
