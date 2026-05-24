<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    // 15. GET /api/statistik/pendapatan (Melihat Total Pendapatan & Kuda Terjual)
    public function pendapatan()
    {
        // Menghitung total semua nilai di kolom total_harga
        $totalPendapatan = Transaksi::sum('total_harga');
        
        // Menghitung berapa banyak record di tabel detail (sama dengan jumlah kuda terjual)
        $kudaTerjual = DetailTransaksi::count();

        return response()->json([
            'message' => 'Berhasil mengambil statistik pendapatan',
            'data' => [
                'total_pendapatan_rp' => $totalPendapatan,
                'total_kuda_terjual'  => $kudaTerjual
            ]
        ], 200);
    }

    // 16. GET /api/statistik/top-pelanggan (5 Pelanggan dengan Pembelian Terbesar)
    public function topPelanggan()
    {
        $topPelanggan = Transaksi::select(
                'pelanggan_id', 
                DB::raw('SUM(total_harga) as total_belanja'),
                DB::raw('COUNT(id) as jumlah_transaksi')
            )
            ->with('pelanggan:id,nama_lengkap,no_telepon,kategori_pembeli') // Mengambil info profil pelanggan
            ->groupBy('pelanggan_id')
            ->orderByDesc('total_belanja') // Urutkan dari yang belanjanya paling besar
            ->take(5) // Ambil top 5 saja
            ->get();

        return response()->json([
            'message' => 'Top 5 Pelanggan Terbaik',
            'data' => $topPelanggan
        ], 200);
    }
}