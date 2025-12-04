<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Tahun_ajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
  
public function index()
{
    $search = request()->input('search');
    $kelasId = request()->input('kelas');
    $jurusanId = request()->input('jurusan');
    $sort = request()->input('sort', 'nama_lengkap');
    $perPage = request()->input('per_page', 10);

    $query = DB::table('siswas')
        ->leftJoin('kelas_details', function ($join) {
            $join->on('kelas_details.siswa_id', '=', 'siswas.id')
                 ->where('kelas_details.status', 'aktif');
        })
        ->leftJoin('kelas', 'kelas.id', '=', 'kelas_details.kelas_id')
        ->leftJoin('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
        ->leftJoin('tahun_ajars', 'tahun_ajars.id', '=', 'kelas_details.tahun_ajar_id')
        ->select(
            'siswas.*',
            'kelas.nama_kelas as kelas_nama',
            'kelas.id as kelas_id',
            'jurusans.nama_jurusan as jurusan_nama',
            'jurusans.id as jurusan_id',
            'tahun_ajars.nama_tahun_ajar as tahun_nama'
        );

    // Search
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('siswas.nama_lengkap', 'LIKE', "%{$search}%")
              ->orWhere('siswas.nisn', 'LIKE', "%{$search}%")
              ->orWhere('kelas.nama_kelas', 'LIKE', "%{$search}%")
              ->orWhere('jurusans.nama_jurusan', 'LIKE', "%{$search}%");
        });
    }

    // Kelas Filter
    if ($kelasId) {
        $query->where('kelas.id', $kelasId);
    }

    // Jurusan Filter
    if ($jurusanId) {
        $query->where('jurusans.id', $jurusanId);
    }

    // Sort
    switch ($sort) {
        case 'nama_lengkap_desc':
            $query->orderBy('siswas.nama_lengkap', 'desc');
            break;
        case 'nisn':
            $query->orderBy('siswas.nisn', 'asc');
            break;
        case 'nisn_desc':
            $query->orderBy('siswas.nisn', 'desc');
            break;
        case 'kelas_nama':
            $query->orderBy('kelas.nama_kelas', 'asc');
            break;
        case 'kelas_nama_desc':
            $query->orderBy('kelas.nama_kelas', 'desc');
            break;
        default:
            $query->orderBy('siswas.nama_lengkap', 'asc');
            break;
    }

    $siswas = $query->paginate($perPage)->withQueryString();

    // Get lists for filters
    $kelasList = Kelas::orderBy('nama_kelas')->get();
    $jurusanList = Jurusan::orderBy('nama_jurusan')->get();

    return view('siswa.index', compact('siswas', 'kelasList', 'jurusanList'));
}

    public function create()
    {
        $jurusan = Jurusan::all();
        $kelas = Kelas::all();
        $tahunAjar = Tahun_ajar::all();

        return view('siswa.create', compact('jurusan', 'kelas', 'tahunAjar'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nisn' => 'required|unique:siswas,nisn',
        'nama_lengkap' => 'required',
        'jenis_kelamin' => 'required',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required',
        'jurusan_id' => 'required',
        'kelas_id' => 'required',
        'tahun_ajar_id' => 'required',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // <–– tambah ini
    ]);

    // Format tanggal
    $request->merge([
        'tanggal_lahir' => \Carbon\Carbon::parse($request->tanggal_lahir)->format('Y-m-d')
    ]);

    // ====== SIMPAN AVATAR ======
    $avatar = null;
    if ($request->hasFile('avatar')) {
        $avatar = $request->file('avatar')->store('siswa', 'public');
    }

    // ====== SIMPAN SISWA ======
    $siswa = Siswa::create([
        'nisn' => $request->nisn,
        'nama_lengkap' => $request->nama_lengkap,
        'avatar' => $avatar,
        'jenis_kelamin' => $request->jenis_kelamin,
        'tanggal_lahir' => $request->tanggal_lahir,
        'alamat' => $request->alamat,
        'jurusan_id' => $request->jurusan_id,
        'kelas_id' => $request->kelas_id,
        'tahun_ajar_id' => $request->tahun_ajar_id,
    ]);

    // ====== KELAS DETAIL ======
    DB::table('kelas_details')->insert([
        'siswa_id' => $siswa->id,
        'kelas_id' => $request->kelas_id,
        'tahun_ajar_id' => $request->tahun_ajar_id,
        'status' => 'aktif',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
}


    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);

        $kelasAktif = DB::table('kelas_details')
            ->join('kelas', 'kelas.id', '=', 'kelas_details.kelas_id')
            ->join('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
            ->join('tahun_ajars', 'tahun_ajars.id', '=', 'kelas_details.tahun_ajar_id')
            ->where('kelas_details.siswa_id', $id)
            ->where('kelas_details.status', 'aktif')
            ->select('kelas.nama_kelas','jurusans.nama_jurusan','tahun_ajars.nama_tahun_ajar')
            ->first();

        $riwayat = DB::table('kelas_details')
            ->join('kelas', 'kelas_details.kelas_id', '=', 'kelas.id')
            ->join('jurusans', 'kelas.jurusan_id', '=', 'jurusans.id')
            ->join('tahun_ajars', 'kelas_details.tahun_ajar_id', '=', 'tahun_ajars.id')
            ->where('kelas_details.siswa_id', $id)
            ->select(
                'kelas.nama_kelas',
                'jurusans.nama_jurusan',
                'tahun_ajars.nama_tahun_ajar',
                'kelas_details.status',
                'kelas_details.updated_at'
            )
            ->orderByRaw("kelas_details.status = 'aktif' DESC")
            ->orderBy('kelas_details.updated_at', 'DESC')
            ->get();

        $kelas = Kelas::all();
        $tahunAjar = Tahun_ajar::all();

        return view('siswa.show', compact('siswa','kelasAktif','riwayat','kelas','tahunAjar'));
    }

    public function naikKelas(Request $request, $id)
    {
        $request->validate([
            'kelas_id' => 'required',
            'tahun_ajar_id' => 'required',
        ]);

        DB::table('kelas_details')
            ->where('siswa_id', $id)
            ->where('status', 'aktif')
            ->update(['status' => 'nonaktif']);

        DB::table('kelas_details')->insert([
            'siswa_id' => $id,
            'kelas_id' => $request->kelas_id,
            'tahun_ajar_id' => $request->tahun_ajar_id,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Siswa berhasil naik kelas!');
    }

    public function edit(Siswa $siswa)
    {
        $jurusan = Jurusan::all();
        $kelas = Kelas::all();
        $tahunAjar = Tahun_ajar::all();

        return view('siswa.edit', compact('siswa', 'jurusan', 'kelas', 'tahunAjar'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nisn' => 'required|unique:siswas,nisn,' . $siswa->id,
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'jurusan_id' => 'required',
            'kelas_id' => 'required',
            'tahun_ajar_id' => 'required',
        ]);

        // Format tanggal_lahir ke Y-m-d
        $request->merge([
            'tanggal_lahir' => \Carbon\Carbon::parse($request->tanggal_lahir)->format('Y-m-d')
        ]);

        // simpan data lama
        $oldKelas = $siswa->kelas_id;
        $oldTahunAjar = $siswa->tahun_ajar_id;

        // update data siswa
        $siswa->update($request->all());

        // cek apakah ada perubahan kelas / tahun ajar
        if ($oldKelas != $request->kelas_id || $oldTahunAjar != $request->tahun_ajar_id) {

            // nonaktifkan kelas aktif lama
            DB::table('kelas_details')
                ->where('siswa_id', $siswa->id)
                ->where('status', 'aktif')
                ->update(['status' => 'nonaktif']);

            // masukkan riwayat baru
            DB::table('kelas_details')->insert([
                'siswa_id' => $siswa->id,
                'kelas_id' => $request->kelas_id,
                'tahun_ajar_id' => $request->tahun_ajar_id,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

   public function destroy(Siswa $siswa)
{
    if ($siswa->avatar && \Storage::disk('public')->exists($siswa->avatar)) {
        \Storage::disk('public')->delete($siswa->avatar);
    }

    $siswa->delete();

    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
}

}