<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'nisn',
        'nama',
        'jenis_kelamin',
        'jurusan_id',
        'kelas_id'
    ];
    // Relasi ke jurusan
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    // Relasi ke kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
