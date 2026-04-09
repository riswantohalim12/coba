<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiMapel extends Model
{
    use HasFactory;

    protected $table = 'nilai_mapels';

    protected $fillable = [
        'id_siswa',
        'id_guru',
        'id_mapel',
        'nilai_tugas',
        'nilai_ulangan',
        'nilai_akhir',
        'semester'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'id_mapel');
    }
}
