<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * (Fungsi UP ini dijalankan saat kita mengetik 'php artisan migrate')
     */
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id(); // ID otomatis (Primary Key)
            $table->string('nama_lengkap', 100);
            $table->string('no_telepon', 15);
            $table->text('alamat');
            $table->enum('kategori_pembeli', ['Individu', 'Peternakan', 'Klub Pacuan'])->default('Individu');
            $table->timestamps(); // Otomatis bikin kolom created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     * (Fungsi DOWN ini dijalankan jika kita ingin membatalkan/menghapus tabel)
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};