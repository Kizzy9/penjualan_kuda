<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // 6. GET /api/pelanggan (Tampil Semua Pelanggan)
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return response()->json(['message' => 'Berhasil mengambil data pelanggan', 'data' => $pelanggan], 200);
    }

    // 7. POST /api/pelanggan (Tambah Data Pelanggan)
    public function store(Request $request)
    {
        // Validasi data yang dikirim
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:15',
            'alamat' => 'required|string',
            'kategori_pembeli' => 'required|in:Individu,Peternakan,Klub Pacuan'
        ]);

        $pelanggan = Pelanggan::create($request->all());
        return response()->json(['message' => 'Data pelanggan berhasil ditambahkan', 'data' => $pelanggan], 201);
    }

    // 8. GET /api/pelanggan/{id} (Tampil 1 Data Pelanggan)
    public function show($id)
    {
        $pelanggan = Pelanggan::find($id);
        if (!$pelanggan) return response()->json(['message' => 'Data pelanggan tidak ditemukan'], 404);
        
        return response()->json(['message' => 'Detail pelanggan', 'data' => $pelanggan], 200);
    }

    // 9. PUT /api/pelanggan/{id} (Ubah Data Pelanggan)
    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::find($id);
        if (!$pelanggan) return response()->json(['message' => 'Data pelanggan tidak ditemukan'], 404);

        $pelanggan->update($request->all());
        return response()->json(['message' => 'Data pelanggan berhasil diubah', 'data' => $pelanggan], 200);
    }

    // 10. DELETE /api/pelanggan/{id} (Hapus Data Pelanggan)
    public function destroy($id)
    {
        $pelanggan = Pelanggan::find($id);
        if (!$pelanggan) return response()->json(['message' => 'Data pelanggan tidak ditemukan'], 404);

        $pelanggan->delete();
        return response()->json(['message' => 'Data pelanggan berhasil dihapus'], 200);
    }
}