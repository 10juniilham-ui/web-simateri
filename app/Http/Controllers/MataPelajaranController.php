<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $mapels = MataPelajaran::when($search, function ($query, $search) {
            $query->where('kode_mapel', 'like', "%{$search}%")
                  ->orWhere('nama_mapel', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%");
        })->latest()->paginate(5)->withQueryString();

        return view('mapel.index', compact('mapels', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|max:20|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required|max:100',
            'kelas'      => 'required|max:50',
        ]);

        MataPelajaran::create($request->only(['kode_mapel', 'nama_mapel', 'kelas']));

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $request->validate([
            'kode_mapel' => ['required', 'max:20', Rule::unique('mata_pelajaran', 'kode_mapel')->ignore($mapel->id)],
            'nama_mapel' => 'required|max:100',
            'kelas'      => 'required|max:50',
        ]);

        $mapel->update($request->only(['kode_mapel', 'nama_mapel', 'kelas']));

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        MataPelajaran::findOrFail($id)->delete();

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}