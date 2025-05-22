<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function perencanaan()
    {
        return $this->hasOne(Perencanaan::class);
    }

    public function jurnals()
    {
        return $this->hasMany(Jurnal::class);
    }

    public function penilaian()
    {
        return $this->hasOne(Penilaian::class);
    }
}
