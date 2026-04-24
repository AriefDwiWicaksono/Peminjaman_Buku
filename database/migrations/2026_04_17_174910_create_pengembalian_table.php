<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peminjaman_id')
                  ->constrained('peminjaman')
                  ->cascadeOnDelete();

            $table->integer('total_denda')->default(0);
            $table->enum('metode_pembayaran', ['cash'])->nullable()->default('cash');
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending'); // Tambahkan ini

            $table->date('tanggal_kembali_real');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};