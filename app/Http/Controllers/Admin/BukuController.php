<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Etalase;
use App\Exports\BukuExport;
use App\Imports\BukuImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategoris', 'etalase');

        // Filter by kategori (ubah cara filtering)
        if ($request->kategori_id) {
            $query->whereHas('kategoris', function($q) use ($request) {
                $q->where('kategori_id', $request->kategori_id);
            });
        }

        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->etalase_id) {
            $query->where('etalase_id', $request->etalase_id);
        }

        $buku = $query->paginate(10)->withQueryString();
        $kategori = Kategori::all();
        $etalase = Etalase::with('buku')->get();

        return view('admin.buku.index', compact('buku', 'kategori', 'etalase'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|array|min:1', // Ubah jadi array
            'kategori_id.*' => 'exists:kategoris,id',
            'etalase_id'  => 'required',
            'judul'       => 'required',
            'penulis'     => 'required',
            'penerbit'    => 'required',
            'tahun_terbit'=> 'required',
            'isbn'        => 'required|unique:bukus',
            'bahasa'      => 'required',
            'negara'      => 'required',
            'stok'        => 'required|integer|min:1',
            'harga'       => 'required|numeric|min:0'
        ]);

        // CEK KAPASITAS ETALASE
        $etalase = Etalase::findOrFail($request->etalase_id);
        $totalStok = Buku::where('etalase_id', $request->etalase_id)->sum('stok');

        if (($totalStok + $request->stok) > $etalase->kapasitas) {
            $sisa = $etalase->kapasitas - $totalStok;
            return back()
                ->withInput()
                ->withErrors(['stok' => "Kapasitas etalase tidak cukup! Sisa kapasitas: $sisa"]);
        }

        $data = $request->except(['kategori_id']);
        $data['total_stok'] = $request->stok;
        $data['stok'] = $request->stok;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('cover'), $filename);
            $data['foto'] = $filename;
        }

        DB::beginTransaction();
        try {
            $buku = Buku::create($data);
            $buku->kategoris()->attach($request->kategori_id); // Attach multiple categories
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan buku: ' . $e->getMessage());
        }

        return redirect('/admin/buku')->with('success', 'Buku berhasil ditambahkan');
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'kategori_id' => 'required|array|min:1', // Ubah jadi array
            'kategori_id.*' => 'exists:kategoris,id',
            'stok' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0'
        ]);

        $dipinjam = $buku->total_stok - $buku->stok;
        $totalBaru = $request->stok;
        $stokBaru = $totalBaru - $dipinjam;

        if ($stokBaru < 0) {
            return back()->withErrors([
                'stok' => 'Tidak bisa mengurangi stok karena masih ada buku yang dipinjam!'
            ]);
        }

        $etalase = Etalase::findOrFail($request->etalase_id);
        $totalStokEtalase = Buku::where('etalase_id', $request->etalase_id)
                                ->where('id', '!=', $id)
                                ->sum('stok');

        if (($totalStokEtalase + $stokBaru) > $etalase->kapasitas) {
            $sisa = $etalase->kapasitas - $totalStokEtalase;
            return back()
                ->withInput()
                ->withErrors(['stok' => "Kapasitas etalase tidak cukup! Sisa kapasitas: $sisa"]);
        }

        $data = $request->except(['kategori_id']);
        $data['total_stok'] = $totalBaru;
        $data['stok'] = $stokBaru;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('cover'), $filename);
            $data['foto'] = $filename;
        }

        DB::beginTransaction();
        try {
            $buku->update($data);
            $buku->kategoris()->sync($request->kategori_id); // Sync multiple categories
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal mengupdate buku: ' . $e->getMessage());
        }

        return redirect('/admin/buku')->with('success', 'Buku berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        Buku::findOrFail($id)->delete();
        return back()->with('success', 'Buku berhasil dihapus');
    }

    // ================= EXPORT EXCEL =================
    public function export(Request $request)
    {
        return Excel::download(
            new BukuExport(
                $request->search,
                $request->kategori_id,
                $request->etalase_id
            ),
            'data_buku.xlsx'
        );
    }

    // ================= IMPORT EXCEL =================
    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls|max:2048' // Hapus csv
        ]);

        try {
            $import = new BukuImport();
            Excel::import($import, $request->file('file_excel'));

            $message = "Import selesai! ";
            $message .= "✅ Berhasil: {$import->getSuccessCount()} buku, ";
            $message .= "❌ Gagal: {$import->getErrorCount()} buku";

            if ($import->getErrorCount() > 0) {
                return back()->with('warning', $message)->with('import_errors', $import->getErrors());
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Import error: ' . $e->getMessage());
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    // ================= DOWNLOAD TEMPLATE EXCEL =================
    public function downloadTemplate()
    {
        // Buat file Excel sebagai template
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header
        $headers = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'isbn', 'bahasa', 'negara', 'stok', 'harga', 'kategori', 'etalase', 'deskripsi'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // Set contoh data
        $sheet->setCellValue('A2', 'Contoh Judul Buku');
        $sheet->setCellValue('B2', 'John Doe');
        $sheet->setCellValue('C2', 'Penerbit ABC');
        $sheet->setCellValue('D2', 2024);
        $sheet->setCellValue('E2', '978-623-1234-56-7');
        $sheet->setCellValue('F2', 'Indonesia');
        $sheet->setCellValue('G2', 'Indonesia');
        $sheet->setCellValue('H2', 10);
        $sheet->setCellValue('I2', 50000);
        $sheet->setCellValue('J2', 'Fiksi, Petualangan');
        $sheet->setCellValue('K2', 'Rak A (Baris 1)');
        $sheet->setCellValue('L2', 'Deskripsi contoh buku');

        // Style header
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E2E8F0']
            ]
        ];
        $sheet->getStyle('A1:L1')->applyFromArray($headerStyle);

        // Auto size columns
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Save file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'template_import_buku.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $writer->save('php://output');
        exit;
    }
}