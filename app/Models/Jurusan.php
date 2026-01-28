<?php

namespace App\Models;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusans';
    protected $fillable = [
        'nama_jurusan',
    ];

    public function daftarKelas() 
    {
        return $this->hasMany(Kelas::class);
    }

    public function daftarSiswa()
    {
        return $this->hasMany(Student::class);
    }
}
