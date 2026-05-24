<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuda extends Model
{
    protected $table = 'kuda';
    protected $fillable = ['nama_kuda', 'jenis_ras', 'jenis_kelamin', 'umur_tahun', 'harga', 'status_kuda'];
}