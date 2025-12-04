<?php

namespace App\Http\Controllers;

use App\Models\Tahun_ajar;
use Illuminate\Http\Request;

class TahunAjarController extends Controller
{
    /**
     * Display list Tahun Ajar.
     */
    public function index()
{
    $search = request()->input('search');
    $sort = request()->input('sort', 'kode_tahun_ajar');
    $perPage = request()->input('per_page', 10);

    $query = Tahun_ajar::query();

    // Search
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('kode_tahun_ajar', 'LIKE', "%{$search}%")
              ->orWhere('nama_tahun_ajar', 'LIKE', "%{$search}%");
        });
    }

    // Sort
    switch ($sort) {
        case 'kode_tahun_ajar_desc':
            $query->orderBy('kode_tahun_ajar', 'desc');
            break;
        case 'nama_tahun_ajar':
            $query->orderBy('nama_tahun_ajar', 'asc');
            break;
        case 'nama_tahun_ajar_desc':
            $query->orderBy('nama_tahun_ajar', 'desc');
            break;
        default:
            $query->orderBy('kode_tahun_ajar', 'asc');
            break;
    }

    $tahunAjar = $query->paginate($perPage)->withQueryString();

    return view('tahunajar.index', compact('tahunAjar'));
}

    /**
     * Show form create.
     */
    public function create()
    {
        return view('tahunajar.create');
    }

    /**
     * Store Tahun Ajar.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_tahun_ajar' => 'required|unique:tahun_ajars,kode_tahun_ajar',
            'nama_tahun_ajar' => 'required',
        ]);

        Tahun_ajar::create([
            'kode_tahun_ajar' => $request->kode_tahun_ajar,
            'nama_tahun_ajar' => $request->nama_tahun_ajar,
        ]);

        return redirect()->route('tahunajar.index')
                         ->with('success', 'Tahun ajar berhasil ditambahkan!');
    }

    /**
     * Show form edit.
     */
    public function edit($id)
    {
        $tahunAjar = Tahun_ajar::findOrFail($id);

        return view('tahunajar.edit', compact('tahunAjar'));
    }

    /**
     * Update Tahun Ajar.
     */
    public function update(Request $request, $id)
    {
        $tahunAjar = Tahun_ajar::findOrFail($id);

        $request->validate([
            'kode_tahun_ajar' => 'required|unique:tahun_ajars,kode_tahun_ajar,' . $id,
            'nama_tahun_ajar' => 'required',
        ]);

        $tahunAjar->update([
            'kode_tahun_ajar' => $request->kode_tahun_ajar,
            'nama_tahun_ajar' => $request->nama_tahun_ajar,
        ]);

        return redirect()->route('tahunajar.index')
                         ->with('success', 'Tahun ajar berhasil diperbarui!');
    }

    /**
     * Delete Tahun Ajar.
     */
    public function destroy($id)
    {
        $tahunAjar = Tahun_ajar::findOrFail($id);
        $tahunAjar->delete();

        return redirect()->route('tahunajar.index')
                         ->with('error', 'Tahun ajar berhasil dihapus!');
    }
}
