<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Etalase;
use App\Exports\EtalaseExport;
use Maatwebsite\Excel\Facades\Excel;

class EtalaseController extends Controller
{
    public function index(Request $request)
    {
        // 🔥 PERUBAHAN: 'buku.kategori' -> 'buku.kategoris' (many-to-many)
        $query = Etalase::with('buku.kategoris'); // <-- PERUBAHAN

        // Filter Nama Rak
        if ($request->filled('search')) {
            $query->where('nama_rak', 'like', '%' . $request->search . '%');
        }

        // Filter Baris
        if ($request->filled('baris')) {
            $query->where('baris', $request->baris);
        }

        $etalase = $query->latest()->paginate(15);

        return view('admin.etalase.index', compact('etalase'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rak' => 'required',
            'baris' => 'required|integer',
            'kapasitas' => 'required|integer|min:1'
        ]);

        Etalase::create([
            'nama_rak' => $request->nama_rak,
            'baris' => $request->baris,
            'kapasitas' => $request->kapasitas,
        ]);

        return back()->with('success', 'Etalase ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_rak' => 'required',
            'baris' => 'required|integer',
            'kapasitas' => 'required|integer|min:1'
        ]);

        Etalase::findOrFail($id)->update([
            'nama_rak' => $request->nama_rak,
            'baris' => $request->baris,
            'kapasitas' => $request->kapasitas,
        ]);

        return back()->with('success', 'Etalase berhasil diupdate');
    }

    public function destroy($id)
    {
        Etalase::findOrFail($id)->delete();
        return back()->with('success', 'Etalase berhasil dihapus');
    }

    public function detail($id)
    {
        // 🔥 PERUBAHAN: load relasi kategoris (many-to-many) untuk setiap buku
        $etalase = Etalase::with(['buku.kategoris'])->findOrFail($id); // <-- PERUBAHAN

        // Format response untuk memudahkan frontend
        $formattedData = [
            'id' => $etalase->id,
            'nama_rak' => $etalase->nama_rak,
            'baris' => $etalase->baris,
            'kapasitas' => $etalase->kapasitas,
            'created_at' => $etalase->created_at,
            'updated_at' => $etalase->updated_at,
            'buku' => $etalase->buku->map(function($buku) {
                return [
                    'id' => $buku->id,
                    'judul' => $buku->judul,
                    'penulis' => $buku->penulis,
                    'penerbit' => $buku->penerbit,
                    'tahun_terbit' => $buku->tahun_terbit,
                    'isbn' => $buku->isbn,
                    'stok' => $buku->stok,
                    'total_stok' => $buku->total_stok,
                    'harga' => $buku->harga,
                    'foto' => $buku->foto,
                    'deskripsi' => $buku->deskripsi,
                    'kategoris' => $buku->kategoris->map(function($kategori) {
                        return [
                            'id' => $kategori->id,
                            'nama_kategori' => $kategori->nama_kategori
                        ];
                    })
                ];
            })
        ];

        return response()->json($formattedData);
    }

    public function export(Request $request)
    {
        return Excel::download(
            new EtalaseExport(
                $request->search,
                $request->baris
            ),
            'data_etalase.xlsx'
        );
    }
}