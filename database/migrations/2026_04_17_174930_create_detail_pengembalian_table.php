<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengembalian_id')
                  ->constrained('pengembalian') // 🔥 FIX
                  ->cascadeOnDelete();

            $table->foreignId('buku_id')
                  ->constrained('bukus') // 🔥 FIX
                  ->cascadeOnDelete();

            $table->enum('kondisi', ['baik','rusak','hilang']);
            $table->integer('denda')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalian');
    }
};