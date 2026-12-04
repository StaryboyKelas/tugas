<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class guru extends Model
{
    protected $fillable = [
        'nip',
        'nama_guru',
        'jenis_kelamin',
        'alamat'
    ];

    // Relasi Many-to-Many ke mata pelajaran
    public function mapels()
    {
        return $this->belongsToMany(
            Mapel::class,
            'guru_mapel',
            'guru_id',
            'mapel_id'
        );
    }
}
