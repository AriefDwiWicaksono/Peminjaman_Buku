<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();

            // Relasi
            // $table->foreignId('kategori_id')->constrained()->onDelete('cascade');
            $table->foreignId('etalase_id')->constrained()->onDelete('cascade');

            // Data buku
            $table->string('foto')->nullable(); // cover
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit');
            $table->year('tahun_terbit');
            $table->string('isbn')->unique();
            $table->string('bahasa');
            $table->string('negara');
            $table->text('deskripsi')->nullable();
            $table->integer('stok');
            $table->integer('total_stok')->default(0);
            $table->decimal('harga', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};