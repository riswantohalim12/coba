<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapels';

    protected $fillable = ['nama'];

    public function nilaiMapels()
    {
        return $this->hasMany(NilaiMapel::class, 'id_mapel');
    }
}
