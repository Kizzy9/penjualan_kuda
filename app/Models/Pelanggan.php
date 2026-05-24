<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $fillable = ['nama_lengkap', 'no_telepon', 'alamat', 'kategori_pembeli'];
}