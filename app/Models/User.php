<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use Notifiable, HasFactory;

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

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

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
