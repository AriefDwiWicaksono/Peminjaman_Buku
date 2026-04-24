<?php

namespace App\Imports;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Etalase;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BukuImport implements ToCollection, WithHeadingRow, SkipsOnError, SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    protected $successCount = 0;
    protected $errorCount = 0;
    protected $errors = [];

    public function collection(Collection $rows)
    {
        // Debug: Log the first row to see what columns are available
        if ($rows->isNotEmpty()) {
            Log::info('Import columns:', array_keys($rows->first()->toArray()));
        }

        foreach ($rows as $index => $row) {
            DB::beginTransaction();

            try {
                // Skip empty rows
                if (empty($row['judul']) && empty($row['isbn'])) {
                    DB::rollBack();
                    continue;
                }

                // Validate required fields
                if (empty($row['judul'])) {
                    throw new \Exception('Judul tidak boleh kosong');
                }

                // ========== 1. PROSES MULTIPLE GENRE ==========
                $kategoriNames = $this->parseKategoriNames($row['kategori'] ?? '');
                $kategoriIds = [];

                foreach ($kategoriNames as $namaKategori) {
                    if (!empty($namaKategori)) {
                        $kategori = Kategori::firstOrCreate(
                            ['nama_kategori' => trim($namaKategori)],
                            ['keterangan' => 'Imported from Excel']
                        );
                        $kategoriIds[] = $kategori->id;
                    }
                }

                if (empty($kategoriIds)) {
                    throw new \Exception('Minimal 1 kategori harus diisi');
                }

                // ========== 2. PROSES ETALASE ==========
                $etalaseName = trim($row['etalase'] ?? 'Rak Umum');
                $baris = 1;

                if (preg_match('/\(Baris (\d+)\)/', $etalaseName, $matches)) {
                    $baris = (int) $matches[1];
                    $etalaseName = trim(str_replace('(Baris ' . $baris . ')', '', $etalaseName));
                }

                $etalase = Etalase::firstOrCreate(
                    ['nama_rak' => $etalaseName, 'baris' => $baris],
                    ['kapasitas' => 100]
                );

                // ========== 3. CEK APAKAH BUKU SUDAH ADA ==========
                $isbn = trim($row['isbn'] ?? '');
                $existingBuku = !empty($isbn) ? Buku::where('isbn', $isbn)->first() : null;

                $stokBaru = (int) ($row['stok'] ?? 0);

                if ($existingBuku) {
                    // UPDATE BUKU EXISTING
                    $existingBuku->increment('stok', $stokBaru);
                    $existingBuku->increment('total_stok', $stokBaru);

                    // Update other fields if needed
                    $existingBuku->update([
                        'judul' => trim($row['judul']),
                        'penulis' => trim($row['penulis'] ?? $existingBuku->penulis),
                        'penerbit' => trim($row['penerbit'] ?? $existingBuku->penerbit),
                        'tahun_terbit' => $row['tahun_terbit'] ?? $existingBuku->tahun_terbit,
                        'bahasa' => trim($row['bahasa'] ?? $existingBuku->bahasa),
                        'negara' => trim($row['negara'] ?? $existingBuku->negara),
                        'harga' => (int) ($row['harga'] ?? $existingBuku->harga),
                        'etalase_id' => $etalase->id,
                        'deskripsi' => $row['deskripsi'] ?? $existingBuku->deskripsi,
                    ]);

                    // SYNC KATEGORI
                    $existingBuku->kategoris()->sync($kategoriIds);

                    $this->successCount++;
                } else {
                    // BUAT BUKU BARU
                    $buku = Buku::create([
                        'judul' => trim($row['judul']),
                        'penulis' => trim($row['penulis'] ?? ''),
                        'penerbit' => trim($row['penerbit'] ?? ''),
                        'tahun_terbit' => $row['tahun_terbit'] ?? date('Y'),
                        'isbn' => $isbn,
                        'bahasa' => trim($row['bahasa'] ?? ''),
                        'negara' => trim($row['negara'] ?? ''),
                        'stok' => $stokBaru,
                        'total_stok' => $stokBaru,
                        'harga' => (int) ($row['harga'] ?? 0),
                        'etalase_id' => $etalase->id,
                        'deskripsi' => $row['deskripsi'] ?? null,
                    ]);

                    // ATTACH MULTIPLE KATEGORI
                    $buku->kategoris()->attach($kategoriIds);

                    $this->successCount++;
                }

                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
                $this->errorCount++;
                $errorMsg = "Baris " . ($index + 2) . ": " . $e->getMessage();
                $this->errors[] = $errorMsg;
                Log::error("Import error: " . $errorMsg);
            }
        }
    }

    /**
     * Parse nama kategori dari string
     */
    protected function parseKategoriNames($kategoriString)
    {
        if (empty($kategoriString)) {
            return [];
        }

        // Remove quotes if any
        $kategoriString = trim($kategoriString, '"\'');

        // Replace various separators with comma
        $kategoriString = str_replace(['|', ';', '/', "\n"], ',', $kategoriString);

        // Split by comma
        $names = explode(',', $kategoriString);

        // Clean and filter
        return array_filter(array_map('trim', $names), function($name) {
            return !empty($name);
        });
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getErrorCount()
    {
        return $this->errorCount;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}