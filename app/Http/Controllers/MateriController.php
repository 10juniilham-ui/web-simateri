<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $search    = $request->search;
        $mapel_id  = $request->mata_pelajaran_id;
        $kat_id    = $request->kategori_id;

        $materis = Materi::with(['mataPelajaran', 'kategori', 'user'])
            ->when($search, function ($query, $search) {
                $query->where('judul_materi', 'like', "%{$search}%")
                      ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->when($mapel_id, function ($query, $mapel_id) {
                $query->where('mata_pelajaran_id', $mapel_id);
            })
            ->when($kat_id, function ($query, $kat_id) {
                $query->where('kategori_id', $kat_id);
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $mapels    = MataPelajaran::all();
        $kategoris = Kategori::all();

        return view('materi.index', compact('materis', 'mapels', 'kategoris', 'search', 'mapel_id', 'kat_id'));
    }

    public function create()
    {
        $mapels    = MataPelajaran::all();
        $kategoris = Kategori::all();

        return view('materi.create', compact('mapels', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_id'       => 'required|exists:kategori,id',
            'judul_materi'      => 'required|max:150',
            'deskripsi'         => 'nullable|string',
            'file_materi'       => 'required|file|mimes:pdf,doc,docx,ppt,pptx,zip,jpg,jpeg,png|max:10240',
        ]);

        $filePath = $request->file('file_materi')->store('materi_files', 'public');

        Materi::create([
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kategori_id'       => $request->kategori_id,
            'user_id'           => Auth::id(),
            'judul_materi'      => $request->judul_materi,
            'deskripsi'         => $request->deskripsi,
            'file_materi'       => $filePath,
        ]);

        return redirect()->route('materi.index')->with('success', 'Materi pembelajaran berhasil diunggah dan disimpan.');
    }

    public function edit($id)
    {
        $materi    = Materi::findOrFail($id);
        $mapels    = MataPelajaran::all();
        $kategoris = Kategori::all();

        return view('materi.edit', compact('materi', 'mapels', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_id'       => 'required|exists:kategori,id',
            'judul_materi'      => 'required|max:150',
            'deskripsi'         => 'nullable|string',
            'file_materi'       => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,jpg,jpeg,png|max:10240',
        ]);

        $data = [
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kategori_id'       => $request->kategori_id,
            'judul_materi'      => $request->judul_materi,
            'deskripsi'         => $request->deskripsi,
        ];

        if ($request->hasFile('file_materi')) {
            if ($materi->file_materi && Storage::disk('public')->exists($materi->file_materi)) {
                Storage::disk('public')->delete($materi->file_materi);
            }
            $data['file_materi'] = $request->file('file_materi')->store('materi_files', 'public');
        }

        $materi->update($data);

        return redirect()->route('materi.index')->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->file_materi && Storage::disk('public')->exists($materi->file_materi)) {
            Storage::disk('public')->delete($materi->file_materi);
        }

        $materi->delete();

        return redirect()->route('materi.index')->with('success', 'Materi pembelajaran beserta filenya berhasil dihapus.');
    }

    public function cetakPdf(Request $request)
    {
        $search   = $request->search;
        $mapel_id = $request->mata_pelajaran_id;
        $kat_id   = $request->kategori_id;

        $materis = Materi::with(['mataPelajaran', 'kategori', 'user'])
            ->when($search, function ($query, $search) {
                $query->where('judul_materi', 'like', "%{$search}%")
                      ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->when($mapel_id, function ($query, $mapel_id) {
                $query->where('mata_pelajaran_id', $mapel_id);
            })
            ->when($kat_id, function ($query, $kat_id) {
                $query->where('kategori_id', $kat_id);
            })
            ->latest()
            ->get();

        $pdf = Pdf::loadView('materi.pdf', compact('materis'))
                  ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Materi_Pembelajaran.pdf');
    }
}