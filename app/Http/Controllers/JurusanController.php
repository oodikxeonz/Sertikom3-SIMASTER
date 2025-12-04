<?php

namespace App\Http\Controllers;

use App\Models\jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $search = request()->input('search');
    $sort = request()->input('sort', 'kode_jurusan');
    $perPage = request()->input('per_page', 10);

    $query = Jurusan::query();

    // Search
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('kode_jurusan', 'LIKE', "%{$search}%")
              ->orWhere('nama_jurusan', 'LIKE', "%{$search}%");
        });
    }

    // Sort
    switch ($sort) {
        case 'kode_jurusan_desc':
            $query->orderBy('kode_jurusan', 'desc');
            break;
        case 'nama_jurusan':
            $query->orderBy('nama_jurusan', 'asc');
            break;
        case 'nama_jurusan_desc':
            $query->orderBy('nama_jurusan', 'desc');
            break;
        default:
            $query->orderBy('kode_jurusan', 'asc');
            break;
    }

    $jurusan = $query->paginate($perPage)->withQueryString();

    return view('jurusan.index', compact('jurusan'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_jurusan' => 'required|unique:jurusans,kode_jurusan',
            'nama_jurusan' => 'required',
        ]);

        jurusan::create([
            'kode_jurusan' => $request->kode_jurusan,
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return redirect()->route('jurusan.index')
                         ->with('success', 'Jurusan berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $jurusan = jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $jurusan = jurusan::findOrFail($id);

        $request->validate([
            'kode_jurusan' => 'required|unique:jurusans,kode_jurusan,' . $id,
            'nama_jurusan' => 'required',
        ]);

        $jurusan->update([
            'kode_jurusan' => $request->kode_jurusan,
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return redirect()->route('jurusan.index')
                         ->with('success', 'Jurusan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $jurusan = jurusan::findOrFail($id);
        $jurusan->delete();

        return redirect()->route('jurusan.index')
                         ->with('error', 'Jurusan berhasil dihapus!');
    }
}
