<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Kuda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // 11. GET /api/transaksi (Melihat Semua Riwayat Transaksi + Detailnya)
    public function index()
    {
        $transaksi = Transaksi::with(['pelanggan', 'detailTransaksi.kuda'])->get();
        return response()->json(['message' => 'Berhasil mengambil semua transaksi', 'data' => $transaksi], 200);
    }

    // 12. POST /api/transaksi (Proses Transaksi Pembelian Kuda Baru)
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id'      => 'required|exists:pelanggan,id',
            'metode_pembayaran' => 'required|string',
            'kuda_ids'          => 'required|array', // Menerima banyak id kuda sekaligus (contoh: [1, 2])
            'kuda_ids.*'        => 'exists:kuda,id'
        ]);

        // Mulai database transaksi aman
        DB::beginTransaction();

        try {
            $total_harga = 0;
            $kuda_list = [];

            // Cek ketersediaan kuda dan hitung total harga
            foreach ($request->kuda_ids as $kuda_id) {
                $kuda = Kuda::find($kuda_id);

                if ($kuda->status_kuda === 'Terjual') {
                    return response()->json(['message' => "Kuda '{$kuda->nama_kuda}' sudah terjual!"], 400);
                }

                $total_harga += $kuda->harga;
                $kuda_list[] = $kuda;
            }

            // 1. Simpan ke tabel Transaksi (Header)
            $transaksi = Transaksi::create([
                'pelanggan_id' => $request->pelanggan_id,
                'total_harga' => $total_harga,
                'metode_pembayaran' => $request->metode_pembayaran,
                'tanggal_transaksi' => now()
            ]);

            // 2. Simpan ke tabel Detail Transaksi & Update Status Kuda
            foreach ($kuda_list as $kuda) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'kuda_id' => $kuda->id,
                    'harga_terjual' => $kuda->harga
                ]);

                // Otomatis ubah status kuda menjadi terjual
                $kuda->update(['status_kuda' => 'Terjual']);
            }

            DB::commit(); // Simpan permanen jika semua lancar

            return response()->json([
                'message' => 'Transaksi berhasil dibuat!',
                'data' => $transaksi->load(['pelanggan', 'detailTransaksi.kuda'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua jika ada error sistem
            return response()->json(['message' => 'Transaksi gagal: ' . $e->getMessage()], 500);
        }
    }

    // 13. GET /api/transaksi/{id} (Melihat Detail 1 Transaksi/Struk)
    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'detailTransaksi.kuda'])->find($id);
        if (!$transaksi) return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);

        return response()->json(['message' => 'Detail Transaksi', 'data' => $transaksi], 200);
    }

    // 14. DELETE /api/transaksi/{id} (Membatalkan/Menghapus Transaksi & Mengembalikan Status Kuda)
    public function destroy($id)
    {
        $transaksi = Transaksi::find($id);
        if (!$transaksi) return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);

        DB::beginTransaction();
        try {
            // Ambil semua detail untuk mengembalikan status kuda jadi 'Tersedia' lagi
            $details = DetailTransaksi::where('transaksi_id', $transaksi->id)->get();
            foreach ($details as $detail) {
                Kuda::where('id', $detail->kuda_id)->update(['status_kuda' => 'Tersedia']);
            }

            // Hapus transaksi (Detail otomatis terhapus karena CASCADE di database kita)
            $transaksi->delete();

            DB::commit();
            return response()->json(['message' => 'Transaksi berhasil dibatalkan, status kuda kembali Tersedia'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal membatalkan transaksi: ' . $e->getMessage()], 500);
        }
    }
}