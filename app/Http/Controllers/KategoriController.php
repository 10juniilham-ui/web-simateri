<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $kategoris = Kategori::when($search, function ($query, $search) {
            $query->where('nama_kategori', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
        })->latest()->paginate(5)->withQueryString();

        return view('kategori.index', compact('kategoris', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100',
            'keterangan'    => 'nullable|string',
        ]);

        Kategori::create($request->only(['nama_kategori', 'keterangan']));

        return redirect()->route('kategori.index')->with('success', 'Kategori materi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|max:100',
            'keterangan'    => 'nullable|string',
        ]);

        $kategori->update($request->only(['nama_kategori', 'keterangan']));

        return redirect()->route('kategori.index')->with('success', 'Kategori materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori materi berhasil dihapus.');
    }
}