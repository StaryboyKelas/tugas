<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class mapel extends Model
{
    protected $fillable = [
        'nama_mapel'
    ];

    // Relasi Many-to-Many ke guru
    public function gurus()
    {
        return $this->belongsToMany(
            Guru::class,
            'guru_mapel',
            'mapel_id',
            'guru_id'
        );
    }
}
