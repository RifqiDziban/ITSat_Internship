<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'perencanaan_id', 'profile_id', 'pekan_ke', 'tanggal_mulai', 'tanggal_akhir', 'task'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function perencanaan()
    {
        return $this->belongsTo(Perencanaan::class);
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    // Pastikan nama relasi ini benar
    public function komentar() // singular
    {
        return $this->hasMany(Komentar::class); // pastikan relasi hasMany
    }
}


