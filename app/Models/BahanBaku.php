<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku'; // 🔥 TAMBAHKAN INI

    protected $fillable = [
        'nama',
        'kategori',
        'stok',
        'satuan',
        'harga',
        'stok_minimum',
    ];
}