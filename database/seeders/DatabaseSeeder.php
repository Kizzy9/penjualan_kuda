<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use App\Models\Kuda;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Insert 10 Data Pelanggan
        $pelangganData = [
            ['nama_lengkap' => 'Tirto Utomo', 'no_telepon' => '081234567001', 'alamat' => 'Jl. Braga No 12, Bandung', 'kategori_pembeli' => 'Individu'],
            ['nama_lengkap' => 'Bambang Pacu', 'no_telepon' => '081234567002', 'alamat' => 'Kawasan Puncak, Bogor', 'kategori_pembeli' => 'Klub Pacuan'],
            ['nama_lengkap' => 'Rina Sulistyowati', 'no_telepon' => '081234567003', 'alamat' => 'Jl. Malioboro, Yogyakarta', 'kategori_pembeli' => 'Individu'],
            ['nama_lengkap' => 'Agro Kuda Nusantara', 'no_telepon' => '081234567004', 'alamat' => 'Lembang, Jawa Barat', 'kategori_pembeli' => 'Peternakan'],
            ['nama_lengkap' => 'Sultan Hamengku', 'no_telepon' => '081234567005', 'alamat' => 'Kraton, Yogyakarta', 'kategori_pembeli' => 'Individu'],
            ['nama_lengkap' => 'Jakarta Equestrian', 'no_telepon' => '081234567006', 'alamat' => 'Pulomas, Jakarta', 'kategori_pembeli' => 'Klub Pacuan'],
            ['nama_lengkap' => 'Hasan Basri', 'no_telepon' => '081234567007', 'alamat' => 'Jl. Merdeka, Surabaya', 'kategori_pembeli' => 'Individu'],
            ['nama_lengkap' => 'Dimas Anggara', 'no_telepon' => '081234567008', 'alamat' => 'Ciawi, Bogor', 'kategori_pembeli' => 'Peternakan'],
            ['nama_lengkap' => 'Bali Horse Riding', 'no_telepon' => '081234567009', 'alamat' => 'Canggu, Bali', 'kategori_pembeli' => 'Klub Pacuan'],
            ['nama_lengkap' => 'Mega Pertiwi', 'no_telepon' => '081234567010', 'alamat' => 'Jl. Diponegoro, Semarang', 'kategori_pembeli' => 'Individu'],
        ];
        foreach ($pelangganData as $p) Pelanggan::create($p);

        // 2. Insert Data Kuda
        $kudaData = [
            ['nama_kuda' => 'Black Beauty', 'jenis_ras' => 'Friesian', 'jenis_kelamin' => 'Jantan', 'umur_tahun' => 4.5, 'harga' => 350000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Wind Catcher', 'jenis_ras' => 'Thoroughbred', 'jenis_kelamin' => 'Betina', 'umur_tahun' => 3.0, 'harga' => 500000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Sultan', 'jenis_ras' => 'Arabian', 'jenis_kelamin' => 'Jantan', 'umur_tahun' => 5.0, 'harga' => 450000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Bella', 'jenis_ras' => 'Andalusian', 'jenis_kelamin' => 'Betina', 'umur_tahun' => 4.0, 'harga' => 300000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Thunder', 'jenis_ras' => 'Quarter Horse', 'jenis_kelamin' => 'Jantan', 'umur_tahun' => 6.0, 'harga' => 250000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Maximus', 'jenis_ras' => 'Clydesdale', 'jenis_kelamin' => 'Jantan', 'umur_tahun' => 5.5, 'harga' => 400000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Starlight', 'jenis_ras' => 'Appaloosa', 'jenis_kelamin' => 'Betina', 'umur_tahun' => 3.5, 'harga' => 200000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Shadow', 'jenis_ras' => 'Mustang', 'jenis_kelamin' => 'Jantan', 'umur_tahun' => 4.0, 'harga' => 150000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Luna', 'jenis_ras' => 'Arabian', 'jenis_kelamin' => 'Betina', 'umur_tahun' => 2.5, 'harga' => 420000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Spirit', 'jenis_ras' => 'Thoroughbred', 'jenis_kelamin' => 'Jantan', 'umur_tahun' => 3.0, 'harga' => 550000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Guntur', 'jenis_ras' => 'Sumba (Lokal)', 'jenis_kelamin' => 'Jantan', 'umur_tahun' => 4.0, 'harga' => 80000000, 'status_kuda' => 'Terjual'],
            ['nama_kuda' => 'Putri Emas', 'jenis_ras' => 'Sumbawa (Lokal)', 'jenis_kelamin' => 'Betina', 'umur_tahun' => 3.0, 'harga' => 75000000, 'status_kuda' => 'Tersedia'],
        ];
        foreach ($kudaData as $k) Kuda::create($k);

        // 3. Insert 10 Data Transaksi & Detailnya
        $transaksiData = [
            ['pelanggan_id' => 2, 'total_harga' => 350000000, 'details' => [['kuda_id' => 1, 'harga_terjual' => 350000000]]],
            ['pelanggan_id' => 6, 'total_harga' => 500000000, 'details' => [['kuda_id' => 2, 'harga_terjual' => 500000000]]],
            ['pelanggan_id' => 5, 'total_harga' => 450000000, 'details' => [['kuda_id' => 3, 'harga_terjual' => 450000000]]],
            ['pelanggan_id' => 4, 'total_harga' => 550000000, 'details' => [['kuda_id' => 4, 'harga_terjual' => 300000000], ['kuda_id' => 5, 'harga_terjual' => 250000000]]],
            ['pelanggan_id' => 9, 'total_harga' => 400000000, 'details' => [['kuda_id' => 6, 'harga_terjual' => 400000000]]],
            ['pelanggan_id' => 1, 'total_harga' => 200000000, 'details' => [['kuda_id' => 7, 'harga_terjual' => 200000000]]],
            ['pelanggan_id' => 8, 'total_harga' => 150000000, 'details' => [['kuda_id' => 8, 'harga_terjual' => 150000000]]],
            ['pelanggan_id' => 7, 'total_harga' => 420000000, 'details' => [['kuda_id' => 9, 'harga_terjual' => 420000000]]],
            ['pelanggan_id' => 2, 'total_harga' => 550000000, 'details' => [['kuda_id' => 10, 'harga_terjual' => 550000000]]],
            ['pelanggan_id' => 3, 'total_harga' => 80000000,  'details' => [['kuda_id' => 11, 'harga_terjual' => 80000000]]],
        ];

        foreach ($transaksiData as $t) {
            $transaksi = Transaksi::create([
                'pelanggan_id' => $t['pelanggan_id'],
                'total_harga' => $t['total_harga'],
            ]);

            foreach ($t['details'] as $detail) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'kuda_id' => $detail['kuda_id'],
                    'harga_terjual' => $detail['harga_terjual'],
                ]);
            }
        }
    }
}