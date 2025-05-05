<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    use HasFactory;

    protected $fillable = ['jurnal_id', 'komentar'];

    // Relasi dengan model Jurnal
    public function jurnal()
    {
        return $this->belongsTo(Jurnal::class);
    }

    // Relasi dengan model User (jika diperlukan untuk mengambil data user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


