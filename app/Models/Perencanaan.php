<?php

// app/Models/Perencanaan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perencanaan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'jobdesk', 'tanggal_mulai', 'tanggal_akhir', 'fee'
    ];

    public function perencanaan()
    {
        return $this->belongsTo(Perencanaan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function komentar()
    {
        return $this->hasMany(Komentar::class);
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }

        public function penilaian()
    {
        return $this->hasOne(Penilaian::class);
    }

}

