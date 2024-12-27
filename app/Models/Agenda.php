<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $table = 'agenda';

    protected $fillable = [
        'id_user',
        'judul',
        'tanggal',
        'deskripsi',
        'waktu',
        'tempat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
