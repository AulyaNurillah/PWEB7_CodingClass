<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('paket_id')->constrained('paket_belajar')->cascadeOnDelete();
            $table->date('tanggal')->nullable();
            $table->enum('status', ['menunggu','berhasil','dibatalkan'])->default('menunggu');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('transaksi');
    }
};
