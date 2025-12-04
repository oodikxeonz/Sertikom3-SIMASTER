<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nisn',
        'nama_lengkap',
        'avatar',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'jurusan_id',
        'kelas_id',
        'tahun_ajar_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Tambahkan accessor untuk format input date
    public function getTanggalLahirInputAttribute()
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->format('Y-m-d') : null;
    }

    // Accessor untuk display
    public function getTanggalLahirDisplayAttribute()
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->translatedFormat('d F Y') : '-';
    }

    // Accessor untuk jenis kelamin yang lebih robust
    public function getJenisKelaminFormattedAttribute()
    {
        $jk = strtolower(trim($this->jenis_kelamin));
        
        if (in_array($jk, ['l', 'laki-laki', 'male', 'pria', '0'])) {
            return [
                'text' => 'Laki-laki',
                'badge' => 'bg-blue-100 text-blue-800',
                'short' => 'L'
            ];
        } else {
            return [
                'text' => 'Perempuan',
                'badge' => 'bg-pink-100 text-pink-800',
                'short' => 'P'
            ];
        }
    }

    public function tahun_ajar()
    {
        return $this->belongsTo(tahun_ajar::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function kelas()
    {
        return $this->belongsTo(kelas::class);
    }

    public function kelasDetails()
    {
        return $this->hasMany(kelas_details::class);
    }
}