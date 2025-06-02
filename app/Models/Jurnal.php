<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    use HasFactory;

    const STATUS_EMPTY = 'empty';
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'perencanaan_id',
        'pekan_ke',
        'tanggal_mulai',
        'tanggal_akhir',
        'task',
        'status',
        'reviewer_comment'
    ];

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
}
