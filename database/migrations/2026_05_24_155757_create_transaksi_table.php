<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel pelanggan (pelanggan_id)
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->onDelete('cascade');
            
            $table->dateTime('tanggal_transaksi')->useCurrent();
            $table->decimal('total_harga', 12, 2)->default(0.00);
            $table->string('metode_pembayaran', 50)->default('Transfer Bank');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};