<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel transaksi
            $table->foreignId('transaksi_id')->constrained('transaksi')->onDelete('cascade');
            
            // Relasi ke tabel kuda (unique() memastikan 1 kuda tidak bisa dibeli 2 kali)
            $table->foreignId('kuda_id')->unique()->constrained('kuda')->onDelete('restrict');
            
            $table->decimal('harga_terjual', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};