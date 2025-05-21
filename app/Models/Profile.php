<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'photo_profile',
        'no_handphone',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'gender',
        'asal_kampus',
        'jurusan',
        'semester',
        'ktp_path',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function absensi()
    {
        return $this->belongsTo(Absensi::class);
    }

    public function komentar()
    {
        return $this->hasMany(Komentar::class);
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }
}
