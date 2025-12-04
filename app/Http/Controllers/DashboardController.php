<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Tahun_ajar;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Hitung statistik
        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();
        $totalJurusan = Jurusan::count();
        $totalTahunAjar = Tahun_ajar::count();
        
        // Ambil data untuk filter
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $jurusanList = Jurusan::orderBy('nama_jurusan')->get();
        
        // Query untuk data siswa dengan filter
        $siswaQuery = Siswa::with(['kelas', 'jurusan'])
            ->orderBy('created_at', 'desc');
        
        // Filter berdasarkan kelas
        if ($request->has('kelas_id') && $request->kelas_id != '') {
            $siswaQuery->where('kelas_id', $request->kelas_id);
        }
        
        // Filter berdasarkan jurusan
        if ($request->has('jurusan_id') && $request->jurusan_id != '') {
            $siswaQuery->where('jurusan_id', $request->jurusan_id);
        }
        
        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $siswaQuery->where(function($query) use ($search) {
                $query->where('nama_lengkap', 'like', '%' . $search . '%')
                      ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }
        
        // Paginate hasil
        $siswas = $siswaQuery->paginate(10)->withQueryString();
        
        return view('dashboard', compact(
            'totalSiswa',
            'totalKelas',
            'totalJurusan',
            'totalTahunAjar',
            'siswas',
            'kelasList',
            'jurusanList'
        ));
    }
}