<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karya extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'file_path',
        'file_name',
        'file_type',
        'file_size'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
