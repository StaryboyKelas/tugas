<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kelas extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_kelas'
    ];
    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
}
