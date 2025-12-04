<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
{
    $search = request()->input('search');
    $level = request()->input('level');
    $sort = request()->input('sort', 'nama_kelas');
    $perPage = request()->input('per_page', 10);

    $query = Kelas::with('jurusan');

    // Search
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('nama_kelas', 'LIKE', "%{$search}%")
              ->orWhere('level_kelas', 'LIKE', "%{$search}%")
              ->orWhereHas('jurusan', function($q) use ($search) {
                  $q->where('nama_jurusan', 'LIKE', "%{$search}%");
              });
        });
    }

    // Level Filter
    if ($level) {
        $query->where('level_kelas', $level);
    }

    // Sort
    switch ($sort) {
        case 'nama_kelas_desc':
            $query->orderBy('nama_kelas', 'desc');
            break;
        case 'level_kelas':
            $query->orderByRaw("FIELD(level_kelas, 'X', 'XI', 'XII')");
            break;
        case 'level_kelas_desc':
            $query->orderByRaw("FIELD(level_kelas, 'XII', 'XI', 'X')");
            break;
        default:
            $query->orderBy('nama_kelas', 'asc');
            break;
    }

    $kelas = $query->paginate($perPage)->withQueryString();

    return view('kelas.index', compact('kelas'));
}

    public function create()
    {
        $jurusan = Jurusan::orderBy('nama_jurusan')->get();
        return view('kelas.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'level_kelas' => 'required|string|max:50',
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        Kelas::create($request->only('nama_kelas', 'level_kelas', 'jurusan_id'));

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $jurusan = Jurusan::orderBy('nama_jurusan')->get();
        return view('kelas.edit', compact('kelas', 'jurusan'));
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'level_kelas' => 'required|string|max:50',
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        $kelas->update($request->only('nama_kelas', 'level_kelas', 'jurusan_id'));

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')
                         ->with('error', 'Kelas berhasil dihapus!');
    }
}
