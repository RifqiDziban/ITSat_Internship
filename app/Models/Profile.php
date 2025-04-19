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
        'nama_lengkap',
        'no_handphone',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'gender',
        'asal_kampus',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);  // Relasi ke model User
    }
}
