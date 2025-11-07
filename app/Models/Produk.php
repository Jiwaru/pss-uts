<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Tambahkan field yang dapat di-mass assignment sesuai migration/database
    protected $fillable = [
        'nama',
        'jenis',
        'harga_jual',
        'harga_beli',
        'deskripsi',
    ];
}
