<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kuda;
use Illuminate\Http\Request;

class KudaController extends Controller
{
    // 1. GET /api/kuda (Tampil Semua)
    public function index()
    {
        $kuda = Kuda::all();
        return response()->json(['message' => 'Berhasil mengambil data kuda', 'data' => $kuda], 200);
    }

    // 2. POST /api/kuda (Tambah Data)
    public function store(Request $request)
    {
        $request->validate([
            'nama_kuda' => 'required|string',
            'jenis_ras' => 'required|string',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'umur_tahun' => 'required|numeric',
            'harga' => 'required|numeric',
            'status_kuda' => 'required|in:Tersedia,Terjual'
        ]);

        $kuda = Kuda::create($request->all());
        return response()->json(['message' => 'Data kuda berhasil ditambahkan', 'data' => $kuda], 201);
    }

    // 3. GET /api/kuda/{id} (Tampil 1 Data)
    public function show($id)
    {
        $kuda = Kuda::find($id);
        if (!$kuda) return response()->json(['message' => 'Data kuda tidak ditemukan'], 404);
        
        return response()->json(['message' => 'Detail kuda', 'data' => $kuda], 200);
    }

    // 4. PUT /api/kuda/{id} (Ubah Data)
    public function update(Request $request, $id)
    {
        $kuda = Kuda::find($id);
        if (!$kuda) return response()->json(['message' => 'Data kuda tidak ditemukan'], 404);

        $kuda->update($request->all());
        return response()->json(['message' => 'Data kuda berhasil diubah', 'data' => $kuda], 200);
    }

    // 5. DELETE /api/kuda/{id} (Hapus Data)
    public function destroy($id)
    {
        $kuda = Kuda::find($id);
        if (!$kuda) return response()->json(['message' => 'Data kuda tidak ditemukan'], 404);

        $kuda->delete();
        return response()->json(['message' => 'Data kuda berhasil dihapus'], 200);
    }
}