<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kelas extends Model

{

    protected $table = 'kelas';
    use HasFactory;
    protected $fillable = [
        'nama_kelas',
        'level_kelas',
        'jurusan_id',
        
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }


    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }


    public function kelasDetails()
    {
        return $this->hasMany(kelas_details::class);
    }

   
}
