<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('kuda', function (Blueprint $table) {
        $table->id(); // ID otomatis (Primary Key)
        $table->string('nama_kuda', 100);
        $table->string('jenis_ras', 50);
        $table->enum('jenis_kelamin', ['Jantan', 'Betina']);
        $table->decimal('umur_tahun', 3, 1); // Contoh: 4.5 tahun
        $table->decimal('harga', 12, 2);      // Harga sampai ratusan juta
        $table->enum('status_kuda', ['Tersedia', 'Terjual'])->default('Tersedia');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuda');
    }
};
